@props(['teamMembers'])

<main class="ko-team" id="main-content">
    <div class="ko-team-wrap">
        <section class="ko-team-intro" aria-labelledby="team-title">
            <h1 id="team-title">Meet Our <em>Partners</em></h1>
            <div class="ko-team-intro-copy">
                <p>Our partners are highly dedicated professionals, committed to providing exceptional legal services and advocating for our clients’ interests. Guided by Mr. Omotimirin, the firm fosters innovation and collaboration with leading law offices across Nigeria to deliver cutting-edge solutions.</p>
                <p>With expertise across diverse legal domains, we prioritize lasting client relationships built on trust, transparency, and excellence. Our partners remain committed to advancing the law while achieving results that exceed expectations.</p>
            </div>
        </section>

        <section class="ko-team-partners" aria-label="Partners">
            @foreach ($teamMembers as $member)
                <article class="ko-team-card">
                    <a class="ko-team-portrait-link" href="{{ route('team.show', $member['id']) }}" aria-label="View {{ $member['name'] }} profile">
                        <img class="ko-team-portrait" src="{{ asset($member['image']) }}" alt="{{ $member['name'] }}" loading="lazy">
                    </a>
                    <div class="ko-team-card-content">
                        <h2>{{ $member['name'] }}</h2>
                        <p class="ko-team-role">{{ $member['role'] }}</p>
                        <span class="ko-team-divider" aria-hidden="true"></span>
                        <ul class="ko-team-socials" aria-label="{{ $member['name'] }} social links">
                            @if (isset($member['socials']['facebook']))
                                <li><a href="{{ $member['socials']['facebook'] }}" aria-label="{{ $member['name'] }} on Facebook"><img src="{{ asset('assets/icons/ko-team/facebook.svg') }}" alt="" aria-hidden="true"></a></li>
                            @endif
                            @if (isset($member['socials']['twitter']))
                                <li><a href="{{ $member['socials']['twitter'] }}" aria-label="{{ $member['name'] }} on X"><img src="{{ asset('assets/icons/ko-team/x.svg') }}" alt="" aria-hidden="true"></a></li>
                            @endif
                            @if (isset($member['socials']['linkedin']))
                                <li><a href="{{ $member['socials']['linkedin'] }}" aria-label="{{ $member['name'] }} on LinkedIn"><img src="{{ asset('assets/icons/ko-team/linkedin.svg') }}" alt="" aria-hidden="true"></a></li>
                            @endif
                        </ul>
                    </div>
                </article>
            @endforeach
        </section>

        <section class="ko-team-consultants" aria-labelledby="consultants-title">
            <h2 id="consultants-title">Our Professional Consultants</h2>
            <p>We have a number of consultants that work with and for our law office in diverse fields related to ours. We are thus well-positioned to render diverse legal services diligently and timeously.</p>
        </section>
    </div>
</main>
