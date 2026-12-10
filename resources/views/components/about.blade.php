<main class="ko-about" id="main-content">
    <section class="ko-about-section ko-about-intro" aria-labelledby="about-intro-title">
        <div class="ko-about-wrap ko-about-intro-grid">
            <div class="ko-about-photo">
                <img src="{{ asset('assets/images/about_us.png') }}" width="976" height="1088" alt="Legal practitioners meeting in a law office" fetchpriority="high">
                <div class="ko-about-experience" aria-label="28+ Years of Experience"><strong>28+</strong><span>Years of Experience</span></div>
            </div>
            <div class="ko-about-copy">
                <h1 id="about-intro-title">We are pleased to introduce our law firm and the details of <em>our services.</em></h1>
                <p>Kunle Omotimirin &amp; Company is a Nigerian law firm offering a full range of personal, corporate, and international legal services, including various forms of dispute resolution: negotiation, mediation, conciliation, and arbitration.</p>
                <p class="ko-about-highlight">The law firm of Kunle Omotimirin &amp; Company was established in 1998 with the mission of delivering exceptional legal services across various domains of legal practice.</p>
                <p>Since its inception, the firm has been actively engaged in general solicitor practice and distinguished advocacy in numerous courts, particularly within the superior courts of record in Nigeria. Additionally, it has successfully facilitated the closing of numerous licensing issuances with the then Department of Petroleum Resources, now known as the Nigerian Upstream Petroleum Regulatory Commission, including several petroleum refinery licenses and bidding processes.</p>
            </div>
        </div>
    </section>
    <section class="ko-about-section ko-about-location" aria-labelledby="location-title">
        <div class="ko-about-wrap ko-about-panel ko-about-location-grid">
            <div class="ko-about-location-media"><img src="{{ asset('assets/images/ko-about/lagos-skyline.webp') }}" width="440" height="273" alt="Lagos skyline and bridge" loading="lazy"></div>
            <div class="ko-about-panel-copy">
                <p class="ko-about-eyebrow" id="location-title">Location</p>
                <div class="ko-about-location-copy">
                    <span class="ko-about-icon-tile"><img src="{{ asset('assets/icons/ko-about/location.svg') }}" alt="" aria-hidden="true"></span>
                    <div>
                        <p>Our headquarter is situated at 7, Toyan Street, Off St. Gregory College Road, Obalende, Ikoyi, Lagos, within the Central Business District (CBD) of Lagos Island, Lagos State.</p>
                        <p>This prime location provides convenient access to the courts, Lagos Island, Ikoyi, and the Lekki Peninsula, which are characterized by a rich tapestry of multinational business interests, including various government agencies, banks, insurance firms, energy corporations, construction and civil engineering enterprises, telecommunications companies, and oil and gas firms, among others.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section class="ko-about-section ko-about-facilities" aria-labelledby="facilities-title">
        <div class="ko-about-wrap ko-about-panel ko-about-facilities-panel">
            <div class="ko-about-facilities-heading">
                <span class="ko-about-icon-tile"><img src="{{ asset('assets/icons/ko-about/people.svg') }}" alt="" aria-hidden="true"></span>
                <h2 id="facilities-title">Facilities &amp; <em>Personnel</em></h2>
            </div>
            <div class="ko-about-facilities-content">
                <div class="ko-about-facilities-copy">
                    <p>Our capacity to furnish high-caliber, comprehensive legal services is complemented by a functional and well-equipped library replete with contemporary tomes and journals — both national and international— spanning various domains of legal practice, including Dispute Resolution, particularly litigation (Criminal and Civil Proceedings), Aviation Law, Communication Law, Maritime Law, Property Law, Energy Law, Mergers and Acquisitions, Fintech and Software Engineering, Oil and Gas, Rare Earth, Corporate Practice and Advocacy, and Product Liability, among others.</p>
                    <p class="ko-about-highlight">We are well-equipped to provide specialized legal counsel and insights on pressing contemporary legal issues across the diverse realms of law practice; with a keen awareness of the judicial economy of time and resources. Consequently, we are predisposed to ensuring an expeditious resolution of all matters entrusted to our law firm as we provide prompt, efficient, and technology-driven services.</p>
                    <p>Our support staff comprises of a cadre of dedicated and highly trained professionals who are deeply committed to the principles of prompt and effective service delivery. We are devoted to offering our clients exceptionally professional and specialized services across Nigeria, throughout Africa, Europe, the United States of America, and Asia, with a profound allegiance to our corporate citizenship and social responsibility in Nigeria.</p>
                </div>
                <div class="ko-about-facilities-media"><img src="{{ asset('assets/images/ko-about/legal-library.webp') }}" width="412" height="532" alt="Law books and scales in a legal library" loading="lazy"></div>
            </div>
        </div>
    </section>
    <section class="ko-about-section ko-about-scope" aria-labelledby="scope-title">
        <div class="ko-about-wrap ko-about-scope-grid">
            <div class="ko-about-scope-copy">
                <p class="ko-about-eyebrow">Our Scope of Practice</p>
                <h2 id="scope-title">Comprehensive Legal Services Across Diverse <em>Practice Areas</em></h2>
                <p>We operate as legal specialists across a broad spectrum of legal practice areas, delivering strategic, result-oriented, and client-focused legal solutions. Our expertise spans advisory, transactional, dispute resolution, and litigation services at all levels of practice in Nigeria.</p>
                <ul class="ko-about-check-list">
                    <li><img src="{{ asset('assets/icons/ko-about/check.svg') }}" alt="" aria-hidden="true"><span>Dispute Resolution, Arbitration, Mediation, and Litigation (Civil &amp; Criminal)</span></li>
                    <li><img src="{{ asset('assets/icons/ko-about/check.svg') }}" alt="" aria-hidden="true"><span>Corporate, Commercial, Energy, Environmental, and Tax Law</span></li>
                    <li><img src="{{ asset('assets/icons/ko-about/check.svg') }}" alt="" aria-hidden="true"><span>Conveyancing, Property Law, Trusts, Estate Planning, and Development Schemes</span></li>
                </ul>
            </div>
            <div class="ko-about-practice-grid">
                @php
                    $practiceAreas = [
                        ['icon' => 'scales.svg', 'title' => 'Dispute Resolution & Litigation', 'description' => 'ADR, Arbitration, Mediation, Civil & Criminal Litigation, Election Matters, Admiralty, Aviation Claims, Insolvency & Debt Recovery.'],
                        ['icon' => 'briefcase.svg', 'title' => 'Corporate & Commercial Law', 'description' => 'Company Law, Mergers & Acquisitions, Joint Ventures, Commercial Agreements, Intellectual Property, Energy & Petroleum Law.'],
                        ['icon' => 'building.svg', 'title' => 'Conveyancing & Property Law', 'description' => 'Land Transactions, C of O Processing, Assignments, Leases, Mortgages, Developments, Subdivisions, and Property Advisory.'],
                        ['icon' => 'tax.svg', 'title' => 'Taxation, Trusts & Regulatory', 'description' => 'Tax Advisory, Trust Formation, Estate Planning, Legal Audits, Corporate Registrations, Regulatory Compliance.'],
                    ];
                @endphp
                @foreach ($practiceAreas as $practiceArea)
                    <article class="ko-about-practice-card">
                        <div class="ko-about-card-heading"><span class="ko-about-icon-tile"><img src="{{ asset('assets/icons/ko-about/' . $practiceArea['icon']) }}" alt="" aria-hidden="true"></span><h3>{{ $practiceArea['title'] }}</h3></div>
                        <p>{{ $practiceArea['description'] }}</p>
                    </article>
                @endforeach
            </div>
        </div>
    </section>
    <section class="ko-about-cta" aria-labelledby="about-cta-title">
        <div class="ko-about-cta-media"><img src="{{ asset('assets/images/ko-about/cta-gavel.webp') }}" width="249" height="149" alt="" aria-hidden="true" loading="lazy"></div>
        <h2 id="about-cta-title">Need Legal Assistance?</h2>
        <a href="{{ route('contact') }}">Request a Free Consultation <span aria-hidden="true">→</span></a>
    </section>
</main>
