@extends('layouts.app')
@section('content')
    <!-- Login-section -->
    <div class="login-container">

        <h1>
            <span class="tilte">Let’s make fintech work for you! </span>

        </h1>
        <p class="sub-title">
            Redefine your experience. Let us make it
        </p>
        <div class="login_sub_container">
            <div class="container right-panel-active" id="container">

                <!-- sign up -->
                @include('auth.partials.signup')

                <!-- sign in -->
                @include('auth.partials.signin')

                <!-- overlay -->
                <div class="overlay-container">
                    <div class="overlay">
                        <div class="overlay-panel overlay-left">
                            <img src="{{url('assets/images/login_left_img.jpeg')}}">
                            <!-- <p>Already have an account</p>
                            <p>please <span id="signIn" style="color:rgb(202, 82, 176);cursor: pointer;font-weight: 600;">Sign In?</span></p> -->

                        </div>
                        <div class="overlay-panel overlay-right">
                            <img src="{{url('assets/images/login_left_img.jpeg')}}">

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection