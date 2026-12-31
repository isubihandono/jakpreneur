import '../fontawesome'
import 'nprogress/nprogress.css'
import swal from 'sweetalert2'
import Flatpickr from 'flatpickr'
import FlatpickrLocaleId from 'flatpickr/dist/l10n/id'
// import { faWindows } from '@fortawesome/free-brands-svg-icons'

window.swal = swal
window.Flatpickr = Flatpickr
window.FlatpickrLocale = FlatpickrLocaleId

/**
 * JS Settings App
 */
let jsonSettings = document.querySelector(
  '[data-settings-selector="settings-json"]'
)

function getCookie(name) {
  var v = document.cookie.match('(^|;) ?' + name + '=([^;]*)(;|$)');
  return v ? v[2] : null;
}

let redir = getCookie('RedirectTo')
if (redir !== 'undefined' && redir !== null && redir !== 'null') {
  window.redirectTo = decodeURIComponent(redir)
}

let lv = getCookie('LoginView')
if (lv !== 'undefined' && lv !== null) {
  window.loginView = lv
}else{
  window.loginView = 'normal'
}

window.settings = jsonSettings ? JSON.parse(jsonSettings.textContent) : {}
