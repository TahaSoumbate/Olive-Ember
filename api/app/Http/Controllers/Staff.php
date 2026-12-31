<?php
namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class Staff {
 static function rights(): array {
    if(!auth()->user()?->role_id)return [];
    return DB::table('role_permission')->join('permissions','permission_id','=','permissions.id')
        ->where('role_id',auth()->user()->role_id)->pluck('name')->all();
 }
 function read(string $module){
    abort_unless(in_array($module,self::rights()),404);
    $rows=match($module){
      'products'=>Restaurant::products(false),
      'music'=>Restaurant::music(false),
      'staff'=>DB::table('users')->get(['id','name','email','role_id']),
      'reservations','inquiries'=>DB::table(($module==='inquiries'?'customer_inquiries':'reservations').' as r')->join('customers as c','customer_id','=','c.id')->select('r.*','c.name','c.email','c.phone')->orderByDesc('r.id')->get(),
      default=>DB::table(['categories'=>'categories','business'=>'business_settings','hours'=>'opening_hours'][$module])->orderBy('id')->get()
    };
    return response()->json($rows)->header('Cache-Control','private, no-store');
 }
 function save(Request $r,string $module){
    abort_unless(in_array($module,self::rights()),404);
    $r->validate(['id'=>'nullable|integer|min:1']);
    $id=$r->integer('id');
    $short='required|string|max:120';
    $copy='required|string|max:1000';
    $image=['image'=>'nullable|image|mimes:jpeg,png,webp|max:4096|dimensions:max_width=3600,max_height=3600','alt'=>$short,'published'=>'required|boolean'];
    return DB::transaction(function() use($r,$module,$id,$short,$copy,$image){
      if($module==='reservations'){
        Restaurant::decide($id,$r->validate(['status'=>'required|in:confirmed,rejected,cancelled'])['status']);
        return ['ok'=>true];
      }
      if($module==='products'&&$r->boolean('delete')){
        DB::table('products')->where('id',$id)->delete();
        return ['ok'=>true];
      }
      $rules=match($module){
        'products'=>$image+['name'=>$short,'category_id'=>'required|integer|exists:categories,id','ingredients'=>$copy,'description'=>$copy,'price'=>'required|numeric|between:0,999999|decimal:0,2','available'=>'required|boolean','options'=>'array|max:20','options.*.name'=>$short,'options.*.price'=>'required|numeric|between:0,99999|decimal:0,2','diet'=>'nullable|string|max:200','allergens'=>'nullable|string|max:300'],
        'categories'=>['name'=>$short.'|unique:categories,name,'.$id],
        'hours'=>['opens'=>'required|date_format:H:i','closes'=>'required|date_format:H:i|different:opens','closed'=>'required|boolean'],
        'music'=>$image+['genre'=>$short,'format'=>$short,'description'=>$copy,'starts'=>'required|date_format:H:i','ends'=>'required|date_format:H:i|different:starts','performer'=>'nullable|string|max:120'],
        'business'=>['headline'=>$short,'story'=>$copy,'address'=>'nullable|string|max:300','email'=>'nullable|email','map'=>'nullable|url:https','social'=>'nullable|url:https','phone'=>'nullable|regex:/^[+0-9 ()-]{7,22}$/','booking'=>'required|boolean','capacity'=>'required|integer|between:1,500','minutes'=>'required|integer|between:15,360'],
        'inquiries'=>['resolved'=>'required|boolean'],
        'staff'=>['name'=>$short,'role_id'=>'required|integer|exists:roles,id','email'=>'required|email|unique:users,email,'.$id,'password'=>($id?'nullable':'required').'|string|min:14|max:72']
      };
      $v=$r->validate($rules);
      $table=['business'=>'business_settings','hours'=>'opening_hours','music'=>'music_events','inquiries'=>'customer_inquiries','staff'=>'users'][$module]??$module;
      if($id)abort_unless(DB::table($table)->where('id',$id)->exists(),404);
      else abort_unless(in_array($module,['products','categories','staff']),422);
      if($module==='staff'){
        if($id===auth()->id()&&$v['role_id']!=auth()->user()->role_id)throw ValidationException::withMessages(['role_id'=>'You cannot change your own permissions.']);
        if(!empty($v['password']))$v['password']=Hash::make($v['password']);else unset($v['password']);
      }
      if($r->hasFile('image')){
        $im=imagecreatefromstring($r->file('image')->get());
        $file=bin2hex(random_bytes(16)).'.webp';
        if(imagesx($im)>1200)$im=imagescale($im,1200);
        imagewebp($im,storage_path('app/public/'.$file),86);
        $v['photo']='/api/images/'.$file;
        unset($v['image']);
      }
      if($module==='music'){
        DB::table('music_schedule')->where('event_id',$id)->update(['starts'=>$v['starts'],'ends'=>$v['ends']]);
        unset($v['starts'],$v['ends']);
      }
      if($module==='products'){
        if(!$id&&!isset($v['photo']))throw ValidationException::withMessages(['image'=>'Choose a product photograph.']);
        $photo=array_intersect_key($v,['photo'=>1,'alt'=>1]);
        $options=$v['options']??[];
        unset($v['photo'],$v['alt'],$v['options']);
      }
      if($id){
        $v['updated_at']=now();
        DB::table($table)->where('id',$id)->update($v);
      }else $id=DB::table($table)->insertGetId($v);
      if($module==='products'){
        DB::table('product_images')->updateOrInsert(['product_id'=>$id],$photo);
        DB::table('product_options')->where('product_id',$id)->delete();
        foreach($options as $o)DB::table('product_options')->insert(['product_id'=>$id,'name'=>$o['name'],'price'=>$o['price']]);
      }
      return ['ok'=>true];
    });
 }
}