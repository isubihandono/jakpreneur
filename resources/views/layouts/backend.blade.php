<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ LaravelLocalization::getCurrentLocaleDirection() }}">

<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

  <!-- CSRF Token -->
  <meta name="csrf-token" content="{{ csrf_token() }}">

  <title>Administration | {{ config('app.name') }}</title>

  <!-- Styles -->
  {{--
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Poppins:300,400,500,600"> --}}
  <link rel="stylesheet" href="{{ asset('fonts/poppins/fonts.css') }}">
  @if ($stylePath = Html::asset('backend', 'backend.css'))
  <link rel="stylesheet" href="{{ asset($stylePath) }}"> @endif
  @if ($styleVendorPath = Html::asset('backend', 'vendors~backend.css'))
  <link rel="stylesheet" href="{{ asset($styleVendorPath) }}">
  @endif

  <style>
    /* Sort styling */

    table.b-table>thead>tr>th,
    table.b-table>tfoot>tr>th {
      position: relative;
    }

    table.b-table>thead>tr>th.sorting,
    table.b-table>tfoot>tr>th.sorting {
      padding-right: 1.5em;
      cursor: pointer;
    }

    table.b-table>thead>tr>th.sorting::before,
    table.b-table>thead>tr>th.sorting::after,
    table.b-table>tfoot>tr>th.sorting::before,
    table.b-table>tfoot>tr>th.sorting::after {
      position: absolute;
      bottom: 0;
      display: block;
      opacity: 0.4;
      padding-bottom: inherit;
      font-size: inherit;
      line-height: 180%;
    }

    table.b-table>thead>tr>th.sorting::before,
    table.b-table>tfoot>tr>th.sorting::before {
      right: 0.75em;
      content: '\2191';
    }

    table.b-table>thead>tr>th.sorting::after,
    table.b-table>tfoot>tr>th.sorting::after {
      right: 0.25em;
      content: '\2193';
    }

    table.b-table>thead>tr>th.sorting_asc::after,
    table.b-table>thead>tr>th.sorting_desc::before,
    table.b-table>tfoot>tr>th.sorting_asc::after,
    table.b-table>tfoot>tr>th.sorting_desc::before {
      opacity: 1;
    }
  </style>
  <!-- CDN -->
  {{--
  <script defer src="//cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.3/umd/popper.min.js"></script> --}}
  <script defer src="{{ asset('js/popper.min.js') }}"></script>
  {{-- <script defer src="//cdn.ckeditor.com/ckeditor5/12.4.0/classic/ckeditor.js"></script> --}}
   <script defer src="{{ asset('js/ckeditor.js') }}"></script>

  <!-- Scripts -->
  @if ($scriptVendors = Html::asset('backend', 'vendors~backend.js'))
  <script defer src="{{ asset($scriptVendors) }}"></script>
  @endif @if ($scriptVendor = Html::asset('backend', 'vendor-backend.js'))
  <script defer src="{{ asset($scriptVendor) }}"></script>
  @endif
  <script defer src="{{ asset(Html::asset('backend', 'vendor-vue-backend.js')) }}"></script>
  <script defer src="{{ asset(Html::asset('backend', 'vendor-util-backend.js')) }}"></script>
  <script defer src="{{ asset(Html::asset('backend', 'vendor-bootstrap-backend.js')) }}"></script>
  <script defer src="{{ asset(Html::asset('backend', 'backend.js')) }}"></script>
  @include('frontend.scripts.analytics')

  <!-- JS settings -->
  <script type="application/json" data-settings-selector="settings-json">
    {!! json_encode([
            'locale' => app()->getLocale(),
            'appName' => config('app.name'),
            'homePath' => route('admin.home'),
            'frontend' => route('home'),
            'adminHomePath' => route('admin.home', [], false),
            'adminPathName' => config('app.admin_path'),
            'currentDate' => date('Y-m-d'),
            'editorName' => config('app.editor_name'),
            'editorSiteUrl' => config('app.editor_site_url'),
            'locales' => LaravelLocalization::getSupportedLocales(),
            'user' => $loggedInUser,
            'homeRoute' => auth()->user()->home_route,
            'profil'=>auth()->user()->profil,
            'urutan_tahapan'=>config('pkt.urutan_slug'),
            'tahapan_pkt'=>$tahapanPkt,
            'permissions' => session()->get('permissions'),
            'isImpersonation' => session()->has('admin_user_id') && session()->has('temp_user_id'),
            'usurperName' => session()->get('admin_user_name'),
            'blogEnabled' => config('blog.enabled'),
            'showAppMessage' => env('APP_SHOW_MESSAGE', false),
            'appMessage'=> env('APP_MESSAGE','Web ini hanya untuk pelatihan!'),
            'analyticUrl'=> env('MATOMO_URL','http://wsa.jakarta.go.id'),
            'analyticSiteID'=> env('MATOMO_SITE_ID','11'),
            'recruitment' => env('RECRUITMENT',false),
            'ig_setup_uri' => encrypt_params('https://www.instagram.com/oauth/authorize?force_authentication=1&client_id='.env('INSTAGRAM_APP_ID', "").'&redirect_uri='.env('INSTAGRAM_SUCCESS_REDIRECT', '').'&scope=user_profile,user_media&response_type=code')
        ]) !!}
  </script>
  <!-- Named routes -->
  @routes()
</head>

<body class="@yield('body_class')">
  @yield('body') @stack('scripts')
</body>

</html>
