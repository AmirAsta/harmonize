<?php

namespace App\Http\Controllers\Radio;

use App\Http\Controllers\Controller;
use App\Models\Playlist;
use App\Models\Song;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class RadioController extends Controller
{
    public function dashboard()
    {
        $usersCount = User::count();
        $songsCount = Song::count();
        $playlistsCount = Playlist::count();

        $latestSongs = Song::with('user')->latest()->take(5)->get();

        return view('radio.dashboard', compact(
            'usersCount',
            'songsCount',
            'playlistsCount',
            'latestSongs'
        ));
    }

    public function uploadForm()
    {
        return view('radio.upload');
    }

    public function uploadSong(Request $request)
    {
        $request->validate([
            'song' => 'required|mimes:mp3,wav,ogg|max:20000',
            'title' => 'required|string|max:255',
        ]);

        $file = $request->file('song');

        $path = Storage::disk('arvan')->putFile('songs', $file);

        $url = Storage::disk('arvan')->url($path);

        $duration = null;

        Song::create([
            'user_id' => Auth::id(),
            'title' => $request->title,
            'file_path' => $url,
            'duration' => $duration,
        ]);

        return back()->with('success', 'فایل با موفقیت آپلود شد!')->with('url', $url);
    }
}
