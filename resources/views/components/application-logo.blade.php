@if (file_exists(public_path('build/images/logo.png')))
    <img src="{{ asset('build/images/logo.png') }}" {{ $attributes }} alt="KebabTa' logo" />
@else
    <img src="{{ asset('images/logo-placeholder.svg') }}" {{ $attributes }} alt="KebabTa' logo" />
@endif
