{!! '<?xml version="1.0" encoding="UTF-8"?>' !!}
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:xhtml="http://www.w3.org/1999/xhtml">
@foreach ($pages as [$route, $parameters, $updated])
@foreach ($locales as $code => $info)
    <url>
        <loc>{{ route($route, [...$parameters, 'locale' => $code]) }}</loc>
@if ($updated)
        <lastmod>{{ $updated->toAtomString() }}</lastmod>
@endif
@foreach ($locales as $other => $otherInfo)
        <xhtml:link rel="alternate" hreflang="{{ $otherInfo['hreflang'] }}" href="{{ route($route, [...$parameters, 'locale' => $other]) }}"/>
@endforeach
    </url>
@endforeach
@endforeach
</urlset>
