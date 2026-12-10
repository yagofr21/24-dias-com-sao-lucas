<?php echo '<?xml version="1.0" encoding="UTF-8"?>'; ?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
    <url><loc>{{ App\Support\PublicUrl::to() }}</loc></url>
    <url><loc>{{ App\Support\PublicUrl::to('meditacoes') }}</loc></url>
    <url><loc>{{ App\Support\PublicUrl::to('evangelho') }}</loc></url>
    <url><loc>{{ App\Support\PublicUrl::to('o-evangelho') }}</loc></url>
    <url><loc>{{ App\Support\PublicUrl::to('sobre-a-caminhada') }}</loc></url>
    @foreach($readings as $reading)<url><loc>{{ App\Support\PublicUrl::to('meditacoes/'.$reading->slug) }}</loc><lastmod>{{ $reading->updated_at->toAtomString() }}</lastmod></url>@endforeach
    @foreach($gospels as $gospel)<url><loc>{{ App\Support\PublicUrl::to('evangelho/lucas-'.$gospel->chapter_number) }}</loc><lastmod>{{ $gospel->updated_at->toAtomString() }}</lastmod></url>@endforeach
</urlset>
