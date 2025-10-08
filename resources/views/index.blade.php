@extends('layouts.app')

@section('content')
    <!-- =========product===card======= -->
    <section class="product_card_sec first-section">
        <div class="container">
            <div class="pv_cmn_title">
                <p class="description common_fade_up"><span class="text-gradient">Supercharge</span> your Business
                </p>
            </div>
            <div class="swiper_container">
                <div class="swiper tranding-slider">
                    <ul class="swiper-wrapper">
                        <li class="swiper-slide tranding-slide">
                            <div class="card-container">


                                <div class="slide_image_1 slide_image_container"></div>

                                <h5 class="slide-inner">Core Innovation</h5>

                                <p class="slide-inner">
                                Integrate cloud-native platforms, APIs, and open banking for real-time financial operations, digital onboarding, and omnichannel banking.
                                </p>
                            </div>
                        </li>
                        <li class="swiper-slide tranding-slide">
                            <div class="card-container">
                            <div class="slide_image_2 slide_image_container"></div>
                                <h5 class="slide-inner">Banking-as-a-Service & Embedded Finance </h5>

                                <p class="slide-inner">
                                Offer API-driven BaaS and white-label embedded finance solutions for seamless access to banking services like accounts and lending.
                                </p>
                            </div>
                        </li>
                        <li class="swiper-slide tranding-slide">
                            <div class="card-container">
                            <div class="slide_image_3 slide_image_container"></div>
                                <h5 class="slide-inner">Seamless Fintech Integrations</h5>

                                <p class="slide-inner">
                                Boost fintech ecosystems with plug-and-play APIs, instant settlements, AI chatbots, RPA, and IoT-enabled financial services for smarter experiences.
                                </p>
                            </div>
                        </li>
                        <li class="swiper-slide tranding-slide">
                            <div class="card-container">
                            <div class="slide_image_4 slide_image_container"></div>
                                <h5 class="slide-inner">Intelligent Payment Processing</h5>

                                <p class="slide-inner">
                                Manage your finances effortlessly with instant transactions,
                          real-time notifications, and top-tier security
                                </p>
                            </div>
                        </li>
                        <li class="swiper-slide tranding-slide">
                            <div class="card-container">
                            <div class="slide_image_5 slide_image_container"></div>
                                <h5 class="slide-inner">Cloud-First & Scalable Architecture</h5>

                                <p class="slide-inner">
                                Leverage serverless computing, hybrid cloud, and edge computing to ensure scalability, high availability, and real-time financial data processing.
                                </p>

                            </div>
                        </li>
                    </ul>

                </div>
                <div class="tranding-slider-control">
                    <div class="swiper-pagination"></div>
                    <div class="swiper-button-prev slider-arrow sound" data-sound="{{ url('assets/audio/click.mp3') }}">
                        <svg aria-hidden="true" role="img" fill="currentColor" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="100%" height="100%"><path d="M9.293 5.293a1 1 0 0 1 1.414 0l6 6a1 1 0 0 1 0 1.414l-6 6a1 1 0 0 1-1.414-1.414L14.586 12 9.293 6.707a1 1 0 0 1 0-1.414Z"></path></svg>
                    </div>
                    <div class="swiper-button-next slider-arrow sound" data-sound="{{ url('assets/audio/click.mp3') }}">
                        <svg aria-hidden="true" role="img" fill="currentColor" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="100%" height="100%"><path d="M9.293 5.293a1 1 0 0 1 1.414 0l6 6a1 1 0 0 1 0 1.414l-6 6a1 1 0 0 1-1.414-1.414L14.586 12 9.293 6.707a1 1 0 0 1 0-1.414Z"></path></svg>
                    </div>

                </div>
            </div>
        </div>
    </section>
    <!-- ========product===section=== -->
    <section class="product_section first-section1">
        <div class="container">
            <!-- <div class="product_heading_log">
                <img src="{{ url('assets/images/PayVance_prouduct.png') }}" alt="">
                <img src="{{ url('assets/images/Glow.png') }}" alt="" class="glow_eff">
                <h2>Products</h2>
            </div> -->
            <div class="block product_heading_log">
                <img class="dot" src="{{ url('assets/images/products_section/payvance_prouduct_logo.png') }}" alt="payvance product logo">
                <img src="{{ url('assets/images/products_section/product_glow.png') }}" alt="" class="glow_eff">
                <div class="text-container"><h2 class="text">Products</h2></div>
            </div>
            <div class="product_tabs">

                <section class="prod">
                    <ul class="nav-stick" id="autoplay_tabs">
                        <li>
                            <div class="product_tabs">
                                <button class="" id="v-pills-home-tab">
                                    <!-- <div class="overlay"></div> -->
                                    <!-- <h2>#1</h2> -->

                                    <h3>
                                        <span>Core Banking Solutions</span>
                                        <svg width="260" height="50" viewBox="0 0 200 50" class="core_svg">
                                            <defs>
                                                <!-- Gradient for hash symbols -->
                                                <linearGradient id="grad-hash" x1="0%" y1="0%" x2="100%" y2="0%">
                                                    <stop offset="0%" stop-color="#9A4DFF"></stop>
                                                    <stop offset="100%" stop-color="#FF6EC4"></stop>
                                                </linearGradient>

                                                <!-- Gradient for number 1 -->
                                                <linearGradient id="grad-one" x1="0%" y1="0%" x2="100%" y2="0%">
                                                    <stop offset="0%" stop-color="#FFD36E"></stop>
                                                    <stop offset="100%" stop-color="#FF8C42"></stop>
                                                </linearGradient>
                                            </defs>

                                            <!-- Hash symbols -->
                                            <text x="0" y="40" font-size="80" font-family="Arial Black" stroke="url(#grad-hash)" stroke-width="4" fill="none">
                                                #
                                            </text>

                                            <!-- Number 1 -->
                                            <text x="60" y="40" font-size="80" font-family="Arial Black" stroke="url(#grad-one)" stroke-width="4" fill="none">
                                                1
                                            </text>
                                        </svg>
                                        <div class="stars">
                                            <iframe src="https://my.spline.design/ai-VtVh7ktdqmV3uZqDcjYjWwbo/" frameborder="0" width="100%" height="100%"></iframe>
                                        </div>


                                    </h3>
                                    <div class="prod-list">
                                        <ul class="product_ul btn-holder">
                                            <a href="{{ url('finbankz') }}">
                                                <li class="btn btn-2 hover-slide-right sound" data-sound="{{ url('assets/audio/click.mp3') }}"><span>FinBankz</span></li>
                                            </a>
                                            <a href="{{ url('signsuretm') }}">
                                                <li class="btn btn-2 hover-slide-right sound" data-sound="{{ url('assets/audio/click.mp3') }}"><span>SignSure<sup>TM</sup></span></li>
                                            </a>
                                            <a href="{{ url('saralkyc') }}">
                                                <li class="btn btn-2 hover-slide-right sound" data-sound="{{ url('assets/audio/click.mp3') }}"><span>SaralKYC</span></li>
                                            </a>
                                            <a href="{{ url('chequemitra') }}">
                                                <li class="btn btn-2 hover-slide-right sound" data-sound="{{ url('assets/audio/click.mp3') }}"><span>ChequeMitra</span></li>
                                            </a>
                                            <a href="{{ url('autodebitx') }}">
                                                <li class="btn btn-2 hover-slide-right sound" data-sound="{{ url('assets/audio/click.mp3') }}"><span>AutoDebitX</span></li>
                                            </a>
                                            <a href="{{ url('finacctz') }}">
                                                <li class="btn btn-2 hover-slide-right sound" data-sound="{{ url('assets/audio/click.mp3') }}"><span>FinAcctZ</span></li>
                                            </a>
                                            <a href="{{ url('fingoldz') }}">
                                                <li class="btn btn-2 hover-slide-right sound" data-sound="{{ url('assets/audio/click.mp3') }}"><span>FinGoldZ</span></li>
                                            </a>
                                        </ul>
                                        <!-- <div class="icon_img">
                                          <div>
                                            <span>Know more</span>
                                          </div>
                                          <div>
                                            <img src="{{ url('assets/images/products_section/product_arrow.png') }}" alt="">
                                          </div>
                                        </div> -->
                                    </div>
                                    <div class="product_mobile_img" >
                                        <div class="product_tab_image_1 "></div>
                                    </div>
                                </button>
                            </div>
                        </li>
                        <li>
                            <div class="product_tabs">
                                <button class="" id="v-pills-home-tab">
                                    <div class="overlay"></div>
                                    <!-- <h2>#1</h2> -->
                                    <h3>
                                        <span>Payment Solutions</span>
                                        <svg width="260" height="50" viewBox="0 0 500 50">
                                            <defs>
                                                <!-- Gradient for hash symbols -->
                                                <linearGradient id="grad-hash" x1="0%" y1="0%" x2="100%" y2="0%">
                                                    <stop offset="0%" stop-color="#9A4DFF"></stop>
                                                    <stop offset="100%" stop-color="#FF6EC4"></stop>
                                                </linearGradient>

                                                <!-- Gradient for number 1 -->
                                                <linearGradient id="grad-one" x1="0%" y1="0%" x2="100%" y2="0%">
                                                    <stop offset="0%" stop-color="#FFD36E"></stop>
                                                    <stop offset="100%" stop-color="#FF8C42"></stop>
                                                </linearGradient>
                                            </defs>

                                            <!-- Hash symbols -->
                                            <text x="0" y="40" font-size="80" font-family="Arial Black" stroke="url(#grad-hash)" stroke-width="4" fill="none">
                                                #
                                            </text>

                                            <!-- Number 1 -->
                                            <text x="60" y="40" font-size="80" font-family="Arial Black" stroke="url(#grad-one)" stroke-width="4" fill="none">
                                                2
                                            </text>
                                        </svg>
                                        <div class="stars">
                                            <iframe src="https://my.spline.design/ai-VtVh7ktdqmV3uZqDcjYjWwbo/" frameborder="0" width="100%" height="100%"></iframe>
                                        </div>
                                    </h3>
                                    <div class="prod-list">
                                        <ul class="product_ul btn-holder">
                                            <a href="{{ url('bizsettle') }}">
                                                <li class="btn btn-2 hover-slide-right sound" data-sound="{{ url('assets/audio/click.mp3') }}"><span>BizSettle</span></li>
                                            </a>
                                            <a href="{{ url('smartbbps') }}">
                                                <li class="btn btn-2 hover-slide-right sound" data-sound="{{ url('assets/audio/click.mp3') }}"><span>SmartBBPS</span></li>
                                            </a>
                                        </ul>
                                        <!-- <div class="icon_img">
                                          <div>
                                            <span>Know more</span>
                                          </div>
                                          <div>
                                             <img src="{{ url('assets/images/products_section/product_arrow.png') }}" alt="">
                                          </div>
                                        </div> -->
                                    </div>
                                    <div class="product_mobile_img" >
                                        <div class="product_tab_image_2 "></div>
                                    </div>
                                </button>
                            </div>
                        </li>
                        <!-- <li>
                          <div class="product_tabs">
                            <button class="" id="v-pills-home-tab">
                              <div class="overlay"></div>
                                <h3>
                                  <span>End to End Suite</span>
                                  <svg width="260" height="50" viewBox="0 0 500 50">
                                    <defs>
                                      <linearGradient id="grad-hash" x1="0%" y1="0%" x2="100%" y2="0%">
                                        <stop offset="0%" stop-color="#9A4DFF"></stop>
                                        <stop offset="100%" stop-color="#FF6EC4"></stop>
                                      </linearGradient>

                                      <linearGradient id="grad-one" x1="0%" y1="0%" x2="100%" y2="0%">
                                        <stop offset="0%" stop-color="#FFD36E"></stop>
                                        <stop offset="100%" stop-color="#FF8C42"></stop>
                                      </linearGradient>
                                    </defs>

                                    <text x="0" y="40" font-size="80" font-family="Arial Black" stroke="url(#grad-hash)" stroke-width="4" fill="none">
                                      #
                                    </text>

                                    <text x="60" y="40" font-size="80" font-family="Arial Black" stroke="url(#grad-one)" stroke-width="4" fill="none">
                                      3
                                    </text>
                                  </svg>
                                  <div class="stars">
                                    <iframe src="https://my.spline.design/ai-VtVh7ktdqmV3uZqDcjYjWwbo/" frameborder="0" width="100%" height="100%"></iframe>
                                  </div>
                                </h3>
                                  <div class="prod-list">
                                    <ul class="product_ul btn-holder">
                                      <li class="btn btn-2 hover-slide-right sound" data-sound="{{ url('assets/audio/click.mp3') }}"><span>Investment Banking </span></li>
                                      <li class="btn btn-2 hover-slide-right sound" data-sound="{{ url('assets/audio/click.mp3') }}"><span>Settlement</span></li>
                                      <li class="btn btn-2 hover-slide-right sound" data-sound="{{ url('assets/audio/click.mp3') }}"><span>Reconciliation</span></li>
                                      <li class="btn btn-2 hover-slide-right sound" data-sound="{{ url('assets/audio/click.mp3') }}"><span>Merchant Solutions</span></li>
                                      <li class="btn btn-2 hover-slide-right sound" data-sound="{{ url('assets/audio/click.mp3') }}"><span>Data Analytics</span></li>
                                    </ul>
                                    <div class="icon_img">
                                      <div>
                                        <span>Know more</span>
                                      </div>
                                      <div>
                                        <img src="{{ url('assets/images/product_arrow.png') }}" alt="">
                                      </div>
                                    </div>
                              </div>

                              <div class="product_mobile_img" >
                                <div class="product_tab_image_3 "></div>
                              </div>
                            </button>
                        </div>
                        </li> -->
                        <li>
                            <div class="product_tabs">
                                <button class="" id="v-pills-home-tab">
                                    <div class="overlay"></div>
                                    <!-- <h2>#1</h2> -->
                                    <h3>
                                        <span>Employee Xpert</span>
                                        <svg width="260" height="50" viewBox="0 0 500 50">
                                            <defs>
                                                <!-- Gradient for hash symbols -->
                                                <linearGradient id="grad-hash" x1="0%" y1="0%" x2="100%" y2="0%">
                                                    <stop offset="0%" stop-color="#9A4DFF"></stop>
                                                    <stop offset="100%" stop-color="#FF6EC4"></stop>
                                                </linearGradient>

                                                <!-- Gradient for number 1 -->
                                                <linearGradient id="grad-one" x1="0%" y1="0%" x2="100%" y2="0%">
                                                    <stop offset="0%" stop-color="#FFD36E"></stop>
                                                    <stop offset="100%" stop-color="#FF8C42"></stop>
                                                </linearGradient>
                                            </defs>

                                            <!-- Hash symbols -->
                                            <text x="0" y="40" font-size="80" font-family="Arial Black" stroke="url(#grad-hash)" stroke-width="4" fill="none">
                                                #
                                            </text>

                                            <!-- Number 1 -->
                                            <text x="60" y="40" font-size="80" font-family="Arial Black" stroke="url(#grad-one)" stroke-width="4" fill="none">
                                                3
                                            </text>
                                        </svg>
                                        <div class="stars">
                                            <iframe src="https://my.spline.design/ai-VtVh7ktdqmV3uZqDcjYjWwbo/" frameborder="0" width="100%" height="100%"></iframe>
                                        </div>
                                    </h3>
                                    <div class="prod-list">
                                        <a href="{{ url('employeexpert') }}">
                                            <div class="icon_img">
                                                <div>
                                                    <span>Know more</span>
                                                </div>
                                                <div>
                                                    <img src="{{ url('assets/images/products_section/product_arrow.png') }}" alt="product arrow">
                                                </div>
                                            </div>
                                        </a>
                                    </div>

                                    <div class="product_mobile_img">
                                        <div class="product_tab_image_3"></div>
                                        <!-- <video src="{{ url('assets/videos/emplyee_xpert.webm') }}" type="video/webm"></video> -->
                                    </div>
                                </button>
                            </div>
                        </li>
                        <li>
                            <div class="product_tabs">
                                <button class="" id="v-pills-home-tab">
                                    <div class="overlay"></div>
                                    <!-- <h2>#1</h2> -->
                                    <h3>
                                        <span>FinlyticZ</span>
                                        <svg width="260" height="50" viewBox="0 0 500 50">
                                            <defs>
                                                <!-- Gradient for hash symbols -->
                                                <linearGradient id="grad-hash" x1="0%" y1="0%" x2="100%" y2="0%">
                                                    <stop offset="0%" stop-color="#9A4DFF"></stop>
                                                    <stop offset="100%" stop-color="#FF6EC4"></stop>
                                                </linearGradient>

                                                <!-- Gradient for number 1 -->
                                                <linearGradient id="grad-one" x1="0%" y1="0%" x2="100%" y2="0%">
                                                    <stop offset="0%" stop-color="#FFD36E"></stop>
                                                    <stop offset="100%" stop-color="#FF8C42"></stop>
                                                </linearGradient>
                                            </defs>

                                            <!-- Hash symbols -->
                                            <text x="0" y="40" font-size="80" font-family="Arial Black" stroke="url(#grad-hash)" stroke-width="4" fill="none">
                                                #
                                            </text>

                                            <!-- Number 1 -->
                                            <text x="60" y="40" font-size="80" font-family="Arial Black" stroke="url(#grad-one)" stroke-width="4" fill="none">
                                                4
                                            </text>
                                        </svg>
                                        <div class="stars">
                                            <iframe src="https://my.spline.design/ai-VtVh7ktdqmV3uZqDcjYjWwbo/" frameborder="0" width="100%" height="100%"></iframe>
                                        </div>
                                    </h3>
                                    <div class="prod-list">
                                        <a href="{{ url('finlyticz') }}">
                                            <div class="icon_img">
                                                <div>
                                                    <span>Know more</span>
                                                </div>
                                                <div>
                                                    <img src="{{ url('assets/images/products_section/product_arrow.png') }}" alt="product arrow">
                                                </div>
                                            </div>
                                        </a>
                                    </div>

                                    <div class="product_mobile_img">
                                        <div class="product_tab_image_4"></div>
                                        <!-- <video src="{{ url('assets/videos/finlytics.webm') }}" type="video/webm"></video> -->

                                    </div>
                                </button>
                            </div>
                        </li>
                    </ul>
                    <div class="fullscreen-container">
                        <div class="fullscreen" data-index="1">
                            <div class="product_tab_image_1 "></div>
                        </div>
                        <div class="fullscreen" data-index="2">
                            <div class="product_tab_image_2 "></div>
                        </div>
                        <div class="fullscreen" data-index="3">
                            <div class="product_tab_image_3 "></div>
                        </div>
                        <div class="fullscreen" data-index="4">
                            <div class="product_tab_image_4 "></div>
                            <!-- <video src="{{ url('assets/emplyee_xpert.webm') }}" type="video/webm"></video> -->
                        </div>
                        <!-- <div class="fullscreen" data-index="5">
                          <div class="product_tab_image_5 "></div>
                          <video src="{{ url('assets/finlytics.webm') }}" type="video/webm"></video>
                        </div> -->
                    </div>



                </section>
            </div>

        </div>
    </section>

    <!-- ============== Why Payvance ============== -->
    <section id="why_payvance">
        <div class="container">
            <div class="pv_cmn_title">
                <h2 class="sec_title common_fade_up">Why PayVance?</h2>
                <p class="description common_fade_up">Transforming Financial Operations with  <span class="text-gradient"> Scalable & Security  </span>
                </p>
            </div>
            <div class="why_payvance_card_part">
                <div class="owl-carousel owl-theme payment_card">
                    <div class="item">
                        <div class="why_payvance_card payout_card_1">
                            <div class="images_noise">
                                <div id="why_payvance_card_img">
                                    <img src="{{ url('assets/images/Why_payvance/card_2_bg/img_1.svg') }}" alt="why payvance img" />
                                    <img src="{{ url('assets/images/Why_payvance/card_2_bg/img_1.svg') }}" alt="why payvance img" />
                                    <img src="{{ url('assets/images/Why_payvance/card_2_bg/img_1.svg') }}" alt="why payvance img" />
                                </div>
                                <img class="after-img" src="{{ url('assets/images/Why_payvance/card_1.svg') }}" alt="why payvance img" />
                            </div>
                            <div class="why_payvance_card_content">
                                <h2><p>Fast</p></h2>
                                <div class="sub_title">Encryption</div>
                                <p>End-to-End data encryption and secure infrastructure.</p>
                            </div>
                        </div>
                    </div>
                    <div class="item">
                        <div class="why_payvance_card  star_icon_payout payout_card_2">
                            <div class="images_noise">
                                <div id="why_payvance_card_img">
                                    <img src="{{ url('assets/images/Why_payvance/card_3_bg/1-icon-left-left.svg') }}" alt="img" />
                                    <img src="{{ url('assets/images/Why_payvance/card_3_bg/1-icon-left.svg') }}" alt="img" />
                                    <img src="{{ url('assets/images/Why_payvance/card_3_bg/1-icon-middle.svg') }}" alt="img" />
                                    <img src="{{ url('assets/images/Why_payvance/card_3_bg/1-icon-right.svg') }}" alt="img" />
                                    <img src="{{ url('assets/images/Why_payvance/card_3_bg/1-icon-right-right.svg') }}" alt="img" />
                                    <img src="{{ url('assets/images/Why_payvance/card_3_bg/1-icon-left-left.svg') }}" alt="img" />
                                    <img src="{{ url('assets/images/Why_payvance/card_3_bg/1-icon-left.svg') }}" alt="img" />
                                    <img src="{{ url('assets/images/Why_payvance/card_3_bg/1-icon-middle.svg') }}" alt="img" />
                                    <img src="{{ url('assets/images/Why_payvance/card_3_bg/1-icon-right.svg') }}" alt="img" />
                                    <img src="{{ url('assets/images/Why_payvance/card_3_bg/1-icon-right-right.svg') }}" alt="img" />
                                </div>
                            </div>
                            <div class="why_payvance_card_content">
                                <h2><p>Safe</p></h2>
                                <div class="sub_title">Two-Factor Authentication</div>
                                <p>Two-Factor Authentication (2FA)
                                    with data security</p>
                            </div>
                        </div>
                    </div>
                    <div class="item">
                        <div class="why_payvance_card payout_card_3">
                            <div class="images_noise">
                                <div class="why-payvance-card1"></div>
                                <!-- <div id="why_payvance_card_img" class="factor_card">
                                  <img src="{{ url('assets/images/Why_payvance/card_1_bg/img_1.svg') }}" alt="img" />
                                  <img src="{{ url('assets/images/Why_payvance/card_1_bg/img_1.svg') }}" alt="img" />
                                  <img src="{{ url('assets/images/Why_payvance/card_1_bg/img_1.svg') }}" alt="img" />
                                </div>
                                <img class="after-img" src="{{ url('assets/images/Why_payvance/card_3.svg') }}" alt="img" /> -->
                            </div>
                            <div class="why_payvance_card_content">
                                <h2><p>On-time</p></h2>
                                <div class="sub_title">Scheduled Payouts</div>
                                <p>Turning payouts into instant, accurate, trusted experiences.</p>
                            </div>
                        </div>
                    </div>
                    <div class="item">
                        <div class="why_payvance_card payout_card_3">
                            <div class="images_noise">
                                <div id="why_payvance_card_img" class="factor_card">
                                    <img src="{{ url('assets/images/Why_payvance/card_1_bg/img_1.svg') }}" alt="img" />
                                    <img src="{{ url('assets/images/Why_payvance/card_1_bg/img_1.svg') }}" alt="img" />
                                    <img src="{{ url('assets/images/Why_payvance/card_1_bg/img_1.svg') }}" alt="img" />
                                </div>
                                <img class="after-img" src="{{ url('assets/images/Why_payvance/card_3.svg') }}" alt="img" />
                            </div>
                            <div class="why_payvance_card_content">
                                <h2><p>Secure</p></h2>
                                <div class="sub_title">FRM</div>
                                <p>Comprehensive fraud monitoring
                                    with full control.</p>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </section>
    <!-- =======Dashboard======== -->
    <section id="dashboard-container" style="width: 100%; margin: auto;text-align: center;position: relative;">
        <div class="container" style="position: relative;">
            <div class="pv_cmn_title">
                <h2 class="sec_title common_fade_up">Analytic PayVance</h2>
                <p class="description common_fade_up">Your Financial <span class="text-gradient">Command Center</span>
                </p>
                <img src="{{ url('assets/images/banner/PayVanceeffect.svg') }}" class="cookie" id="cookie" alt="effect"/>
            </div>
            <div  id="accordionExample" class="canvas-container"  style="width: 100%; height: 750px;">
                <canvas id="canvas" width="350"  height="250" style="width: 100%;height: 100%;"></canvas>
            </div>
        </div>
    </section>
    <!-- =======eco==system===== -->
    <section class="eco_system_sec second-section">
        <div class="container">
            <div class="pv_cmn_title">
                <h2 class="sec_title common_fade_up">Core Banking Solution</h2>
                <p class="description common_fade_up">End-to-End Banking </br><span class="text-gradient">Ecosystem</span></p>

            </div>
            <div class="pv_ecosystem">
                <div class="cons">
                    <div class="vh_main_img">
                        <div class="vh_main_img_first">
                            <div class="vh_main_img_second">
                                <img src="https://cdn-icons-png.flaticon.com/512/3176/3176369.png" class="main-img" id="mainImage">
                            </div>
                        </div>
                    </div>
                    <img src="{{ url('assets/images/ecosystem/subtract_1.svg') }}" class="corner-icon top-left" id="icon1">
                    <img src="{{ url('assets/images/ecosystem/subtract_2.svg') }}" class="corner-icon top-right" id="icon2">
                    <img src="{{ url('assets/images/ecosystem/subtract_3.svg') }}" class="corner-icon bottom-right" id="icon3">
                    <img src="{{ url('assets/images/ecosystem/subtract_4.svg') }}" class="corner-icon bottom-left" id="icon4">

                    <div class="buttons">
                        <button class="btns" data-index="0"><div><h3>Cloud Core Banking <img src="{{ url('assets/images/ecosystem/ecosystem_tick.svg') }}" alt="eco" /></h3><p>Facilitates seamless digital onboarding and omnichannel banking experiences</p></div></button>
                        <button class="btns" data-index="1"><div><h3>SecureRisk <img src="{{ url('assets/images/ecosystem/ecosystem_tick.svg') }}" alt="eco" /></h3><p>Integrates robust risk-monitoring layers directly into the core banking environment</p></div></button>
                        <button class="btns" data-index="2"><div><h3>Risk Shield Transformation <img src="{{ url('assets/images/ecosystem/ecosystem_tick.svg') }}" alt="eco" /></h3><p>Automates risk mitigation workflows to proactively shield financial operations</p></div></button>
                        <button class="btns" data-index="3"><div><h3>End-to-End Automation <img src="{{ url('assets/images/ecosystem/ecosystem_tick.svg') }}" alt="eco" /></h3><p>Automates complex banking processes, reducing manual touchpoints and errors</p></div></button>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ==========Frm=====section========= -->
    <section id="accordion_sec" class="third-section">
        <img src="{{ url('assets/images/frm/frm_glow.svg') }}" alt="glow" class="pv_glow_bg"/>
        <div class="container">
            <div class="pv_cmn_title">
                <h2 class="sec_title common_fade_up">Fraud AND Risk Management</h2>
                <p class="description common_fade_up"><span class="text-gradient">Building Trust & Scalable, </span><br> AI-Powered Fraud Defense
                </p>
            </div>
            <div class="accordion-content">
                <!-- Left side with randomly mingled images -->
                <div class="accordion-left">
                    <div class="image-container">
                        <!-- <img src="{{ url('assets/images/ss.gif') }}" alt="Accordion Image 1" class="accordion-image" /> -->
                        <div class="frm-img1 accordion-image"></div>
                        <div class="frm-img2 accordion-image 2"></div>
                        <div class="frm-img3 accordion-image 3"></div>
                        <!-- <img src="{{ url('assets/images/ss1.gif') }}" alt="Accordion Image 2" class="accordion-image" />
                        <img src="{{ url('assets/images/ss3.gif') }}" alt="Accordion Image 3" class="accordion-image" /> -->
                    </div>
                </div>
                <div class="accordion-right">
                    <div class="accordion-tabs">
                        <div class="accordion-tab">
                            <div class="tab_title" role="button" aria-expanded="false" aria-controls="collapse-0"
                                 data-toggle="collapse" data-target="#collapse-0">
                                <h2><p>Sentra</p></h2>
                                <h3>Cloud-native data classification</h3>
                            </div>
                            <div class="tab-content" data-parent="#product-details">
                                <div class="tab_inner">
                                    <p class="tab_desc">
                                        
                                    Employs advanced machine learning to categorize transaction and user behavior patterns, enabling near-instantaneous automated blocking of high-risk activity. Smart routing applies friction only when warranted maintaining user flow while tightening security
                                            
                                    </p>
                                </div>
                            </div>
                            <div class="frm_movile_img">
                                <div class="frm-img1"></div>
                            </div>

                        </div>
                        <div class="accordion-tab">
                            <div class="tab_title" role="button" aria-expanded="false" aria-controls="collapse-0"
                                 data-toggle="collapse" data-target="#collapse-0">
                                <h2><p>Napier</p></h2>
                                <h3>Real-time risk tracking</h3>
                            </div>
                            <div class="tab-content" data-parent="#product-details">
                                <div class="tab_inner">
                                    <p class="tab_desc">
                                        
                                    Continuously monitors geographical discrepancies (e.g., login location vs. transaction location), velocity anomalies, and shifts in user behavior. Instant alerts and dynamic risk scoring allow enforcement actions to be taken the moment suspicious activity is detected
                                            
                                    </p>
                                </div>
                            </div>
                            <div class="frm_movile_img">
                                <div class="frm-img2"></div>
                            </div>

                        </div>
                        <div class="accordion-tab">
                            <div class="tab_title" role="button" aria-expanded="false" aria-controls="collapse-0"
                                 data-toggle="collapse" data-target="#collapse-0">
                                <h2><p>IOT & AI</p></h2>
                                <h3>Proactive Fraud Detection</h3>
                            </div>
                            <div class="tab-content" data-parent="#product-details">
                                <div class="tab_inner">
                                    <p class="tab_desc">
                                        
                                    Combines AI/ML models with contextual anomaly detection offering predictive insights into fraud patterns before they escalate. By flagging deviations in transaction sequences, device fingerprints, or behavioral flows, it ensures early intervention and minimizes financial loss
                                            
                                    </p>
                                </div>
                            </div>
                            <div class="frm_movile_img">
                                <div class="frm-img3"></div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- We focus -->
    <section class="pv_we_focus">
        <div class="container">
            <p class="reveal">We focus on your finances, you focus on what matters most.Your finance our pride, Always Safe & Reliable.</p>
        </div>
    </section>
    <!-- =====faq====== -->
    <section class="faq_section">
        <div class="container">
            <!-- <h1>FAQs</h1> -->
            <div class="wrapper">
                <div class="faq_text">
                    <p>FAQ</p>
                    <span class="text_normal"><i>Have</i></span><br>
                    <span class="text_gradient"><i>questions?</i></span><br>
                    <span class="text_normal"><i>We have</i></span><br>
                    <span class="text_gradient"><i>answers</i></span>
                </div>

                <div class="faq_container">
                    <div class="container1 faq_one">
                        <div class="question sound" data-sound="{{ url('assets/audio/click.mp3') }}" >
                            What is a Core Banking Solution (CBS)?
                        </div>
                        <div class="answercont">
                            <div class="answer">
                                A CBS is a centralized system that manages banking operations, including accounts, transactions, loans, and payments in real time.

                            </div>
                        </div>
                    </div>

                    <div class="container1 faq_one">
                        <div class="question sound" data-sound="{{ url('assets/audio/click.mp3') }}">
                            How can CBS benefit my financial institution?
                        </div>
                        <div class="answercont">
                            <div class="answer">
                                CBS enhances operational efficiency, reduces costs, ensures compliance, and provides real-time access to banking data, boosting decision-making.
                            </div>
                        </div>
                    </div>

                    <div class="container1 faq_one">
                        <div class="question sound" data-sound="{{ url('assets/audio/click.mp3') }}">
                            Can I link my bank accounts across platforms?
                        </div>
                        <div class="answercont">
                            <div class="answer">
                                Yes! Payvance offers multi-account integration, enabling real-time access and management across all linked financial platforms.
                            </div>
                        </div>
                    </div>

                   

                    <div class="container1 faq_one">
                        <div class="question sound" data-sound="{{ url('assets/audio/click.mp3') }}">
                            Can merchants accept payment via UPI on your platform?
                        </div>
                        <div class="answercont">
                            <div class="answer">
                                Yes, Payvance offers QR code-based payment solutions for merchants to accept UPI payments seamlessly.
                            </div>
                        </div>
                    </div>

                    <div class="container1 faq_one">
                        <div class="question sound" data-sound="{{ url('assets/audio/click.mp3') }}">
                            What makes your neo‑banking different?
                        </div>
                        <div class="answercont">
                            <div class="answer">
                                Our neo‑banking experience is AI-powered—providing personalized banking insights, predictive analytics, auto-processing of transactions, and fully digital account setup.
                            </div>
                        </div>
                    </div>

                    <div class="container1 faq_one">
                        <div class="question sound" data-sound="{{ url('assets/audio/click.mp3') }}">
                            How do I manage transactions and track history?
                        </div>
                        <div class="answercont">
                            <div class="answer">
                                Via our intuitive interface, you can view all transactions instantly, access real-time reporting, and effortlessly manage your payment flow.
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- =======next==gen===sec==== -->
    <audio id="typing-sound" src="{{ url('assets/audio/typingsound.mp3') }}" preload="auto"></audio>
    <section class="next_gen_section">
        <div class="container">
            <div class="content-wrapper">
                <div class="image-container_left">
                    <video loop muted autoplay="autoplay" style="width: 100%;height:100%;">
                        <source src="{{ url('assets/videos/payavance_vault.webm') }}" type="video/mp4">
                        Your browser does not support the video tag.
                    </video>
                </div>
                <div class="right-section">
                    <p class="gentext">Payvance Next-Generation AI to</p>
                    <div class="text-gradient">
                        <div class="type-wrap">
                                    <span id="typed" style="white-space:pre;" class="typed">
                                    </span>
                        </div>
                    </div>
                    <p class="gentext">for Merchants, Businesses & People  </p>
                </div>
            </div>
        </div>
    </section>


    <!-- Contact Us -->
    @include('layouts.partials.contacts.contactus')
    <!-- The Modal -->
    @include('layouts.partials.contacts.contact-form-modal')
@endsection
