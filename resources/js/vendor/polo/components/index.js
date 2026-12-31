import Vue from 'vue'

import Header from './Header.vue'
// import Header from './V2/V2Header.vue'
import Footer from './Footer.vue'
import NewsItem from './NewsItem.vue'
import NewsOne from './NewsOne.vue'
import Program from './Program.vue'
// import About from './About.vue'
// import AboutItem from './AboutItem.vue'
import Slider from './Slider.vue'
import NotFound from './NotFound.vue'
import Login from './Login.vue'
import FrontViewReaktivasi from './FrontViewReaktivasi.vue'
import Daftar from './V2/NewDaftar.vue'
import HubungiKami from './HubungiKami.vue'
import MendaftarSeleksiPendamping from './MendaftarSeleksiPendamping.vue'
import Faq from './Faq.vue'
import KatalogJenisUsahaList from './V2/V2KatalogJenisUsaha.vue'
import OTP from './V2/V2Otp.vue'

//Plugin
import OtpInput from "@bachdgvn/vue-otp-input"


// Register components with vue
Vue.component('Header', Header)
Vue.component('Footer', Footer)
Vue.component('NotFound', NotFound)
Vue.component('NewsItem', NewsItem)
Vue.component('Program', Program)
Vue.component('Slider', Slider)
Vue.component('Login', Login)
Vue.component('FrontViewReaktivasi', FrontViewReaktivasi)
Vue.component('Daftar', Daftar)
Vue.component('HubungiKami', HubungiKami)
Vue.component('KatalogJenisUsahaList', KatalogJenisUsahaList)
// Vue.component('About', About)
// Vue.component('AboutItem', AboutItem)
Vue.component('MendaftarSeleksiPendamping', MendaftarSeleksiPendamping)
Vue.component('Faq', Faq)
Vue.component('NewsOne', NewsOne)
Vue.component('Otp', OTP)
//Plugin
Vue.component("v-otp-input", OtpInput)
