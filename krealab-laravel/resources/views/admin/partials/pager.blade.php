@if ($paginator->hasPages())
    <nav class="adm-pages" aria-label="Paginación">
        @if ($paginator->onFirstPage())<span>←</span>@else<a href="{{ $paginator->previousPageUrl() }}">←</a>@endif
        <span class="adm-muted">Página {{ $paginator->currentPage() }} de {{ $paginator->lastPage() }}</span>
        @if ($paginator->hasMorePages())<a href="{{ $paginator->nextPageUrl() }}">→</a>@else<span>→</span>@endif
    </nav>
@endif
