import './load-client-scripts'

// Vue & axios
import Vue from 'vue'
import { axios } from '../axios-config'

import 'babel-polyfill'
import BootstrapVue from 'bootstrap-vue/dist/bootstrap-vue'
import VeeValidate, { Validator } from 'vee-validate'
import id from 'vee-validate/dist/locale/id';

import VueElementLoading from 'vue-element-loading'
import vueNumeralFilterInstaller from 'vue-numeral-filter'
import Lightbox from 'vue-pure-lightbox'
import VueLazyLoad from 'vue-lazyload'
import DatePicker from 'vuejs-datepicker';
import ReadMore from 'vue-read-more';

// Vendor plugins components
import '../vendor/coreui/components'
import DataTable from './components/Plugins/DataTable'
import DataTables from './components/Plugins/DataTables'
import DataTableMaxPage from './components/Plugins/DataTableMaxPage'
import DataTablesMaxPage from './components/Plugins/DataTablesMaxPage'
import RichTextEditor from './components/Plugins/RichTextEditor'
import DateTimePicker from './components/Plugins/DateTimePicker'
import DataListMobile from './components/Plugins/DataListMobile'
import DataTableNew from './components/Plugins/DataTableNew'
import Switch from './components/Plugins/Switch'
import vSelect from './components/Plugins/Select'
import VueSelect from 'vue-select'
import VueMultiSelect from 'vue-multiselect'
import VueTagsInput from '@johmun/vue-tags-input'
import 'vue-multiselect/dist/vue-multiselect.min.css'
import VueNumeric from 'vue-numeric'
import VueCurrencyInput from 'vue-currency-input'
import VModal from 'vue-js-modal'
import 'vue2-animate/dist/vue2-animate.min.css'
import VueHtml2Canvas from 'vue-html2canvas'
import { createRouter } from './router'
import { createStore } from './store'
import { createLocales } from '../vue-i18n-config'
import 'flatpickr/dist/plugins/monthSelect/style.css'

import App from './App.vue'
import Noty from 'noty'
import VueMatomo from 'vue-matomo'
import VueMq from 'vue-mq'
var infiniteScroll = require('vue-infinite-scroll');
import VueBottomSheet from "@webzlodimir/vue-bottom-sheet";

//global filter
import './_filter'
import { VueMaskDirective } from 'v-mask'
import numeral from 'numeral'
import initProgress from '../progressbar'

//passport
import Clients from '../components/passport/Clients'
import AuthorizedClients from '../components/passport/AuthorizedClients'
import PersonalAccessTokens from '../components/passport/PersonalAccessTokens'
import SelectorSkpd from '../components/SelectorSkpd'
import SelectorPelatihan from '../components/SelectorPelatihan'
import SelectorPelatihanKolaborator from '../components/SelectorPelatihanKolaborator'
import InvalidFeedback from './views/parts/InvalidFeedback'
import ErrorMessage from '../components/error/ErrorMessage.vue'

numeral.register('locale', 'id', {
  delimiters: {
    thousands: '.',
    decimal: ','
  },
  abbreviations: {
    thousand: ' Ribu',
    million: ' Juta',
    billion: ' Milyar',
    trillion: ' Trilyun'
  },
  ordinal: function(number) {
    return number === 1 ? '' : ''
  },
  currency: {
    symbol: 'Rp. '
  }
})

window._token = document.head.querySelector('meta[name="csrf-token"]').content

// Bootstrap Vue
Vue.use(BootstrapVue)

Vue.use(VModal, { componentName: 'v-modal', dialog: true })

// form validation
Vue.use(VeeValidate, { locale: 'id', fieldsBagName: 'vvfields' })
Validator.localize('id', id);

// input mask for numeric
Vue.use(VueNumeric)

Vue.use(VueCurrencyInput, {
  globalOptions: {
    locale: 'id',
    currency: 'IDR',
    allowNegative: false
  },
})
Vue.use(vueNumeralFilterInstaller, { locale: 'id' })
Vue.use(VueLazyLoad)
Vue.use(Lightbox)
Vue.use(VueHtml2Canvas)
Vue.use(VueTagsInput)
Vue.use(infiniteScroll)
Vue.use(ReadMore)
// Vue.use(VueBottomSheet);

// spinner loading
Vue.component('ve-loading', VueElementLoading)

// vue-select
Vue.component('v-select', vSelect)
Vue.component('v-select2', VueSelect)
Vue.component('v-multiselect', VueMultiSelect)

// Custom components
Vue.component('c-switch', Switch)
Vue.component('p-datepicker', DatePicker)
Vue.component('p-datetimepicker', DateTimePicker)
Vue.component('p-richtexteditor', RichTextEditor)
Vue.component('b-datatable', DataTable)
Vue.component('b-datatables', DataTables)
Vue.component('b-datatables-mp', DataTablesMaxPage)
Vue.component('b-datatable-mp', DataTableMaxPage)
Vue.component('data-list-mobile', DataListMobile)
Vue.component('data-table-new', DataTableNew)
Vue.component('selector-skpd', SelectorSkpd)
Vue.component('selector-pelatihan', SelectorPelatihan)
Vue.component('selector-pelatihan-kolaborator', SelectorPelatihanKolaborator)
Vue.component('invalid-feedback', InvalidFeedback)
Vue.component('error-message', ErrorMessage)
Vue.component('vue-bottom-sheet', VueBottomSheet)

Vue.component(
  'passport-clients',
  Clients
);

Vue.component(
  'passport-authorized-clients',
  AuthorizedClients
);

Vue.component(
  'passport-personal-access-tokens',
  PersonalAccessTokens
);

Vue.directive('mask', VueMaskDirective)

export function createApp() {
  // Init router and store
  const i18n = createLocales(window.settings.locale)
  // jika ada route yg sebelumnya diklik maka redirect ke route tersebut
  let hasRedirect = window.hasOwnProperty('redirectTo')
  let home = hasRedirect && (typeof(window.redirectTo) !== 'undefined' && window.redirectTo !== null) ? window.redirectTo : window.settings.homeRoute
  const router = createRouter(
    window.settings.adminHomePath,
    i18n,
    home
  )
  const store = createStore(window.route)

  /**
   * Server-side settings
   */
  Vue.prototype.$app = window.settings
  Vue.prototype.$http = axios
  Vue.prototype.$app.swal = window.swal
  Vue.prototype._ = window._

  Vue.prototype.isEmptyObject = function(obj) {
    for (var key in obj) {
      if (obj.hasOwnProperty(key)) return false
    }
    return true
  }

  /**
   * Server-side named routes function router
   */
  Vue.prototype.$app.route = window.route

  /**
   * Client-side permissions
   */
  if (Vue.prototype.$app.user) {
    Vue.prototype.$app.user.can = permission => {
      if (Vue.prototype.$app.user.id === 1) {
        return true
      }
      return Vue.prototype.$app.permissions.includes(permission)
    }

    Vue.prototype.$app.user.hasRole = role => {
      return Vue.prototype.$app.user.roles.find(obj => obj.name == role)
    }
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
      timeout: 3450,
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

      // Domain error
      if (error.response.data.error !== undefined) {
        noty('error', error.response.data.message)
        return
      }
    }

    // Generic error
    noty('error', (process.env.NODE_ENV === 'production') ? i18n.t('exceptions.general') : error.toString())
   }

  router.beforeEach((to, from, next) => {
    document.title = `${to.meta.label} | ${window.settings.appName}`
    next()
  })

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

  // media query
  Vue.use(VueMq, {
    breakpoints: {
      mobile: 415,
      tablet: 768,
      laptop: 1440,
      desktop: Infinity,
    }
  })

  //NProgress plugin init
  initProgress(router)

  const app = new Vue({
    router,
    store,
    i18n,
    render: h => h(App)
  })

  return { app, router, store }
}

// Init App
if (document.getElementById('app') !== null) {
  const { app } = createApp()
  window.vm = app
  app.$mount('#app')
}
