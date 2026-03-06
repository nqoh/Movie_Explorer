# Movie Explorer

This project is a movie browsing application built for the Aglet technical assessment.

## Tech Stack

- Laravel 12 PHP
- PHP 8.2
- Blade Templates
- TailwindCSS
- MySQL / MariaDB  you can use sqlite or MySQL config it on .env file
- TMDB API (https://developers.themoviedb.org/3)
- JavaScript (vanilla for modal, search, toggle favorites)

## Features

- **Full-stack implementation:** Laravel backend + Blade frontend
- **Responsive UI:** TailwindCSS, mobile-friendly, fixed navbar
- **Favorites system:** Only logged-in users can add/remove favorites
- **Modal movie details:** View movie info without leaving page
- **Search with live updates:** Debounced search using fetch API
- **Pagination:** 9 movies per page, with Laravel-style numbered links

## UX Enhancements

- Favorite movies update without page refresh
- Removing the last movie redirects to previous page

## Installation / Setup

1. Clone repository    
2. Run composer install `composer install`
3. Create .env file or in your terminal run this `cp .env.example .env`
4. Add TMDB API key eg `TMDB_API_KEY=your_api_key &  TMDB_BASE_URL=https://api.themoviedb.org/3`
5. Run migrations   `php artisan migrate`
6. Run seeder `php artisan db:seed`
7. Run `php artisan serve`

## Default Login

Username: jointheteam  
Email: jointheteam@aglet.co.za  
Password: @TeamAglet