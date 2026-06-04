<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class PublicController extends Controller
{
    public function create(Request $request){
        //dd($request->all());
        $name = $request->name;
        $description = $request->description;
        $price = $request->price;

        Product::create([
            'name' => $name,
            'description' => $description,
            'price' => $price,
        ]);
        //dd($request->all());
        return redirect()->back();
    }

    public function index(){

        $products = Product::all();
        return view('products.index', [
            'products' => $products,
        ]);
    }
}
