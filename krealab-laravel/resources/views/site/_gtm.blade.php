{{-- Google Tag Manager. El código va en un archivo aparte porque la CSP no permite scripts en línea. --}}
@if (config('krealab.gtm_id'))
    <script src="{{ asset('js/gtm.js') }}?v={{ filemtime(public_path('js/gtm.js')) }}" data-gtm-id="{{ config('krealab.gtm_id') }}" async></script>
@endif
