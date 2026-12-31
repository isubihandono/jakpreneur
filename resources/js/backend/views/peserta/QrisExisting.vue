<template>
  <b-card>
    <div v-if="postData">
      <ve-loading
        :active="loading"
        :is-full-screen="false"
        spinner="spinner"
        color="#f46a46"
        size="65"
      ></ve-loading>
      <form @submit.prevent="onSubmit">
        <h2>FORM SINKRONISASI EXISTING QRIS</h2>
        <b-row>
          <b-col cols="12">
            <b-alert show variant="info">
              <h4 class="alert-heading">
                <i class="fe fe-info-circle"></i> Informasi
              </h4>
              <p>
                *).Silahkan pilih QRIS yang tersedia Dan Pilih Profil Usaha yang sudah di verifikasi oleh pendamping  dengan status approve. <br />
                *).Jika Data Qris Exsisting Tidak ada, maka pilih tombol 'Buat Permohonan QRIS Baru'.
              </p>
              <hr>
              <div class="row">
                <div class="col-md-12 d-flex justify-content-end">
                  <b-button
                    :to="{name: 'qris_form', params: {id: id}}"
                    class="btn-pill mr-1 btn-youtube shadow"
                    style="color: white !important;"
                    v-b-tooltip.hover
                    title="Tambah"
                    size="sm"
                    pill
                  >
                    <i class="fe fe-plus-circle"></i> Buat Permohonan QRIS Baru
                  </b-button>
                </div>
              </div>
            </b-alert>
          </b-col>
        </b-row>
        <b-row>
          <b-col md="6">
            <b-card header="List QRIS Existing" class="mb-2 shadow">
              <ve-loading
                :active="loadingExistingQris"
                :is-full-screen="false"
                spinner="spinner"
                color="#f46a46"
                size="65"
              ></ve-loading>
              <div :class="`wrap-item ${isMobile ? 'w-100' : 'w-100'} pl-0 ml-n3`">
                <template v-if="listQris">
                  <b-form-group class="radio-warga">
                    <template v-for="(list, key) in listQris">
                      <b-form-radio
                        v-model="postData.selectedQris"
                        name="qris-radios"
                        data-vv-name="qris-radios"
                        data-vv-as="Pilih QRIS"
                        :value="list.phoneNumber + '|' + list.qrStaticUrl"
                        :key="key"
                      >
                        <span class="radio-content ripple">
                          <div class="row">
                            <div class="col-md-6">
                              <img v-if="list.qrStaticUrl" :src="list.qrStaticUrl" class="img-fluid" alt="QRIS">
                              <p v-else>QRIS belum tersedia</p>
                            </div>
                            <div class="col-md-6">
                              <template v-if="isMobile">
                                <div class="title font-weight-600">{{ list.merchantName }}</div>
                              </template>
                              <template v-else>
                                <div class="desc">{{ list.merchantName }}</div>
                              </template>
                              <h6>{{ list.phoneNumber }}</h6>
                            </div>
                          </div>
                          <div class="circle">
                            <i class="fe fe-check"></i>
                          </div>
                        </span>
                      </b-form-radio>
                    </template>
                  </b-form-group>
                </template>
                <template v-else>
                  <div class="text-center alert alert-info">
                    <h6 class="text-center">Tidak ada data QRIS</h6>
                  </div>
                </template>
              </div>
            </b-card>
          </b-col>

          <b-col md="6">
            <b-card header="Identitas Merchant / Usaha" class="mb-2 shadow">
              <b-form-group>
                <template slot="label" class="fw-bold">
                  Profil Usaha
                  <b-badge pill variant="danger" class="ml-2 badge-required">
                    Wajib
                  </b-badge>
                </template>
                <b-input
                  class="hide-me"
                  :required="!postData.profil_usaha_id"
                ></b-input>
                <v-select2
                  id="profil_usaha"
                  label="nama_lengkap_perusahaan"
                  @change="changeProfilUsaha"
                  v-model="postData.profil_usaha_id"
                  :options="dataProfilUsaha"
                  :class="{
                    'is-invalid': errors.has('profil_usaha'),
                  }"
                  v-validate="'required'"
                  data-vv-name="profil_usaha"
                  data-vv-as="Profil Usaha"
                >
                  <template slot="no-options">
                    Pilih profil usaha
                  </template>
                  <template slot="option" slot-scope="option">
                    <div class="d-center">{{ option.nama_lengkap_perusahaan }}</div>
                  </template>
                  <template slot="selected-option" slot-scope="option">
                    <div class="selected d-center text-dark">
                      {{ option.nama_lengkap_perusahaan }}
                    </div>
                  </template>
                </v-select2>
                <invalid-feedback
                  :error="errors.first('profil_usaha')"
                ></invalid-feedback>
              </b-form-group>

              <b-form-group>
                <template slot="label" class="fw-bold">
                  <b>Nama Merchant / Usaha</b>
                  <b-badge pill variant="danger" class="ml-2 badge-required">
                    Wajib
                  </b-badge>
                </template>
                <b-form-input
                  id="merchant_name"
                  name="merchant_name"
                  v-model="postData.merchant_name"
                  disabled
                  plaintext
                ></b-form-input>
              </b-form-group>

              <b-form-group>
                <template slot="label" class="fw-bold">
                  <b>Jenis Usaha</b>
                  <b-badge pill variant="danger" class="ml-2 badge-required">
                    Wajib
                  </b-badge>
                </template>
                <b-form-input
                  id="nama_jenis_usaha"
                  name="nama_jenis_usaha"
                  v-model="namaJenisUsaha"
                  disabled
                  plaintext
                ></b-form-input>
              </b-form-group>

              <b-form-group>
                <template slot="label" class="fw-bold">
                  <b>No.Telp</b>
                  <b-badge pill variant="danger" class="ml-2 badge-required">
                    Wajib
                  </b-badge>
                </template>
                <b-form-input
                  id="merchant_phone_number"
                  name="merchant_phone_number"
                  v-model="postData.merchant_phone_number"
                  disabled
                  plaintext
                ></b-form-input>
              </b-form-group>

              <b-form-group>
                <template slot="label" class="fw-bold"> <b>Email</b>
                  <b-badge pill variant="danger" class="ml-2 badge-required">
                    Wajib
                  </b-badge> </template>
                <b-form-input
                  id="merchant_email"
                  name="merchant_email"
                  v-model="postData.merchant_email"
                  disabled
                  plaintext
                ></b-form-input>
              </b-form-group>

              <b-form-group>
                <template slot="label" class="fw-bold">
                  <b>Alamat Merchant</b>
                </template>
                <b-form-input
                  id="merchant_address"
                  name="merchant_address"
                  v-model="postData.merchant_address"
                  disabled
                  plaintext
                ></b-form-input>
              </b-form-group>
            </b-card>
          </b-col>
        </b-row>

        <div>
          <b-button
            type="button"
            variant="success"
            size="lg"
            :disabled="loading"
            class="float-right mt-3"
            @click="onSubmit()"
          >
            <i class="fe fe-send"></i> Simpan
          </b-button>
        </div>
      </form>
    </div>
  </b-card>
</template>

<script>
import form from '@/backend/mixins/form'
import axios from 'axios'

export default {
  name: 'QrisForm',
  mixins: [form],
  // inject: ['getParentValidator'],
  props: {
    peserta: {
      type: String,
      default: null,
    },
    id: {
      type: String,
      default: null,
    },
    colLabel: {
      type: [Number, String],
      default: 3,
    },
    profilPeserta: {
      type: Object,
      default: () => {},
    },
  },
  data() {
    return {
      dataPeserta: {
        peserta_id: null,
      },
      isDisable: false,
      isCameraOpen: false,
      isPhotoTaken: false,
      isShotPhoto: false,
      isLoading: false,
      link: '#',

      postData: {
        profil_usaha_id: null,
        user_id: null,
        selectedQris: null
      },
      dataBank: [],
      namaJenisUsaha: '-',
      merchantId: null,
      loading: false,
      checkStatusNpwp: 0,
      loadingAlamat: false,
      loadingAlamatMerchant: false,
      loadingReference: false,
      modelName: 'id',



      dataProfilUsaha: [],
      dataFotoProduk: [],

      configDate: {
        wrap: true,
        time_24hr: true,
        enableTime: false,
        maxDate: 'today',
      },
      loadingExistingQris: false,
      listQris: [],
    }
  },
  computed: {
     isMobile() {
      if(this.$mq=='tablet' || this.$mq=='mobile') {
        return true;
      }
      return false;
    }
  },
  watch: {

  },
  //===== CREATED =================================
  async created() {
    this.loading = true

    // await this.fetchDataPeserta()
    await this.loadAllReference()
    this.dataPeserta.peserta_id = this.peserta
    this.loading = false
  },
  //===== METHODS =================================
  methods: {
    async onSubmit() {
      // this.$app.noty['success']('Sedang dalam proses development')
      // return
      let isValid = await this.$validator.validateAll()
      if (!isValid) return false

      // validasi selected qris
      if(this.postData.selectedQris == null) {
        this.$app.noty['error']('Harap pilih QRIS terlebih dahulu')
        return
      }
      this.loading = true
      this.$emit('loading', true)

      let router = this.$router

      let formData = this.$app.objectToFormData(this.postData)

      try {
        let { data } = await axios.post('/api/qris/store-existing', formData)
        this.loading = false
        this.$emit('loading', false)

        this.$app.noty[data.status](data.message)
        if(data.status == 'success') {
          router.go(-1)
        }
      } catch (error) {
        this.loading = false
        this.$emit('loading', false)
        this.$app.error(error)
      }
    },
    async loadAllReference() {
      await this.fetchProfilUsaha()
      await this.getExistingQris()
    },

    async fetchProfilUsaha() {
      this.$http
        .get('/api/profil/usaha/all/' + this.$app.user.id + "?verifikasi=1")
        .then((response) => {
          this.dataProfilUsaha = response.data.data
        })
        .catch((error) => {
          // console.log(error)
        })
    },

    //check existing
    async getExistingQris() {
      let nik = this.$app.user.profil.nik
      this.loadingExistingQris = true
      try {
        let { data } = await this.$http.get(`/api/qris/get-existing?nik=${nik}`)
        if(data.status) {
          this.listQris = data.data
        } else {
          this.listQris = []
        }
        this.loadingExistingQris = false
      } catch (error) {
        this.listQris = []
        this.loadingExistingQris = false
        this.$app.error(error)
      }
    },

    async changeProfilUsaha() {
      this.loading = true
      const profilUsaha = this.postData.profil_usaha_id.id
      this.$http
        .get(`/api/profil/usaha/${this.$app.user.id}/${profilUsaha}`)
        .then((response) => {
          const dataUsaha = response.data.data
          const jenisUsaha = response.data.jenis_usaha
          this.loading = false

          this.postData.merchant_name = dataUsaha.nama_komersil
          this.postData.merchant_phone_number = dataUsaha.ponsel
          this.postData.merchant_email = dataUsaha.email
          this.namaJenisUsaha = dataUsaha.jenis_usaha
          this.merchantId = dataUsaha.id
          this.postData.user_id = dataUsaha.user_id

          // update juga data peserta
          this.postData.owner_phone_number = dataUsaha.ponsel
          this.postData.owner_email = dataUsaha.email

          if(dataUsaha.alamat_rumah == 1) {
            this.postData.merchant_address = dataUsaha.user.profil.alamat
            this.postData.merchant_desa_id = dataUsaha.user.profil.kelurahan
            this.postData.merchant_kecamatan_id = dataUsaha.user.profil.kecamatan
            this.postData.merchant_kabupaten_id = dataUsaha.user.profil.kabupaten
          } else {
            this.postData.merchant_address = dataUsaha.alamat_usaha
            this.postData.merchant_desa_id = dataUsaha.kelurahan
            this.postData.merchant_kecamatan_id = dataUsaha.kecamatan
            this.postData.merchant_kabupaten_id = dataUsaha.kabupaten
          }

          this.postData.business_description = jenisUsaha?.rincian
        })
        .catch((error) => {
          // console.log(error)
        })
    },

    async fetchDataPeserta() {
      this.$emit('loading', true)
      this.loading = true

      let peserta = this.$app.user.is_peserta
        ? this.$app.user.profil.slug_path
        : this.peserta
      try {
        let { data } = await this.$http.get(
          this.$app.route(`api.profilpeserta.get`, {
            user_id: this.$app.user.profil.id,
          })
        )
        //to model
        var dataModel = data.data
        //mapping data postData
        this.postData.owner_full_name = dataModel.nama
        this.postData.owner_identification_number = dataModel.nik
        this.postData.owner_npwp = dataModel.npwp ? dataModel.npwp : '-'
        this.postData.owner_address = dataModel.alamat

        // alamat
        this.postData.owner_kabupaten_id = dataModel.kabupaten
        this.postData.owner_kecamatan_id = dataModel.kecamatan
        this.postData.owner_desa_id = dataModel.kelurahan

        this.postData.account_holder_name = dataModel.nama

        this.onModelChanged()
      } catch (error) {
        this.$app.error(error)
      }

      this.loading = false
    },
    async fetchData() {
      this.loading = true
      try {
        if (!this.isNew) {
          let { data } = await this.$http.get(
            this.$app.route(`admin.peserta-profil-usaha.show`, {
              id: this.id,
            })
          )

          Object.keys(data).forEach((key) => {
            if (key in this.model) {
              this.model[key] = data[key]
            }
          })
          this.onModelChanged()
        }
      } catch (error) {
        this.$app.error(error)
      }

      this.loading = false
    },
    hasImage(id = null) {
      if (id) {
        return true
      }

      return false
    },
  },
}
</script>

<style lang="scss">
.hide-me {
  display: none;
}
.product-image {
  position: relative;
  height: auto;
  box-sizing: border-box;
  display: inline-block;
  line-height: normal !important;
  padding: 10px 5px;
  border-width: initial;
  border-style: none;
  border-color: initial;
  border-image: initial;
  background: none;
  overflow: hidden;

  label {
    cursor: pointer;
  }
  label[for*='has-image'] {
    cursor: default;
    .image-icon {
      display: none;
    }
  }

  .product-image-container {
    // width: 160px;
    .image-square {
      height: 150px;
      width: 100%;
      position: relative;
      background-color: rgb(255, 255, 255);
      background-size: contain;
      border-radius: 10px;
      border-image: initial;
      border: 1px dashed rgba(151, 151, 151, 0.3);
      background-repeat: no-repeat;
      background-position: center center;
      overflow: hidden;
      .img-product {
        object-fit: cover;
        object-position: 50% 50%;
        min-width: 100%;
        height: 100%;
      }
    }
  }
  .btn-remove-pict {
    cursor: pointer;
    position: absolute;
    top: 20px;
    right: 15px;
    opacity: 0.5;
    &:hover {
      opacity: 1;
    }
  }
  .image-icon {
    display: inline-block;
    width: 64px;
    height: 64px;
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    opacity: 0.5;
    background-size: contain;
    background-position: center center;
    background-repeat: no-repeat;
    background-image: url('/assets/jakpreneur/imgplaceholder.svg');
  }
}
.web-camera-container {
  margin-top: 2rem;
  margin-bottom: 2rem;
  padding: 2rem;
  display: flex;
  flex-direction: column;
  justify-content: center;
  align-items: center;
  border: 1px solid #ccc;
  border-radius: 4px;
  width: 500px;

  .camera-button {
    margin-bottom: 2rem;
  }

  .camera-box {
    .camera-shutter {
      opacity: 0;
      width: 450px;
      height: 337.5px;
      background-color: #fff;
      position: absolute;

      &.flash {
        opacity: 1;
      }
    }
  }

  .camera-shoot {
    margin: 1rem 0;

    button {
      height: 60px;
      width: 60px;
      display: flex;
      align-items: center;
      justify-content: center;
      border-radius: 100%;

      img {
        height: 35px;
        object-fit: cover;
      }
    }
  }

  .camera-loading {
    overflow: hidden;
    height: 100%;
    position: absolute;
    width: 100%;
    min-height: 150px;
    margin: 3rem 0 0 -1.2rem;

    ul {
      height: 100%;
      position: absolute;
      width: 100%;
      z-index: 999999;
      margin: 0;
    }

    .loader-circle {
      display: block;
      height: 14px;
      margin: 0 auto;
      top: 50%;
      left: 100%;
      transform: translateY(-50%);
      transform: translateX(-50%);
      position: absolute;
      width: 100%;
      padding: 0;

      li {
        display: block;
        float: left;
        width: 10px;
        height: 10px;
        line-height: 10px;
        padding: 0;
        position: relative;
        margin: 0 0 0 4px;
        background: #999;
        animation: preload 1s infinite;
        top: -50%;
        border-radius: 100%;

        &:nth-child(2) {
          animation-delay: 0.2s;
        }

        &:nth-child(3) {
          animation-delay: 0.4s;
        }
      }
    }
  }
  input::-webkit-outer-spin-button,
  input::-webkit-inner-spin-button {
    -webkit-appearance: none;
    margin: 0;
  }

  /* Firefox */
  input[type=number] {
    -moz-appearance: textfield;
  }

  @keyframes preload {
    0% {
      opacity: 1;
    }
    50% {
      opacity: 0.4;
    }
    100% {
      opacity: 1;
    }
  }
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
        display: inline;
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
</style>
