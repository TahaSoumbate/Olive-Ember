<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
 public function up(): void {
  Schema::table('product_images', fn(Blueprint $table) => $table->text('featured_photo')->nullable());
  foreach(DB::table('products')->whereNotNull('featured')->get(['id','featured']) as $product){
   DB::table('product_images')->where('product_id',$product->id)
     ->update(['featured_photo'=>'/photos/'.(15+$product->featured).'.webp']);
  }
 }
 public function down(): void {
  Schema::table('product_images', fn(Blueprint $table) => $table->dropColumn('featured_photo'));
 }
};