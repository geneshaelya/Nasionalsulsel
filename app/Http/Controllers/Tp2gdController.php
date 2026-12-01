<?php

namespace App\Http\Controllers;

use App\Models\Hero;
use App\Models\Tp2gdDocument;
use App\Models\Tp2gdGuide;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\StreamedResponse;

class Tp2gdController extends Controller
{
    public function index(): View
    {
        $guides = Tp2gdGuide::query()
            ->where('is_active', true)
            ->orderBy('tahap_nomor')
            ->get();

        $documents = Tp2gdDocument::query()
            ->where('is_active', true)
            ->orderBy('urutan')
            ->get();

        $calonHeroes = Hero::query()
            ->where('is_published', true)
            ->where('kategori', 'calon')
            ->get();

        return view('tp2gd.index', [
            'guides' => $guides,
            'documents' => $documents,
            'calonHeroes' => $calonHeroes,
        ]);
    }

    public function download(Tp2gdDocument $document): StreamedResponse|BinaryFileResponse
    {
        if (! $document->is_active) {
            abort(404);
        }

        $filename = str($document->judul)->slug().'.pdf';

        if (Storage::disk('public')->exists($document->file_path)) {
            return Storage::disk('public')->download($document->file_path, $filename);
        }

        $mediaPath = public_path('media/'.ltrim($document->file_path, '/'));
        if (file_exists($mediaPath)) {
            return response()->download($mediaPath, $filename);
        }

        abort(404);
    }
}
