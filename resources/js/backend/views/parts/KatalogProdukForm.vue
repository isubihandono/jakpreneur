<template>
  <div class="katalog-produk">
    <ve-loading :active="loading || pending" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading>
    <form @submit.prevent="onSubmit">
      <b-row class="justify-content-center produk">
        <b-col xl="12">
          <b-card class="p-3">
            <h3 class="card-title font-weight-bold" slot="header">
              <i class="fe fe-edit"></i>
              <!-- Tambah Produk -->
              {{ isNew ? 'Tambah Katalog Produk' : 'Edit Katalog Produk' }}
            </h3>
            <produk-form
              v-if="!loading"
              :model="model"
              :preview="images"
              @process="prosesData"
              @update-discount="updateDiscount"
            ></produk-form>
            <b-row slot="footer">
              <b-col md class="text-right">
                <b-button @click.stop="$router.go(-1)" exact variant="danger" size="md">Batal</b-button>
                <b-button
                  type="submit"
                  variant="success"
                  class="ml-3"
                  size="md"
                  :disabled="pending"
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
import form from '../../mixins/form'
import _ from 'lodash'

export default {
  name: 'KatalogUsahaForm',
  components: {
    ProdukForm: () =>
      import(/* webpackChunkName: "backend-peserta" */ '@/backend/components/ProdukForm'),
  },
  mixins: [form],
  props: {
    profilusaha: {
      type: String,
      default: null
    },
    pks: {
      type: String,
      default: null
    },
  },
  data() {
    return {
      loading: false,
      pesertaKelompokSasaran: {},
      resourceRoute: 'katalog-usaha',
      images: [
        {id: null, file: null, image_url: null},
        {id: null, file: null, image_url: null},
        {id: null, file: null, image_url: null},
        {id: null, file: null, image_url: null},
        {id: null, file: null, image_url: null},
      ],
      profilUsaha: {},
      model: {
        id: null,
        peserta_id: null,
        peserta_kelompok_sasaran_id: null,
        profil_usaha_id: null,
        nama_produk: null,
        foto_produk: [
          {id: null, file: null},
          {id: null, file: null},
          {id: null, file: null},
          {id: null, file: null},
          {id: null, file: null}
        ],
        harga_min: 0,
        keterangan: null,
        status: true,
        diskon:false,
        fielddiskon: 0,
        harga_diskon: 0,
        isKategoriPemasaran: null
      }
    }
  },
  // watch: {
  //   'model.diskon': function() {
  //     if(this.model.diskon == false) {
  //       this.clearDiskon()
  //     }
  //   },
  // },
  async created() {
    await this.fetchProfilUsaha()
  },
  methods: {
    async fetchData() {
      this.loading = true

      try {
        if (!this.isNew) {
          let { data } = await this.$http.get(
            this.$app.route(`admin.${this.resourceRoute}.show`, {
              id: this.id,
              profilusaha: this.profilusaha
            })
          )

          Object.keys(data.data).forEach(key => {
            if (key in this.model) {
              this.model[key] = data[key]
            }
          })

          let kategoriPemasaran = data.data.kategori_pemasaran_detail.map(el => {
            return {
              id: el.id,
              nama: el.nama
            }
          })
          this.model.isKategoriPemasaran = kategoriPemasaran
          this.model.nama_produk = data.data.nama_produk
          this.model.harga_min= data.data.harga_min
          this.model.keterangan= data.data.keterangan
          this.model.status= data.data.status
          this.model.diskon= data.data.diskon
          this.model.fielddiskon= data.data.fielddiskon
          this.model.harga_diskon= data.data.harga_diskon
          this.model.foto_produk = Object.assign(this.model.foto_produk, data.gambar);

          Object.keys(data.data.gambar).forEach(key => {
            if (key in data.data.gambar) {
              this.images[key]['image_url'] = data.data.gambar[key]['image_url']
            }
          })
        }
      } catch (error) {
        this.$app.error(error)
      }

      this.loading = false
    },
    async fetchProfilUsaha() {
      this.loading = true
      let { data } = await this.$http.get(
        this.$app.route('admin.peserta-profil-usaha.show', { id: this.profilusaha })
      )
      this.profilUsaha = data
      this.model.peserta_id = this.profilUsaha.peserta_id
      this.model.peserta_kelompok_sasaran_id = this.profilUsaha.peserta.pks.id
      this.model.profil_usaha_id = this.profilUsaha.id
      this.loading = false
    },
    prosesData(res) {
      this.model.foto_produk = res;
    },
    async onSubmit() {
      this.model.isKategoriPemasaran = _.map(this.model.isKategoriPemasaran, 'id').join(',')
      this.pending = true
      let router = this.$router
      let action = this.isNew
        ? this.$app.route(`admin.${this.resourceRoute}.store-v2`, {
          profil_usaha: this.profilusaha
        })
        : this.$app.route(`admin.${this.resourceRoute}.update-v2`, {
            katalog_usaha: this.id,
            profil_usaha: this.profilusaha
          })
      let frm = new FormData()

      // let kategori_pemasaran = this.model.isKategoriPemasaran ? this.model.isKategoriPemasaran.id : null

      // let model = {...this.model, ...{ isKategoriPemasaran:kategori_pemasaran }}

      if (!this.isNew) {
        frm.append('_method', 'PATCH')  //ini perlu diset diawal untuk mengantisipasi data yang banyak
      }

      // let formData = this.$app.objectToFormData(model, frm)
      let formData = this.$app.objectToFormData(this.model, frm)

      if(this.images) {
        this.images.forEach((data) => {
          if(data.id !== null) {
            formData.append('foto_produk[][file]', this.images[data.id].file.output, this.images[data.id].file.output.name)
          }
        })
      }

      try {
        let { data } = await this.$http.post(action, formData)
        this.pending = false

        this.$app.noty[data.status](data.message)
        if (data.status == 'success') {
          if (this.listPath) {
            router.push(this.listPath)
          } else {
            router.go(-1)
          }
        }
      } catch (e) {
        this.pending = false

        if (!e.response) {
          this.$app.error(e)
          return
        }

        // Validation errors
        if (e.response.status === 422) {
          this.validation = e.response.data
          return
        }

        // session expire errors
        if (e.response.status === 419) {
          this.$app.error('auth session has expire, refreshing the page...')
          window.location.href = '/login'
          return
        }

        let { data } = e.response
        if (typeof data.message !== 'undefined') {
          this.$app.error(data.message)
        }
      }
    },
    // updateHarga(value) {
    //   this.model.harga_diskon = value
    // },
    updateDiscount(value) {
      this.model.harga_diskon = value
    },
    // updateHarga(event) {
    //   this.model.harga_min = event.target.value
    //   this.model.harga_diskon = this.model.harga_min - (this.model.harga_min * (this.model.fielddiskon/100))
    // },
    // updateDiscount(event) {
    //   this.model.harga_diskon = this.model.harga_min - (this.model.harga_min * (this.model.fielddiskon/100))
    // },
    // async clearDiskon() {
    //   // this.model.harga_min= null
    //   this.model.harga_diskon = 0
    //   this.model.fielddiskon = 0
    // },

  }
}
</script>

<style>
.preview {
  /* max-width: 30rem; */
  z-index: 9999;
}
.katalog-produk .v-select .dropdown-toggle {
  border: 1px solid rgba(0, 40, 100, 0.12) !important;
  border-radius: 3px !important;
  line-height: 1.5 !important;
  height: 2.375rem !important;
}
.btn-confirm-cust, .btn-cancel-cust {
  border-style: solid !important;
  border-width: 2px !important;
  border-top-color: rgb(70, 127, 207) !important;
  border-bottom-color: rgb(70, 127, 207) !important;
  border-left-color: rgb(70, 127, 207) !important;
  border-right-color: rgb(70, 127, 207) !important;
  font-size: 1.6rem !important;
  margin-bottom: 15px !important;
}
.btn-confirm-cust {
  color: #f46a46 !important;
  border-top-color: #f46a46 !important;
  border-bottom-color: #f46a46 !important;
  border-left-color: #f46a46 !important;
  border-right-color: #f46a46 !important;
}
.btn-confirm-cust:hover {
  background: #f46a46 !important;
  color: #ffffff !important
}

</style>
<style lang="scss">
  .produk {
    .custom-switch {
      padding-left: 0 !important;
    }
  }
</style>
