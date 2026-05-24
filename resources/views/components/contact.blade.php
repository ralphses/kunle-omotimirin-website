<!-- Contact Info -->
<section class="contact-con position-relative">
    <div class="container">

        <!-- Header -->
        <div class="row">
            <div class="col-12">
                <div class="contact_content text-center" data-aos="fade-up">
                    <h2>Our Contact Information</h2>
                    <p class="col-xl-8 col-lg-10 mx-auto mb-0 text-size-16">
                        We are readily available to provide professional legal services and expert guidance.
                        You may reach us through any of our offices below.
                    </p>
                </div>
            </div>
        </div>

        <!-- Primary Cards -->
        <div class="row mt-5" data-aos="fade-up">

            <!-- Main Lagos Address -->
            <div class="col-lg-4 col-md-6 col-sm-12 col-12">
                <div class="contact-box h-100">
                    <figure class="contact-icon">
                        <img src="{{ asset('assets/images/contact-icon1.png') }}" alt="Location" class="img-fluid">
                    </figure>
                    <h5>Main Office (Lagos)</h5>
                    <div class="text">
                                <p class="mb-0 text-size-14">
                                    7, Toyan Street, Obalende,<br>
                                    South West Ikoyi, Lagos.
                                </p>
                    </div>
                </div>
            </div>

            <!-- Phone -->
            <div class="col-lg-4 col-md-6 col-sm-12 col-12">
                <div class="contact-box h-100">
                    <figure class="contact-icon">
                        <img src="{{ asset('assets/images/contact-icon2.png') }}" alt="Phone" class="img-fluid">
                    </figure>
                    <h5>Phone Numbers</h5>
                    <div class="text">
                        <a href="tel:08074445533" class="d-block text-decoration-none text-size-14">0807 444 5533</a>
                        <a href="tel:07041118879" class="d-block text-decoration-none text-size-14">0704 111 8879</a>
                    </div>
                </div>
            </div>

            <!-- Email -->
            <div class="col-lg-4 col-md-12 col-sm-12 col-12">
                <div class="contact-box h-100 mb-0">
                    <figure class="contact-icon">
                        <img src="{{ asset('assets/images/contact-icon3.png') }}" alt="Email" class="img-fluid">
                    </figure>
                    <h5>Email Address</h5>
                    <div class="text">
                        <a href="mailto:info@kunleomotimirin.com" class="mb-0 text-decoration-none text-size-14">
                            info@kunleomotimirin.com
                        </a>
                    </div>
                </div>
            </div>

        </div>

        <!-- Secondary Addresses (Horizontal Card, No Icons) -->
        <div class="row mt-4" data-aos="fade-up">
            <div class="col-12">
                <div class="contact-box">
                    <h5 class="text-center mb-4">Other Office Locations</h5>

                    <div class="row justify-content-center">
                        <!-- Abuja Office -->
                        <div class="col-md-6 col-12">
                            <div class="text text-center">
                                <p class="fw-semibold mb-1 text-size-14">Abuja Office</p>
                                <p class="mb-0 text-size-14">
                                    C/O Gbenga Adeyemi & Company,<br>
                                    Suites CS157/158 Cornershops (2nd Gate),<br>
                                    Prince and Princess Estate,<br>
                                    Kaura District, Abuja.
                                </p>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>

    </div>
</section>

<section class="consultation-con position-relative">
    <figure class="consultation-sideimage mb-0">
        <img src="{{ asset('assets/images/contact.png') }}" alt="image" class="img-fluid">
    </figure>
    <div class="container">
        <div class="row">
            <div class="col-lg-6 col-md-12 col-sm-12 col-12">
                <div class="consultation_wrapper position-relative">
                    <figure class="consultation-image mb-0">
                        <img src="{{ asset('assets/images/contact.png') }}" alt="image" class="img-fluid">
                    </figure>
                </div>
            </div>
            <div class="col-lg-6 col-md-12 col-sm-12 col-12">
                @if (session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif
                <div class="consultation_content" data-aos="fade-up">
                    <h6>Get in Touch</h6>
                    <h2 class="text-white">Send Us a Message</h2>

                    <form method="post" action="{{ route('contact.submit') }}" class="position-relative">
                        @csrf

                        <div class="form-group input1 float-left">
                            <input type="text" class="form_style" placeholder="Full Name" name="name" required>
                        </div>
                        <div class="form-group float-left">
                            <input type="tel" class="form_style" placeholder="Phone Number" name="phone">
                        </div>
                        <div class="form-group input1 float-left">
                            <input type="email" class="form_style" placeholder="Email Address" name="email"
                                required>
                        </div>
                        <div class="form-group float-left">
                            <input type="text" class="form_style" placeholder="Subject" name="subject">
                        </div>
                        <div class="form-group message">
                            <textarea class="form_style" placeholder="Your Message" rows="4" name="message"></textarea>
                        </div>

                        <button type="submit" class="appointment">
                            Send Now <i class="fa-solid fa-arrow-right"></i>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Map -->
<div class="contact_map_con position-relative" data-aos="fade-up">
    <div class="container">
       <iframe 
    src="https://www.google.com/maps?q=7+Toyan+Street+Obalende+South+West+Ikoyi+Lagos&output=embed" 
    allowfullscreen 
    loading="lazy"
    referrerpolicy="no-referrer-when-downgrade">
</iframe>
    </div>
</div>