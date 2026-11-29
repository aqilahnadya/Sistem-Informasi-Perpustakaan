<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Loan;
use App\Models\LoanItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LoanController extends Controller
{
    public function index()
    {
        $loans = Loan::with(['member', 'user:id,name', 'items.book'])->get();
        return response()->json(['data' => $loans], 200);
    }

    public function store(Request $request)
    {
        $request->validate([
            'member_id' => 'required|exists:members,id',
            'loan_date' => 'required|date',
            'items' => 'required|array|min:1',
            'items.*.book_id' => 'required|exists:books,id',
            'items.*.quantity' => 'required|integer|min:1',
        ]);

        return DB::transaction(function () use ($request) {
            foreach ($request->items as $item) {
                $book = Book::find($item['book_id']);
                if ($book->stock < $item['quantity']) {
                    return response()->json([
                        'message' => "Stok buku '{$book->title}' tidak mencukupi (Sisa stok: {$book->stock})."
                    ], 422);
                }
            }

            $loan = Loan::create([
                'member_id' => $request->member_id,
                'user_id' => $request->user()->id,
                'loan_date' => $request->loan_date,
                'status' => 'borrowed',
            ]);

            foreach ($request->items as $item) {
                LoanItem::create([
                    'loan_id' => $loan->id,
                    'book_id' => $item['book_id'],
                    'quantity' => $item['quantity'],
                ]);

                $book = Book::find($item['book_id']);
                $book->decrement('stock', $item['quantity']);
            }

            return response()->json([
                'message' => 'Peminjaman berhasil dicatat dan stok diperbarui',
                'data' => $loan->load('items.book')
            ], 201);
        });
    }

    public function returnBooks($id)
    {
        $loan = Loan::with('items')->find($id);

        if (!$loan) {
            return response()->json(['message' => 'Data peminjaman tidak ditemukan'], 404);
        }

        if ($loan->status === 'returned') {
            return response()->json(['message' => 'Buku pada transaksi ini sudah dikembalikan sebelumnya'], 422);
        }

        DB::transaction(function () use ($loan) {
            $loan->update([
                'status' => 'returned',
                'return_date' => now()->toDateString(),
            ]);

            foreach ($loan->items as $item) {
                Book::where('id', $item->book_id)->increment('stock', $item->quantity);
            }
        });

        return response()->json([
            'message' => 'Pengembalian buku berhasil dan stok telah dipulihkan',
            'data' => $loan->fresh('items.book')
        ], 200);
    }
}