<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Http\Requests\ProductRequest;

class ProductController extends Controller
{
    public function create(){
        return view('products.create');
    }

    public function store(ProductRequest $request){
        //dd($request->all());
        $name = $request->name;
        $description = $request->description;
        $price = $request->price;
        $img = null;

        if($request->file('img')){
            
            $img = $request->file('img')->store('img', 'public');
        }

        Product::create([
            'name' => $name,
            'description' => $description,
            'price' => $price,
            'img' => $img,
        ]);
        //dd($request->all());
        return redirect()->back()->with('message', 'Prodotto creato con successo!');
    }

    public function index(){

        $products = Product::all();
        return view('products.index', [
            'products' => $products,
        ]);
    }
}
