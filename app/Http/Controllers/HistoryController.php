<?php

namespace App\Http\Controllers;

use App\Models\History;
use App\Models\UserChapter;
use Auth;
use Illuminate\Http\Request;

class HistoryController extends Controller
{
    public function completed(string $id, string $chapter)
    {
        if (UserChapter::where([['user_id', auth()->user()->id], ['manhwa_id', $id], ['chapter_number', $chapter]])->exists()) {
            return response('already added', 200);
        }
        $userChapter = new UserChapter();
        $userChapter->manhwa_id = $id;
        $userChapter->user_id = auth()->user()->id;
        $userChapter->chapter_number = $chapter;
        $userChapter->save();
        return response(null, 200);
    }
}