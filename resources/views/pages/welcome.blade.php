@extends('Layouts.app') 

@section('title', 'Home | Movie Explorer')  

@section('hero')
<h1 class="text-4xl font-bold text-gray-800 uppercase">Discover Your Favorite Movies</h1>
<p class="text-gray-600 mt-2 text-sm ">
    Browse popular movies and add them to your personal favorites list.
</p>
 @endsection           


@section('content')
<div class="container mx-auto px-4 py-4">
    <h2 class="text-2xl font-bold mb-6">Popular Movies</h2>

    <div  class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6"> 
       @foreach($movies as $movie)
        <x-card :movie="$movie" />
       @endforeach
    </div>

    @if(request('search'))
    <h2 class="text-xl  flex justify-center mt-6 mb-0"> Results for: <span class="font-bold">{{ request('search') }}</span>
    </h2>
    @endif

    <div class="flex justify-center mt-10 space-x-2">

        <!-- Previous -->
        @if($page > 1)
            <a href="/?page={{ $page-1 }}{{ $search ? '&search='.$search : '' }}"
               class="px-3 py-1 bg-gray-200 rounded hover:bg-gray-300">
               Previous
            </a>
        @endif
    
        <!-- Page Numbers -->
        @for($i = 1; $i <= $totalPages; $i++)
            <a href="/?page={{ $i }}{{ $search ? '&search='.$search : '' }}"
               class="px-3 py-1 rounded
               {{ $i == $page ? 'bg-blue-500 text-white' : 'bg-gray-200 hover:bg-gray-300' }}">
               {{ $i }}
            </a>
        @endfor
    
        <!-- Next -->
        @if($page < $totalPages)
            <a href="/?page={{ $page+1 }}{{ $search ? '&search='.$search : '' }}"
               class="px-3 py-1 bg-gray-200 rounded hover:bg-gray-300">
               Next
            </a>
        @endif
    
    </div>
   
 
    
@endsection