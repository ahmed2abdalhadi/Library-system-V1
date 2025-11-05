  <!-- ***** Preloader Start ***** -->
  <div id="js-preloader" class="js-preloader">
    <div class="preloader-inner">
      <span class="dot"></span>
      <div class="dots">
        <span></span>
        <span></span>
        <span></span>
      </div>
    </div>
  </div>
  <!-- ***** Preloader End ***** -->

  <!-- ***** Header Area Start ***** -->
  <header class="header-area header-sticky">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <nav class="main-nav">
                    <!-- ***** Logo Start ***** -->
                    <a href="{{ url('/') }}" class="logo">
                        <img src="assets/images/logo.png" alt="">
                    </a>
                    <!-- ***** Logo End ***** -->
                    <!-- ***** Menu Start ***** -->
                    <ul class="nav">
                        <li><a href="index.html" class="active">Home</a></li>
                        <li><a href="{{ url('explore') }}">Explore</a></li>
                        {{-- <li><a href="{{ route('login') }}">login</a></li>
                        <li><a href="{{ route('register') }}">register</a></li> --}}

                       @if (Route::has('login'))
                       @auth


                         <li><a href="{{ url('book_history') }}">My History</a></li>

                   <li>
                    <x-app-layout>
                    </x-app-layout>
                </li>

                    @else
                        <li><a href="{{ route('login') }}">login</a></li>

                        @if (Route::has('register'))
                        <li><a href="{{ route('register') }}">register</a></li>
                        @endif
                    @endauth
            @endif
  </ul>

                    <a class='menu-trigger'>



                        <span>Menu</span>
                    </a>
                    <!-- ***** Menu End ***** -->
                </nav>
            </div>


        </div>
                    {{-- لاظهار الاشارة مع  زر الاغلاق --}}
                <div>
                    @if (session()->has('message'))
                <div class="alert alert-success">
                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">X</button>
                {{ session()->get('message') }}
                </div>
                @endif
    </div>
  </header>
  <!-- ***** Header Area End ***** -->
