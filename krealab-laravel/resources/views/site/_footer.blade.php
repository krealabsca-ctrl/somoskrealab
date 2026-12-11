@php
    $t = $t ?? trans('site');
    $base = $onHome ? '' : route('home');
@endphp
    <footer class="footer">
        <div class="footer-top">
            <a href="{{ $base }}#inicio" class="brand footer-brand" data-cursor="hover">
                <img class="brand-logo" src="{{ asset('logo.png') }}" alt="Krealab">
            </a>
            <div class="footer-cols">
                <div class="footer-col">
                    <h5>{{ $t['footer']['navega'] }}</h5>
                    <a href="{{ $base }}#inicio" data-cursor="hover">{{ $t['nav']['inicio'] }}</a>
                    <a href="{{ $base }}#estudio" data-cursor="hover">{{ $t['nav']['estudio'] }}</a>
                    <a href="{{ $base }}#trabajo" data-cursor="hover">{{ $t['nav']['trabajo'] }}</a>
                    <a href="{{ $base }}#servicios" data-cursor="hover">{{ $t['nav']['servicios'] }}</a>
                    <a href="{{ route('blog.index') }}">{{ $t['nav']['blog'] }}</a>
                </div>
                <div class="footer-col">
                    <h5>{{ $t['footer']['social'] }}</h5>
                    <a href="{{ config('krealab.company.instagram') }}" target="_blank" rel="noopener me">Instagram</a>
                    @if (config('krealab.company.linkedin'))
                        <a href="{{ config('krealab.company.linkedin') }}" target="_blank" rel="noopener me">LinkedIn</a>
                    @endif
                </div>
                <div class="footer-col">
                    <h5>{{ $t['footer']['contacto'] }}</h5>
                    <a href="mailto:ventas@somoskrealab.com" data-cursor="hover">ventas@somoskrealab.com</a>
                    <a href="tel:+584121698252" data-cursor="hover">+58 412-1698252</a>
                </div>
            </div>
        </div>
        <div class="footer-bottom">
            <p>© {{ date('Y') }} {{ $t['footer']['copy'] }}</p>
            <a class="footer-enterprise" href="{{ route('admin.login') }}" rel="nofollow">Enterprise</a>
            <button type="button" class="go-up" id="goUp" data-cursor="hover">{{ $t['footer']['up'] }} ↑</button>
        </div>
    </footer>
