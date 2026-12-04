@props([
    'title' => 'Home | Kunle Omotimirin & Company',
    'description' => 'Professional legal services...',
    'keywords' => 'law firm, legal services, corporate law',
    'displayConsult' => "true",
    'homepage' => false,
    'about' => false,
    'team' => false,
    'teamDetail' => false,
    'contact' => false,
])

<!DOCTYPE html>
<html lang="en">
    <x-head 
        :title="$title" 
        :description="$description" 
        :keywords="$keywords" 
        :homepage="$homepage"
        :about="$about"
        :team="$team"
        :teamDetail="$teamDetail"
        :contact="$contact"
    />

<body class="ko-branded-page {{ $homepage ? 'ko-home-page' : ($about ? 'ko-about-page' : ($team ? 'ko-team-page' : ($teamDetail ? 'ko-team-detail-page' : ($contact ? 'ko-contact-page' : '')))) }}">

    <x-header :homepage="$homepage" :branded="true">
        {{ $hero ?? '' }}
    </x-header>

    {{ $slot }}

    <x-footer :displayConsult="$displayConsult" :homepage="$homepage" :branded="true" />

    @if ($homepage)
        <script src="{{ asset('assets/js/homepage.js') }}" defer></script>
    @endif
    @if ($contact)
        <script src="{{ asset('assets/js/contact-page.js') }}" defer></script>
    @endif

</body>
</html>
