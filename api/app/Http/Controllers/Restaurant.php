<?php
namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Carbon\CarbonImmutable;

class Restaurant {
 static function products($public=true){
    $options=DB::table('product_options')->get()->groupBy('product_id');
    return DB::table('products as p')->join('product_images as i','p.id','=','i.product_id')
      ->select('p.*','i.photo','i.alt','i.featured_photo')->when($public,fn($q)=>$q->where('published',true))->orderBy('p.id')->get()
      ->each(function($p)use($options){$p->options=$options->get($p->id,[]);});
 }
 static function music($public=true){
    return DB::table('music_events as m')->join('music_schedule as s','m.id','=','s.event_id')
      ->select('m.*','s.day','s.starts','s.ends')->when($public,fn($q)=>$q->where('published',true))->orderBy('s.id')->get();
 }
 static function catalog(){
    return ['info'=>DB::table('business_settings')->first(),'products'=>self::products(),
     'categories'=>DB::table('categories')->orderBy('id')->get(),'music'=>self::music(),
     'hours'=>DB::table('opening_hours')->orderBy('id')->get(),'today'=>now('Africa/Casablanca')->format('l')];
 }
 static function reject($reason){
    throw ValidationException::withMessages(['reservation'=>$reason]);
 }
 // Exact peak occupancy over half-open intervals. Serialize writers on the settings row.
 static function check($settings,$start,$end,$guests,$except=0){
    if($start<=now('Africa/Casablanca'))self::reject('Choose a future time in Casablanca.');
    $open=false;
    foreach([$start->subDay(),$start] as $day){
        $h=DB::table('opening_hours')->where('day',$day->format('l'))->first();
        if(!$h||$h->closed)continue;
        $a=$day->setTimeFromTimeString($h->opens);
        $b=$day->setTimeFromTimeString($h->closes);
        if($b<$a)$b=$b->addDay();
        if($start>=$a&&$end<=$b)$open=true;
    }
    if(!$open)self::reject("Choose an opening that leaves room for a $settings->minutes minute visit.");
    $changes=[$start->toDateTimeString()=>$guests];
    $rows=DB::table('reservations')->where('id','!=',$except)->where('status','confirmed')->where('starts','<',$end)->where('ends','>',$start)->get();
    foreach($rows as $r){
        $changes[$r->starts]=($changes[$r->starts]??0)+$r->guests;
        $changes[$r->ends]=($changes[$r->ends]??0)-$r->guests;
    }
    ksort($changes); $count=0;
    foreach($changes as $at=>$delta){
        $count+=$delta;
        if($at>=$start->toDateTimeString()&&$count>$settings->capacity)self::reject('Not enough seats. Choose another time or a smaller party.');
    }
 }
 function reserve(Request $r){
    $v=$r->validate(['name'=>'required|string|min:2|max:100','email'=>'required|email|max:160','phone'=>'required|string|regex:/^(?=(?:\D*\d){7})[+0-9 ()-]{7,22}$/','guests'=>'required|integer|min:1|max:500','date'=>'required|date_format:Y-m-d','time'=>'required|date_format:H:i','notes'=>'nullable|string|max:500']);
    return DB::transaction(function()use($v){
        $s=DB::table('business_settings')->lockForUpdate()->first();
        if(!$s->booking)self::reject('Reservations are closed.');
        $start=CarbonImmutable::parse($v['date'].' '.$v['time'],'Africa/Casablanca');
        $end=$start->addMinutes($s->minutes);
        self::check($s,$start,$end,$v['guests']);
        if(DB::table('reservations')->join('customers','customers.id','=','reservations.customer_id')->where('starts',$start)->where('email',$v['email'])->whereIn('status',['pending','confirmed'])->exists())self::reject('A request already exists for this time.');
        $id=DB::table('customers')->insertGetId(array_intersect_key($v,array_flip(['name','phone','email'])));
        DB::table('reservations')->insert(['customer_id'=>$id,'guests'=>$v['guests'],'notes'=>$v['notes']??null,'starts'=>$start,'ends'=>$end]);
        return response()->json(['status'=>'pending'],201);
    });
 }
 static function decide($id,$status){
    $s=DB::table('business_settings')->lockForUpdate()->first();
    $r=DB::table('reservations')->where('id',$id)->lockForUpdate()->first();
    abort_unless($r,404);
    if(!in_array($status,match($r->status){'pending'=>['confirmed','rejected','cancelled'],'confirmed'=>['cancelled'],default=>[]}))self::reject('This request has already been processed.');
    if($status==='confirmed')self::check($s,CarbonImmutable::parse($r->starts,'Africa/Casablanca'),CarbonImmutable::parse($r->ends,'Africa/Casablanca'),$r->guests,$id);
    DB::table('reservations')->where('id',$id)->update(['status'=>$status,'updated_at'=>now()]);
 }
}