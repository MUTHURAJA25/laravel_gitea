<div class="footer_top_section">
  <div class="footer_top_text">
    <p>Subscribe for instant <span>Innovation!</span></p>
  </div>
  <div class="top_subscribe">
     <form  class="subscribe-form" action="{{route('subscribe_store')}}" class="" id="subscribe_form" method="POST">
      @csrf
     <div class="subscribe_email_wrapper">
        <input type="email" placeholder="Enter your email" name="email" id="subscribe_email" class="subscribe_email">
      </div>
      <span class="form_error_msg email_error"></span>
      <div class="subscrobe_btn">
        <button class="sound" data-sound="{{ url('assets/audio/click.mp3') }}" >subscribe</button>
      </div>
    </form>
  </div>
</div>