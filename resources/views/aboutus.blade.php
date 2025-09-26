<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>Laravel</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,600&display=swap" rel="stylesheet" />
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">

        <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
        <style>
            /* Custom CSS to set a fixed height for the carousel images */
            .carousel-item img {
                max-height: 700px; /* Set the desired height */
                object-fit: cover; /* Maintain aspect ratio and cover the container */
            }
            li a{
                /* background:rgb(17, 175, 214);
                border-radius: 4px; */
                font-size: 22px;
                /* -webkit-box-shadow: -2px -4px 43px -14px rgba(0,0,0,0.72);
                -moz-box-shadow: -2px -4px 43px -14px rgba(0,0,0,0.72);
                box-shadow: -2px -4px 43px -14px rgba(0,0,0,0.72);
                margin-right: 4px; */
                color:rgb(0, 0, 0);
            }

            .footer-links {
        list-style: none;
        padding: 0; /* Optional: Remove default padding */
        margin: 0; /* Optional: Remove default margin */
    }

    .footer-links li {
        margin-bottom: 10px; /* Optional: Add spacing between list items */
    }

        </style>
    </head>
    <body>
        {{-- <div class="relative sm:flex sm:justify-center sm:items-center min-h-screen bg-dots-darker bg-center bg-gray-100 dark:bg-dots-lighter dark:bg-gray-900 selection:bg-red-500 selection:text-white">
            @if (Route::has('login'))
                <div class="sm:fixed sm:top-0 sm:right-0 p-6 text-right z-10">
                    @auth
                        <a href="{{ url('/home') }}" class="font-semibold text-gray-600 hover:text-gray-900 dark:text-gray-400 dark:hover:text-white focus:outline focus:outline-2 focus:rounded-sm focus:outline-red-500">Home</a>
                    @else
                        <a href="{{ route('login') }}" class="font-semibold text-gray-600 hover:text-gray-900 dark:text-gray-400 dark:hover:text-white focus:outline focus:outline-2 focus:rounded-sm focus:outline-red-500">Log in</a>

                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="ml-4 font-semibold text-gray-600 hover:text-gray-900 dark:text-gray-400 dark:hover:text-white focus:outline focus:outline-2 focus:rounded-sm focus:outline-red-500">Register</a>
                        @endif
                    @endauth
                </div>
            @endif --}}

@include('header')
<div class="container-fluid mt-5 mb-5">

    <div class="row">
        <main role="main" class="container pt-5">
            <div class="starter-template">
              <h1>ግቢ ጉባኤ</h1>
              <p class="lead">

                 የከፍተኛ ትምህርት ተቋማት ተማሪዎችን ሙሉ ሰብእናን የሚገነባ ሥርዐተ ትምህርት <br>በማስተማር ዘመኑን የዋጁ ምሉዕ ኦርቶዶክሳዊ የሆኑ በቤተ ክርስቲያን አስተዳደራዊ መዋቅር የሚያገለግሉ እንዲሁም በማኅበራዊ፣ በኢኮኖሚያዊ በፖለቲካዊ እና በሀገር አስተዳደር ጉዳዮች መሪ/ንቁ ተሳታፊ አገልጋዮችን ማፍራት እና ማሠማራት
              </p>
            </div>

          </main>
    </div>
    <div class="row">

    </div>


</div>

@include('footer')
