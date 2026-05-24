@props([
    'title' => 'Home | Kunle Omotimirin & Company',
    'description' => 'Professional legal services...',
    'keywords' => 'law firm, legal services, corporate law',
    'displayConsult' => "true"
])

<!DOCTYPE html>
<html lang="en">
    <x-head 
        :title="$title" 
        :description="$description" 
        :keywords="$keywords" 
    />

<body>

    <x-header> 
        {{ $hero ?? '' }}
    </x-header>

    {{ $slot }}

    <x-footer :displayConsult="$displayConsult" />

</body>
</html>
