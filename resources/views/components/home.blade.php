<main class="ko-home" id="main-content">
    <section class="ko-home-section ko-home-about" aria-labelledby="about-firm-title">
        <div class="ko-home-container ko-home-split">
            <div class="ko-home-about-media">
                <img src="{{ asset('assets/images/ko-homepage/about-team.webp') }}" width="655" height="693" alt="Legal practitioners meeting in a law office" loading="lazy">
            </div>
            <div class="ko-home-about-copy">
                <p class="ko-home-eyebrow">ABOUT THE FIRM</p>
                <h2 id="about-firm-title">Trusted Legal Counsel with <em>Proven Experience</em></h2>
                <p>Kunle Omotimirin &amp; Company is a full-service law firm committed to delivering practical, result-oriented legal solutions to individuals and corporate clients. We combine deep legal knowledge with strategic insight to protect our clients’ interests at every stage.</p>
                <ul class="ko-home-value-list">
                    <li><span class="ko-home-icon"><img src="{{ asset('assets/icons/ko-homepage/scales.svg') }}" alt="" aria-hidden="true"></span><span>Experienced legal practitioners across diverse practice areas.</span></li>
                    <li><span class="ko-home-icon"><img src="{{ asset('assets/icons/ko-homepage/handshake.svg') }}" alt="" aria-hidden="true"></span><span>Client-focused representation built on integrity and professionalism.</span></li>
                    <li><span class="ko-home-icon"><img src="{{ asset('assets/icons/ko-homepage/gavel.svg') }}" alt="" aria-hidden="true"></span><span>Strong track record in advisory, dispute resolution, and litigation.</span></li>
                </ul>
                <a href="{{ route('about') }}" class="ko-home-button">Learn More About Us <span aria-hidden="true">→</span></a>
            </div>
        </div>
    </section>

    <section class="ko-home-section ko-home-practice" aria-labelledby="practice-title">
        <div class="ko-home-container">
            <div class="ko-home-section-intro">
                <p class="ko-home-eyebrow ko-home-eyebrow-centered">Our Expertise</p>
                <h2 id="practice-title">Scope of <em>Legal Practice</em></h2>
                <p>We operate as legal specialists across a broad spectrum of practice areas, providing strategic advice, effective representation, and comprehensive legal solutions to individuals, corporations, and institutions.</p>
            </div>

            <div class="ko-home-practice-grid">
                @php
                    $practiceAreas = [
                        ['title' => 'Dispute Resolution & Litigation', 'description' => 'Civil and criminal litigation across all court hierarchies in Nigeria, including ADR, arbitration, mediation, tribunals, court martials, election and electoral disputes, debt recovery, and product liability claims.', 'icon' => 'shield.svg'],
                        ['title' => 'Corporate & Commercial Law', 'description' => 'Company law, commercial agreements, legal audits, mergers and acquisitions, joint ventures, venture capital investments, franchising, licensing, and regulatory compliance.', 'icon' => 'briefcase.svg', 'featured' => true],
                        ['title' => 'Energy, Aviation & Admiralty Law', 'description' => 'Legal advisory and claims relating to energy and petroleum law, aviation matters, admiralty and maritime practice, offshore structures, and international trade agreements.', 'icon' => 'energy.svg'],
                        ['title' => 'Property & Conveyancing Law', 'description' => 'Land matters, conveyancing, leases, assignments, mortgages, governor’s consent, certificates of occupancy, land subdivisions, and residential, commercial, and industrial property transactions.', 'icon' => 'building.svg'],
                        ['title' => 'IP, Tax & Regulatory Law', 'description' => 'Intellectual property protection, trademarks, patents, designs, taxation, regulatory advisory, company registrations, and filings with the Corporate Affairs Commission (CAC).', 'icon' => 'document.svg'],
                        ['title' => 'Trusts, Estates & Private Wealth', 'description' => 'Trusts (personal, public, and property), estate planning and development, wills and instruments, charitable trusts, and succession planning.', 'icon' => 'people.svg'],
                    ];
                @endphp
                @foreach ($practiceAreas as $practiceArea)
                    <article class="ko-home-practice-card {{ ($practiceArea['featured'] ?? false) ? 'is-featured' : '' }}">
                        <div class="ko-home-practice-heading">
                            <span class="ko-home-icon"><img src="{{ asset('assets/icons/ko-homepage/' . $practiceArea['icon']) }}" alt="" aria-hidden="true"></span>
                            <h3>{{ $practiceArea['title'] }}</h3>
                        </div>
                        <p>{{ $practiceArea['description'] }}</p>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <section class="ko-home-section ko-home-faq" aria-labelledby="faq-title">
        <div class="ko-home-container ko-home-faq-grid">
            <div class="ko-home-faq-content">
                <p class="ko-home-eyebrow">FAQ’S</p>
                <h2 id="faq-title">Frequently Asked <em>Questions</em></h2>
                <p>Below are answers to some of the most common legal questions we receive from clients across Nigeria.</p>
                <div class="ko-home-accordion" id="ko-home-faq-list">
                    @php
                        $faqs = [
                            ['question' => 'When should I consult a lawyer in Nigeria?', 'answer' => 'You should consult a lawyer as soon as you are faced with any legal issue, contract, dispute, arrest, or property transaction to protect your rights and avoid costly mistakes.', 'icon' => 'scales.svg'],
                            ['question' => 'How much do legal services cost in Nigeria?', 'answer' => 'Legal fees depend on the nature and complexity of the case. We provide transparent pricing and discuss all costs upfront before proceeding with any matter.', 'icon' => 'coins.svg'],
                            ['question' => 'Can you help with land and property disputes?', 'answer' => 'Yes. We handle land ownership issues, title verification, tenancy disputes, and real estate transactions in accordance with Nigerian property laws.', 'icon' => 'home.svg'],
                            ['question' => 'Do you handle court cases and legal representation?', 'answer' => 'Yes. We represent clients in Nigerian courts and tribunals, handling civil, commercial, family, and corporate-related matters with professionalism and diligence.', 'icon' => 'gavel.svg'],
                        ];
                    @endphp
                    @foreach ($faqs as $index => $faq)
                        <article class="ko-home-faq-item">
                            <h3>
                                <button type="button" class="ko-home-faq-trigger" aria-expanded="false" aria-controls="ko-home-faq-answer-{{ $index }}" id="ko-home-faq-trigger-{{ $index }}">
                                    <span class="ko-home-icon"><img src="{{ asset('assets/icons/ko-homepage/' . $faq['icon']) }}" alt="" aria-hidden="true"></span>
                                    <span>{{ $faq['question'] }}</span>
                                    <span class="ko-home-faq-chevron" aria-hidden="true">⌄</span>
                                </button>
                            </h3>
                            <div class="ko-home-faq-answer" id="ko-home-faq-answer-{{ $index }}" role="region" aria-labelledby="ko-home-faq-trigger-{{ $index }}" hidden>
                                <p>{{ $faq['answer'] }}</p>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
            <div class="ko-home-faq-media">
                <img src="{{ asset('assets/images/ko-homepage/faq-justice.webp') }}" width="650" height="992" alt="Gold scales of justice and law books" loading="lazy">
            </div>
        </div>
    </section>
</main>
