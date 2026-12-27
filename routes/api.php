<?php
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
Route::get('/products',fn()=>DB::table('products')->orderBy('sku')->get());
Route::post('/products',function(Request $request){
 $data=$request->validate(['sku'=>'required|string|max:50|unique:products,sku','name'=>'required|string|max:120','reorder_level'=>'required|integer|min:0|max:100000']);
 $id=DB::table('products')->insertGetId($data+['quantity'=>0,'created_at'=>now(),'updated_at'=>now()]);
 return response()->json(DB::table('products')->find($id),201);
});
Route::post('/products/{id}/movements',function(Request $request,int $id){
 $data=$request->validate(['delta'=>'required|integer|not_in:0|min:-100000|max:100000','reason'=>'required|string|max:120']);
 return DB::transaction(function()use($data,$id){
  $p=DB::table('products')->find($id);abort_if(!$p,404);
  $changed=DB::table('products')->where('id',$id)->where('quantity','>=',max(0,-$data['delta']))->increment('quantity',$data['delta'],['updated_at'=>now()]);
  abort_if(!$changed,409,'Insufficient stock');
  DB::table('movements')->insert(['product_id'=>$id,'delta'=>$data['delta'],'reason'=>$data['reason'],'created_at'=>now(),'updated_at'=>now()]);
  return response()->json(DB::table('products')->find($id));
 });
})->whereNumber('id');
Route::get('/products/{id}/movements',fn(int $id)=>DB::table('movements')->where('product_id',$id)->orderByDesc('id')->get())->whereNumber('id');
