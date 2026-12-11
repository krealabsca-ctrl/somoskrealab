@extends('admin.layout')
@section('title', 'Blog')
@section('crumb', 'Contenido')
@section('actions')
    <a href="{{ route('admin.posts.create') }}" class="adm-btn adm-btn-primary">
        @include('admin.partials.icon', ['name' => 'plus']) Nuevo artículo
    </a>
@endsection

@section('content')
<section class="adm-stats">
    <div class="adm-stat"><span>Artículos</span><b>{{ $stats['total'] }}</b></div>
    <div class="adm-stat"><span>Publicados</span><b class="is-cyan">{{ $stats['published'] }}</b></div>
    <div class="adm-stat"><span>Borradores</span><b>{{ $stats['drafts'] }}</b></div>
    <a class="adm-stat adm-stat-link" href="{{ route('blog.index') }}" target="_blank" rel="noopener">
        <span>Ver el blog</span><b>↗</b>
    </a>
</section>

<form class="adm-toolbar" method="GET" action="{{ route('admin.posts.index') }}">
    @if ($filter) <input type="hidden" name="estado" value="{{ $filter }}"> @endif
    <div class="adm-seg" role="group" aria-label="Estado">
        @foreach (['' => 'Todos', 'publicados' => 'Publicados', 'programados' => 'Programados', 'borradores' => 'Borradores'] as $val => $label)
            <a href="{{ request()->fullUrlWithQuery(['estado' => $val ?: null, 'page' => null]) }}" @class(['active' => (string) $filter === $val])>{{ $label }}</a>
        @endforeach
    </div>
    <select name="categoria" class="adm-select" data-autosubmit aria-label="Categoría">
        <option value="">Todas las categorías</option>
        @foreach (config('krealab.blog_categories') as $key => $label)
            <option value="{{ $key }}" @selected($category === $key)>{{ $label }}</option>
        @endforeach
    </select>
    <label class="adm-search">
        @include('admin.partials.icon', ['name' => 'search', 'size' => 16])
        <input type="search" name="q" value="{{ $search }}" placeholder="Buscar por título" maxlength="80">
    </label>
</form>

@if ($posts->isEmpty())
    <div class="adm-empty">
        <div class="adm-empty-art">@include('admin.partials.icon', ['name' => 'edit', 'size' => 34])</div>
        <h3>{{ $stats['total'] ? 'Nada coincide con el filtro' : 'Todavía no hay artículos' }}</h3>
        <p class="adm-muted">Cada artículo bien escrito es una puerta más para que te encuentren en Google.</p>
        <a href="{{ route('admin.posts.create') }}" class="adm-btn adm-btn-primary">@include('admin.partials.icon', ['name' => 'plus']) Escribir el primero</a>
    </div>
@else
    <div class="adm-list adm-posts">
        <div class="adm-list-head">
            <span>Artículo</span><span>Categoría</span><span>Estado</span><span></span>
        </div>
        @foreach ($posts as $p)
            <article @class(['adm-row', 'is-draft' => ! $p->isLive()])>
                <a class="adm-proj" href="{{ route('admin.posts.edit', $p) }}">
                    @if ($p->coverUrl())
                        <img src="{{ $p->coverUrl() }}" alt="" class="adm-thumb" loading="lazy">
                    @else
                        <span class="adm-thumb adm-thumb-ph">{{ mb_strtoupper(mb_substr($p->title, 0, 1)) }}</span>
                    @endif
                    <span class="adm-proj-text">
                        <b>{{ $p->title }}</b>
                        <small>/blog/{{ $p->slug }} · {{ $p->readingMinutes() }} min</small>
                    </span>
                </a>
                <span class="adm-pill">{{ $p->categoryLabel() }}</span>
                <form class="adm-cell-pub" method="POST" action="{{ route('admin.posts.toggle', $p) }}">@csrf @method('PATCH')
                    <button class="adm-switch" role="switch" aria-checked="{{ $p->is_published ? 'true' : 'false' }}">
                        <span class="adm-switch-label">
                            @if ($p->isLive()) Publicado
                            @elseif ($p->is_published) Programado {{ $p->published_at->timezone('America/Caracas')->format('d/m') }}
                            @else Borrador @endif
                        </span>
                    </button>
                </form>
                <div class="adm-row-actions">
                    @if ($p->isLive())
                        <a href="{{ $p->url() }}" target="_blank" rel="noopener" class="adm-icon-btn" title="Ver en la web" aria-label="Ver en la web">@include('admin.partials.icon', ['name' => 'eye'])</a>
                    @endif
                    <a href="{{ route('admin.posts.edit', $p) }}" class="adm-icon-btn" title="Editar" aria-label="Editar">@include('admin.partials.icon', ['name' => 'edit'])</a>
                    <form method="POST" action="{{ route('admin.posts.destroy', $p) }}"
                          data-confirm="¿Eliminar «{{ $p->title }}»?" data-confirm-text="Se borra el artículo y su portada. No se puede deshacer.">
                        @csrf @method('DELETE')
                        <button class="adm-icon-btn danger" title="Eliminar" aria-label="Eliminar">@include('admin.partials.icon', ['name' => 'trash'])</button>
                    </form>
                </div>
            </article>
        @endforeach
    </div>
    <div class="adm-pager">{{ $posts->links('admin.partials.pager') }}</div>
@endif
@endsection
