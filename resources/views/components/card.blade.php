<!-- Movie Card -->
<div id="movie-{{ $movie['id'] }}" class="bg-white shadow rounded overflow-hidden transform hover:-translate-y-2 hover:shadow-xl transition duration-300">
    
    <img src="https://image.tmdb.org/t/p/w500/{{ $movie['poster_path'] }}" class="w-full h-80 object-cover rounded-t hover:scale-110 transition duration-500">
    
    <div class="p-4 flex flex-col">
        <h2 class="font-bold text-lg mb-2">{{ $movie['title'] }}</h2>

        <div class="flex justify-between items-center mb-2">
            <p class="text-gray-500 text-sm">Release: {{ $movie['release_date'] }}</p>
        
            <button onclick="openMovie(
                '{{ addslashes($movie['title']) }}',
                '{{ $movie['poster_path'] }}',
                '{{ addslashes($movie['overview']) }}',
                '{{ $movie['release_date'] }}'
            )" class="text-blue-600 font-bold text-sm">
                View Details
            </button>
        
        </div>

        @auth
        <button
            onclick="toggleFavorite({{ $movie['id'] }}, this)"
            class="bg-blue-500 hover:bg-blue-600 text-white py-2 rounded text-sm {{ $movie['is_favorite'] ? 'bg-red-500 hover:bg-red-600' : '' }}">
            {{ $movie['is_favorite'] ? 'Remove from Favorite' : 'Add to Favorite' }}
        </button>
        @endauth

        @guest
        <a href="/login"
           class="bg-blue-500 hover:bg-blue-600 text-white py-2 rounded text-center text-sm mt-2 inline-block">
            Login to Favorite
        </a>
        @endguest
    </div>
</div>