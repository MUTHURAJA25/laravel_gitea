<div class="offcanvas  offcanvas-end header_offcanvas" tabindex="-1" id="offcanvasRight"
     aria-labelledby="offcanvasRightLabel">
    <div class="navbar mobile_login">
        <div class="navbar_container">
            <form class="d-flex">
                @php
                    if(Auth::check()){
                        $auth_url = url('logout');
                        $auth_text = 'Logout';
                        $welcome_text = '<h6 style="color: white;">Welcome '.Auth::user()->name.'</h6>';
                    } else {
                        $auth_url = url('login');
                        $auth_text = 'Log in';
                        $welcome_text = '';
                    }
                @endphp

                <div>
                    {!! $welcome_text !!}
                    <a class="uiverse cmn-btn" href="{{ $auth_url }}">
                        <div class="wrapper">
                            <span class="text">{{$auth_text}}</span>
                            <div class="icon">
                                <img src="{{ url('assets/images/arrow-right.svg') }}" alt="Button Arrow"
                                     class="tele_img">
                            </div>
                            <div class="circle circle-12"></div>
                            <div class="circle circle-11"></div>
                            <div class="circle circle-10"></div>
                            <div class="circle circle-9"></div>
                            <div class="circle circle-8"></div>
                            <div class="circle circle-7"></div>
                            <div class="circle circle-6"></div>
                            <div class="circle circle-5"></div>
                            <div class="circle circle-4"></div>
                            <div class="circle circle-3"></div>
                            <div class="circle circle-2"></div>
                            <div class="circle circle-1"></div>
                        </div>
                    </a>
                </div>
            </form>
        </div>
    </div>
    <div class="offcanvas-header">

        <h5 class="offcanvas-title" id="offcanvasRightLabel">
            <a class="navbar-brand-mobile" href="{{ url('/') }}">
                <img src="{{ url('assets/images/PayVanceLogo.svg') }}" alt="">
            </a>
        </h5>

        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>

    <div class="offcanvas-body">
        <div class="">
            <div class="accordion" id="accordionExample">
                <div class="accordion-item">
                    <h2 class="accordion-header">
                        <button class="accordion-button {{ setMenuActive('core_banking_solutions',request()->segment(1) ) }}" type="button" data-bs-toggle="collapse"
                                data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                            <span href="javascript:void(0)" class="navbar_gradient">Core Banking Solutions</span>

                        </button>
                    </h2>
                    <div id="collapseOne" class="accordion-collapse collapse show__ {{setMenuActive('core_banking_solutions',request()->segment(1))}}" data-bs-parent="#accordionExample">
                        <div class="accordion-body">
                            <ul>
                                <li class="@if(request()->segment(1) == 'finbankz') active @endif">
                                    <a href="{{ url('finbankz') }}" title="finBankz">
                                        <div class="sub_menu_icon_text">
                                            <div>
                                                <svg class="stroke__svg" width="28" height="28" viewBox="0 0 33 32"
                                                     fill="none"
                                                     xmlns="http://www.w3.org/2000/svg">
                                                    <path
                                                            d="M29.833 11.4253C29.833 9.83036 29.1898 8.85293 27.8588 8.11221L22.3798 5.06309C19.5089 3.46537 18.0734 2.6665 16.4997 2.66651C14.9259 2.66651 13.4905 3.46537 10.6195 5.06309L5.14047 8.11221C3.80954 8.85293 3.16634 9.83037 3.16634 11.4253C3.16634 11.8577 3.16634 12.074 3.21354 12.2518C3.46168 13.1858 4.30807 13.3332 5.12541 13.3332L27.874 13.3332C28.6913 13.3332 29.5376 13.1858 29.7858 12.2518C29.833 12.074 29.833 11.8577 29.833 11.4253Z"
                                                            stroke="#E7E7E7" stroke-width="2"></path>
                                                    <path d="M16.5059 9.3335L16.4939 9.3335" stroke="#E7E7E7"
                                                          stroke-width="2"
                                                          stroke-linecap="round" stroke-linejoin="round"></path>
                                                    <path d="M27.167 13.3335L27.167 24.6668M21.8337 13.3335L21.8337 24.6668"
                                                          stroke="#E7E7E7"
                                                          stroke-width="2"></path>
                                                    <path d="M11.167 13.3335L11.167 24.6668M5.83366 13.3335L5.83366 24.6668"
                                                          stroke="#E7E7E7"
                                                          stroke-width="2"></path>
                                                    <path
                                                            d="M7.16634 24.6665L25.833 24.6665C28.0421 24.6665 29.833 26.4573 29.833 28.6665C29.833 29.0346 29.5345 29.3332 29.1663 29.3332L3.83301 29.3332C3.46487 29.3332 3.16634 29.0346 3.16634 28.6665C3.16634 26.4573 4.95714 24.6665 7.16634 24.6665Z"
                                                            stroke="#E7E7E7" stroke-width="2"></path>
                                                </svg>
                                            </div>
                                            <div class="sub_menu_text">
                                                FinBankz
                                                <!-- <p class="sub_menu_des">FinBankz</p> -->
                                            </div>
                                        </div>
                                    </a>

                                </li>
                                <li class="@if(request()->segment(1) == 'signsuretm') active @endif">
                                    <a href="{{ url('signsuretm') }}" title="SignSure">
                                        <div class="sub_menu_icon_text">
                                            <div>
                                                <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28"
                                                     viewBox="0 0 71 54" fill="none"
                                                     class="stroke__svg">
                                                    <path
                                                            d="M61.1167 1.69971L46.8108 15.2916L40.0723 8.86436M30.0339 51.6995V48.0485M44.6384 51.6995V48.0485M37.3361 51.6995V48.0485M59.2424 51.6995V48.0485M51.9401 51.6995V48.0485M66.5446 51.6995V48.0485M5.69391 20.6654V17.6229C5.69391 12.5818 9.7805 8.49525 14.8215 8.49525H17.8641V51.0908H8.73645L2.65137 35.8781L30.0339 20.6654L30.0342 35.8781L42.2044 26.7505V38.9206H68.6745"
                                                            stroke="url(#paint0_linear_13586_2148)" stroke-width="3"
                                                            stroke-linecap="round"/>
                                                    <defs>
                                                        <linearGradient id="paint0_linear_13586_2148" x1="2.65137"
                                                                        y1="28.061" x2="45.5799"
                                                                        y2="-3.42577" gradientUnits="userSpaceOnUse">
                                                            <stop stop-color="#7058EE"/>
                                                            <stop offset="0.5" stop-color="#C94DB5"/>
                                                            <stop offset="1" stop-color="#D8A557"/>
                                                        </linearGradient>
                                                    </defs>

                                                </svg>
                                            </div>
                                            <div class="sub_menu_text">
                                                SignSure <sup>TM</sup>
                                                <!-- <p class="sub_menu_des">FinBankz</p> -->
                                            </div>
                                        </div>
                                    </a>
                                </li>
                                <li class="@if(request()->segment(1) == 'saralkyc') active @endif">
                                    <a href="{{ url('saralkyc') }}" title="SaralKYC">
                                        <div class="sub_menu_icon_text">
                                            <div>
                                                <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28"
                                                     viewBox="0 0 61 80" fill="none"
                                                     class="normal__svg">
                                                    <g clip-path="url(#clip0_13586_2191)">
                                                        <path
                                                                d="M20.8914 22.4267H5.91069C5.47511 22.4267 4.5266 23.249 4.50218 23.7497L4.49404 53.6093C4.57545 54.3054 5.03139 54.741 5.66237 54.9771L55.2981 55.026C55.9088 55.026 56.5764 54.5049 56.7433 53.9309C56.8288 53.6337 56.8898 52.8766 56.9061 52.5346C57.1992 47.1163 56.4013 41.1444 56.9061 35.6488C56.4624 31.9239 57.1748 27.6495 56.8125 23.9329C56.7596 23.3792 56.0553 22.4267 55.4895 22.4267H40.4111C41.3799 21.5189 41.9617 20.5866 42.727 19.4916L55.579 19.4142C57.5167 19.63 59.1125 20.9652 59.6906 22.8175C60.0203 33.2103 59.7557 43.6724 59.8249 54.0897C59.4382 56.2676 57.7325 57.9 55.4976 58.0587H5.71122C3.51297 57.8348 1.71772 56.1251 1.46533 53.9105V23.6438C1.69737 21.4008 3.50889 19.6788 5.7275 19.4102L18.5821 19.4103C18.7514 19.7497 20.2635 21.8194 20.8914 22.4226V22.4267Z"
                                                                fill="url(#paint0_linear_13586_2191)"/>
                                                        <path
                                                                d="M24.3556 39.5439C26.9406 40.4069 28.7155 42.483 29.2529 45.1494C29.436 46.0532 29.9083 48.9109 29.7495 49.6843C29.6559 50.1403 29.1959 50.5067 28.7806 50.6654L11.0806 50.7346C10.0141 50.6328 9.63144 49.9286 9.66401 48.9231C9.7495 46.505 10.3683 43.2606 12.0576 41.4612C12.5583 40.928 14.3739 39.5642 15.0782 39.609C15.3387 39.6253 16.3605 40.2278 16.7676 40.3621C19.3159 41.2292 22.0678 40.9687 24.3556 39.5479V39.5439Z"
                                                                fill="url(#paint1_linear_13586_2191)"/>
                                                        <path
                                                                d="M19.2141 26.7496C26.9324 26.1349 27.9136 37.5332 20.639 38.5184C12.4648 39.6256 11.3777 27.3765 19.2141 26.7496Z"
                                                                fill="url(#paint2_linear_13586_2191)"/>
                                                        <path
                                                                d="M35.8028 28.793L50.124 28.7686C51.9518 28.8785 52.2449 31.3942 50.4212 31.7973L35.5911 31.7891C33.9546 31.3373 34.1175 29.0413 35.8069 28.7971L35.8028 28.793Z"
                                                                fill="url(#paint3_linear_13586_2191)"/>
                                                        <path
                                                                d="M35.5059 37.2849L50.507 37.2686C52.2452 37.7775 51.9073 40.1752 50.1202 40.2851H35.97C34.2277 40.1712 33.845 37.8833 35.5019 37.2849H35.5059Z"
                                                                fill="url(#paint4_linear_13586_2191)"/>
                                                        <path
                                                                d="M35.7014 45.6794L50.3117 45.6631C52.1273 45.9725 52.1191 48.4679 50.2221 48.6796L35.6852 48.6715C34.0202 48.2481 34.0202 46.0458 35.7014 45.6753V45.6794Z"
                                                                fill="url(#paint5_linear_13586_2191)"/>
                                                        <path fill-rule="evenodd" clip-rule="evenodd"
                                                              d="M30.6611 0.524414C37.2923 0.524414 42.6873 5.91938 42.6873 12.5506C42.6873 19.1819 37.2923 24.5766 30.6611 24.5766C24.0298 24.5766 18.6348 19.1819 18.6348 12.5506C18.6348 5.91938 24.0298 0.524414 30.6611 0.524414ZM24.0043 13.767L27.0198 17.195C27.9281 18.2276 29.5166 18.2875 30.5003 17.3261L37.2035 10.774C38.0763 9.921 38.0923 8.52187 37.2392 7.64908C36.386 6.77628 34.9871 6.76042 34.1143 7.61342L28.9661 12.6452L27.3241 10.8168C26.5204 9.92172 25.1484 9.83398 24.2372 10.6195L24.2207 10.6336C23.2897 11.4361 23.1925 12.8441 24.0043 13.767Z"
                                                              fill="url(#paint6_linear_13586_2191)"/>
                                                        <path
                                                                d="M17.7142 67.1675H18.1832C18.3605 67.1675 18.5052 67.1442 18.6172 67.0975C18.7292 67.0462 18.8295 66.9669 18.9181 66.8596L21.9701 63.2195C22.0775 63.0842 22.1872 62.9909 22.2992 62.9395C22.4158 62.8835 22.5605 62.8555 22.7332 62.8555H24.1332L20.5282 67.1115C20.4302 67.2329 20.3345 67.3355 20.2411 67.4195C20.1525 67.4989 20.0545 67.5642 19.9472 67.6155C20.0872 67.6669 20.2132 67.7392 20.3252 67.8326C20.4372 67.9212 20.5468 68.0402 20.6542 68.1895L24.3922 72.9355H22.9642C22.8615 72.9355 22.7728 72.9285 22.6982 72.9145C22.6282 72.9005 22.5652 72.8795 22.5092 72.8515C22.4578 72.8235 22.4111 72.7885 22.3692 72.7465C22.3318 72.7045 22.2968 72.6579 22.2642 72.6065L19.1142 68.7565C19.0675 68.6959 19.0208 68.6445 18.9742 68.6025C18.9275 68.5605 18.8715 68.5255 18.8062 68.4975C18.7455 68.4695 18.6755 68.4509 18.5962 68.4415C18.5168 68.4275 18.4235 68.4205 18.3162 68.4205H17.7142V72.9355H16.0762V62.8555H17.7142V67.1675Z"
                                                                fill="url(#paint7_linear_13586_2191)"/>
                                                        <path
                                                                d="M30.1572 68.9875V72.9355H28.5262V68.9875L24.8442 62.8555H26.2792C26.4239 62.8555 26.5382 62.8905 26.6222 62.9605C26.7062 63.0305 26.7762 63.1192 26.8322 63.2265L28.8972 66.8385C28.9906 67.0205 29.0745 67.1932 29.1492 67.3565C29.2285 67.5199 29.2986 67.6809 29.3592 67.8395C29.4106 67.6762 29.4735 67.5152 29.5482 67.3565C29.6229 67.1932 29.7069 67.0205 29.8002 66.8385L31.8512 63.2265C31.8979 63.1332 31.9655 63.0492 32.0542 62.9745C32.1429 62.8952 32.2572 62.8555 32.3972 62.8555H33.8392L30.1572 68.9875Z"
                                                                fill="url(#paint8_linear_13586_2191)"/>
                                                        <path
                                                                d="M41.997 70.6882C42.0857 70.6882 42.1627 70.7232 42.228 70.7932L42.879 71.5002C42.4684 71.9949 41.9644 72.3776 41.367 72.6482C40.7697 72.9142 40.0557 73.0472 39.225 73.0472C38.4877 73.0472 37.8204 72.9212 37.223 72.6692C36.6304 72.4126 36.124 72.0579 35.704 71.6052C35.284 71.1479 34.9597 70.6042 34.731 69.9742C34.507 69.3442 34.395 68.6512 34.395 67.8952C34.395 67.1392 34.514 66.4462 34.752 65.8162C34.9947 65.1816 35.333 64.6379 35.767 64.1852C36.2057 63.7279 36.7284 63.3732 37.335 63.1212C37.9464 62.8692 38.6184 62.7432 39.351 62.7432C40.079 62.7432 40.7207 62.8622 41.276 63.1002C41.836 63.3336 42.3214 63.6462 42.732 64.0382L42.193 64.8012C42.1557 64.8526 42.1114 64.8969 42.06 64.9342C42.0087 64.9716 41.9387 64.9902 41.85 64.9902C41.7567 64.9902 41.6494 64.9482 41.528 64.8642C41.4114 64.7756 41.2597 64.6799 41.073 64.5772C40.891 64.4699 40.66 64.3742 40.38 64.2902C40.1047 64.2016 39.7594 64.1572 39.344 64.1572C38.8634 64.1572 38.4224 64.2412 38.021 64.4092C37.6197 64.5772 37.2744 64.8222 36.985 65.1442C36.6957 65.4662 36.4694 65.8582 36.306 66.3202C36.1474 66.7822 36.068 67.3072 36.068 67.8952C36.068 68.4879 36.152 69.0176 36.32 69.4843C36.488 69.9463 36.719 70.3382 37.013 70.6602C37.307 70.9776 37.6524 71.2202 38.049 71.3882C38.4457 71.5562 38.8727 71.6402 39.33 71.6402C39.61 71.6402 39.8597 71.6262 40.079 71.5982C40.303 71.5656 40.5084 71.5166 40.695 71.4512C40.8817 71.3812 41.0567 71.2949 41.22 71.1922C41.388 71.0896 41.5537 70.9636 41.717 70.8142C41.8104 70.7302 41.9037 70.6882 41.997 70.6882Z"
                                                                fill="url(#paint9_linear_13586_2191)"/>
                                                    </g>
                                                    <defs>
                                                        <linearGradient id="paint0_linear_13586_2191" x1="1.46484"
                                                                        y1="38.7611" x2="50.1259"
                                                                        y2="16.9972" gradientUnits="userSpaceOnUse">
                                                            <stop stop-color="#7058EE"/>
                                                            <stop offset="0.5" stop-color="#C94DB5"/>
                                                            <stop offset="1" stop-color="#D8A557"/>
                                                        </linearGradient>
                                                        <linearGradient id="paint1_linear_13586_2191" x1="1.46478"
                                                                        y1="38.7602" x2="50.1258"
                                                                        y2="16.9963" gradientUnits="userSpaceOnUse">
                                                            <stop stop-color="#7058EE"/>
                                                            <stop offset="0.5" stop-color="#C94DB5"/>
                                                            <stop offset="1" stop-color="#D8A557"/>
                                                        </linearGradient>
                                                        <linearGradient id="paint2_linear_13586_2191" x1="1.46489"
                                                                        y1="38.7605" x2="50.126"
                                                                        y2="16.9966" gradientUnits="userSpaceOnUse">
                                                            <stop stop-color="#7058EE"/>
                                                            <stop offset="0.5" stop-color="#C94DB5"/>
                                                            <stop offset="1" stop-color="#D8A557"/>
                                                        </linearGradient>
                                                        <linearGradient id="paint3_linear_13586_2191" x1="1.46485"
                                                                        y1="38.7605" x2="50.1259"
                                                                        y2="16.9966" gradientUnits="userSpaceOnUse">
                                                            <stop stop-color="#7058EE"/>
                                                            <stop offset="0.5" stop-color="#C94DB5"/>
                                                            <stop offset="1" stop-color="#D8A557"/>
                                                        </linearGradient>
                                                        <linearGradient id="paint4_linear_13586_2191" x1="1.4649"
                                                                        y1="38.7608" x2="50.126"
                                                                        y2="16.9969" gradientUnits="userSpaceOnUse">
                                                            <stop stop-color="#7058EE"/>
                                                            <stop offset="0.5" stop-color="#C94DB5"/>
                                                            <stop offset="1" stop-color="#D8A557"/>
                                                        </linearGradient>
                                                        <linearGradient id="paint5_linear_13586_2191" x1="1.46505"
                                                                        y1="38.761" x2="50.1261"
                                                                        y2="16.9971" gradientUnits="userSpaceOnUse">
                                                            <stop stop-color="#7058EE"/>
                                                            <stop offset="0.5" stop-color="#C94DB5"/>
                                                            <stop offset="1" stop-color="#D8A557"/>
                                                        </linearGradient>
                                                        <linearGradient id="paint6_linear_13586_2191" x1="1.46461"
                                                                        y1="38.7606" x2="50.1257"
                                                                        y2="16.9967" gradientUnits="userSpaceOnUse">
                                                            <stop stop-color="#7058EE"/>
                                                            <stop offset="0.5" stop-color="#C94DB5"/>
                                                            <stop offset="1" stop-color="#D8A557"/>
                                                        </linearGradient>
                                                        <linearGradient id="paint7_linear_13586_2191" x1="1.46481"
                                                                        y1="38.7606" x2="50.1259"
                                                                        y2="16.9967" gradientUnits="userSpaceOnUse">
                                                            <stop stop-color="#7058EE"/>
                                                            <stop offset="0.5" stop-color="#C94DB5"/>
                                                            <stop offset="1" stop-color="#D8A557"/>
                                                        </linearGradient>
                                                        <linearGradient id="paint8_linear_13586_2191" x1="1.46468"
                                                                        y1="38.7606" x2="50.1257"
                                                                        y2="16.9967" gradientUnits="userSpaceOnUse">
                                                            <stop stop-color="#7058EE"/>
                                                            <stop offset="0.5" stop-color="#C94DB5"/>
                                                            <stop offset="1" stop-color="#D8A557"/>
                                                        </linearGradient>
                                                        <linearGradient id="paint9_linear_13586_2191" x1="1.46497"
                                                                        y1="38.7603" x2="50.126"
                                                                        y2="16.9964" gradientUnits="userSpaceOnUse">
                                                            <stop stop-color="#7058EE"/>
                                                            <stop offset="0.5" stop-color="#C94DB5"/>
                                                            <stop offset="1" stop-color="#D8A557"/>
                                                        </linearGradient>
                                                        <clipPath id="clip0_13586_2191">
                                                            <rect width="60" height="73" fill="white"
                                                                  transform="translate(0.5 0.5)"/>
                                                        </clipPath>
                                                    </defs>

                                                </svg>
                                            </div>
                                            <div class="sub_menu_text">
                                                SaralKYC
                                                <!-- <p class="sub_menu_des">FinBankz</p> -->
                                            </div>
                                        </div>
                                    </a>
                                </li>
                                <li class="@if(request()->segment(1) == 'chequemitra') active @endif">
                                    <a href="{{ url('chequemitra') }}" title="ChequeMitra">
                                        <div class="sub_menu_icon_text">
                                            <div>
                                                <svg class="normal__svg" width="28" height="28" viewBox="16 -22 54 112"
                                                     fill="none"
                                                     xmlns="http://www.w3.org/2000/svg">
                                                    <g clip-path="url(#clip0_13586_2131)">
                                                        <path fill-rule="evenodd" clip-rule="evenodd"
                                                              d="M58.8589 14.832C58.6234 15.6455 58.4369 16.4798 58.3042 17.332H15.9937L3.34033 30.5068V53.6992H79.6577V40.6572C80.5065 40.6009 81.3408 40.4928 82.1577 40.335V56.1992H0.840332V14.832H58.8589ZM3.34033 25.2607V26.8984L12.5278 17.332H10.9038L3.34033 25.2607ZM3.34033 21.6396L7.44873 17.332H3.34033V21.6396Z"
                                                              fill="#ECECFF"/>
                                                        <path fill-rule="evenodd" clip-rule="evenodd"
                                                              d="M58.8589 14.832C58.6234 15.6455 58.4369 16.4798 58.3042 17.332H15.9937L3.34033 30.5068V53.6992H79.6577V40.6572C80.5065 40.6009 81.3408 40.4928 82.1577 40.335V56.1992H0.840332V14.832H58.8589ZM3.34033 25.2607V26.8984L12.5278 17.332H10.9038L3.34033 25.2607ZM3.34033 21.6396L7.44873 17.332H3.34033V21.6396Z"
                                                              fill="url(#paint0_linear_13586_2131)"/>
                                                        <path
                                                                d="M76.3354 49.0059C76.9654 49.0701 77.4573 49.6022 77.4575 50.249C77.4575 50.896 76.9655 51.4279 76.3354 51.4922L76.2075 51.499H62.4653C61.7751 51.4989 61.2153 50.9393 61.2153 50.249C61.2156 49.5589 61.7752 48.9992 62.4653 48.999H76.2075L76.3354 49.0059Z"
                                                                fill="#ECECFF"/>
                                                        <path
                                                                d="M76.3354 49.0059C76.9654 49.0701 77.4573 49.6022 77.4575 50.249C77.4575 50.896 76.9655 51.4279 76.3354 51.4922L76.2075 51.499H62.4653C61.7751 51.4989 61.2153 50.9393 61.2153 50.249C61.2156 49.5589 61.7752 48.9992 62.4653 48.999H76.2075L76.3354 49.0059Z"
                                                                fill="url(#paint1_linear_13586_2131)"/>
                                                        <path fill-rule="evenodd" clip-rule="evenodd"
                                                              d="M44.7026 45.8818H11.3179V39.6543H44.7026V45.8818ZM13.8179 43.3818H21.9409L21.9497 42.1543H13.8179V43.3818ZM24.4409 43.3818H42.2026V42.1543H24.4497L24.4409 43.3818Z"
                                                              fill="#ECECFF"/>
                                                        <path fill-rule="evenodd" clip-rule="evenodd"
                                                              d="M44.7026 45.8818H11.3179V39.6543H44.7026V45.8818ZM13.8179 43.3818H21.9409L21.9497 42.1543H13.8179V43.3818ZM24.4409 43.3818H42.2026V42.1543H24.4497L24.4409 43.3818Z"
                                                              fill="url(#paint2_linear_13586_2131)"/>
                                                        <path d="M36.2573 36.7656H11.3481V34.2656H36.2573V36.7656Z"
                                                              fill="#ECECFF"/>
                                                        <path d="M36.2573 36.7656H11.3481V34.2656H36.2573V36.7656Z"
                                                              fill="url(#paint3_linear_13586_2131)"/>
                                                        <path d="M51.2583 31.5244H11.3481V29.0244H51.2583V31.5244Z"
                                                              fill="#ECECFF"/>
                                                        <path d="M51.2583 31.5244H11.3481V29.0244H51.2583V31.5244Z"
                                                              fill="url(#paint4_linear_13586_2131)"/>
                                                        <path
                                                                d="M58.3804 24.0654C58.4219 24.2967 58.4688 24.5264 58.5181 24.7549V26.5654H11.3481V24.0654H58.3804Z"
                                                                fill="#ECECFF"/>
                                                        <path
                                                                d="M58.3804 24.0654C58.4219 24.2967 58.4688 24.5264 58.5181 24.7549V26.5654H11.3481V24.0654H58.3804Z"
                                                                fill="url(#paint5_linear_13586_2131)"/>
                                                        <path
                                                                d="M72.035 28.1909L67.6486 23.2045C66.4677 21.8621 66.6091 19.814 67.9634 18.6467L67.9873 18.6262C69.3127 17.4836 71.3085 17.6112 72.4776 18.9132L74.866 21.5727L82.3545 14.2536C83.6241 13.0128 85.659 13.0358 86.9 14.3054C88.141 15.575 88.1178 17.6102 86.8482 18.8509L77.0976 28.3816C75.6667 29.7801 73.3562 29.6929 72.035 28.1909Z"
                                                                fill="#ECECFF"/>
                                                        <path
                                                                d="M72.035 28.1909L67.6486 23.2045C66.4677 21.8621 66.6091 19.814 67.9634 18.6467L67.9873 18.6262C69.3127 17.4836 71.3085 17.6112 72.4776 18.9132L74.866 21.5727L82.3545 14.2536C83.6241 13.0128 85.659 13.0358 86.9 14.3054C88.141 15.575 88.1178 17.6102 86.8482 18.8509L77.0976 28.3816C75.6667 29.7801 73.3562 29.6929 72.035 28.1909Z"
                                                                fill="url(#paint6_linear_13586_2131)"/>
                                                        <path
                                                                d="M77.3317 41.6698C88.4892 41.6698 97.5667 32.5928 97.5667 21.4352C97.5667 10.2777 88.4892 1.2002 77.3317 1.2002C66.1742 1.2002 57.0967 10.2779 57.0967 21.4352C57.0967 32.5925 66.1742 41.6698 77.3317 41.6698ZM77.3317 3.8769C86.9775 3.8769 94.89 11.7894 94.89 21.4352C94.89 31.081 86.9775 38.9931 77.3317 38.9931C67.6859 38.9931 59.7734 31.081 59.7734 21.4352C59.7734 11.7894 67.6859 3.8769 77.3317 3.8769Z"
                                                                fill="#ECECFF"/>
                                                        <path
                                                                d="M77.3317 41.6698C88.4892 41.6698 97.5667 32.5928 97.5667 21.4352C97.5667 10.2777 88.4892 1.2002 77.3317 1.2002C66.1742 1.2002 57.0967 10.2779 57.0967 21.4352C57.0967 32.5925 66.1742 41.6698 77.3317 41.6698ZM77.3317 3.8769C86.9775 3.8769 94.89 11.7894 94.89 21.4352C94.89 31.081 86.9775 38.9931 77.3317 38.9931C67.6859 38.9931 59.7734 31.081 59.7734 21.4352C59.7734 11.7894 67.6859 3.8769 77.3317 3.8769Z"
                                                                fill="url(#paint7_linear_13586_2131)"/>
                                                    </g>
                                                    <defs>
                                                        <linearGradient id="paint0_linear_13586_2131" x1="0.840331"
                                                                        y1="36.642" x2="37.9336"
                                                                        y2="-3.86007" gradientUnits="userSpaceOnUse">
                                                            <stop stop-color="#7058EE"/>
                                                            <stop offset="0.5" stop-color="#C94DB5"/>
                                                            <stop offset="1" stop-color="#D8A557"/>
                                                        </linearGradient>
                                                        <linearGradient id="paint1_linear_13586_2131" x1="0.840381"
                                                                        y1="36.642" x2="37.9336"
                                                                        y2="-3.86007" gradientUnits="userSpaceOnUse">
                                                            <stop stop-color="#7058EE"/>
                                                            <stop offset="0.5" stop-color="#C94DB5"/>
                                                            <stop offset="1" stop-color="#D8A557"/>
                                                        </linearGradient>
                                                        <linearGradient id="paint2_linear_13586_2131" x1="0.840304"
                                                                        y1="36.642" x2="37.9336"
                                                                        y2="-3.8601" gradientUnits="userSpaceOnUse">
                                                            <stop stop-color="#7058EE"/>
                                                            <stop offset="0.5" stop-color="#C94DB5"/>
                                                            <stop offset="1" stop-color="#D8A557"/>
                                                        </linearGradient>
                                                        <linearGradient id="paint3_linear_13586_2131" x1="0.840374"
                                                                        y1="36.642" x2="37.9336"
                                                                        y2="-3.86008" gradientUnits="userSpaceOnUse">
                                                            <stop stop-color="#7058EE"/>
                                                            <stop offset="0.5" stop-color="#C94DB5"/>
                                                            <stop offset="1" stop-color="#D8A557"/>
                                                        </linearGradient>
                                                        <linearGradient id="paint4_linear_13586_2131" x1="0.840377"
                                                                        y1="36.642" x2="37.9336"
                                                                        y2="-3.86009" gradientUnits="userSpaceOnUse">
                                                            <stop stop-color="#7058EE"/>
                                                            <stop offset="0.5" stop-color="#C94DB5"/>
                                                            <stop offset="1" stop-color="#D8A557"/>
                                                        </linearGradient>
                                                        <linearGradient id="paint5_linear_13586_2131" x1="0.840375"
                                                                        y1="36.642" x2="37.9336"
                                                                        y2="-3.86007" gradientUnits="userSpaceOnUse">
                                                            <stop stop-color="#7058EE"/>
                                                            <stop offset="0.5" stop-color="#C94DB5"/>
                                                            <stop offset="1" stop-color="#D8A557"/>
                                                        </linearGradient>
                                                        <linearGradient id="paint6_linear_13586_2131" x1="57.0965"
                                                                        y1="22.5369" x2="88.024"
                                                                        y2="5.35765" gradientUnits="userSpaceOnUse">
                                                            <stop stop-color="#7058EE"/>
                                                            <stop offset="0.5" stop-color="#C94DB5"/>
                                                            <stop offset="1" stop-color="#D8A557"/>
                                                        </linearGradient>
                                                        <linearGradient id="paint7_linear_13586_2131" x1="57.0967"
                                                                        y1="22.5369" x2="88.0242"
                                                                        y2="5.35764" gradientUnits="userSpaceOnUse">
                                                            <stop stop-color="#7058EE"/>
                                                            <stop offset="0.5" stop-color="#C94DB5"/>
                                                            <stop offset="1" stop-color="#D8A557"/>
                                                        </linearGradient>
                                                        <clipPath id="clip0_13586_2131">
                                                            <rect width="98" height="56" fill="white"
                                                                  transform="translate(0.5 0.5)"/>
                                                        </clipPath>
                                                    </defs>

                                                </svg>
                                            </div>
                                            <div class="sub_menu_text">
                                                ChequeMitra
                                                <!-- <p class="sub_menu_des">FinBankz</p> -->
                                            </div>
                                        </div>
                                    </a>
                                </li>
                                <li class="@if(request()->segment(1) == 'autodebitx') active @endif">
                                    <a href="{{ url('autodebitx') }}" title="AutoDebitX">
                                        <div class="sub_menu_icon_text">
                                            <div>
                                                <svg class="normal__svg" width="28" height="28" viewBox="9 -10 47 81"
                                                     fill="none"
                                                     xmlns="http://www.w3.org/2000/svg">
                                                    <g clip-path="url(#clip0_13586_2124)">
                                                        <path fill-rule="evenodd" clip-rule="evenodd"
                                                              d="M40.5161 24.5459C41.8405 24.3864 43.18 24.3864 44.5044 24.5459C45.865 24.6814 47.2042 24.983 48.4917 25.4434C51.2115 26.3916 53.6663 27.9739 55.6528 30.0596C57.6394 32.1454 59.1009 34.6746 59.9155 37.4375C60.7301 40.2005 60.8747 43.1182 60.3374 45.9482C59.8001 48.7783 58.5963 51.4397 56.8257 53.7119C55.0551 55.9841 52.7687 57.802 50.1558 59.0146C47.5428 60.2273 44.6786 60.8002 41.8003 60.6855C38.922 60.5709 36.1122 59.7721 33.604 58.3555C31.0959 56.9389 28.9617 54.9448 27.3774 52.5391C26.5441 51.3012 25.8736 49.9602 25.3833 48.5508C24.7089 46.6288 24.3653 44.6062 24.3667 42.5693C24.3658 41.2271 24.5191 39.8891 24.8247 38.582C25.1243 37.2005 25.5939 35.8615 26.2212 34.5947C26.7746 33.4827 27.4355 32.4274 28.1948 31.4443C29.7683 29.4176 31.7517 27.7456 34.0161 26.5391C36.0319 25.4571 38.2403 24.7804 40.5161 24.5459ZM35.9341 33.1777C35.6512 33.1778 35.4062 33.2897 35.1987 33.5127C35.0103 33.7356 34.9156 33.9988 34.9155 34.3027C34.9155 34.6069 35.0102 34.8707 35.1987 35.0938C35.4062 35.2965 35.6512 35.3984 35.9341 35.3984H39.3306C40.5565 35.3985 41.5278 35.5913 42.2446 35.9766C42.9803 36.3619 43.5278 36.8184 43.8862 37.3457H35.9341C35.6513 37.3458 35.4061 37.4568 35.1987 37.6797C35.0102 37.9027 34.9156 38.1666 34.9155 38.4707C34.9155 38.7749 35.0101 39.0387 35.1987 39.2617C35.4062 39.4644 35.6512 39.5663 35.9341 39.5664H44.5649V39.6875C44.5649 40.4176 44.4146 41.1179 44.1128 41.7871C43.8298 42.4563 43.2917 43.0038 42.4995 43.4297C41.7072 43.8555 40.5564 44.0683 39.0474 44.0684H36.9526C36.6321 44.0685 36.3491 44.2004 36.104 44.4639C35.8777 44.7275 35.7642 45.0423 35.7642 45.4072C35.7642 45.549 35.7831 45.6912 35.8208 45.833C35.8774 45.9749 35.9721 46.1269 36.104 46.2891L43.0649 53.8643C43.4045 54.2293 43.7638 54.4221 44.1411 54.4424C44.5182 54.4626 44.839 54.3707 45.103 54.168C45.3858 53.9449 45.5552 53.6711 45.6118 53.3467C45.6684 53.002 45.5369 52.6672 45.2163 52.3428L39.811 46.5928C41.6975 46.4711 43.1791 46.0765 44.2544 45.4072C45.3484 44.7177 46.122 43.8655 46.5747 42.8516C47.0274 41.8376 47.2534 40.7826 47.2534 39.6875V39.5664H49.0083C49.3288 39.5663 49.5834 39.4644 49.772 39.2617C49.9606 39.0589 50.0552 38.7951 50.0552 38.4707C50.0551 38.1666 49.9511 37.9027 49.7437 37.6797C49.5363 37.4568 49.2911 37.3458 49.0083 37.3457H46.772C46.6022 36.9807 46.3762 36.635 46.0933 36.3105C45.8104 35.966 45.4707 35.662 45.0747 35.3984H49.0083C49.3289 35.3984 49.5834 35.2965 49.772 35.0938C49.9605 34.891 50.0552 34.6271 50.0552 34.3027C50.0551 33.9988 49.9509 33.7356 49.7437 33.5127C49.5362 33.2897 49.2911 33.1778 49.0083 33.1777H35.9341Z"
                                                              fill="#ECECFF"/>
                                                        <path fill-rule="evenodd" clip-rule="evenodd"
                                                              d="M40.5161 24.5459C41.8405 24.3864 43.18 24.3864 44.5044 24.5459C45.865 24.6814 47.2042 24.983 48.4917 25.4434C51.2115 26.3916 53.6663 27.9739 55.6528 30.0596C57.6394 32.1454 59.1009 34.6746 59.9155 37.4375C60.7301 40.2005 60.8747 43.1182 60.3374 45.9482C59.8001 48.7783 58.5963 51.4397 56.8257 53.7119C55.0551 55.9841 52.7687 57.802 50.1558 59.0146C47.5428 60.2273 44.6786 60.8002 41.8003 60.6855C38.922 60.5709 36.1122 59.7721 33.604 58.3555C31.0959 56.9389 28.9617 54.9448 27.3774 52.5391C26.5441 51.3012 25.8736 49.9602 25.3833 48.5508C24.7089 46.6288 24.3653 44.6062 24.3667 42.5693C24.3658 41.2271 24.5191 39.8891 24.8247 38.582C25.1243 37.2005 25.5939 35.8615 26.2212 34.5947C26.7746 33.4827 27.4355 32.4274 28.1948 31.4443C29.7683 29.4176 31.7517 27.7456 34.0161 26.5391C36.0319 25.4571 38.2403 24.7804 40.5161 24.5459ZM35.9341 33.1777C35.6512 33.1778 35.4062 33.2897 35.1987 33.5127C35.0103 33.7356 34.9156 33.9988 34.9155 34.3027C34.9155 34.6069 35.0102 34.8707 35.1987 35.0938C35.4062 35.2965 35.6512 35.3984 35.9341 35.3984H39.3306C40.5565 35.3985 41.5278 35.5913 42.2446 35.9766C42.9803 36.3619 43.5278 36.8184 43.8862 37.3457H35.9341C35.6513 37.3458 35.4061 37.4568 35.1987 37.6797C35.0102 37.9027 34.9156 38.1666 34.9155 38.4707C34.9155 38.7749 35.0101 39.0387 35.1987 39.2617C35.4062 39.4644 35.6512 39.5663 35.9341 39.5664H44.5649V39.6875C44.5649 40.4176 44.4146 41.1179 44.1128 41.7871C43.8298 42.4563 43.2917 43.0038 42.4995 43.4297C41.7072 43.8555 40.5564 44.0683 39.0474 44.0684H36.9526C36.6321 44.0685 36.3491 44.2004 36.104 44.4639C35.8777 44.7275 35.7642 45.0423 35.7642 45.4072C35.7642 45.549 35.7831 45.6912 35.8208 45.833C35.8774 45.9749 35.9721 46.1269 36.104 46.2891L43.0649 53.8643C43.4045 54.2293 43.7638 54.4221 44.1411 54.4424C44.5182 54.4626 44.839 54.3707 45.103 54.168C45.3858 53.9449 45.5552 53.6711 45.6118 53.3467C45.6684 53.002 45.5369 52.6672 45.2163 52.3428L39.811 46.5928C41.6975 46.4711 43.1791 46.0765 44.2544 45.4072C45.3484 44.7177 46.122 43.8655 46.5747 42.8516C47.0274 41.8376 47.2534 40.7826 47.2534 39.6875V39.5664H49.0083C49.3288 39.5663 49.5834 39.4644 49.772 39.2617C49.9606 39.0589 50.0552 38.7951 50.0552 38.4707C50.0551 38.1666 49.9511 37.9027 49.7437 37.6797C49.5363 37.4568 49.2911 37.3458 49.0083 37.3457H46.772C46.6022 36.9807 46.3762 36.635 46.0933 36.3105C45.8104 35.966 45.4707 35.662 45.0747 35.3984H49.0083C49.3289 35.3984 49.5834 35.2965 49.772 35.0938C49.9605 34.891 50.0552 34.6271 50.0552 34.3027C50.0551 33.9988 49.9509 33.7356 49.7437 33.5127C49.5362 33.2897 49.2911 33.1778 49.0083 33.1777H35.9341Z"
                                                              fill="url(#paint0_linear_13586_2124)"/>
                                                        <path fill-rule="evenodd" clip-rule="evenodd"
                                                              d="M48.4917 21.2754C47.1908 20.896 45.8549 20.6492 44.5044 20.5381C43.8465 20.4783 43.1881 20.4385 42.5103 20.4385C37.2836 20.4221 32.2247 22.2833 28.2544 25.6826C28.4459 25.3631 28.5489 24.9975 28.5532 24.625C28.5531 24.0964 28.3431 23.5896 27.9692 23.2158C27.5954 22.842 27.0887 22.6319 26.5601 22.6318H22.5718C22.0431 22.6319 21.5364 22.842 21.1626 23.2158C20.7888 23.5896 20.5787 24.0964 20.5786 24.625C20.5786 25.1538 20.7887 25.6612 21.1626 26.0352C21.5364 26.4089 22.0432 26.6191 22.5718 26.6191H26.5601C26.8565 26.6146 27.1485 26.5466 27.4165 26.4199C26.0737 27.6605 24.8945 29.0674 23.9077 30.6064H22.5718C22.1049 30.6116 21.6545 30.7808 21.2993 31.084C20.9441 31.3872 20.7067 31.8062 20.6284 32.2666C20.5502 32.7269 20.6358 33.2 20.8706 33.6035C21.1056 34.0072 21.4755 34.3153 21.9146 34.4746C20.8952 37.0513 20.3733 39.7983 20.3784 42.5693C20.37 44.5928 20.6526 46.6074 21.2163 48.5508C21.5884 49.9325 22.1094 51.2703 22.771 52.5391H6.62158C5.03666 52.5343 3.51768 51.902 2.39697 50.7812C1.27654 49.6606 0.64495 48.1423 0.640137 46.5576V18.6436H48.4917V21.2754ZM10.6089 38.582C10.0803 38.5821 9.57353 38.7923 9.19971 39.166C8.8258 39.5399 8.61572 40.0474 8.61572 40.5762C8.6158 41.1049 8.82587 41.6115 9.19971 41.9854C9.57355 42.3592 10.0802 42.5693 10.6089 42.5693H14.5972C15.1258 42.5692 15.6325 42.3592 16.0063 41.9854C16.3802 41.6115 16.5903 41.1048 16.5903 40.5762C16.5903 40.0474 16.3803 39.5399 16.0063 39.166C15.6325 38.7923 15.1258 38.5821 14.5972 38.582H10.6089ZM10.6089 30.6064C10.0804 30.6065 9.57351 30.8168 9.19971 31.1904C8.82581 31.5643 8.61574 32.0718 8.61572 32.6006C8.61572 33.1294 8.8258 33.6368 9.19971 34.0107C9.57352 34.3844 10.0803 34.5946 10.6089 34.5947H14.5972C15.1257 34.5946 15.6325 34.3844 16.0063 34.0107C16.3803 33.6368 16.5903 33.1294 16.5903 32.6006C16.5903 32.0718 16.3802 31.5643 16.0063 31.1904C15.6326 30.8168 15.1257 30.6065 14.5972 30.6064H10.6089ZM10.6089 22.6318C10.0802 22.6319 9.57354 22.842 9.19971 23.2158C8.82589 23.5896 8.61583 24.0964 8.61572 24.625C8.61572 25.1538 8.8258 25.6612 9.19971 26.0352C9.57354 26.4089 10.0803 26.6191 10.6089 26.6191H14.5972C15.1258 26.619 15.6325 26.4089 16.0063 26.0352C16.3803 25.6612 16.5903 25.1538 16.5903 24.625C16.5902 24.0964 16.3802 23.5896 16.0063 23.2158C15.6325 22.842 15.1258 22.6319 14.5972 22.6318H10.6089Z"
                                                              fill="#ECECFF"/>
                                                        <path fill-rule="evenodd" clip-rule="evenodd"
                                                              d="M48.4917 21.2754C47.1908 20.896 45.8549 20.6492 44.5044 20.5381C43.8465 20.4783 43.1881 20.4385 42.5103 20.4385C37.2836 20.4221 32.2247 22.2833 28.2544 25.6826C28.4459 25.3631 28.5489 24.9975 28.5532 24.625C28.5531 24.0964 28.3431 23.5896 27.9692 23.2158C27.5954 22.842 27.0887 22.6319 26.5601 22.6318H22.5718C22.0431 22.6319 21.5364 22.842 21.1626 23.2158C20.7888 23.5896 20.5787 24.0964 20.5786 24.625C20.5786 25.1538 20.7887 25.6612 21.1626 26.0352C21.5364 26.4089 22.0432 26.6191 22.5718 26.6191H26.5601C26.8565 26.6146 27.1485 26.5466 27.4165 26.4199C26.0737 27.6605 24.8945 29.0674 23.9077 30.6064H22.5718C22.1049 30.6116 21.6545 30.7808 21.2993 31.084C20.9441 31.3872 20.7067 31.8062 20.6284 32.2666C20.5502 32.7269 20.6358 33.2 20.8706 33.6035C21.1056 34.0072 21.4755 34.3153 21.9146 34.4746C20.8952 37.0513 20.3733 39.7983 20.3784 42.5693C20.37 44.5928 20.6526 46.6074 21.2163 48.5508C21.5884 49.9325 22.1094 51.2703 22.771 52.5391H6.62158C5.03666 52.5343 3.51768 51.902 2.39697 50.7812C1.27654 49.6606 0.64495 48.1423 0.640137 46.5576V18.6436H48.4917V21.2754ZM10.6089 38.582C10.0803 38.5821 9.57353 38.7923 9.19971 39.166C8.8258 39.5399 8.61572 40.0474 8.61572 40.5762C8.6158 41.1049 8.82587 41.6115 9.19971 41.9854C9.57355 42.3592 10.0802 42.5693 10.6089 42.5693H14.5972C15.1258 42.5692 15.6325 42.3592 16.0063 41.9854C16.3802 41.6115 16.5903 41.1048 16.5903 40.5762C16.5903 40.0474 16.3803 39.5399 16.0063 39.166C15.6325 38.7923 15.1258 38.5821 14.5972 38.582H10.6089ZM10.6089 30.6064C10.0804 30.6065 9.57351 30.8168 9.19971 31.1904C8.82581 31.5643 8.61574 32.0718 8.61572 32.6006C8.61572 33.1294 8.8258 33.6368 9.19971 34.0107C9.57352 34.3844 10.0803 34.5946 10.6089 34.5947H14.5972C15.1257 34.5946 15.6325 34.3844 16.0063 34.0107C16.3803 33.6368 16.5903 33.1294 16.5903 32.6006C16.5903 32.0718 16.3802 31.5643 16.0063 31.1904C15.6326 30.8168 15.1257 30.6065 14.5972 30.6064H10.6089ZM10.6089 22.6318C10.0802 22.6319 9.57354 22.842 9.19971 23.2158C8.82589 23.5896 8.61583 24.0964 8.61572 24.625C8.61572 25.1538 8.8258 25.6612 9.19971 26.0352C9.57354 26.4089 10.0803 26.6191 10.6089 26.6191H14.5972C15.1258 26.619 15.6325 26.4089 16.0063 26.0352C16.3803 25.6612 16.5903 25.1538 16.5903 24.625C16.5902 24.0964 16.3802 23.5896 16.0063 23.2158C15.6325 22.842 15.1258 22.6319 14.5972 22.6318H10.6089Z"
                                                              fill="url(#paint1_linear_13586_2124)"/>
                                                        <path
                                                                d="M38.5229 0.699219C39.0514 0.699336 39.5584 0.909613 39.9321 1.2832C40.306 1.65708 40.5161 2.16462 40.5161 2.69336V4.6875H42.5103C44.0951 4.69227 45.6142 5.32366 46.7349 6.44434C47.8555 7.56503 48.487 9.0841 48.4917 10.6689V14.6562H0.640137V10.6689C0.64487 9.08407 1.27632 7.56504 2.39697 6.44434C3.51768 5.32363 5.03666 4.69223 6.62158 4.6875H8.61572V2.69336C8.61576 2.16462 8.82583 1.65708 9.19971 1.2832C9.57351 0.909623 10.0804 0.699297 10.6089 0.699219C11.1376 0.699219 11.6452 0.909432 12.019 1.2832C12.3929 1.65708 12.603 2.16462 12.603 2.69336V4.6875H36.5288V2.69336C36.5289 2.16462 36.7389 1.65708 37.1128 1.2832C37.4867 0.90948 37.9943 0.699219 38.5229 0.699219Z"
                                                                fill="#ECECFF"/>
                                                        <path
                                                                d="M38.5229 0.699219C39.0514 0.699336 39.5584 0.909613 39.9321 1.2832C40.306 1.65708 40.5161 2.16462 40.5161 2.69336V4.6875H42.5103C44.0951 4.69227 45.6142 5.32366 46.7349 6.44434C47.8555 7.56503 48.487 9.0841 48.4917 10.6689V14.6562H0.640137V10.6689C0.64487 9.08407 1.27632 7.56504 2.39697 6.44434C3.51768 5.32363 5.03666 4.69223 6.62158 4.6875H8.61572V2.69336C8.61576 2.16462 8.82583 1.65708 9.19971 1.2832C9.57351 0.909623 10.0804 0.699297 10.6089 0.699219C11.1376 0.699219 11.6452 0.909432 12.019 1.2832C12.3929 1.65708 12.603 2.16462 12.603 2.69336V4.6875H36.5288V2.69336C36.5289 2.16462 36.7389 1.65708 37.1128 1.2832C37.4867 0.90948 37.9943 0.699219 38.5229 0.699219Z"
                                                                fill="url(#paint2_linear_13586_2124)"/>
                                                    </g>
                                                    <defs>
                                                        <linearGradient id="paint0_linear_13586_2124" x1="0.63965"
                                                                        y1="32.3332" x2="46.4988"
                                                                        y2="6.85387" gradientUnits="userSpaceOnUse">
                                                            <stop stop-color="#7058EE"/>
                                                            <stop offset="0.5" stop-color="#C94DB5"/>
                                                            <stop offset="1" stop-color="#D8A557"/>
                                                        </linearGradient>
                                                        <linearGradient id="paint1_linear_13586_2124" x1="0.639648"
                                                                        y1="32.3332" x2="46.4988"
                                                                        y2="6.85384" gradientUnits="userSpaceOnUse">
                                                            <stop stop-color="#7058EE"/>
                                                            <stop offset="0.5" stop-color="#C94DB5"/>
                                                            <stop offset="1" stop-color="#D8A557"/>
                                                        </linearGradient>
                                                        <linearGradient id="paint2_linear_13586_2124" x1="0.639647"
                                                                        y1="32.3332" x2="46.4988"
                                                                        y2="6.85388" gradientUnits="userSpaceOnUse">
                                                            <stop stop-color="#7058EE"/>
                                                            <stop offset="0.5" stop-color="#C94DB5"/>
                                                            <stop offset="1" stop-color="#D8A557"/>
                                                        </linearGradient>
                                                        <clipPath id="clip0_13586_2124">
                                                            <rect width="61" height="61" fill="white"
                                                                  transform="translate(0.5 0.5)"/>
                                                        </clipPath>
                                                    </defs>

                                                </svg>
                                            </div>
                                            <div class="sub_menu_text">
                                                AutoDebitX
                                                <!-- <p class="sub_menu_des">FinBankz</p> -->
                                            </div>
                                        </div>
                                    </a>
                                </li>
                                <li class="@if(request()->segment(1) == 'finacctz') active @endif">
                                    <a href="{{ url('finacctz') }}" title="FinAcctZ">
                                        <div class="sub_menu_icon_text">
                                            <div>
                                                <svg class="normal__svg" width="28" height="28" viewBox="0 0 73 64"
                                                     fill="none"
                                                     xmlns="http://www.w3.org/2000/svg">
                                                    <!-- <svg xmlns="http://www.w3.org/2000/svg" width="73" height="64" viewBox="0 0 73 64" fill="none"> -->
                                                    <g clip-path="url(#clip0_13586_2187)">
                                                        <path
                                                                d="M67.6509 33.0848C68.6289 32.1102 70.2115 32.1127 71.1861 33.0906C72.1605 34.0686 72.1579 35.6512 71.1802 36.6258L46.1802 61.5369C45.2041 62.5094 43.6252 62.5083 42.65 61.535L29.814 48.7215C28.8373 47.746 28.8358 46.1634 29.8111 45.1863C30.7866 44.2092 32.3701 44.2079 33.3472 45.1834L44.4175 56.2342L67.6509 33.0848Z"
                                                                fill="url(#paint0_linear_13586_2187)"/>
                                                        <path
                                                                d="M14.2081 35.3306C18.6184 32.1976 24.0673 30.3296 30.2666 30.8784C36.4471 31.4256 43.1264 34.3519 50.0782 40.3569L51.9707 41.9907L48.7022 45.7749L46.8106 44.1411C40.4427 38.6404 34.7159 36.2919 29.8262 35.8589C24.9555 35.4277 20.6697 36.8734 17.1036 39.4068C13.5107 41.959 10.6573 45.6155 8.79302 49.5083C6.91826 53.423 6.1345 57.3832 6.44829 60.4771L6.70024 62.9644L1.72661 63.4693L1.47368 60.9819L1.43755 60.5845C1.11257 56.45 2.18777 51.7268 4.28423 47.3491C6.45881 42.8084 9.82433 38.4447 14.2081 35.3306Z"
                                                                fill="url(#paint1_linear_13586_2187)"/>
                                                        <path
                                                                d="M47.3136 18.3958C47.3136 28.1526 39.4041 36.0621 29.6473 36.0621C19.8905 36.0621 11.981 28.1526 11.981 18.3958C11.981 8.63896 19.8905 0.729492 29.6473 0.729492C39.4041 0.729492 47.3136 8.63896 47.3136 18.3958Z"
                                                                fill="url(#paint2_linear_13586_2187)"/>
                                                    </g>
                                                    <defs>
                                                        <linearGradient id="paint0_linear_13586_2187" x1="1.38049"
                                                                        y1="33.8077" x2="52.1258"
                                                                        y2="2.11826" gradientUnits="userSpaceOnUse">
                                                            <stop stop-color="#7058EE"/>
                                                            <stop offset="0.5" stop-color="#C94DB5"/>
                                                            <stop offset="1" stop-color="#D8A557"/>
                                                        </linearGradient>
                                                        <linearGradient id="paint1_linear_13586_2187" x1="1.38037"
                                                                        y1="33.8078" x2="52.1257"
                                                                        y2="2.11843" gradientUnits="userSpaceOnUse">
                                                            <stop stop-color="#7058EE"/>
                                                            <stop offset="0.5" stop-color="#C94DB5"/>
                                                            <stop offset="1" stop-color="#D8A557"/>
                                                        </linearGradient>
                                                        <linearGradient id="paint2_linear_13586_2187" x1="1.38053"
                                                                        y1="33.8074" x2="52.1259"
                                                                        y2="2.118" gradientUnits="userSpaceOnUse">
                                                            <stop stop-color="#7058EE"/>
                                                            <stop offset="0.5" stop-color="#C94DB5"/>
                                                            <stop offset="1" stop-color="#D8A557"/>
                                                        </linearGradient>
                                                        <clipPath id="clip0_13586_2187">
                                                            <rect width="72" height="63" fill="white"
                                                                  transform="translate(0.5 0.5)"/>
                                                        </clipPath>
                                                    </defs>

                                                </svg>
                                            </div>
                                            <div class="sub_menu_text">
                                                FinAcctZ
                                                <!-- <p class="sub_menu_des">FinBankz</p> -->
                                            </div>
                                        </div>
                                    </a>
                                </li>
                                <li class="@if(request()->segment(1) == 'fingoldz') active @endif">
                                    <a href="{{ url('fingoldz') }}" title="FinGoldZ">
                                        <div class="sub_menu_icon_text">
                                            <div>
                                                <svg class="normal__svg" width="28" height="28" viewBox="0 0 82 62"
                                                     fill="none"
                                                     xmlns="http://www.w3.org/2000/svg">
                                                    <g clip-path="url(#clip0_13586_2179)">
                                                        <path
                                                                d="M53.8949 30.2021L50.4615 19.9371C50.1199 18.9171 49.1665 18.2305 48.0899 18.2305H33.2065C32.1315 18.2305 31.1765 18.9171 30.8349 19.9371L27.4015 30.2021C27.0399 31.2821 27.8432 32.3971 28.9815 32.3971V34.0638H34.7465V32.3971H46.5432V34.0638H52.3082V32.3971C53.4465 32.3971 54.2499 31.2805 53.8882 30.2021H53.8949Z"
                                                                fill="url(#paint0_linear_13586_2179)"/>
                                                        <path
                                                                d="M67.2284 44.3682L63.7951 34.1032C63.4534 33.0832 62.5001 32.3965 61.4234 32.3965H46.5401C45.4651 32.3965 44.5101 33.0832 44.1684 34.1032L40.7351 44.3682C40.3734 45.4482 41.1767 46.5632 42.3151 46.5632V48.2299H48.0801V46.5632H59.8767V48.2299H65.6417V46.5632C66.7801 46.5632 67.5834 45.4465 67.2217 44.3682H67.2284Z"
                                                                fill="url(#paint1_linear_13586_2179)"/>
                                                        <path
                                                                d="M40.5619 44.3682L37.1286 34.1032C36.7869 33.0832 35.8336 32.3965 34.7569 32.3965H19.8736C18.7986 32.3965 17.8436 33.0832 17.5019 34.1032L14.0686 44.3682C13.7069 45.4482 14.5103 46.5632 15.6486 46.5632V48.2299H21.4136V46.5632H33.2103V48.2299H38.9753V46.5632C40.1136 46.5632 40.9169 45.4465 40.5553 44.3682H40.5619Z"
                                                                fill="url(#paint2_linear_13586_2179)"/>
                                                        <path
                                                                d="M74.7569 46.5635H59.8736C58.7986 46.5635 57.8436 47.2502 57.5019 48.2702L54.0686 58.5352C53.7069 59.6152 54.5103 60.7302 55.6486 60.7302H78.9786C80.1169 60.7302 80.9203 59.6135 80.5586 58.5352L77.1253 48.2702C76.7836 47.2502 75.8303 46.5635 74.7536 46.5635H74.7569Z"
                                                                fill="url(#paint3_linear_13586_2179)"/>
                                                        <path
                                                                d="M48.0899 46.5635H33.2065C32.1315 46.5635 31.1765 47.2502 30.8349 48.2702L27.4015 58.5352C27.0399 59.6152 27.8432 60.7302 28.9815 60.7302H52.3115C53.4499 60.7302 54.2532 59.6135 53.8915 58.5352L50.4582 48.2702C50.1165 47.2502 49.1632 46.5635 48.0865 46.5635H48.0899Z"
                                                                fill="url(#paint4_linear_13586_2179)"/>
                                                        <path
                                                                d="M21.4234 46.5635H6.54006C5.46506 46.5635 4.51006 47.2502 4.1684 48.2702L0.735063 58.5352C0.373396 59.6152 1.17673 60.7302 2.31506 60.7302H25.6451C26.7834 60.7302 27.5867 59.6135 27.2251 58.5352L23.7917 48.2702C23.4501 47.2502 22.4967 46.5635 21.4201 46.5635H21.4234Z"
                                                                fill="url(#paint5_linear_13586_2179)"/>
                                                        <path
                                                                d="M7.65016 22.7311C8.30016 22.0811 8.30016 21.0245 7.65016 20.3745L4.11516 16.8395C3.46516 16.1895 2.4085 16.1895 1.7585 16.8395C1.1085 17.4895 1.1085 18.5461 1.7585 19.1961L5.2935 22.7311C5.9435 23.3811 7.00016 23.3811 7.65016 22.7311ZM22.7902 12.6145C23.6402 12.2628 24.0452 11.2878 23.6918 10.4362L21.7785 5.81616C21.4268 4.96616 20.4518 4.56116 19.6002 4.91449C18.7485 5.26782 18.3452 6.24116 18.6985 7.09282L20.6118 11.7128C20.9635 12.5628 21.9385 12.9678 22.7902 12.6145ZM40.6485 9.06282C39.7285 9.06282 38.9818 8.31616 38.9818 7.39616V2.39616C38.9818 1.47616 39.7285 0.729492 40.6485 0.729492C41.5685 0.729492 42.3152 1.47616 42.3152 2.39616V7.39616C42.3152 8.31616 41.5685 9.06282 40.6485 9.06282ZM58.5068 12.6145C57.6568 12.2628 57.2518 11.2878 57.6052 10.4362L59.5185 5.81616C59.8702 4.96616 60.8452 4.56116 61.6968 4.91449C62.5485 5.26782 62.9518 6.24116 62.5985 7.09282L60.6852 11.7128C60.3335 12.5628 59.3585 12.9678 58.5068 12.6145ZM73.6468 22.7311C72.9968 22.0811 72.9968 21.0245 73.6468 20.3745L77.1818 16.8395C77.8318 16.1895 78.8885 16.1895 79.5385 16.8395C80.1885 17.4895 80.1885 18.5461 79.5385 19.1961L76.0035 22.7311C75.3535 23.3811 74.2968 23.3811 73.6468 22.7311Z"
                                                                fill="url(#paint6_linear_13586_2179)"/>
                                                    </g>
                                                    <defs>
                                                        <linearGradient id="paint0_linear_13586_2179" x1="-2.22765"
                                                                        y1="42.7205" x2="51.2911"
                                                                        y2="3.08428" gradientUnits="userSpaceOnUse">
                                                            <stop stop-color="#7058EE"/>
                                                            <stop offset="0.5" stop-color="#C94DB5"/>
                                                            <stop offset="1" stop-color="#D8A557"/>
                                                        </linearGradient>
                                                        <linearGradient id="paint1_linear_13586_2179" x1="-2.22751"
                                                                        y1="42.7199" x2="51.2913"
                                                                        y2="3.08369" gradientUnits="userSpaceOnUse">
                                                            <stop stop-color="#7058EE"/>
                                                            <stop offset="0.5" stop-color="#C94DB5"/>
                                                            <stop offset="1" stop-color="#D8A557"/>
                                                        </linearGradient>
                                                        <linearGradient id="paint2_linear_13586_2179" x1="-2.22732"
                                                                        y1="42.7199" x2="51.2915"
                                                                        y2="3.0837" gradientUnits="userSpaceOnUse">
                                                            <stop stop-color="#7058EE"/>
                                                            <stop offset="0.5" stop-color="#C94DB5"/>
                                                            <stop offset="1" stop-color="#D8A557"/>
                                                        </linearGradient>
                                                        <linearGradient id="paint3_linear_13586_2179" x1="-2.22732"
                                                                        y1="42.7202" x2="51.2915"
                                                                        y2="3.08398" gradientUnits="userSpaceOnUse">
                                                            <stop stop-color="#7058EE"/>
                                                            <stop offset="0.5" stop-color="#C94DB5"/>
                                                            <stop offset="1" stop-color="#D8A557"/>
                                                        </linearGradient>
                                                        <linearGradient id="paint4_linear_13586_2179" x1="-2.22765"
                                                                        y1="42.7202" x2="51.2911"
                                                                        y2="3.08399" gradientUnits="userSpaceOnUse">
                                                            <stop stop-color="#7058EE"/>
                                                            <stop offset="0.5" stop-color="#C94DB5"/>
                                                            <stop offset="1" stop-color="#D8A557"/>
                                                        </linearGradient>
                                                        <linearGradient id="paint5_linear_13586_2179" x1="-2.22749"
                                                                        y1="42.7202" x2="51.2913"
                                                                        y2="3.08398" gradientUnits="userSpaceOnUse">
                                                            <stop stop-color="#7058EE"/>
                                                            <stop offset="0.5" stop-color="#C94DB5"/>
                                                            <stop offset="1" stop-color="#D8A557"/>
                                                        </linearGradient>
                                                        <linearGradient id="paint6_linear_13586_2179" x1="-2.22739"
                                                                        y1="42.7195" x2="51.2914"
                                                                        y2="3.08332" gradientUnits="userSpaceOnUse">
                                                            <stop stop-color="#7058EE"/>
                                                            <stop offset="0.5" stop-color="#C94DB5"/>
                                                            <stop offset="1" stop-color="#D8A557"/>
                                                        </linearGradient>
                                                        <clipPath id="clip0_13586_2179">
                                                            <rect width="81" height="61" fill="white"
                                                                  transform="translate(0.5 0.5)"/>
                                                        </clipPath>
                                                    </defs>

                                                </svg>
                                            </div>
                                            <div class="sub_menu_text">
                                                FinGoldZ
                                                <!-- <p class="sub_menu_des">FinBankz</p> -->
                                            </div>
                                        </div>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="accordion-item">
                    <h2 class="accordion-header">
                        <button class="accordion-button {{setMenuActive('payment_solutions',request()->segment(1))}}" type="button" data-bs-toggle="collapse"
                                data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                            <span href="javascript:void(0)" class="navbar_gradient">Payment Solutions</span>
                        </button>
                    </h2>
                    <div id="collapseTwo" class="accordion-collapse collapse show__ {{setMenuActive('payment_solutions', request()->segment(1))}}" data-bs-parent="#accordionExample">
                        <div class="accordion-body">
                            <ul>
                                <li class="@if(request()->segment(1) == 'bizsettle') active @endif">
                                    <a href="{{ url('bizsettle') }}" title="BizSettle">
                                        <div class="sub_menu_icon_text">
                                            <div>
                                                <svg class="normal__svg" width="28" height="28" viewBox="0 0 68 62"
                                                     fill="none"
                                                     xmlns="http://www.w3.org/2000/svg">
                                                    <g clip-path="url(#clip0_13586_2165)">
                                                        <path
                                                                d="M66.1933 24.5255C58.5547 0.673014 36.6694 1.17268 36.6694 1.17268C36.6694 1.17268 55.3867 5.75681 60.3059 20.9003C63.8785 31.8983 60.0396 42.0766 57.6735 45.7911L54.3448 42.4623L51.8149 56.6429L66.3846 54.2752C66.3208 54.1999 65.4189 53.2991 62.3213 50.2983C68.9762 40.7394 66.7983 26.7035 66.1933 24.5255Z"
                                                                fill="url(#paint0_linear_13586_2165)"/>
                                                        <path
                                                                d="M1.82348 37.8185C9.46209 61.671 31.3473 61.1714 31.3473 61.1714C31.3473 61.1714 12.63 56.5872 7.71081 41.4438C4.13821 30.4457 7.97716 20.2674 10.3432 16.553L13.672 19.8817L16.2018 5.70117L1.63217 8.06889C1.69594 8.14419 2.59787 9.04498 5.69546 12.0457C-0.95949 21.6047 1.21849 35.6405 1.82348 37.8185Z"
                                                                fill="url(#paint1_linear_13586_2165)"/>
                                                        <path fill-rule="evenodd" clip-rule="evenodd"
                                                              d="M33.8842 5.52539C48.0001 5.52539 59.4433 16.9688 59.4434 31.0847C59.4434 35.3451 58.4005 39.3619 56.5568 42.8942L53.5286 39.8661L51.8524 49.2611C47.2356 53.8254 40.8892 56.6438 33.8842 56.6438C19.7682 56.6437 8.3252 45.2006 8.3252 31.0847C8.32523 26.8053 9.37719 22.7718 11.2361 19.2281L14.488 22.4801L16.2541 12.5791C20.8402 8.20854 27.0489 5.52542 33.8842 5.52539ZM24.7273 16.2211C24.3318 16.2212 23.989 16.3773 23.6989 16.6891C23.4353 17.0008 23.3036 17.3692 23.3036 17.7943C23.3036 18.2195 23.4353 18.5881 23.6989 18.9C23.989 19.1834 24.3318 19.3253 24.7273 19.3253H29.474C31.188 19.3253 32.5461 19.5947 33.5481 20.1332C34.5765 20.6718 35.3412 21.3099 35.8422 22.0469H24.7273C24.3318 22.0469 23.989 22.2027 23.6989 22.5145C23.4353 22.8263 23.3036 23.195 23.3036 23.6201C23.3036 24.0453 23.4353 24.4139 23.6989 24.7257C23.989 25.0091 24.3318 25.1509 24.7273 25.1509H36.7916V25.3209C36.7916 26.3414 36.5805 27.3195 36.1586 28.2549C35.7631 29.1903 35.0116 29.9559 33.9041 30.5513C32.7966 31.1466 31.188 31.4443 29.0784 31.4443H26.1513C25.7031 31.4443 25.3075 31.6285 24.9647 31.9969C24.6483 32.3654 24.4902 32.805 24.4901 33.3153C24.4902 33.5137 24.5164 33.7121 24.5691 33.9104C24.6482 34.1089 24.7802 34.3216 24.9647 34.5484L34.695 45.1366C35.1697 45.6468 35.6708 45.916 36.1982 45.9445C36.7256 45.9728 37.1738 45.8451 37.543 45.5616C37.9385 45.2498 38.1758 44.8671 38.2549 44.4134C38.334 43.9315 38.1496 43.4638 37.7014 43.0102L30.1464 34.9734C32.7833 34.8034 34.8533 34.2507 36.3564 33.3153C37.8858 32.3514 38.9671 31.1608 39.5999 29.7434C40.2328 28.326 40.5493 26.8517 40.5493 25.3209V25.1509H43.0016C43.4499 25.1509 43.8059 25.0091 44.0696 24.7257C44.3333 24.4422 44.4652 24.0737 44.4652 23.6201C44.4652 23.195 44.32 22.8263 44.03 22.5145C43.74 22.2027 43.3971 22.0469 43.0016 22.0469H39.8767C39.6394 21.5366 39.3231 21.0546 38.9276 20.601C38.5321 20.1192 38.0573 19.6938 37.5036 19.3253H43.0016C43.4499 19.3253 43.8059 19.1834 44.0696 18.9C44.3332 18.6165 44.4652 18.2478 44.4652 17.7943C44.4652 17.3692 44.32 17.0008 44.03 16.6891C43.74 16.3773 43.3971 16.2212 43.0016 16.2211H24.7273Z"
                                                              fill="url(#paint2_linear_13586_2165)"/>
                                                    </g>
                                                    <defs>
                                                        <linearGradient id="paint0_linear_13586_2165" x1="0.99759"
                                                                        y1="32.8055" x2="49.063"
                                                                        y2="3.42746" gradientUnits="userSpaceOnUse">
                                                            <stop stop-color="#7058EE"/>
                                                            <stop offset="0.5" stop-color="#C94DB5"/>
                                                            <stop offset="1" stop-color="#D8A557"/>
                                                        </linearGradient>
                                                        <linearGradient id="paint1_linear_13586_2165" x1="0.997557"
                                                                        y1="32.8058" x2="49.063"
                                                                        y2="3.42777" gradientUnits="userSpaceOnUse">
                                                            <stop stop-color="#7058EE"/>
                                                            <stop offset="0.5" stop-color="#C94DB5"/>
                                                            <stop offset="1" stop-color="#D8A557"/>
                                                        </linearGradient>
                                                        <linearGradient id="paint2_linear_13586_2165" x1="0.997473"
                                                                        y1="32.8065" x2="49.0629"
                                                                        y2="3.4284" gradientUnits="userSpaceOnUse">
                                                            <stop stop-color="#7058EE"/>
                                                            <stop offset="0.5" stop-color="#C94DB5"/>
                                                            <stop offset="1" stop-color="#D8A557"/>
                                                        </linearGradient>
                                                        <clipPath id="clip0_13586_2165">
                                                            <rect width="67" height="61" fill="white"
                                                                  transform="translate(0.5 0.5)"/>
                                                        </clipPath>
                                                    </defs>

                                                </svg>
                                            </div>
                                            <div class="sub_menu_text">
                                                BizSettle
                                                <!-- <p class="sub_menu_des">FinBankz</p> -->
                                            </div>
                                        </div>
                                    </a>
                                </li>
                                <li>
                                    <a href="{{ url('smartbbps') }}" title="SmartBBPS">
                                        <div class="sub_menu_icon_text">
                                            <div>
                                                <svg class="normal__svg" width="28" height="28" viewBox="5 -10 42 78"
                                                     fill="none"
                                                     xmlns="http://www.w3.org/2000/svg">
                                                    <g clip-path="url(#clip0_13586_2119)">
                                                        <path fill-rule="evenodd" clip-rule="evenodd"
                                                              d="M1.16895 0.880859H14.6892V25.0918H29.546C36.2538 24.987 50.1567 27.7015 52.1062 39.3982C52.1062 39.6343 52.1357 39.9803 52.1728 40.4161C52.569 45.0606 52.1728 60.7007 29.546 60.7007H1.16895V0.880859ZM29.2936 34.1184H14.914V50.7076C17.5279 50.678 24.1138 50.6366 29.546 50.7076C39.1641 50.0667 39.084 43.5804 39.0652 42.06C39.0645 42.0022 39.0639 41.9516 39.0639 41.9087C39.0639 36.1115 32.5504 34.2997 29.2936 34.1184Z"
                                                              fill="#ECECFF"/>
                                                        <path fill-rule="evenodd" clip-rule="evenodd"
                                                              d="M1.16895 0.880859H14.6892V25.0918H29.546C36.2538 24.987 50.1567 27.7015 52.1062 39.3982C52.1062 39.6343 52.1357 39.9803 52.1728 40.4161C52.569 45.0606 52.1728 60.7007 29.546 60.7007H1.16895V0.880859ZM29.2936 34.1184H14.914V50.7076C17.5279 50.678 24.1138 50.6366 29.546 50.7076C39.1641 50.0667 39.084 43.5804 39.0652 42.06C39.0645 42.0022 39.0639 41.9516 39.0639 41.9087C39.0639 36.1115 32.5504 34.2997 29.2936 34.1184Z"
                                                              fill="url(#paint0_linear_13586_2119)"/>
                                                        <path
                                                                d="M16.7598 10.6482V0.73363H28.5011C42.8776 0.152648 47.5608 7.4137 48.541 10.0276C50.8281 19.3216 46.1449 24.404 44.1845 26.3644C41.026 24.404 36.6695 23.5327 33.7289 23.4238C35.5804 22.4436 36.4517 18.7406 36.6695 17.4336C36.4953 11.7702 31.8052 10.5503 29.482 10.6482H16.7598Z"
                                                                fill="#ECECFF"/>
                                                        <path
                                                                d="M16.7598 10.6482V0.73363H28.5011C42.8776 0.152648 47.5608 7.4137 48.541 10.0276C50.8281 19.3216 46.1449 24.404 44.1845 26.3644C41.026 24.404 36.6695 23.5327 33.7289 23.4238C35.5804 22.4436 36.4517 18.7406 36.6695 17.4336C36.4953 11.7702 31.8052 10.5503 29.482 10.6482H16.7598Z"
                                                                fill="url(#paint1_linear_13586_2119)"/>
                                                    </g>
                                                    <defs>
                                                        <linearGradient id="paint0_linear_13586_2119" x1="1.16895"
                                                                        y1="32.4195" x2="42.8668"
                                                                        y2="12.6428" gradientUnits="userSpaceOnUse">
                                                            <stop stop-color="#7058EE"/>
                                                            <stop offset="0.5" stop-color="#C94DB5"/>
                                                            <stop offset="1" stop-color="#D8A557"/>
                                                        </linearGradient>
                                                        <linearGradient id="paint1_linear_13586_2119" x1="16.7598"
                                                                        y1="14.2313" x2="38.4782"
                                                                        y2="-0.997309" gradientUnits="userSpaceOnUse">
                                                            <stop stop-color="#7058EE"/>
                                                            <stop offset="0.5" stop-color="#C94DB5"/>
                                                            <stop offset="1" stop-color="#D8A557"/>
                                                        </linearGradient>
                                                        <clipPath id="clip0_13586_2119">
                                                            <rect width="52" height="61" fill="white"
                                                                  transform="translate(0.5 0.5)"/>
                                                        </clipPath>
                                                    </defs>

                                                </svg>
                                            </div>
                                            <div class="sub_menu_text">
                                                SmartBBPS
                                                <!-- <p class="sub_menu_des">FinBankz</p> -->
                                            </div>
                                        </div>
                                    </a>
                                </li>

                            </ul>
                        </div>
                    </div>
                </div>
                <div class="accordion-item">
                    <h2 class="accordion-header">
                        <a href="{{ url('employeexpert') }}" title="Employee Xpert">
                            <button class="accordion-button {{setMenuActive('employeexpert',request()->segment(1))}} icon_disable" type="button"
                                    data-bs-toggle="collapse"
                                    data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
                                <span href="javascript:void(0)" class="navbar_gradient">Employee Xpert</span>
                            </button>
                        </a>
                    </h2>
                </div>
                <div class="accordion-item">
                    <h2 class="accordion-header">
                        <a href="{{ url('finlyticz') }}" title="FinlyticZ">
                            <button class="accordion-button  {{setMenuActive('finlyticz',request()->segment(1))}} icon_disable" type="button"
                                    data-bs-toggle="collapse"
                                    data-bs-target="#collapsefour" aria-expanded="false" aria-controls="collapsefour">
                                <span href="javascript:void(0)" class="navbar_gradient"> FinlyticZ</span>
                            </button>
                        </a>
                    </h2>
                </div>
            </div>

            <div class="offcanvas_footer">
                <ul>
                    <li class="@if(request()->segment(1) == 'about-us') active @endif">
                        <a href="{{ url('about-us') }}" title="About Us">
                            About Us
                        </a>
                    </li>
                    <li class="@if(request()->segment(1) == 'contact-us') active @endif">
                        <a href="{{ url('contact-us') }}" title="Contact">
                            Contact
                        </a>
                    </li>
                    <li class="@if(request()->segment(1) == 'privacy-policy') active @endif">
                        <a href="{{ url('privacy-policy') }}" title="Privacy Policy">
                            Privacy Policy
                        </a>
                    </li>
                    <li class="@if(request()->segment(1) == 'terms-and-condition') active @endif">
                        <a href="{{ url('terms-and-condition') }}" title="Terms of Service">
                            Terms of Service
                        </a>
                    </li>
                </ul>
            </div>
        </div>


    </div>
</div>