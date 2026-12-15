<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use    App\Models\Product;

class ProductController extends Controller
{
    public function index(){
        //ดึงข้อมูลสินค้าทั้งหมดจากฐานข้อมูล
        $products = Product::all();
        //ส่งหน้าเว็บ                     แนบค่าตัวแปร $products
        return view('products.index', compact('products'));
    }
    public function create(Request $request){
        return view('products.create');
    }
    public function store(Request $request){
      Product::create([
            'name' => $request->name,
            'price' => $request->price,
            'desc' => $request->desc,
            'image' => $request->image,
        ]);

        return redirect()->route('products.index');
    }
}
