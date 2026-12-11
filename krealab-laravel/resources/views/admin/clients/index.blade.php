@extends('admin.layout')
@section('title', 'Clientes')
@section('crumb', 'Contenido')

@section('content')
@php $c = $editing ?? new \App\Models\Client(['is_published' => true]); @endphp

@if ($errors->any())
    <div class="adm-alert adm-alert-err" role="alert">
        <b>Revisa estos campos:</b>
        <ul>@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
    </div>
@endif

<form class="adm-card adm-client-form" method="POST" enctype="multipart/form-data"
      action="{{ $c->exists ? route('admin.clients.update', $c) : route('admin.clients.store') }}">
    @csrf
    @if ($c->exists) @method('PUT') @endif
    <h2>{{ $c->exists ? 'Editar «'.$c->name.'»' : 'Agregar cliente' }}</h2>
    <div class="adm-client-grid">
        <label class="adm-field">
            <span>Nombre *</span>
            <input name="name" value="{{ old('name', $c->name) }}" required maxlength="120" placeholder="Ej. Farmatodo">
        </label>
        <label class="adm-field">
            <span>Sector</span>
            <input name="sector" value="{{ old('sector', $c->sector) }}" maxlength="80" placeholder="Ej. Retail">
        </label>
        <label class="adm-field">
            <span>Web del cliente</span>
            <input name="url" type="url" value="{{ old('url', $c->url) }}" maxlength="255" placeholder="https://…">
        </label>
        <label class="adm-field">
            <span>Logo (PNG con fondo transparente ideal)</span>
            <input type="file" name="logo" accept="image/png,image/webp,image/jpeg">
        </label>
    </div>
    <div class="adm-client-foot">
        <label class="adm-toggle">
            <input type="checkbox" name="is_published" value="1" @checked(old('is_published', $c->is_published))>
            <span class="adm-toggle-ui"></span>
            <span><b>Visible en la web</b></span>
        </label>
        @if ($c->exists && $c->logoUrl())
            <label class="adm-check"><input type="checkbox" name="remove_logo" value="1"><span>Quitar el logo</span></label>
        @endif
        <div>
            @if ($c->exists)<a href="{{ route('admin.clients.index') }}" class="adm-btn adm-btn-ghost">Cancelar</a>@endif
            <button type="submit" class="adm-btn adm-btn-primary">{{ $c->exists ? 'Guardar' : 'Agregar' }}</button>
        </div>
    </div>
</form>

@if ($clients->isEmpty())
    <div class="adm-empty">
        <div class="adm-empty-art">@include('admin.partials.icon', ['name' => 'star', 'size' => 34])</div>
        <h3>Aún no hay clientes</h3>
        <p class="adm-muted">Agrega sus logos y aparecerán en la sección «Confían en nosotros» de la web.</p>
    </div>
@else
    <div class="adm-list adm-clients">
        <div class="adm-list-head"><span>Orden</span><span>Cliente</span><span>Web</span><span>Visible</span><span></span></div>
        @foreach ($clients as $cl)
            <article @class(['adm-row', 'is-draft' => ! $cl->is_published])>
                <div class="adm-order">
                    <form method="POST" action="{{ route('admin.clients.move', [$cl, 'up']) }}">@csrf @method('PATCH')
                        <button class="adm-icon-btn sm" title="Subir" aria-label="Subir" @disabled($loop->first)>@include('admin.partials.icon', ['name' => 'up', 'size' => 16])</button>
                    </form>
                    <form method="POST" action="{{ route('admin.clients.move', [$cl, 'down']) }}">@csrf @method('PATCH')
                        <button class="adm-icon-btn sm" title="Bajar" aria-label="Bajar" @disabled($loop->last)>@include('admin.partials.icon', ['name' => 'down', 'size' => 16])</button>
                    </form>
                </div>
                <a class="adm-proj" href="{{ route('admin.clients.index', ['editar' => $cl->id]) }}">
                    @if ($cl->logoUrl())
                        <img src="{{ $cl->logoUrl() }}" alt="" class="adm-thumb adm-thumb-logo" loading="lazy">
                    @else
                        <span class="adm-thumb adm-thumb-ph">{{ $cl->initials() }}</span>
                    @endif
                    <span class="adm-proj-text"><b>{{ $cl->name }}</b><small>{{ $cl->sector ?: 'Sin sector' }}</small></span>
                </a>
                <span class="adm-muted adm-ellipsis">{{ $cl->url ? parse_url($cl->url, PHP_URL_HOST) : '—' }}</span>
                <form class="adm-cell-pub" method="POST" action="{{ route('admin.clients.toggle', $cl) }}">@csrf @method('PATCH')
                    <button class="adm-switch" role="switch" aria-checked="{{ $cl->is_published ? 'true' : 'false' }}">
                        <span class="adm-switch-label">{{ $cl->is_published ? 'Visible' : 'Oculto' }}</span>
                    </button>
                </form>
                <div class="adm-row-actions">
                    <a href="{{ route('admin.clients.index', ['editar' => $cl->id]) }}" class="adm-icon-btn" title="Editar" aria-label="Editar">@include('admin.partials.icon', ['name' => 'edit'])</a>
                    <form method="POST" action="{{ route('admin.clients.destroy', $cl) }}"
                          data-confirm="¿Eliminar «{{ $cl->name }}»?" data-confirm-text="Se borra el cliente y su logo.">
                        @csrf @method('DELETE')
                        <button class="adm-icon-btn danger" title="Eliminar" aria-label="Eliminar">@include('admin.partials.icon', ['name' => 'trash'])</button>
                    </form>
                </div>
            </article>
        @endforeach
    </div>
@endif
@endsection
