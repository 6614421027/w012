<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class SpotifyStreamsController extends Controller
{
    //
    public function index(){
        $spotify_most_streamed = DB::table('spotify_most_streamed_2024')
            ->select('artist', DB::raw('SUM(spotify_streams) AS total_streams'))
            ->groupBy('artist')
            ->orderByDesc('total_streams')
            ->limit(5)
            ->pluck('total_streams', 'artist');
        $labels = $spotify_most_streamed->keys();
        $data = $spotify_most_streamed->values();
        return view('spotify_most_streamed_2024.spotify_most_streamed_chart',compact('labels','data'));
        }
}
