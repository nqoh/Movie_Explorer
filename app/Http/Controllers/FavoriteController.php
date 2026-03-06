<?php

namespace App\Http\Controllers;

use App\Models\Favorite;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class FavoriteController extends Controller
{
    public function index(){

        $favorites = Favorite::where('user_id', Auth()->id())->pluck('movie_id')->toArray();
        $perPage = 9;
        $page = request()->get('page', 1);
        $favoriteIdsPage = array_slice($favorites, ($page-1)*$perPage, $perPage);

       $movies = [];
       foreach ($favoriteIdsPage as $id) {
         $response = Http::get(env('TMDB_BASE_URL') . "/movie/{$id}", [
          'api_key' => env('TMDB_API_KEY')
        ]);

      if ($response->ok()){
           $movie = $response->json();
           $movie['is_favorite'] = true;
           $movies[] = $movie;
      } 
    }
// Simple Laravel-style paginator
    $movies = new \Illuminate\Pagination\LengthAwarePaginator(
              $movies,
              count($favorites),
              $perPage,
              $page,
              ['path' => url('/favorites')]
      );
     // Calculate total pages for Blade pagination links
     $totalPages = ceil(count($favorites) / $perPage);
     return view('pages.favorites',compact('movies','page','perPage','totalPages'));
    }


     // Add or remove favorite
     public function toggle(Request $request)
     {
    
         $userId = Auth()->id();
         $movieId = $request->movie_id;
 
         $exists = Favorite::where('user_id', $userId)
             ->where('movie_id', $movieId)
             ->first();
 
         if ($exists) {
            Favorite::where('user_id', $userId)
                 ->where('movie_id', $movieId)
                 ->delete();
 
             return response()->json(['status' => 'removed']);
         } else {
            Favorite::create([
                 'user_id' => $userId,
                 'movie_id' => $movieId,
                 'created_at' => now(),
                 'updated_at' => now()
             ]);
 
             return response()->json(['status' => 'added']);
         }
     }
}
