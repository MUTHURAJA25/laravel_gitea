<script src="{{url('assets/js/jquery.min.js')}}"></script>

@switch(request()->segment(1))

    @case('finlyticz')
    @case('autodebitx')
    @case('bizsettle')
    @case('chequemitra')
    @case('employeexpert')
    @case('finacctz')
    @case('finbankz')
    @case('fingoldz')
    @case('finlyticz')
    @case('saralkyc')
    @case('signsuretm')
    @case('smartbbps')
    @case('about-us')
        <!-- gsap js files -->
        <script src="{{url('assets/js/gsap.min.js')}}"></script>
        <script src="{{url('assets/js/ScrollTrigger.min.js')}}"></script>
        <script src="{{url('assets/js/ScrollToPlugin.min.js')}}"></script>

        <script src="{{url('assets/js/bootstrap.bundle.min.js')}}"></script>

        <!-- local js -->
        <script src="https://unpkg.com/@rive-app/webgl2@latest"></script>
        <script src="{{url('assets/js/loading.js')}}"></script>
        <script src="{{url('assets/js/productpage.js')}}"></script>
        
        <script src="{{url('assets/js/fluid.js')}}"></script>
        @break
    @default
        <script src="{{url('assets/js/swiper.min.js')}}"></script>
        <script src="{{url('assets/js/lenis.min.js')}}"></script>
        <!-- gsap js files -->
        <script src="{{url('assets/js/gsap.min.js')}}"></script>
        <script src="{{url('assets/js/ScrollTrigger.min.js')}}"></script>
        <script src="{{url('assets/js/ScrollToPlugin.min.js')}}"></script>
        <script src="{{url('assets/js/split-type.min.js')}}"></script>

        <script src="{{url('assets/js/fluid.js')}}"></script>
        <!-- =====next==gen==typing js==== -->
        <script src="{{url('assets/js/typed.min.js')}}"></script>
        <script src="{{url('assets/js/bootstrap.bundle.min.js')}}"></script>
        <!-- Owl Carousel -->
        <script src="{{url('assets/js/owl.carousel.min.js')}}"></script>
        <!-- local js -->
        <script src="{{url('assets/js/lottie.min.js')}}"></script>
        <script src="{{url('assets/js/loading.js')}}"></script>
        <script src="{{url('assets/js/main.js')}}"></script>
        <script src="https://unpkg.com/@rive-app/webgl2@latest"></script>
@endswitch

<script src="{{url('assets/js/flatpickr.min.js')}}"></script>
<script src="{{url('assets/js/custom.js')}}"></script>

<script>

</script>

@if(request()->segment(1) == 'login' || request()->segment(1) == 'register')
    <script>
        const signUpButton = document.getElementById("signUp");
        const signInButton = document.getElementById("signIn");
        const container = document.getElementById("container");

        signUpButton.addEventListener("click", () => {
            container.classList.add("right-panel-active");
        });

        signInButton.addEventListener("click", () => {
            container.classList.remove("right-panel-active");
        });

        const forgotToggle = document.getElementById('forgotPasswordToggle');
        const backToLogin = document.getElementById('backToLogin');
        const loginForm = document.getElementById('loginForm');
        const forgotForm = document.getElementById('forgotPasswordForm');

        forgotToggle.addEventListener('click', () => {
            loginForm.style.display = 'none';
            forgotForm.style.display = 'block';
        });

        backToLogin.addEventListener('click', () => {
            forgotForm.style.display = 'none';
            loginForm.style.display = 'block';
        });


    </script>
@endif

@if(request()->segment(1) == null)
    <script>
        function scaleCanvasForHiDPI(canvas) {
            const dpr = window.devicePixelRatio || 1;
            canvas.width = canvas.clientWidth * dpr;
            canvas.height = canvas.clientHeight * dpr;
        }

        const canvas0 = document.getElementById("canvas");
        // const canvas1 = document.getElementById("canvas1");
        scaleCanvasForHiDPI(canvas0);
        // scaleCanvasForHiDPI(canvas1);
        const f = new rive.Rive({
            src: "{{url('assets/riv/payvance_dashboard.riv')}}",
            canvas: document.getElementById("canvas"),
            autoplay: true,
            // artboard: "Arboard", // Optional. If not supplied the default is selected
            stateMachines: "Payvance Dashboard",
            useOffscreenRenderer: true,
            onLoad: () => {
                // Ensure the drawing surface matches the canvas size and device pixel ratio
                f.resizeDrawingSurfaceToCanvas();
            },
        });
        const r = new rive.Rive({
            src: "drag_and_drop_elearning.riv",
            canvas: document.getElementById("canvas1"),
            autoplay: true,
            // artboard: "Arboard", // Optional. If not supplied the default is selected
            stateMachines: "State Machine 1",
            useOffscreenRenderer: true,
            onLoad: () => {
                // Ensure the drawing surface matches the canvas size and device pixel ratio
                r.resizeDrawingSurfaceToCanvas();
            },
        });
    </script>
@endif

@if(request()->segment(1) == 'thank-you')
    <script type="text/javascript">
        $(function () {
            setTimeout(function () {
                window.location.href = "/";
            }, 8000);
        });
    </script>
@endif

<script>

</script>
