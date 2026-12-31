<template>
  <div class="container">
    <div class="row">
      <div class="col-md-12 col-lg-6 mx-auto">
        <transition name="zoom" appear>
          <b-card>
            <ve-loading :active="loading" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading>
            <b-form @submit.prevent="onSubmit" :novalidate="true" autocomplete="off">
              <b-form-group
                horizontal
                :label-cols="4"
                label="Password Sekarang"
                label-for="old_password"
              >
                <b-form-input
                  v-validate="'required'"
                  name="old_password"
                  id="old_password"
                  type="password"
                  v-model="model.old_password"
                  :class="{'is-invalid': errors.has('old_password')}"
                  required
                ></b-form-input>
                <div
                  v-show="errors.has('old_password')"
                  class="invalid-feedback"
                  v-cloak
                >{{ errors.first('old_password') }}</div>
              </b-form-group>

              <b-form-group horizontal :label-cols="4" label="Password Baru" label-for="password">
                <vue-password
                  v-validate="'required|min:3'"
                  data-vv-name="password"
                  data-vv-as="Password minimal 3 karakter!"
                  name="password"
                  type="password"
                  id="password"
                  v-model="model.password"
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
                <div class="col-md-8 ml-auto mt-2">
                  <button type="submit" class="btn btn-primary btn-block" :disabled="loading">Ganti Password</button>
                </div>
              </div>
            </b-form>
          </b-card>
        </transition>
      </div>
    </div>
  </div>
</template>

<script>
const VuePassword = () =>
  import(/* webpackChunkName: "backend-password" */ 'vue-password')

export default {
  name: 'GantiPassword',
  components: {
    'vue-password': VuePassword
  },
  props: {
    uid: {
      //user id dalam format slug_path
      type: String,
      default: ''
    }
  },
  data() {
    return {
      current_password: '',
      password: '',
      passwordStrength: 0,
      scores: {
        'Very Weak': 0,
        Weak: 1,
        Medium: 2,
        Strong: 3,
        'Very Strong': 4
      },
      loading: false,
      model: {
        old_passsword: null,
        password: null,
        password_confirmation: null
      }
    }
  },
  watch: {
    password: function(val, old) {
      let status = document.getElementsByClassName('VuePassword__Message')[0]
        .innerHTML
      this.passwordStrength = this.scores[status]
      this.model.password_confirmation = val
    }
  },
  methods: {
    async onSubmit(e) {
      let vm = this
      this.loading = true

      let isValid = await this.$validator.validateAll()

      if (!isValid) {
        this.$app.noty.error(
          'Isian belum bisa diproses! Silahkan perbaiki lagi. ' +
            (this.errors.has('old_password') ? this.errors.first('old_password') : '') +
            ' ' +
            (this.errors.has('password') ? this.errors.first('password') : '')
        )
        this.loading = false
        return
      }

      try {
        let frm = new FormData()
        frm.append('_method', 'PATCH') //ini perlu diset diawal untuk mengantisipasi data yang banyak

        let formData = this.$app.objectToFormData(this.model, frm)

        let { data } = await this.$http
          .post(this.$app.route('user.password.change'), formData)
          .catch(error => {
            vm.$app.errorAlert(error)
            return {data: error}
            // return {
            //   data: {
            //     status: 'failed',
            //     message: 'Maaf ubah password tidak bisa kami proses. Pastikan password sekarang anda benar!'
            //   }
            // }
          })
          .finally(() => {
            vm.loading = false
          })

        if (data && data.status == 'success') {
          vm.$app.noty.success(data.message)
          // reset state, flags and clears errors.
          vm.$nextTick(() => {
            vm.errors.clear()
            vm.$validator.reset()
            vm.$router.push({name: 'home'})
          })
          return
        }
        // vm.$app.alert.error(data.message)
      } catch (error) {
        vm.$app.errorAlert(error)
        vm.loading = false
      }
    }
  }
}
</script>

<style>
</style>
