<main class="ko-contact" id="main-content">
    <section class="contact-section" aria-labelledby="contact-heading">
        <div class="contact-shell">
            <h1 class="section-heading" id="contact-heading">Our Contact <em>Information</em></h1>
            <p class="contact-intro">We are readily available to provide professional legal services and expert guidance. You may reach us through any of our offices below.</p>
            <div class="contact-grid">
                <article class="contact-card"><div class="contact-icon-tile"><img src="{{ asset('assets/icons/ko-contact/pin.svg') }}" alt="" aria-hidden="true"></div><h2>Main Office (Lagos)</h2><p>7, Toyan Street, Off St. Gregory College Road, Obalende, Ikoyi, Lagos.</p></article>
                <article class="contact-card featured"><div class="contact-icon-tile"><img src="{{ asset('assets/icons/ko-contact/phone.svg') }}" alt="" aria-hidden="true"></div><h2>Phone Numbers</h2><p><a href="tel:08074445533">0807 444 5533</a><br><a href="tel:07041118879">0704 111 8879</a></p></article>
                <article class="contact-card"><div class="contact-icon-tile"><img src="{{ asset('assets/icons/ko-contact/mail.svg') }}" alt="" aria-hidden="true"></div><h2>Email Address</h2><p><a href="mailto:info@kunleomotimirinlawoffice.com">info@kunleomotimirinlawoffice.com</a></p></article>
            </div>
            <section class="office-panel" aria-labelledby="other-offices-heading"><header><h2 id="other-offices-heading">Other Office Locations</h2></header><div class="office-body"><h3>Abuja Office</h3><p>C/O Gbenga Adeyemi &amp; Company,<br>Suites CS157/158 Cornershops (2nd Gate),<br>Prince and Princess Estate,<br>Kaura District, Abuja.</p></div></section>
        </div>
    </section>

    <section class="contact-form-section" aria-labelledby="get-in-touch-heading">
        <div class="contact-shell">
            @if (session('success'))<div class="contact-status contact-success" role="status">{{ session('success') }}</div>@endif
            @if ($errors->any())<div class="contact-status contact-error" role="alert"><p>Please correct the highlighted fields and try again.</p><ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
            <p class="contact-eyebrow">Get in Touch</p>
            <h2 class="section-heading" id="get-in-touch-heading">Send Us a <em>Message</em></h2>
            <form method="post" action="{{ route('contact.submit') }}" class="contact-form" id="contact-form">
                @csrf
                <div class="field"><label for="contact-name">Full Name</label><img src="{{ asset('assets/icons/ko-contact/user.svg') }}" alt="" aria-hidden="true"><input id="contact-name" type="text" name="name" placeholder="Full Name" autocomplete="name" value="{{ old('name') }}" required></div>
                <div class="field"><label for="contact-phone">Phone Number</label><img src="{{ asset('assets/icons/ko-contact/phone.svg') }}" alt="" aria-hidden="true"><input id="contact-phone" type="tel" name="phone" placeholder="Phone Number" autocomplete="tel" value="{{ old('phone') }}"></div>
                <div class="field"><label for="contact-email">Email Address</label><img src="{{ asset('assets/icons/ko-contact/mail.svg') }}" alt="" aria-hidden="true"><input id="contact-email" type="email" name="email" placeholder="Email Address" autocomplete="email" value="{{ old('email') }}" required></div>
                <div class="field"><label for="contact-subject">Subject</label><img src="{{ asset('assets/icons/ko-contact/tag.svg') }}" alt="" aria-hidden="true"><input id="contact-subject" type="text" name="subject" placeholder="Subject" value="{{ old('subject') }}"></div>
                <div class="field full-width"><label for="contact-message">Your Message</label><img src="{{ asset('assets/icons/ko-contact/message.svg') }}" alt="" aria-hidden="true"><textarea id="contact-message" name="message" placeholder="Your Message" rows="6">{{ old('message') }}</textarea></div>
                <div class="submit-row"><button type="submit" class="send-button">Send Now <span aria-hidden="true">→</span></button></div>
            </form>
        </div>
    </section>

    <section class="map-section" aria-label="Lagos office map"><div class="contact-shell"><div class="map-card"><iframe title="Map showing Kunle Omotimirin &amp; Company's Lagos office" src="https://www.google.com/maps?q=7+Toyan+St,+Ikoyi,+Lagos+106104,+Lagos%406.447972552409846,3.410610551237596&amp;output=embed" allowfullscreen loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe><a class="map-link" href="https://maps.app.goo.gl/uXfaN1VKr8BP72Ks6" target="_blank" rel="noopener">Open in Maps <span aria-hidden="true">↗</span></a></div></div></section>
</main>
