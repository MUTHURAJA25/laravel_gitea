@switch(request()->segment(1))
    @case(null)
        <style>
            html, body {
                /* cursor: none; */
            }

            canvas#liquid {
                position: absolute;
                z-index: -1;
                width: 100vw;
                height: 100vh;
                -webkit-filter: blur(15px);
                filter: blur(15px);
                position: fixed;
                top: 0;
                left: 0;
                opacity: 0.5;
            }

            section#fz-hero-bg1 {
                position: relative;
                top: 0;
                left: 0;
                width: 100%;
                height: 100vh;
            }

            section#fz-hero-bg1:after {
                content: "";
                background: #0b0119;
                width: 100%;
                height: 100px;
                position: absolute;
                bottom: 0;
                left: 0;
                filter: blur(20px);

            }

            .cursor {
                pointer-events: none;
                position: fixed;
                padding: 0;
                width: 16px;
                height: 16px;
                background: url({{url('assets/images/mouse-pointer.svg')}}) no-repeat;
                background-size: contain;
                border-radius: 50%;
                mix-blend-mode: difference;
                transition: transform 0.3s ease;
                z-index: 999;
                background: #cdbeca;
            }

            body .bg-wave {
                position: fixed;
                top: 0;
                z-index: -1;
                opacity: 0.2;
                height: 100vh;
                width: 100%;
                background: url({{url('assets/images/dunes.gif')}}) no-repeat;
                background-size: cover;
            }

          
        </style>
        @break
    @case('privacy-policy')
    @case('terms-and-condition')
        @break
    @case('about-us')
        <style>
            html,
            body {
                /* cursor: none; */
            }


            canvas#liquid {
                position: absolute;
                z-index: -1;
                width: 100vw;
                height: 100vh;
                -webkit-filter: blur(15px);
                filter: blur(15px);
                position: fixed;
                top: 0;
                left: 0;
                opacity: 0.5;
            }

            section#fz-hero-bg1 {
                position: relative;
                top: 0;
                left: 0;
                width: 100%;
                height: 100vh;
            }

            section#fz-hero-bg1:after {
                content: "";
                background: #0b0119;
                width: 100%;
                height: 100px;
                position: absolute;
                bottom: 0;
                left: 0;
                filter: blur(20px);
            }

            .cursor {
                pointer-events: none;
                position: fixed;
                padding: 0;
                width: 16px;
                height: 16px;
                background: url({{url('assets/images/mouse-pointer.svg')}}) no-repeat;
                background-size: contain;
                border-radius: 50%;
                mix-blend-mode: difference;
                transition: transform 0.3s ease;
                z-index: 999;
                background: #cdbeca;
            }

            body .bg-wave {
                position: fixed;
                top: 0;
                z-index: -1;
                opacity: 0.2;
                height: 100vh;
                width: 100%;
                background: url({{url('assets/images/dunes.gif')}}) no-repeat;
                background-size: cover;
            }

             {
                content: "";
                width: 100%;
                height: 60px;
                position: absolute;
                bottom: 306px;
                z-index: 9;
                left: 0;
                filter: blur(25px);
            }
        </style>
        <link rel="stylesheet" href="{{url('assets/css/header.css')}}">
        @break
    @case('contact-us')
        <style>
            html,
            body {
                /* cursor: none; */
            }

            .cur.footer_section:aftersor {
                pointer-events: none;
                position: fixed;
                padding: 0;
                width: 16px;
                height: 16px;
                background: url({{url('assets/images/mouse-pointer.svg')}}) no-repeat;
                background-size: contain;
                border-radius: 50%;
                mix-blend-mode: difference;
                transition: transform 0.3s ease;
                z-index: 999;
                background: #cdbeca;
            }

            body .bg-wave {
                position: fixed;
                top: 0;
                z-index: -1;
                opacity: 0.2;
                height: 100vh;
                width: 100%;
                background: url({{url('assets/images/dunes.gif')}}) no-repeat;
                background-size: cover;
            }

          
        </style>
        <link rel="stylesheet" href="{{url('assets/css/contact_us.css')}}">
        @break
    @case('login')
    @case('register')
        <style>

            html,
            body {
                /* cursor: none; */
            }

            .cursor {
                pointer-events: none;
                position: fixed;
                padding: 0;
                width: 16px;
                height: 16px;
                background: url({{url('assets/images/mouse-pointer.svg')}}) no-repeat;
                background-size: contain;
                border-radius: 50%;
                mix-blend-mode: difference;
                transition: transform 0.3s ease;
                z-index: 999;
                background: #cdbeca;
            }

            body .bg-wave {
                position: fixed;
                top: 0;
                z-index: -1;
                opacity: 0.2;
                height: 100vh;
                width: 100%;
                background: url({{url('assets/images/dunes.gif')}}) no-repeat;
                background-size: cover;
            }

         
        </style>
        <link rel="stylesheet" href="{{url('assets/css/login.css')}}">
        @break
    @default
        <link rel="stylesheet" href="{{url('assets/css/header.css')}}">
        <link rel="stylesheet" href="{{url('assets/css/productpage.css')}}">
        <link rel="stylesheet" href="{{url('assets/css/book_demo.css')}}">
@endswitch