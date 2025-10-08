@if(request()->segment(1) == 'privacy-policy' || request()->segment(1) == 'terms-and-condition')
    <div class="page_header">
        @endif
        <header>
            <div class="top-header-fade">
            <div class="container">
                @include('layouts.partials.headers.header-top-nav')
                 </div>
             </div>

            <!-- ======header===toggle===== -->
            @include('layouts.partials.headers.header-right-nav')

            @switch(request()->segment(1))
                @case(null)
                    <section id="pv_banner" style="position: relative;">
                        <img src="{{ url('assets/images/banner/banner_logo_arrow.svg') }}" alt="arrow" id="cookie1"
                             class="banner_fadeInUp delay-2s">
                        <div class="container">
                            <div class="pv_banner_content">
                                <h2 class="pv_secure banner_fadeInUp"> Revolutionize</h2>
                                <h2 class="banner_fadeInUp">Your Banking Experience</h2>
                                <p class="banner_fadeInUp delay-1s">Innovating Banking and Payments for a Smarter, More Empowered Future</p>
                                <div class="d-flex justify-content-center banner_fadeInUp delay-2s">
                                    <a class="cmn-btn sound" data-sound="{{ url('assets/audio/click.mp3') }}"
                                       href="{{ url('contact-us') }}">
                                        <span class="text">Get Started</span>
                                        <div class="icon">
                                            <img src="{{ url('assets/images/arrow-right.svg') }}" alt="Button Arrow"
                                                 class="tele_img">
                                        </div>
                                    </a>
                                </div>
                                <h4 class="pv_jump-text banner_fadeInUp delay-2s">
                                <span class="white char">T</span><span class="white char">r</span><span class="white char">u</span><span
                                class="white char">s</span><span class="white char">t</span><span class="white char">e</span><span
                                class="white char">d</span><span>&nbsp;</span><span class="white char">b</span><span
                                class="white char">y</span><span>&nbsp;</span>
                                <span class="char">I</span><span class="char">n</span><span class="char">d</span><span
                                class="char">u</span><span class="char">s</span><span class="char">t</span><span class="char">r</span><span
                                class="char">y</span><span>&nbsp;</span>
                                <span class="char">e</span><span class="char">x</span><span class="char">p</span><span
                                class="char">e</span><span class="char">r</span><span class="char">t</span><span
                                class="char">s</span><span>&nbsp;&nbsp;</span>
                                <span class="char">&</span><span>&nbsp;</span>
                                <span class="char">H</span><span class="char">a</span><span class="char">p</span><span
                                class="char">p</span><span class="char">y</span><span>&nbsp;</span>
                                <span class="char">c</span><span class="char">o</span><span class="char">m</span><span
                                class="char">p</span><span class="char">a</span><span class="char">n</span><span class="char">i</span><span
                                class="char">e</span><span class="char">s</span>
                            </h4>
                                <!-- <div class="ai_integration bounce">
                                                <p>AI Integration</p>
                                              </div> -->
                                <img src="{{ url('assets/images/banner/banner_ai_integration.svg') }}" alt="imtegration"
                                     class="ai_integration">
                            </div>
                        </div>
                    </section>
                    <video width="" loop muted autoplay="autoplay" style="width: 100%; mix-blend-mode: difference;">
                        <source src="{{ url('assets/videos/hero-screen.webm') }}" type="video/webm">
                        Your browser does not support the video tag.
                    </video>
                    @break
                @case('autodebitx')
                    <section id="pv_product" style="position: relative;">
                        <div class="container">
                            <div class="pv_banner_content">
                                <div class="logo">AutoDebitX</div>
                                <h2 class="banner_fadeInUp delay-1s">Automated EMI Collections. On Time, <br> Every Time.</h2>
                                <div class="d-flex banner_button justify-content-center align-items-center banner_fadeInUp delay-2s">
                                    <!-- <img src="{{ url('assets/images/product/banner_arrow.svg') }}" alt="dashboard" class="spring_icon"/> -->
                                    <video src="{{url('assets/images/product/Arrow_animation.webm')}}"
                                           class="spring_icon"
                                           autoplay loop type="video/webm" muted></video>
                                    <a class="cmn-btn sound" data-sound="{{url('assets/click.mp3')}}"
                                       href="{{ url('contact-us') }}">
                                        <span class="text">Get Started</span>
                                        <div class="icon ">
                                            <img src="{{url('assets/images/arrow-right.svg')}}" alt="Button Arrow"
                                                 class="tele_img">
                                        </div>
                                    </a>
                                    <a class="cmn-btn sound" data-sound="{{url('assets/click.mp3')}}"
                                       href="javascript:void(0)"  data-bs-toggle="modal" data-bs-target="#myModal" >
                                        <span class="text">Get a Demo</span>
                                        <div class="icon">
                                            <img src="{{url('assets/images/product/phone_icon.svg')}}" alt="Phone"
                                                 class="tele_img"
                                                 width="12px" height="12px">
                                        </div>
                                    </a>
                                </div>
                                <div class="pv_product_dashboard">
                                    <svg style="position: absolute; width: 0; height: 0;">
                                        <filter id="unopaq" y="-100%" height="300%" x="-100%" width="300%">
                                            <feColorMatrix
                                                    values="1 0 0 0 0
                                      0 1 0 0 0
                                      0 0 1 0 0
                                      0 0 0 5 0"
                                            ></feColorMatrix>
                                        </filter>
                                        <filter id="unopaq2" y="-100%" height="300%" x="-100%" width="300%">
                                            <feColorMatrix
                                                    values="1 0 0 0 0
                                      0 1 0 0 0
                                      0 0 1 0 0
                                      0 0 0 10 0"
                                            ></feColorMatrix>
                                        </filter>
                                        <filter id="unopaq3" y="-100%" height="300%" x="-100%" width="300%">
                                            <feColorMatrix
                                                    values="1 0 0 1 0
                                      0 1 0 1 0
                                      0 0 1 1 0
                                      0 0 0 2 0"
                                            ></feColorMatrix>
                                        </filter>
                                    </svg>
                                    <div class="spin spin-blur"></div>
                                    <div class="spin spin-intense"></div>
                                    <div class="backdrop"></div>
                                    <div class="card-border">
                                        <div class="spin spin-inside"></div>
                                    </div>
                                    <img src="{{url('assets/images/product/dashboard/autodebitx_dashboard.svg')}}" alt="autodebitx_dashboard"/>
                                </div>
                            </div>
                        </div>
                        <img src="{{ url('assets/images/products_section/dashboard_btm_strip.png') }}" alt="dashboardstrip" class="dashboard_btm_strip" />
                    </section>
                    @break
                @case('employeexpert')
                    <section id="pv_product" style="position: relative;">
                        <div class="container">
                            <div class="pv_banner_content">
                                <div class="logo">EmployeeXpert</div>
                                <h2 class="banner_fadeInUp delay-1s">Making employee management effortless <br> and insightful</h2>
                                <!-- <p class="banner_fadeInUp delay-2s">Transform complex financial data into actionable intelligence with our enterprise-grade <br>warehouse solution tailored for Indian banks, processing over 10 million transactions daily with <br> 99.99% accuracy across multiple states and UT</p> -->
                                <div class="d-flex banner_button justify-content-center align-items-center banner_fadeInUp delay-2s">
                                    <!-- <img src="{{ url('assets/images/product/banner_arrow.svg') }}" alt="dashboard" class="spring_icon"/> -->
                                    <video src="{{url('assets/images/product/Arrow_animation.webm')}}"
                                           class="spring_icon" autoplay
                                           loop type="video/webm" muted></video>
                                    <a class="cmn-btn sound" data-sound="{{url('assets/click.mp3')}}"
                                       href="{{ url('contact-us') }}">
                                        <span class="text">Get Started</span>
                                        <div class="icon ">
                                            <img src="{{url('assets/images/arrow-right.svg')}}" alt="Button Arrow"
                                                 class="tele_img">
                                        </div>
                                    </a>
                                    <a class="cmn-btn sound" data-sound="{{url('assets/click.mp3')}}"
                                       href="javascript:void(0)"  data-bs-toggle="modal" data-bs-target="#myModal">
                                        <span class="text">Get a Demo</span>
                                        <div class="icon">
                                            <img src="{{url('assets/images/product/phone_icon.svg')}}" alt="Phone"
                                                 class="tele_img"
                                                 width="12px" height="12px">
                                        </div>
                                    </a>
                                </div>
                                <div class="pv_product_dashboard">
                                    <svg style="position: absolute; width: 0; height: 0;">
                                        <filter id="unopaq" y="-100%" height="300%" x="-100%" width="300%">
                                            <feColorMatrix
                                                    values="1 0 0 0 0
                                      0 1 0 0 0 
                                      0 0 1 0 0 
                                      0 0 0 5 0"
                                            ></feColorMatrix>
                                        </filter>
                                        <filter id="unopaq2" y="-100%" height="300%" x="-100%" width="300%">
                                            <feColorMatrix
                                                    values="1 0 0 0 0
                                      0 1 0 0 0 
                                      0 0 1 0 0 
                                      0 0 0 10 0"
                                            ></feColorMatrix>
                                        </filter>
                                        <filter id="unopaq3" y="-100%" height="300%" x="-100%" width="300%">
                                            <feColorMatrix
                                                    values="1 0 0 1 0
                                      0 1 0 1 0 
                                      0 0 1 1 0 
                                      0 0 0 2 0"
                                            ></feColorMatrix>
                                        </filter>
                                    </svg>
                                    <div class="spin spin-blur"></div>
                                    <div class="spin spin-intense"></div>
                                    <div class="backdrop"></div>
                                    <div class="card-border">
                                        <div class="spin spin-inside"></div>
                                    </div>
                                    <img src="{{url('assets/images/product/dashboard/employeexpert_dashboard.svg')}}" alt="employeexpert_dashboard"/>
                                </div>
                            </div>
                        </div>
                        <img src="{{ url('assets/images/products_section/dashboard_btm_strip.png') }}" alt="dashboardstrip" class="dashboard_btm_strip" />
                    </section>
                    @break
                @case('bizsettle')
                    <section id="pv_product" style="position: relative;">
                        <div class="container">
                            <div class="pv_banner_content">
                                <div class="logo">BizSettle</div>
                                <h2 class="banner_fadeInUp delay-1s">Your complete solution for seamless and modern merchant management
                                </h2>
                                <!-- <p class="banner_fadeInUp delay-2s">Transform complex financial data into actionable intelligence with our enterprise-grade <br>warehouse solution tailored for Indian banks, processing over 10 million transactions daily with <br> 99.99% accuracy across multiple states and UT</p> -->
                                <div class="d-flex banner_button justify-content-center align-items-center banner_fadeInUp delay-2s">
                                    <!-- <img src="{{ url('assets/images/product/banner_arrow.svg') }}" alt="dashboard" class="spring_icon"/> -->
                                    <video src="{{url('assets/images/product/Arrow_animation.webm')}}"
                                           class="spring_icon" autoplay loop
                                           type="video/webm" muted></video>
                                    <a class="cmn-btn sound" data-sound="{{url('assets/click.mp3')}}"
                                       href="{{ url('contact-us') }}">
                                        <span class="text">Get Started</span>
                                        <div class="icon ">
                                            <img src="{{url('assets/images/arrow-right.svg')}}" alt="Button Arrow"
                                                 class="tele_img">
                                        </div>
                                    </a>
                                    <a class="cmn-btn sound" data-sound="{{url('assets/click.mp3')}}"
                                       href="javascript:void(0)"  data-bs-toggle="modal" data-bs-target="#myModal">
                                        <span class="text">Get a Demo</span>
                                        <div class="icon">
                                            <img src="{{url('assets/images/product/phone_icon.svg')}}" alt="Phone"
                                                 class="tele_img" width="12px" height="12px">
                                        </div>
                                    </a>
                                </div>
                                <div class="pv_product_dashboard">
                                    <svg style="position: absolute; width: 0; height: 0;">
                                        <filter id="unopaq" y="-100%" height="300%" x="-100%" width="300%">
                                            <feColorMatrix values="1 0 0 0 0
                                                    0 1 0 0 0 
                                                    0 0 1 0 0 
                                                    0 0 0 5 0"></feColorMatrix>
                                        </filter>
                                        <filter id="unopaq2" y="-100%" height="300%" x="-100%" width="300%">
                                            <feColorMatrix values="1 0 0 0 0
                                                    0 1 0 0 0 
                                                    0 0 1 0 0 
                                                    0 0 0 10 0"></feColorMatrix>
                                        </filter>
                                        <filter id="unopaq3" y="-100%" height="300%" x="-100%" width="300%">
                                            <feColorMatrix values="1 0 0 1 0
                                                    0 1 0 1 0 
                                                    0 0 1 1 0 
                                                    0 0 0 2 0"></feColorMatrix>
                                        </filter>
                                    </svg>
                                    <div class="spin spin-blur"></div>
                                    <div class="spin spin-intense"></div>
                                    <div class="backdrop"></div>
                                    <div class="card-border">
                                        <div class="spin spin-inside"></div>
                                    </div>
                                    <img src="{{url('assets/images/product/dashboard/bizsettle_dashboard.svg')}}" alt="bizsettle_dashboard"/>
                                </div>
                            </div>
                        </div>
                        <img src="{{ url('assets/images/products_section/dashboard_btm_strip.png') }}" alt="dashboardstrip" class="dashboard_btm_strip" />
                    </section>
                    @break
                @case('chequemitra')
                    <section id="pv_product" style="position: relative;">
                        <div class="container">
                            <div class="pv_banner_content">
                                <div class="logo">ChequeMitra</div>
                                <h2 class="banner_fadeInUp delay-1s">Smart Cheque Handling for a Smarter Bharat</h2>
                                <!-- <p class="banner_fadeInUp delay-2s">Transform complex financial data into actionable intelligence with our enterprise-grade <br>warehouse solution tailored for Indian banks, processing over 10 million transactions daily with <br> 99.99% accuracy across multiple states and UT</p> -->
                                <div class="d-flex banner_button justify-content-center align-items-center banner_fadeInUp delay-2s">
                                    <!-- <img src="{{ url('assets/images/product/banner_arrow.svg') }}" alt="dashboard" class="spring_icon"/> -->
                                    <video src="{{url('assets/images/product/Arrow_animation.webm')}}"
                                           class="spring_icon" autoplay loop type="video/webm" muted></video>
                                    <a class="cmn-btn sound" data-sound="{{url('assets/click.mp3')}}"
                                       href="{{ url('contact-us') }}">
                                        <span class="text">Get Started</span>
                                        <div class="icon ">
                                            <img src="{{url('assets/images/arrow-right.svg')}}" alt="Button Arrow"
                                                 class="tele_img">
                                        </div>
                                    </a>
                                    <a class="cmn-btn sound" data-sound="{{url('assets/click.mp3')}}"
                                       href="javascript:void(0)"  data-bs-toggle="modal" data-bs-target="#myModal">
                                        <span class="text">Get a Demo</span>
                                        <div class="icon">
                                            <img src="{{url('assets/images/product/phone_icon.svg')}}" alt="Phone"
                                                 class="tele_img" width="12px" height="12px">
                                        </div>
                                    </a>
                                </div>
                                <div class="pv_product_dashboard">
                                    <svg style="position: absolute; width: 0; height: 0;">
                                        <filter id="unopaq" y="-100%" height="300%" x="-100%" width="300%">
                                            <feColorMatrix
                                                    values="1 0 0 0 0
                                      0 1 0 0 0 
                                      0 0 1 0 0 
                                      0 0 0 5 0"
                                            ></feColorMatrix>
                                        </filter>
                                        <filter id="unopaq2" y="-100%" height="300%" x="-100%" width="300%">
                                            <feColorMatrix
                                                    values="1 0 0 0 0
                                      0 1 0 0 0 
                                      0 0 1 0 0 
                                      0 0 0 10 0"
                                            ></feColorMatrix>
                                        </filter>
                                        <filter id="unopaq3" y="-100%" height="300%" x="-100%" width="300%">
                                            <feColorMatrix
                                                    values="1 0 0 1 0
                                      0 1 0 1 0 
                                      0 0 1 1 0 
                                      0 0 0 2 0"
                                            ></feColorMatrix>
                                        </filter>
                                    </svg>
                                    <div class="spin spin-blur"></div>
                                    <div class="spin spin-intense"></div>
                                    <div class="backdrop"></div>
                                    <div class="card-border">
                                        <div class="spin spin-inside"></div>
                                    </div>
                                    <img src="{{url('assets/images/product/dashboard/chequemitra_dashboard.svg')}}" alt="chequemitra_dashboard"/>
                                </div>
                            </div>
                        </div>
                        <img src="{{ url('assets/images/products_section/dashboard_btm_strip.png') }}" alt="dashboardstrip" class="dashboard_btm_strip" />
                    </section>
                    @break
                @case('finacctz')
                    <section id="pv_product" style="position: relative;">
                        <div class="container">
                            <div class="pv_banner_content">
                                <div class="logo">FinAcctZ</div>
                                <h2 class="banner_fadeInUp delay-1s">Drive transparency and trust in every transaction</h2>
                                <!-- <p class="banner_fadeInUp delay-2s">Transform complex financial data into actionable intelligence with our enterprise-grade <br>warehouse solution tailored for Indian banks, processing over 10 million transactions daily with <br> 99.99% accuracy across multiple states and UT</p> -->
                                <div class="d-flex banner_button justify-content-center align-items-center banner_fadeInUp delay-2s">
                                    <!-- <img src="{{ url('assets/images/product/banner_arrow.svg') }}" alt="dashboard" class="spring_icon"/> -->
                                    <video src="{{url('assets/images/product/Arrow_animation.webm')}}"
                                           class="spring_icon" autoplay loop type="video/webm" muted></video>
                                    <a class="cmn-btn sound" data-sound="{{url('assets/click.mp3')}}"
                                       href="{{ url('contact-us') }}">
                                        <span class="text">Get Started</span>
                                        <div class="icon ">
                                            <img src="{{url('assets/images/arrow-right.svg')}}" alt="Button Arrow"
                                                 class="tele_img">
                                        </div>
                                    </a>
                                    <a class="cmn-btn sound" data-sound="{{url('assets/click.mp3')}}"
                                       href="javascript:void(0)"  data-bs-toggle="modal" data-bs-target="#myModal">
                                        <span class="text">Get a Demo</span>
                                        <div class="icon">
                                            <img src="{{url('assets/images/product/phone_icon.svg')}}" alt="Phone"
                                                 class="tele_img" width="12px" height="12px">
                                        </div>
                                    </a>
                                </div>
                                <div class="pv_product_dashboard">
                                    <svg style="position: absolute; width: 0; height: 0;">
                                        <filter id="unopaq" y="-100%" height="300%" x="-100%" width="300%">
                                            <feColorMatrix
                                                    values="1 0 0 0 0
                                      0 1 0 0 0 
                                      0 0 1 0 0 
                                      0 0 0 5 0"
                                            ></feColorMatrix>
                                        </filter>
                                        <filter id="unopaq2" y="-100%" height="300%" x="-100%" width="300%">
                                            <feColorMatrix
                                                    values="1 0 0 0 0
                                      0 1 0 0 0 
                                      0 0 1 0 0 
                                      0 0 0 10 0"
                                            ></feColorMatrix>
                                        </filter>
                                        <filter id="unopaq3" y="-100%" height="300%" x="-100%" width="300%">
                                            <feColorMatrix
                                                    values="1 0 0 1 0
                                      0 1 0 1 0 
                                      0 0 1 1 0 
                                      0 0 0 2 0"
                                            ></feColorMatrix>
                                        </filter>
                                    </svg>
                                    <div class="spin spin-blur"></div>
                                    <div class="spin spin-intense"></div>
                                    <div class="backdrop"></div>
                                    <div class="card-border">
                                        <div class="spin spin-inside"></div>
                                    </div>
                                    <img src="{{url('assets/images/product/dashboard/finacctz_dashboard.svg')}}" alt="finacctz_dashboard"/>
                                </div>
                            </div>
                        </div>
                        <img src="{{ url('assets/images/products_section/dashboard_btm_strip.png') }}" alt="dashboardstrip" class="dashboard_btm_strip" />
                    </section>
                    @break
                @case('finbankz')
                    <section id="pv_product" style="position: relative;">
                        <div class="container">
                            <div class="pv_banner_content">
                                <div class="logo">FinBankZ</div>
                                <h2 class="banner_fadeInUp delay-1s">Simplifying banking at its core, so you can scale
                                    without limits </h2>
                                <!-- <p class="banner_fadeInUp delay-2s">Transform complex financial data into actionable intelligence with our enterprise-grade <br>warehouse solution tailored for Indian banks, processing over 10 million transactions daily with <br> 99.99% accuracy across multiple states and UT</p> -->
                                <div class="d-flex banner_button justify-content-center align-items-center banner_fadeInUp delay-2s">
                                    <!-- <img src="{{ url('assets/images/product/banner_arrow.svg') }}" alt="dashboard" class="spring_icon"/> -->
                                    <video src="{{url('assets/images/product/Arrow_animation.webm')}}"
                                           class="spring_icon" autoplay loop type="video/webm" muted></video>
                                    <a class="cmn-btn sound" data-sound="{{url('assets/click.mp3')}}"
                                       href="{{ url('contact-us') }}">
                                        <span class="text">Get Started</span>
                                        <div class="icon ">
                                            <img src="{{url('assets/images/arrow-right.svg')}}" alt="Button Arrow"
                                                 class="tele_img">
                                        </div>
                                    </a>
                                    <a class="cmn-btn sound" data-sound="{{url('assets/click.mp3')}}"
                                       href="javascript:void(0)"  data-bs-toggle="modal" data-bs-target="#myModal">
                                        <span class="text">Get a Demo</span>
                                        <div class="icon">
                                            <img src="{{url('assets/images/product/phone_icon.svg')}}" alt="Phone"
                                                 class="tele_img" width="12px" height="12px">
                                        </div>
                                    </a>
                                </div>
                                <div class="pv_product_dashboard">
                                    <svg style="position: absolute; width: 0; height: 0;">
                                        <filter id="unopaq" y="-100%" height="300%" x="-100%" width="300%">
                                            <feColorMatrix
                                                    values="1 0 0 0 0
                                      0 1 0 0 0 
                                      0 0 1 0 0 
                                      0 0 0 5 0"
                                            ></feColorMatrix>
                                        </filter>
                                        <filter id="unopaq2" y="-100%" height="300%" x="-100%" width="300%">
                                            <feColorMatrix
                                                    values="1 0 0 0 0
                                      0 1 0 0 0 
                                      0 0 1 0 0 
                                      0 0 0 10 0"
                                            ></feColorMatrix>
                                        </filter>
                                        <filter id="unopaq3" y="-100%" height="300%" x="-100%" width="300%">
                                            <feColorMatrix
                                                    values="1 0 0 1 0
                                      0 1 0 1 0 
                                      0 0 1 1 0 
                                      0 0 0 2 0"
                                            ></feColorMatrix>
                                        </filter>
                                    </svg>
                                    <div class="spin spin-blur"></div>
                                    <div class="spin spin-intense"></div>
                                    <div class="backdrop"></div>
                                    <div class="card-border">
                                        <div class="spin spin-inside"></div>
                                    </div>
                                    <img src="{{url('assets/images/product/dashboard/finbankz_dashboard.svg')}}" alt="finbankz_dashboard"/>
                                </div>
                            </div>
                        </div>
                        <img src="{{ url('assets/images/products_section/dashboard_btm_strip.png') }}" alt="dashboardstrip" class="dashboard_btm_strip" />
                    </section>
                    @break
                @case('fingoldz')
                    <section id="pv_product" style="position: relative;">
                        <div class="container">
                            <div class="pv_banner_content">
                                <div class="logo">FinGoldZ</div>
                                <h2 class="banner_fadeInUp delay-1s">Redefine borrowing with the brilliance of gold through instant loans and infinite possibilities</h2>
                                <!-- <p class="banner_fadeInUp delay-2s">Transform complex financial data into actionable intelligence with our enterprise-grade <br>warehouse solution tailored for Indian banks, processing over 10 million transactions daily with <br> 99.99% accuracy across multiple states and UT</p> -->
                                <div class="d-flex banner_button justify-content-center align-items-center banner_fadeInUp delay-2s">
                                    <!-- <img src="{{ url('assets/images/product/banner_arrow.svg') }}" alt="dashboard" class="spring_icon"/> -->
                                    <video src="{{url('assets/images/product/Arrow_animation.webm')}}"
                                           class="spring_icon" autoplay loop type="video/webm" muted></video>
                                    <a class="cmn-btn sound" data-sound="{{url('assets/click.mp3')}}"
                                       href="{{ url('contact-us') }}">
                                        <span class="text">Get Started</span>
                                        <div class="icon ">
                                            <img src="{{url('assets/images/arrow-right.svg')}}" alt="Button Arrow"
                                                 class="tele_img">
                                        </div>
                                    </a>
                                    <a class="cmn-btn sound" data-sound="{{url('assets/click.mp3')}}"
                                       href="javascript:void(0)"  data-bs-toggle="modal" data-bs-target="#myModal">
                                        <span class="text">Get a Demo</span>
                                        <div class="icon">
                                            <img src="{{url('assets/images/product/phone_icon.svg')}}" alt="Phone"
                                                 class="tele_img" width="12px" height="12px">
                                        </div>
                                    </a>
                                </div>
                                <div class="pv_product_dashboard">
                                    <svg style="position: absolute; width: 0; height: 0;">
                                        <filter id="unopaq" y="-100%" height="300%" x="-100%" width="300%">
                                            <feColorMatrix
                                                    values="1 0 0 0 0
                                      0 1 0 0 0 
                                      0 0 1 0 0 
                                      0 0 0 5 0"
                                            ></feColorMatrix>
                                        </filter>
                                        <filter id="unopaq2" y="-100%" height="300%" x="-100%" width="300%">
                                            <feColorMatrix
                                                    values="1 0 0 0 0
                                      0 1 0 0 0 
                                      0 0 1 0 0 
                                      0 0 0 10 0"
                                            ></feColorMatrix>
                                        </filter>
                                        <filter id="unopaq3" y="-100%" height="300%" x="-100%" width="300%">
                                            <feColorMatrix
                                                    values="1 0 0 1 0
                                      0 1 0 1 0 
                                      0 0 1 1 0 
                                      0 0 0 2 0"
                                            ></feColorMatrix>
                                        </filter>
                                    </svg>
                                    <div class="spin spin-blur"></div>
                                    <div class="spin spin-intense"></div>
                                    <div class="backdrop"></div>
                                    <div class="card-border">
                                        <div class="spin spin-inside"></div>
                                    </div>
                                    <img src="{{url('assets/images/product/dashboard/fingoldz_dashboard.svg')}}" alt="fingoldz_dashboard"/>
                                </div>
                            </div>
                        </div>
                        <img src="{{ url('assets/images/products_section/dashboard_btm_strip.png') }}" alt="dashboardstrip" class="dashboard_btm_strip" />
                    </section>
                    @break
                @case('finlyticz')
                    <section id="pv_product" style="position: relative;">
                        <div class="container">
                            <div class="pv_banner_content">
                                <div class="logo">FinlyticZ</div>
                                <h2 class="banner_fadeInUp delay-1s">Precision Analytics for Smarter Finance</h2>
                                <!-- <p class="banner_fadeInUp delay-2s">Transform complex financial data into actionable intelligence with our enterprise-grade <br>warehouse solution tailored for Indian banks, processing over 10 million transactions daily with <br> 99.99% accuracy across multiple states and UT</p> -->
                                <div class="d-flex banner_button justify-content-center align-items-center banner_fadeInUp delay-2s">
                                    <!-- <img src="{{ url('assets/images/product/banner_arrow.svg') }}" alt="dashboard" class="spring_icon"/> -->
                                    <video src="{{url('assets/images/product/Arrow_animation.webm')}}"
                                           class="spring_icon" autoplay loop type="video/webm" muted></video>
                                    <a class="cmn-btn sound" data-sound="{{url('assets/click.mp3')}}"
                                       href="{{ url('contact-us') }}">
                                        <span class="text">Get Started</span>
                                        <div class="icon ">
                                            <img src="{{url('assets/images/arrow-right.svg')}}" alt="Button Arrow"
                                                 class="tele_img">
                                        </div>
                                    </a>
                                    <a class="cmn-btn sound" data-sound="{{url('assets/click.mp3')}}"
                                       href="javascript:void(0)"  data-bs-toggle="modal" data-bs-target="#myModal">
                                        <span class="text">Get a Demo</span>
                                        <div class="icon">
                                            <img src="{{url('assets/images/product/phone_icon.svg')}}" alt="Phone"
                                                 class="tele_img" width="12px" height="12px">
                                        </div>
                                    </a>
                                </div>
                                <div class="pv_product_dashboard">
                                    <svg style="position: absolute; width: 0; height: 0;">
                                        <filter id="unopaq" y="-100%" height="300%" x="-100%" width="300%">
                                            <feColorMatrix
                                                    values="1 0 0 0 0
                                      0 1 0 0 0 
                                      0 0 1 0 0 
                                      0 0 0 5 0"
                                            ></feColorMatrix>
                                        </filter>
                                        <filter id="unopaq2" y="-100%" height="300%" x="-100%" width="300%">
                                            <feColorMatrix
                                                    values="1 0 0 0 0
                                      0 1 0 0 0 
                                      0 0 1 0 0 
                                      0 0 0 10 0"
                                            ></feColorMatrix>
                                        </filter>
                                        <filter id="unopaq3" y="-100%" height="300%" x="-100%" width="300%">
                                            <feColorMatrix
                                                    values="1 0 0 1 0
                                      0 1 0 1 0 
                                      0 0 1 1 0 
                                      0 0 0 2 0"
                                            ></feColorMatrix>
                                        </filter>
                                    </svg>
                                    <div class="spin spin-blur"></div>
                                    <div class="spin spin-intense"></div>
                                    <div class="backdrop"></div>
                                    <div class="card-border">
                                        <div class="spin spin-inside"></div>
                                    </div>
                                    <img src="{{url('assets/images/product/dashboard/finlyticz_dashboard.png')}}" alt="finlyticz_dashboard"/>
                                </div>
                            </div>
                        </div>
                        <img src="{{ url('assets/images/products_section/dashboard_btm_strip.png') }}" alt="dashboardstrip" class="dashboard_btm_strip" />
                    </section>
                    @break
                @case('saralkyc')
                    <section id="pv_product" style="position: relative;">
                        <div class="container">
                            <div class="pv_banner_content">
                                <div class="logo">SaralKYC</div>
                                <h2 class="banner_fadeInUp delay-1s">Verified in a Click,  Confirmed in a Flash</h2>
                                <!-- <p class="banner_fadeInUp delay-2s">Transform complex financial data into actionable intelligence with our enterprise-grade <br>warehouse solution tailored for Indian banks, processing over 10 million transactions daily with <br> 99.99% accuracy across multiple states and UT</p> -->
                                <div class="d-flex banner_button justify-content-center align-items-center banner_fadeInUp delay-2s">
                                    <!-- <img src="{{ url('assets/images/product/banner_arrow.svg') }}" alt="dashboard" class="spring_icon"/> -->
                                    <video src="{{url('assets/images/product/Arrow_animation.webm')}}"
                                           class="spring_icon" autoplay loop type="video/webm" muted></video>
                                    <a class="cmn-btn sound" data-sound="{{url('assets/click.mp3')}}"
                                       href="{{ url('contact-us') }}">
                                        <span class="text">Get Started</span>
                                        <div class="icon ">
                                            <img src="{{url('assets/images/arrow-right.svg')}}" alt="Button Arrow"
                                                 class="tele_img">
                                        </div>
                                    </a>
                                    <a class="cmn-btn sound" data-sound="{{url('assets/click.mp3')}}"
                                       href="javascript:void(0)"  data-bs-toggle="modal" data-bs-target="#myModal">
                                        <span class="text">Get a Demo</span>
                                        <div class="icon">
                                            <img src="{{url('assets/images/product/phone_icon.svg')}}" alt="Phone"
                                                 class="tele_img" width="12px" height="12px">
                                        </div>
                                    </a>
                                </div>
                                <div class="pv_product_dashboard">
                                    <svg style="position: absolute; width: 0; height: 0;">
                                        <filter id="unopaq" y="-100%" height="300%" x="-100%" width="300%">
                                            <feColorMatrix
                                                    values="1 0 0 0 0
                                      0 1 0 0 0 
                                      0 0 1 0 0 
                                      0 0 0 5 0"
                                            ></feColorMatrix>
                                        </filter>
                                        <filter id="unopaq2" y="-100%" height="300%" x="-100%" width="300%">
                                            <feColorMatrix
                                                    values="1 0 0 0 0
                                      0 1 0 0 0 
                                      0 0 1 0 0 
                                      0 0 0 10 0"
                                            ></feColorMatrix>
                                        </filter>
                                        <filter id="unopaq3" y="-100%" height="300%" x="-100%" width="300%">
                                            <feColorMatrix
                                                    values="1 0 0 1 0
                                      0 1 0 1 0 
                                      0 0 1 1 0 
                                      0 0 0 2 0"
                                            ></feColorMatrix>
                                        </filter>
                                    </svg>
                                    <div class="spin spin-blur"></div>
                                    <div class="spin spin-intense"></div>
                                    <div class="backdrop"></div>
                                    <div class="card-border">
                                        <div class="spin spin-inside"></div>
                                    </div>
                                    <img src="{{url('assets/images/product/dashboard/saralkyc_dashboard.svg')}}" alt="saralkyc_dashboard"/>
                                </div>
                            </div>
                        </div>
                        <img src="{{ url('assets/images/products_section/dashboard_btm_strip.png') }}" alt="dashboardstrip" class="dashboard_btm_strip" />
                    </section>
                    @break
                @case('signsuretm')
                    <section id="pv_product" style="position: relative;">
                        <div class="container">
                            <div class="pv_banner_content">
                                <div class="logo">SignSure<sup>TM</sup></div>
                                <h2 class="banner_fadeInUp delay-1s">Your reliable partner for secure and seamless<br>
                                    e-signature workflows</h2>
                                <!-- <p class="banner_fadeInUp delay-2s">Transform complex financial data into actionable intelligence with our enterprise-grade <br>warehouse solution tailored for Indian banks, processing over 10 million transactions daily with <br> 99.99% accuracy across multiple states and UT</p> -->
                                <div class="d-flex banner_button justify-content-center align-items-center banner_fadeInUp delay-2s">
                                    <!-- <img src="{{ url('assets/images/product/banner_arrow.svg') }}" alt="dashboard" class="spring_icon"/> -->
                                    <video src="{{url('assets/images/product/Arrow_animation.webm')}}"
                                           class="spring_icon" autoplay loop type="video/webm" muted></video>
                                    <a class="cmn-btn sound" data-sound="{{url('assets/click.mp3')}}"
                                       href="{{ url('contact-us') }}">
                                        <span class="text">Get Started</span>
                                        <div class="icon ">
                                            <img src="{{url('assets/images/arrow-right.svg')}}" alt="Button Arrow"
                                                 class="tele_img">
                                        </div>
                                    </a>
                                    <a class="cmn-btn sound" data-sound="{{url('assets/click.mp3')}}"
                                       href="javascript:void(0)"  data-bs-toggle="modal" data-bs-target="#myModal">
                                        <span class="text">Get a Demo</span>
                                        <div class="icon">
                                            <img src="{{url('assets/images/product/phone_icon.svg')}}" alt="Phone"
                                                 class="tele_img" width="12px" height="12px">
                                        </div>
                                    </a>
                                </div>
                                <div class="pv_product_dashboard">
                                    <svg style="position: absolute; width: 0; height: 0;">
                                        <filter id="unopaq" y="-100%" height="300%" x="-100%" width="300%">
                                            <feColorMatrix
                                                    values="1 0 0 0 0
                                      0 1 0 0 0 
                                      0 0 1 0 0 
                                      0 0 0 5 0"
                                            ></feColorMatrix>
                                        </filter>
                                        <filter id="unopaq2" y="-100%" height="300%" x="-100%" width="300%">
                                            <feColorMatrix
                                                    values="1 0 0 0 0
                                      0 1 0 0 0 
                                      0 0 1 0 0 
                                      0 0 0 10 0"
                                            ></feColorMatrix>
                                        </filter>
                                        <filter id="unopaq3" y="-100%" height="300%" x="-100%" width="300%">
                                            <feColorMatrix
                                                    values="1 0 0 1 0
                                      0 1 0 1 0 
                                      0 0 1 1 0 
                                      0 0 0 2 0"
                                            ></feColorMatrix>
                                        </filter>
                                    </svg>
                                    <div class="spin spin-blur"></div>
                                    <div class="spin spin-intense"></div>
                                    <div class="backdrop"></div>
                                    <div class="card-border">
                                        <div class="spin spin-inside"></div>
                                    </div>
                                    <img src="{{url('assets/images/product/dashboard/signsure_dashboard.svg')}}" alt="signsure_dashboard"/>
                                </div>
                            </div>
                        </div>
                        <img src="{{ url('assets/images/products_section/dashboard_btm_strip.png') }}" alt="dashboardstrip" class="dashboard_btm_strip" />
                    </section>
                    @break
                @case('smartbbps')
                    <section id="pv_product" style="position: relative;">
                        <div class="container">
                            <div class="pv_banner_content">
                                <div class="logo">
                                    SmartBBPS
                                </div>
                                <h2 class="banner_fadeInUp delay-1s">Seamless, secure bill payments across India’s
                                    entire network</h2>
                                <!-- <p class="banner_fadeInUp delay-2s">Transform complex financial data into actionable intelligence with our enterprise-grade <br>warehouse solution tailored for Indian banks, processing over 10 million transactions daily with <br> 99.99% accuracy across multiple states and UT</p> -->
                                <div class="d-flex banner_button justify-content-center align-items-center banner_fadeInUp delay-2s">
                                    <!-- <img src="{{ url('assets/images/product/banner_arrow.svg') }}" alt="dashboard" class="spring_icon"/> -->
                                    <video src="{{url('assets/images/product/Arrow_animation.webm')}}"
                                           class="spring_icon" autoplay loop type="video/webm" muted></video>
                                    <a class="cmn-btn sound" data-sound="{{url('assets/click.mp3')}}"
                                       href="{{ url('contact-us') }}">
                                        <span class="text">Get Started</span>
                                        <div class="icon ">
                                            <img src="{{url('assets/images/arrow-right.svg')}}" alt="Button Arrow"
                                                 class="tele_img">
                                        </div>
                                    </a>
                                    <a class="cmn-btn sound" data-sound="{{url('assets/click.mp3')}}"
                                       href="javascript:void(0)"  data-bs-toggle="modal" data-bs-target="#myModal">
                                        <span class="text">Get a Demo</span>
                                        <div class="icon">
                                            <img src="{{url('assets/images/product/phone_icon.svg')}}" alt="Phone"
                                                 class="tele_img" width="12px" height="12px">
                                        </div>
                                    </a>
                                </div>
                                <div class="pv_product_dashboard">
                                    <svg style="position: absolute; width: 0; height: 0;">
                                        <filter id="unopaq" y="-100%" height="300%" x="-100%" width="300%">
                                            <feColorMatrix
                                                    values="1 0 0 0 0
                                      0 1 0 0 0 
                                      0 0 1 0 0 
                                      0 0 0 5 0"
                                            ></feColorMatrix>
                                        </filter>
                                        <filter id="unopaq2" y="-100%" height="300%" x="-100%" width="300%">
                                            <feColorMatrix
                                                    values="1 0 0 0 0
                                      0 1 0 0 0 
                                      0 0 1 0 0 
                                      0 0 0 10 0"
                                            ></feColorMatrix>
                                        </filter>
                                        <filter id="unopaq3" y="-100%" height="300%" x="-100%" width="300%">
                                            <feColorMatrix
                                                    values="1 0 0 1 0
                                      0 1 0 1 0 
                                      0 0 1 1 0 
                                      0 0 0 2 0"
                                            ></feColorMatrix>
                                        </filter>
                                    </svg>
                                    <div class="spin spin-blur"></div>
                                    <div class="spin spin-intense"></div>
                                    <div class="backdrop"></div>
                                    <div class="card-border">
                                        <div class="spin spin-inside"></div>
                                    </div>
                                    <img src="{{url('assets/images/product/dashboard/smartbbps_dashboard.svg')}}" alt="smartbbps_dashboard"/>
                                </div>
                            </div>
                        </div>
                        <img src="{{ url('assets/images/products_section/dashboard_btm_strip.png') }}" alt="dashboardstrip" class="dashboard_btm_strip" />
                    </section>
                    @break

                @default
            @endswitch
        </header>

        @if(request()->segment(1) == 'privacy-policy' || request()->segment(1) == 'terms-and-condition')
    </div>
@endif