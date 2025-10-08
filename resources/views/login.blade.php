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
            <div class="container" id="container">


                <!-- sign up -->
                <div class="form sign_up">
                    <h1>Create an account</h1>
                    <form method="POST" id="form" class="form-wrapper">

                        <div class="input_field">
                            <input id="NAME" type="text" class="" placeholder="" name="NAME">
                            <label for="NAME" class=""> Name </label>
                            <span class="form_error_msg"></span>
                        </div>

                        <div class="input_field">
                            <input id="EMAIL" type="text" class="" placeholder="" name="EMAIL">
                            <label for="EMAIL" class=""> Email ID </label>
                            <span class="form_error_msg"></span>
                        </div>

                        <div class="input_field">
                            <input id="PHONE_NUMBER" type="text" class="" placeholder="" name="PHONE_NUMBER">
                            <label for="PHONE_NUMBER" class=""> Phone number </label>
                            <span class="form_error_msg"></span>
                        </div>

                        <div class="input_field">
                            <input id="PASSWORD" type="password" class="" placeholder="" name="PASSWORD">
                            <label for="PASSWORD" class=""> Password </label>
                            <span class="form_error_msg"></span>
                        </div>
                        <div class="input_field">
                            <input id="CONFIRM PASSWORD" type="password" class="" placeholder="" name="CONFIRM PASSWORD">
                            <label for="CONFIRM PASSWORD" class="">Confirm Password </label>
                            <span class="form_error_msg"></span>
                        </div>

                        <a
                                class="cmn-btn sound"
                                type="submit"
                                data-sound="{{url('assets/audio/click.mp3')}}"
                                href="javascript:void(0)"
                        >
                            <span class="text">Create Account</span>
                            <div class="icon">
                                <img
                                        src="{{url('assets/images/arrow-right.svg')}}"
                                        alt="Button Arrow"
                                        class="tele_img"
                                />
                            </div>
                        </a>
                    </form>
                    <p>Already have an account  please <span id="signIn">Sign In?</span></p>

                </div>

                <!-- sign in -->
                <div class="form sign_in" id="loginForm">
                    <form>
                        <h1>Let's Get You Back In</h1>
                        <div class="input_field">
                            <input id="NAME" type="text" class="" placeholder="" name="NAME">
                            <label for="NAME" class=""> Name </label>
                            <span class="form_error_msg"></span>
                        </div>

                        <div class="input_field">
                            <input id="PASSWORD" type="password" class="" placeholder="" name="PASSWORD">
                            <label for="PASSWORD" class=""> Password </label>
                            <span class="form_error_msg"></span>
                        </div>

                        <div class="forgot_password_section">
                            <p id="forgotPasswordToggle">Forgot password?</p>
                        </div>

                        <a
                                class="cmn-btn sound"
                                data-sound="{{url('assets/audio/click.mp3')}}"
                                href="javascript:void(0)"
                        >
                            <span class="text">Login</span>
                            <div class="icon">
                                <img
                                        src="{{url('assets/images/arrow-right.svg')}}"
                                        alt="Button Arrow"
                                        class="tele_img"
                                />
                            </div>
                        </a>
                    </form>
                    <p>Start your journey with Us  <span   id="signUp" style="color:rgb(202, 82, 176);cursor: pointer;font-weight: 600;">Sign Up?</span></p>

                </div>


                <div class="form sign_in" id="forgotPasswordForm" style="display: none;">
                    <form>
                        <h1>Forgot Your Password?</h1>
                        <div class="input_field">
                            <input id="EMAIL" type="email" name="EMAIL">
                            <label for="EMAIL"> Enter your email </label>
                            <span class="form_error_msg"></span>
                        </div>

                        <a class="cmn-btn sound" data-sound="{{url('assets/audio/click.mp3')}}" href="javascript:void(0)">
                            <span class="text">Reset Password</span>
                            <div class="icon">
                                <img src="{{url('assets/images/arrow-right.svg')}}" alt="Button Arrow" class="tele_img" />
                            </div>
                        </a>

                        <p id="backToLogin">Back to Login</p>
                    </form>
                </div>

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
