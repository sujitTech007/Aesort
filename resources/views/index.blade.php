@php
    $pageTitle = 'Aesort | Smart Energy Solutions';
    $currentPage = 'home';
@endphp
@include('include.header')

<!-- Hero Layout 2 Section Start -->
<div class="hero parallaxie">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-7">
                <div class="hero-content">
                    <div class="section-title">
                        <h3 class="wow fadeInUp" style="color:white">
                            Welcome to Aesort
                        </h3>

                        <h1 class="text-anime">
                            Make Smarter Decisions With Better Energy Data
                        </h1>
                    </div>

                    <div class="hero-content-body wow fadeInUp" data-wow-delay="0.5s">
                        <p>
                            Aesort analyzes available energy data to identify usage patterns,
                            highlight inefficiencies, and provide actionable insights that help
                            commercial businesses improve energy performance and manage costs.
                        </p>
                    </div>

                    <div class="hero-content-footer wow fadeInUp" data-wow-delay="0.75s">
                        <a href="{{ route('about') }}" class="btn-default btn-border">
                            Know More
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Hero Layout 2 Section End -->

<!-- About Section Start -->
<div class="about-us">
    <div class="container">
        <div class="row align-items-start">
            <div class="col-lg-5">
                <!-- About us Image Start -->
                <div class="about-image">
                    <figure class="reveal image-anime"
                        style="transform: translate(0px, 0px); opacity: 1; visibility: inherit;">
                        <img src="{{ asset('public/assets/images/abouts-thumb.webp') }}" alt="About Us" style="transform: translate(0px, 0px);">
                    </figure>

                </div>
                <!-- About us Image End -->
            </div>

            <div class="col-lg-7">
                <div class="section-title">
                    <h3 class="wow fadeInUp">About Us</h3>

                    <h2 class="text-anime">
                        Transforming the way businesses manage energy
                    </h2>
                </div>

                <div class="about-content wow fadeInUp" data-wow-delay="0.25s">

                    <p>
                        At Aesort Smart Energy Inc., we help building owners, property and
                        facility managers, sustainability leads, and finance teams understand
                        energy usage, identify inefficiencies, and make informed decisions to
                        improve energy performance.
                    </p>

                    <p>
                        Our data-driven platform helps businesses monitor, analyze, and
                        optimize energy usage while supporting cost management and
                        sustainability goals.
                    </p>

                    <ul>
                        <li>Energy Monitoring</li>
                        <li>Dashboard Control</li>
                        <li>Utility Monitoring</li>
                        <li>Energy Performance Reports</li>
                    </ul>

                    <a href="{{ route('about') }}" class="btn-default">
                        More About
                    </a>

                </div>
            </div>
        </div>
    </div>
</div>
<!-- About Section End -->


<!-- Our Services Section Start -->
<div class="our-services">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <!-- Section Title Start -->
                <div class="section-title">
                    <h3 class="wow fadeInUp">Our Services</h3>
                    <h2 class="text-anime"> Smart Energy Solutions for Your Business </h2>
                </div>
                <!-- Section Title End -->
            </div>
        </div>

        <div class="row">
            <div class="col-md-12">
                <!-- Services Slider Start -->
                <div class="services-slider">
                    <div class="swiper">
                        <div class="swiper-wrapper">
                            <!-- Service Slide Start -->
                             @foreach($services as $service)
                            <div class="swiper-slide">
                                <div class="service-item">
                                    <a href="{{ route('service.detail', $service->slug) }}" class="service-box-link"></a>
                                    <div class="service-image">
                                        <figure>
                                            <img src="{{ $service->banner_image ? asset('uploads/service-images/' . $service->banner_image) : asset('assets/images/service-feature-img.jpg') }}" alt="{{ $service->title }}">
                                        </figure>                                       
                                    </div>

                                    <div class="service-content">
                                        <h3>{{ $service->title }}</h3>
                                        <p>{{ Str::words($service->short_description, 12, '...') }}</p>
                                    </div>
                                </div>
                            </div>
                            <!-- Service Slide End -->
                              @endforeach

                            
                        </div>

                        <div class="swiper-pagination"></div>
                    </div>
                </div>
                <!-- Services Slider End -->
            </div>
        </div>
    </div>
</div>
<!-- Our Services Section End -->


<!-- Canadian Building Energy Statistics Start -->
<section class="py-5">
    <div class="container">

        <!-- Section Heading -->
        <div class="text-center mb-4">
            <small class="text-success">Canada's Building Energy Context</small>

            <h2 class="mt-2 mb-3">
                Canadian Building Energy at a Glance
            </h2>

            <p class="text-muted mx-auto" style="max-width: 750px;">
                Canada's commercial and institutional buildings represent a significant
                energy-use sector. In 2024, 583,634 commercial and institutional buildings
                across Canada's provinces occupied approximately 1.1 billion m² and
                consumed 953.8 million GJ of energy.
            </p>
        </div>

        <!-- Statistics -->
        <div class="row g-4 justify-content-center">

            <!-- Stat 1 -->
            <div class="col-12 col-sm-6 col-lg-3">
                <div class="card h-100 border-0 shadow-sm rounded-4 text-center p-4">
                    <div class="mb-3">
                        <i class="fas fa-building text-success fs-2"></i>
                    </div>

                    <h3 class="text-success mb-2">
                        583,634
                    </h3>

                    <p class="text-muted mb-0">
                        Commercial & Institutional Buildings
                    </p>
                </div>
            </div>

            <!-- Stat 2 -->
            <div class="col-12 col-sm-6 col-lg-3">
                <div class="card h-100 border-0 shadow-sm rounded-4 text-center p-4">
                    <div class="mb-3">
                        <i class="fas fa-vector-square text-success fs-2"></i>
                    </div>

                    <h3 class="text-success mb-2">
                        1.1B m²
                    </h3>

                    <p class="text-muted mb-0">
                        Total Floor Area
                    </p>
                </div>
            </div>

            <!-- Stat 3 -->
            <div class="col-12 col-sm-6 col-lg-3">
                <div class="card h-100 border-0 shadow-sm rounded-4 text-center p-4">
                    <div class="mb-3">
                        <i class="fas fa-bolt text-success fs-2"></i>
                    </div>

                    <h3 class="text-success mb-2">
                        953.8M GJ
                    </h3>

                    <p class="text-muted mb-0">
                        Total Energy Consumption
                    </p>
                </div>
            </div>

            <!-- Stat 4 -->
            <div class="col-12 col-sm-6 col-lg-3">
                <div class="card h-100 border-0 shadow-sm rounded-4 text-center p-4">
                    <div class="mb-3">
                        <i class="fas fa-chart-line text-success fs-2"></i>
                    </div>

                    <h3 class="text-success mb-2">
                        1.02 GJ/m²
                    </h3>

                    <p class="text-muted mb-0">
                        Average Energy-Use Intensity
                    </p>
                </div>
            </div>

        </div>

        <!-- Source -->
        <div class="text-center mt-4">
            <p class="small text-muted mb-0">
                Source:
                <a href="https://www150.statcan.gc.ca/n1/daily-quotidien/260813/dq260813a-eng.htm"
                   target="_blank"
                   rel="noopener noreferrer"
                   class="text-success text-decoration-none">
                    Statistics Canada — Survey of Commercial and Institutional Energy Use, 2024
                </a>
            </p>
        </div>

    </div>
</section>
<!-- Canadian Building Energy Statistics End -->

<!-- Our Process Section Start -->
<div class="our-process">
    <div class="container">

        <div class="row">
            <div class="col-md-12">

                <!-- Section Title Start -->
                <div class="section-title">
                    <h3 class="wow fadeInUp">
                        Our Approach
                    </h3>

                    <h2 class="text-anime">
                        How Aesort Works
                    </h2>
                </div>
                <!-- Section Title End -->

            </div>
        </div>

        <div class="row">

            <!-- Step 01 -->
            <div class="col-md-3">
                <div class="step-item step-1 wow fadeInUp" data-wow-delay="0.25s">
                    <div class="step-header">
                        <div class="step-icon">
                            <figure>
                                <img src="{{ asset('public/assets/images/icon-step-1.svg') }}" alt="Monitor">
                            </figure>
                            <span class="step-no">01</span>
                        </div>
                    </div>

                    <div class="step-content">
                        <h3>Monitor</h3>
                        <p>
                            Understand your energy usage through available data and metrics.
                        </p>
                    </div>
                </div>
            </div>

            <!-- Step 02 -->
            <div class="col-md-3">
                <div class="step-item step-2 wow fadeInUp" data-wow-delay="0.5s">
                    <div class="step-header">
                        <div class="step-icon">
                            <figure>
                                <img src="{{ asset('public/assets/images/icon-step-2.svg') }}" alt="Identify">
                            </figure>
                            <span class="step-no">02</span>
                        </div>
                    </div>

                    <div class="step-content">
                        <h3>Identify</h3>
                        <p>
                            Compare performance to identify inefficiencies and opportunities.
                        </p>
                    </div>
                </div>
            </div>

            <!-- Step 03 -->
            <div class="col-md-3">
                <div class="step-item step-3 wow fadeInUp" data-wow-delay="0.75s">
                    <div class="step-header">
                        <div class="step-icon">
                            <figure>
                                <img src="{{ asset('public/assets/images/icon-step-3.svg') }}" alt="Optimize">
                            </figure>
                            <span class="step-no">03</span>
                        </div>
                    </div>

                    <div class="step-content">
                        <h3>Optimize</h3>
                        <p>
                            Apply actionable insights and recommendations to improve efficiency.
                        </p>
                    </div>
                </div>
            </div>

            <!-- Step 04 -->
            <div class="col-md-3">
                <div class="step-item step-4 wow fadeInUp" data-wow-delay="1s">
                    <div class="step-header">
                        <div class="step-icon">
                            <figure>
                                <img src="{{ asset('public/assets/images/whychooseicon3.png') }}" alt="Measure">
                            </figure>
                            <span class="step-no">04</span>
                        </div>
                    </div>

                    <div class="step-content">
                        <h3>Measure</h3>
                        <p>
                            Track results through reporting to verify progress and value.
                        </p>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>
<!-- Our Process Section End -->

<!-- Pricing Layout 2 Start -->
<div class="pricing-layout2" id="subscription">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <!-- Section Title Start -->
                <div class="section-title">
                    <h3 class="wow fadeInUp">Our Pricing</h3>
                    <h2 class="text-anime">Aesort Service Plans</h2>
                </div>
                <!-- Section Title End -->
            </div>
        </div>

        <div class="row">
           <div class="col-lg-4"> <!-- Pricing Item Box Start -->
    <div class="pricing-item2 wow fadeInUp" data-wow-delay="0.25s">
        <div class="package-icon-box"> <img src="{{ asset('public/assets/images/icon-pricing-1.svg') }}" alt="Basic"> </div>
        <div class="price-header">
            <h2>Basic</h2>
            <p class="mb-0"><strong>$399 CAD / month</strong></p>
        </div>
        <div class="price-body">
            <ul>
              <li>Pricing is based on building size, service scope, and applicable requirements.</li>
<li>Contact Aesort for a tailored commercial pricing proposal.</li>
                <li>Includes essential energy monitoring, standard dashboard access, and utility monitoring. Custom quote for spaces over 5,000 sq. ft.</li>
            </ul>
        </div> <!-- <div class="price-buy-button"> <a href="{{ route('contact') }}" class="btn-default">Subscribe</a> </div> -->
    </div> <!-- Pricing Item Box End -->
</div>

<div class="col-lg-4"> <!-- Pricing Item Box Start -->
    <div class="pricing-item2 wow fadeInUp" data-wow-delay="0.5s">
        <div class="package-icon-box"> <img src="{{ asset('public/assets/images/icon-pricing-2.svg') }}" alt="Standard"> </div>
        <div class="price-header">
            <h2>Standard</h2>
            <p class="mb-0"><strong>$599 CAD / month</strong></p>
        </div>
        <div class="price-body">
            <ul>
                <li>Pricing is based on building size, service scope, and applicable requirements.</li>
<li>Contact Aesort for a tailored commercial pricing proposal.</li>
                <li>Includes enhanced energy analytics, performance insights, and detailed reporting. Custom quote for spaces over 5,000 sq. ft.</li>
            </ul>
        </div> <!-- <div class="price-buy-button"> <a href="{{ route('contact') }}" class="btn-default">Subscribe</a> </div> -->
    </div> <!-- Pricing Item Box End -->
</div>

<div class="col-lg-4">
    <!-- Pricing Item Box Start -->
    <div class="pricing-item2 wow fadeInUp" data-wow-delay="0.75s">
        <div class="package-icon-box">
            <img src="{{ asset('public/assets/images/icon-pricing-3.svg') }}" alt="Premium">
        </div>

        <div class="price-header">
            <h2>Premium</h2>

        </div>

        <div class="price-body">
            <ul>
                <li>Custom pricing for buildings over 5,000 sq ft.</li>
                <li>Detailed energy insights covering consumption patterns, cost-saving opportunities, and environmental performance.</li>
                <li>Report-based service for customers requiring detailed analysis and decision-support insights.</li>
            </ul>
        </div>

        <!-- <div class="price-buy-button">
                <a href="{{ route('contact') }}" class="btn-default">Subscribe</a>
            </div>						 -->
    </div>
    <!-- Pricing Item Box End -->
</div>
        </div>
    </div>
</div>
<!-- Pricing Layout 2 End -->


<!-- Our Sklii Section Start -->
<div class="our-skills">
    <div class="container">
        <div class="row">
            <div class="col-lg-6">
                <!-- Section Title Start -->
                <div class="section-title">
                    <h3 class="wow fadeInUp">Energy Performance</h3>
                    <h2 class="text-anime">Understand and Improve Your Energy Performance</h2>
                    <p class="wow fadeInUp" data-wow-delay="0.25s">
                        Gain clearer insight into energy performance, benchmarked against Canadian
                        standards and adjusted for your province's rates and climate.
                    </p>
                </div>
                <!-- Section Title End -->
            </div>

            <div class="col-lg-6">
                <div class="skills-box">
                    <!-- Skill Item Start -->
                    <div class="skillbar">
                        <div class="skill-data">
                            <div class="title">Energy Monitoring</div>
                            <div class="count">Core service</div>
                        </div>
                    </div>
                    <!-- Skill Item End -->

                    <!-- Skill Item Start -->
                    <div class="skillbar">
                        <div class="skill-data">
                            <div class="title">Building Analytics</div>
                            <div class="count">Data insights</div>
                        </div>
                    </div>
                    <!-- Skill Item End -->

                    <!-- Skill Item Start -->
                    <div class="skillbar">
                        <div class="skill-data">
                            <div class="title">Energy Recommendations</div>
                            <div class="count">Actionable guidance</div>
                        </div>
                    </div>
                    <!-- Skill Item End -->
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Our Sklii Section End -->

<!-- Infobar Section Start -->
<div class="infobar">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <div class="cta-box">
                    <div class="row align-items-center">

                        <div class="col-lg-4">
                            <!-- CTA Image Start -->
                            <div class="cta-image">
                                <figure class="image-anime">
                                    <img src="{{ asset('public/assets/images/img-05.jpg') }}" alt="Contact Us">
                                </figure>
                            </div>
                            <!-- CTA Image End -->
                        </div>

                        <div class="col-lg-8">
                            <!-- CTA Content Start -->
                            <div class="cta-content">

                                <h3 class="text-anime">
                                    Have Questions? <span>Contact Us Today</span>
                                </h3>

                                <p class="wow fadeInUp" data-wow-delay="0.25s">
                                    Our team is here to help you explore the right energy solutions
                                    for your business.
                                </p>

                                <a href="{{ route('contact') }}" class="btn-default fw-medium mt-4 px-4 py-2">
                                    Contact Us
                                </a>

                            </div>
                            <!-- CTA Content End -->
                        </div>

                    </div>
                </div>

            </div>
        </div>
    </div>
</div>
<!-- Infobar Section End -->


<!-- Assessment / POC Layout Start -->
<div class="assessment" style="padding-bottom: 80px;">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <div class="section-title mb-4">
                    <h3 class="wow fadeInUp">Get Started</h3>
                    <h2 class="text-anime">Start With an Energy Opportunity Assessment</h2>

                    {{-- <p class="wow fadeInUp" data-wow-delay="0.25s">
                        No permanent hardware required upfront. Start with an assessment, validate
                        results through a controlled pilot, then decide on a full rollout.
                    </p> --}}

                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-4">
                <div class="step-item step-1 wow fadeInUp" data-wow-delay="0.25s">
                    <div class="step-header">
                        <div class="step-icon">
                            <figure><img src="{{ asset('public/assets/images/icon-step-1.svg') }}" alt="Assess"></figure>
                            <span class="step-no">01</span>
                        </div>
                    </div>
                    <div class="step-content">
                        <h3>Assess</h3>
                        <p>We review your available energy data and facility needs to identify opportunities.</p>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="step-item step-2 wow fadeInUp" data-wow-delay="0.5s">
                    <div class="step-header">
                        <div class="step-icon">
                            <figure><img src="{{ asset('public/assets/images/icon-step-2.svg') }}" alt="Pilot"></figure>
                            <span class="step-no">02</span>
                        </div>
                    </div>
                    <div class="step-content">
                        <h3>Pilot</h3>
                        <p>A scoped pilot proves value — no permanent hardware installed.</p>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="step-item step-3 wow fadeInUp" data-wow-delay="0.75s">
                    <div class="step-header">
                        <div class="step-icon">
                            <figure><img src="{{ asset('public/assets/images/icon-step-3.svg') }}" alt="Measure"></figure>
                            <span class="step-no">03</span>
                        </div>
                    </div>
                    <div class="step-content">
                        <h3>Measure</h3>
                        <p>Results are reviewed against agreed success metrics before you decide on next steps.</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-12" style="text-align: center; margin-top: 30px;">
                <a href="{{ route('contact') }}" class="btn-default">Request Your Assessment</a>
            </div>
        </div>
    </div>
</div>
<!-- Assessment / POC Layout End -->



<!-- Why Choose us Section Start -->
<div class="why-choose-us">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <!-- Section Title Start -->
                <div class="section-title">
                    <h3 class="wow fadeInUp">Why Choose Us</h3>
                    <h2 class="text-anime"> Why Choose Aesort Smart Energy</h2>
                </div>
                <!-- Section Title End -->
            </div>
        </div>

        <div class="row">

            <div class="col-lg-3 col-md-6">
                <!-- Why Choose Item Start -->
                <div class="why-choose-item wow fadeInUp" data-wow-delay="0.25s">
                    <div class="why-choose-image">
                        <img src="{{ asset('public/assets/images/whyus-1.jpg') }}" alt="Actionable Energy Insights">
                    </div>

                    <div class="why-choose-content">
                        <div class="why-choose-icon">
                            <img src="{{ asset('public/assets/images/realtime-icon.png') }}" alt="Actionable Energy Insights">
                        </div>

                        <h3>Actionable Energy Insights</h3>
                        <p>
                            Turn energy data into clear insights that help
                            identify consumption patterns, inefficiencies,
                            and opportunities for improvement.
                        </p>
                    </div>
                </div>
                <!-- Why Choose Item End -->
            </div>

            <div class="col-lg-3 col-md-6">
                <!-- Why Choose Item Start -->
                <div class="why-choose-item wow fadeInUp" data-wow-delay="0.5s">
                    <div class="why-choose-image">
                        <img src="{{ asset('public/assets/images/whyus-left-img.jpg') }}" alt="Portfolio Visibility">
                    </div>

                    <div class="why-choose-content">
                        <div class="why-choose-icon">
                            <img src="{{ asset('public/assets/images/tailred-icon.png') }}" alt="Portfolio Visibility">
                        </div>

                        <h3>Portfolio Visibility</h3>
                        <p>Monitor and compare performance across
                            multiple sites from a single view —
                            built for businesses managing more than
                            one building.</p>
                    </div>
                </div>
                <!-- Why Choose Item End -->
            </div>

            <div class="col-lg-3 col-md-6">
                <!-- Why Choose Item Start -->
                <div class="why-choose-item wow fadeInUp" data-wow-delay="0.75s">
                    <div class="why-choose-image">
                        <img src="{{ asset('public/assets/images/whyus-3.jpg') }}" alt="Sustainability Focus">
                    </div>

                    <div class="why-choose-content">
                        <div class="why-choose-icon">
                            <img src="{{ asset('public/assets/images/sustainability-icon.png') }}" alt="Sustainability Focus">
                        </div>

                        <h3>Sustainability Focus</h3>
                        <p>Reduce your carbon footprint and
                            contribute to a greener planet.</p>
                    </div>
                </div>
                <!-- Why Choose Item End -->
            </div>

            <div class="col-lg-3 col-md-6">
                <div class="why-choose-item wow fadeInUp" data-wow-delay="1.0s">
                    <div class="why-choose-image">
                        <img src="{{ asset('public/assets/images/whyus-left-img.jpg') }}" alt="Flexible Integration">
                    </div>

                    <div class="why-choose-content">
                        <div class="why-choose-icon">
                            <img src="{{ asset('public/assets/images/seamless-icon.png') }}" alt="Flexible Integration">
                        </div>

                        <h3>Flexible Integration</h3>

                        <p>
                            Works with compatible systems and devices,
                            based on integration requirements.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Why Choose us Section End -->

<!-- Energy Calculator Section Start -->
<div class="solar-calculator">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <div class="calculator-box wow fadeInUp">
                    <div class="row">
                        <div class="col-lg-5">
                            <div class="section-title">
                                <h3>Energy Calculator</h3>
                                <h2>Estimate Your Energy Savings</h2>
                                <p>Explore potential savings based on your energy usage.</p>
                            </div>
                        </div>

                        <div class="col-lg-7">
                            <div class="solar-form">
                                <form id="solarForm" novalidate>
                                    <div class="row">

                                        <div class="form-group col-md-6 mb-3">
                                            <select name="category" class="form-control" required>
                                                <option value="">Select Category</option>
                                                <option value="Commercial">Commercial</option>
                                            </select>
                                        </div>

                                        <div class="form-group col-md-6 mb-3">
                                            <input type="text" name="name" class="form-control" placeholder="Full Name">
                                        </div>

                                        <div class="form-group col-md-6 mb-3">
                                            <input type="email" name="email" class="form-control"
                                                placeholder="Email Address">
                                        </div>

                                        <div class="form-group col-md-6 mb-3">
                                            <input type="tel" name="phone" class="form-control"
                                                placeholder="Phone Number" inputmode="numeric" pattern="[0-9]{10,12}"
                                                maxlength="12" minlength="10">
                                        </div>

                                        <div class="form-group col-md-6 mb-3">
                                            <input type="number" name="bill" class="form-control"
                                                placeholder="Average Monthly Energy Bill (CAD)" min="1" max="1000000" step="0.01"
                                                required>
                                        </div>

                                        <div class="form-group col-md-6 mb-3">
                                            <input type="number" name="capacity" class="form-control"
                                                placeholder="Commercial Building Area (sq ft)" min="1" max="1000000" step="1"
                                                required>
                                        </div>

                                        <div class="col-md-12">
                                            <button type="submit" class="btn-default w-100">
                                                Calculate Savings
                                            </button>
                                        </div>

                                        <div class="col-md-12 mt-3">
                                            <div id="calculatorResult" class="alert alert-success d-none" aria-live="polite"></div>
                                        </div>

                                        <div class="col-md-12">
                                            <small class="text-muted">Illustrative range only. Actual savings depend on building data and are assessed during a pilot.</small>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    const calculatorForm = document.getElementById('solarForm');
    calculatorForm.addEventListener('submit', function(e) {
        e.preventDefault();
        const resultBox = document.getElementById('calculatorResult');

        if (!calculatorForm.checkValidity()) {
            resultBox.textContent = 'Please complete the required fields with valid values. Monthly bill and building area must each be between 1 and 1,000,000.';
            resultBox.classList.remove('d-none', 'alert-success');
            resultBox.classList.add('alert-danger');
            return;
        }

        const bill = parseFloat(document.querySelector('[name="bill"]').value);
        const capacity = parseFloat(document.querySelector('[name="capacity"]').value);

        if (!Number.isFinite(bill) || bill < 1 || bill > 1000000 ||
            !Number.isFinite(capacity) || capacity < 1 || capacity > 1000000) {
            resultBox.textContent = 'Monthly bill and building area must each be between 1 and 1,000,000.';
            resultBox.classList.remove('d-none', 'alert-success');
            resultBox.classList.add('alert-danger');
            return;
        }

        const monthlySavingsLow = bill * 0.05;
        const monthlySavingsHigh = bill * 0.15;

        const formatCAD = (amount) => {
            return new Intl.NumberFormat('en-CA', {
                style: 'currency',
                currency: 'CAD',
                maximumFractionDigits: 0
            }).format(amount);
        };

        const resultHTML = `
            <strong>Estimated Energy Savings</strong><br>
            Estimated Monthly Savings Range: ${formatCAD(monthlySavingsLow)} – ${formatCAD(monthlySavingsHigh)}<br>
            Estimated Annual Savings Range: ${formatCAD(monthlySavingsLow * 12)} – ${formatCAD(monthlySavingsHigh * 12)}
        `;

        resultBox.innerHTML = resultHTML;
        resultBox.classList.remove('d-none', 'alert-danger');
        resultBox.classList.add('alert-success');
    });
</script>
<!-- Energy Calculator Section End -->

<!-- Latest News Section Start -->
<div class="latest-news">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <!-- Section Title Start -->
                <div class="section-title">
                    <h3 class="wow fadeInUp">Insights & Updates</h3>
                    <h2 class="text-anime">Stay Ahead in Smart Energy Management</h2>
                </div>
                <!-- Section Title End -->
            </div>
        </div>

        <div class="row">
            

             @foreach($blogs as $blog)
            <div class="col-lg-4 col-md-6">

                <!-- Blog Item Start -->

                <div class="blog-item wow fadeInUp" data-wow-delay="0.25s">

                    <div class="post-featured-image">

                        <figure class="image-anime">

                            <img src="{{ $blog->image ? asset('uploads/blog-images/' . $blog->image) : asset('assets/images/post-1.jpg') }}" alt="{{ $blog->title }}">

                        </figure>

                    </div>



                    <div class="post-item-body">

                        <h2><a href="{{ route('blog.detail', $blog->id ) }}">{{ $blog->title }}</a></h2>

                        <div class="post-meta">

                            <ul>

                                <li><a href="{{ route('blog.detail', $blog->id ) }}"><i class="fa-regular fa-calendar-days"></i> {{ $blog->created_at->format('d M Y') }}</a></li>

                                <li><a href="{{ route('blog.detail', $blog->id ) }}"><i class="fa-solid fa-tag"></i>Energy Management</a></li>

                            </ul>

                        </div>



                        <div class="btn-readmore">

                            <a href="{{ route('blog.detail', $blog->id ) }}" class="btn-default">Read More</a>

                        </div>

                    </div>

                </div>

                <!-- Blog Item End -->

            </div>
            @endforeach
        </div>
    </div>
</div>





<!-- FAQs Section -->

<div class="faq-box">
    <div class="container">
        <div class="row">

            <div class="text-center mb-4 mb-lg-5">
                <div class="service-hero-badge mb-3">
                    <i class="fa-solid fa-leaf me-2"></i>FAQs
                </div>					

                <h2 class="text-anime mb-2">
                    Frequently Asked Questions
                </h2>

                <p class="text-muted mb-0">
                    Find answers to common questions about renewable energy,
                    energy efficiency, and sustainable solutions.
                </p>
            </div>
            
        </div>

            <div class="faq-accordion">
                <div class="accordion" id="faq_accordion">

                    <!-- FAQ 1 -->
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="heading1">
                            <button
                                class="accordion-button"
                                type="button"
                                data-bs-toggle="collapse"
                                data-bs-target="#collapse1"
                                aria-expanded="true"
                                aria-controls="collapse1">
                                <span class="faq-number">01</span>
                                What does Aesort energy management platform do?
                            </button>
                        </h2>

                        <div id="collapse1"
                            class="accordion-collapse collapse show"
                            aria-labelledby="heading1"
                            data-bs-parent="#faq_accordion">

                            <div class="accordion-body">
                                Aesort helps businesses monitor, analyze, and optimize their energy
                                consumption using available energy data, advanced analytics, and
                                actionable insights. The platform helps identify inefficiencies and
                                opportunities to improve energy performance.
                            </div>
                        </div>
                    </div>


                    <!-- FAQ 2 -->
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="heading2">
                            <button
                                class="accordion-button collapsed"
                                type="button"
                                data-bs-toggle="collapse"
                                data-bs-target="#collapse2"
                                aria-expanded="false"
                                aria-controls="collapse2">
                                <span class="faq-number">02</span>
                                How does Aesort identify energy-saving opportunities?
                            </button>
                        </h2>

                        <div id="collapse2"
                            class="accordion-collapse collapse"
                            aria-labelledby="heading2"
                            data-bs-parent="#faq_accordion">

                            <div class="accordion-body">
                                Aesort analyzes available and historical energy data to identify
                                consumption patterns, inefficiencies, and unusual usage. The platform
                                then provides insights and recommendations to help businesses make
                                informed energy-management decisions.
                            </div>
                        </div>
                    </div>


                    <!-- FAQ 3 -->
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="heading3">
                            <button
                                class="accordion-button collapsed"
                                type="button"
                                data-bs-toggle="collapse"
                                data-bs-target="#collapse3"
                                aria-expanded="false"
                                aria-controls="collapse3">
                                <span class="faq-number">03</span>
                                What utilities can Aesort monitor?
                            </button>
                        </h2>

                        <div id="collapse3"
                            class="accordion-collapse collapse"
                            aria-labelledby="heading3"
                            data-bs-parent="#faq_accordion">

                            <div class="accordion-body">
                                Aesort provides a holistic view of resource consumption, including
                                electricity, gas, and water. This gives businesses greater visibility
                                into their overall resource usage and efficiency.
                            </div>
                        </div>
                    </div>


                    <!-- FAQ 4 -->
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="heading4">
                            <button
                                class="accordion-button collapsed"
                                type="button"
                                data-bs-toggle="collapse"
                                data-bs-target="#collapse4"
                                aria-expanded="false"
                                aria-controls="collapse4">
                                <span class="faq-number">04</span>
                                Is Aesort suitable for different types of commercial businesses?
                            </button>
                        </h2>

                        <div id="collapse4"
                            class="accordion-collapse collapse"
                            aria-labelledby="heading4"
                            data-bs-parent="#faq_accordion">

                            <div class="accordion-body">
                                Yes. Aesort is designed to support a range of commercial sectors,
                                including hospitality, retail, offices, educational institutions,
                                recreational facilities, and warehouses. Solutions can be adapted to
                                the specific requirements of each business.
                            </div>
                        </div>
                    </div>


                    <!-- FAQ 5 -->
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="heading5">
                            <button
                                class="accordion-button collapsed"
                                type="button"
                                data-bs-toggle="collapse"
                                data-bs-target="#collapse5"
                                aria-expanded="false"
                                aria-controls="collapse5">
                                <span class="faq-number">05</span>
                                Can Aesort integrate with existing building systems?
                            </button>
                        </h2>

                        <div id="collapse5"
                            class="accordion-collapse collapse"
                            aria-labelledby="heading5"
                            data-bs-parent="#faq_accordion">

                            <div class="accordion-body">
                                Yes. Aesort is designed to integrate with existing infrastructure,
                                including building management systems, energy management systems,
                                IoT devices, and other compatible technologies.
                            </div>
                        </div>
                    </div>


                    <!-- FAQ 6 -->
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="heading6">
                            <button
                                class="accordion-button collapsed"
                                type="button"
                                data-bs-toggle="collapse"
                                data-bs-target="#collapse6"
                                aria-expanded="false"
                                aria-controls="collapse6">
                                <span class="faq-number">06</span>
                                What insights can businesses access through Aesort?
                            </button>
                        </h2>

                        <div id="collapse6"
                            class="accordion-collapse collapse"
                            aria-labelledby="heading6"
                            data-bs-parent="#faq_accordion">

                            <div class="accordion-body">
                                Businesses can access energy usage data, historical usage patterns,
                                reporting and analytics, and actionable recommendations. These insights
                                help teams understand performance, identify areas for improvement, and
                                make more informed energy decisions.
                            </div>
                        </div>
                    </div>

                </div>
            </div>



    </div>
</div>








<!-- Latest News Section End -->

<!-- Footer Ticker Start -->
<div class="footer-ticker">
    <div class="scrolling-ticker">
        <div class="scrolling-ticker-box">
            <div class="scrolling-content">
                <span>Optimize Your Energy Usage</span>
                <span>Maximize Industrial Savings</span>
                <span>Powering a Greener Future</span>
                <span>Smart Energy, Smart Industry</span>
                <span>Reliable Energy Monitoring</span>

            </div>

            <div class="scrolling-content">
                <span>Optimize Your Energy Usage</span>
                <span>Maximize Industrial Savings</span>
                <span>Powering a Greener Future</span>
                <span>Smart Energy, Smart Industry</span>
                <span>Reliable Energy Monitoring</span>

            </div>
        </div>
    </div>
</div>




<!-- Cookie Section -->








<script>
    const faqs = document.querySelectorAll(".faq-item");

    faqs.forEach((faq) => {
        faq.querySelector(".faq-question").addEventListener("click", () => {
            faqs.forEach((item) => {
                if (item !== faq) item.classList.remove("active");
            });
            faq.classList.toggle("active");
        });
    });
</script>

<script>
    const phoneInput = document.querySelector('[name="phone"]');

    phoneInput.addEventListener('input', function() {

        this.value = this.value.replace(/\D/g, '');

        if (this.value.length > 12) {
            this.value = this.value.slice(0, 12);
        }
    });
</script>

@include('include.footer')