  <!-- Main Sidebar Container -->
  <aside class="main-sidebar sidebar-light-success elevation-4  ">
    <!-- Brand Logo -->
    <a href="{{ url('/') }}" class="brand-link">
      <img src="{{ asset('image/logo.jpg') }}" alt="" class="brand-image img-circle elevation-3" style="opacity: .8">
      <span class="brand-text font-weight-bold text-decoration-none "> ግቢ ጉባኤ</span> </span>
    </a>

    <!-- Sidebar -->
    <div class="sidebar">
      <!-- Sidebar user panel (optional) -->
      <div class="user-panel mt-3 pb-3 mb-3 d-flex">
        <div class="image">
        </div>
        <div class="info">
          <a href="javascript:void();" class="d-block">Welcome {{ Auth::user()->name }}</a>
        </div>
      </div>

      <!-- Sidebar Menu -->
      <nav class="mt-2">
        <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
          <!-- Add icons to the links using the .nav-icon class
               with font-awesome or any other icon font library -->
          <li class="nav-item has-treeview menu-open }} ">
            <a href="{{ url('admin/dashboard') }}" class="nav-link active }} ">
              <i class="nav-icon fas fa-tachometer-alt"></i>
              <p>
                Dashboard
                <i class="right fas fa-angle-left"></i>
              </p>
            </a>

          </li>
          <li class="nav-item has-treeview {{ request()->is('users/create')?'menu-open':'' }} {{ request()->is('users/*')?'menu-open':'' }} {{ request()->is('users')?'menu-open':'' }}{{ request()->is('users/1/edit')?'menu-open':'' }} ">
            <a href="#" class="nav-link mt-1 mb-1 {{ request()->is('users/create')? 'active':'' }}">
              <i class="nav-icon fa  fa-users "></i>
              <p>
                ተጠቃሚዎች
                <i class="fas fa-angle-left right"></i>
              </p>
            </a>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="{{ route('users.create') }}" class="nav-link  {{ request()->is('users/create')? 'active':'' }}">
                  <i class="far fa-file nav-icon"></i>
                  <p>ተጠቃሚ ለመመዝገብ</p>
                </a>
              </li>
            </ul>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="{{ route('users.index') }}" class="nav-link {{ request()->is('users')?'active':'' }} ">
                  <i class="far fa-file nav-icon"></i>
                  <p>ሁሉም ተጠቃሚዎች</p>
                </a>
              </li>
            </ul>
          </li>
          <li class="nav-item has-treeview {{ request()->is('students')?'menu-open':'' }} {{ request()->is('students/*')?'menu-open':'' }} {{ request()->is('students/amaharic/bach')?'menu-open':'' }}{{ request()->is('students/oromic/bach')?'menu-open':'' }} ">
            <a href="#" class="nav-link mt-1 mb-1 {{ request()->is('students/create')? 'active':'' }}{{ request()->is('students')?'active':'' }}">
              <i class="nav-icon fa  fa-user "></i>
              <p>
                ተማሪዎች
                <i class="fas fa-angle-left right"></i>
              </p>
            </a>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="{{ route('students.create') }}" class="nav-link  {{ request()->is('students/create')? 'active':'' }}">
                  <i class="far fa-file nav-icon"></i>
                  <p>ተማሪ ለመመዝገብ</p>
                </a>
              </li>
            </ul>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="{{ route('students.index') }}" class="nav-link {{ request()->is('students')?'active':'' }}">
                  <i class="far fa-file nav-icon"></i>
                  <p>ሁሉም ተማሪ</p>
                </a>
              </li>
            </ul>
            <ul class="nav nav-treeview">
                <li class="nav-item">
                  <a href="{{ route('amaharic') }}" class="nav-link {{ request()->is('students/amaharic/bach')?'active':'' }}">
                    <i class="far fa-file nav-icon"></i>
                    <p>አማርኛ ባች</p>
                  </a>
                </li>
              </ul>
            <ul class="nav nav-treeview">
                <li class="nav-item">
                  <a href="{{ route('oromic') }}" class="nav-link {{ request()->is('students/oromic/bach')?'active':'' }}">
                    <i class="far fa-file nav-icon"></i>
                    <p>ኦሮምኛ ባች </p>
                  </a>
                </li>
              </ul>
          </li>
          <li class="nav-item has-treeview {{ request()->is('advertisements')?'menu-open':'' }} {{ request()->is('advertisements/*')?'menu-open':'' }}  ">
            <a href="#" class="nav-link mt-1 mb-1 {{ request()->is('advertisements')? 'active':'' }}{{ request()->is('advertisements/*')?'active':'' }}">
              <i class="nav-icon fa  fa-user "></i>
              <p>
                ማስታወቂያዎች
                <i class="fas fa-angle-left right"></i>
              </p>
            </a>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="{{ route('advertisements.create') }}" class="nav-link {{ request()->is('advertisements/create')? 'active':'' }}">
                  <i class="far fa-file nav-icon"></i>
                  <p> ማስታወቂያዎችን ለመጨመር</p>
                </a>
              </li>
            </ul>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="{{ route('advertisements.index') }}" class="nav-link {{ request()->is('advertisements')?'active':'' }}">
                  <i class="far fa-file nav-icon"></i>
                  <p>ሁሉም ማስታወቂያዎች</p>
                </a>
              </li>
            </ul>
          </li>
          <li class="nav-item has-treeview {{ request()->is('events')?'menu-open':'' }} {{ request()->is('events/*')?'menu-open':'' }}  ">
            <a href="#" class="nav-link mt-1 mb-1 {{ request()->is('events')? 'active':'' }}{{ request()->is('events/*')?'active':'' }}">
              <i class="nav-icon fa  fa-user "></i>
              <p>
               በዓላቶች
                <i class="fas fa-angle-left right"></i>
              </p>
            </a>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="{{ route('events.create') }}" class="nav-link {{ request()->is('events/create')? 'active':'' }}">
                  <i class="far fa-file nav-icon"></i>
                  <p>በዓላቶችን ለመመዝገብ</p>
                </a>
              </li>
            </ul>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="{{ route('events.index') }}" class="nav-link {{ request()->is('events')?'active':'' }}">
                  <i class="far fa-file nav-icon"></i>
                  <p>ሁሉም በዓላቶች</p>
                </a>
              </li>
            </ul>
          </li>

          <li class="nav-item has-treeview {{ request()->is('nesha')?'menu-open':'' }} {{ request()->is('nesha/*')?'menu-open':'' }}  ">
            <a href="#" class="nav-link mt-1 mb-1 {{ request()->is('nesha')? 'active':'' }}{{ request()->is('nesha/*')?'active':'' }}">
              <i class="nav-icon fa  fa-user "></i>
              <p>
              ንሰሃ አባት
                <i class="fas fa-angle-left right"></i>
              </p>
            </a>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="{{ route('nesha.create') }}" class="nav-link {{ request()->is('nesha/create')? 'active':'' }}">
                  <i class="far fa-file nav-icon"></i>
                  <p>ንሰሃ አባት ለመመዝገብ</p>
                </a>
              </li>
            </ul>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="{{ route('nesha.index') }}" class="nav-link {{ request()->is('nesha')?'active':'' }}">
                  <i class="far fa-file nav-icon"></i>
                  <p>ሁሉም ንሰሃ አባቶች</p>
                </a>
              </li>
            </ul>
          </li>

          <li class="nav-item has-treeview {{ request()->is('banners/create')?'menu-open':'' }} {{ request()->is('banners/*')?'menu-open':'' }}">
            <a href="#" class="nav-link mt-1 mb-1 {{ request()->is('banners/create')? 'active':'' }}{{ request()->is('banners')?'active':'' }}">
              <i class="nav-icon fa  fa-archive  "></i>
              <p>
                ምስሎች
                <i class="fas fa-angle-left right"></i>
              </p>
            </a>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="{{ route('banners.create') }}" class="nav-link  {{ request()->is('banners/create')? 'active':'' }}">
                  <i class="far fa-file nav-icon"></i>
                  <p>ምስሎችን ለመጨመር</p>
                </a>
              </li>
            </ul>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="{{ route('banners.index') }}" class="nav-link {{ request()->is('banners')?'active':'' }}">
                  <i class="far fa-file nav-icon"></i>
                  <p>ሁሉም ምስሎች</p>
                </a>
              </li>
            </ul>
          </li>
          <li class="nav-item has-treeview pb-1 {{ request()->is('blogs')?'menu-open':'' }}{{ request()->is('blogs/*')?'menu-open':'' }} ">
            <a href="#" class="nav-link {{ request()->is('blogs')? 'active':'' }}{{ request()->is('blogs/*')?'active':'' }} ">
              <i class="nav-icon fa fa-bars"></i>
              <p>
                ዜናዎችን ለመቆጣጠር
                <i class="fas fa-angle-left right"></i>
              </p>
            </a>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="{{ route('blogs.create') }}" class="nav-link {{ request()->is('blogs/create')? 'active':'' }}">
                  <i class="far fa-file nav-icon"></i>
                  <p>ዜና ለመጨመር</p>
                </a>
              </li>
            </ul>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="{{ route('blogs.index') }}" class="nav-link {{ request()->is('blogs')?'active':'' }}">
                  <i class="far fa-file nav-icon"></i>
                  <p>ሁሉም ዜና</p>
                </a>
              </li>
            </ul>
          </li>

          <li class="nav-item has-treeview pb-1 {{ request()->is('questions')?'menu-open':'' }}{{ request()->is('questions/*')?'menu-open':'' }} ">
            <a href="#" class="nav-link {{ request()->is('questions')? 'active':'' }}{{ request()->is('questions/*')?'active':'' }} ">
              <i class="nav-icon fa fa-comment"></i>
              <p>
              ጥያቄዎች
                <i class="fas fa-angle-left right"></i>
              </p>
            </a>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="{{ route('questions.create') }}" class="nav-link {{ request()->is('questions/create')?'active':'' }}">
                  <i class="far fa-file nav-icon"></i>
                  <p>ጥያቄ ለመጨመር</p>
                </a>
              </li>
            </ul>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="{{ route('questions.index')}}" class="nav-link {{ request()->is('questions')?'active':'' }}">
                  <i class="far fa-file nav-icon"></i>
                  <p>ሁሉም ጥያቄዎች</p>
                </a>
              </li>
            </ul>
          </li>
          <li class="nav-item has-treeview pb-1 {{ request()->is('answer')?'menu-open':'' }}{{ request()->is('answer/*')?'menu-open':'' }} ">
            <a href="#" class="nav-link {{ request()->is('answer')? 'active':'' }}{{ request()->is('answer/*')?'active':'' }} ">
              <i class="nav-icon fa fa-envelope"></i>
              <p>
                መልሶች
                <i class="fas fa-angle-left right"></i>
              </p>
            </a>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="{{route('answer.create') }}" class="nav-link {{ request()->is('answer/create')?'active':'' }}">
                  <i class="far fa-file nav-icon"></i>
                  <p>መልስ ለመስጠት</p>
                </a>
              </li>
            </ul>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="{{ route('answer.index')}}" class="nav-link {{ request()->is('answer')?'active':'' }}">
                  <i class="far fa-file nav-icon"></i>
                  <p>ሁሉም መልሶች</p>
                </a>
              </li>
            </ul>
          </li>

          <li class="nav-item has-treeview pb-1 {{ request()->is('isetoch')?'menu-open':'' }}{{ request()->is('isetoch/*')?'menu-open':'' }}">
            <a href="#" class="nav-link {{ request()->is('isetoch')? 'active':'' }}{{ request()->is('isetoch/*')?'active':'' }}">
              <i class="nav-icon fa fa-gift"></i>
              <p>
               እሴቶች
                <i class="fas fa-angle-left right"></i>
              </p>
            </a>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="{{ route('isetoch.create') }}" class="nav-link {{ request()->is('isetoch/create')?'active':'' }}">
                  <i class="far fa-file nav-icon"></i>
                  <p>እሴቶችን ለመጨመር</p>
                </a>
              </li>
            </ul>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="{{ route('isetoch.index') }}" class="nav-link {{ request()->is('isetoch')?'active':'' }}">
                  <i class="nav-icon fa fa-shopping-bag"></i>
                  <p>ሁሉም እሴቶች</p>
                </a>
              </li>
            </ul>
          </li>

          <li class="nav-item has-treeview pb-1 {{ request()->is('alama')?'menu-open':'' }}{{ request()->is('alama/*')?'menu-open':'' }}">
            <a href="javascript:void();" class="nav-link {{ request()->is('alama')? 'active':'' }}{{ request()->is('alama/*')?'active':'' }} ">
                <i class="nav-icon fa fa-clipboard"></i>
              <p>
                አላማዎች
                <i class="fas fa-angle-left right"></i>
              </p>
            </a>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="{{ route('alama.create') }}" class="nav-link {{ request()->is('alama/*')?'active':'' }}">
                  <i class="far fa-file nav-icon"></i>
                  <p>አላማዎች ለመጨመር</p>
                </a>
              </li>
            </ul>
            <ul class="nav nav-treeview">
                <li class="nav-item">
                  <a href="{{ route('alama.index') }}" class="nav-link {{ request()->is('alama')?'active':'' }}">
                    <i class="far fa-file nav-icon"></i>
                    <p>ሁሉም አላማዎች</p>
                  </a>
                </li>
              </ul>
          </li>
          <li class="nav-item has-treeview">
            <li class="nav-item">
             <p><hr></p>
            </li>
          </li>
          <li class="nav-item">
            <a href="{{ route('contacts') }}" class="nav-link ">
              <i class="nav-icon fa fa-user-friends "></i>
              <p>እኛን ያግኙ </p>
            </a>
          </li>
          <li class="nav-item">
            <a href="{{ route('profile.edit') }}" class="nav-link ">
              <i class="nav-icon fa fa-cog "></i>
              <p>My Settings</p>
            </a>
          </li>
        </ul>
      </nav>
      <!-- /.sidebar-menu -->
    </div>
    <!-- /.sidebar -->
  </aside>
{{-- start of main content --}}
