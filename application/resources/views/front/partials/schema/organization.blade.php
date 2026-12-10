@php
$schema = [
    "@context" => "https://schema.org",
    "@type" => "Organization",
    "name" => $company->company_name ?? "",
    "url" => url('/'),
    "logo" => isset($company->display_img)
        ? asset('basedir/uploads/companysettings/'.$company->display_img)
        : "",
    "email" => $company->emails ?? "",
    "telephone" => $company->mobiles ?? "",
];
@endphp

<script type="application/ld+json">
{!! json_encode($schema, JSON_UNESCAPED_SLASHES|JSON_PRETTY_PRINT) !!}
</script>