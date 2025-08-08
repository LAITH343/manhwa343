<?php

namespace App\Http\Controllers;

use App\Models\Favorite;
use Illuminate\Http\Request;

class FavoritesController extends Controller
{
    public function index()
    {
        //
    }

    public function createOrDestroy(Request $request)
    {
        $request->validate([
            'manhwa_id' => 'required|string',
            'action' => 'required|in:add,remove'
        ]);

        $manhwaId = $request->manhwa_id;
        $action = $request->action;

        if ($action === 'add') {
            if (Favorite::where([['manhwa_id', $manhwaId], ['user_id', auth()->user()->id]])->exists()) {
                return response()->json([
                    'status' => '400',
                    'message' => 'already marked'
                ]);
            }
            $fav = new Favorite();
            $fav->manhwa_id = $manhwaId;
            $fav->user_id = auth()->user()->id;
            $fav->save();

            return response()->json([
                'success' => true,
                'action' => 'added',
                'manhwa_id' => $manhwaId,
                'message' => 'Added to favorites successfully'
            ]);

        } else {
            if (!Favorite::where([['manhwa_id', $manhwaId], ['user_id', auth()->user()->id]])->exists()) {
                return response()->json([
                    'status' => '400',
                    'message' => 'not in favorite'
                ]);
            }
            $fav = Favorite::where('manhwa_id', $manhwaId)->first();
            $fav->delete();

            return response()->json([
                'success' => true,
                'action' => 'removed',
                'manhwa_id' => $manhwaId,
                'message' => 'Removed from favorites successfully'
            ]);
        }
    }
}