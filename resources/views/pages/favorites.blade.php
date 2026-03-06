@extends('layouts.app')

@section('title', 'Favorite | Movie Explorer')  


@section('hero')
<h1 class="text-2xl lg:text-4xl font-bold text-gray-800 uppercase">Your Favorite Movies</h1>
 @endsection    

@section('content')
<h2 class="text-2xl font-bold mb-4">My Favorites</h2>

@if ($movies->isEmpty())
<div  class="flex justify-center my-20">
    <p class="text-gray-500 text-4xl flex justify-center iterm-center">You have no favorite movies yet.</p>
</div>    
@endif

<div class="grid grid-cols-1 md:grid-cols-3 gap-6">
    @foreach($movies as $movie)
      <x-card :movie="$movie" />
    @endforeach
</div>

<div class="flex justify-center mt-10 space-x-2">

  <!-- Previous -->
  @if($page > 1)
      <a href="/favorites?page={{ $page-1 }}"
         class="px-3 py-1 bg-gray-200 rounded hover:bg-gray-300">
         Previous
      </a>
  @endif

  <!-- Page Numbers -->
  @for($i = 1; $i <= $totalPages; $i++)
      <a href="/favorites?page={{ $i }}"
         class="px-3 py-1 rounded
         {{ $i == $page ? 'bg-blue-500 text-white' : 'bg-gray-200 hover:bg-gray-300' }}">
         {{ $i }}
      </a>
  @endfor

  <!-- Next -->
  @if($page < $totalPages)
      <a href="/favorites?page={{ $page+1 }}"
         class="px-3 py-1 bg-gray-200 rounded hover:bg-gray-300">
         Next
      </a>
  @endif

</div>

@endsection