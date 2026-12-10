<x-layouts.public :title="$page->title" :description="Illuminate\Support\Str::limit(strip_tags($page->renderedContent()), 155)">
    <article class="reader editorial-page"><h1>{{ $page->title }}</h1><div class="prose">{!! $page->renderedContent() !!}</div></article>
</x-layouts.public>
