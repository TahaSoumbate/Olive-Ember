<?php
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
Artisan::command('house:owner',function(){
 if(DB::table('users')->exists())return $this->error('Owner already configured.');
 $email=$this->ask('Staff email');
 $password=$this->secret('Password (14+ characters)');
 if(!filter_var($email,FILTER_VALIDATE_EMAIL)||strlen($password)<14||strlen($password)>72)return $this->error('Invalid email or password length.');
 DB::table('users')->insert(['email'=>$email,'name'=>'Owner','password'=>Hash::make($password),'role_id'=>1]);
 $this->info('Owner created.');
});