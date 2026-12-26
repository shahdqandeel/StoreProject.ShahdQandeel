<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;


class FrontController extends Controller
{
    
    public function index(Request $request){
        $categories = Category::all();
        $selectedCategory = $request->get('category_id');
        if($selectedCategory){
            $products = Product::where('category_id',$selectedCategory)->get();
        }else{
            $products = Product::all();
        }
        return view('home.index',compact('products','categories','selectedCategory'));
    }

    public function show($id){
        $product = Product::findOrFail($id);
        $category=Category::find($product->category_id);
        return view('home.show',compact('product','category'));
    }
}
