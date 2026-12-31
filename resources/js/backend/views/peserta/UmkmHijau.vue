<template>
  <div>
    <ve-loading
      :active="loading"
      :is-full-screen="false"
      spinner="spinner"
      color="#f46a46"
      size="65"
    ></ve-loading>

    <b-form @submit.prevent="onSubmit" v-if="formQuestion">
      <b-row class="justify-content-center pendaftaran">
        <b-col xl="12">
          <b-card>

            <b-form-group :label-cols="12" id="hijau0">
              <template slot="label">
                  <h5>A. &nbsp;&nbsp; UMKM Hijau</h5>
              </template>
            </b-form-group>
            

            <b-col cols="12">
              <b-form-group>
                <template slot="label">
                  1. &nbsp;&nbsp; Efisiensi Energi : <br/>Mengaplikasikan bisnis proses sebagai upaya dalam melakukan efisiensi energi, misalnya menggunakan peralatan untuk menghemat energi, menerapkan sistem manajemen energi ?
                </template>
                <b-form-radio-group id="hijau1" name="hijau1">
                    <b-form-radio value="1">Ya</b-form-radio>
                    <b-form-radio value="2">Tidak</b-form-radio>
                </b-form-radio-group> 
              </b-form-group>
            </b-col>

            <b-col cols="12">
              <b-form-group>
                <template slot="label">
                  2. &nbsp;&nbsp; Energi Terbarukan:  <br/>Kegiatan usaha yang menggunakan sumber energi terbarukan seperti tenaga surya/angin untuk memenuhi kebutuhan energi
                </template>
                <b-form-radio-group id="hijau2" name="hijau2">
                    <b-form-radio value="1">Ya</b-form-radio>
                    <b-form-radio value="2">Tidak</b-form-radio>
                </b-form-radio-group> 
              </b-form-group>
            </b-col>

            <b-col cols="12">
              <b-form-group>
                <template slot="label">
                  3. &nbsp;&nbsp; Emisi Gas Rumah Kaca:  <br/>Apakah kegiatan Usaha Anda menunjukkan adanya upaya pengurangan emisi gas rumah kaca, misalnya mengurangi konsumsi energi, menerapkan proses produksi yang lebih bersih, menggunakan bahan bakar yang ramah lingkungan
                </template>
                <b-form-radio-group id="hijau3" name="hijau3">
                    <b-form-radio value="1">Ya</b-form-radio>
                    <b-form-radio value="2">Tidak</b-form-radio>
                </b-form-radio-group> 
              </b-form-group>
            </b-col>

            <b-col cols="12">
              <b-form-group>
                <template slot="label">
                  4. &nbsp;&nbsp; Pengurangan Limbah: <br/>Apakah kegiatan Usaha Anda menunjukkan upaya untuk mengurangi limbah,melakukan proses daur ulang, atau penggunaan bahan daur ulang
                </template>
                <b-form-radio-group id="hijau4" name="hijau4">
                    <b-form-radio value="1">Ya</b-form-radio>
                    <b-form-radio value="2">Tidak</b-form-radio>
                </b-form-radio-group> 
              </b-form-group>
            </b-col>

            <b-col cols="12">
              <b-form-group>
                <template slot="label">
                  5. &nbsp;&nbsp; Konservasi air: <br/>Apakah kegiatan usaha Anda menunjukkan upaya dalam penghematan air, misalnya menerapkan teknologi hemat air, mengurangi pencemaran air, dll
                </template>
                <b-form-radio-group id="hijau5" name="hijau5">
                    <b-form-radio value="1">Ya</b-form-radio>
                    <b-form-radio value="2">Tidak</b-form-radio>
                </b-form-radio-group> 
              </b-form-group>
            </b-col>

            <b-col cols="12">
              <b-form-group>
                <template slot="label">
                  6. &nbsp;&nbsp; Kepemilikan Standar/Sertifikasi Hijau: <br/>Apakah usaha Anda sudah memiliki standarisasi misalnya ISO 14001, ISO 50001, dan standarisasi yang berlaku lainnya
                </template>
                <b-form-radio-group id="hijau6" name="hijau6">
                    <b-form-radio value="1">Ya</b-form-radio>
                    <b-form-radio value="2">Tidak</b-form-radio>
                </b-form-radio-group> 
              </b-form-group>
            </b-col>

            <b-col cols="12">
              <b-form-group>
                <template slot="label">
                  7. &nbsp;&nbsp;Tanggungjawab Sosial: <br/>Apakah Kegiatan usaha Anda menunjukan komitmen dalam tanggungjawab sosial misalnya mendukung komunitas lokal, meminimalkan dampak negatif terhadap kesehatan manusia dan lingkungan, mengaplikasikan praktek ketenagakerjaan yang adil
                </template>
                <b-form-radio-group id="hijau7" name="hijau7">
                    <b-form-radio value="1">Ya</b-form-radio>
                    <b-form-radio value="2">Tidak</b-form-radio>
                </b-form-radio-group> 
              </b-form-group>
            </b-col>


            <b-form-group :label-cols="12" >
              <template slot="label">
                  <h5>B. &nbsp;&nbsp; PEMBIAYAAN</h5>
              </template>
            </b-form-group>

            <b-col cols="12">
              <b-form-group>
                <template slot="label">
                  1. &nbsp;&nbsp;Apakah saudara memiliki tabungan/giro pada Bank Umum (Konvensional & Syariah)
                </template>
                <b-form-radio-group id="hijau8" name="hijau8">
                    <b-form-radio value="1">Ya, atas nama pribadi</b-form-radio>
                    <b-form-radio value="2">Ya, atas nama usaha</b-form-radio>
                    <b-form-radio value="3">Tidak Memiliki</b-form-radio>
                </b-form-radio-group> 
              </b-form-group>
            </b-col>

            <b-col cols="12">
              <b-form-group>
                <template slot="label">
                  2. &nbsp;&nbsp;(Jika Ya) Pada Bank mana tabungan/giro dimaksud? 
                </template>
                <b-form-radio-group id="hijau9" name="hijau9">
                    <b-form-radio value="1">Ya</b-form-radio>
                    <b-form-radio value="2">Tidak</b-form-radio>
                </b-form-radio-group> 
              </b-form-group>
            </b-col>

            <b-col cols="12">
              <b-form-group>
                <template slot="label">
                  3. &nbsp;&nbsp;Apakah Saudara pernah/sedang memiliki kredit dari Lembaga Jasa Keuangan Formal Yang Digunakan untuk usaha?
                </template>
                <b-form-radio-group id="hijau10" name="hijau10">
                    <b-form-radio value="1">Ya</b-form-radio>
                    <b-form-radio value="2">Tidak Pernah Mengajukan</b-form-radio>
                    <b-form-radio value="3">Pernah Mengajukan Namun Ditolak</b-form-radio>
                </b-form-radio-group> 
              </b-form-group>
            </b-col>

            <b-col cols="12">
              <b-form-group>
                <template slot="label">
                  4. &nbsp;&nbsp;Jenis produk kredit/pembiayaan untuk usaha yang pernah diterima (bisa pilih lebih dari 1)
                </template>
                <b-form-radio-group id="hijau11" name="hijau11">
                    <b-form-radio value="1">Ya</b-form-radio>
                    <b-form-radio value="2">Tidak Pernah Mengajukan</b-form-radio>
                    <b-form-radio value="3">Pernah Mengajukan Namun Ditolak</b-form-radio>
                </b-form-radio-group> 
              </b-form-group>
            </b-col>

            <b-col cols="12">
              <b-form-group>
                <template slot="label">
                  5. &nbsp;&nbsp;Pada Bank Mana Saudara pernah mendapatkan kredit/pembiayaan? 
                </template>
                <b-form-radio-group id="hijau12" name="hijau12">
                    <b-form-radio value="1">Ya</b-form-radio>
                    <b-form-radio value="2">Tidak Pernah Mengajukan</b-form-radio>
                    <b-form-radio value="3">Pernah Mengajukan Namun Ditolak</b-form-radio>
                </b-form-radio-group> 
              </b-form-group>
            </b-col>


            <b-form-group class="text-right pt-2">
              <b-button type="submit"
                block
                variant="success"
                class="btn-login ripple"
              >
                Kirim
                <i class="fe fe-arrow-right-circle ml-2"></i>
              </b-button>
            </b-form-group>
          </b-card>
        </b-col>
      </b-row>
    </b-form>
  </div>
</template>

<script>

import form from '@/backend/mixins/form'
import { Validator } from 'vee-validate'
import DatePicker from 'vuejs-datepicker'
import { idnLanguage } from 'vuejs-datepicker/dist/locale'
import moment from 'moment'

import HarapanBergabung from '../parts/HarapanBergabung'
import WizardStep from '../../components/Plugins/stepper/WizardStep'

export default {
  name: 'Reaktivasi',
  mixins: [form],
  components: {
    // ProfilMencariKerja,
    // ProfilMeningkatkanUsaha,
    HarapanBergabung,
    WizardStep,
    'v-datepicker': DatePicker,
  },
  props: {
    isPopup: {
      type: Boolean,
      default: false,
    },
  },
  provide() {
    return {
      ['getParentValidator']: this.$validator,
    }
  },
  data() {
    return {
      idnLanguage: idnLanguage,
      configDate: {
        wrap: true,
        dateFormat: 'd-m-Y',
        enableTime: false,
      },
      disabledDates: {
        to: new Date(Date.now() - 8640000),
      },
      loading: false,
      punyaUsaha: false,
      formQuestion: false,
      formRencanaUsaha: false,
      model: {
        jenis_usaha: null,
        rencana_usaha: null,
        pernyataan: false,
      },
      selected: [],
      jenisusaha: [],
    }
  },
  computed: {

  },
  async created() {
    this.checkUmkmHijau()
    await this.getJenisUsaha()
    await this.getUserJenisUsaha()
  },
  methods: {
    getJenisUsaha() {
      this.$http
        .get('/api/global/jenis-usaha/1')
        .then((response) => {
          this.jenisusaha = response.data
        })
        .catch((error) => {
          // console.log(error)
        })
    },

    formatTanggal(date) {
      return moment(date).format('YYYY-MM-DD')
    },

    clearTglLahir() {
      let vm = this
      this.$nextTick(() => {
        vm.model.rencana_usaha = null
      })
    },

    formatParams(model) {
      return {
        rencana_usaha: rencana_usaha,
      }
    },

    async onSubmit() {
      
        vm.$router.push('/peserta/umkmhijau.check')
      
    },

    async checkReaktivasi() {
      this.loading = true

      let modelData = {
        username: this.$app.user.username,
      }
      let dataReaktivasi = await this.$http.post(this.$app.route('api.reaktivasi.check'), modelData).catch(error => {
        this.$emit('onLogin', false)
        if (error.response && error.response.status === 422) {
          //validation failed
          this.$app.error(
            'Ada isian yang harus diperbaiki! ' + error.response.message
          )
        } else if (error.response.status === 419) {
          this.$app.error(
            'Session Expire! Coba Refresh Kembali Halaman Web Ini.'
          )
        } else {
          this.$app.error(error)
        }
      })
      .finally(() => {
        this.loading = false
      })
      const reaktivasi = dataReaktivasi.data
      // jika register baru
      if(reaktivasi.data.is_register == '0') {
        this.formQuestion = true
      } else {
        this.formQuestion = false
        this.formRencanaUsaha = true
      }
    },

    onBack() {
      this.formRencanaUsaha = false
      this.formQuestion = true
    },

    async onSubmitRencanaUsaha() {
      const vm = this
      let isSuccess = await vm.$validator.validate()
      if (!isSuccess) {
        return
      }
      if(this.model.pernyataan === false) {
        vm.$app.error(
          'Pernyataan wajib diceklis'
        )
        return
      }
      //submit form
      vm.loading = true
      let frm = new FormData()
      let formData = this.$app.objectToFormData(vm.model, frm)
      formData.append('user_id', this.$app.user.id)
      let response = await vm.$http
        .post('/api/peserta/rencana-usaha', formData)
        .catch((error) => {
          vm.loading = false
        });
       if(response.status == 200) {
        vm.loading = false
        let result = await this.$app.swal({
          title: 'Terima Kasih',
          text: 'Data Rencana Usaha berhasil disimpan. Klik tombol Masuk untuk melanjutkan',
          type: 'success',
          showCancelButton: false,
          confirmButtonColor: '#39d2dd',
          confirmButtonText: 'Masuk',
          allowOutsideClick: false
        });

        if (result) {
          vm.$router.push('/peserta/beranda')
        }

      }
    },
    async getUserJenisUsaha() {
      this.$http
        .get('/api/userjenisusaha/get?user_id=' + this.$app.user.profil.registrasi_id)
        .then((response) => {
          this.model.jenis_usaha = response.data.data
        })
        .catch((error) => {
          // console.log(error)
        })
    },
  },
}
</script>

<style scoped>
.form-datepicker input {
  display: block;
  width: 100%;
  height: calc(1.5em + 0.75rem + 2px);
  padding: 0.375rem 0.75rem;
  font-size: 1rem;
  font-weight: 400;
  line-height: 1.5;
  color: #495057;
  background-color: #fff;
  background-clip: padding-box;
  border: 1px solid #ced4da;
  border-radius: 0;
}
</style>

<style>
@media (max-width: 734px) {
  .tooltip {
    display: none;
  }
  .tooltip-arrow {
    display: none;
  }
}
</style>
<style lang="scss">
#kelompok_sasaran {
  label {
    cursor: pointer;
  }
}

.wizard {
  .wizard-item {
    padding: 2rem;
  }
}

#pendaftaran-peserta {
  @media (min-width: 1280px) {
    .modal-xl {
      max-width: 1140px !important;
    }
  }
  // @media (min-width: 576px) {
  //   padding-left: 0 !important;
  //   .modal-dialog {
  //     max-width: 550px;
  //   }
  // }
}
</style>
