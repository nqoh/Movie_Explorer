@extends('layouts.app')

@section('title', 'Contact Us')

@section('content')

<div class="max-w-xl mx-auto bg-white p-8 rounded">

    <h1 class="text-2xl font-bold mb-6 text-center">Contact Me</h1>

    <form action="#" method="POST" class="space-y-4">

        <div>
            <label class="block font-medium mb-1">Full Name</label>
            <input type="text" name="name" value="Nqobile Brian" 
                class="w-full border px-3 py-2 rounded focus:outline-none focus:ring-2 focus:ring-blue-500" 
                readonly>
        </div>

        <div>
            <label class="block font-medium mb-1">Email</label>
            <input type="email" name="email" value="ngobese.nn@gmail.com" 
                class="w-full border px-3 py-2 rounded focus:outline-none focus:ring-2 focus:ring-blue-500" 
                readonly>
        </div>

        <div>
            <label class="block font-medium mb-1">Phone</label>
            <input type="text" name="phone" value="063 014 2446" 
                class="w-full border px-3 py-2 rounded focus:outline-none focus:ring-2 focus:ring-blue-500" 
                readonly>
        </div>

        <div>
            <label class="block font-medium mb-1">Social Media</label>
            <input type="text" name="social" value="https://www.linkedin.com/in/nqobile" 
                class="w-full border px-3 py-2 rounded focus:outline-none focus:ring-2 focus:ring-blue-500" 
                readonly>
        </div>

        <div>
            <label class="block font-medium mb-1">Message</label>
            <textarea name="message" placeholder="Your message..." 
                class="w-full border px-3 py-2 rounded focus:outline-none focus:ring-2 focus:ring-blue-500"></textarea>
        </div>

        {{-- <div class="text-center">
            <button type="submit" 
                class="bg-blue-500 text-white px-6 py-2 rounded hover:bg-blue-600">
                Send Message
            </button>
        </div> --}}

    </form>
</div>

@endsection