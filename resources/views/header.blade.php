   <nav class="navbar navbar-expand-lg  fixed-top" style="background-color: rgb(51, 202, 240); color:rgb(0, 0, 0);">
                <a class="navbar-brand" href="{{ url('/') }}" style="color:rgb(0, 0, 0);font-size:30px;">
                    <img src="{{ asset('image/logo.jpg') }}" alt="Church Icon" class="mr-2" width="40" height="40" style="border-radius:50%;box-shadow: 0px 0px 28px -3px rgb(3, 36, 36);" > ግቢ ጉባኤ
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
                            <a class="nav-link" href="{{ url('about_us') }}">ስለኛ</a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link" href="{{ url('anser/all/question') }}">ጥያቄና መልስ</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ url('question') }}">ጥያቄ ይጠይቁ</a>
                        </li>

                       
                    </ul>
                </div>
            </nav>
