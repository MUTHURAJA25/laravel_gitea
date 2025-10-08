<div class="modal fade" id="myModal">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="form-wrapper">
                <div class="form-card">
                    <div class="form-container">
                        <h3 class="form-header">
                            Book a demo
                        </h3>
                        <p>Fill in the form below, and a member of our team will get in touch.</p>
                        <form id="enquiry_form" action="{{route('enquiry.submit')}}">
                            @csrf
                            <div class="input_field">
                                <input id="NAME" type="text" class="" placeholder="" name="name">
                                <label for="NAME" class="">
                                    Name
                                </label>
                                <span class="form_error_msg name_error"></span>
                            </div>
                            <div class="input_field">
                                <input id="company_no" type="text" class="" placeholder="" name="company_name"
                                      >
                                <label for="PURPOSE" class="">
                                    Company Name
                                </label>
                                <span class="form_error_msg company_name_error"></span>
                            </div>
                            <div class="input_field">
                                <input id="EMAIL" type="text" class="" placeholder="" name="email">
                                <label for="EMAIL" class="">
                                    Email ID
                                </label>
                                <span class="form_error_msg email_error"></span>
                            </div>
                            <div class="input_field">
                                <input id="PHONE_NUMBER" type="text" class="" placeholder="" name="phone">
                                <label for="PHONE_NUMBER" class="">
                                    Phone number
                                </label>
                                <span class="form_error_msg phone_error"></span>
                            </div>
                            <div class="input_field">
                                <input id="date" type="date" name="expected_date" class="showPicker"/>
                                <label for="date" class="">
                                    Exp. Demo Date
                                </label>
                                <span class="form_error_msg expected_date_error"></span>
                            </div>
                            <div class="input_field">
                                <input id="time" type="text" name="expected_time" class="time"/>
                                <label for="time" class="">
                                    Exp. Demo Time
                                </label>
                                <span class="form_error_msg expected_time_error"></span>
                            </div>
                            <div class=" input_field textarea_field">
                                <textarea id="MESSAGE" class="" placeholder="" name="message"></textarea>
                                <label for="MESSAGE" class="">
                                    Message
                                </label>
                                <span class="form_error_msg message_error"></span>
                            </div>
                            @php
                                $reference = $url = '/';
                                    if(request()->segment(1))
                                    {
                                        $reference = ucwords(str_replace('-',' ',request()->segment(1)));
                                        $url = request()->segment(1);
                                    }
                            @endphp
                            <input type="hidden" name="reference" value="{{$reference}}">
                            <input type="hidden" name="url" value="{{$url}}">
                            <button data-btn="" type="submit">
                                <p class=" text-white text-center mx-auto">
                                    Submit
                                </p>
                            </button>
                        </form>
                    </div>
                    <div class="gradient-border-bottom">
                    </div>
                    <div class="card-background">
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>