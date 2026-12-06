<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BookFavoriteController extends Controller
{
    private const MAX_FAVORITES_PER_USER = 3;

    public function store(Request $request, Book $book): JsonResponse
    {
        $userId = (int) $request->user()->getAuthIdentifier();

        return DB::transaction(function () use ($book, $userId) {
            $user = User::query()->lockForUpdate()->findOrFail($userId);

            if ($user->favoriteBooks()->where('books.id', $book->getKey())->exists()) {
                return response()->json([
                    'message' => 'Buku sudah ada di daftar favorit.',
                ], 409);
            }

            if ($user->favoriteBooks()->count() >= self::MAX_FAVORITES_PER_USER) {
                return response()->json([
                    'message' => 'Batas maksimal 3 buku favorit telah tercapai.',
                ], 422);
            }

            $user->favoriteBooks()->attach($book->getKey());

            return response()->json([
                'message' => 'Buku berhasil difavoritkan.',
                'data' => [
                    'book_id' => $book->getKey(),
                    'is_favorite' => true,
                ],
            ], 201);
        });
    }

    public function destroy(Request $request, Book $book): JsonResponse
    {
        $request->user()->favoriteBooks()->detach($book->getKey());

        return response()->json([
            'message' => 'Favorit berhasil dihapus.',
            'data' => [
                'book_id' => $book->getKey(),
                'is_favorite' => false,
            ],
        ]);
    }
}
