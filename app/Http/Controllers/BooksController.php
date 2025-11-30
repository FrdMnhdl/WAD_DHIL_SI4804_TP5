<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Validator;
use App\Models\Book;
use App\Http\Resources\BookResource;

class BooksController extends Controller
{
    /**
     * ==========1===========
     * Tampilkan daftar semua buku
     */

    public function index()
    {
        $books=Book::all();
        return BookResource::collection($books);
    }

    /**
     * ==========2===========
     * Simpan buku baru ke dalam penyimpanan.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'title'=>'required|string|max255',
            'author'=>'required|string|max255',
        ]);

        if($validator->fails()){
            return response()->json([
                'message'=>'Please check your request',
                'errors'=>$validator->errors()
            ]);
        }

        $books = Book::create($validator->validated());
        return(new BookResource($books))
            ->additional(['message' => 'Item created successfully'])
            ->response()
            ->setStatusCode(201);
    }

    /**
     * =========3===========
     * Tampilkan detail buku tertentu.
     */
    public function show(string $id)
    {
        $books = Book::find($id);
        if(!$books){
            return response()->json(['message'=>'item not found']);
        }
        return new BookResource($books);
    }

    /**
     * =========4===========
     * Fungsi untuk memperbarui data buku tertentu
     */
    public function update(Request $request, string $id)
    {
        $validator = Validator::make($request->all(), [
            'title'=>'required|string|max255',
            'author'=>'required|string|max255',   
        ]);
        $books = Book::find($id);
        if(!$books){
            return response()->json([
                'message'=>'Please check your request',
                'errors'=>$validator->errors()
            ]);
        }
        $books->update($validator->validated());
        return(new BookResource($books))
              ->additional(['message'=>'Item updated successfully'])
              ->response()
              ->setStatusCode(200);
    }

    /**
     * =========5===========
     * Hapus buku tertentu dari penyimpanan.
     */
    public function destroy(string $id)
    {
        $books = Book::find($id);
        if(!$books){
            return response()->json(['message'=>'item not found']);
        }

        $books->delete();
        return response()->json(['message'=>'Item deleted successfully']);
    }

    /**
     * =========6===========
     * Ubah status ketersediaan buku (ubah field is_available)
     */
    public function borrowReturn(string $id)
    {
        $books =Book::find($id);
        if(!$books){
            return response()->json(['message'=>'item not found'], Response::HTTP_NOT_FOUND);
        }
        $books->is_available = !$books->is_available;
        $books->save();
        return response()->json([
            'message'=>'Status is updated',
            'data'=>new BookResource($books),
        ], Response::HTTP_OK);
    }
}
