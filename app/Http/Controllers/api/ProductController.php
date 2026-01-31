<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Product\PatchRequest;
use App\Http\Requests\Product\StoreRequest;
use App\Http\Requests\Product\UpdateRequest;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return Product::paginate(100)->toResourceCollection();
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreRequest $request)
    {
        $data = $request->validated();

        return Product::create($data)->toResource()->resolve();
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {   
        $product = Product::find($id);

        return $product ? $product->toResource()->resolve() : response(status: 404);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateRequest $request, string $id)
    {
        $product = Product::find($id);
        
        if (!$product) return response(status: 404);

        $product->update($request->validated());

        return $product->toResource()->resolve();
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $product = Product::find($id);

        if (!$product) return response(status: 404);

        $product->delete(); 
        
        return response(status: 200);
    }
}
