@extends('admin.layout')
@section('title', 'Portafolio')
@section('crumb', 'Contenido')
@section('actions')
    <a href="{{ route('admin.projects.create') }}" class="adm-btn adm-btn-primary">
        @include('admin.partials.icon', ['name' => 'plus']) Nuevo proyecto
    </a>
@endsection

@section('content')
<section class="adm-stats">
    <div class="adm-stat"><span>Proyectos</span><b>{{ $stats['total'] }}</b></div>
    <div class="adm-stat"><span>Publicados</span><b class="is-cyan">{{ $stats['published'] }}</b></div>
    <div class="adm-stat"><span>Borradores</span><b>{{ $stats['drafts'] }}</b></div>
    <a class="adm-stat adm-stat-link" href="{{ route('admin.messages.index') }}">
        <span>Mensajes nuevos</span><b @class(['is-hot' => $stats['unread']])>{{ $stats['unread'] }}</b>
    </a>
</section>

<form class="adm-toolbar" method="GET" action="{{ route('admin.projects.index') }}">
    @if ($filter) <input type="hidden" name="estado" value="{{ $filter }}"> @endif
    <div class="adm-seg" role="group" aria-label="Estado">
        @foreach (['' => 'Todos', 'publicados' => 'Publicados', 'borradores' => 'Borradores', 'destacados' => 'Destacados'] as $val => $label)
            <a href="{{ request()->fullUrlWithQuery(['estado' => $val ?: null]) }}" @class(['active' => (string) $filter === $val])>{{ $label }}</a>
        @endforeach
    </div>
    <select name="categoria" class="adm-select" data-autosubmit aria-label="Categoría">
        <option value="">Todas las categorías</option>
        @foreach (config('krealab.categories') as $key => $label)
            <option value="{{ $key }}" @selected($category === $key)>{{ $label }}</option>
        @endforeach
    </select>
    <label class="adm-search">
        @include('admin.partials.icon', ['name' => 'search', 'size' => 16])
        <input type="search" name="q" value="{{ $search }}" placeholder="Buscar por título o cliente" maxlength="80">
    </label>
</form>

@if ($projects->isEmpty())
    <div class="adm-empty">
        <div class="adm-empty-art">@include('admin.partials.icon', ['name' => 'image', 'size' => 34])</div>
        <h3>{{ $stats['total'] ? 'Nada coincide con el filtro' : 'Tu portafolio está vacío' }}</h3>
        <p class="adm-muted">{{ $stats['total'] ? 'Prueba con otro estado o categoría.' : 'Sube tu primer proyecto y aparecerá en la web al publicarlo.' }}</p>
        <a href="{{ route('admin.projects.create') }}" class="adm-btn adm-btn-primary">@include('admin.partials.icon', ['name' => 'plus']) Nuevo proyecto</a>
    </div>
@else
    <div class="adm-list">
        <div class="adm-list-head">
            <span>Orden</span><span>Proyecto</span><span>Categoría</span><span>Publicado</span><span>Destacado</span><span></span>
        </div>
        @foreach ($projects as $p)
            <article @class(['adm-row', 'is-draft' => ! $p->is_published])>
                <div class="adm-order">
                    <form method="POST" action="{{ route('admin.projects.move', [$p, 'up']) }}">@csrf @method('PATCH')
                        <button class="adm-icon-btn sm" title="Subir" aria-label="Subir" @disabled($loop->first)>@include('admin.partials.icon', ['name' => 'up', 'size' => 16])</button>
                    </form>
                    <form method="POST" action="{{ route('admin.projects.move', [$p, 'down']) }}">@csrf @method('PATCH')
                        <button class="adm-icon-btn sm" title="Bajar" aria-label="Bajar" @disabled($loop->last)>@include('admin.partials.icon', ['name' => 'down', 'size' => 16])</button>
                    </form>
                </div>

                <a class="adm-proj" href="{{ route('admin.projects.edit', $p) }}">
                    @if ($p->imageUrl())
                        <img src="{{ $p->imageUrl() }}" alt="" class="adm-thumb" loading="lazy">
                    @else
                        <span class="adm-thumb adm-thumb-ph">{{ $p->initial() }}</span>
                    @endif
                    <span class="adm-proj-text">
                        <b>{{ $p->title }}</b>
                        <small>{{ collect([$p->client, $p->year])->filter()->implode(' · ') ?: 'Sin cliente' }}</small>
                    </span>
                </a>

                <span class="adm-pill adm-pill-{{ \Illuminate\Support\Str::slug($p->category) }}">{{ $p->categoryLabel() }}</span>

                <form class="adm-cell-pub" method="POST" action="{{ route('admin.projects.toggle', [$p, 'is_published']) }}">@csrf @method('PATCH')
                    <button class="adm-switch" role="switch" aria-checked="{{ $p->is_published ? 'true' : 'false' }}" title="{{ $p->is_published ? 'Ocultar de la web' : 'Publicar en la web' }}">
                        <span class="adm-switch-label">{{ $p->is_published ? 'Visible' : 'Oculto' }}</span>
                    </button>
                </form>

                <form class="adm-cell-star" method="POST" action="{{ route('admin.projects.toggle', [$p, 'is_featured']) }}">@csrf @method('PATCH')
                    <button @class(['adm-star', 'on' => $p->is_featured]) aria-pressed="{{ $p->is_featured ? 'true' : 'false' }}" title="{{ $p->is_featured ? 'Quitar de destacados' : 'Destacar (ocupa el ancho completo)' }}">
                        @include('admin.partials.icon', ['name' => 'star', 'size' => 18])
                    </button>
                </form>

                <div class="adm-row-actions">
                    <a href="{{ route('admin.projects.edit', $p) }}" class="adm-icon-btn" title="Editar" aria-label="Editar">@include('admin.partials.icon', ['name' => 'edit'])</a>
                    <form method="POST" action="{{ route('admin.projects.destroy', $p) }}"
                          data-confirm="¿Eliminar «{{ $p->title }}»?" data-confirm-text="Se borra el proyecto y su imagen. No se puede deshacer.">
                        @csrf @method('DELETE')
                        <button class="adm-icon-btn danger" title="Eliminar" aria-label="Eliminar">@include('admin.partials.icon', ['name' => 'trash'])</button>
                    </form>
                </div>
            </article>
        @endforeach
    </div>
    <p class="adm-hint">Los <b>destacados</b> salen primero y a todo el ancho. Usa las flechas para ordenar el resto.</p>
@endif
@endsection
