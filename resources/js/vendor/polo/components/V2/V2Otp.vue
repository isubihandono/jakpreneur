<template>
  <div>
    <ve-loading
      :active="isLoading"
      :is-full-screen="false"
      spinner="spinner"
      color="#f46a46"
      size="65"
    ></ve-loading>
    <b-modal
      title=""
      size="lg"
      class=""
      id="modal-otp"
      hide-header
      hide-footer
      no-enforce-focus
      no-close-on-backdrop
      centered
      v-model="showModal"
      v-if="showotp"
    >
      <div class="info-rekrutmen text-center m-3 shadow">
        <div class="d-flex justify-content-center align-items-center">
          <div class="p-2">
            <h4 class="mb-1">Verifikasi OTP Whatsapp</h4>
            <p class="mb-1" v-if="deskripsi != null">{{ deskripsi }}</p>
            <h4 class="jakpreneur-color mb-1">
              Masukkan Kode OTP yang telah dikirim ke {{ model.ponsel }}
            </h4>
            <!-- <h5>Untuk melakukan login rekrutmen silahkan login melalui menu rekrutmen</h5> -->
            <br />
            <div style="display: flex; flex-direction: row">
              <v-otp-input
                ref="otpInput"
                input-classes="otp-input"
                separator="-"
                :num-inputs="6"
                :should-auto-focus="true"
                :is-input-num="true"
                @on-complete="handleOnComplete"
              />
              <button
                @click="handleClearInput()"
                class="btn btn-md btn-success"
              >
                <i class="fe fe-trash"></i> Reset
              </button>
              <button
                @click="resendOTP()"
                v-show="countDownOver"
                class="btn btn-md btn-primary"
              >
                <i class="fe fe-send"></i> Resend OTP
              </button>
            </div>
          </div>
        </div>
        <div class="mt-4">
          <Countdown
            :date="end"
            @onFinish="finish()"
            v-if="!countDownOver"
          ></Countdown>
          <i class="text-warning"
            >Mohon untuk menunggu, jika kode OTP belum anda terima.</i
          >
          <br />
          <b-button
            v-show="countDownOver"
            class="mt-4"
            pill
            variant="outline-jakpreneur"
            @click="CancelOTP()"
            >Batal</b-button
          >
          <!-- <b-button pill variant="jakpreneur" :to="{name:'rekrutmen_login'}">Verifikasi</b-button> -->
        </div>
      </div>
    </b-modal>
  </div>
</template>

<script>
import Countdown from './Countdown.vue'
export default {
  name: 'V2Otp',
  components: {
    Countdown,
  },
  props: ['phone', 'showotp', 'deskripsi'],
  data() {
    return {
      isLoading: false,
      deskrpsi: this.$props.deskripsi ? this.$props.deskripsi : null,
      countDownOver: false,
      end: null,
      dataOTP: null,
      showModal: false,
      model: {
        ponsel: this.phone,
      },
    }
  },
  methods: {
    onShow() {
      //modal popup
      this.showModal = true
      this.GenerateOTP(false)
    },
    finish() {
      this.countDownOver = true
    },
    //Generate OTP
    async GenerateOTP(resend) {
      this.countDownOver = false
      this.end = new Date(new Date().getTime() + 3 * 60 * 1000)
      let modelData = { resend: resend, ponsel: this.phone }

      let { data } = await this.$http
        .post(this.$app.route('api.otp.whatsapp'), modelData)
        .catch((error) => {
          if (error.response && error.response.status === 422) {
            //validation failed
            vm.$app.error(
              'Ada isian yang harus diperbaiki! ' + error.response.message
            )
          } else if (error.response.status === 419) {
            vm.$app.error(
              'Session Expire! Coba Refresh Kembali Halaman Web Ini.'
            )
          } else {
            vm.$app.error(error)
          }
        })
        .finally(() => {})

      // console.log(data);
    },

    //Resend OTP
    resendOTP() {
      this.GenerateOTP(true)
      this.countDownOver = false
    },

    //OTP
    CancelOTP() {
      //modal close
      this.showModal = false
      this.$props.showotp = false
    },

    async handleOnComplete(value) {
      let vm = this
      this.isLoading = true
      const response = await this.$http.get(
        this.$app.route('api.otp.verify.whatsapp', {
          ponsel: this.phone,
          token: value,
        })
      )
      // JSON responses are automatically parsed.
      this.isLoading = false
      if (response.data.valid == 'success') {
        this.$app.swal({
          title: 'Berhasil!',
          text: 'Verifikasi OTP Berhasil.',
          type: 'success',
        })
        this.$emit('resultotp', response.data)
      } else if (response.data.valid == 'expired') {
        this.$app.swal({
          title: 'Gagal!',
          text: 'Kode OTP sudah kadaluarsa.',
          type: 'error',
        })
        this.$emit('resultotp', response.data)
      } else {
        this.$app.error('Kode OTP Salah')
      }
    },

    handleClearInput() {
      this.$refs.otpInput.clearInput()
    },
  },
}
</script>

<style>
</style>
