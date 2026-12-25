<x-letter :theme="$theme" :preheader="$paragraphs[0] ?? null" :kicker="$kicker" :title="$title">
@foreach ($paragraphs as $paragraph)
<x-letter.text>{{ $paragraph }}</x-letter.text>
@endforeach
@if ($button && $url)
<x-letter.button :url="$url" :theme="$theme">{{ $button }}</x-letter.button>
@endif
</x-letter>
