@extends('layouts.app')

@section('content')
    <section id="contact-section" class="">
        <div class="container">
            <h1>
              <span class="tilte">Get In Touch </span>
              <!-- <span class="gradient-text"> AI </span> -->
            </h1>
            <p class="sub-title">
              Share your details, and we will connect you with the right Payvance expert.</span
              >
            </p>
            <div class="form-wrapper">
                <div class="form-card">
                    <div></div>
                    <div class="form-container">
                        <h3 class="form-header">Talk to us</h3>
                        <form action="{{route('contactus_store')}}" class="" id="contactus_form" method="POST">
                            @csrf
                            <div class="input_field">
                                <input id="fullname" type="text" class="" placeholder="" name="fullname" />
                                <label for="fullname" class=""> Name </label>
                                <span class="form_error_msg fullname_error"></span>
                            </div>
                            <div class="input_field">
                                <input id="email" type="text" class="" placeholder="" name="email"/>
                                <label for="email" class=""> Email ID </label>
                                <span class="form_error_msg email_error"></span>
                            </div>
                            <div class="input_field">
                                <input id="phone" type="text" class="" placeholder="" name="phone"/>
                                <label for="phone" class=""> Phone number </label>
                                <span class="form_error_msg phone_error"></span>
                            </div>
                            <div class="input_field">
                                <input id="purpose" type="text" class="" placeholder="" name="purpose" />
                                <label for="purpose" class=""> Purpose </label>
                                <span class="form_error_msg purpose_error"></span>
                            </div>
                            <div class="input_field textarea_field">
                            <textarea id="message" class="" placeholder="" name="message"></textarea>
                                <label for="message" class=""> Message </label>
                                <span class="form_error_msg message_error"></span>
                            </div>
                            <button id="CONTACT_SUBMIT" class="" data-btn="" type="submit">
                                <p class="text-white text-center mx-auto">Submit</p>
                            </button>
                        </form>
                    </div>
                    <div class="gradient-border-bottom"></div>
                    <div class="card-background"></div>
                    <div class="border-gradient"></div>
                </div>
            </div>
            <div class="contact-cards">
                <div class="card-item">
                    <div class="border_top"></div>
                    <div class="card-img">
                        <img src="{{url('assets/images/contact-us/mail.png')}}" height="141" width="140" loading="eager" alt="mail icon"/>
                    </div>
                    <div class="card-content">
                        <h5 class="">Email</h5>
                       
                        <a
                    class="font-inter text-18 lg:text-22 font-300"
                    target="_blank"
                    href="mailto:info@payvance.co.in"
                  >
                  info@payvance.co.in
                  </a>
                    </div>
                    <div class="border_bottom"></div>
                    <div class="border-gradient"></div>
                </div>
                <div class="card-item">
                    <div class="border_top"></div>
                    <div class="card-img">
                        <img
                                class="w-full h-full"
                                src="{{url('assets/images/contact-us/phone_num.png')}}"
                                height="140"
                                width="140"
                                loading="eager"
                                alt="mail icon"
                        />
                    </div>
                    <div class="card-content">
                        <h5 class="">Phone number</h5>
                        <a class="" href="tel:+91 7304471349"> +91 7304471349 </a>
                    </div>
                    <div class="border_bottom"></div>
                    <div class="border-gradient"></div>
                </div>
                <div class="card-item">
                    <div class="border_top"></div>
                    <div class="card-img">
                        <img
                                class="w-full h-full"
                                src="{{url('assets/images/contact-us/location.png')}}"
                                height="140"
                                width="140"
                                loading="eager"
                                alt="mail icon"
                        />
                    </div>
                    <div class="card-content">
                        <h5 class="">India</h5>
                        <a
                                class=""
                                target="_blank"
                                href="https://maps.app.goo.gl/Pcw11Rxb6GYVTXSB7"
                        >
                            A112, Centrum Business Square, <br />
                            Road No. 16, Wagle Estate, <br />
                            Thane, Maharashtra - 400604.
                        </a>
                    </div>
                    <div class="border_bottom"></div>
                    <div class="border-gradient"></div>
                </div>
            </div>
        </div>
        <img
                src="{{url('assets/images/contact-us/form_dec.png')}}"
                height="748"
                width="622"
                alt="Decoration image"
                class="side-decoration"
        />
    </section>
@endsection
