<!DOCTYPE html>
<html lang="en">
<head>
<meta name="csrf-token" content="{{ csrf_token() }}">
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>@yield('title' ,' Movie Explore')</title>

<script src="https://cdn.tailwindcss.com"></script>

</head>

@include('components.modal')

<body class="bg-gray-100">

 @include('components.navbar')
<!-- HERO SECTION -->

<section class="text-center mt-24">

@yield('hero')  

</section>


<!-- MOVIE GRID PLACEHOLDER -->

<section class="max-w-7xl mx-auto mt-0 px-4 pb-16">
    @yield('content')
</section>


<!-- JAVASCRIPT FOR MOBILE MENU -->

<script>
    const btn = document.getElementById('menuBtn');
    const menu = document.getElementById('mobileMenu');
    btn.addEventListener('click', () => {
        menu.classList.toggle('hidden');
    });
</script>

<script>
const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

async function toggleFavorite(movieId, btn) {
    try {

        btn.innerText = "Loading...";
        const response = await fetch('/favorites/toggle', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
                'Accept': 'application/json'
            },
            body: JSON.stringify({ movie_id: movieId })
        });

        if (!response.ok) {
            const errorData = await response.json();
            alert(errorData.message || 'Request failed');
            return;
        }

        const data = await response.json();

        if (data.status === 'added') {
            btn.innerText = 'Remove from Favorite';
            btn.classList.remove('bg-blue-500');
            btn.classList.add('bg-red-500');

        } else if (data.status === 'removed') {
            btn.innerText = 'Add to Favorite';
            btn.classList.remove('bg-red-500');
            btn.classList.add('bg-blue-500');
            if (window.location.pathname === '/favorites') {
            const card = document.getElementById('movie-' + movieId);
            card.remove();

             // check remaining cards
             const remainingCards = document.querySelectorAll('[id^="movie-"]').length;

         if (remainingCards === 0) {
          const url = new URL(window.location.href);
          const currentPage = parseInt(url.searchParams.get("page")) || 1;

      if (currentPage > 1) {
        url.searchParams.set("page", currentPage - 1);
        window.location.href = url.toString();
        }

      }
       }
      }
    } catch (err) {
        console.error(err);
        alert('Network error or server not reachable');
    }
}
</script>



<script>

function openMovie(title, poster, overview, release_date) {

      document.getElementById('modalTitle').innerText = title;
      document.getElementById('modalOverview').innerText = overview;
      document.getElementById('modalPoster').src = "https://image.tmdb.org/t/p/w300" + poster;
      document.getElementById('modalDate').innerText = release_date;
      const modal = document.getElementById('movieModal');
      modal.classList.remove('hidden');
      modal.classList.add('flex');
}
    
    function closeModal() {
        const modal = document.getElementById('movieModal');
        modal.classList.remove('flex');
        modal.classList.add('hidden');
    
    }
    
    function overlayClose(event) {
      const modalBox = event.target;
     if (modalBox.id === "movieModal") {
        closeModal();
    }
}
    
    </script>

</body>
</html>