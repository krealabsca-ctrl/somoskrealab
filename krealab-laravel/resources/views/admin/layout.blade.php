<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title>@yield('title', 'Panel') · Krealab</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Sora:wght@600;700;800&family=Space+Grotesk:wght@400;500;700&display=swap" rel="stylesheet">
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}?v={{ filemtime(public_path('css/admin.css')) }}">
    <script src="{{ asset('js/admin.js') }}?v={{ filemtime(public_path('js/admin.js')) }}" defer></script>
</head>
<body class="adm">
@auth
    @php $unreadCount = \App\Models\ContactMessage::unread()->count(); @endphp
    <aside class="adm-side" id="admSide">
        <a href="{{ route('admin.projects.index') }}" class="adm-brand">
            <img src="{{ asset('logo.png') }}" alt="Krealab">
            <span>Panel</span>
        </a>
        <nav class="adm-nav">
            <span class="adm-nav-label">Contenido</span>
            <a href="{{ route('admin.projects.index') }}" @class(['active' => request()->routeIs('admin.projects.*')])>
                @include('admin.partials.icon', ['name' => 'grid']) Portafolio
            </a>
            <a href="{{ route('admin.posts.index') }}" @class(['active' => request()->routeIs('admin.posts.*')])>
                @include('admin.partials.icon', ['name' => 'edit']) Blog
            </a>
            <a href="{{ route('admin.clients.index') }}" @class(['active' => request()->routeIs('admin.clients.*')])>
                @include('admin.partials.icon', ['name' => 'star']) Clientes
            </a>
            <a href="{{ route('admin.messages.index') }}" @class(['active' => request()->routeIs('admin.messages.*')])>
                @include('admin.partials.icon', ['name' => 'mail']) Mensajes
                @if ($unreadCount)<span class="adm-badge">{{ $unreadCount }}</span>@endif
            </a>
            <span class="adm-nav-label">Ajustes</span>
            <a href="{{ route('admin.account.edit') }}" @class(['active' => request()->routeIs('admin.account.*')])>
                @include('admin.partials.icon', ['name' => 'shield']) Seguridad
            </a>
        </nav>
        <div class="adm-side-foot">
            <a href="{{ route('home') }}" target="_blank" rel="noopener" class="adm-ghost-link">
                @include('admin.partials.icon', ['name' => 'external']) Ver sitio
            </a>
            <div class="adm-user">
                <span class="adm-avatar">{{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}</span>
                <div>
                    <b>{{ auth()->user()->name }}</b>
                    <small>{{ auth()->user()->email }}</small>
                </div>
                <form method="POST" action="{{ route('admin.logout') }}">
                    @csrf
                    <button type="submit" class="adm-icon-btn" title="Cerrar sesión" aria-label="Cerrar sesión">
                        @include('admin.partials.icon', ['name' => 'logout'])
                    </button>
                </form>
            </div>
        </div>
    </aside>

    <div class="adm-main">
        <header class="adm-top">
            <button class="adm-icon-btn adm-menu" id="admMenu" aria-label="Menú">@include('admin.partials.icon', ['name' => 'menu'])</button>
            <div>
                @hasSection('crumb')<p class="adm-crumb">@yield('crumb')</p>@endif
                <h1>@yield('title')</h1>
            </div>
            <div class="adm-top-actions">@yield('actions')</div>
        </header>

        @if (session('status'))
            <div class="adm-toast" role="status" data-autohide>{{ session('status') }}</div>
        @endif

        <main class="adm-content">
            @yield('content')
        </main>
    </div>

    {{-- Diálogo de confirmación (reemplaza a confirm() nativo) --}}
    <dialog class="adm-dialog" id="admConfirm">
        <form method="dialog">
            <div class="adm-dialog-icon">@include('admin.partials.icon', ['name' => 'trash', 'size' => 22])</div>
            <h3 id="admConfirmTitle">¿Seguro?</h3>
            <p id="admConfirmText">Esta acción no se puede deshacer.</p>
            <div class="adm-dialog-actions">
                <button value="cancel" class="adm-btn adm-btn-ghost">Cancelar</button>
                <button value="ok" class="adm-btn adm-btn-danger" id="admConfirmOk">Eliminar</button>
            </div>
        </form>
    </dialog>
@else
    @yield('content')
@endauth
</body>
</html>
