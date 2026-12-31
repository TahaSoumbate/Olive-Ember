<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder {
 public function run(): void {
  DB::transaction(function(){
   $modules=['reservations','products','categories','music','business','hours','inquiries','staff'];
   foreach($modules as $m) DB::table('permissions')->insert(['name'=>$m]);
   foreach(['Owner'=>$modules,'Manager'=>array_slice($modules,0,7),'Reservations'=>['reservations','inquiries'],'Menu'=>['products','categories']] as $name=>$rights){
    $role=DB::table('roles')->insertGetId(compact('name'));
    foreach($rights as $right)DB::table('role_permission')->insert(['role_id'=>$role,'permission_id'=>array_search($right,$modules)+1]);
   }
   DB::table('businesses')->insert(['name'=>'Olive & Ember']);
   DB::table('business_settings')->insert(['business_id'=>1,'capacity'=>32,'minutes'=>90,'headline'=>'Where flavour','story'=>'At Olive & Ember, dinner begins at the mouth of the oven. Dough stretches by hand, tomatoes blister and the first plates arrive to share. Settle into the velvet, tell us how you like your coffee and stay for the last set.','booking'=>true]);
   $genres=['Jazz Evening','Acoustic Sessions','Soul & Funk','Bossa Nova','Live Jazz','World Sounds','Sunday Lounge'];
   $notes=['Saxophone floats over a walking bass line.','An acoustic guitar and a voice, close to the tables.','Electric bass and soulful vocals carry the groove.','A quiet duet set to Brazilian rhythms.','A brass-led quintet trades solos after dinner.','Interlocking hand drums fill the room.','A slow selection of vinyl for the end of the week.'];
   foreach(['Monday','Tuesday','Wednesday','Thursday','Friday','Saturday','Sunday'] as $i=>$day){
    DB::table('opening_hours')->insert(['day'=>$day,'business_id'=>1,'opens'=>'18:00','closes'=>'23:30']);
    $id=DB::table('music_events')->insertGetId(['genre'=>$genres[$i],'format'=>$i===6?'Vinyl DJ set':'Live set','description'=>$notes[$i],'photo'=>'/photos/'.($i+9).'.webp','alt'=>$genres[$i].' in the candlelit dining room']);
    DB::table('music_schedule')->insert(['day'=>$day,'event_id'=>$id,'starts'=>'20:00','ends'=>'22:00']);
   }
   foreach(['Starters','Main Courses','Wood-fired Pizzas','Pasta','Salads','Desserts','Hot Drinks','Cold Drinks','Specialities'] as $name) DB::table('categories')->insert(compact('name'));
   foreach(json_decode(file_get_contents(__DIR__.'/menu.json'),true) as $i=>$row){
    $id=DB::table('products')->insertGetId($row);
    DB::table('product_images')->insert(['product_id'=>$id,'photo'=>'/photos/'.($i+22).'.webp','alt'=>$row['name'],'featured_photo'=>$row['featured']?'/photos/'.(15+$row['featured']).'.webp':null]);
    if($row['category_id']==3) DB::table('product_options')->insert(['product_id'=>$id,'name'=>'Extra mozzarella','price'=>15]);
   }
  });
 }
}