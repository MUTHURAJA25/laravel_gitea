<div class="pv_footer_container">
  <div class="footer-brand">
    <div class="footer_logo">
      <a href="{{ url('/') }}"><img src="{{ url('assets/images/footer/PayVance_logo_footer.svg') }}" alt="footer_logo"></a>
    </div>
    <p>
      Experience the new age of payments with PayVance and explore new growth Opportunities to reach greater heights
    </p>
    <div class="social-links">
      <a href="https://www.linkedin.com/company/payvance" class="icon" target="_blank" title="Follow us on Instagram">  <img src="{{ url('assets/images/footer/linked_in.svg') }}" class="icons" alt="footer_logo"> <img src="{{ url('assets/images/footer/linked_in_hover.svg') }}" class="icons_hover" alt="footer_logo"> </a>
      <a href="https://x.com/payvance" class="icon" target="_blank" title="Follow us on twitter"><img src="{{ url('assets/images/footer/twitter.svg') }}" class="icons" alt="footer_logo"> <img src="{{ url('assets/images/footer/twitter_hover.svg') }}" class="icons_hover" alt="footer_logo"> </a>
      <a href="https://www.instagram.com/payvanceinnovations/" class="icon" target="_blank" title="Follow us on instagram"> <img src="{{ url('assets/images/footer/instagram.svg') }}" class="icons" alt="footer_logo"> <img src="{{ url('assets/images/footer/instagram_hover.svg') }}" class="icons_hover" alt="footer_logo"></a>
      <a href="https://www.facebook.com/payvanceinnovation" class="icon" target="_blank" title="Follow us on facebook"><img src="{{ url('assets/images/footer/facebook.svg') }}" class="icons" alt="footer_logo"> <img src="{{ url('assets/images/footer/facebook_hover.svg') }}" class="icons_hover" alt="footer_logo"></a>
    </div>
  </div>

  <div class="footer_list_link">
    <div class="links-group">
      <h4 class="text-gradient">Solutions</h4>
      <ul>
        <li><a href="{{ url('finbankz') }}">Core Banking Solutions</a></li>
        <li><a href="{{ url('bizsettle') }}">Payment Solutions</a></li>
        <li><a href="{{ url('employeexpert') }}">Employee Xpert</a></li>
        <li><a href="{{ url('finlyticz') }}">FinlyticZ</a></li>
      </ul>
    </div>
    <div class="links-group">
      <h4>Company</h4>
      <ul>
        <li><a href="{{ url('about-us') }}">About us</a></li>
        <li><a href="{{ url('contact-us') }}">Contact</a></li>
      </ul>
    </div>
    <div class="links-group">
      <h4>Legal</h4>
      <ul>
        <li><a href="{{ url('privacy-policy') }}">Privacy Policy</a></li>
        <li><a href="{{ url('terms-and-condition') }}">Terms of Service</a></li>
      </ul>
    </div>
  </div>
</div>
<div class="footer-bottom">
  <div class="copyright_text">
    <p>Copyright © {{date('Y')}} Payvance. All rights reserved</p>
  </div>

</div>