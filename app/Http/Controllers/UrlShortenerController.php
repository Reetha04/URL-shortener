<?php

namespace App\Http\Controllers;

use App\Models\ShortenedUrl;
use Illuminate\Http\Request;
use Illuminate\Support\Str;


class UrlShortenerController extends Controller
{
    public function index()
    {
        $urls = ShortenedUrl::latest()->get();
        return view('welcome', compact('urls'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'original_url' => 'required|url'
        ]);

        $shortCode = Str::random(6);

        ShortenedUrl::create([
            'original_url' => $request->original_url,
            'short_code' => $shortCode
        ]);

        return redirect('/')->with('short_url', url('/'.$shortCode));
    }

    public function redirect($code)
    {
        $url = ShortenedUrl::where('short_code', $code)->firstOrFail();
        $url->increment('click_count');
        return redirect($url->original_url);
    }
}
