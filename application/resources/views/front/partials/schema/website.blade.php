@php
$schema = [
    "@context" => "https://schema.org",
    "@type" => "WebSite",
    "name" => $company->company_name ?? "",
    "url" => url('/'),
];
@endphp

<script type="application/ld+json">
{!! json_encode($schema, JSON_UNESCAPED_SLASHES|JSON_PRETTY_PRINT) !!}
</script>