import axios from 'axios'
// import swal from 'sweetalert2'
import objectToFormData from '../js/libs/objectToFormData'

/**
 * Axios config
 */
axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest'

// Request interceptor
const requestInterceptor = function (config) {
  config.transformRequest = [(data, headers) => {
    if (data instanceof FormData) return data;
    // transform the data
    return objectToFormData(data);
  }];

  return config;
};

// Add request interceptor
axios.interceptors.request.use(requestInterceptor);

axios.interceptors.response.use(
  response => {
    catchSupportId(response)
    return response
  },
  error => {
    return Promise.reject(responseValidate(error))
  }
)

function responseValidate(error) {
  if (!error.response) {
    return 'server not responding'
  }
  if (error.response.status == 401) {
    window.location.href = '/login' //just redirect to login page
    return 'API Token Expire'
  }
  if (error.response.status == 403) { //not authorized
    return 'Access Denied'
  }
  if (error.response.status == 419) { //session expire
    window.location.href = '/login' //just redirect to login page
    return 'Refresh page!'  //CSRF Token Expoire
    // return 'Security Token Expire! Refresh this page.'  //CSRF Token Expoire
  }

  // Validation errors
  if (error.response.status === 422) {
    return error.response.data
  }

  if (error.response.status == 500) { //server error
    // vm.$app.error('Terjadi error di aplikasi! ' + _.get(error.response, 'data.message'))
    // swal({
    //   title: 'Terjadi error di aplikasi!',
    //   type: 'warning',
    //   html: '<div class="card card-body">'
    //     +_.get(error.response, 'data.message')
    //   +'</div>',
    //   showCloseButton: true,
    //   showCancelButton: false,
    // })
    return _.get(error.response, 'data.message','Terjadi error di aplikasi!')
  }

  //custom error response
  if (!_.isEmpty(error.response.data)) {
    return error.response.data
  }

  // if (error.response) {
  //   return status[error.response.status]
  // }

  return error
}

function catchSupportId({ status, data }) {
  if (
    status == '200'
    && JSON.stringify(data).toLowerCase().includes('the requested url was rejected')
  ) {
    const { title, text } = strippingSupportIdResponse(data)
    window.swal(title, text, 'error')
  }
}

function strippingSupportIdResponse(html) {
  let title = 'Request Rejected',
    tail = '[Go Back]',
    temp = document.createElement('div')

  temp.innerHTML = html
  let cleanText = temp.textContent || temp.innerText
  return {
    title,
    text: cleanText
      .replace(title, '')
      .replace(tail, '')
      .split('.')
      .map((text, idx, row) => idx == row.length - 1
        ? `<br><br><strong style="color: #0a6ebd">${text}</strong>`
        : `${text}. `
      )
      .join('')
  }
}

let token = document.head.querySelector('meta[name="csrf-token"]')

if (token) {
  axios.defaults.headers.common['X-CSRF-TOKEN'] = token.content
}

export { axios }
