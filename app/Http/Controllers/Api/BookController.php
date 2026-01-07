<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreBookRequest;
use App\Models\Book;
use App\ResponseHelper;
use Illuminate\Http\Request;

class BookController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $books = Book::all();
        return ResponseHelper::success($books, 'Books retrieved successfully.');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreBookRequest $request)
    {
        $request = $request->validated();


        if($request->hasFile('cover')){
            $path = $request->file('cover')->store('covers', 'public');
            $request['cover'] = $path;
        }


        $book = Book::create($request->all());


        return ResponseHelper::success($book, 'Book created successfully.');

    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $book = Book::find($id);

        return ResponseHelper::success($book, 'Book retrieved successfully.');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $book = Book::find($id);

        
        $request = $request->validated();

        if($request->hasFile('cover')){
            $path = $request->file('cover')->store('covers', 'public');
            $request['cover'] = $path ;
        }

        $book->update($request->all());

        return ResponseHelper::success($book, 'Book updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $book = Book::find($id);

        $book->delete();

        return ResponseHelper::success(null, 'Book deleted successfully.');
    }
}
