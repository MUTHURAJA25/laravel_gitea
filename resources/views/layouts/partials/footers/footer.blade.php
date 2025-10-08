<footer class="footer_section">
    <div class="container">
        @include('layouts.partials.footers.newsletter')
        @include('layouts.partials.footers.footer-nav')
    </div>
    <video loop muted autoplay="autoplay" style="width: 100%;height:100%;">
        <source src="{{ url('assets/videos/payvance_footer_video.webm') }}" type="video/webm">
        Your browser does not support the video tag.
    </video>
</footer>