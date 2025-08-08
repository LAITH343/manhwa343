<?php

namespace App\Http\Controllers;

use App\Models\ManhwaChapter;
use App\Models\Manhwa;
use Illuminate\Http\Request;

class ReaderController extends Controller
{
    protected PrivateContentController $contentController;

    public function __construct()
    {
        $this->contentController = new PrivateContentController();
    }

    public function index(manhwa $manhwa, string $chapter)
    {
        $totalChapters = count($this->contentController->getChapters($manhwa));
        $chapterName = $this->contentController->getChapterInfo($manhwa, $chapter)['title'];
        return view('reader.index', [
            'name' => $manhwa->title,
            'chapter_num' => $chapter,
            'chapter_name' => $chapterName != $chapter ? $chapterName : null,
            'total_chapters' => $totalChapters,
        ]);
    }

    public function content(Manhwa $manhwa, string $chapter)
    {
        $chapter = $this->contentController->getChapterImages($manhwa, $chapter);
        $total_chapters = count($this->contentController->getChapters($manhwa));
        return response()->json([
            'images' => $chapter['images'],
            'manhwa_title' => $manhwa->title,
            'chapter_title' => $chapter['chapter'],
            'total_chapters' => $total_chapters,
        ]);
    }
}
