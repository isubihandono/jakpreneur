<template>
  <div id="formDaftar" class="row">
    <div class="col-md-12">
      <div v-if="thanksView" class="row no-padding bb-radius m-20 justify-content-center">
        <div class="col-md-8 col-sm-12 p-100 bb-radius" style="background-color : #EF4231;">
          <div class="wrapper p-40 p-t-40 p-xs-20 text-center text-light">
            <h3>
            Terimakasih sudah mengisi data, untuk informasi selanjutnya akan dihubungi oleh admin kami.<br/><br/><br/>
            <a href="/" class="btn btn-light btn-round">Beranda</a>
            </h3>
          </div>
        </div>
      </div>
      <div v-if="formDaftar" class="row no-padding bb-radius justify-content-center">
        <div class="col-md-8 col-sm-12 m-t-20 background-light bb-radius-left shadow">
          <div class="wrapper p-40 p-t-40 p-xs-20">
            <b-form @submit.prevent="save" :novalidate="true" class="form-grey-fields">
              <template>
                <b-row>
                    <b-col cols="12">
                        <b-form-group label="Nama Lengkap" label-for="nama">
                            <b-form-input id="nama" v-model="model.nama" type="text" v-validate="'required'" name="nama" data-vv-name="nama" data-vv-as="Nama Lengkap"
                            :class="{'is-invalid': errors.has('nama')}" required ></b-form-input>
                            <div v-show="errors.has('nama')" class="invalid-feedback" v-cloak >
                                {{ errors.first('nama') }}
                            </div>
                        </b-form-group>
                    </b-col>

                    <b-col cols="12">
                        <b-form-group id="field4" label="Nomor Handphone" label-for="ponsel">
                            <b-form-input id="ponsel" type="number" min="0" maxlength="13" v-model="model.ponsel" v-validate="'required|numeric'" name="ponsel" data-vv-name="ponsel" data-vv-as="Ponsel"
                            data-vv-delay="850" :class="{'is-invalid': errors.has('ponsel')}" required></b-form-input>
                            <div v-show="errors.has('ponsel')" class="invalid-feedback" v-cloak>
                                {{ errors.first('ponsel') }}
                            </div>
                        </b-form-group>
                    </b-col>

                    <b-col cols="12">
                        <b-form-group label="Jenis Usaha" label-for="jenis_usaha">
                          <v-select2
                            :options="kbliJenisUsaha"
                            v-model="model.jenis_usaha"
                            v-validate="'required'"
                            name="jenis_usaha"
                            data-vv-name="jenis_usaha"
                            data-vv-as="Jenis Usaha"
                            :class="{'is-invalid': errors.has('jenis_usaha')}"
                            required
                            @search="onSearchKbli"
                            @search:focus="startSearchKbli"
                            label="judul"
                            >
                            <template slot="spinner">
                            <ve-loading :active="selectKbli" :is-full-screen="false" spinner="spinner" color="#f46a46" size="36"></ve-loading>
                          </template>
                          <template slot="no-options">Ketik Nama Jenis Usaha</template>
                          <template slot="option" slot-scope="option">
                            <div class="d-center">{{ option.judul + ' ('+ removeSpace(option.kode)+')' }}</div>
                          </template>
                          <template slot="selected-option" slot-scope="option">
                            <div class="selected d-center text-dark">{{ option.judul + ' ('+ removeSpace(option.kode)+')' }}</div>
                          </template>
                          </v-select2>
                          <div v-show="errors.has('jenis_usaha')" class="invalid-feedback" v-cloak >
                              {{ errors.first('jenis_usaha') }}
                          </div>
                        </b-form-group>
                    </b-col>

                    <b-col cols="12">
                        <b-form-group label="Deskripsi Jenis Usaha" label-for="deskripsi_jenis_usaha">
                            <b-form-input id="deskripsi_jenis_usaha" type="text" rows="10" v-model="model.deskripsi_jenis_usaha" v-validate="'required'" name="deskripsi_jenis_usaha" data-vv-name="deskripsi_jenis_usaha" data-vv-as="Deskripsi Jenis Usaha"
                            :class="{'is-invalid': errors.has('deskripsi_jenis_usaha')}" required
                            ></b-form-input>
                            <div v-show="errors.has('deskripsi_jenis_usaha')" class="invalid-feedback" v-cloak>
                                {{ errors.first('deskripsi_jenis_usaha') }}
                            </div>
                        </b-form-group>
                    </b-col>
                </b-row>

                <b-row>
                    <b-col cols="12">
                        <hr><br/>
                        <h4 class="">Wilayah Pengampu</h4>
                    </b-col>
                </b-row>

                <b-row>
                    <b-col cols="6">
                      <b-form-group
                        label="Kabupaten/Kota"
                        label-for="kabupaten"
                      >
                        <b-input class="hide-me" :required="!model.kabupaten"></b-input>
                        <v-select2
                          id="kabupaten"
                          label="nama"
                          :class="`${errors.has('kabupaten') ? 'is-invalid' : ''}`"
                          required
                          v-validate="'required'"
                          name="kabupaten"
                          data-vv-name="kabupaten"
                          data-vv-as="Kabupaten"
                          v-model="model.kabupaten"
                          :options="dataKabupaten"
                          @search="onSearchKabupaten"
                          @search:focus="startSearchKabupaten"
                          transition="none"
                        >
                          <template slot="spinner">
                            <ve-loading :active="selectKabupatenLoading" :is-full-screen="false" spinner="spinner" color="#f46a46" size="36"></ve-loading>
                          </template>
                          <template slot="no-options">Ketik Nama Kabupaten/Kota</template>
                          <template slot="option" slot-scope="option">
                            <div class="d-center">{{ option.nama }}</div>
                          </template>
                          <template slot="selected-option" slot-scope="option">
                            <div class="selected d-center text-dark">{{ option.nama }}</div>
                          </template>
                        </v-select2>
                        <div
                          v-show="errors.has('kabupaten')"
                          class="invalid-feedback"
                          v-cloak
                        >{{ errors.first('kabupaten') }}</div>
                      </b-form-group>
                    </b-col>

                    <b-col cols="6">
                      <b-form-group label="Kecamatan" label-for="kecamatan">
                        <b-input class="hide-me" :required="!model.kecamatan"></b-input>
                        <v-select2
                          id="kecamatan"
                          label="nama"
                          :class="`${errors.has('kecamatan') ? 'is-invalid' : ''}`"
                          required
                          v-validate="'required'"
                          :disabled="!model.kabupaten ? true : false"
                          name="kecamatan"
                          data-vv-name="kecamatan"
                          data-vv-as="Kecamatan"
                          v-model="model.kecamatan"
                          :options="dataKecamatan"
                          @search="onSearchKecamatan"
                          @search:focus="startSearchKecamatan"
                          transition="none"
                        >
                          <template slot="spinner">
                            <ve-loading :active="selectKecamatanLoading" :is-full-screen="false" spinner="spinner" color="#f46a46" size="36"></ve-loading>
                          </template>
                          <template slot="no-options">Ketik Nama Kecamatan</template>
                          <template slot="option" slot-scope="option">
                            <div class="d-center">{{ option.nama }}</div>
                          </template>
                          <template slot="selected-option" slot-scope="option">
                            <div class="selected d-center text-dark">{{ option.nama }}</div>
                          </template>
                        </v-select2>
                        <div
                          v-show="errors.has('kecamatan')"
                          class="invalid-feedback"
                          v-cloak
                        >{{ errors.first('kecamatan') }}</div>
                      </b-form-group>
                    </b-col>
                </b-row>

                <b-form-group>
                  <vue-recaptcha
                    v-if="showRecaptcha"
                    ref="recaptcha"
                    @verify="onVerify"
                    @expired="onExpired"
                    :sitekey="sitekey"
                  ></vue-recaptcha>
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
              </template>
            </b-form>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import VueRecaptcha from 'vue-recaptcha'
import { Validator } from 'vee-validate'
import DatePicker from 'vuejs-datepicker'
import {id} from 'vuejs-datepicker/dist/locale'
import moment from 'moment'
import _ from 'lodash'
import PhoneNumber from 'awesome-phonenumber'

export default {
  name: 'HubungiKami',
  data() {
    let vm = this
    return {
      id:id,
      configDate: {
        wrap: true,
        dateFormat: 'd-m-Y',
        enableTime: false
      },
      selectKabupatenLoading: false,
      selectKecamatanLoading: false,
      selectKbli: false,
      dataKabupaten: [],
      dataKecamatan: [],
      kbliJenisUsaha: [],
      model: {
        nama: null,
        ponsel: null,
        jenis_usaha: null,
        deskripsi_jenis_usaha: null,
        kecamatan: null,
        kabupaten: null,
      },
      data: null,
      contactus: false,
      showRecaptcha: false,
      captchaOk: false,
      sitekey: '6LeknncUAAAAAJ4Aw_wMYx4mMtlVK6xHR54DbLOR',
      disabledDates: {
        from: new Date(moment(vm.$app.current_date).subtract(vm.$app.age_limit, 'years').format('YYYY-MM-DD')),
      },
      formDaftar : true,
      thanksView : false,
      responsePost : null
    }
  },
  computed: {
  },
  watch: {
    'model.kabupaten': function(n, o) {
      if(!this.model.kabupaten || o != n) {
        this.model.kecamatan = null
      }
    },
    'model.kecamatan': function(n, o) {
      if(!this.model.kecamatan || o != n) {
        this.model.kelurahan = null
      }
    },
    'model.jenis_usaha' : function(val){
      if(val != null){
        this.model.deskripsi_jenis_usaha = val.deskripsi;
      }
    }
  },
  created() {
    let vm = this
    Validator.localize('id')
  },
  components: {
    'vue-recaptcha': VueRecaptcha,
    'v-datepicker': DatePicker
  },
  methods: {
    removeSpace: function (e) {
      return e.replace(/\s/g, '')
    },
    formatParams(model) {
      return {
        "nama_lgkp" : nama,
        "no_telp" : ponsel,
        "jenis_usaha" : jenis_usaha,
        "deskripsi_jenis_usaha" : deskripsi_jenis_usaha,
        "no_kec" : kecamatan.id,
        "no_kab" : kabupaten.id,
        "kec_name" : kecamatan.nama,
        "kab_name" : kabupaten.nama
      }
    },

    async save(e) {
      let isSuccess = await this.$validator.validate()
      if(!isSuccess) return false

        e.preventDefault()
        let vm = this
        this.contactusLoader = true
        this.$emit('onContactUs', true)


        //validate data
        let isValid = await this.$validator.validateAll()
        if (!isValid) {
            this.contactusLoader = false
            this.$emit('onContactUs', false)
            this.$app.alert.error(
                'Isian belum bisa diproses! Silahkan perbaiki lagi.'
            )
            return
        }

        // check apakah showRecaptcha
        // jika ya maka verifikasi captcha harus oke baru bisa login
        if (this.showRecaptcha && !this.captchaOk) {
            this.contactusLoader = false
            this.$emit('onContactUs', false)
            this.$app.alert.error('Recapcha tidak valid! Silahkan perbaiki lagi.')
            return
        }

        let frm = new FormData()
        this.model.jenis_usaha = this.model.jenis_usaha.judul + '(' + this.removeSpace(this.model.jenis_usaha.kode) + ')'
        let formData = this.$app.objectToFormData(this.model, frm)
        formData.append('data', this.data)

        let { data } = await this.$http
          .post(this.$app.route('api.hubungikami.store'), formData)
          .catch(error => {
              this.contactus = false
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

        if(typeof data != 'undefined' && data != null){
            if(data.success == true){
              this.resetForm()
              this.resetRecaptcha()
              this.formDaftar = false
              this.thanksView = true
              this.contactusLoader = false
              this.$emit('onContactUs', false)
            } else {
              vm.$app.swal({
                  title: 'Error',
                  width: 500,
                  type: 'error',
                  text: data.message,
              })
            }
        }
    },
    onVerify: function(response) {
      this.captchaOk = true
      this.model['g-recaptcha-response'] = response
    },
    onExpired: function() {
      this.model['g-recaptcha-response'] = null
    },
    resetRecaptcha() {
      if (this.showRecaptcha && this.captchaOk) {
        this.$refs.recaptcha.reset() // Direct call reset method
        this.model['g-recaptcha-response'] = null
        this.captchaOk = false
      }
    },
    resetForm() {
      let vm = this
      this.model.nama = null
      this.model.ponsel = null
      this.model.jenis_usaha = null
      this.model.deskripsi_jenis_usaha = null
      this.model.kecamatan = null
      this.model.kabupaten = null
      /** Clear native browser form validation state */
      this.show = false
      this.$nextTick(() => {
        vm.show = true
      })
    },
    onSearchKbli(search, loading) {
      loading(true)
      this.searchKbli(loading, search, this)
    },
    searchKbli: _.debounce((loading, search, vm) => {
      let digit = 5
      vm.selectKbli = true
       vm.$http
        .get(
          vm.$app.route('api.kbli.search', { digit : digit, search : search })
        )
        .then(res => {
          console.log(res.data)
          vm.kbliJenisUsaha = res.data.data
          return res.data.data
        })
        .then(data => {
          vm.kbliJenisUsaha = data
        })
        .catch(error => {})
        .finally(() => {
          loading(false)
          vm.selectKbli = false
        })
    }, 850),
    startSearchKbli() {
      this.onSearchKbli('', () => {})
    },
    onSearchKabupaten(search, loading) {
      loading(true)
      this.searchKabupaten(loading, search, this)
    },
    searchKabupaten: _.debounce((loading, search, vm) => {
      let prov = "31"
      vm.selectKabupatenLoading = true
      vm.$http
        .get(
          vm.$app.route('api.kabupaten.search_all', { q: search, prov: prov })
        )
        .then(res => {
          vm.dataKabupaten = res.data.items
          return res.data.items
        })
        .then(data => {
          vm.dataKabupaten = data
        })
        .catch(error => {})
        .finally(() => {
          loading(false)
          vm.selectKabupatenLoading = false
        })
    }, 850),
    startSearchKabupaten() {
      this.onSearchKabupaten('', () => {})
    },
    onSearchKecamatan(search, loading) {
      loading(true)
      this.searchKecamatan(loading, search, this)
    },
    searchKecamatan: _.debounce((loading, search, vm) => {
      let kab = vm.model.kabupaten !== null ? vm.model.kabupaten.id : null
      vm.selectKecamatanLoading = true
      vm.$http
        .get(
          vm.$app.route('api.kecamatan.search_all', { q: search, kab: kab })
        )
        .then(res => {
          vm.dataKecamatan = res.data.items
          return res.data.items
        })
        .then(data => {
          vm.dataKecamatan = data
        })
        .catch(error => {})
        .finally(() => {
          loading(false)
          vm.selectKecamatanLoading = false
        })
    }, 850),
    startSearchKecamatan() {
      this.onSearchKecamatan('', () => {})
    },
  }
}
</script>

<style scoped>
.error-feedback {
  width: 100%;
  margin-top: 0.25rem;
  font-size: 80%;
  color: #dc3545;
}
.hide-me {
  display: none;
}
a.btn-orange {
  background-color: #f46a46;
  border: 2px solid white;
  color: #ffffff;
}
.form-row.form-group label {
  color: rgba(8, 60, 130, .6);
  cursor: pointer;
  display: inline-block;
  margin-top: 0;
  margin-bottom: 4px;
  text-transform: none !important;
  font-size: 13px;
}
.col-form-label {
  padding-top: 0;
  padding-bottom: calc(0.375rem + 1px);
  margin-bottom: 0;
  font-size: inherit;
  line-height: 1.5;
}
.form-datepicker input{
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

<style lang="scss">
  :root {
    --brand-color: 244, 106, 72;
  }
  @include for-size(phone-only) {
    :root {
      --brand-color: 29, 216, 163;
    }
  }
  .choose-text {
    font-size: 1.2rem;
    color: var(--dark);
  }
  .wrap-item {
    width: 100%;
    text-align: center;
    margin-bottom:1.2rem;

    .radio-warga {
      width: 100%;
      margin-top: 5px;
      margin-bottom: 5px;
      .custom-radio {
        display: inline-flex;
        width: 50%;
        margin: 0;
        padding-left: 5px;
        border: 1px solid hsl(0, 0%, 100%);
        .custom-control-input {
          border: 1px solid hsl(0, 0%, 100%);
          display: none;
          &:not(:disabled) ~ label {
            cursor: pointer;
          }
          &:disabled ~ label {
            color: hsla(150, 5%, 75%, 1);
            border-color: hsla(150, 5%, 75%, 1);
            box-shadow: none;
            cursor: not-allowed;
          }

          &:checked {
            &+label {
              .radio-content {
                color: rgba(var(--brand-color),1);
                background: rgba(var(--brand-color), .07);

                .desc {
                  color: rgba(var(--brand-color), 1);
                }
                .circle {
                  background: rgba(var(--brand-color), 1);
                  i {
                    visibility:visible;
                  }
                }
              }
            }
          }
        }
        .custom-control-label {
          margin: 5px;
          width: 100%;
          .radio-content {
            position: relative;
            transition: all ease .3s;
            height: 100%;
            display: block;
            background: white;
            border-radius: 10px;
            padding: .7rem 1.5rem;
            text-align: center;
            box-shadow: rgba(0, 0, 0, 0.1) 0px 1px 6px 0px;
            text-align: left;
            font-size: .88rem;

            .desc {
              text-align: left;
              color: var(--dark);
              font-size: 1.1rem;
              font-weight: 600;
            }

            .circle {
              background: hsl(0, 0%, 93%);
              width: 22px;
              height: 22px;
              position: absolute;
              top: 10px;
              right: 10px;
              border-radius: 25px;
              text-align: center;

              i {
                visibility: hidden;
                color: var(--white);
                font-weight: 600;
                position: relative;
                top: 1.8px;
                @include for-size(phone-only) {
                  position: relative;
                  top: 2.6px;
                }
              }
            }
          }
          &::after, &::before {
            display: none;
          }
        }
      }
    }


  }
  .btn-details{
    width: 30px;
    // height: 30px;
    box-shadow: 0 1px 4px -1px rgba(150,170,180,0.5);
    text-align: center;
    padding: 6px 0;
    font-size: 16px;
    line-height: 1.5;
    border-radius: 15px;
    color: #aaa;
    transition: all 0.25s ease 0s;
    transform: rotate(0deg);
    &.collapsed {
      transform: rotate(180deg)
    }
    i{
      position: relative;
      right: 6px;
      top: .5px;
    }
  }

  #formDaftar {
    .form-group {
      label {
        color: rgba(68, 68, 68, .78);
        font-size: .88rem;
        margin-top: 4px;
        margin-bottom: 4px;
      }
    }
    .info-file-upload {
      color: var(--primary);
      font-size: .88rem;
      font-weight: 500;
      padding: .6rem .9rem;
      border: 1px dashed rgba(8, 60, 130, .1);
      border-radius: .4rem;
      margin-bottom: 1.4rem;
      display: flex;
      align-items: center;
    }

    .skpd-selected {
      border-radius: .4rem;
      margin-bottom: 1rem;
      border: 1.5px dashed rgba(30, 126, 52, 0.1);
      background: rgba(30, 126, 52, 0.08);

      .info-skpd {
        position: relative;
        .label-skpd {
          color: var(--orange);
          font-size: 1.2rem;
          font-weight: 600;
          margin-bottom: .6rem;
          line-height: 1.25;
        }

        .more-detail {
          display: flex;
          align-items: center;
          i {
            font-size: 1rem;
          }
          font-size: .88rem;
          max-width: 14.3rem;
          padding: .1rem .8rem;
          border: 1px solid rgba(8, 60, 130, .1);
          border-radius: .8rem;
          transition: all 0.15s ease-in-out;

          &:hover {
            cursor: pointer;
            border: 1px solid var(--success);
            background: var(--success);
            color: var(--white);
          }
        }
      }
    }

    .choose-skpd {
      i {
        font-size: 1.12rem;
      }
      display: flex;
      align-items: center;
      background: var(--success);
      text-transform: capitalize;
      border-radius: 1rem;
      min-width: 12rem;
      max-width: 12rem;
      text-shadow: none;
      justify-content: center;

      &:hover {
        background: darken(#28a745, 10%);
        border-color: darken(#28a745, 10%);
      }
    }

    .btn-login {
      display: flex;
      margin-top: 1rem;
      align-items: center;
      justify-content: center;
      text-transform: capitalize;
      border-radius: 1.6rem;
      font-size: 1.2rem;
      padding: 1rem;
      text-shadow: none;
      line-height: unset;
      i {
        font-size: 1.6rem;
      }
      &:hover {
        background: darken(#f46a46, 8%) !important;
        border-color: darken(#f46a46, 8%) !important;
      }
    }
  }

  #modal-skpd-pendaftaran {
    .btn-refresh {
      border-radius: 50em;
      padding: 0.25rem 0.5rem;
      font-size: .875rem;
      line-height: 1.5;
      color: #fff;
      background-color: #5eba00;
      border-color: #5eba00;
      text-align: center;
      height: auto;
      transform: scale(1) !important;
      i {
        padding-top: 2px;
        margin-right: unset;
      }

      &::after {
        content: none;
      }
    }

    .data-table-list {
      padding: 0 2rem;
      .title-list {
        margin-top: 1rem !important;
        margin-bottom: 0rem !important;
      }
      .content-list {
        .item-list {
          border-radius: 1.4rem;
          padding: 1rem;
          display: grid;
          align-items: center;
          margin-top: 1.2rem;
          margin-bottom: 1.2rem;
          .title {
            padding-left: .4rem;
            padding-top: 0;
            cursor: pointer;

            .h5 {
              line-height: 1.35;
            }
          }
          .detail-desc {
            padding-left: 1.5rem;
            padding-right: 1.5rem;
          }
          .more {
            .btn-detail {
              i {
                margin-right: 0;
              }
              &:hover {
                background: rgba(8, 60, 130, .1) !important;
              }
            }
          }

          &:hover {
            background: rgba(8, 60, 130, .03);
          }
        }
      }
      .loadmore-btn {
        text-transform: capitalize;
        font-weight: 500;
        font-size: 1.1rem;
        text-shadow: none;
        color: rgba(68, 68, 68, .8);
        border-color: rgba(68, 68, 68, .4);

        &:hover, &:focus {
          background: rgba(68, 68, 68, .8);
          border-color: rgba(68, 68, 68, .1);
          color: var(--white);
        }
      }
    }

    .modal-dialog {
      .modal-footer {
        .btn {
          text-transform: capitalize;
          text-shadow: none;
          border-radius: .85rem;

          &.btn-success {
            background: var(--success);

            &:hover {
              background: darken(#28a745, 10%);
            }
          }
        }
      }
    }
  }
</style>
