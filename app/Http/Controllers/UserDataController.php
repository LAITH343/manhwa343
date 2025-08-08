<?php

namespace App\Http\Controllers;

use App\Models\Favorite;
use App\Models\History;
use App\Models\UserChapter;
use Illuminate\Http\Request;

class UserDataController extends Controller
{
    public function getUserData(Request $request)
    {
        $fav = Favorite::get()->where('user_id', auth()->id());
        $favorites = array();
        foreach ($fav as $favorite) {
            $favorites[] = $favorite->manhwa_id;
        }
        $histories = UserChapter::get()
            ->where('user_id', auth()->user()->id)
            ->unique('manhwa_id')
            ->pluck('manhwa_id')
            ->toArray();

        return response()->json([
            'success' => true,
            'favorites' => array_values($favorites),
            'history' => array_values($histories),
            'favorites_count' => count($favorites),
            'history_count' => count($histories),
            'message' => 'User data retrieved successfully'
        ]);
    }
}
