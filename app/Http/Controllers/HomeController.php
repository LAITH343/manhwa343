<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Manhwa;
use App\Models\Favorite;
use App\Models\UserChapter;

class HomeController extends Controller
{
    public function index()
    {
        $library = Manhwa::get();
        $favorites = Favorite::where('user_id', auth()->id())->pluck('manhwa_id')->toArray();
        $history = UserChapter::where('user_id', auth()->id())->get()->unique('manhwa_id')->pluck('manhwa_id')->toArray();

        return view("home.index", compact('library', 'favorites', 'history'));
    }
}
