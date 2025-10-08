<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    @if(!empty($metaTags))
        <title>{{$metaTags['title']}}</title>
        <meta name="description" content="{{$metaTags['meta']['description']}}">
        <meta name="keywords" content="{{implode(', ',$metaTags['meta']['keywords'])}}">
    @else
        <title>India’s Trusted Fintech Stack for Rural Growth – PayVance</title>
        <meta name="description"
              content="PayVance offers next-gen core banking, BBPS, and merchant payout solutions tailored for Tier 3/4 cities and underserved financial sectors.">
        <meta name="keywords" content="fintech solutions, core banking software, digital banking India, BBPS integration,
    NBFC fintech platform, merchant payment solutions, rural banking technology, tier 3 and tier 4 banking,
    Bharat fintech, API banking, digital onboarding India, AI in fintech, bill payment platform India, UPI integration,
    IMPS payouts, RBI compliant fintech, real-time settlements, scalable banking infrastructure, cooperative banking software, India financial technology">
    @endif

    <meta name="viewport"
          content="width=device-width, height=device-height, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <meta name="copyright" content="2025">
    <link href="{{url('assets/images/fav.png')}}" rel="shortcut icon" type="image/x-icon">
    <link href="{{url('assets/images/fav.png')}}" rel="apple-touch-icon">
    @vite(['resources/css/app.css'])
    @include('layouts.partials.headers.header-styles')
</head>
<body>

@switch(request()->segment(1))
    @case('terms-and-condition')
    @case('privacy-policy')

        @break
    @default
        @if(request()->segment(1) == null)
            <div class="bg-wave"></div>
        @endif

        <div class="fluid active">
            <canvas id="fluid"></canvas>
        </div>

        @php
            $show = '';
        @endphp
        @if(request()->segment(1) != 'thank-you' )
            <div class="preloader show__">
                <img src="{{ url('assets/videos/payvance_loader.gif') }}" alt="payvance">
                <audio id="audio" src="{{ url('assets/audio/latest_bg.mp3') }}"></audio>
                <div class="txt">
                    <div id="playBtn" onclick="playAudio()" style="cursor: pointer;" class="loader_music">
                        <p data-sound="{{ url('assets/audio/click.mp3') }}" class="sound">
                            Click here to turn
                            on music <br></p>
                        <button id="playPauseBtn" onclick="toggleAudio()" class="equalizer  sound sound-wave loader"
                                style="margin-left: 40px;" data-sound="{{ url('assets/audio/click.mp3') }}">
                            <span></span>
                            <span></span>
                            <span></span>
                            <span></span>
                            <span></span>
                        </button>
                    </div>
                </div>
                <div class="preloader_inner"></div>
            </div>
        @else
            @php
                $show = 'show__';
            @endphp
        @endif
@endswitch

<div class="page {{$show}}">
    @include('layouts.partials.headers.header')
    <main class="smooth-scroll">
        @yield('content')
    </main>
    @include('layouts.partials.footers.footer')
</div>


@switch(request()->segment(1))
    @case('terms-and-condition')
    @case('privacy-policy')
        @break
    @default
        <!-- ========chatbot=== -->
        <!-- <div class="chat-bot">
            <img src="{{ url('assets/videos/payvance_chatbot.gif') }}" alt="chat-bot">
        </div> -->
        <!-- ========= -->
        <a id="scroll_top">
            <svg width="29" height="29" viewBox="0 0 29 29" fill="none" xmlns="http://www.w3.org/2000/svg"
                 class="black_arrow">
                <path fill-rule="evenodd" clip-rule="evenodd"
                      d="M6.23118 11.6686C6.06182 11.4809 5.98014 11.2387 6.0041 10.9954C6.02806 10.7521 6.1557 10.5275 6.35895 10.3711L14.3445 4.22796C14.4447 4.14705 14.5614 4.08545 14.6878 4.04679C14.8141 4.00814 14.9475 3.99319 15.0802 4.00285C15.2129 4.01251 15.3422 4.04656 15.4604 4.10302C15.5786 4.15948 15.6834 4.23719 15.7686 4.33159C15.8538 4.42599 15.9177 4.53517 15.9566 4.65271C15.9954 4.77025 16.0084 4.89376 15.9947 5.016C15.9811 5.13823 15.9411 5.25672 15.8772 5.36448C15.8132 5.47223 15.7265 5.56709 15.6222 5.64347L7.63665 11.7866C7.4333 11.9429 7.17101 12.0183 6.90746 11.9962C6.64391 11.9741 6.40066 11.8563 6.23118 11.6686Z"
                      fill="#002C15"></path>
                <path fill-rule="evenodd" clip-rule="evenodd"
                      d="M23.7688 11.6686C23.5993 11.8563 23.3561 11.9741 23.0925 11.9962C22.829 12.0183 22.5667 11.9429 22.3634 11.7866L14.3778 5.64347C14.2735 5.56709 14.1868 5.47223 14.1228 5.36448C14.0589 5.25672 14.0189 5.13823 14.0053 5.016C13.9916 4.89376 14.0046 4.77025 14.0434 4.65271C14.0823 4.53517 14.1462 4.42599 14.2314 4.33159C14.3166 4.23719 14.4214 4.15948 14.5396 4.10302C14.6578 4.04656 14.7871 4.01251 14.9198 4.00285C15.0525 3.99319 15.1859 4.00814 15.3122 4.04679C15.4386 4.08545 15.5553 4.14705 15.6555 4.22796L23.641 10.3711C23.8443 10.5275 23.9719 10.7521 23.9959 10.9954C24.0199 11.2387 23.9382 11.4809 23.7688 11.6686Z"
                      fill="#002C15"></path>
                <path fill-rule="evenodd" clip-rule="evenodd"
                      d="M15 5C15.2652 5 15.5196 5.10034 15.7071 5.27895C15.8946 5.45755 16 5.69979 16 5.95238V24.0476C16 24.3002 15.8946 24.5424 15.7071 24.7211C15.5196 24.8997 15.2652 25 15 25C14.7348 25 14.4804 24.8997 14.2929 24.7211C14.1054 24.5424 14 24.3002 14 24.0476V5.95238C14 5.69979 14.1054 5.45755 14.2929 5.27895C14.4804 5.10034 14.7348 5 15 5Z"
                      fill="#002C15"></path>
            </svg>
            <svg width="29" height="29" viewBox="0 0 29 29" fill="none" xmlns="http://www.w3.org/2000/svg"
                 class="white_arrow">
                <path fill-rule="evenodd" clip-rule="evenodd"
                      d="M6.23118 11.6686C6.06182 11.4809 5.98014 11.2387 6.0041 10.9954C6.02806 10.7521 6.1557 10.5275 6.35895 10.3711L14.3445 4.22796C14.4447 4.14705 14.5614 4.08545 14.6878 4.04679C14.8141 4.00814 14.9475 3.99319 15.0802 4.00285C15.2129 4.01251 15.3422 4.04656 15.4604 4.10302C15.5786 4.15948 15.6834 4.23719 15.7686 4.33159C15.8538 4.42599 15.9177 4.53517 15.9566 4.65271C15.9954 4.77025 16.0084 4.89376 15.9947 5.016C15.9811 5.13823 15.9411 5.25672 15.8772 5.36448C15.8132 5.47223 15.7265 5.56709 15.6222 5.64347L7.63665 11.7866C7.4333 11.9429 7.17101 12.0183 6.90746 11.9962C6.64391 11.9741 6.40066 11.8563 6.23118 11.6686Z"
                      fill="#fff"></path>
                <path fill-rule="evenodd" clip-rule="evenodd"
                      d="M23.7688 11.6686C23.5993 11.8563 23.3561 11.9741 23.0925 11.9962C22.829 12.0183 22.5667 11.9429 22.3634 11.7866L14.3778 5.64347C14.2735 5.56709 14.1868 5.47223 14.1228 5.36448C14.0589 5.25672 14.0189 5.13823 14.0053 5.016C13.9916 4.89376 14.0046 4.77025 14.0434 4.65271C14.0823 4.53517 14.1462 4.42599 14.2314 4.33159C14.3166 4.23719 14.4214 4.15948 14.5396 4.10302C14.6578 4.04656 14.7871 4.01251 14.9198 4.00285C15.0525 3.99319 15.1859 4.00814 15.3122 4.04679C15.4386 4.08545 15.5553 4.14705 15.6555 4.22796L23.641 10.3711C23.8443 10.5275 23.9719 10.7521 23.9959 10.9954C24.0199 11.2387 23.9382 11.4809 23.7688 11.6686Z"
                      fill="#fff"></path>
                <path fill-rule="evenodd" clip-rule="evenodd"
                      d="M15 5C15.2652 5 15.5196 5.10034 15.7071 5.27895C15.8946 5.45755 16 5.69979 16 5.95238V24.0476C16 24.3002 15.8946 24.5424 15.7071 24.7211C15.5196 24.8997 15.2652 25 15 25C14.7348 25 14.4804 24.8997 14.2929 24.7211C14.1054 24.5424 14 24.3002 14 24.0476V5.95238C14 5.69979 14.1054 5.45755 14.2929 5.27895C14.4804 5.10034 14.7348 5 15 5Z"
                      fill="#fff"></path>
            </svg>
        </a>

@endswitch
@vite(['resources/js/app.js'])

@push('scripts')
    @extends('layouts.partials.footers.footer-scripts')
@endpush

<script>
</script>
</body>
</html>