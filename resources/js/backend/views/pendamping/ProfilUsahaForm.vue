<template>
  <div>
    <ve-loading
      :active="loading"
      :is-full-screen="false"
      spinner="spinner"
      color="#f46a46"
      size="65"
    ></ve-loading>
    <form @submit.prevent="onSubmit" :validate="true">
      <b-row class="justify-content-center profil-usaha">
        <b-col xl="12">
          <b-card class="p-0">
            <h3 class="card-title font-weight-bold" slot="header">
              {{ isNew ? 'Tambah Profil Usaha' : 'Edit Profil Usaha' }}
              <span v-if="$app.user.is_pendamping">
                - {{ profilPeserta.nama }} ({{ profilPeserta.nik }})
              </span>
            </h3>

            <form-profil-usaha
              :model="model"
              :profil-peserta="profilPeserta"
              :peserta="peserta"
              :id="id"
              :col-label="3"
              ref="formProfilUsaha"
              @loading="setLoading"
            ></form-profil-usaha>

            <b-row slot="footer" class="text-right">
              <b-col md>
                <b-button
                  @click.stop="$router.go(-1)"
                  exact
                  variant="danger"
                  class="mr-3"
                  size="md"
                >Batal</b-button>
                <b-button
                  type="submit"
                  variant="success"
                  size="md"
                  :disabled="loading"
                >Simpan</b-button>
              </b-col>
            </b-row>
          </b-card>
        </b-col>
      </b-row>
    </form>
  </div>
</template>

<script>
import _ from 'lodash'
import FormProfilUsahaComponent from '@/backend/components/FormProfilUsaha'
import FormAlamatUsaha from '@/backend/components/FormProfilUsahaNew'

export default {
  name: 'ProfilUsahaForm',
  components: {
    // 'form-profil-usaha':FormProfilUsahaComponent
    'form-profil-usaha': FormAlamatUsaha
  },
  props: ['peserta', 'id'],
  provide() {
    return {
      ['getParentValidator']: this.$validator
    }
  },
  data() {
    return {
      loading: false,
      profilPeserta: {
        nik: null,
        nama: null,
        kelurahan: null,
        kabupaten: null,
        kecamatan: null,
        provinsi: null,
        no_rt: null,
        no_rw: null,
        alamat: null
      },
      model: {
        kode_kbli:null,
        id_jenis_usaha: null,
        jenis_usaha: null,
        status_badan_usaha: null,
        nama_lengkap_perusahaan: null,
        nama_komersil: null,
        nib: null,
        modal_usaha: null,
        total_omset: null,
        tenaga_kerja: null,
        npwp: null,
        mulai_beroperasi: null,
        tempat_usaha: null,
        alamat_usaha: {
          alamat_usaha: null,
          kelurahan: null,
          kecamatan: null,
          kabupaten: null,
          provinsi: null,
          no_rt: null,
          no_rw: null
        },
        alamat: null,
        kelurahan: null,
        kabupaten: null,
        kecamatan: null,
        provinsi: null,
        no_rt: null,
        no_rw: null,
        geotagging: null,
        email: null,
        ponsel: null,
        website_utama: null,
        alamat_rumah: null,
        websites: [{ id: null, jenis: null, url: null }],
        // katalog_produks : [],
        // photos : [],
        katalog_produks: [
          {
            nama_produk: null,
            deskripsi: null,
            hargaAsli: 0,
            harga: 0,
            hasDiskon: false,
            diskonIsManual: false,
            diskonPersen: null,
            diskon: null,
            foto_produk: [
              { id: null, file: null },
              { id: null, file: null },
              { id: null, file: null },
              { id: null, file: null },
              { id: null, file: null }
            ]
          }
        ],
        photos: [
          [
            { image_url: null },
            { image_url: null },
            { image_url: null },
            { image_url: null },
            { image_url: null }
          ]
        ],
        images: []
      }
    }
  },
  computed: {
    isNew() {
      return this.id === undefined || this.id === null
    }
  },
  methods: {
    async onSubmit() {
    this.loading = true
      try {
        let frm = new FormData()
        let formData = this.$app.objectToFormData(this.model, frm)
        formData.append('isNew', this.isNew)
        let url = this.isNew
          ? this.$app.route('api.profilusaha.update', {
              user_id: this.$app.user.id
            })
          : this.$app.route('api.profilusaha.update-by-id', {
              id: this.id
            })

        let { data } = await this.$http

          .post(url, formData)

          .catch(error => {
            this.loading = false
            let vm = this
            if (error.response && error.response.status === 422) {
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
            this.loading = false
          })
        if (data.code == 501) {
          this.$app.swal({
            type: 'error',
            title: 'Periksa Kembali',
            text: data.message
          })
        } else {
          if (this.isNew) {
            this.$app.noty['success']('Berhasil menambah profil usaha')
          } else {
            this.$app.noty['success']('Berhasil mengubah profil usaha')
          }

          return this.$router.push('/profil-usaha')
        }
      } catch (error) {
        this.$app.error(error)
      }
    },
    setLoading(value) {
      this.loading = value
    }
  }
}
</script>

<style>
.preview {
  /* max-width: 30rem; */
  z-index: 9999;
}
.profil-usaha .v-select .dropdown-toggle {
  border: 1px solid rgba(0, 40, 100, 0.12);
  border-radius: 3px !important;
  line-height: 1.5 !important;
  height: 2.375rem !important;
}
.profil-usaha .badge-required {
  border: 1px solid #f46a46 !important;
  background: #fff !important;
  color: #f46a46 !important;
  font-size: 0.55rem;
}
.hide-me {
  position: absolute;
  width: calc(100% - 1px);
  height: calc(100% - 1px);
  border: none;
  border-radius: 5px;
  background: none;
  left: 0%;
  bottom: 10px;
  z-index: -1;
  opacity: 0 !important;
}

/* Disable spinner on input type number */
/* Chrome, Safari, Edge, Opera */
input::-webkit-outer-spin-button,
input::-webkit-inner-spin-button {
  -webkit-appearance: none;
  margin: 0;
}
/* Firefox */
input[type='number'] {
  -moz-appearance: textfield;
}
.alamat-rumah .label-small {
  font-size: 12px !important;
  font-weight: 300 !important;
  margin-top: 5px !important;
}
.btn-add-market {
  float: right;
  position: relative;
  padding: 0.3rem;
  cursor: pointer !important;
}
.btn-add-market:hover {
  color: #fff;
  background-color: #4b9400;
  border-color: #448700;
}
</style>

<style lang="scss">
.dropdown-menu {
  li {
    > a {
      padding: 4px 12px;

      .item-opt {
        display: flex;
        align-items: center;
        justify-content: center;
      }
    }
  }
}

.item-opt-selected {
  display: flex;
  align-items: center;
  justify-content: center;
  flex-wrap: nowrap;
}

.info-pengisian-url {
  padding: 0.8rem 0;

  .info-web {
    small {
      font-size: 0.65rem;
    }
  }
}

.input-group-prepend {
  .input-group-text {
    background-color: #f3f5f9;
  }
}
</style>
