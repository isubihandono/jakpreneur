<template>
  <div>
    <section id="page-title" class="dark page-title-classic" style="background: url(/images/pattern/pattern10.png)">
      <div class="container">
        <div class="page-title text-center">
          <h2 class="text-center">Lupa Password?</h2>
        </div>
      </div>
    </section>
    <section id="page-content">
      <div class="container">
        <b-row>
          <b-col sm="6" offset-sm="3">
            <ve-loading :active="isLoading" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading>
            <transition name="slideRight" appear>
              <b-form @submit.prevent="kirimPassword" :class="{'needs-validation': true}" :novalidate="true">
                <div class="form-group">
                  <p class="center">Untuk mendapatkan password baru, masukkan username/nik anda.</p>
                  <input v-model="username" name="username" v-validate="'ada'" data-vv-delay="500" :class="{'form-control': true, 'form-white': true, 'placeholder': true, 'is-invalid': errors.has('username')}" type="text" placeholder="Username/NIK anda..." v-cloak required>
                  <div v-show="errors.has('username')" class="invalid-feedback" v-cloak>{{ errors.first('username') }}</div>
                </div>
                <div class="text-center">
                  <button v-show="vvfields.username && vvfields.username.valid" type="submit" class="btn btn-default" v-cloak>Kirim Password Baru</button>
                </div>
              </b-form>
            </transition>
          </b-col>
        </b-row>
      </div>
    </section>
  </div>
</template>

<script>
import {
  Validator
} from 'vee-validate'

const RESET_LINK_SENT = 'password.sent'

export default {
  name: 'WebForgotPassword',
  data() {
    return {
      isLoading: false,
      username: null
    }
  },
  created() {
    let vm = this
    const isExist = value => {
      //call api check username if exist
      return this.$http
        .post(this.$app.route('auth.username.exist'), {
          username: vm.username
        })
        .then(response => {
          return response.data
        })
      // .catch(error => {
      //   console.log(error.response)
      // })
    }

    Validator.extend('ada', {
      validate: isExist,
      getMessage: (field, params, data) =>
        (data && data.message) || 'Something went wrong'
    },{
      immediate: false
    })
  },
  methods: {
    async kirimPassword(e) {
      let vm = this
      this.isLoading = true
      //validate data
      let isValid = await this.$validator.validateAll()
      if (!isValid) {
        this.$app.noty.error(
          'Isian belum bisa diproses! Silahkan perbaiki lagi.'
        )
        this.isLoading = false
        return
      }

      //send reset password link
      let {
        data
      } = await this.$http
        .post(this.$app.route('auth.password.email'), {
          username: this.username
        })
        .catch(error => {
          if (error.response)
            vm.$app.alert.error(
              'Maaf permintaan anda tidak bisa kami proses. Pastikan username anda valid dan aktif. ' +
              error.response.statusText
            )
        })
        .finally(() => {
          vm.isLoading = false
        })

      if (data.status == RESET_LINK_SENT) {
        vm.$app.alert.success(data.message)
        // reset state, flags and clears errors.
        vm.$nextTick(() => {
          vm.username = ''
          vm.$validator.reset()
        })
        vm.$router.go(-1) //go back
        return
      }
      vm.$app.alert.error(data.message)
    }
  }
}
</script>
