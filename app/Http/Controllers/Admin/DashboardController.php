<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Berita;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        return view('admin.dashboard', [
            'totalBerita' => Berita::count(),
            'draftBerita' => Berita::where('status', 'draft')->count(),
            'publishedBerita' => Berita::published()->count(),
            'beritaTerbaru' => Berita::with('user:id,name')->latest()->limit(5)->get(),
        ]);
    }
}
