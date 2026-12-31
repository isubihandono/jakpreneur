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
            <b-form-group :label-cols="12" id="have-usaha">
              <template slot="label">
                <h3>Apakah sudah memiliki usaha?</h3>
              </template>
              <b-form-radio-group
                class="pt-2"
                v-model="punyaUsaha"
                :options="optionHaveUsaha"
                name="radio-inline"
                v-validate="'required'"
                data-vv-name="haveUsaha"
                data-vv-as="Pertanyaan"
              ></b-form-radio-group>
              <invalid-feedback
                :error="errors.first('haveUsaha')"
              ></invalid-feedback>
            </b-form-group>

            <b-form-group class="text-right pt-2">
              <b-button
                type="submit"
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

    <b-form @submit.prevent="onSubmitRencanaUsaha" v-if="formRencanaUsaha">
      <b-row class="justify-content-center pendaftaran">
        <b-col xl="12">
          <b-card>
            <b-form-group :label-cols="12" id="have-usaha">
              <template slot="label">
                <h3>Jenis Usaha yang Diminati</h3>
              </template>
            </b-form-group>

            <b-row>
              <b-col sm="12" xl="8" md="8">
                <b-form-group label="Jenis Usaha" label-for="jenis_usaha">
                  <v-select2
                    id="jenis_usaha"
                    label="jenis_usaha"
                    :class="{ 'is-invalid': errors.has('jenis_usaha') }"
                    class="style-chooser p-0 col"
                    required
                    v-model="model.jenis_usaha"
                    :options="jenisusaha"
                    name="jenis_usaha"
                    v-validate="'required'"
                    data-vv-name="jenis_usaha"
                    data-vv-as="Jenis Usaha"
                    transition="none"
                    :reduce="(jenis_usaha) => model.jenis_usaha"
                  >
                    <template slot="option" slot-scope="option">
                      <div class="d-center">{{ option.jenis_usaha }}</div>
                    </template>
                    <template slot="selected-option" slot-scope="option">
                      <div class="selected d-center text-dark">
                        {{ option.jenis_usaha }}
                      </div>
                    </template>
                  </v-select2>
                  <div
                    v-show="errors.has('jenis_usaha')"
                    class="invalid-feedback"
                    v-cloak
                  >
                    {{ errors.first('jenis_usaha') }}
                  </div>
                </b-form-group>
              </b-col>

              <b-col sm="12" xl="4" md="4">
                <b-form-group label="Rencana Usaha" label-for="rencana_usaha">
                  <v-datepicker
                    id="rencana_usaha"
                    name="rencana_usaha"
                    :class="`form-control ${
                      errors.has('rencana_usaha') ? 'is-invalid' : ''
                    }`"
                    :language="idnLanguage"
                    :format="formatTanggal"
                    :min-date="new Date()"
                    :disabled-dates="disabledDates"
                    v-model="model.rencana_usaha"
                    v-validate="'required'"
                    data-vv-name="rencana_usaha"
                    data-vv-as="Rencana Usaha"
                  ></v-datepicker>
                  <div
                    v-show="errors.has('rencana_usaha')"
                    class="invalid-feedback"
                    v-cloak
                  >
                    {{ errors.first('rencana_usaha') }}
                  </div>
                </b-form-group>
              </b-col>

              <b-col cols="12">
                <b-form-group
                  label-for="pernyataan"
                  style="margin-bottom: 4rem"
                  :label-cols="3"
                >
                  <template slot="label">
                    Pernyataan
                    <b-badge pill variant="danger" class="ml-2 badge-required">
                      Wajib
                    </b-badge>
                  </template>
                  <b-form-checkbox
                    id="pernyataan"
                    v-model="model.pernyataan"
                    size="lg"
                    value="accepted"
                    unchecked-value="not_accepted"
                    :class="{ 'is-invalid': errors.has('pernyataan') }"
                    v-validate="'required'"
                    data-vv-name="pernyataan"
                    data-vv-as="Pernyataan"
                  >
                    <p style="font-size: 1rem">
                      Dengan ini menyatakan kesungguhan untuk mengikuti program
                      pengembangan kewirausahaan terpadu dan memiliki rencana
                      membuka usaha.
                    </p>
                    <div
                      v-show="errors.has('pernyataan')"
                      class="invalid-feedback"
                      v-cloak
                    >
                      {{ errors.first('pernyataan') }}
                    </div>
                  </b-form-checkbox>
                </b-form-group>
              </b-col>
            </b-row>

            <!-- {{ model }} -->

            <b-form-group class="text-right pt-2">
              <b-button
                type="submit"
                variant="success"
                size="md"
                class="float-right"
                style="margin-left: 5px"
                :disabled="loading"
              >
                Submit Data <i class="fe fe-arrow-right-circle ml-2"></i>
              </b-button>

              <b-button
                @click="onBack()"
                type="button"
                variant="warning"
                size="md"
                class="float-right"
                :disabled="loading"
              >
                Kembali
              </b-button>
            </b-form-group>
          </b-card>
        </b-col>
      </b-row>
    </b-form>
  </div>
</template>

<script>
import { Validator } from 'vee-validate'
import DatePicker from 'vuejs-datepicker'
import { idnLanguage } from 'vuejs-datepicker/dist/locale'
import moment from 'moment'

import HarapanBergabung from '../parts/HarapanBergabung'
import WizardStep from '../../components/Plugins/stepper/WizardStep'

export default {
  name: 'Reaktivasi',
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
      optionHaveUsaha: [
        { value: true, text: 'Ya' },
        { value: false, text: 'Tidak' },
      ],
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
    this.checkReaktivasi()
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
      const vm = this

      if (this.punyaUsaha) {
        vm.$router.push('/peserta/reaktivasi-form')
      } else {
        this.formRencanaUsaha = true
        this.formQuestion = false
      }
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
