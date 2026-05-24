@props(['teamMembers'])

<section class="team-con position-relative">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="team_content text-center" data-aos="fade-up">
                    <h2>Meet Our Partners</h2>
                    <p class="col-xl-8 col-lg-10 mx-auto text-size-16 mb-0">
                        Our partners are highly dedicated professionals, committed to providing exceptional legal
                        services and advocating for our clients’ interests. Guided by Mr. Omotimirin, the firm fosters
                        innovation and collaboration with leading law offices across Nigeria to deliver cutting-edge
                        solutions.
                    </p>
                    <p class="col-xl-8 col-lg-10 mx-auto text-size-16 mb-0">
                        With expertise across diverse legal domains, we prioritize lasting client relationships built on
                        trust, transparency, and excellence. Our partners remain committed to advancing the law while
                        achieving results that exceed expectations.
                    </p>
                </div>
            </div>
        </div>

        <div class="row justify-content-center" data-aos="fade-up">
            @foreach ($teamMembers as $member)
                <div class="col-lg-4 col-md-4 col-sm-6 col-12">
                    <div class="team-box">
                        <a href="{{ route('team.show', $member['id']) }}">
                            <figure class="lawyer-image">
                                <img src="{{ asset($member['image']) }}" alt="{{ $member['name'] }}" class="img-fluid">
                            </figure>
                        </a>
                        <div class="content">
                            <h4>{{ $member['name'] }}</h4>
                            <span class="text-size-14">{{ $member['role'] }}</span>
                            <ul class="list-unstyled mb-0">
                                @if (isset($member['socials']['facebook']))
                                    <li class="icons">
                                        <a href="{{ $member['socials']['facebook'] }}">
                                            <i class="fa-brands fa-facebook-f"></i>
                                        </a>
                                    </li>
                                @endif
                                @if (isset($member['socials']['twitter']))
                                    <li class="icons">
                                        <a href="{{ $member['socials']['twitter'] }}">
                                            <i class="fa-brands fa-x-twitter"></i>
                                        </a>
                                    </li>
                                @endif
                                @if (isset($member['socials']['linkedin']))
                                    <li class="icons">
                                        <a href="{{ $member['socials']['linkedin'] }}">
                                            <i class="fa-brands fa-linkedin"></i>
                                        </a>
                                    </li>
                                @endif
                            </ul>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        {{-- Consultants Section --}}
        <div class="row mt-5">
            <div class="col-12">
                <div class="team_content text-center" data-aos="fade-up">
                    <h2>Our Professional Consultants</h2>
                    <p class="col-xl-8 col-lg-10 mx-auto text-size-16 mb-0">
                        We have a number of consultants that work with and for our law office in diverse fields related
                        to ours. We are thus well-positioned to render diverse legal services diligently and timeously.
                    </p>
                </div>
            </div>
        </div>

    </div>
</section>
