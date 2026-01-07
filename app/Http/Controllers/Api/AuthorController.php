<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreauthorRequest;
use App\Http\Requests\UpdateauthorRequest;
use App\Models\Author;
use App\ResponseHelper;

class AuthorController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {

        $authors = Author::all();
        return ResponseHelper::success($authors, 'Authors retrieved successfully');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreauthorRequest $request)
    {

        $request  = $request->validated();

        $author = Author::create([
            "name"=>$request->name
        ]);

        return ResponseHelper::success($author, 'Author created successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(Author $author)
    {
        return ResponseHelper::success($author, 'Author retrieved successfully');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateauthorRequest $request, Author $author)
    {

        $request  = $request->validated();

        $author->update([
            "name"=>$request->name
        ]);
        return ResponseHelper::success($author, 'Author updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Author $author)
    {
        $author->delete();
        return ResponseHelper::success(null, 'Author deleted successfully');
    }
}
