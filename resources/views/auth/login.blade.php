@php

$pageTitle = $pageTitle ?? 'Login – Aesort';

$currentPage = $currentPage ?? 'login';

@endphp

@include('include.header')

<div class="why-chooseus-layout2 user_login_page">

    <div class="container">

        <div class="row no-gap row-equal-height">

            <div class="col-lg-6 d-none d-md-block">

                <div class="position-relative d-flex align-items-center overflow-hidden" style="/* background: linear-gradient(90deg, rgba(0,45,75,.85), rgba(0,55,85,.35)), url('assets/images/city-building.jpg') center/cover no-repeat; */">

                    <div class="position-relative text-white p-4 p-md-5 w-100">

                        <!-- Logo -->
                        <div class="d-flex align-items-center gap-2 mb-5">
                            <img src="{{ asset('assets/images/logo1.png') }}" alt="Aesort Logo" class="img-fluid" style="width: 130px;filter: brightness(30);">

                        </div>

                        <!-- Heading -->
                        <div class="mb-5">
                            <h1 class="fw-bold mb-3 text-white">
                                Powering 
                                Smart Buildings
                            </h1>

                            <p class="fs-6 mb-0">
                                Intelligent energy management<br>
                                for a more efficient and sustainable world.
                            </p>
                        </div>

                        <!-- Features -->
                        <div class="row g-0 text-center text-white">

                            <div class="col-4 border-end border-white border-opacity-50 px-2">
                                <i class="fa-solid fa-chart-line fs-2 text-white mb-3"></i>
                                <p class="small fw-semibold mb-0">
                                    Optimize<br>Energy Usage
                                </p>
                            </div>

                            <div class="col-4 border-end border-white border-opacity-50 px-2">
                                <i class="fa-solid fa-leaf fs-2 text-white mb-3"></i>
                                <p class="small fw-semibold mb-0">
                                    Reduce<br>Carbon Footprint
                                </p>
                            </div>

                            <div class="col-4 px-2">
                                <i class="fa-solid fa-building fs-2 text-white mb-3"></i>
                                <p class="small fw-semibold mb-0">
                                    Enhance<br>Building Performance
                                </p>
                            </div>

                        </div>

                    </div>
                </div>

            </div>

            <div class="col-lg-6">

                <!-- Login Form Box Start -->
                <div class="login_Form">

                    <div class="contact-form-box">

                        <!-- Section Title Start -->

                        <div class="section-title mb-3">

                            <h2 class="text-anime wow fadeInUp">Welcome Back to Aesort</h2>
                            <p class="fs-12 mb-0">Access Your Smart Energy Dashboard</p>

                        </div>

                        <!-- Section Title End -->



                        <!-- Login Form start -->

                        <div class="contact-form wow" style="max-width: 590px;">

                            @if(session('status'))

                            <div class="alert alert-success">{{ session('status') }}</div>

                            @endif

                            <form id="loginForm" action="{{ route('login.perform') }}" method="POST" data-toggle="validator">

                                @csrf

                                <div class="row">



                                    <!-- Email / Username -->

                                    <div class="form-group col-md-12 mb-4">
                                        <div class="signup-phone-wrapper bg-white rounded-3">

                                                <!-- Hidden Country Code -->
                                                <input
                                                    type="hidden"
                                                    name="phone_code"
                                                    id="signup_phone_code"
                                                    value="+1"
                                                >

                                                <!-- Phone Number -->
                                                <input
                                                    type="tel"
                                                    name="phone"
                                                    class="form-control bg-white border-0 @error('phone') is-invalid @enderror"
                                                    id="signup_phone"
                                                    placeholder="Phone Number"
                                                    value="{{ old('phone') }}"
                                                    required
                                                    minlength="10"
                                                    maxlength="12"
                                                    pattern="[1-9][0-9]{9,11}"
                                                    inputmode="numeric"
                                                    autocomplete="tel-national"
                                                >

                                            </div>

                                            <!-- Phone Error -->
                                            <small id="signup-phone-error" class="text-danger mt-1 d-block" hidden></small>

                                            @error('phone_code')
                                                <small class="text-danger">{{ $message }}</small>
                                            @enderror

                                            @error('phone')
                                                <small class="text-danger">{{ $message }}</small>
                                            @enderror

                                    </div>



                                    <!-- Password with Eye Icon -->

                                    <div class="form-group col-md-12 mb-4" style="position: relative;">

                                        <input type="password" name="password" class="form-control border-0 bg-white" id="password" placeholder="Password" autocomplete="current-password" required>

                                        <span toggle="#password" class="fa fa-eye field-icon toggle-password"

                                            style="position:absolute; right:25px; top:50%; transform:translateY(-50%); cursor:pointer;"></span>

                                        <div class="help-block with-errors"></div>

                                        @error('password')

                                        <div class="text-danger mt-1 fs-12">{{ $message }}</div>

                                        @enderror

                                    </div>



                                    <!-- Remember Me + Forgot Password -->

                                    <div class="form-group col-md-12 d-flex justify-content-between align-items-center mb-4">

                                        <div class="form-check">

                                            <input class="form-check-input" type="checkbox" id="rememberMe" name="remember" value="1" {{ old('remember') ? 'checked' : '' }}>

                                            <label class="form-check-label fs-14" for="rememberMe">Remember Me</label>

                                        </div>

                                        <a class="fs-14" href="{{ route('password.request') }}">Forgot Password?</a>

                                    </div>



                                    <!-- Login Button -->

                                    <div class="col-md-12 text-center mb-3">

                                        <button type="submit" id="login-submit" class="btn-default w-100">Login</button>


                                    </div>
                                    <div class="col-md-12 text-center mb-3">
                                        <a href="{{ route('login.google') }}" class="btn py-14 d-flex align-items-center justify-content-center gap-2 w-100 rounded-5 bg-white">
                                            <img src="https://developers.google.com/identity/images/g-logo.png"
                                                alt="Google Logo" style="width:20px; height:20px;">
                                            <span>Login with Google</span>
                                        </a>
                                    </div>



                                    <!-- Signup Link -->

                                    <div class="col-md-12 text-center">

                                        <p class="fs-14">Don't have an account? <a href="{{ route('signup') }}">Sign Up</a></p>

                                    </div>



                                </div>

                            </form>
                        </div>

                    </div>

                    <!-- Login Form end -->

                </div>

                <!-- Login Form Box End -->

            </div>




            <script>
                // Toggle show/hide password

                document.addEventListener("DOMContentLoaded", function() {

                    const togglePassword = document.querySelector(".toggle-password");

                    const password = document.querySelector("#password");



                    togglePassword.addEventListener("click", function() {

                        const type = password.getAttribute("type") === "password" ? "text" : "password";

                        password.setAttribute("type", type);

                        this.classList.toggle("fa-eye-slash");

                    });

                });
            </script>





        </div>

    </div>

</div>

<link rel="stylesheet" href="{{ asset('assets/css/intlTelInput.css') }}">
<script src="{{ asset('assets/js/intlTelInput.min.js') }}"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const phoneInput = document.querySelector('#signup_phone');
    const countryCodeInput = document.querySelector('#signup_phone_code');
    const phoneError = document.querySelector('#signup-phone-error');

    if (!phoneInput || !countryCodeInput || !phoneError) return;

    if (typeof window.intlTelInput !== 'function') {
        phoneError.textContent = 'Country selector could not be loaded. Please refresh the page.';
        phoneError.hidden = false;
        return;
    }

    // Initialize Country Selector
    const iti = window.intlTelInput(phoneInput, {
        initialCountry: "ca",
        preferredCountries: ["ca", "us", "in"],
        separateDialCode: true,
        nationalMode: true,
        utilsScript: "https://cdn.jsdelivr.net/npm/intl-tel-input@25.3.0/build/js/utils.js"
    });

    // Update Country Dial Code
    function updateCountryCode() {

        const countryData = iti.getSelectedCountryData();

        countryCodeInput.value = countryData.dialCode
            ? '+' + countryData.dialCode
            : '';
    }

    updateCountryCode();

    // Update code when country changes
    phoneInput.addEventListener('countrychange', function () {
        updateCountryCode();
    });

    // Allow only 10 to 12 numeric digits
    phoneInput.addEventListener('input', function () {

        this.value = this.value.replace(/[^0-9]/g, '').replace(/^0+/, '').slice(0, 12);

        this.classList.remove('is-invalid');
        phoneError.hidden = true;
    });

    // Prevent alphabets, special characters and Enter key
    phoneInput.addEventListener('keydown', function (e) {

        const allowedKeys = [
            'Backspace',
            'Delete',
            'Tab',
            'ArrowLeft',
            'ArrowRight',
            'Home',
            'End'
        ];

        if (e.key === 'Enter') {
            e.preventDefault();
            return;
        }

        if (
            !allowedKeys.includes(e.key) &&
            !/^[0-9]$/.test(e.key) &&
            !(e.ctrlKey || e.metaKey)
        ) {
            e.preventDefault();
        }
    });

    // Allow only numeric values when pasting
    phoneInput.addEventListener('paste', function (e) {

        e.preventDefault();

        const pastedText = (e.clipboardData || window.clipboardData)
            .getData('text');

        const numbersOnly = pastedText.replace(/[^0-9]/g, '');

        const start = this.selectionStart;
        const end = this.selectionEnd;

        this.value = (
            this.value.substring(0, start) +
            numbersOnly +
            this.value.substring(end)
        ).slice(0, 12);

        this.dispatchEvent(new Event('input'));
    });

    // Signup Form Validation
    const signupForm = phoneInput.closest('form');

    if (signupForm) {

        signupForm.addEventListener('submit', function (e) {

            updateCountryCode();

            const phoneNumber = phoneInput.value.trim();
            const dialCode = iti.getSelectedCountryData().dialCode;

            if (!dialCode) {
                e.preventDefault();

                phoneError.textContent = 'Please select a country code.';
                phoneError.hidden = false;
                return;
            }

            if (!/^[1-9][0-9]{9,11}$/.test(phoneNumber)) {
                e.preventDefault();

                phoneInput.classList.add('is-invalid');

                phoneError.textContent =
                    'Phone number must contain 10 to 12 digits and cannot start with 0.';

                phoneError.hidden = false;
                phoneInput.focus();

                return;
            }

            phoneInput.classList.remove('is-invalid');
            phoneError.hidden = true;
        });

        const submitButton = signupForm.querySelector('#login-submit');
        let isSubmitting = false;

        signupForm.addEventListener('submit', function (e) {
            if (e.defaultPrevented) return;

            if (isSubmitting) {
                e.preventDefault();
                return;
            }

            isSubmitting = true;
            if (submitButton) {
                submitButton.disabled = true;
                submitButton.textContent = 'Please wait...';
            }
        });
    }

});
</script>
@include('include.footer')