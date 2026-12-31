<template>
  <div>
    <ve-loading :active="isLoading" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading>
    <section
      id="page-title"
      class="dark page-title-classic"
      style="background: url(/images/pattern/pattern10.png)"
    >
      <div class="container">
        <div class="page-title text-center">
          <h3>Reset Password</h3>
        </div>
      </div>
    </section>
    <section id="page-content">
      <div class="container">
        <div class="row">
          <div class="col-md-12 col-lg-6 mx-auto">
            <transition name="zoom" appear>
              <b-form @submit.prevent="onSubmit" :novalidate="true" autocomplete="off">
                <b-form-group
                  horizontal
                  :label-cols="4"
                  label-size="sm"
                  label="Username Anda"
                  label-for="username"
                >
                  <b-form-input
                    v-validate="'required'"
                    name="username"
                    id="username"
                    v-model="username"
                    type="text"
                    size="sm"
                    :class="{'is-invalid': errors.has('username')}"
                    required
                  ></b-form-input>
                  <div
                    v-show="errors.has('username')"
                    class="invalid-feedback"
                    v-cloak
                  >{{ errors.first('username') }}</div>
                </b-form-group>

                <b-form-group
                  horizontal
                  :label-cols="4"
                  label-size="sm"
                  label="Password Baru"
                  label-for="password"
                >
                  <vue-password
                    v-validate="'required|min:6'"
                    name="password"
                    type="password"
                    id="password"
                    v-model="password"
                    required
                    autocomplete="new-password"
                    :class="{'is-invalid': errors.has('password')}"
                  ></vue-password>
                  <div
                    v-show="errors.has('password')"
                    :class="{'invalid-feedback': true, 'is-invalid': errors.has('password')}"
                    v-cloak
                  >{{ errors.first('password') }}</div>
                </b-form-group>

                <div class="form-group row">
                  <div class="col-md-8 ml-auto">
                    <button type="submit" class="btn btn-primary">Ganti Password</button>
                  </div>
                </div>
              </b-form>
            </transition>
          </div>
        </div>
      </div>
    </section>
  </div>
</template>

<script>
// import VuePassword from 'vue-password'
const VuePassword = () =>
  import(/* webpackChunkName: "auth-password" */ 'vue-password')

export default {
  name: 'WebResetPassword',
  components: {
    'vue-password': VuePassword
  },
  props: {
    token: {
      type: String,
      default: ''
    }
  },
  data() {
    return {
      username: '',
      password: '',
      passwordStrength: 0,
      scores: {
        'Very Weak': 0,
        Weak: 1,
        Medium: 2,
        Strong: 3,
        'Very Strong': 4
      },
      isLoading: false
    }
  },
  watch: {
    password: function(val, old) {
      let status = document.getElementsByClassName('VuePassword__Message')[0]
        .innerHTML
      this.passwordStrength = this.scores[status]
    }
  },
  methods: {
    async onSubmit(e) {
      let vm = this
      this.isLoading = true

      let isValid = await this.$validator.validateAll()

      if (!isValid) {
        this.$app.alert.error(
          'Isian belum bisa diproses! Silahkan perbaiki lagi. ' +
            this.errors.first('username') +
            ' ' +
            this.errors.first('password')
        )
        this.isLoading = false
        return
      }

      try {
        let model = {
          token: this.token,
          username: this.username,
          password: this.password,
          password_confirmation: this.password
        }
        let frm = new FormData()
        let formData = this.$app.objectToFormData(model, frm)

        let { data } = await this.$http
          .post(this.$app.route('auth.password.reset_post'), formData)
          .catch(error => {
            if (error.response)
              vm.$app.alert.warning(
                'Maaf permintaan anda tidak bisa kami proses. Pastikan username anda valid dan aktif. ' +
                  error.response.statusText
              )
            return {
              data: {
                status: 'failed',
                message: 'Maaf, ganti password tidak bisa dilakukan!'
              }
            }
          })
          .finally(() => {
            vm.isLoading = false
          })

        if (data && data.status == 'success') {
          vm.$app.noty.success(data.message)
          // reset state, flags and clears errors.
          vm.$nextTick(() => {
            vm.errors.clear()
            vm.$validator.reset()
          })
          vm.$router.go('/login') //go to login
          return
        }
        vm.$app.alert.error(data.message)
      } catch (error) {
        // console.log(error)
        vm.$app.alert.error(error)
        vm.isLoading = false
      }
    }
  }
}
</script>

<style>
</style>
