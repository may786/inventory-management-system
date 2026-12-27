<?php
namespace Tests\Feature;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
class InventoryTest extends TestCase{
 use RefreshDatabase;
 public function test_stock_and_history():void{
  $p=$this->postJson('/api/products',['sku'=>'A-1','name'=>'Cable','reorder_level'=>3])->assertCreated()->json();
  $id=$p['id'];$this->postJson("/api/products/$id/movements",['delta'=>10,'reason'=>'receipt'])->assertOk()->assertJsonPath('quantity',10);
  $this->postJson("/api/products/$id/movements",['delta'=>-4,'reason'=>'sale'])->assertOk()->assertJsonPath('quantity',6);
  $this->getJson("/api/products/$id/movements")->assertJsonCount(2);
  $this->postJson("/api/products/$id/movements",['delta'=>-7,'reason'=>'sale'])->assertStatus(409);
  $this->getJson('/api/products')->assertJsonPath('0.quantity',6);
 }
 public function test_invalid_product():void{$this->postJson('/api/products',['sku'=>'','name'=>'','reorder_level'=>-1])->assertUnprocessable();}
}
