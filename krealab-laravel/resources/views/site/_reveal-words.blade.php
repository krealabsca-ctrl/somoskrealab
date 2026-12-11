<h2 class="reveal-words">@foreach (preg_split('/\s+/', trim($text)) as $i => $w){{ $i ? ' ' : '' }}<span class="word" style="transition-delay:{{ $i * 0.05 }}s">{{ $w }}</span>@endforeach</h2>
