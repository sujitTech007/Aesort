@php
    $pageTitle = 'Sign Up | Aesort';
    $currentPage = 'signup';
@endphp


@include('include.header')


<div class="why-chooseus-layout2 user_login_page">

    <div class="container-fluid">

        <div class="row no-gap row-equal-height">

            <!-- Left Image Section -->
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

            <!-- Signup Form Section -->
            <div class="col-lg-6">
                <div class="login_Form">

                    <div class="contact-form-box">

                        <div class="section-title mb-3">
                            <h2 class="text-anime wow fadeInUp">Create Your Aesort Account</h2>
                            <p class="fs-12 mb-0">Start Your Smarter Energy Journey</p>
                        </div>

                        <div class="contact-form wow fadeInUp" data-wow-delay="0.75s">

                            <form id="signupForm"
                                action="{{ route('register.perform') }}"
                                method="POST">

                                @csrf

                                <div class="row">

                                    <!-- Full Name -->
                                    <div class="form-group col-md-12 mb-4">

                                        <input
                                            type="text"
                                            name="name"
                                            class="form-control bg-white border-0 @error('name') is-invalid @enderror"
                                            id="name"
                                            placeholder="Full Name"
                                            value="{{ old('name') }}"
                                            required>

                                        @error('name')
                                        <small class="text-danger fs-12">{{ $message }}</small>
                                        @enderror

                                    </div>

                                    <!-- Email -->
                                    <div class="form-group col-md-12 mb-4">

                                        <input
                                            type="email"
                                            name="email"
                                            class="form-control bg-white border-0 @error('email') is-invalid @enderror"
                                            id="email"
                                            placeholder="Email"
                                            value="{{ old('email') }}"
                                            required>

                                        @error('email')
                                        <small class="text-danger fs-12">{{ $message }}</small>
                                        @enderror

                                    </div>

                                    <!-- Company / Organization -->
                                    <div class="form-group col-md-12 mb-4">

                                        <input
                                            type="text"
                                            name="company_name"
                                            class="form-control bg-white border-0 @error('company_name') is-invalid @enderror"
                                            id="company_name"
                                            placeholder="Company / Organization Name"
                                            value="{{ old('company_name') }}"
                                            required>

                                        @error('company_name')
                                        <small class="text-danger fs-12">{{ $message }}</small>
                                        @enderror

                                    </div>

                                    <!-- Phone with Country Code -->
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

                                    <!-- Password -->
                                    <div class="form-group col-md-6 mb-4 password-field position-relative">

                                        <input
                                            type="password"
                                            name="password"
                                            class="form-control bg-white border-0 @error('password') is-invalid @enderror"
                                            id="password"
                                            placeholder="Password"
                                            minlength="8"
                                            required>

                                        <span toggle="#password"
                                            class="fa fa-eye toggle-password" style="cursor: pointer;position: absolute;right: 25px;top: 17px;font-size: 14px;"></span>

                                        @error('password')
                                        <small class="text-danger d-block mt-1">{{ $message }}</small>
                                        @enderror

                                    </div>

                                    <!-- Confirm Password -->
                                    <div class="form-group col-md-6 mb-4 password-field position-relative">

                                        <input
                                            type="password"
                                            name="password_confirmation"
                                            class="form-control bg-white border-0"
                                            id="confirmPassword"
                                            placeholder="Confirm Password"
                                            minlength="8"
                                            required>

                                        <span toggle="#confirmPassword"
                                            class="fa fa-eye toggle-password" style="cursor: pointer;position: absolute;right: 25px;top: 17px;font-size: 14px;"></span>

                                    </div>

                                    <!-- Terms and Privacy Consent -->
                                    <div class="col-md-12 mb-4">
                                        <div class="form-check">
                                            <input
                                                class="form-check-input"
                                                type="checkbox"
                                                name="terms"
                                                id="signupTerms"
                                                value="1"
                                                @checked(old('terms'))
                                                required>
                                            <label class="form-check-label" for="signupTerms">
                                                I agree to the
                                                <a href="{{ route('terms.conditions') }}" target="_blank">Terms &amp; Conditions</a>
                                                and
                                                <a href="{{ route('privacy.policy') }}" target="_blank">Privacy Policy</a>.
                                            </label>
                                        </div>
                                        @error('terms')
                                        <small class="text-danger fs-12">{{ $message }}</small>
                                        @enderror
                                    </div>

                                    <!-- Signup Button -->
                                    <div class="col-md-12 text-center mb-3">

                                        <button type="submit" class="btn-default w-100">
                                            Sign Up
                                        </button>

                                    </div>

                                    <div class="col-md-12 text-center mb-3">
                                        <a href="{{ route('login.google') }}" class="btn py-14 d-flex align-items-center justify-content-center gap-2 w-100 rounded-5 bg-white">
                                            <img src="https://developers.google.com/identity/images/g-logo.png" alt="Google Logo" style="width:20px; height:20px;">
                                            <span>Sign up with Google</span>
                                        </a>
                                    </div>

                                    <!-- Login Link -->
                                    <div class="col-md-12 text-center">

                                        <p class="fs-14">
                                            Already have an account?
                                            <a href="{{ route('login') }}">Login</a>
                                        </p>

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
    }

});
</script>
<script>
    document.addEventListener("DOMContentLoaded", function() {

        document.querySelectorAll(".toggle-password").forEach(function(icon) {

            icon.style.cursor = "pointer";

            icon.addEventListener("click", function() {

                const inputId = this.getAttribute("toggle");
                const input = document.querySelector(inputId);

                if (!input) return;

                if (input.type === "password") {

                    input.type = "text";

                    this.classList.remove("fa-eye");
                    this.classList.add("fa-eye-slash");

                } else {

                    input.type = "password";

                    this.classList.remove("fa-eye-slash");
                    this.classList.add("fa-eye");

                }

            });

        });

    });
</script>

@include('include.footer')