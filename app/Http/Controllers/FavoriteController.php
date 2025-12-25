<?php

namespace App\Http\Controllers;

// ============================================
// FavoriteController - app/Http/Controllers/Api/FavoriteController.php
// ============================================

use App\Http\Controllers\Controller;
use App\Models\Apartment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FavoriteController extends Controller
{
    public function index()
    {
        $favorites = Auth::user()->favorites()
            ->with('images')
            ->paginate(10);

        return response()->json($favorites);
    }

    public function toggle(Request $request)
    {
        $request->validate([
            'apartment_id' => 'required|exists:apartments,id',
        ]);

        $user = Auth::user();
        $apartmentId = $request->apartment_id;

        if ($user->favorites()->where('apartment_id', $apartmentId)->exists()) {
            $user->favorites()->detach($apartmentId);
            $message = 'Removed from favorites';
            $isFavorite = false;
        } else {
            $user->favorites()->attach($apartmentId);
            $message = 'Added to favorites';
            $isFavorite = true;
        }

        return response()->json([
            'message' => $message,
            'is_favorite' => $isFavorite,
        ]);
    }

    public function check($apartmentId)
    {
        $isFavorite = Auth::user()->favorites()
            ->where('apartment_id', $apartmentId)
            ->exists();

        return response()->json(['is_favorite' => $isFavorite]);
    }
}
