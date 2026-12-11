@extends('admin.layout')
@php $editing = $project->exists; @endphp
@section('title', $editing ? 'Editar proyecto' : 'Nuevo proyecto')
@section('crumb')
    <a href="{{ route('admin.projects.index') }}">@include('admin.partials.icon', ['name' => 'back', 'size' => 14]) Portafolio</a>
@endsection

@section('content')
<form class="adm-form" method="POST" enctype="multipart/form-data"
      action="{{ $editing ? route('admin.projects.update', $project) : route('admin.projects.store') }}">
    @csrf
    @if ($editing) @method('PUT') @endif

    @if ($errors->any())
        <div class="adm-alert adm-alert-err" role="alert">
            <b>Revisa estos campos:</b>
            <ul>@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
        </div>
    @endif

    <div class="adm-form-grid">
        {{-- Columna izquierda: datos --}}
        <section class="adm-card">
            <h2>Información</h2>
            <label class="adm-field">
                <span>Título del proyecto *</span>
                <input name="title" value="{{ old('title', $project->title) }}" required maxlength="120" placeholder="Ej. Razer Rebrand" data-preview="title">
                @error('title')<em class="adm-err">{{ $message }}</em>@enderror
            </label>
            <div class="adm-field-row">
                <label class="adm-field">
                    <span>Cliente</span>
                    <input name="client" value="{{ old('client', $project->client) }}" maxlength="120" placeholder="Ej. Razer Inc." data-preview="client">
                </label>
                <label class="adm-field">
                    <span>Año</span>
                    <input name="year" type="number" min="2000" max="{{ date('Y') + 1 }}" value="{{ old('year', $project->year) }}" data-preview="year">
                </label>
            </div>

            <fieldset class="adm-field">
                <span>Categoría *</span>
                <div class="adm-chips">
                    @foreach (config('krealab.categories') as $key => $label)
                        <label class="adm-chip">
                            <input type="radio" name="category" value="{{ $key }}" data-preview="category" data-label="{{ $label }}"
                                   @checked(old('category', $project->category) === $key)>
                            <span>{{ $label }}</span>
                        </label>
                    @endforeach
                </div>
            </fieldset>

            <label class="adm-field">
                <span>Descripción corta <small class="adm-count" data-count-for="description">0/600</small></span>
                <textarea name="description" id="description" rows="3" maxlength="600" placeholder="Una o dos líneas sobre el proyecto…" data-preview="description">{{ old('description', $project->description) }}</textarea>
            </label>

            <label class="adm-field">
                <span>Enlace (opcional)</span>
                <input name="link" type="url" value="{{ old('link', $project->link) }}" maxlength="255" placeholder="https://…">
                <em class="adm-help">Si lo pones, la tarjeta abrirá este enlace en otra pestaña.</em>
            </label>
        </section>

        {{-- Columna derecha: imagen, visibilidad y vista previa --}}
        <div class="adm-side-col">
            <section class="adm-card">
                <h2>Imagen</h2>
                <label class="adm-drop" id="admDrop">
                    <input type="file" name="image" accept="image/jpeg,image/png,image/webp" id="admFile">
                    <span class="adm-drop-inner">
                        @include('admin.partials.icon', ['name' => 'image', 'size' => 28])
                        <b>Arrastra una imagen o haz clic</b>
                        <small>JPG, PNG o WebP · máx. {{ intdiv(config('krealab.images.max_kb'), 1024) }} MB · se optimiza sola</small>
                        <small class="adm-file-name" id="admFileName"></small>
                    </span>
                </label>
                @error('image')<em class="adm-err">{{ $message }}</em>@enderror
                @if ($project->image_path)
                    <label class="adm-check">
                        <input type="checkbox" name="remove_image" value="1" id="admRemoveImage">
                        <span>Quitar la imagen actual</span>
                    </label>
                @endif
            </section>

            <section class="adm-card">
                <h2>Visibilidad</h2>
                <label class="adm-toggle">
                    <input type="checkbox" name="is_published" value="1" @checked(old('is_published', $project->is_published))>
                    <span class="adm-toggle-ui"></span>
                    <span><b>Publicado</b><small>Se muestra en la web</small></span>
                </label>
                <label class="adm-toggle">
                    <input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $project->is_featured)) data-preview="featured">
                    <span class="adm-toggle-ui"></span>
                    <span><b>Destacado</b><small>Sale primero y a todo el ancho</small></span>
                </label>
            </section>

            <section class="adm-card adm-preview-card">
                <h2>Vista previa</h2>
                <div class="adm-preview" id="admPreview" data-initial-img="{{ $project->imageUrl() }}">
                    <div class="adm-preview-media">
                        @if ($project->imageUrl())
                            <img src="{{ $project->imageUrl() }}" alt="" id="admPreviewImg">
                        @else
                            <img alt="" id="admPreviewImg" hidden>
                        @endif
                        <span class="adm-preview-ph" id="admPreviewPh" @if ($project->imageUrl()) hidden @endif>{{ $project->exists ? $project->initial() : 'K' }}</span>
                    </div>
                    <div class="adm-preview-overlay">
                        <span class="adm-preview-cat" id="pvCategory">{{ $project->categoryLabel() }}</span>
                        <b id="pvTitle">{{ $project->title ?: 'Título del proyecto' }}</b>
                        <small id="pvMeta">{{ collect([$project->client, $project->year])->filter()->implode(' · ') }}</small>
                    </div>
                </div>
            </section>
        </div>
    </div>

    <div class="adm-savebar">
        @if ($editing)
            <span class="adm-muted">Última edición: {{ $project->updated_at->timezone('America/Caracas')->format('d/m/Y H:i') }}</span>
        @else
            <span class="adm-muted">Los campos con * son obligatorios.</span>
        @endif
        <div>
            <a href="{{ route('admin.projects.index') }}" class="adm-btn adm-btn-ghost">Cancelar</a>
            <button type="submit" class="adm-btn adm-btn-primary">{{ $editing ? 'Guardar cambios' : 'Crear proyecto' }}</button>
        </div>
    </div>
</form>

@if ($editing)
    <form method="POST" action="{{ route('admin.projects.destroy', $project) }}" class="adm-danger-zone"
          data-confirm="¿Eliminar «{{ $project->title }}»?" data-confirm-text="Se borra el proyecto y su imagen. No se puede deshacer.">
        @csrf @method('DELETE')
        <div><b>Eliminar proyecto</b><p class="adm-muted">Lo quita de la web y borra su imagen del servidor.</p></div>
        <button class="adm-btn adm-btn-danger">@include('admin.partials.icon', ['name' => 'trash', 'size' => 16]) Eliminar</button>
    </form>
@endif
@endsection
