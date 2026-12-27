<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up(): void {
  Schema::create('products',function(Blueprint $t){$t->id();$t->string('sku')->unique();$t->string('name');$t->unsignedInteger('quantity')->default(0);$t->unsignedInteger('reorder_level')->default(5);$t->timestamps();});
  Schema::create('movements',function(Blueprint $t){$t->id();$t->foreignId('product_id')->constrained();$t->integer('delta');$t->string('reason');$t->timestamps();});
 }
 public function down(): void {Schema::dropIfExists('movements');Schema::dropIfExists('products');}
};
