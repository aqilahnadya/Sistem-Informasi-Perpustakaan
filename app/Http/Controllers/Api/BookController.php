<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Book;
use Illuminate\Http\Request;

class BookController extends Controller
{
    public function index()
    {
        $books = Book::with('category')->get();
        return response()->json(['data' => $books], 200);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:150',
            'isbn' => 'required|string|unique:books,isbn',
            'stock' => 'required|integer|min:0',
        ]);

        $book = Book::create($validated);
        return response()->json(['message' => 'Buku berhasil ditambahkan', 'data' => $book], 201);
    }

    public function show($id)
    {
        $book = Book::with('category')->find($id);
        if (!$book) return response()->json(['message' => 'Buku tidak ditemukan'], 404);
        return response()->json(['data' => $book], 200);
    }

    public function update(Request $request, $id)
    {
        $book = Book::find($id);
        if (!$book) return response()->json(['message' => 'Buku tidak ditemukan'], 404);

        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:150',
            'isbn' => 'required|string|unique:books,isbn,' . $id,
            'stock' => 'required|integer|min:0',
        ]);

        $book->update($validated);
        return response()->json(['message' => 'Data buku diperbarui', 'data' => $book], 200);
    }

    public function destroy($id)
    {
        $book = Book::find($id);
        if (!$book) return response()->json(['message' => 'Buku tidak ditemukan'], 404);

        $book->delete();
        return response()->json(['message' => 'Buku berhasil dihapus'], 200);
    }
}