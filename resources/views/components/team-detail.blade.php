@props(['member'])

<main class="ko-team-detail" id="main-content">
    <div class="ko-team-detail-wrap">
        <a href="{{ route('team') }}" class="ko-team-detail-back">&larr; Back to Team</a>

        <section class="ko-team-detail-hero" aria-labelledby="team-member-name">
            <div class="ko-team-detail-portrait-wrap">
                <img class="ko-team-detail-portrait" src="{{ asset($member['image']) }}" alt="{{ $member['name'] }}" fetchpriority="high">
            </div>
            <div class="ko-team-detail-heading">
                <p class="ko-team-detail-eyebrow">Our Partner</p>
                <h1 id="team-member-name">{{ $member['name'] }}</h1>
                <p class="ko-team-detail-role">{{ $member['role'] }}</p>
                <span class="ko-team-detail-rule" aria-hidden="true"></span>
                @if (!empty($member['socials']))
                    <ul class="ko-team-detail-socials" aria-label="{{ $member['name'] }} social links">
                        @if (isset($member['socials']['facebook']))
                            <li><a href="{{ $member['socials']['facebook'] }}" aria-label="{{ $member['name'] }} on Facebook"><img src="{{ asset('assets/icons/ko-team/facebook.svg') }}" alt="" aria-hidden="true"></a></li>
                        @endif
                        @if (isset($member['socials']['twitter']))
                            <li><a href="{{ $member['socials']['twitter'] }}" aria-label="{{ $member['name'] }} on X"><img src="{{ asset('assets/icons/ko-team/x.svg') }}" alt="" aria-hidden="true"></a></li>
                        @endif
                        @if (isset($member['socials']['linkedin']))
                            <li><a href="{{ $member['socials']['linkedin'] }}" aria-label="{{ $member['name'] }} on LinkedIn"><img src="{{ asset('assets/icons/ko-team/linkedin.svg') }}" alt="" aria-hidden="true"></a></li>
                        @endif
                        @if (isset($member['socials']['instagram']))
                            <li><a href="{{ $member['socials']['instagram'] }}" aria-label="{{ $member['name'] }} on Instagram"><i class="fa-brands fa-instagram" aria-hidden="true"></i></a></li>
                        @endif
                    </ul>
                @endif
            </div>
        </section>

        <article class="ko-team-detail-profile" aria-label="{{ $member['name'] }} profile">
            @foreach ($member['profile'] as $paragraph)
                <p>{{ $paragraph }}</p>
            @endforeach
        </article>
    </div>
</main>
