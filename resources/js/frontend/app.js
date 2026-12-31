import loadClientScripts from './load-client-scripts'
// import './load-client-scripts'

// Vue & axios
import Vue from 'vue'
import { axios } from '../axios-config'

import 'babel-polyfill'
import BootstrapVue from 'bootstrap-vue/dist/bootstrap-vue.esm'
import VueMasonry from 'vue-masonry-css'

import 'bootstrap/dist/css/bootstrap.css'
import 'bootstrap-vue/dist/bootstrap-vue.css'
import 'vue2-animate/dist/vue2-animate.min.css'

import '../vendor/polo/components'
import VueElementLoading from 'vue-element-loading'
import VeeValidate, { Validator } from 'vee-validate'
import id from 'vee-validate/dist/locale/id';

import VueScrollactive from 'vue-scrollactive'
import { VueMaskDirective } from 'v-mask'
import Lightbox from 'vue-pure-lightbox'

import { createLocales } from '../vue-i18n-config'
import { createRouter } from './router'
import { createStore } from './store'
import vueNumeralFilterInstaller from 'vue-numeral-filter'
import numeral from 'numeral'

import '../backend/_filter'
import App from './App.vue'
import Noty from 'noty'
import VueMatomo from 'vue-matomo'
import SelectorSkpd from '../components/SelectorSkpd'
import ResetForm from '../vendor/polo/components/ResetForm.vue'
import DataTable from '../backend/components/Plugins/DataTable'
import DataTables from '../backend/components/Plugins/DataTables'
import DataTableList from '../backend/components/Plugins/DataTableList'
import ErrorMessage from '../components/error/ErrorMessage.vue'
import VueMq from 'vue-mq'
import VueSelect from 'vue-select'
import Loading from "@/backend/components/Loading"
import VueNumber from 'vue-number-animation'
import VueCurrencyInput from 'vue-currency-input'
import ReadMore from 'vue-read-more';

// AOS
import AOS from 'aos'
import 'aos/dist/aos.css'

numeral.register('locale', 'id', {
    delimiters: {
        thousands: '.',
        decimal: ','
    },
    abbreviations: {
        thousand: 'ribu',
        million: 'juta',
        billion: 'milyar',
        trillion: 'trilyun'
    },
    ordinal: function(number) {
        return number === 1 ? '' : ''
    },
    currency: {
        symbol: 'Rp. '
    }
})

window._token = document.head.querySelector('meta[name="csrf-token"]').content

// Bootstrap 4 Vue
Vue.use(BootstrapVue)

Vue.use(vueNumeralFilterInstaller, { locale: 'id' })

// input validation
const vvConfig = {
    locale: 'id',
    fieldsBagName: 'vvfields'
}
Vue.use(VeeValidate, vvConfig)
Validator.localize('id', id);

Vue.use(VueScrollactive);

Vue.use(ReadMore);
Vue.use(VueNumber)
// Bootstrap 3 Vue
// Vue.use(uiv)

// grid-layout arrangment
Vue.use(VueMasonry)
Vue.use(Lightbox)

Vue.component('ve-loading', VueElementLoading)
Vue.directive('mask', VueMaskDirective)

Vue.component('b-datatable-list', DataTableList)
Vue.component('selector-skpd', SelectorSkpd)
Vue.component('reset-password-form', ResetForm)
Vue.component('b-datatable', DataTable)
Vue.component('b-datatables', DataTables)
Vue.component('v-select2', VueSelect)
Vue.component('error-message', ErrorMessage)
Vue.component('skeleton-loading', Loading)
Vue.use(VueCurrencyInput, {
    globalOptions: {
      locale: 'id',
      currency: 'IDR',
      allowNegative: false
    },
  })

export function createApp() {
    const i18n = createLocales(window.locale)
    const router = createRouter(window.settings.frontend)
    const store = createStore(window.route)

    /**
     * Server-side settings
     */
    Vue.prototype.$app = window.settings
    Vue.prototype.$http = axios
    Vue.prototype.$app.swal = window.swal

    /**
     * Server-side named routes function router
     */
    Vue.prototype.$app.route = window.route

    Vue.prototype.isEmptyObject = function(obj) {
        for (var key in obj) {
            if (obj.hasOwnProperty(key)) return false
        }
        return true
    }

    /**
     * Object to FormData converter
     */
    let objectToFormData = (obj, form, namespace) => {
        let fd = form || new FormData()

        for (let property in obj) {
            if (!obj.hasOwnProperty(property)) {
                continue
            }

            let formKey = namespace ? `${namespace}[${property}]` : property

            if (obj[property] === null) {
                fd.append(formKey, '')
                continue
            }
            if (typeof obj[property] === 'boolean') {
                fd.append(formKey, obj[property] ? '1' : '0')
                continue
            }
            if (obj[property] instanceof Date) {
                fd.append(formKey, obj[property].toISOString())
                continue
            }
            if (
                typeof obj[property] === 'object' &&
                !(obj[property] instanceof File)
            ) {
                objectToFormData(obj[property], fd, formKey)
                continue
            }
            fd.append(formKey, obj[property])
        }

        return fd
    }

    Vue.prototype.$app.objectToFormData = objectToFormData

    /**
     * Notifications
     */
    let noty = (type, text) => {
        new Noty({
            layout: 'topCenter',
            theme: 'bootstrap-v4',
            timeout: 4800,
            text,
            type
        }).show()
    }

    Vue.prototype.$app.noty = {
        alert: text => {
            noty('alert', text)
        },
        success: text => {
            noty('success', text)
        },
        error: text => {
            noty('error', text)
        },
        warning: text => {
            noty('warning', text)
        },
        info: text => {
            noty('info', text)
        }
    }

    Vue.prototype.$app.alert = {
        question: text => {
            window.swal('', text, 'question')
        },
        success: text => {
            window.swal('SUKSES', text, 'success')
        },
        error: text => {
            window.swal('ERROR', text, 'error')
        },
        warning: text => {
            window.swal('PERINGATAN', text, 'warning')
        },
        info: text => {
            window.swal('INFO', text, 'info')
        }
    }

    Vue.prototype.$app.errorAlert = error => {
        if (typeof error == 'string' || error instanceof String) {
            window.swal('ERROR', error, 'error')
            return
        }

        if (error.response) {
            // Not allowed error
            if (error.response.status === 403) {
                window.swal('ERROR', i18n.t('exceptions.unauthorized'), 'error')
                return
            }

            // Domain error
            if (error.response.data !== undefined) {
                window.swal('ERROR', error.response.data.message, 'error')
                return
            }
        }

        // Generic error
        window.swal('ERROR', i18n.t('exceptions.general'), 'error')
    }

    Vue.prototype.$app.error = error => {
        if (typeof error == 'string' || error instanceof String) {
            noty('error', error)
            return
        }

        if (error.response) {
            // Not allowed error
            if (error.response.status === 403) {
                noty('error', i18n.t('exceptions.unauthorized'))
                return
            }

            // Not allowed error
            if (error.response.status === 422) {
                noty('error', 'Validation Error')
                return
            }

            // Domain error
            if (error.response.data.error !== undefined) {
                noty('error', error.response.data.message)
                return
            }
        }

        // Generic error
        noty('error', i18n.t('exceptions.general'))
    }

    // Vue matomo
    Vue.use(VueMatomo, {
        host: window.settings.analyticUrl,
        siteId: window.settings.analyticSiteID,
        trackerFileName: 'matomo',
        router: router,
        enableLinkTracking: true,
        requireConsent: false,
        trackInitialView: true,
        disableCookies: false,
        enableHeartBeatTimer: true,
        heartBeatTimerInterval: 15,
        debug: false,
        userId: undefined
    });

    const app = new Vue({
        router,
        store,
        i18n,
        created () {
          AOS.init()
        },
        render: h => h(App)
    })

    return {
        app
    }
}

Vue.use(VueMq, {
    breakpoints: {
        mobile: 415,
        tablet: 770,
        laptop: 1440,
        desktop: Infinity,
    }
})

//enable chrome devtools
Vue.config.devtools = true

// Vue.config.productionTip = false

// Load Client Scripts
loadClientScripts(createApp)

// Init App
// if (document.getElementById('app') !== null) {
//   const { app } = createApp()
//   app.$mount('#app')
// }
