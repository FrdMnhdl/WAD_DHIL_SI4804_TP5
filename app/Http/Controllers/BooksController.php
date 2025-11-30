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
         $books = Book::all();
         return BookResource::collection($books);
    }

    /**
     * ==========2===========
     * Simpan buku baru ke dalam penyimpanan.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            "title" => "required|string",
            "author" => "required|string",
            "published_year" => "required|digits:4",
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        // Create book
        $book = Book::create([
            "title" => $request->title,
            "author" => $request->author,
            "published_year" => $request->published_year,
            "is_available" => true
        ]);

        return response()->json([
            "message" => "Buku berhasil ditambahkan",
            "data" => new BookResource($book)
        ], 201);
    }

    /**
     * =========3===========
     * Tampilkan detail buku tertentu.
     */
    public function show(string $id)
    {
          $book = Book::find($id);

        if (!$book) {
            return response()->json([
                "message" => "Buku tidak ditemukan"
            ], 404);
        }

        return response()->json([
            "message" => "Detail buku",
            "data" => new BookResource($book)
        ], 200);

    }

    /**
     * =========4===========
     * Fungsi untuk memperbarui data buku tertentu
     */
    public function update(Request $request, string $id)
    {
          $book = Book::find($id);

        if (!$book) {
            return response()->json([
                "message" => "Buku tidak ditemukan"
            ], 404);
        }

        // Validasi
        $validator = Validator::make($request->all(), [
            "title" => "string",
            "author" => "string",
            "published_year" => "digits:4",
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        // Update data
        $book->update($request->all());

        return response()->json([
            "message" => "Buku berhasil diperbarui",
            "data" => new BookResource($book)
        ], 200);

    }

    /**
     * =========5===========
     * Hapus buku tertentu dari penyimpanan.
     */
    public function destroy(string $id)
    {
         $book = Book::find($id);

        if (!$book) {
            return response()->json([
                "message" => "Buku tidak ditemukan"
            ], 404);
        }

        $book->delete();

        return response()->json([
            "message" => "Buku berhasil dihapus"
        ], 200);
    }

    /**
     * =========6===========
     * Ubah status ketersediaan buku (ubah field is_available)
     */
    public function borrowReturn(string $id)
    {
        $book = Book::find($id);

        if (!$book) {
            return response()->json([
                "message" => "Buku tidak ditemukan"
            ], 404);
        }

        // Toggle status (1 → 0 atau 0 → 1)
        $book->is_available = !$book->is_available;
        $book->save();

        return response()->json([
            "message" => "Status ketersediaan buku berhasil diubah",
            "data" => new BookResource($book)
        ], 200);

    }
}
