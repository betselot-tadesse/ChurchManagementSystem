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
                            <a class="nav-link" href="{{ url('/') }}">መግቢያ</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="about_us.html">ስለኛ</a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link" href="faq.html">ጥያቄና መልስ</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="about_us.html">ጥያቄ ይጠይቁ</a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link" href="about_us.html">ተመራቂ ተማሪ</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#">ክብረ በዓላቶች</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#">ያግኙን</a>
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