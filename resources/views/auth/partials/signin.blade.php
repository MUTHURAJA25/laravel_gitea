<div class="form sign_in" id="loginForm">
    <form method="POST" id="login_form" action="{{route('login')}}">
        @csrf
        <h1>Let's Get You Back In</h1>
        <div class="input_field">
            <input id="EMAIL" type="text" class="" placeholder="" name="email"  value="{{ old('email') }}" autofocus>
            <label for="EMAIL" class=""> Email </label>
            @error('email') <span class="form_error_msg">{{ $message }}</span> @enderror
            <span class="form_error_msg email_error"></span>
        </div>

        <div class="input_field">
            <input id="PASSWORD" type="password" class="" placeholder="" name="password">
            <label for="PASSWORD" class=""> Password </label>
            @error('password') <span class="form_error_msg">{{ $message }}</span> @enderror
            <span class="form_error_msg password_error"></span>
        </div>

        <button
                class="cmn-btn sound"
                type="submit"
                data-sound="{{url('assets/audio/click.mp3')}}"
        >
            <span class="text">Login</span>
            <div class="icon">
                <img
                        src="{{url('assets/images/arrow-right.svg')}}"
                        alt="Button Arrow"
                        class="tele_img"
                />
            </div>
        </button>
    </form>
    <p>Start your journey with Us <span id="signUp"
                                        style="color:rgb(202, 82, 176);cursor: pointer;font-weight: 600;">Sign Up?</span>
    </p>

</div>