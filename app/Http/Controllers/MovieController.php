<?php

namespace App\Http\Controllers;

use App\Models\Favorite;
use Illuminate\Support\Facades\Http;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MovieController extends Controller
{
    public function index(Request $request)
    {
        $page = max(1, min($request->get('page', 1), 5));

        $search = $request->get('search');

       if ($search) {
          $response = Http::get(env('TMDB_BASE_URL').'/search/movie', [
            'api_key' => env('TMDB_API_KEY'),
            'query' => $search,
            'page' => $page
        ]);

       } else {
         $response = Http::get(env('TMDB_BASE_URL').'/movie/popular', [
            'api_key' => env('TMDB_API_KEY'),
            'page' => $page
        ]);
     }

       $data = $response->json();

       $movies = $data['results'];

       $favoriteIds = [];
       if (Auth::check()) {
           $favoriteIds = Favorite::where('user_id', Auth::id())->pluck('movie_id')->toArray();
       }
      // Add 'is_favorite' flag to each movie
      foreach ($movies as &$movie) {
       $movie['is_favorite'] = in_array($movie['id'], $favoriteIds);
      }
    
      $movies = collect($movies)->take(9);
      
      $totalPages = 5;

      return view('pages.welcome', compact('movies', 'page','totalPages', 'search'));
    }
}
