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

      @include('header')
            <section class="container" style="padding-top: 200px;">
                <div class="row">
                    <!-- Contact Form -->

                        <div class="col"></div>
                        <div class="col">
                            @if(session('success'))
                            <div class="alert alert-success">
                                {{ session('success') }}
                            </div>
                        @endif
                            <h2>Tiyake Teyiku</h2>
                            <form method="POST" action="{{ route('store_question') }}" enctype="multipart/form-data">
                                @csrf

                                <div class="form-group">
                                    <label for="question">ጥያቄዎች</label>
                                    <textarea class="form-control" id="message" name="question" rows="4" placeholder="Enter your questions" required></textarea>
                                </div>
                                <button type="submit" class="btn btn-primary">ጥያቄዎችን ይላኩ</button>
                            </form>
                        </div>
                        <div class="col"></div>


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
