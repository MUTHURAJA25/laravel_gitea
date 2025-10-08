@extends('layouts.app')

@section('content')

   
    <section
            class="about_us_section">
        <div class="about_us_banner_sec">
            <!-- <div class="row"> -->
            <div class="col-lg-12">
                <!-- <img src="{{ url('assets/images/about.svg') }}" alt=""> -->
                <div class="about_us_banner_img">
                    <!-- <img src="{{ url('assets/images/about.jpg') }}" alt="about_bg" /> -->
                    <video
                            src="{{ url('assets/videos/about_page_video.mp4') }}"
                            autoplay
                            loop
                            muted
                    ></video>
                    <div class="hero-video-mask"></div>
                </div>
                <div class="container">
                <div class="about_us_heading">
                  <h2 class="fade-up">About Us</h2>
                  <h3 class="fade-up">
                    PayVance is where fintech innovation meets intelligent
                    automation.
                  </h3>
                  <p class="fade-up">
                    At PayVance, we are reimagining how businesses manage
                    payments and financial operations through a seamless blend
                    of cloud technology, open APIs, blockchain, AI, and ML. Our
                    platform helps companies of all sizes simplify processes,
                    optimize cash flow, and accelerate growth, all within a
                    secure, scalable ecosystem.
                  </p>
                  <p class="fade-up">
                    Whether you're a fast-scaling startup or a leading
                    enterprise, PayVance offers a future-ready, unified
                    financial <br />infrastructure that integrates effortlessly
                    with your existing systems.
                  </p>
                </div>
              </div>
            </div>
        </div>

        <!-- card section -->

        <div class="container">
            <div class="about_part">
                <div class="row">
                    <div class="col-lg-6">
                        <div class="about_us_images">
                            <img
                                    src="{{ url('assets/images/about_us/our_mission.jpeg') }}"
                                    alt="our mission"
                                    class="mission_img"
                            />
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="about_us_content">
                            <h5 class="fade-up">Our Mission</h5>
                            <p class="fade-up">
                                Our mission is to empower businesses to take full control
                                of their financial operations with smart, secure, and
                                scalable fintech solutions. By harnessing the power of AI,
                                ML, and blockchain, we simplify complex processes, drive
                                transparency, and unlock new possibilities in the
                                ever-evolving digital economy.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="about_part">
                <div class="row fz-reverse">
                    <div class="col-lg-6">
                        <div class="about_us_content">
                            <h5 class="fade-up">Who We Are</h5>
                            <p class="fade-up">
                                PayVance is a global fintech and SaaS leader delivering
                                modular, API-driven platforms across multiple financial
                                domains. We serve clients across industries with
                                intelligent solutions for core banking services (CBS),
                                payment processing, payroll, bill payments, gold loan
                                management, analytics, and revenue optimization, all
                                designed to maximize efficiency and value.
                            </p>
                            <p class="fade-up">
                                We blend financial expertise with the latest in artificial
                                intelligence, machine learning, and distributed ledger
                                technology to deliver secure, data-rich solutions tailored
                                to your business needs.
                            </p>
                        </div>
                    </div>
                    <div class="col-lg-6 about_us_center_col">
                        <div class="about_us_images">
                            <img src="{{ url('assets/images/about_us/who_we_are.png') }}" alt="who we are image"/>
                        </div>
                    </div>
                </div>
            </div>
            <!-- ========what we doooo===== -->
            <div class="about_part what_we_do">
                <div class="what_we_do">
                    <div class="container">
                        <h5>What We Do</h5>
                        <p class="about_sub_heading">
                            Our technology stack is built to empower financial
                            institutions, lending platforms, and enterprise businesses
                            with advanced automation and actionable insights
                        </p>

                        <div class="feature_column">
                            <div class="row">
                                <div class="col-lg-6">
                                    <div class="about_feature_card">
                                        <div class="about_card">
                                            <h2>Core Banking SaaS Solution (CBS)</h2>
                                            <p>
                                                A modular, API-first CBS platform for financial
                                                institutions, including account management, loan
                                                origination, payments, and compliance. Embedded AI
                                                enhances service delivery, and blockchain ensures
                                                transaction integrity.
                                            </p>
                                        </div>
                                        <div class="about_card">
                                            <h2>Payment Processing</h2>
                                            <p>
                                                Accept and manage global payments across multiple
                                                currencies with real-time fraud detection,
                                                blockchain-backed transparency, and open APIs for
                                                easy integration into your systems.
                                            </p>
                                        </div>
                                        <div class="about_card">
                                            <h2>Payroll Management</h2>
                                            <p>
                                                Automate employee payouts with intelligent tax
                                                compliance, flexible scheduling, and ML-powered
                                                analytics for workforce cost optimization.
                                            </p>
                                        </div>
                                        <div class="about_card">
                                            <h2>Bill Payments</h2>
                                            <p>
                                                Provide customers and vendors with multi-channel,
                                                API-enabled payment workflows, including automated
                                                reminders and ledger reconciliation.
                                            </p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="about_feature_card">
                                        <div class="about_card">
                                            <h2>Gold Loan SaaS Solution</h2>
                                            <p>
                                                Manage the full gold loan lifecycle from KYC to
                                                disbursement and repayment powered by AI for risk
                                                scoring and blockchain-based ledgers for enhanced
                                                auditability and compliance.
                                            </p>
                                        </div>
                                        <div class="about_card">
                                            <h2>Revenue Optimization</h2>
                                            <p>
                                                Drive profitability using ML-driven insights to
                                                enhance pricing strategies, reduce churn, and
                                                increase customer lifetime value.
                                            </p>
                                        </div>
                                        <div class="about_card">
                                            <h2>Analytics & Reporting</h2>
                                            <p>
                                                Visualize real-time metrics through customizable
                                                dashboards. Predictive analytics powered by AI
                                                help drive smarter, data-led decision-making.
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- How Its Work Section -->
                @include('layouts.partials.howitworks')
                <div class="our_vision_values">
                    <div class="container">
                        <h5>Our Vision & Values</h5>
                        <p style="text-align: center" class="about_sub_heading">
                            We envision a future where financial systems are
                            intelligent, autonomous, <br/>and deeply connected. To
                            realize this, we remain committed to
                        </p>
                       
                        <div class="our_vision_cards">
                            <div class="row">
                                <div class="col-lg-4">
                                    <div class="vision_card">
                                        <div class="vision_card_img">
                                            <img
                                                    src="{{ url('assets/images/about_us/Customer_Centricity.svg') }}"
                                                    alt=""
                                                    style="height: 58px; width: 58px"
                                            />
                                        </div>
                                        <div class="vision_card_content">
                                            <h2>Customer-Centricity</h2>
                                            <!-- <p>Our solutions are built around real-world business challenges , especially for gold loan providers, financial institutions, and businesses seeking smarter ways to manage payroll, payments, and banking services.</p> -->
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-4">
                                    <div class="vision_card">
                                        <div class="vision_card_img">
                                            <img
                                                    src="{{ url('assets/images/about_us/Technology_Led_Innovation.svg') }}"
                                                    alt=""
                                                    style="height: 58px; width: 58px"
                                            />
                                        </div>
                                        <div class="vision_card_content">
                                            <h2>Technology-Led Innovation</h2>
                                            <!-- <p>We continuously evolve through AI, ML, blockchain, and open API technologies to deliver cutting-edge, adaptable fintech solutions.</p> -->
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-4">
                                    <div class="vision_card">
                                        <div class="vision_card_img">
                                            <img
                                                    src="{{ url('assets/images/about_us/Trust_Integrity_Security.svg') }}"
                                                    alt=""
                                                    style="height: 58px; width: 58px"
                                            />
                                        </div>
                                        <div class="vision_card_content">
                                            <h2>Trust, Integrity & Security</h2>
                                            <!-- <p>Built with end-to-end encryption, blockchain immutability, and AI-enhanced anomaly detection, PayVance protects your data and finances at every step.</p> -->
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="why_choose_payvance">
                    <div class="container">
                        <h5>Why Choose PayVance?</h5>
                        <div class="row">
                            <div class="col-md-6 col-lg-4">
                                <div>
                                    <div class="why_choose_payvance_card">
                                        <img
                                                src="{{ url('assets/images/about_us/why_choose_payvance_2.webp') }}"
                                                alt=""
                                        />
                                        <h2>
                                            Built for Gold Loan Providers & Financial
                                            Institutions
                                        </h2>
                                        <p>
                                            Purpose-built, modular, and scalable no matter your
                                            domain.
                                        </p>
                                    </div>
                                    
                                    
                                </div>
                            </div>
                            <div class="col-md-6 col-lg-4">
                            <div class="why_choose_payvance_card">
                                        <img
                                                src="{{ url('assets/images/about_us/why_choose_payvance_3.webp') }}"
                                                alt="why choose payvance"
                                        />
                                        <h2>API-First Architecture</h2>
                                        <p>
                                            Plug-and-play connectivity with your ERP, CRM, and
                                            financial systems using robust, developer-friendly
                                            APIs.
                                        </p>
                                    </div>
                            </div>
                            <div class="col-md-6 col-lg-4">
                            <div class="why_choose_payvance_card">
                                        <img
                                                src="{{ url('assets/images/about_us/why_choose_payvance_5.webp') }}"
                                                alt="why choose payvance"
                                        />
                                        <h2>Driven by Experts</h2>
                                        <p>
                                            A cross-functional team of fintech innovators, data
                                            scientists, and domain specialists dedicated to your
                                            success.
                                        </p>
                                    </div>
                            </div>
                            <div class="col-md-6 col-lg-4" style="align-items: start">
                                <div>
                                    <div class="why_choose_payvance_card">
                                        <img
                                                src="{{ url('assets/images/about_us/why_choose_payvance_6.webp') }}"
                                                alt="why choose payvance"
                                        />
                                        <h2>Global Presence, Local Expertise</h2>
                                        <p>
                                            Operate confidently with global reach and
                                            compliance-ready solutions tailored for local
                                            markets.
                                        </p>
                                    </div>
                                   
                                    
                                </div>
                            </div>
                            <div class="col-md-6 col-lg-4">
                            <div class="why_choose_payvance_card">
                                        <img
                                                src="{{ url('assets/images/about_us/why_choose_payvance_1.webp') }}"
                                                alt="why choose payvance"
                                        />
                                        <h2>Blockchain-Powered Transparency</h2>
                                        <p>
                                            Ensure traceability and compliance with immutable
                                            transaction records and smart contract workflows.
                                        </p>
                                    </div>
                            </div>
                            <div class="col-md-6 col-lg-4">
                            <div class="why_choose_payvance_card">
                                        <img
                                                src="{{ url('assets/images/about_us/why_choose_payvance_4.webp') }}"
                                                alt="why choose payvance"
                                        />
                                        <h2>AI & ML at the Core</h2>
                                        <p>
                                            Predict trends, detect fraud, and optimize revenues
                                            with systems that learn and adapt continuously.
                                        </p>
                                    </div>
                                </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
  
@endsection
