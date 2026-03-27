<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;


class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index() : JsonResponse
    {
        $products =  Product::all() ; 
         return response()->json($products) ;
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
        ]) ;

        $product =  Product::create($request->all()) ;
        return response()->json($product  , 201) ;

    }

    /**
     * Display the specified resource.
     */
    public function show(Product $product) : JsonResponse
    {
         return response()->json($product) ;
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Product $product) : JsonResponse
    {
        $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'sometimes|required|numeric|min:0',
        ]) ;
        $product->update($request->all()) ;

        return response()->json($product) ;
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Product $product) : JsonResponse
    {
        $product->delete() ; 
        
        return response()->json(null , 204) ;
    }
}
