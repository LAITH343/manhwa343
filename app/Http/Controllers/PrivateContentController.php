<?php

namespace App\Http\Controllers;

use App\Models\Manhwa;
use App\Models\UserChapter;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class PrivateContentController extends Controller
{
    private string $privatePath;

    public function __construct()
    {
        $this->privatePath = storage_path('app/private');
    }

    public function getManhwaBanner(Manhwa $manhwa)
    {
        $bannerPath = $this->privatePath . DIRECTORY_SEPARATOR . $manhwa->id . DIRECTORY_SEPARATOR . 'banner.png';
        if (!File::isFile($bannerPath)) {
            return response()->json(['error' => 'Image not found'], 404);
        }

        $mimeType = File::mimeType($bannerPath);

        return response()->file($bannerPath, [
            'Content-Type' => $mimeType,
            'Cache-Control' => 'public, max-age=3600',
        ]);
    }

    /**
     * Get chapters for a specific ID
     * 
     * @param Manhwa $manhwa The folder name inside app/private
     * @return array
     */
    public function getChapters(Manhwa $manhwa): array
    {
        try {
            $basePath = $this->privatePath . DIRECTORY_SEPARATOR . $manhwa->id;

            if (!File::isDirectory($basePath)) {
                return [
                    'error' => 'Content not found',
                    'status' => 404
                ];
            }

            $chapters = [];
            $directories = File::directories($basePath);

            foreach ($directories as $chapterPath) {
                $chapterName = basename($chapterPath);
                $metadataPath = $chapterPath . DIRECTORY_SEPARATOR . 'metadata.json';

                $chapterData = [
                    'chapter_number' => (int) $chapterName,
                    'title' => null,
                    'created_at' => null,
                ];

                if (File::exists($metadataPath)) {
                    try {
                        $metadata = json_decode(File::get($metadataPath), true);
                        if (json_last_error() === JSON_ERROR_NONE) {
                            $chapterData['title'] = $metadata['title'] ?? null;
                            $chapterData['is_read'] = UserChapter::where([['user_id', auth()->user()->id], ['manhwa_id', $manhwa->id], ['chapter_number', $chapterName]])->exists();
                            $chapterData['created_at'] = $metadata['published_at'] ?? null;
                        }
                    } catch (\Exception $e) {
                    }
                }

                $chapters[] = $chapterData;
            }

            usort($chapters, function ($a, $b) {
                return $a['chapter_number'] < $b['chapter_number'];
            });

            return $chapters;

        } catch (\Exception $e) {
            return [
                'error' => 'Internal server error',
                'status' => 500
            ];
        }
    }

    /**
     * Get chapter images
     * 
     * @param Manhwa $id The folder name inside app/private
     * @param string $chapter The chapter folder name
     * @return array
     */
    public function getChapterImages(Manhwa $manhwa, string $chapter): array
    {
        try {
            $chapterPath = $this->privatePath . DIRECTORY_SEPARATOR . $manhwa->id . DIRECTORY_SEPARATOR . $chapter;

            if (!File::isDirectory($chapterPath)) {
                return [
                    'error' => 'Chapter not found',
                    'status' => 404
                ];
            }

            $images = [];
            $files = File::files($chapterPath);

            foreach ($files as $file) {
                $filename = $file->getFilename();

                if ($filename === 'metadata.json') {
                    continue;
                }

                $extension = strtolower($file->getExtension());
                $imageExtensions = ['jpg', 'jpeg', 'png', 'gif', 'webp', 'bmp', 'svg'];

                if (in_array($extension, $imageExtensions)) {
                    $images[] = $filename;
                }
            }

            usort($images, function ($a, $b) {
                $aNum = (int) pathinfo($a, PATHINFO_FILENAME);
                $bNum = (int) pathinfo($b, PATHINFO_FILENAME);
                return $aNum - $bNum;
            });

            return [
                'id' => $manhwa->id,
                'chapter' => $chapter,
                'images' => $images
            ];

        } catch (\Exception $e) {
            return [
                'error' => 'Internal server error',
                'status' => 500
            ];
        }
    }

    /**
     * Get chapter metadata/info
     * 
     * @param Manhwa $id The folder name inside app/private
     * @param string $chapter The chapter folder name
     * @return array
     */
    public function getChapterInfo(Manhwa $id, string $chapter): array
    {
        try {
            $chapterPath = $this->privatePath . DIRECTORY_SEPARATOR . $id->id . DIRECTORY_SEPARATOR . $chapter;
            $metadataPath = $chapterPath . DIRECTORY_SEPARATOR . 'metadata.json';

            if (!File::isDirectory($chapterPath)) {
                return [
                    'error' => 'Chapter not found',
                    'status' => 404
                ];
            }

            $chapterInfo = [
                'id' => $id->id,
                'chapter' => $chapter,
                'title' => null,
                'published_at' => null,
                'page_count' => 0
            ];

            if (File::exists($metadataPath)) {
                try {
                    $metadata = json_decode(File::get($metadataPath), true);
                    if (json_last_error() === JSON_ERROR_NONE) {
                        $chapterInfo['title'] = $metadata['title'] ?? null;
                        $chapterInfo['published_at'] = $metadata['published_at'] ?? null;
                    }
                } catch (\Exception $e) {
                }
            }

            $files = File::files($chapterPath);
            $imageExtensions = ['jpg', 'jpeg', 'png', 'gif', 'webp', 'bmp', 'svg'];
            $imageCount = 0;

            foreach ($files as $file) {
                $filename = $file->getFilename();

                if ($filename === 'metadata.json') {
                    continue;
                }

                $extension = strtolower($file->getExtension());
                if (in_array($extension, $imageExtensions)) {
                    $imageCount++;
                }
            }

            $chapterInfo['page_count'] = $imageCount;
            return $chapterInfo;

        } catch (\Exception $e) {
            return [
                'error' => 'Internal server error',
                'status' => 500
            ];
        }
    }

    /**
     * Get image binary data
     * 
     * @param string $id The folder name inside app/private
     * @param string $chapter The chapter folder name
     * @param string $image The image filename
     * @return \Symfony\Component\HttpFoundation\BinaryFileResponse|\Illuminate\Http\JsonResponse
     */
    public function getImage(string $id, string $chapter, string $image)
    {
        try {
            $imagePath = $this->privatePath . DIRECTORY_SEPARATOR . $id . DIRECTORY_SEPARATOR . $chapter . DIRECTORY_SEPARATOR . $image;

            $realPrivatePath = realpath($this->privatePath);
            $realImagePath = realpath($imagePath);

            if (!$realImagePath || !str_starts_with($realImagePath, $realPrivatePath)) {
                return response()->json(['error' => 'Invalid path'], 400);
            }

            if (!File::exists($imagePath) || !File::isFile($imagePath)) {
                return response()->json(['error' => 'Image not found'], 404);
            }

            $extension = strtolower(pathinfo($imagePath, PATHINFO_EXTENSION));
            $imageExtensions = ['jpg', 'jpeg', 'png', 'gif', 'webp', 'bmp', 'svg'];

            if (!in_array($extension, $imageExtensions)) {
                return response()->json(['error' => 'Invalid image file'], 400);
            }

            $mimeType = File::mimeType($imagePath);

            return response()->file($imagePath, [
                'Content-Type' => $mimeType,
                'Cache-Control' => 'public, max-age=3600',
            ]);

        } catch (\Exception $e) {
            return response()->json(['error' => 'Internal server error'], 500);
        }
    }
}