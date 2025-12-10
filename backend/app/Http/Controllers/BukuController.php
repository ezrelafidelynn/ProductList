<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use Illuminate\Http\Request;

class BukuController extends Controller
{
    /**
     * Display a listing of books.
     */
    public function index(Request $request)
    {
        try {
            $perPage = $request->get('per_page', 9);
            $books = Buku::orderBy('tahun', 'desc')->paginate($perPage);
            
            return response()->json([
                'status' => 'success',
                'data' => $books->items(),
                'current_page' => $books->currentPage(),
                'last_page' => $books->lastPage(),
                'per_page' => $books->perPage(),
                'total' => $books->total(),
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to retrieve books: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Store a newly created book.
     */
    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'isbn' => 'required|string|unique:buku,isbn',
                'judul' => 'required|string|max:255',
                'pengarang' => 'required|string|max:255',
                'tahun' => 'required|integer|min:1900|max:' . date('Y')
            ]);

            $book = Buku::create($validated);
            return response()->json([
                'status' => 'success',
                'message' => 'Book created successfully',
                'data' => $book
            ], 201);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Validation failed',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to create book: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Display the specified book.
     */
    public function show($isbn)
    {
        try {
            $book = Buku::findOrFail($isbn);
            return response()->json([
                'status' => 'success',
                'data' => $book
            ]);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Book not found'
            ], 404);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to retrieve book: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Update the specified book.
     */
    public function update(Request $request, $isbn)
    {
        try {
            $book = Buku::findOrFail($isbn);

            $validated = $request->validate([
                'judul' => 'required|string|max:255',
                'pengarang' => 'required|string|max:255',
                'tahun' => 'required|integer|min:1900|max:' . date('Y')
            ]);

            $book->update($validated);
            return response()->json([
                'status' => 'success',
                'message' => 'Book updated successfully',
                'data' => $book
            ]);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Book not found'
            ], 404);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Validation failed',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to update book: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Remove the specified book.
     */
    public function destroy($isbn)
    {
        try {
            $book = Buku::findOrFail($isbn);
            $book->delete();
            return response()->json([
                'status' => 'success',
                'message' => 'Book deleted successfully'
            ]);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Book not found'
            ], 404);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to delete book: ' . $e->getMessage()
            ], 500);
        }
    }
}
