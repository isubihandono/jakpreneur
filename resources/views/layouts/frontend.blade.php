<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ LaravelLocalization::getCurrentLocaleDirection() }}">
<head>
    @include('frontend.scripts.gtm')
    @include('frontend.scripts.analytics')

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    {!! SEOMeta::generate() !!}

    <!-- Styles -->
    @if ($stylePath = Html::asset('frontend', 'frontend.css'))
    <link rel="stylesheet" href="{{ asset($stylePath) }}">
    @endif
    @if ($styleVendorPath = Html::asset('frontend', 'vendors~frontend.css'))
    <link rel="stylesheet" href="{{ asset($styleVendorPath) }}">
    @endif

    {{-- <script defer src="//code.jquery.com/jquery-3.3.1.min.js"></script> --}}
    {{-- <script defer src="//cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.3/umd/popper.min.js"></script> --}}
    {{-- <script defer src="//stackpath.bootstrapcdn.com/bootstrap/4.1.2/js/bootstrap.min.js"></script> --}}

   <script defer src="/js/jquery-3.3.1.min.js"></script>
   <script defer src="/js/popper.min.js"></script>
   <script defer src="/js/bootstrap.min.js"></script>

    <!-- Scripts -->
    @if ($scriptVendors = Html::asset('frontend', 'vendors~frontend.js'))
    <script defer src="{{ asset($scriptVendors) }}"></script>
    @endif
    @if ($scriptVendor = Html::asset('frontend', 'vendor-frontend.js'))
    <script defer src="{{ asset($scriptVendor) }}"></script>
    @endif
    <script defer src="{{ asset(Html::asset('frontend', 'vendor-vue-frontend.js')) }}"></script>
    <script defer src="{{ asset(Html::asset('frontend', 'vendor-util-frontend.js')) }}"></script>
    <script defer src="{{ asset(Html::asset('frontend', 'vendor-bootstrap-frontend.js')) }}"></script>
    <script defer src="{{ asset(Html::asset('frontend', 'frontend.js')) }}"></script>
    <!--{{-- <script async defer src="https://www.google.com/recaptcha/api.js?onload=vueRecaptchaApiLoaded&render=explicit"></script> --}}-->

    <!-- JS settings -->
    <script type="application/json" data-settings-selector="settings-json">
        {!! json_encode([
            'frontend' => '',
            'app_url' => env('APP_URL','http://localhost'),
            'admin_path' => env('APP_ADMIN_PATH','admin'),
            'can_register' => env('ACCOUNT_CAN_REGISTER',false),
            'current_date' => date('Y-m-d'),
            'announcement' => env('ANNOUNCEMENT',false),
            'age_limit' => env('AGE_LIMIT'),
            'validate_data' => env('ENABLE_WS_KEMENDAGRI', false),
            'popup_acara' => env('POPUP_ACARA',false),
            'recruitment' => env('RECRUITMENT',false),
            'cookieconsent' => [
                'message' => __('labels.cookieconsent.message'),
                'dismiss' => __('labels.cookieconsent.dismiss'),
            ],
            'analyticUrl'=> env('MATOMO_URL','http://wsa.jakarta.go.id'),
            'analyticSiteID'=> env('MATOMO_SITE_ID','11')
        ]) !!}
    </script>
    <title>{{ config('app.name') }}</title>
    <!-- Named routes -->
    @routes('frontend')
</head>
<body class="@yield('body_class')">

    <div id="app">
      @yield('content')
    </div>

    @stack('scripts')

</body>
</html>
