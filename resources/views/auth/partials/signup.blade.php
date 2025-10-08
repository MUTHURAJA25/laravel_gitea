<div class="form sign_up">
    <h1>Create an account</h1>
    <form method="POST" action="{{route('register')}}" id="register_form" class="form-wrapper">
        @csrf
        <div class="input_field">
            <input id="NAME" type="text" value="{{ old('name') }}" class="" placeholder="" name="name"
                >
            <label for="NAME" class=""> Name </label>
            <span class="form_error_msg name_error"></span>
        </div>

        <div class="input_field">
            <input id="EMAIL" type="email" value="{{ old('email') }}" class="" placeholder=""
                   name="email">
            <label for="EMAIL" class=""> Email ID </label>
            <span class="form_error_msg email_error"></span>
        </div>

        <div class="input_field">
            <input id="PHONE_NUMBER" type="text" value="{{ old('phone_number') }}" class=""
                   placeholder="" name="phone_number">
            <label for="PHONE_NUMBER" class=""> Phone number </label>
            <span class="form_error_msg phone_number_error"></span>
        </div>

        <div class="input_field">
            <input id="PASSWORD" type="password" class="" placeholder=""
                   name="password">
            <label for="PASSWORD" class=""> Password </label>
            <span class="form_error_msg"></span>
        </div>
        <div class="input_field">
            <input id="CONFIRM PASSWORD" type="password" class=""
                   placeholder="" name="password_confirmation">
            <label for="CONFIRM PASSWORD" class="">Confirm Password </label>
            <span class="form_error_msg password_error"></span>
        </div>
        <button
                class="cmn-btn sound"
                type="submit"
                data-sound="{{url('assets/audio/click.mp3')}}"
        >
            <span class="text">Create Account</span>
            <div class="icon">
                <img
                        src="{{url('assets/images/arrow-right.svg')}}"
                        alt="Button Arrow"
                        class="tele_img"
                />
            </div>
        </button>
    </form>
    <p>Already have an account please <span id="signIn">Sign In?</span></p>

</div>