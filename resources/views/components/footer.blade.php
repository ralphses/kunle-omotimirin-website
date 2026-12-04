@props([
    'displayConsult' => 'true',
    'homepage' => false,
    'branded' => false,
])

<!-- Footer -->
<section class="footer-con legal_situation_footer position-relative" id="footer">
    <div class="container position-relative">
        @if ($displayConsult === 'true')
            <div class="row">
                <div class="col-12">
                    <div class="upper_portion">
                        <div class="heading">
                            <h3 class="text-white mb-0">Need Legal Assistance?</h3>
                        </div>
                        <form action="{{ route('contact') }}">
                            <div class="form-group position-relative mb-0">
                                <button type="submit">
                                    Request a Free Consultation <i class="fa-solid fa-arrow-right"></i>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        @endif

        <div class="middle_portion">
            <div class="row">

                <!-- Logo & About -->
                <div class="col-xl-4 col-lg-4 col-md-12 col-sm-12 col-12">
                    <div class="logo-content">
                        <a href="{{ url('/') }}" class="footer-logo">
                            <figure class="logo mb-0">
                                <img src="{{ asset($branded ? 'assets/images/ko-homepage/ko-approved-transparent.png' : 'assets/images/ko_logo.png') }}"
                                    alt="Kunle Omotimirin & Company Logo" class="img-fluid">
                            </figure>
                        </a>
                        <p class="text-size-14">
                            Kunle Omotimirin & Company is a full-service law firm committed to providing
                            practical, ethical, and results-driven legal solutions to individuals and businesses across
                            Nigeria.
                        </p>
                        <ul class="list-unstyled mb-0 social-icons">
                            <li>
                                <a href="#" class="text-decoration-none">
                                    <i class="fa-brands fa-facebook-f social-networks"></i>
                                </a>
                            </li>
                            <li>
                                <a href="#" class="text-decoration-none">
                                    <i class="fa-brands fa-x-twitter social-networks"></i>
                                </a>
                            </li>
                            <li>
                                <a href="#" class="text-decoration-none">
                                    <i class="fa-brands fa-linkedin social-networks"></i>
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>

                <!-- Useful Links -->
                <div class="col-xl-3 col-lg-2 col-md-4 col-sm-4 col-6">
                    <div class="links">
                        <h4 class="heading">Useful Links</h4>
                        <ul class="list-unstyled mb-0">
                            <li><i class="fa-solid fa-arrow-right"></i><a href="{{ url('/') }}"
                                    class="text-size-14 text-decoration-none">Home</a></li>
                            <li><i class="fa-solid fa-arrow-right"></i><a href="{{ url('about') }}"
                                    class="text-size-14 text-decoration-none">About Us</a></li>
                            <li><i class="fa-solid fa-arrow-right"></i><a href="{{ url('team') }}"
                                    class="text-size-14 text-decoration-none">Our Team</a></li>
                            <li><i class="fa-solid fa-arrow-right"></i><a href="{{ url('contact') }}"
                                    class="text-size-14 text-decoration-none">Contact</a></li>
                        </ul>
                    </div>
                </div>

                <!-- Office Hours -->
                <div class="col-xl-2 col-lg-3 col-md-4 col-sm-4 col-6">
                    <div class="timing">
                        <h4 class="heading">Office Hours</h4>
                        <ul class="list-unstyled mb-0">
                            <li>
                                <p>Monday – Friday</p>
                            </li>
                            <li><span>9:00 AM – 5:00 PM</span></li>
                            <li>
                                <p>Saturday</p>
                            </li>
                            <li><span>By Appointment</span></li>
                            <li>
                                <p>Sunday</p>
                            </li>
                            <li><span class="mb-0">Closed</span></li>
                        </ul>
                    </div>
                </div>

                <!-- Contact Info -->
                <div class="col-xl-3 col-lg-3 col-md-4 col-sm-4 col-12">
                    <div class="icon">
                        <h4 class="heading">Contact Us</h4>
                        <ul class="list-unstyled mb-0">
                            <li class="text">
                                <i class="fa-solid fa-phone"></i>
                                <a href="tel:+2348023428936" class="text-decoration-none">
                                    +234 802 342 8936
                                </a>
                            </li>
                            <li class="text">
                                <i class="fa-solid fa-phone"></i>
                                <a href="tel:+2348074445533" class="text-decoration-none">
                                    +234 807 444 5533
                                </a>
                            </li>
                            <li class="text">
                                <i class="fa-solid fa-envelope"></i>
                                <a href="mailto:info@kunleomotimirinlawoffice.com" class="text-decoration-none">
                                    info@kunleomotimirinlawoffice.com
                                </a>
                            </li>
                            <li class="text">
                                <i class="fa-solid fa-location-dot"></i>
                                <p class="address mb-0">
                                    Lagos, Nigeria
                                </p>
                            </li>
                        </ul>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <div class="copyright">
        <p class="mb-0">
            © {{ date('Y') }} Kunle Omotimirin & Company. All Rights Reserved.
        </p>
    </div>
</section>

<!-- PRE LOADER -->
<div class="loader-mask">
    <div class="loader ko-loader" aria-hidden="true">
        <div class="ko-loader-mark">
            <img src="{{ asset($branded ? 'assets/images/ko-homepage/ko-approved-transparent.png' : 'assets/images/ko_logo.png') }}" alt="">
        </div>
    </div>
</div>
<!-- Latest compiled JavaScript -->
<script src="{{ asset('assets/js/jquery-3.7.1.min.js') }}"></script>
<script src="{{ asset('assets/js/popper.min.js') }}"></script>
<script src="{{ asset('assets/js/bootstrap.min.js') }}"></script>
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script src="{{ asset('assets/js/owl.carousel.js') }}"></script>
<script src="{{ asset('assets/js/carousel.js') }}"></script>
<script src="{{ asset('assets/js/animation.js') }}"></script>
<script src="{{ asset('assets/js/video-popup.js') }}"></script>
<script src="{{ asset('assets/js/video.js') }}"></script>
<script src="{{ asset('assets/js/back-to-top-button.js') }}"></script>
<script src="{{ asset('assets/js/preloader.js') }}"></script>
<script src="{{ asset('assets/js/popup-image.js') }}"></script>
<script src="{{ asset('assets/js/contact-form.js') }}"></script>
<script src="{{ asset('assets/js/contact-validate.js') }}"></script>
<script src="{{ asset('assets/js/counter.js') }}"></script>
</body>

</html>
