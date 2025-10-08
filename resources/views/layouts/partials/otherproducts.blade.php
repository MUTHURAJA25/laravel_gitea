<!-- Other Products Section -->
<section id="other_products_sec">
    <div class="container">

        <div class="section_top_img common_fade_up">
            <img src="{{ url('assets/images/product/section_top_images/product_top_img.svg') }}">
        </div>
        <div class="section_title">
            <h2 class="title content__section common_fade_up" style="width: 280px;">
                <p class="content__text">Other products</p>
            </h2>
            <h3 class="sub_title common_fade_up">Our wide range of products</h3>
        </div>
        <div class="product_content">
            <ul class="other_products_items">
                <li></li>
                <li class="{{ request()->segment(1) == 'smartbbps' ? 'other_products_item active' : 'other_products_item ' }}">
                    <a href="{{ url('smartbbps') }}">
                        <span></span>
                        <span></span>
                        <span></span>
                        <div class="product_img">
                            <img src="{{ url('assets/images/product/other_products/BBPS.svg') }}" alt="SmartBBPS"/>
                        </div>
                        <div class="text">
                            <div class="text_bg">SmartBBPS</div>
                        </div>
                    </a>
                </li>
                <li></li>
              <li class="{{ request()->segment(1) == 'finbankz' ? 'other_products_item active' : 'other_products_item ' }}">
                    <a href="{{ url('finbankz') }}">
                        <span></span>
                        <span></span>
                        <span></span>
                        <div class="product_img">
                            <img src="{{ url('assets/images/product/other_products/FinBankZ.svg') }}" alt="FinBankZ"/>
                        </div>
                        <div class="text">
                            <div class="text_bg">FinBankZ</div>
                        </div>
                    </a>
                </li>
                <li></li>
                  <li class="{{ request()->segment(1) == 'finlyticz' ? 'other_products_item active' : 'other_products_item ' }}">
                    <a href="{{ url('finlyticz') }}">
                        <span></span>
                        <span></span>
                        <span></span>
                        <div class="product_img">
                            <img src="{{ url('assets/images/product/other_products/FinlyticZ.svg') }}" alt="FinlyticZ"/>
                        </div>
                        <div class="text">
                            <div class="text_bg">FinlyticZ</div>
                        </div>
                    </a>
                </li>
                <li></li>
                  <li class="{{ request()->segment(1) == 'bizsettle' ? 'other_products_item active' : 'other_products_item ' }}">
                    <a href="{{ url('bizsettle') }}">
                        <span></span>
                        <span></span>
                        <span></span>
                        <div class="product_img">
                            <img src="{{ url('assets/images/product/other_products/BizSettle.svg') }}" alt="BizSettle"/>
                        </div>
                        <div class="text">
                            <div class="text_bg">BizSettle</div>
                        </div>
                    </a>
                </li>
                <li></li>
                <li class="{{ request()->segment(1) == 'signsuretm' ? 'other_products_item active' : 'other_products_item ' }}">
                    <a href="{{ url('signsuretm') }}">
                        <span></span>
                        <span></span>
                        <span></span>
                        <div class="product_img">
                            <img src="{{ url('assets/images/product/other_products/SignSure.svg') }}" alt="SignSureTM"/>
                        </div>
                        <div class="text">
                            <div class="text_bg">SignSure<sup>TM</sup></div>
                        </div>
                    </a>
                </li>
                <li class="{{ request()->segment(1) == 'chequemitra' ? 'other_products_item active' : 'other_products_item ' }}">
                    <a href="{{ url('chequemitra') }}">
                        <span></span>
                        <span></span>
                        <span></span>
                        <div class="product_img">
                            <img src="{{ url('assets/images/product/other_products/ChequeMitra.svg') }}" alt="ChequeMitra"/>
                        </div>
                        <div class="text">
                            <div class="text_bg">ChequeMitra</div>
                        </div>
                    </a>
                </li>
                 <li class="{{ request()->segment(1) == 'autodebitx' ? 'other_products_item active' : 'other_products_item ' }}">
                    <a href="{{ url('autodebitx') }}">
                        <span></span>
                        <span></span>
                        <span></span>
                        <div class="product_img">
                            <img src="{{ url('assets/images/product/other_products/AutoDebitX.svg') }}" alt="AutoDebitX"/>
                        </div>
                        <div class="text">
                            <div class="text_bg">AutoDebitX</div>
                        </div>
                    </a>
                </li>
                <li></li>
                <li class="{{ request()->segment(1) == 'employeexpert' ? 'other_products_item active' : 'other_products_item ' }}">
                    <a href="{{ url('employeexpert') }}">
                        <span></span>
                        <span></span>
                        <span></span>
                        <div class="product_img">
                            <img src="{{ url('assets/images/product/other_products/EmployeeXpert.svg') }}" alt="EmployeeXpert"/>
                        </div>
                        <div class="text">
                            <div class="text_bg">EmployeeXpert</div>
                        </div>
                    </a>
                </li>
                <li></li>
                <li></li>
                 <li class="{{ request()->segment(1) == 'saralkyc' ? 'other_products_item active' : 'other_products_item ' }}">
                    <a href="{{ url('saralkyc') }}">
                        <span></span>
                        <span></span>
                        <span></span>
                        <div class="product_img">
                            <img src="{{ url('assets/images/product/other_products/SaralKYC.svg') }}" alt="SaralKYC"/>
                        </div>
                        <div class="text">
                            <div class="text_bg">SaralKYC</div>
                        </div>
                    </a>
                </li>
                <li></li>
                <li class="{{ request()->segment(1) == 'finacctz' ? 'other_products_item active' : 'other_products_item ' }}">
                    <a href="{{ url('finacctz') }}">
                        <span></span>
                        <span></span>
                        <span></span>
                        <div class="product_img">
                            <img src="{{ url('assets/images/product/other_products/FinAcctZ.svg') }}" alt="FinAcctZ"/>
                        </div>
                        <div class="text">
                            <div class="text_bg">FinAcctZ</div>
                        </div>
                    </a>
                </li>
                <li class="{{ request()->segment(1) == 'fingoldz' ? 'other_products_item active' : 'other_products_item ' }}">
                    <a href="{{ url('fingoldz') }}">
                        <span></span>
                        <span></span>
                        <span></span>
                        <div class="product_img">
                            <img src="{{ url('assets/images/product/other_products/FinGoldZ.svg') }}" alt="FinGoldZ"/>
                        </div>
                        <div class="text">
                            <div class="text_bg">FinGoldZ</div>
                        </div>
                    </a>
                </li>
                <li></li>
            </ul>
            <svg class="grid-line" width="1188" height="539" viewBox="0 0 1188 539" fill="none"
                 xmlns="http://www.w3.org/2000/svg">
                <path
                        d="M138.749 64.9111H267.634V0.958008H268.708V64.9111H397.595V0.976562H398.669V64.9111H527.555V0.996094H528.63V64.9111H657.516V1.01465H658.59V64.9111H787.477V1.0332H788.551V64.9111H917.438V1.05273H918.513V64.9111H1047.4V1.07031H1048.47V64.9111H1187.73V65.9863L1048.47 65.9854V194.909H1187.73V195.984H1048.47V324.908H1187.73V325.982H1048.47V454.906H1187.1V455.98H1048.47V538.253H1047.4V455.98H918.513V538.234H917.438V455.98H788.551V538.216H787.477V455.98H658.59V538.196H657.516V455.98H528.63V538.179H527.555V455.98H398.669V538.159H397.595V455.98H268.708V538.141H267.634V455.98H138.749V538.122H137.673V455.98H0.269043V454.906H137.673V325.982H0.900879V324.908H137.673V195.984H0.900879V194.909H137.673V65.9854H0.900879V64.9111H137.673V0.939453H138.749V64.9111ZM138.749 454.906H267.634V325.982H138.749V454.906ZM268.708 454.906H397.595V325.982H268.708V454.906ZM398.669 454.906H527.555V325.982H398.669V454.906ZM528.63 454.906H657.516V325.982H528.63V454.906ZM658.59 454.906H787.477V325.982H658.59V454.906ZM788.551 454.906H917.438V325.982H788.551V454.906ZM918.513 454.906H1047.4V325.982H918.513V454.906ZM138.749 324.908H267.634V195.984H138.749V324.908ZM268.708 324.908H397.595V195.984H268.708V324.908ZM398.669 324.908H527.555V195.984H398.669V324.908ZM528.63 324.908H657.516V195.984H528.63V324.908ZM658.59 324.908H787.477V195.984H658.59V324.908ZM788.551 324.908H917.438V195.984H788.551V324.908ZM918.513 324.908H1047.4V195.984H918.513V324.908ZM138.749 194.909H267.634V65.9854H138.749V194.909ZM268.708 194.909H397.595V65.9854H268.708V194.909ZM398.669 194.909H527.555V65.9854H398.669V194.909ZM528.63 194.909H657.516V65.9854H528.63V194.909ZM658.59 194.909H787.477V65.9854H658.59V194.909ZM788.551 194.909H917.438V65.9854H788.551V194.909ZM918.513 194.909H1047.4V65.9854H918.513V194.909Z"
                        fill="url(#paint0_radial_13054_3433)"/>
                <defs>
                    <radialGradient id="paint0_radial_13054_3433" cx="0" cy="0" r="1" gradientUnits="userSpaceOnUse"
                                    gradientTransform="translate(629.464 252.907) rotate(79.4596) scale(243.788 706.505)">
                        <stop stop-color="#333333"/>
                        <stop offset="1"/>
                    </radialGradient>
                </defs>
            </svg>
        </div>
    </div>
</section>
