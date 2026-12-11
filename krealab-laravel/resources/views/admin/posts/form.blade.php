@extends('admin.layout')
@php
    $editing = $post->exists;
    $publishedLocal = $post->published_at?->timezone('America/Caracas')->format('Y-m-d\TH:i');
@endphp
@section('title', $editing ? 'Editar artículo' : 'Nuevo artículo')
@section('crumb')
    <a href="{{ route('admin.posts.index') }}">@include('admin.partials.icon', ['name' => 'back', 'size' => 14]) Blog</a>
@endsection
@section('actions')
    @if ($editing && $post->isLive())
        <a href="{{ $post->url() }}" target="_blank" rel="noopener" class="adm-btn adm-btn-ghost">@include('admin.partials.icon', ['name' => 'external']) Ver en la web</a>
    @endif
@endsection

@section('content')
<form class="adm-form" id="postForm" method="POST" enctype="multipart/form-data"
      action="{{ $editing ? route('admin.posts.update', $post) : route('admin.posts.store') }}"
      data-base-url="{{ url('/blog') }}/">
    @csrf
    @if ($editing) @method('PUT') @endif

    @if ($errors->any())
        <div class="adm-alert adm-alert-err" role="alert">
            <b>Revisa estos campos:</b>
            <ul>@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
        </div>
    @endif

    <div class="adm-form-grid">
        <section class="adm-card">
            <h2>Contenido</h2>
            <label class="adm-field">
                <span>Título *  <small class="adm-count" data-count-for="pTitle">0/160</small></span>
                <input name="title" id="pTitle" value="{{ old('title', $post->title) }}" required maxlength="160"
                       placeholder="Ej. Visión computacional: cómo la IA ve tu negocio">
                @error('title')<em class="adm-err">{{ $message }}</em>@enderror
            </label>

            <label class="adm-field">
                <span>URL del artículo</span>
                <div class="adm-slug"><small>/blog/</small><input name="slug" id="pSlug" value="{{ old('slug', $post->slug) }}" maxlength="180" placeholder="se-genera-del-titulo" data-touched="{{ $editing ? '1' : '' }}"></div>
                <em class="adm-help">Corta y con la palabra clave. Evita cambiarla después de publicar.</em>
            </label>

            <fieldset class="adm-field">
                <span>Categoría *</span>
                <div class="adm-chips">
                    @foreach (config('krealab.blog_categories') as $key => $label)
                        <label class="adm-chip">
                            <input type="radio" name="category" value="{{ $key }}" @checked(old('category', $post->category) === $key)>
                            <span>{{ $label }}</span>
                        </label>
                    @endforeach
                </div>
            </fieldset>

            <label class="adm-field">
                <span>Resumen <small class="adm-count" data-count-for="pExcerpt">0/300</small></span>
                <textarea name="excerpt" id="pExcerpt" rows="2" maxlength="300" placeholder="Dos líneas que enganchen. Se muestra en el listado del blog.">{{ old('excerpt', $post->excerpt) }}</textarea>
            </label>

            <label class="adm-field">
                <span>Artículo * <small class="adm-muted" id="pWords"></small></span>
                <textarea name="body" id="pBody" rows="22" class="adm-mono" required
                          placeholder="## Subtítulo&#10;&#10;Escribe en párrafos. Usa **negrita**, listas con - y enlaces [texto](https://…).">{{ old('body', $post->body) }}</textarea>
                @error('body')<em class="adm-err">{{ $message }}</em>@enderror
                <em class="adm-help">
                    Formato Markdown: <code>## Subtítulo</code>, <code>### Sub-subtítulo</code>, <code>**negrita**</code>,
                    <code>- lista</code>, <code>[enlace](https://…)</code>, <code>&gt; cita</code>. No uses <code>#</code> solo: el título ya es el H1.
                </em>
            </label>
        </section>

        <div class="adm-side-col">
            <section class="adm-card">
                <h2>Publicación</h2>
                <label class="adm-toggle">
                    <input type="checkbox" name="is_published" value="1" @checked(old('is_published', $post->is_published))>
                    <span class="adm-toggle-ui"></span>
                    <span><b>Publicado</b><small>Visible en la web y en el sitemap</small></span>
                </label>
                <label class="adm-field">
                    <span>Fecha de publicación</span>
                    <input type="datetime-local" name="published_at" value="{{ old('published_at', $publishedLocal) }}">
                    <em class="adm-help">Vacío = ahora. Si pones una fecha futura, se publica sola ese día (hora de Venezuela).</em>
                </label>
            </section>

            <section class="adm-card">
                <h2>Portada</h2>
                <label class="adm-drop">
                    <input type="file" name="cover" accept="image/jpeg,image/png,image/webp" data-file-name="pCoverName">
                    <span class="adm-drop-inner">
                        @include('admin.partials.icon', ['name' => 'image', 'size' => 28])
                        <b>Arrastra una imagen o haz clic</b>
                        <small>Ideal 1600×900 · JPG, PNG o WebP · se optimiza sola</small>
                        <small class="adm-file-name" id="pCoverName"></small>
                    </span>
                </label>
                @error('cover')<em class="adm-err">{{ $message }}</em>@enderror
                @if ($post->coverUrl())
                    <img src="{{ $post->coverUrl() }}" alt="" class="adm-cover-now">
                    <label class="adm-check"><input type="checkbox" name="remove_cover" value="1"><span>Quitar la portada</span></label>
                @endif
                <label class="adm-field">
                    <span>Texto alternativo</span>
                    <input name="cover_alt" value="{{ old('cover_alt', $post->cover_alt) }}" maxlength="160" placeholder="Describe la imagen (ayuda al SEO de imágenes)">
                </label>
            </section>

            <section class="adm-card">
                <h2>SEO</h2>
                <div class="adm-serp" aria-hidden="true">
                    <small id="serpUrl">{{ url('/blog') }}/{{ $post->slug ?: '…' }}</small>
                    <b id="serpTitle">{{ $post->seoTitle() ?: 'Título del artículo' }} | Krealab</b>
                    <p id="serpDesc">{{ $editing ? $post->seoDescription() : 'La descripción aparecerá aquí, tal como la vería alguien en Google.' }}</p>
                </div>
                <label class="adm-field">
                    <span>Palabra clave principal</span>
                    <input name="focus_keyword" id="pKeyword" value="{{ old('focus_keyword', $post->focus_keyword) }}" maxlength="80" placeholder="Ej. visión computacional">
                </label>
                <ul class="adm-seo-checks" id="seoChecks"></ul>
                <label class="adm-field">
                    <span>Título SEO <small class="adm-count" data-count-for="pMetaTitle">0/70</small></span>
                    <input name="meta_title" id="pMetaTitle" value="{{ old('meta_title', $post->meta_title) }}" maxlength="70" placeholder="Si lo dejas vacío se usa el título">
                </label>
                <label class="adm-field">
                    <span>Meta descripción <small class="adm-count" data-count-for="pMetaDesc">0/170</small></span>
                    <textarea name="meta_description" id="pMetaDesc" rows="3" maxlength="170" placeholder="120–160 caracteres con la palabra clave">{{ old('meta_description', $post->meta_description) }}</textarea>
                </label>
                <label class="adm-field">
                    <span>Etiquetas</span>
                    <input name="tags" value="{{ old('tags', $post->tags) }}" maxlength="255" placeholder="IA, visión artificial, automatización">
                    <em class="adm-help">Separadas por comas.</em>
                </label>
            </section>
        </div>
    </div>

    <div class="adm-savebar">
        <span class="adm-muted">
            @if ($editing) Última edición: {{ $post->updated_at->timezone('America/Caracas')->format('d/m/Y H:i') }}
            @else Los campos con * son obligatorios. @endif
        </span>
        <div>
            <a href="{{ route('admin.posts.index') }}" class="adm-btn adm-btn-ghost">Cancelar</a>
            <button type="submit" class="adm-btn adm-btn-primary">{{ $editing ? 'Guardar cambios' : 'Crear artículo' }}</button>
        </div>
    </div>
</form>

@if ($editing)
    <form method="POST" action="{{ route('admin.posts.destroy', $post) }}" class="adm-danger-zone"
          data-confirm="¿Eliminar «{{ $post->title }}»?" data-confirm-text="Se borra el artículo y su portada. No se puede deshacer.">
        @csrf @method('DELETE')
        <div><b>Eliminar artículo</b><p class="adm-muted">Lo quita de la web y del sitemap.</p></div>
        <button class="adm-btn adm-btn-danger">@include('admin.partials.icon', ['name' => 'trash', 'size' => 16]) Eliminar</button>
    </form>
@endif
@endsection
