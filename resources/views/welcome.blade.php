<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title> ግቢ ጉባኤ</title>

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

            <div class="container event-details mt-4">
                <h2 class="text-center text-dark"><b>በዓላቶች</b></h2>
                <div class="row">
                    @foreach ($events as $event)
                    <div class="col-md-4" style="box-shadow: 0px 0px 28px -3px rgba(150, 17, 17, 0.1);">
                        <h1 class="pt-1 text-center" style="color:rgb(243, 243, 243); background:rgb(51, 202, 240); color:rgb(41, 5, 5);">{{ $event->title }} </h1><br>
                        <p> <b> Date: {{ $event->start_date}} - {{ $event->end_date}} </b></p>
                        <p> <i> <b>Time: </b>{{ $event->start_time}} - {{ $event->end_time}} </i> </p>
                        <p><b> Description: </b> {{ $event->description }}</p>
                        <div class="text-right">{{ $event->created_at }}</div>
                    </div> &nbsp;
                    @endforeach

                </div>
            </div>
        </div>

        <section class="container-fluid mt-5 pt-5 pb-5" style="background:rgb(51, 202, 240);">
            <h2 class=" text-center text-dark"><b>ማስታወቂዎች</b> </h2>
        <div class="row">
            <div class="col-md-9">
                <div class="row">
                    <!-- Blog Post 1 -->
                    @foreach ($adv as $ad)
                    <div class="col-md-4 d-flex pb-2 pt-2">
                        <div class="card flex-fill">
                            <img src="{{ asset('/storage/advertisements/'.$ad['image']) }}" style="width: 100%; height:190px;" class="card-img-top" alt="Blog Image 1">
                            <div class="card-body d-flex flex-column">
                                <h5 class="card-title"> <b>{{ $ad->title }}</b> </h5>
                                <p class="card-text">{{ $ad->description }}</p>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>


                <section class="container-fluid mt-5" >
                    <h2 class=" text-center text-dark"><b>ዜና</b> </h2>
                <div class="row">
                    <div class="col-md-9">
                        <div class="row">
                            <!-- Blog Post 1 -->
                            @foreach ($allblog as $blog)
                            <div class="col-md-4 d-flex pb-2 pt-2">
                                <div class="card flex-fill">
                                    <img src="{{ asset('/storage/blogs/'.$blog['image']) }}" style="width: 350px; height:270px;" class="card-img-top" alt="Blog Image 1">
                                    <div class="card-body d-flex flex-column">
                                        <h5 class="card-title"> <b>{{ $blog->title }}</b> </h5>
                                        <p class="card-text">{{ $blog->description }}</p>
                                        <a href="blogs.html" class="btn" style="background:rgb(51, 202, 240);">Read More</a>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </section>
            <div id="temeraki" class="container-fluid student-list pt-4 pb-4" style="background-color: rgb(51, 202, 240); color:rgb(41, 5, 5);">
                <h2 class=" text-center text-dark"><b>የዚህ አመት ተመራቂ ተማሪዎች</b> </h2>
                <br>
                <div class="container marketing">

                    <!-- Three columns of text below the carousel -->
                    <div class="row">
                      <div class="col-lg-4">
                        <label for="" class=" text-center" style=" width:150px; height:150px; background-color:aliceblue; border-radius:50%;" >
                           <h1 class="mt-5">{{ $allstudent }}</h1>
                        </label>
                        <h2 class="text-dark">All graducation students</h2>
                      </div><!-- /.col-lg-4 -->
                      <div class="col-lg-4">
                        <label for="" class=" text-center" style=" width:150px; height:150px; background-color:aliceblue; border-radius:50%;" >
                            <h1 class="mt-5">{{ $oromicbach }}</h1>
                         </label>                        <h2 class="text-dark">Amahric bach</h2>
                      </div><!-- /.col-lg-4 -->
                      <div class="col-lg-4">
                        <label for="" class=" text-center" style=" width:150px; height:150px; background-color:aliceblue; border-radius:50%;" >
                            <h1 class="mt-5">{{ $amahricbach }}</h1>
                         </label>                        <h2 class="text-dark">Oromic bach</h2>
                      </div><!-- /.col-lg-4 -->
                    </div><!-- /.row -->
                  </div>
            </div>
            <div class="container-fluid pb-5" style="background-color:rgb(235, 241, 243);;color:rgb(0, 0, 0);">
                <h2 class="text-center mt-5">የማኅበረ ቅዱሳን ርዕይ</h2>
                <h2 class="text-center">
                    “ቤተ ክርስቲያን ሁለንተናዊ የመሪነት ሚናዋን ስትወጣ ማየት”
                </h2>
            </div>
                <div class="container-fluid pb-5" style="background-color:rgb(235, 241, 243);color:rgb(0, 0, 0);">

                <h2 class="text-center mt-5">የማኅበረ ቅዱሳን ተልዕኮ</h2>
                <div class="container">
                <h2 class="text-center">
                    “ለቤተ ክርስቲያን ተልዕኮ መሳካት እና ለሕልውናዋ የሚተጋ፣ የተደራጀ ፣ ምሉዕ ኦርቶዶክሳዊ፤ ርቱዕ ዘመናዊ፤ ሁለገብ መሪ ትውልድ ማፍራት እና ማሰማራት፣”
                </h2>
                </div>
            </div>

            <h2 class=" text-center mt-5"> <b> የማኅበረ ቅዱሳን እሴቶች</b> </h2>
            <div style="background-color:rgb(235, 241, 243);" class="container-fluid mt-5 mb-2">
                <div class="row">
                    @foreach ($allesetoch as $eset)
                    <div class="col-md-4 d-flex pb-2 pt-2">
                        <div class="card flex-fill">
                            <div class="card-body d-flex flex-column">
                                <h5 class="card-title"> <b>{{ $eset->title }}</b> </h5>
                                <p class="card-text flex-grow-1">{{ $eset->description }}</p>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>

            </div>

            <h2 class=" text-center mt-5"> <b>የማኅበረ ቅዱሳን አላማዎች </b> </h2>
            <div style="background-color: rgb(235, 241, 243);" class="container  mt-5 mb-2">
                <div class="row">
                    @foreach ($allalama as $alama)

                    <div class="col-md-4 d-flex pb-2 pt-2">
                        <div class="card flex-fill">
                            <div class="card-body d-flex flex-column">
                                <p class="card-text">
                                     {{ $alama->description }}
                                </p>
                            </div>
                        </div>
                    </div>
                    @endforeach

                </div>
            </div>

            <h2 class="text-center mt-5 mr-">ቅዱሳን አባቶች</h2>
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
                      <img src="{{ asset('image/አቡነ-ባስልዮስ-228x300.png') }}" alt="Forest" style="width:100%">
                    </div>
                    <div class="column">
                        <img src="{{ asset('image/አቡነ-ቴዎፍሎስ-225x300.png') }}" alt="Mountains" style="width:100%">
                    </div>
                    <div class="column">
                      <img src="{{ asset('image/አቡነ-ተክለ-ሃይማኖት-229x300.png') }}" alt="Mountains" style="width:100%">
                    </div>

                    <div class="column">
                        <img src="{{ asset('image/አቡነ-መርቆሬዎስ1-216x300.png') }}" alt="Snow" style="width:100%">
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
            <section class="container-fluid  mt-5" style="background-color: rgb(235, 241, 243);padding-top:40px;" id="contact">
                <div class="row pl-5">
                    <!-- Contact Form -->
                    <div class="col-md-6 pb-3">
                        @if(session('success'))
                            <div class="alert alert-success">
                                {{ session('success') }}
                            </div>
                        @endif
                        <h2>ያግኙን</h2>
                        <form method="POST" action="{{ route('contact_us') }}" enctype="multipart/form-data">
                            @csrf
                            <div class="form-group">
                                <label for="name">ስም</label>
                                <input type="text" class="form-control" id="name" placeholder="እባኮትን ስሞትን ያስገቡ" name="name">
                            </div>
                            <div class="form-group">
                                <label for="email">ኢሜል</label>
                                <input type="email" class="form-control" id="email" placeholder="እባኮትን ኢሜል ያስገቡ" name="email">
                            </div>
                            <div class="form-group">
                                <label for="header_text">ጉዳዩ</label>
                                <input type="text" class="form-control" id="header" placeholder="ጉዳዩን ያስገቡ" name="header_text">

                            </div>
                            <div class="form-group">
                                <label for="message">መልዕክት</label>
                                <textarea class="form-control" id="message" name="message" rows="8" placeholder="መልዕክት ያስገቡ"></textarea>
                            </div>
                            <button type="submit" class="btn" style="background-color:rgb(51, 202, 240);"> <b>መልዕክት ይላኩ</b> </button>

                        </form>
                    </div>

                    <!-- Map of the Church -->
                    <div class="col-md-6">
                        <!-- Replace the iframe src with the actual embedded map URL -->
                        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d1215.9653406605444!2d39.27413642511176!3d8.54771628879012!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x164b1f7bdf9376d3%3A0x7ebb0622825d27a8!2sNazret%20Eyesus%20Church!5e0!3m2!1sen!2set!4v1691792393048!5m2!1sen!2set" width="690" height="550" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>            </div>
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
