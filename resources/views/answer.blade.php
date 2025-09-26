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
            <section class="container" style="padding-top: 200px;">
                <div class="row">
                       <div class="col">
                         <h2 class="text-center">ሁሉም ጥያቄና መልሶች</h2>
                            <div style="background-color: rgb(17, 75, 141);" class="container mt-5 mb-2">
                                <div class="row">
                                    @foreach ($allanswer as $eset)
                                    <div class="col-md-4 mt-2 mb-2">
                                        <div class="card">
                                            <div class="card-body">
                                                <h5 class="card-title">{{ $eset->questions }}</h5>
                                                <p class="card-text">{{ $eset->answers }}</p>
                                                <small>Date: &nbsp;{{ $eset->created_at }}</small>

                                            </div>
                                        </div>
                                    </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
            </section>
            <br>
            <hr>
          @include('footer')
        {{-- </div> --}}
        <script src="https://kit.fontawesome.com/a076d05399.js"></script> <!-- Font Awesome Icons -->
        <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
        <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

    </body>
</html>
