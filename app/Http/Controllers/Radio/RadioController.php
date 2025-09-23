<?php

namespace App\Http\Controllers\Radio;

use App\Http\Controllers\Controller;
use App\Models\Playlist;
use App\Models\Song;
use App\Models\User;
use Illuminate\Http\Request;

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
}
