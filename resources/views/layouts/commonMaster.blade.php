<!DOCTYPE html>

<html lang="{{ session()->get('locale') ?? app()->getLocale() }}" class="{{ $configData['style'] }}-style {{ $navbarFixed ?? '' }} {{ $menuFixed ?? '' }} {{ $menuCollapsed ?? '' }} {{ $footerFixed ?? '' }} {{ $customizerHidden ?? '' }}" dir="{{ $configData['textDirection'] }}" data-theme="{{ (($configData['theme'] === 'theme-semi-dark') ? (($configData['layout'] !== 'horizontal') ? $configData['theme'] : 'theme-default') :  $configData['theme']) }}" data-assets-path="{{ asset('/assets') . '/' }}" data-base-url="{{url('/')}}" {!! session('token') ? 'data-api-url="'. config('setting.api_url_js') .'"' : '' !!} {!! session('token') ? 'data-api-key="'. config('setting.api_key') .'"' : '' !!} data-csrf-token="{{ csrf_token() }}" data-framework="laravel" data-template="{{ $configData['layout'] . '-menu-' . $configData['theme'] . '-' . $configData['style'] }}">

<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0" />

  <title>@yield('title') |
    {{ config('variables.templateName') ? config('variables.templateName') : 'TemplateName' }} -
    {{ config('variables.templateSuffix') ? config('variables.templateSuffix') : 'TemplateSuffix' }}</title>
  <meta name="description" content="{{ config('variables.templateDescription') ? config('variables.templateDescription') : '' }}" />
  <meta name="keywords" content="{{ config('variables.templateKeyword') ? config('variables.templateKeyword') : '' }}">
  <meta name="author" content="Maulana Kevin Pradana, Nur Alief Gagah Wicaksono" />
  <meta name="theme-color" content="#283144" />
  <!-- Mendeklarasikan ikon untuk iOS -->
  <meta name="apple-mobile-web-app-capable" content="yes" />
  <meta name="apple-mobile-web-app-status-bar-style" content="default" />
  <meta name="apple-mobile-web-app-title" content="{{ config('variables.templateName') }}" />
  <link rel="apple-touch-icon" href="{{ asset('assets/img/logo/128x128.png') }}" />
  <!-- Mendeklarasikan ikon untuk Windows -->
  <meta name="msapplication-TileImage" content="{{ asset('assets/img/logo/128x128.png') }}" />
  <meta name="msapplication-TileColor" content="#ffffff" />
  <meta name="current-url" content="{{ url()->current() }}"/>
  <meta name="base-url" content="{{ url('') }}"/>
  <meta name="csrf-token" content="{{ csrf_token() }}"/>
  <link rel="manifest" href="{{ asset('/manifest.json')}}">

  <!-- Favicon -->
  <link rel="icon" type="image/x-icon" href="{{ asset('/favicon.ico') }}" />

  <!-- Include Styles -->
  @include('layouts/sections/styles')

  <!-- Include Scripts for customizer, helper, analytics, config -->
  @include('layouts/sections/scriptsIncludes')
</head>

<body>
  <!-- Layout Content -->
  {{-- <button class="floating-button" id="customer-support">
    <i class="fa-2x fa-solid fa-headset"></i>
  </button> --}}
  @yield('layoutContent')
  <!--/ Layout Content -->

  <!-- Include Scripts -->
  @include('layouts/sections/scripts')

  <!-- Modal Live Chat -->
  <div id="live-chat" class="d-none" style="position: fixed; bottom: 20px; right: 20px; z-index: 1000; box-shadow: 0 4px 8px 0 rgba(0,0,0,0.2); width: 20%; height: 60%; background-color: white; border-radius: 15px;">
    <div style="display: flex; align-items: center; justify-content: space-between; background-color: orange; padding: 10px; border-radius: 10px 10px 0 0;">
      <span style="font-weight: bold; color: white;">Live Chat</span>
      <button class="btn" id="close-chat">
        <i class="text-white fas fa-times"></i>
      </button>
    </div>
    <div id="chat-area" style="margin-top: 10px;">
      <div class="d-flex flex-row justify-content-start mb-4 px-1">
        <img src="https://mdbcdn.b-cdn.net/img/Photos/new-templates/bootstrap-chat/ava1-bg.webp"
          alt="avatar 1" style="width: 45px; height: 100%;">
        <div class="p-3 ms-3" style="border-radius: 15px; background-color: rgba(57, 192, 237,.2);">
          <p class="small mb-0">Hello and thank you for visiting MDBootstrap. Please click the video
            below.</p>
        </div>
      </div>
      <div class="d-flex flex-row justify-content-end mb-4 px-1">
        <div class="p-3 me-3 border bg-body-tertiary" style="border-radius: 15px;">
          <p class="small mb-0">Thank you, I really like your product.</p>
        </div>
        <img src="https://mdbcdn.b-cdn.net/img/Photos/new-templates/bootstrap-chat/ava2-bg.webp"
          alt="avatar 1" style="width: 45px; height: 100%;">
      </div>
      <div class="form-outline px-1">
        <textarea class="form-control bg-body-tertiary" id="textAreaExample" rows="4" placeholder="Type Your Message"></textarea>
      </div>
    </div>
  </div>
</body>

</html>
