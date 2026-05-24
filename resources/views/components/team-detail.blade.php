@props(["member"])

<section class="contact-con py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8 col-md-10 col-12">

                 <!-- Back to Team Button -->
                <div class="mb-4" data-aos="fade-up" data-aos-duration="700">
                    <a href="{{ route('team') }}" class="btn btn-secondary text-decoration-none">
                        &larr; Back to Team
                    </a>
                </div>

                <!-- Team Member Image -->
                <div class="text-center mb-4" data-aos="fade-up" data-aos-duration="700">
                    <img src="{{ asset($member['image']) }}" alt="{{ $member['name'] }}" class="img-fluid rounded shadow" loading="lazy">
                </div>

                <!-- Team Member Info -->
                <div class="mb-4" data-aos="fade-up" data-aos-duration="700">
                    <h4 class="fw-bold text-center">{{ $member['name'] }}</h4>

                    @foreach ($member['profile'] as $paragraph)
                        <p class="text-muted text-size-16" style="text-align: justify;">{{ $paragraph }}</p>
                    @endforeach
                </div>

                <!-- Social Media Handles -->
                @if (!empty($member['socials']))
                    <div class="text-center" data-aos="fade-up" data-aos-duration="700">
                        <h5 class="mb-3">Connect with Me</h5>
                        <ul class="list-inline mb-0">
                            @if (isset($member['socials']['linkedin']))
                                <li class="list-inline-item mx-2">
                                    <a href="{{ $member['socials']['linkedin'] }}" class="text-decoration-none text-dark fs-5">
                                        <i class="fab fa-linkedin-in"></i>
                                    </a>
                                </li>
                            @endif
                            @if (isset($member['socials']['instagram']))
                                <li class="list-inline-item mx-2">
                                    <a href="{{ $member['socials']['instagram'] }}" class="text-decoration-none text-dark fs-5">
                                        <i class="fab fa-instagram"></i>
                                    </a>
                                </li>
                            @endif
                            @if (isset($member['socials']['facebook']))
                                <li class="list-inline-item mx-2">
                                    <a href="{{ $member['socials']['facebook'] }}" class="text-decoration-none text-dark fs-5">
                                        <i class="fab fa-facebook-f"></i>
                                    </a>
                                </li>
                            @endif
                            @if (isset($member['socials']['twitter']))
                                <li class="list-inline-item mx-2">
                                    <a href="{{ $member['socials']['twitter'] }}" class="text-decoration-none text-dark fs-5">
                                        <i class="fab fa-twitter"></i>
                                    </a>
                                </li>
                            @endif
                        </ul>
                    </div>
                @endif

            </div>
        </div>
    </div>
</section>
