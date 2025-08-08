<?php

namespace App\Http\Controllers;

use App\Models\Favorite;
use App\Models\UserChapter;
use DateTime;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Manhwa;

class ManhwaController extends Controller
{
    protected PrivateContentController $contentController;

    public function __construct()
    {
        $this->contentController = new PrivateContentController();
    }

    public function index()
    {
        $manhwas = Manhwa::get();
        return response()->json([
            'success' => true,
            'manhwa' => $manhwas,
            'total_count' => count($manhwas),
            'message' => 'Manhwa data retrieved successfully'
        ]);
    }

    public function show(Manhwa $manhwa)
    {
        $lastChapter = UserChapter::where([
            ['manhwa_id', $manhwa->id],
            ['user_id', auth()->user()->id],
        ])->latest()->first();
        $resume_ch = null;
        if (
            $lastChapter
            && $lastChapter->chapter_number
            < count($this->contentController->getChapters($manhwa))
        ) {
            $resume_ch = $lastChapter->chapter_number + 1;
        }
        return view(
            'manhwa.index',
            [
                'id' => $manhwa->id,
                'name' => $manhwa->title,
                'banner' => '/api/content/' . $manhwa->id . '/banner',
                'description' => $manhwa->description,
                'status' => $manhwa->status,
                'author' => $manhwa->author,
                'artist' => $manhwa->artist,
                'genres' => $manhwa->genres,
                'rating' => $manhwa->rating,
                'chapters' => $this->contentController->getChapters($manhwa),
                'resume_ch' => $resume_ch,
                'fav' => Favorite::where([['user_id', auth()->user()->id], ['manhwa_id', $manhwa->id]])->exists(),
            ]
        );
    }

    public function chapters(Manhwa $manhwa)
    {
        $chapters = $this->contentController->getChapters($manhwa);
        return response()->json($chapters);
    }
}
