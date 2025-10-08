@extends('layouts.app')
@section('content')
    <style>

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
    <link rel="stylesheet" href="{{url('assets/css/404.css')}}">
    <!-- Thankyou-section -->
    <section class="thankyou-page-section">
        <div class="vh-100 d-flex justify-content-center align-items-center">
            <div class="card col-md-4 bg-transparent shadow-md p-5">
                <div class="mb-4 text-center m-auto">
                    <svg xmlns="http://www.w3.org/2000/svg" class="text-success bi bi-check-circle" width="75" height="75"
                         fill="currentColor" viewBox="0 0 16 16">
                        <path d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14zm0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16z" />
                        <path
                                d="M10.97 4.97a.235.235 0 0 0-.02.022L7.477 9.417 5.384 7.323a.75.75 0 0 0-1.06 1.06L6.97 11.03a.75.75 0 0 0 1.079-.02l3.992-4.99a.75.75 0 0 0-1.071-1.05z" />
                    </svg>
                </div>
                <div class="text-center">
                    <h1 class="text-success">Thank you for connecting us!</h1>
                    <p>Thank you for reaching out! We’ll get back to you shortly with solutions.</p>
                    <a href="{{url('/')}}"><button class="btn btn-outline-success">Back Home</button></a>
                </div>
            </div>
    </section>
@endsection
