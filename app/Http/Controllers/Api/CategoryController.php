<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCategoryRequest;
use App\Http\Requests\UpdateCategoryRequest;
use App\Models\Category;
use App\ResponseHelper;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {

        $categories = Category::all();
        return ResponseHelper::success($categories, 'Categories retrieved successfully');

    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreCategoryRequest $request)
    {

        $request = $request->validated();
        
        
        $path = null;

        if($request->hasFile('image')){
            $path = $request->file('image')->store('category','public');
        }

        $categories = Category::create([
            "name"=>$request->name,
            "image"=>$path ? asset('storage/category/' . $path) : null 
        ]);

        return ResponseHelper::success($categories, 'Category created successfully');

    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $categories = Category::find($id);
        return ResponseHelper::success($categories, 'Category retrieved successfully');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateCategoryRequest $request, string $id)
    {

        $request = $request->validated();


        $categories = Category::find($id);

        $path = null;

        if($request->hasFile('image')){
            $path = $request->file('image')->store('category','public');
        }

        $categories->update([
            "name"=>$request->name,
            "image"=>$path ? asset('storage/category/' . $path) : $request->image 
        ]);
       
        return ResponseHelper::success($categories, 'Category updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $categories = Category::find($id);
        $categories->delete();
        return ResponseHelper::success(null, 'Category deleted successfully');
    }
}
