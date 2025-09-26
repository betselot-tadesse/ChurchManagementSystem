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
                color:white;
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

            <nav class="navbar navbar-expand-lg  fixed-top" style="background-color: rgb(17, 75, 141); color:rgb(255, 255, 255);">
                <a class="navbar-brand" href="#" style="color:white;">
                    <img src="{{ asset('image/logo.jpg') }}" alt="Church Icon" class="mr-2" width="40" height="40" style="border-radius:50%;box-shadow: 0px 0px 28px -3px cyan;" > IYESUS CHURCH
                </a>
                <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav ml-auto" >
                        <li class="nav-item active">
                            <a class="nav-link" href="{{ url('/') }}">Home</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="about_us.html">About</a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link" href="{{ url('anser/all/question') }}">Tiyake ina Melsochu</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ url('question') }}">Tiyake Yiteyiku</a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link" href="about_us.html">Graudate Student</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#">Events</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#">Contact</a>
                        </li>
                        <li class="nav-item">
                            <a class="dropdown-item" href="{{ route('logout') }}"
                            onclick="event.preventDefault();
                                          document.getElementById('logout-form').submit();">
                             {{ __('Logout') }}
                         </a>

                         <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                             @csrf
                         </form>
                            @guest
                            @if (Route::has('login'))
                                <li class="nav-item">
                                    <a class="nav-link" href="{{ route('login') }}">{{ __('Login') }}</a>
                                </li>
                            @endif

                            @if (Route::has('register'))
                                <li class="nav-item">
                                    <a class="nav-link" href="{{ route('register') }}">{{ __('Register') }}</a>
                                </li>
                            @endif
                        @else
                            <li class="nav-item dropdown">
                                <a id="navbarDropdown" class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false" v-pre>
                                    {{ Auth::user()->name }}
                                </a>

                                <div class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                                    <a class="dropdown-item" href="{{ route('logout') }}"
                                       onclick="event.preventDefault();
                                                     document.getElementById('logout-form').submit();">
                                        {{ __('Logout') }}
                                    </a>

                                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                        @csrf
                                    </form>
                                </div>
                            </li>
                        @endguest
                        </li>
                    </ul>
                </div>
            </nav>

            <!-- Featured Section -->
             <!-- Image Slider -->
             <div id="imageSlider" class="carousel slide" data-ride="carousel">
                <ol class="carousel-indicators">
                    @foreach ($allbanner as $index => $banner)
                        <li data-target="#imageSlider" data-slide-to="{{ $index }}" class="{{ $index === 0 ? 'active' : '' }}"></li>
                    @endforeach
                </ol>
                <div class="carousel-inner">
                    @foreach ($allbanner as $index => $banner)
                        <div class="carousel-item {{ $index === 0 ? 'active' : '' }}">
                            <img src="{{ asset('/storage/banner/'.$banner['image']) }}" alt="Slider Image {{ $index + 1 }}" class="d-block w-100">
                            <div class="carousel-caption">
                                <h2>{{ $banner->title }}</h2>
                                <p>{{ $banner->description }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

                <a class="carousel-control-prev" href="#imageSlider" role="button" data-slide="prev">
                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                    <span class="sr-only">Previous</span>
                </a>
                <a class="carousel-control-next" href="#imageSlider" role="button" data-slide="next">
                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                    <span class="sr-only">Next</span>
                </a>
            </div>

            <div class="container event-details mt-4" style="box-shadow: 0px 0px 28px -3px rgba(0,0,0,0.1);">
                <div class="row">
                    <div class="col-md-8">
                        <h1>Iyesus Ye Ametu </h1>
                        <p>Date: August 20, 2023</p>
                        <p>Time: 10:00 AM - 5:00 PM</p>
                        <p>Location: Your Church Venue</p>

                        <h2>Program Schedule</h2>
                        <table class="table table-bordered">
                            <thead class="thead-dark">
                                <tr>
                                    <th>Time</th>
                                    <th>Event</th>
                                    <th>Description</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>10:00 AM - 10:30 AM</td>
                                    <td>Registration</td>
                                    <td>Welcome and registration for participants.</td>
                                </tr>
                                <tr>
                                    <td>10:30 AM - 11:00 AM</td>
                                    <td>Opening Ceremony</td>
                                    <td>Official opening of the event by key speakers.</td>
                                </tr>
                                <tr>
                                    <td>11:00 AM - 12:30 PM</td>
                                    <td>Keynote Speakers</td>
                                    <td>Engaging talks from industry experts.</td>
                                </tr>
                                <!-- Add more rows for the program schedule -->
                            </tbody>
                        </table>
                    </div>
                    <div class="col-md-4 mt-2"  >
                        <img src="beal.jpg" alt="Event Image" class="img-fluid" style="border-radius: 0.5rem;">
                        <p>Contact: event@example.com</p>
                        <p>Phone: +1 (123) 456-7890</p>
                        <a href="#" class="btn btn-primary">Register Now</a>
                    </div>
                </div>
            </div>

            <section class="container-fluid mt-5">
                <h4 class=" text-left">Advertisments</h4>
                <div class="row">
                    <!-- Left Side: Advertisements -->
                    <div class="col-md-3">
                        <div class="card">
                            <div class="card-body">
                                <img src="blog-image1.jpg" class="card-img-top" alt="Blog Image 1">
                                <div class="card-body">
                                    <h5 class="card-title">Advertisment</h5>
                                    <p class="card-text">Lorem ipsum dolor sit amet...</p>
                                    <a href="#" class="btn btn-primary">Read More</a>
                                </div>
                            </div>
                        </div>

                        <br>
                        <div class="card">
                            <div class="card-body">
                                <img src="blog-image1.jpg" class="card-img-top" alt="Blog Image 1">
                                <div class="card-body">
                                    <h5 class="card-title">Advertisment</h5>
                                    <p class="card-text">Lorem ipsum dolor sit amet...</p>
                                    <a href="#" class="btn btn-primary">Read More</a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Right Side: Blog Lists -->
                    <div class="col-md-9">
                        <h4 class=" text-center">Zena</h4>
                        <div class="row">
                            <!-- Blog Post 1 -->
                            @foreach ($allblog as $blog)
                            <div class="col-md-4">
                                <div class="card mb-4">
                                    <img src="{{ asset('/storage/blogs/'.$blog['image']) }}" style="width: 350px; height:270px;" class="card-img-top" alt="Blog Image 1">
                                    <div class="card-body">
                                        <h5 class="card-title">{{ $blog->title }}</h5>
                                        <p class="card-text">{{ $blog->description }}</p>
                                        <a href="blogs.html" class="btn btn-primary">Read More</a>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </section>
            <div class="container-fluid student-list pt-4 pb-4" style="background-color: rgb(17,75,141);">
                <h3 class=" text-center text-white">This Year Graudate Class Student Lists</h3>
                <br>
                <div class="row">
                    <div class="col-md-2">
                        <div class="card">
                            <img src="graducation.jpg" height="150px;" width="100px;" class="card-img-top" alt="Student Image">
                            <div class="card-body">
                                <h5 class="card-title">John Doe</h5>
                                <p class="card-text">Gender: Male</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="card">
                            <img src="student2.jpg" class="card-img-top" alt="Student Image">
                            <div class="card-body">
                                <h5 class="card-title">Jane Smith</h5>
                                <p class="card-text">Gender: Female</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="card">
                            <img src="student3.jpg" class="card-img-top" alt="Student Image">
                            <div class="card-body">
                                <h5 class="card-title">Alex Johnson</h5>
                                <p class="card-text">Gender: Male</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="card">
                            <img src="student3.jpg" class="card-img-top" alt="Student Image">
                            <div class="card-body">
                                <h5 class="card-title">Alex Johnson</h5>
                                <p class="card-text">Gender: Male</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="card">
                            <img src="student3.jpg" class="card-img-top" alt="Student Image">
                            <div class="card-body">
                                <h5 class="card-title">Alex Johnson</h5>
                                <p class="card-text">Gender: Male</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="card">
                            <img src="student3.jpg" class="card-img-top" alt="Student Image">
                            <div class="card-body">
                                <h5 class="card-title">Alex Johnson</h5>
                                <p class="card-text">Gender: Male</p>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-2 pt-4">
                        <div class="card">
                            <img src="student3.jpg" class="card-img-top" alt="Student Image">
                            <div class="card-body">
                                <h5 class="card-title">Alex Johnson</h5>
                                <p class="card-text">Gender: Male</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <h2 class=" text-center mt-5">ISETOCH</h2>
            <div style="background-color: rgb(17, 75, 141);" class="container mt-5 mb-2">
                <div class="row">
                    @foreach ($allesetoch as $eset)
                    <div class="col-md-4">
                        <div class="card">
                            <div class="card-body">
                                <h5 class="card-title">{{ $eset->title }}</h5>
                                <p class="card-text">{{ $eset->description }}</p>
                            </div>
                        </div>
                    </div>
                    @endforeach

                </div>
            </div>

            <h2 class=" text-center mt-5">ALAMAWOCH</h2>
            <div style="background-color: rgb(17, 75, 141);" class="container mt-5 mb-2">
                <div class="row">
                    @foreach ($allalama as $alama)

                    <div class="col-md-4">
                        <div class="card">
                            <div class="card-body">
                                <p class="card-text">
                                     {{ $alama->description }}
                                </p>
                            </div>
                        </div>
                    </div>
                    @endforeach

                </div>
            </div>

            <h2 class="text-center mt-5 mr-">KIDUSAN ABATOCHACHIN</h2>
            <div class="row">
                <div class="col"></div>
                <div class="col text-center">
                    <img src="{{ asset('image/አቡነ-ማትያስ.png') }}" alt="Snow" style="width:350px;">
                </div>
                <div class="col"></div>
            </div>
            <div class="container mt-5" back>
                <div class="row">
                    <div class="column">
                      <img src="{{ asset('image/አቡነ-መርቆሬዎስ1-216x300.png') }}" alt="Snow" style="width:100%">
                    </div>
                    <div class="column">
                      <img src="{{ asset('image/አቡነ-ባስልዮስ-228x300.png') }}" alt="Forest" style="width:100%">
                    </div>
                    <div class="column">
                      <img src="{{ asset('image/አቡነ-ተክለ-ሃይማኖት-229x300.png') }}" alt="Mountains" style="width:100%">
                    </div>
                    <div class="column">
                        <img src="{{ asset('image/አቡነ-ቴዎፍሎስ-225x300.png') }}" alt="Mountains" style="width:100%">
                    </div>
                    <div class="column">
                        <img src="{{ asset('image/አቡነ-ጳውሎስ-211x300.png') }}" alt="Mountains" style="width:100%">
                    </div>
                  </div>
            </div>
            <div class="container mt-5">
                <div class="row">
                    <div class="col">
                        <p>
                           <h2> ሥራህን ሥራ</h2><br>
                           ጌታ ለእያንዳንዱ ሰው ሥራ ሰጥቶታል ያንን መራት የእሱ ፈንታ ነው። ቢቻለው እሱን ማገድ የዲያብሎስ ሥራ ነዉ።በእርግጥ ሥራውን እግዚአብሔር እንደሰጠህ ያህል ሰይጣን ሊያግድህ ይሞክራል። ሌላ ነገር በበለጠ ደስ የሚያሰኝ ሊያቀርብልህ ይጥራል። በዓለማዊ ተስፋዎች ያባብልሃል የሐሜት ጎርፍ ያስወርድብሃል። ደራሲያን ኦንዲጠይቁህ እጅግ
                           ስመ ጥሩ ሰዎችም በክፋ እንዲናገሩብህ ይጠቀምባቸዋል። ጲላጦስ፥ሄሮድስ፥ሐናንያ፥ቀያፋ ሁሉም በአንተ ላይ ያድማሉ . . . አንተ ግን በጸና ውሳኔ በማያወላውል ቅናት በመጨረሻ ላደርገው የሰጠኸኝን ሥራ ፈፀምኩ ሃይማኖቴንም ጠበቅሁ ለማለት እስክትችል ድረስ የሕይወትህን ዓላማ እና የተፈጠርክበትንም ግብ ተከተል።

                        </p>
                    </div>
                    <div class="col"></div>
                    <div class="col">
                        <img src="{{ asset('image/abune-gorgorios-2-238x300.jpg') }}" alt="Snow" style="width:280px; ">
                        <p class="text-center">አባ ጎርጎርዮስ ካልዕ
                          <br>  የሸዋ ሊቀ ጳጳስ ፩፱፫፪፡፩፱፰፪ ዓ.ም.
                            </p>
                    </div>
                </div>
            </div>
            <!-- Contact Section -->
            <section class="container mt-5">
                <div class="row">
                    <!-- Contact Form -->
                    <div class="col-md-6">
                        @if(session('success'))
                            <div class="alert alert-success">
                                {{ session('success') }}
                            </div>
                        @endif
                        <h2>Contact Us</h2>
                        <form method="POST" action="{{ route('contact_us') }}" enctype="multipart/form-data">
                            @csrf
                            <div class="form-group">
                                <label for="name">Name</label>
                                <input type="text" class="form-control" id="name" placeholder="Enter your name" name="name">
                            </div>
                            <div class="form-group">
                                <label for="email">Email</label>
                                <input type="email" class="form-control" id="email" placeholder="Enter your email" name="email">
                            </div>
                            <div class="form-group">
                                <label for="header_text">Title</label>
                                <input type="text" class="form-control" id="header" placeholder="Enter header text" name="header_text">

                            </div>
                            <div class="form-group">
                                <label for="message">Message</label>
                                <textarea class="form-control" id="message" name="message" rows="4" placeholder="Enter your message"></textarea>
                            </div>
                            <button type="submit" class="btn btn-primary">Send Message</button>
                        </form>
                    </div>

                    <!-- Map of the Church -->
                    <div class="col-md-6">
                        <!-- Replace the iframe src with the actual embedded map URL -->
                        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d1215.9653406605444!2d39.27413642511176!3d8.54771628879012!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x164b1f7bdf9376d3%3A0x7ebb0622825d27a8!2sNazret%20Eyesus%20Church!5e0!3m2!1sen!2set!4v1691792393048!5m2!1sen!2set" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>            </div>
                </div>
            </section>

            <br>
            <hr>
            <footer class="footer pt-3 pb-5" style="background-color: rgb(17, 75, 141);">
                <div class="container">
                    <div class="row">

                        <div class="col-md-4">
                            <h4 class="footer-logo"><img src="{{ asset('image/logo.jpg') }}" alt="Church Icon" class="mr-2" width="50" height="50" style="border-radius:50%;box-shadow: 0px 0px 28px -3px rgb(9, 174, 224);" >
                                Iyesus Church</h4>
                            <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed ut perspiciatis unde omnis iste natus error sit voluptatem accusantium doloremque laudantium.</p>
                        </div>
                        <div class="col-md-4">
                            <h4>Quick Links</h4>
                            <ul class="footer-links">
                                <li><a href="#">Home</a></li>
                                <li><a href="#">About Us</a></li>
                                <li><a href="#">Events</a></li>
                                <li><a href="#">Contact</a></li>
                            </ul>
                        </div>
                        <div class="col-md-4">
                            <h4>Connect With Us</h4>
                            <ul class="footer-social-icons list-inline">
                                <li class="list-inline-item text-danger"><a href="#"><i class="fab fa-facebook-f"></i></a></li>
                                <li class="list-inline-item"><a href="#"><i class="fab fa-twitter"></i></a></li>
                                <li class="list-inline-item"><a href="#"><i class="fab fa-instagram"></i></a></li>
                                <li class="list-inline-item"><a href="#"><i class="fab fa-youtube"></i></a></li>
                                <li class="list-inline-item"><a href="#"><i class="fab fa-linkedin"></i></a></li>
                                <li class="list-inline-item"><a href="#"><i class="fab fa-tiktok"></i></a></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </footer>
        {{-- </div> --}}
        <script src="https://kit.fontawesome.com/a076d05399.js"></script> <!-- Font Awesome Icons -->
        <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
        <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

    </body>
</html>
