@component('mail::message')
{{-- Greeting --}}
@if (! empty($greeting))
# {{ $greeting }}
@else
@if ($level == 'error')
# Whoops!
@else
# @lang('mails.layout.hello')
@endif
@endif

{{-- Intro Lines --}}
@foreach ($introLines as $line)
{{ $line }}

@endforeach

{{-- Action Button --}}
@if (isset($actionText))
<?php
    switch ($level) {
        case 'success':
            $color = 'green';
            break;
        case 'error':
            $color = 'red';
            break;
        default:
            $color = 'orange';
    }
?>
@component('mail::button', ['url' => $actionUrl, 'color' => $color])
{{ $actionText }}
@endcomponent
@endif

{{-- Outro Lines --}}
@foreach ($outroLines as $line)
{{ $line }}

@endforeach

<!-- Salutation -->
@if (! empty($salutation))
{{ $salutation }}
@else
<strong>
Hormat Kami, <br />
Admin Jakpreneur Pemprov DKI Jakarta
</strong>
@endif

<!-- Subcopy -->
@if (isset($actionText))
@component('mail::subcopy')
@lang('mails.layout.trouble', ['action' => $actionText]) [{{ $actionUrl }}]({{ $actionUrl }})
@endcomponent
@endif
@endcomponent
