@php
$schema = [
    "@context" => "https://schema.org",
    "@type" => "AboutPage",
    "name" => "About Us",
    "url" => url()->current()
];
@endphp

<script type="application/ld+json">
{!! json_encode($schema, JSON_UNESCAPED_SLASHES|JSON_PRETTY_PRINT) !!}
</script>