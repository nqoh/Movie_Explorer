<nav class="bg-gray-900 text-white w-full fixed top-0 left-0 shadow z-50">
    <div class="mx-auto px-4">
      <div class="flex items-center justify-between h-16">
  
        <!-- Logo -->
        <div class="flex-shrink-0 text-xl font-bold">
         <a href="{{ route('home') }}"> Movie Explorer </a>
        </div>
  
        <!-- Search (Center) -->
        
        <div class="hidden md:flex flex-1 justify-center pl-6">
          <form action="{{ route('home') }}" method="GET" class="w-full max-w-md relative">
      
              <input
                  type="text"
                  name="search"
                  value="{{ request('search') }}"
                  placeholder="Search movies..."
                  class="w-full pl-10 pr-4 py-2 rounded bg-gray-800 border border-gray-700 text-white placeholder-gray-400 focus:outline-none focus:border-blue-500"
              />
      
              <button
                  type="submit"
                  class="absolute  right-3 top-1/2 transform -translate-y-1/2 text-gray-400 hover:text-white"
              >
                  🔍
              </button>
      
          </form>
      </div>
  
        <!-- Desktop Menu -->
        <div class="hidden md:flex space-x-6 flex items-center">
          <a href="/" class="px-3 py-2 rounded  transition duration-200
               {{ request()->is('/') ? 'text-blue-600 font-bold border-b-2 border-blue-600' : 'text-gray-200 hover:text-blue-600' }}">Home</a>
          
            <a href="/favorites" class="px-3 py-2 rounded  transition duration-200
             {{ request()->is('favorites') ? 'text-blue-600 font-bold border-b-2 border-blue-600' : 'text-gray-200 hover:text-blue-600' }}">Favorite</a>
        
             <a href="/contact" class="px-3 py-2 rounded  transition duration-200
             {{ request()->is('contact') ? 'text-blue-600 font-bold border-b-2 border-blue-600' : 'text-gray-200 hover:text-blue-600' }}">Contact</a>
          @guest
          <a href="/login" class="px-3 py-2 rounded  transition duration-200
            {{ request()->is('login') ? 'text-blue-600 font-bold border-b-2 border-blue-600' : 'text-gray-200 hover:text-blue-600' }}">Login</a>
          @endguest
        
          @auth
          <a href="/logout" class="text-red-400 px-3 py-1 rounded hover:bg-red-600">Logout</a>
          @endauth
        </div>
  
  
        <!-- Mobile Button -->
        <div class="md:hidden">
          <button id="menuBtn">
            ☰
          </button>
        </div>
  
      </div>
    </div>
  
    <!-- Mobile Menu -->
    <div id="mobileMenu" class="hidden md:hidden px-4 pb-4">
  
      <!-- Mobile Search -->
      <div class="mb-3">
        <input
          type="text"
          placeholder="Search movies..."
          class="w-full px-4 py-2 rounded bg-gray-800 border border-gray-700"
        />
      </div>
  
      <a href="/" class="transition duration-200 block py-2
      {{ request()->is('/') ? 'text-blue-600 font-bold border-b-2 border-blue-600' : 'text-gray-200 hover:text-blue-600' }}">Home</a>
      @auth
      <a href="/favorites" class="transition duration-200 block py-2
      {{ request()->is('favorites') ? 'text-blue-600 font-bold border-b-2 border-blue-600' : 'text-gray-200 hover:text-blue-600' }}">Favorite</a>
      @endauth
      <a href="/contact" class="transition duration-200 block py-2
      {{ request()->is('contact') ? 'text-blue-600 font-bold border-b-2 border-blue-600' : 'text-gray-200 hover:text-blue-600' }}">Contact</a>

      @guest
      <a href="/login" class="py-2 transition duration-200
      {{ request()->is('login') ? 'text-blue-600 font-bold border-b-2 border-blue-600' : 'text-gray-200 hover:text-blue-600' }}">Login</a>
      @endguest
    
      @auth
      <a href="/logout" class="text-red-400 hover:text-red-500">Logout</a>
      @endauth
    </div>
  </nav>
  
