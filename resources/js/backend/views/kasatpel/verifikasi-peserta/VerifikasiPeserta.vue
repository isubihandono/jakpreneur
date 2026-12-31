<template>
  <b-card>
    <ve-loading :active="loadingSubmit" :is-full-screen="false" spinner="spinner" color="#f46a46" size="45"></ve-loading>
    <div class="confirmation-data">
      <b-form @submit.prevent="onSubmit">
        <div class="header d-flex justify-content-between mb-5">
          <div class="title">Detail Data Peserta</div>
          <mark class="green font-weight-normal" v-if="!loading && model.peserta.is_verified == 2">Terverifikasi</mark>
          <mark class="blue font-weight-normal" v-if="!loading && model.peserta.is_verified == 1">Ajukan</mark>
          <mark class="red font-weight-normal" v-if="!loading && model.peserta.is_verified == 0">Tertolak</mark>
        </div>
        <div class="confirm-body">
          <div class="pp">
            <h4 class="text-dark">Profil Peserta</h4>
            <div class="ppu-data">
              <form-peserta
                :loading="loading"
                :peserta="!isEmptyObject(model.peserta) ? model.peserta : {}"
              ></form-peserta>
            </div>
          </div>
          <div class="ppu mt-4">
            <h4 class="text-dark">Profil Usaha</h4>
            <div class="ppu-data">
              <ve-loading :active="loading" :is-full-screen="false" spinner="spinner" color="#f46a46" size="45"></ve-loading>
              <form-profil-usaha
                v-if="!loading"
                :peserta="model.peserta"
                @changeProfilUsaha="setProfilUsaha"
              ></form-profil-usaha>
            </div>
          </div>
          <div class="ppu mt-4">
            <h4 class="text-dark">Perizinan</h4>
            <div class="ppu-data">
              <ve-loading :active="loading" :is-full-screen="false" spinner="spinner" color="#f46a46" size="45"></ve-loading>
              <form-perizinan
                v-if="!loading"
                :peserta="model.peserta"
                @changeDataPerizinan="setDataPerizinan"
              ></form-perizinan>
            </div>
          </div>
          <div class="ppu mt-4">
            <h4 class="text-dark">Validasi Peserta</h4>
            <div class="ppu-data">
              <b-form-group :label-cols="3">
                <template slot="label">
                  Validasi Peserta
                </template>
                <b-input-group class="mb-2 mr-sm-2 mb-sm-0">
                  <ve-loading :active="loading" :is-full-screen="false" class="skeleton-loading">
                    <div class="skeleton">
                      <p class="line mb-0"></p>
                    </div>
                  </ve-loading>
                  <b-form-radio-group
                    id="status_validasi"
                    name="status_validasi"
                    v-model="model.status_validasi"
                    :options="optionsValidate"
                    v-if="!loading"
                    plaintext
                  ></b-form-radio-group>
                </b-input-group>
              </b-form-group>
            </div>
          </div>
        </div>
        <div class="confirm-footer d-flex justify-content-between">
          <b-button
            type="button"
            variant="light"
            class="float-left mr-1 font-weight-bold"
            size="md"
            :disabled="loading"
            @click.stop="$router.go(-1)"
          >Kembali</b-button>
          <b-button
            @click="onSubmit()"
            type="button"
            variant="success"
            size="md"
            class="float-right"
            :disabled="isDisabled()"
          >Validasi</b-button>
        </div>
      </b-form>
    </div>
  </b-card>
</template>

<script>
import { createNamespacedHelpers } from 'vuex'
const pesertaStore = createNamespacedHelpers('peserta')

export default {
  name: 'VerifikasiPeserta',
  components: {
    FormPeserta: () => import('@/backend/views/pendamping/verifikasi-peserta/FormPeserta.vue'),
    FormProfilUsaha: () => import('@/backend/views/pendamping/verifikasi-peserta/FormProfilUsaha.vue'),
    FormPerizinan: () => import('@/backend/views/pendamping/verifikasi-peserta/FormPerizinan.vue'),
  },
  provide() {
    return {
      ["getParentValidator"]: this.$validator,
    }
  },
  data() {
    return {
      resourceRoute: 'lihat-peserta',
      listPath: '/verifikasi-peserta',
      loadingSubmit:false,
      model: {
        peserta: {
          tgl_lahir: {},
          nama: null,
          nik: null,
          pendidikan: null,
          ponsel: null,
          email: null,
          alamat: null,
          no_rt: null,
          no_rw: null,
          provinsi: null,
          kelurahan: null,
          kecamatan: null,
          kabupaten: null,
          ktp_jakarta: null,
          id: null,
          slug_path: null,
        },
        profil_usaha: [],
        perizinan: [],
        status_validasi: '2',
      },
      optionsValidate: [
        { text: 'Terima', value: '2' },
        { text: 'Tolak', value: '0' },
      ],
    }
  },
  computed: {
    ...pesertaStore.mapState({
      loading: 'loadingProfilPeserta',
      profilPeserta: 'profilPeserta'
    }),
  },
  watch: {
    profilPeserta: {
      handler(newVal, oldVal) {
        this.model.peserta = newVal
        // this.model.peserta.provinsi = newVal.provinsi_
      },
      immediate: true,
    }
  },
  async created() {
    this.model.profil_usaha = []
    this.model.perizinan = []
    await this.getProfilPeserta(this.$route.params.id)
  },
  methods: {
    ...pesertaStore.mapActions({
      getProfilPeserta: 'queryProfilPeserta'
    }),
    setProfilUsaha(val) {
      this.model.profil_usaha = val
    },
    setDataPerizinan(val) {
      this.model.perizinan = val
    },
    async filterModel(model) {
      let pick = ['slug_path','ponsel','email']
      return {
        peserta : _.pick(model.peserta, pick),
        profil_usaha : _.map(model.profil_usaha, function(data) {
          let pickpu = [
            'active'
            ,'alamat_rumah'
            ,'alamat_usaha'
            ,'nama_usaha'
            ,'kabupaten'
            ,'kecamatan'
            ,'kelurahan'
            ,'no_rt'
            ,'no_rw'
            ,'provinsi'
            ,'slug_path'
            ,'operasional_usaha'
          ]
          return _.pick(data, pickpu)
        })
      }
    },
    async onSubmit() {
      const vm = this
      let form = await vm.filterModel(vm.model)
      let error = vm.$validator.validateAll()
      error.then(async result => {
        if(result) {
          this.loadingSubmit = true
          let router = this.$router
          let action = this.$app.route(`admin.lihat-peserta.validasi-peserta`,{
            status: this.model.status_validasi,
            slug: this.model.peserta.slug_path,
          })
          let formData = this.$app.objectToFormData(form)

          try {
            let { data } = await this.$http.post(action, formData)
            this.loadingSubmit = false

            this.$app.noty[data.status](data.message)
            if (this.listPath) {
              router.push(this.listPath)
            }
          } catch (e) {
            this.loadingSubmit = false

            if (typeof e == 'undefined') return
            if (this.isEmptyObject(e.response)) return

            // Validation errors
            if (e.response.status === 422) {
              this.validation = e.response.data
              return
            }

            this.$app.errorAlert(e)
          }
        }
      })


    },
    isDisabled(){
      if(this.$app.user.is_kasatpel && this.model.peserta.is_verified == 2) return true
      if(this.$app.user.is_kasatpel && this.model.peserta.is_verified == 0) return true
      return false
    }
  }
}
</script>

<style lang="scss">
.confirmation-data {
  padding: .3rem;
  .header {
    font-size: 1.2rem;
    font-weight: bold;
    .close-btn {
      cursor: pointer;
      &:hover {
        font-weight: bolder;
      }
    }
  }
  .pp, .ppu {
    margin-bottom: 1.2rem;
    color: #81868a;
  }
  .pp, .ppu {
    .pp-data, .ppu-data {
      line-height: 1.85rem;
    }
  }
  .ppu {
    margin-top: 1rem;
    .ppu-data {
      .row {
        position: relative;
        .number {
          font-size: 3.5rem;
          font-weight: 600;
          color:rgba($color: #92989C, $alpha: .3);
          position: absolute;
          top: 10%;
          left: 85%;
          transform: translate(-50%, -50%);
          font-family: 'Poppins';
        }
      }
    }
  }
  input, button, .btn, textarea {
    border-radius: .5rem !important;
  }
  .v-select {
    .dropdown-toggle {
      border-radius: .5rem;
      height: 2.375rem;
    }
    &.open {
      .dropdown-toggle {
        border-radius: .5rem .5rem 0 0;
      }
    }
    .dropdown-menu {
      border-radius: 0 0 .5rem .5rem;
    }
  }
  .custom-select {
    border-radius: .5rem !important;
  }
  .footer-confirmation-data {
    text-align: center;
    margin: auto;
    justify-content: center;
  }
  mark {
    margin: 0 -0.4em;
    padding: 0.15em 0.6em;
    border-radius: 0.8em 0.3em;
    background: transparent;
    background-image: linear-gradient(
      to right,
      rgba(255, 225, 0, 0.1),
      rgba(255, 225, 0, 0.7) 4%,
      rgba(255, 225, 0, 0.3)
    );
    -webkit-box-decoration-break: clone;
    box-decoration-break: clone;

    &.red {
      background-image: linear-gradient(
        to right,
        rgba(255, 47, 0, 0.1),
        rgba(255, 47, 0, 0.7) 4%,
        rgba(255, 47, 0, 0.3)
      );
    }
    &.green {
      background-image: linear-gradient(
        to right,
        rgba(22, 206, 68, 0.1),
        rgba(22, 206, 68, 0.7) 4%,
        rgba(22, 206, 68, 0.3)
      );
    }
    &.blue {
      color: #fff;
      background-image: linear-gradient(
        to right,
        rgba(49, 132, 237, 0.3),
        rgba(49, 132, 237, 0.9) 5%,
        rgba(49, 132, 237, 0.5)
      );
    }
  }
  .note-same-number {
    font-size: .7rem;
  }
  .alamat-rumah {
    .label-small {
      font-size: .7rem;
      font-weight: 300;
      margin-top: 5px;
      line-height: .8rem;
    }
  }
  .form-group {
    margin-bottom: .4rem;
  }
  .alamat-rumah {
    margin-bottom: 0;
  }

  .confirm-footer {
    margin-top: 2rem;
  }
}
.status-radio-group, .cust-form-checkbox {
  display: flex;
  align-items: center;

  .custom-radio, .custom-switch {
    .custom-control-label {
      &::before, &::after {
        margin-top: 3px;
      }
    }
  }
}
/* Disable spinner on input type number */
/* Chrome, Safari, Edge, Opera */
input::-webkit-outer-spin-button,
input::-webkit-inner-spin-button {
  -webkit-appearance: none;
  margin: 0;
}
/* Firefox */
input[type=number] {
  -moz-appearance: textfield;
}
</style>
