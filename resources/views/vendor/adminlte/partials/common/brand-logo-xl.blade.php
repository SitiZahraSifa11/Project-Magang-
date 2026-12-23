@inject('layoutHelper', 'JeroenNoten\LaravelAdminLte\Helpers\LayoutHelper')

@php($dashboardUrl = View::getSection('dashboard_url') ?? config('adminlte.dashboard_url', 'home'))

@if (config('adminlte.use_route_url', false))
    @php($dashboardUrl = $dashboardUrl ? route($dashboardUrl) : '')
@else
    @php($dashboardUrl = $dashboardUrl ? url($dashboardUrl) : '')
@endif

<a href="{{ $dashboardUrl }}"
    @if($layoutHelper->isLayoutTopnavEnabled())
        class="navbar-brand logo-switch {{ config('adminlte.classes_brand') }}"
    @else
        class="brand-link logo-switch {{ config('adminlte.classes_brand') }}"
    @endif>

    <img src="{{ asset(config('adminlte.logo_img', 'images/maintek-mini.png')) }}"
         alt="{{ config('adminlte.logo_img_alt', 'Logo PayNet') }}"
         class="{{ config('adminlte.logo_img_class', 'brand-image') }} logo-xs">

    <img src="{{ asset(config('adminlte.logo_img_xl', 'images/maintek.png')) }}"
         alt="{{ config('adminlte.logo_img_alt', 'Logo PayNet') }}"
         class="{{ config('adminlte.logo_img_xl_class', 'brand-image') }} logo-xl">

    <span class="brand-text {{ config('adminlte.classes_brand_text') }}">
        {!! config('adminlte.logo', '<b>PayNet</b>') !!}
    </span>
</a>
