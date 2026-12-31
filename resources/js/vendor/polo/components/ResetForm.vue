<template>
  <div>
    <b-form
      @submit.prevent="action"
      :novalidate="true"
      class="form-grey-fields pl-4 pr-4"
    >
      <ve-loading :active="loading" :is-full-screen="false" spinner="spinner" color="#f46a46" size="36"></ve-loading>
      <b-alert style="border-radius:10px" :show="message" :variant="valid ? 'success' : 'danger'">{{ message }}</b-alert>
      <keep-alive>
        <b-form-group id="field1" label="Masukan NIK" label-for="nik" v-if="step==1">
          <b-form-input
            v-if="step==1"
            v-validate="'required|numeric'"
            data-vv-name="nik"
            data-vv-as="Nomor Induk Kependudukan"
            data-vv-delay="600"
            id="nik"
            v-mask="'################'"
            v-model.trim="model.nik"
            :class="{ 'is-invalid': errors.has('nik') }"
            required
          ></b-form-input>
          <div v-show="errors.has('nik')" class="invalid-feedback" v-cloak>
            {{ errors.first('nik') }}
          </div>
        </b-form-group>
      </keep-alive>
      <keep-alive>
        <b-form-group id="field2" label="No Kartu Keluarga" label-for="kk" v-if="step==1">
          <b-form-input
            v-if="step==1"
            v-validate="'required|numeric'"
            data-vv-name="kk"
            data-vv-as="Nomor Kartu Keluarga"
            id="kk"
            v-mask="'################'"
            v-model.trim="model.kk"
            :class="{ 'is-invalid': errors.has('kk') }"
            required
          ></b-form-input>
          <div v-show="errors.has('kk')" class="invalid-feedback" v-cloak>
            {{ errors.first('kk') }}
          </div>
        </b-form-group>
      </keep-alive>
      <keep-alive>
        <b-form-group id="password" label="Masukan Password Baru Anda" label-for="password" v-if="step==2">
          <b-form-input
            ref="password"
            v-if="step==2"
            v-validate="'required|min:6'"
            data-vv-name="password"
            data-vv-as="Password"
            data-vv-delay="600"
            id="password"
            type="password"
            name="password"
            v-model.trim="model.password"
            :class="{ 'is-invalid': errors.has('password') }"
            required
          ></b-form-input>
          <div v-show="errors.has('password')" class="invalid-feedback" v-cloak>
            {{ errors.first('password') }}
          </div>
        </b-form-group>
      </keep-alive>
      <keep-alive>
        <b-form-group id="password_confirm" label="Masukan Kembali Password Anda" label-for="password_confirm" v-if="step==2">
          <b-form-input
            v-if="step==2"
            v-validate="'required|confirmed:password|min:6'"
            data-vv-name="password_confirm"
            data-vv-as="Konfirmasi Password"
            data-vv-delay="600"
            name="password_confirm"
            id="password_confirm"
            type="password"
            v-model.trim="model.password_confirm"
            :class="{ 'is-invalid': errors.has('password_confirm') }"
            required
          ></b-form-input>
          <div v-show="errors.has('password_confirm')" class="invalid-feedback" v-cloak>
            {{ errors.first('password_confirm') }}
          </div>
        </b-form-group>
      </keep-alive>
      <b-form-group class="text-right mb-3">
        <!-- <b-button v-if="step==2" variant="info" pill @click="goBack()" class="mr-2">Kembali</b-button> -->
        <b-button variant="danger" pill type="submit">{{ step==1 ? 'Cek Data' : 'Ubah Password' }}</b-button>
      </b-form-group>
    </b-form>
  </div>
</template>

<script>
import Hashids from 'hashids'

export default {
  name: 'ResetForm',
  props: ['nik', 'kk', 'sid'],
  data() {
    return {
      step: 1,
      loading: false,
      token: null,
      message: null,
      valid: null,
      model: {
        nik: null,
        kk: null,
        password: null,
        password_confirm: null,
      }
    }
  },
  created() {
    this.model.nik = this.nik
    this.model.kk = this.kk
  },
  methods: {
    generateToken(str){
      let salt = window._token;
      const hashids = new Hashids(salt, 5) // pad to length 10
      var hex = Buffer(str).toString('hex');
      let encoded = hashids.encodeHex(hex)
      return encoded
    },
    async goBack() {
      this.step=1
      this.$validator.reset();
    },
    async action() {
      let isValid = await this.$validator.validateAll()
      if(isValid) {
        if(this.step==1) {
          this.token = this.generateToken(JSON.stringify(this.model))
          this.checkNikKK()
        }
        if(this.step==2) {
          this.changePassword()
        }
      }
    },
    async changePassword() {
      if(!this.model.password && !this.model.password_confirm) return false
      this.token = this.generateToken(JSON.stringify(this.model))

      this.loading = true
      let { data } = await this.$http.post(
        this.$app.route('auth.password.rekrutment_reset'),
        {
          token_: this.token
        }
      )
      if(data.status == 'success') {
        let routing = this.$app.route('admin.rekrutmen-seleksi.mendaftar', {
          record: this.sid
        })
        let redirectTo = 'rekrutmen-seleksi/mendaftar/'+this.sid

        this.$router.push({ name: 'rekrutmen_login', query: { redirect: redirectTo } })

        this.$app.noty.success(data.message)
        this.$bvModal.hide('modal-reset');
      }
      else {
        this.$app.noty.error(data.message)
      }
      this.loading = false
    },
    async checkNikKK() {
      this.loading = true
      let { data } = await this.$http.post(
        this.$app.route('auth.nikkk.exist'),
        {
          nik: this.model.nik,
          kk: this.model.kk,
          token_: this.token
        }
      )

      if(data.valid) {
        this.step = 2
      }
      this.message = data.data.message
      this.valid = data.valid
      this.loading = false
    }
  }
}
  </script>

  <style lang="scss">
  .form-control {
    border-radius: 5px !important;
  }
  </style>
