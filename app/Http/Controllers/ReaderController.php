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

    public function index(Manhwa $manhwa, string $chapter)
    {
        $totalChapters = count($this->contentController->getChapters($manhwa));
        $chapterData = $this->contentController->getChapterImages($manhwa, $chapter);
        $chapterInfo = $this->contentController->getChapterInfo($manhwa, $chapter);
        
        $images = $chapterData['images'] ?? [];
        $chapterName = $chapterInfo['title'] ?? null;

        return view('reader.index', [
            'name' => $manhwa->title,
            'manhwa_id' => $manhwa->id,
            'chapter_num' => $chapter,
            'chapter_name' => $chapterName != $chapter ? $chapterName : null,
            'total_chapters' => $totalChapters,
            'images' => $images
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
