@props(['homepage' => false, 'branded' => false])

<div class="legal_situation position-relative {{ $branded ? 'ko-branded-shell' : '' }}">
    <header class="header">
        <div class="container">
            <nav class="navbar navbar-expand-lg navbar-light p-0">
                <a class="navbar-brand" href="{{ route('home') }}">
                    <figure class="logo mb-0">
                        <img src="{{ asset($branded ? 'assets/images/ko-homepage/ko-approved-transparent.png' : 'assets/images/ko_logo.png') }}" alt="Kunle Omotimirin & Company Logo" class="img-fluid">
                    </figure>
                    @if ($branded)
                        <span class="ko-home-wordmark">
                            <strong>KUNLE OMOTIMIRIN &amp; COMPANY</strong>
                            <small>A MEMBER OF MERCYVILLE LAW OFFICES</small>
                        </span>
                    @endif
                </a>
                <button class="navbar-toggler collapsed" type="button" data-toggle="collapse"
                    data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent"
                    aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                    <span class="navbar-toggler-icon"></span>
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <ul class="navbar-nav ml-auto">
                        <li class="nav-item {{ request()->routeIs('home') ? 'active' : '' }}">
                            <a class="nav-link" href="{{ route('home') }}">Home</a>
                        </li>
                        <li class="nav-item {{ request()->routeIs('about') ? 'active' : '' }}">
                            <a class="nav-link" href="{{ route('about') }}">About</a>
                        </li>
                        <li class="nav-item {{ request()->routeIs('team', 'team.alias', 'team.show') ? 'active' : '' }}">
                            <a class="nav-link" href="{{ route('team') }}">Team</a>
                        </li>
                        
                        <li class="nav-item {{ request()->routeIs('contact') ? 'active' : '' }}">
                            <a class="nav-link" href="{{ route('contact') }}">Contact Us</a>
                        </li>
                    </ul>
                    <div class="last_list">
                        <figure class="nav-phoneicon mb-0">
                            <img class="img-fluid" src="{{ asset('assets/images/nav-phoneicon.png') }}" alt="Phone Icon">
                        </figure>
                        <a class="text-decoration-none last_list_atag" href="tel:+23408074445533">+234 0807 444 5533</a>
                    </div>
                </div>
            </nav>
        </div>
    </header>

    <!-- Banner / Page Content -->
    {{ $slot }}
</div>
