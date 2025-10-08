<nav class="navbar navbar-expand-lg navbar-light">
    <a class="navbar-brand header_menu_logo" href="{{ url('/') }}">
        <img src="{{ url('assets/images/PayVanceLogo.svg') }}" alt="Logo"/>
    </a>
    <div class="navbar_container">
        <div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasNavbar" aria-labelledby="offcanvasNavbarLabel">
            <div class="offcanvas-header">
                <a class="navbar-brand-mobile" href="">
                    <img src="{{ url('assets/images/PayVanceLogo.svg') }}" alt="">
                </a>
                <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas"
                        aria-label="Close"></button>
            </div>
            <div class="offcanvas-body">
                <div class="nav_border">
                    <ul class="navbar-nav me-auto">
                        <li class="nav-item @if(request()->segment(1) == null) active @endif">
                            <a class="nav-link sound" data-text="Home" data-sound="{{ url('assets/audio/click.mp3') }}"
                               href="{{ url('/') }}">Home</a>
                        </li>
                        <li class="nav-item @if(request()->segment(1) == 'solutions') active @endif">
                            <a class="nav-link d-flex sound" data-text="Solutions"
                               data-sound="{{ url('assets/audio/click.mp3') }}"
                               href="javascript:void(0)" type="button" data-bs-toggle="offcanvas"
                               data-bs-target="#offcanvasRight"
                               aria-controls="offcanvasRight" class="menu_bar">Solutions <img
                                        src="{{ url('assets/images/header_star.svg') }}"
                                        alt=""></a>
                        </li>
                        <li class="nav-item @if(request()->segment(1) == 'about-us') active @endif">
                            <a class="nav-link sound" data-text="About us"
                               data-sound="{{ url('assets/audio/click.mp3') }}"
                               href="{{ url('about-us') }}">About us</a>
                        </li>
                        <li class="nav-item @if(request()->segment(1) == 'contact-us') active @endif">
                            <a class="nav-link sound" data-text="Contact"
                               data-sound="{{ url('assets/audio/click.mp3') }}"
                               href="{{ url('contact-us') }}">Contact</a>
                        </li>
                    </ul>

                </div>
                <form class="d-flex">

                    @php
                        if(Auth::check()){
                            $auth_url = url('logout');
                            $auth_text = 'Logout';
                            $welcome_text = '<h6 style="color: white;">Welcome '.Auth::user()->name.'</h6>';
                        } else {
                            $auth_url = url('login');
                            $auth_text = 'Log in';
                            $welcome_text = '';
                        }
                    @endphp

                    <div>
                        {!! $welcome_text !!}
                        <a class="uiverse cmn-btn" href="{{ $auth_url }}">
                            <div class="wrapper">
                                <span class="text">{{$auth_text}}</span>
                                <div class="icon">
                                    <img src="{{ url('assets/images/arrow-right.svg') }}" alt="Button Arrow"
                                         class="tele_img">
                                </div>
                                <div class="circle circle-12"></div>
                                <div class="circle circle-11"></div>
                                <div class="circle circle-10"></div>
                                <div class="circle circle-9"></div>
                                <div class="circle circle-8"></div>
                                <div class="circle circle-7"></div>
                                <div class="circle circle-6"></div>
                                <div class="circle circle-5"></div>
                                <div class="circle circle-4"></div>
                                <div class="circle circle-3"></div>
                                <div class="circle circle-2"></div>
                                <div class="circle circle-1"></div>
                            </div>
                        </a>
                    </div>

                </form>
            </div>
        </div>
    </div>
    <button id="playPauseBtn" onclick="toggleAudio()" class="equalizer  sound sound-wave header_menu_logo"
            data-sound="{{ url('assets/audio/click.mp3') }}">
        <span></span>
        <span></span>
        <span></span>
        <span></span>
        <span></span>
    </button>
    <!-- <img src="{{ url('assets/images/menu_bar.png') }}" alt="" type="button" data-bs-toggle="offcanvas"
         data-bs-target="#offcanvasRight" aria-controls="offcanvasRight" class="menu_bar header_menu_logo"> -->
    <div class="burger-menu burger-menu--closed" data-bs-toggle="offcanvas"
         data-bs-target="#offcanvasRight" aria-controls="offcanvasRight" class="menu_bar header_menu_logo">
      <div class="bar"></div>
      <div class="bar"></div>
      <div class="bar"></div>
    </div>
</nav>