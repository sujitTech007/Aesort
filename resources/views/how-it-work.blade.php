@php
    $pageTitle = 'How It Works | Smart Energy Solutions';
    $currentPage = 'how-it-works';
@endphp

@include('include.header') <!-- How It Works Page Start -->
<div class="service_detail_page py-5">
	<div class="container"> <!-- Hero Section -->
		<div class="row align-items-center g-4 g-lg-5">
			<div class="col-lg-6">
				<div class="service-hero-content">
					<div class="service-hero-badge mb-3"> <i class="fa-solid fa-chart-line me-2"></i> Energy Intelligence </div>
					<h1 class="mb-2 fs-1 text-anime"> How Aesort Works </h1>
					<p class="service-hero-description mb-4"> Aesort helps commercial and institutional organizations understand how their buildings use energy, identify opportunities for improvement, and make informed energy-management decisions. </p>
					<div class="d-flex flex-wrap align-items-center"> <a href="{{ url('/contact') }}" class="btn btn-success rounded-pill px-4 py-2"> Get Started <i class="fa-solid fa-arrow-right ms-2"></i> </a> </div>
				</div>
			</div> <!-- Image -->
			<div class="col-lg-6">
				<div class="service-hero-image position-relative">
					<figure class="mb-0"> <img src="{{ asset('assets/images/energy-intelligence.webp') }}" alt="Aesort Energy Intelligence" class="w-100"> </figure>
				</div>
			</div>  
		</div> <!-- How It Works Overview -->
		<div class="row my-5">
			<div class="service-whyus mb-5">
				<div class="d-flex align-items-center gap-2 mb-3"> <span class="service-section-icon"> <i class="fa-solid fa-gears"></i> </span> <span class="text-success fw-semibold"> Our Process </span> <span class="service-section-line"></span> </div>
				<div class="row align-items-center g-4">
					<div class="col-lg-7">
						<h2 class="fw-bold mb-3 text-anime"> From Energy Data to <span class="text-success"> Practical Insights </span> </h2>
						<p class="mb-0"> Aesort brings together building, utility, operational, and connected-device information to create a clearer view of energy performance. The process helps teams move from fragmented information to useful insights and informed action. </p>
					</div>
					<div class="col-lg-5">
						<div class="service-stats d-flex justify-content-around text-center">
							<div> <i class="fa-solid fa-building text-success fs-3 mb-2"></i>
								<h4 class="fw-bold mb-1"> Sites </h4> <small> Building Visibility </small>
							</div>
							<div> <i class="fa-solid fa-chart-line text-success fs-3 mb-2"></i>
								<h4 class="fw-bold mb-1"> Data </h4> <small> Energy Insights </small>
							</div>
							<div> <i class="fa-solid fa-lightbulb text-success fs-3 mb-2"></i>
								<h4 class="fw-bold mb-1"> Action </h4> <small> Practical Decisions </small>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div> <!-- Process Steps -->
		<div class="row">
			<div class="service-benefits">
				<div class="service-benefits-title mb-4">
					<div class="d-flex align-items-center gap-2 mb-2"> <span class="service-section-icon"> <i class="fa-solid fa-list-check"></i> </span> <span class="text-success fw-semibold"> How It Works </span> </div>
					<h2 class="text-anime"> A Clear Path to Better Energy Management </h2>
					<p class="text-muted"> Aesort supports a structured process designed to help organizations understand energy performance and identify practical opportunities. </p>
				</div>
				<div class="row g-4"> <!-- Step 1 -->
					<div class="col-lg-4 col-md-6">
						<div class="benefits-item p-4 border rounded-4">
							<div class="icon-box"> <i class="fa-solid fa-building"></i> </div>
							<h3 class="h5 fw-bold"> 01. Understand the Site </h3>
							<p class="mb-0"> Aesort starts by understanding the building, site characteristics, operational needs, available systems, and energy objectives. </p>
						</div>
					</div> <!-- Step 2 -->
					<div class="col-lg-4 col-md-6">
						<div class="benefits-item p-4 border rounded-4">
							<div class="icon-box"> <i class="fa-solid fa-plug"></i> </div>
							<h3 class="h5 fw-bold"> 02. Connect & Collect </h3>
							<p class="mb-0"> Energy and operational data can be collected through connected devices, utility systems, or customer-provided information. </p>
						</div>
					</div> <!-- Step 3 -->
					<div class="col-lg-4 col-md-6">
						<div class="benefits-item p-4 border rounded-4">
							<div class="icon-box"> <i class="fa-solid fa-database"></i> </div>
							<h3 class="h5 fw-bold"> 03. Organize the Data </h3>
							<p class="mb-0"> Available information is organized to create a clearer view of energy consumption, equipment performance, and operational trends. </p>
						</div>
					</div> <!-- Step 4 -->
					<div class="col-lg-4 col-md-6">
						<div class="benefits-item p-4 border rounded-4">
							<div class="icon-box"> <i class="fa-solid fa-magnifying-glass-chart"></i> </div>
							<h3 class="h5 fw-bold"> 04. Analyze Performance </h3>
							<p class="mb-0"> Energy and operational data can be analyzed to identify patterns, unusual consumption, inefficiencies, and areas that may require further attention. </p>
						</div>
					</div> <!-- Step 5 -->
					<div class="col-lg-4 col-md-6">
						<div class="benefits-item p-4 border rounded-4">
							<div class="icon-box"> <i class="fa-solid fa-lightbulb"></i> </div>
							<h3 class="h5 fw-bold"> 05. Identify Opportunities </h3>
							<p class="mb-0"> Aesort helps teams improve energy performance, manage consumption, and make informed operational decisions. </p>
						</div>
					</div> <!-- Step 6 -->
					<div class="col-lg-4 col-md-6">
						<div class="benefits-item p-4 border rounded-4">
							<div class="icon-box"> <i class="fa-solid fa-file-chart-column"></i> </div>
							<h3 class="h5 fw-bold"> 06. Report & Act </h3>
							<p class="mb-0"> Insights can be presented through dashboards, reports, analytics, and recommendations to help teams make informed energy-management decisions. </p>
						</div>
					</div>
				</div>
			</div>
		</div> <!-- Data & Insights Section -->
		<div class="service-features mt-5">
			<div class="row align-items-center"> <!-- Image -->
				<div class="col-md-6">
					<div class="service-feature-image">
						<figure class="image-anime mb-0 rounded-4 overflow-hidden"> <img src="{{ asset('assets/images/data-Insights.webp') }}" class="img-fluid w-100" alt="Energy Data and Analytics"> </figure>
					</div>
				</div> <!-- Content -->
				<div class="col-md-6">
					<div class="service-feature-content">
						<div class="service-hero-badge mb-3"> <i class="fa-solid fa-chart-pie me-2"></i> Data & Insights </div>
						<h2 class="mb-3 text-anime"> Turning Energy Data Into Useful Information </h2>
						<p class="text-muted mb-4"> Energy information is most useful when it can be understood in context. Aesort brings together available data to help organizations review consumption, performance, and operational trends. </p>
						<ul class="list-unstyled mb-0">
							<li class="d-flex align-items-start gap-3 mb-3"> Energy consumption visibility </li>
							<li class="d-flex align-items-start gap-3 mb-3"> Historical and performance trends </li>
							<li class="d-flex align-items-start gap-3 mb-3"> Identification of potential inefficiencies </li>
							<li class="d-flex align-items-start gap-3"> Practical reporting and decision support </li>
						</ul>
					</div>
				</div>
			</div>
			
				</div> <!-- FAQ -->
				<!-- FAQs Section -->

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
                                What does Aesort’s energy management platform do?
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



		</div>

		<!-- >>>>>>> Stashed changes -->
	</div>
</div> <!-- How It Works Page End --> <!-- Footer Ticker -->
<div class="footer-ticker">
	<div class="scrolling-ticker">
		<div class="scrolling-ticker-box">
			<div class="scrolling-content"> <span>Understand Your Energy</span> <span>Monitor Building Performance</span> <span>Turn Data Into Insights</span> <span>Identify Energy Opportunities</span> <span>Make Smarter Energy Decisions</span> </div>
			<div class="scrolling-content"> <span>Understand Your Energy</span> <span>Monitor Building Performance</span> <span>Turn Data Into Insights</span> <span>Identify Energy Opportunities</span> <span>Make Smarter Energy Decisions</span> </div>
		</div>
	</div>
</div>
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