<?php
use App\Http\Controllers\Restaurant;
use App\Http\Controllers\Staff;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

Route::prefix('api')->group(function(){
 Route::get('catalog',[Restaurant::class,'catalog']);
 Route::get('token',fn()=>response()->json(['token'=>csrf_token()])->header('Cache-Control','no-store'));
 Route::post('reservations',[Restaurant::class,'reserve'])->middleware('throttle:10,1');
 Route::get('access/{path}',function(string $path){
    $login=$path===config('restaurant.entry');
    $rights=Staff::rights();
    abort_unless($login||($path==='staff'&&count($rights)),404);
    return response()->json(['login'=>$login,'access'=>$rights])->header('Cache-Control','private, no-store');
 });
 Route::post('login',function(Request $r){
    $credentials=$r->validate(['email'=>'required|email','password'=>'required|string|max:100']);
    if(!Auth::attempt($credentials)||!Staff::rights()){
        Auth::logout();
        return response()->json(['message'=>'Sign-in failed.'],422);
    }
    $r->session()->regenerate();
    return ['ok'=>true];
 })->middleware('throttle:5,1');
 Route::post('logout',function(Request $r){
    Auth::logout();$r->session()->invalidate();$r->session()->regenerateToken();
    return ['ok'=>true];
 });
 Route::get('manage/{module}',[Staff::class,'read']);
 Route::post('manage/{module}',[Staff::class,'save']);
 Route::get('images/{file}',function($file){
    $path=storage_path('app/public/'.$file);
    abort_unless(is_file($path),404);
    return response()->file($path,['Content-Type'=>'image/webp']);
 })->where('file','[a-f0-9]{32}\.webp');
});