<template>
  <div class="confirmation-registration">
    <!-- <ve-loading :active="loading" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading> -->
    <template v-if="page == 1">
      <div class="text-center">
        <div class="fw-600 mb-1 blck" style="font-size:1.4rem;">Konfirmasi</div>
        <img :src="`/assets/jakpreneur/illustration/confirm.svg`" width="190px">
        <div class="confirm-title">Apakah Nomor <strong>Handphone/Whatsapp</strong> yang Anda masukkan sudah benar?</div>
        <div class="confirm-input-group d-flex no-gutters text-left">
          <b-col cols="8" class="pr-5">
            <b-form-input
            id="ponsel"
            class="mb-0"
            v-model="model.ponsel"
            trim
            size="lg"
            >
          </b-form-input>
        </b-col>
        <b-col cols="4">
          <b-button size="md" class="mb-0 btn-continue w-100" @click="onNextManual()">
            <template v-if="loading">
              <b-spinner small label="Loading"></b-spinner>
            </template>
            <template v-else>
              Selanjutnya
            </template>
          </b-button>
        </b-col>
      </div>
      <div class="cancel-btn mt-4">
        <span class="fs-lg fw-600 jakpreneur-color cursor-pointer" @click="$emit('cancel', model.tempPonsel)">Batal</span>
      </div>
    </div>
  </template>
  <template v-if="page == 2">
    <div class="text-center blck">
      <div class="fw-600 mb-3" style="font-size:1.4rem;">Verifikasi OTP Whatsapp</div>
      <div class="fs-md">Kode OTP terkirim ke <strong>{{ model.ponsel }}</strong></div>
      <div class="text-center my-3">
        <h2>{{ !otp_manual ? 'OTP Tidak Valid' : otp_manual }}</h2>
        <!-- <v-otp-input
        ref="otpInput"
        input-classes="otp-input"
        class="justify-content-center"
        separator="-"
        :num-inputs="6"
        :should-auto-focus="true"
        :is-input-num="true"
        @on-complete="handleOnComplete"
        ></v-otp-input> -->
      </div>
      <div class="countdown-wrapper text-center">
        <template v-if="!countDownOver">
          <countdown :date="end" class="text-center" @onFinish="countDownOver = true"></countdown>
        </template>
        <template v-else>
          <div>&nbsp;</div>
        </template>
        <!-- <span class="fs-sm cursor-pointer" @click="handleClearInput()">Reset</span> -->
      </div>
      <div class="didnt-receive fs-md mt-1">
        <span>OTP tidak diterima?</span>
        <span @click="resendOTP()" class="fw-600 cursor-pointer link-send-again">
          <template v-if="loading">
            <b-spinner small label="Loading"></b-spinner>
          </template>
          <template v-else>
            Kirim Ulang
          </template>
        </span>
      </div>
      <div class="verify-and-process">
        <div class="text-center mt-2">
          <b-badge pill :variant="otp.type" class="px-2 py-1" v-show="otp.show">
            <i class="fe fe-alert-triangle mr-1" v-if="otp.type == 'danger'"></i>
            {{ otp.message }}
          </b-badge>
        </div>
        <b-button size="md" class="mb-0 mt-2 btn-continue" @click="verifyOtp()">
          <template v-if="loadingVerify">
            <b-spinner small label="Loading"></b-spinner>
          </template>
          <template v-else>
            Verifikasi dan Daftar
          </template>
        </b-button>
        <div class="mt-1">
          <span class="fs-sm cursor-pointer fw-600" @click="editPhone()">Ubah Nomor Ponsel?</span>
        </div>
      </div>
    </div>
  </template>
  <template v-if="page == 3">
    <div class="text-center blck">
      <div class="fw-600 mb-2" style="font-size:1.4rem;">Informasi</div>
      <div :class="`icons ${registerStatus}`">
        <i :class="`fe ${registerStatus == 'success' ? 'fe-check' : 'fe-x'}`"></i>
      </div>
      <div class="fs-xl" v-html="messageRegister"></div>
      <div class="verify-and-process">
        <b-button size="sm" class="mb-0 mt-3 btn-continue" @click="onFinish()">
          <template v-if="loading">
            <b-spinner small label="Loading"></b-spinner> Proses Login...
          </template>
          <template v-else>
            {{ registerStatus == 'success' ? 'Selesai & Login' : 'Tutup' }}
          </template>
        </b-button>
      </div>
    </div>
  </template>

  <!-- <b-modal
    id="modal-pendaftaran-peserta"
    class="pendaftaran-peserta"
    v-model="showOTPManual"
    size="xl"
    centered
    no-close-on-backdrop
    no-close-on-esc
    hide-header
    hide-footer
    title="Pendaftaran Peserta Jakpreneur"
    >
  </b-modal> -->

</div>
</template>

<script>
import Countdown from '@/vendor/polo/components/V2/Countdown.vue'

export default {
  name: 'Confirmation',
  components: {
    Countdown,
  },
  props: {
    ponsel: {
      type: [Number, String],
      default: null
    },
    nik: {
      type: [Number, String],
      default: null
    },
    loadingRegister: {
      type: Boolean,
      default: false
    },
    registerStatus: {
      type: String,
      default: ''
    },
    registerCode: {
      type: String,
      default: ''
    },
    messageRegister: {
      type: String,
      default: ''
    }
  },
  data() {
    return {
      loading: false,
      loadingVerify: false,
      page: 1,
      otp_manual: [],
      model: {
        ponsel: null,
        type_otp : 'pendaftaran',
        tempPonsel: null,
        nik : this.nik
      },
      otp: {
        show: false,
        code: null,
        type: 'success',
        message: null
      },
      end: null,
      countDownOver:false
    }
  },
  watch: {
    ponsel: {
      handler(val, old) {
        this.model.ponsel = val
      },
      immediate: true
    },
    registerCode: {
      handler(val, old) {
        if(val) {
          setTimeout(() => {
            this.page = this.page + 1
          }, 250);
        }
      },
      immediate: false
    },
    loadingRegister: {
      handler(val, old) {
        this.loadingVerify = val
      },
      immediate: false
    },
    'model.ponsel': {
      handler(val, old) {
        this.$emit('change', val)
      },
      immediate: false
    },
    'model.nik': {
      handler(val, old) {
        this.$emit('change', val)
      },
      immediate: false
    },
  },
  created() {
    this.model.tempPonsel = this.ponsel
  },
  methods: {
    // onNext() {
      //   this.clickOtp(true)
      //   this.generateOTP(0)
      // },
      onNextManual() {
        this.clickOtp(true)
        this.generateOTP(0)
        // this.otpManual()
      },

      // async otpManual(){
      //   this.loading = true
      //   let { data } = await this.$http
      //   .get(this.$app.route('api.otp.verify.manual', { ponsel: this.model.tempPonsel }))
      //   .finally(() => (this.loading = false))
      //   this.otp_manual = data.data
      // },

      handleClearInput() {
        this.$refs.otpInput.clearInput();
      },
      editPhone() {
        this.page = 1
      },
      resendOTP() {
        this.clickOtp(true)
        this.generateOTP(true)
        this.countDownOver = false
      },

      async clickOtp(e) {
        try {
          let modelData = {
            nik : this.model.nik,
            ponsel: this.model.ponsel,
            type : this.model.type_otp
          }

          let { data } = await this.$http
          .post(this.$app.route('api.click.whatsapp-otp'), modelData)
          .catch(error => {})
          .finally(() => {})
        } catch (error) {
          this.$app.error(error)
        }
      },

      async generateOTP(resend, expired = false) {
        let vm = this
        vm.loading = true
        vm.countDownOver = false
        vm.end = new Date(new Date().getTime() + 5 * 60 * 1000)
        let modelData = { resend: resend, ponsel: vm.model.ponsel }

        let { data } = await vm.$http
        .post(vm.$app.route('api.otp.whatsapp'), modelData)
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
        .finally(() => {
          setTimeout(() => {
            this.otp.show = false
            if(expired || resend) {
              this.showMessageOtp({message:'OTP telah dikirim ulang'})
              this.$nextTick(() => {
                this.handleClearInput()
              })
            }
          }, 250);

          vm.loading = false

          if(!resend && !expired) {
            vm.page = vm.page + 1
          }
        })
        if (data.valid == true) {
          this.otp_manual = data.otp
        }
      },
      async handleOnComplete(value) {
        this.otp.code = value
      },
      showMessageOtp({message, type = 'success', show = true}) {
        this.otp.type = type
        this.otp.show = show
        this.otp.message = message
      },
      async verifyOtp() {
        this.otp.show = false
        this.loadingVerify = true
        if(!this.otp_manual) {
          this.loadingVerify = false
          this.showMessageOtp({message:'Masukkan OTP', type:'danger'})
        }
        const response = await this.$http.get(
        this.$app.route('api.otp.verify.whatsapp', {
          ponsel: this.model.ponsel,
          token: this.otp_manual,
        })
        )

        this.otp.type = response.data.valid == 'success' ? 'success' : 'danger'
        if (response.data.valid == 'success') {
          this.loadingVerify = false
          this.showMessageOtp({message:'OTP Terverifikasi', type: this.otp.type, show:false})
          this.$emit('verified')
        } else if (response.data.valid == 'expired') {
          this.loadingVerify = false
          this.showMessageOtp({message:'OTP Kadaluarsa', type: this.otp.type})
          await this.generateOTP(false, true)
        } else {
          this.loadingVerify = false
          this.showMessageOtp({message:'OTP Tidak Valid', type: this.otp.type})
        }
      },
      onFinish() {
        if(this.registerStatus == 'success') {
          this.loading = true
          this.$emit('finish')
          setTimeout(() => {
            this.loading = false
          }, 600);
        }
        else {
          this.$emit('cancel', this.model.tempPonsel)
        }
      }
    }
  }
</script>

<style lang="scss">
.confirmation-registration {
  padding: .9rem;
  .confirm-title {
    padding: 0 1.4rem;
    font-size: 1.1rem;
    line-height: 1.3;
    font-weight: 500;
    color: #000;
  }
  .confirm-input-group {
    margin-top: 1rem;
    padding: 1.6rem;
    border-radius: .6rem;
    box-shadow: 0px 3px 10px rgba(0, 0, 0, 0.1);

    #ponsel {
      border: none;
      color: #000;
      font-weight: 600;
      font-size: 18px;
      padding: 10px 0;
      border-radius: 0 !important;
      border-bottom: 1px solid #fff;
      transition: all ease-in .3s;

      &:focus {
        outline: none;
        box-shadow: none;
        display: block;
        border: none;
        border-bottom: 2px solid #1edbb6;
      }
    }
  }

  .otp-input {
    width: 40px;
    height: 40px;
    padding: 5px;
    margin: 0 3px;
    font-size: 20px;
    border-radius: .6rem;
    border: none;
    border-bottom: 3px solid #e6e3f5;
    background: #f6f5fa;
    text-align: center;
    transition: all ease-in .3s;

    &.error {
      border: 1px solid #ea4c89 !important;
    }
    &:focus {
      border-bottom: 3px solid #1edbb6;
    }
  }
  .otp-input::-webkit-inner-spin-button,
  .otp-input::-webkit-outer-spin-button {
    -webkit-appearance: none;
    margin: 0;
  }

  .btn-continue {
    text-transform: initial;
    text-shadow: none !important;
    border-radius: .8rem !important;
    background-color: #1abc9c !important;
    border-color: #1abc9c;
    font-weight: 600;
    line-height: 18px;
  }
  .link-send-again {
    transition: all ease-in .3s;
    color: rgb(244, 106, 70);

    &:hover {
      color: darken(rgb(244, 106, 70), 10%);
    }
  }

  .icons {
    margin: .2rem 0 .6rem 0;
    &.success {
      padding: .4rem;
      background: #1edbb6;
      border-radius: 50%;
      width: 80px;
      height: 80px;
    }
    &.error {
      padding: .4rem;
      background: #e74c3c;
      border-radius: 50%;
      width: 80px;
      height: 80px;
    }

    i {
      color: #fff;
      font-size: 5rem;
    }
  }

  .countdown-wrapper {
    margin-top: -8px;
    padding: 0 6rem;
  }
}
</style>
