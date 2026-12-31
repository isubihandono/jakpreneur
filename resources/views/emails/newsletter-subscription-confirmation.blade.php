@component('mail::message')
# Salam sejahtera bersama Jakpreneur!

Kami informasikan bahwa anda telah terdaftar di Newsletter Jakpreneur!

Jika anda hendak mengakhiri langganan Newsletter Jakpreneur, anda dapat klik link berikut [here]({{ url($subscription->unsubscribeUrl) }}) atau anda bisa copy URL dan buka di browser:

{{ url($subscription->unsubscribeUrl) }}

Terimakasih,<br>
Admin Jakpreneur
@endcomponent
