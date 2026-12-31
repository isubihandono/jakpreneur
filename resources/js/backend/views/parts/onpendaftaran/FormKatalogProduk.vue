<template>
  <div>
    <ve-loading :active="loading || pending" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading>
    <b-row class="justify-content-center produk">
      <b-col xl="10" class="mx-auto">
        <b-alert show variant="primary" class="text-center">
          <strong>Katalog Produk</strong> digunakan untuk memasarkan produk anda pada Website <span class="font-weight-bold jakpreneur-color">Jakpreneur</span>. <br>Jika anda <u>belum siap</u> dengan produk anda, silahkan klik tombol <strong>Simpan</strong>. Selanjutnya anda bisa menambahkan produk anda pada menu profile usaha.
        </b-alert>
      </b-col>
      <b-col xl="12" class="mt-2">
        <produk-form :model="model" :preview="images" @process="prosesData" @update-discount="updateDiscount"></produk-form>
      </b-col>
    </b-row>
  </div>
</template>

<script>
import form from '../../../mixins/form'
import _ from 'lodash'
import ProdukForm from '@/backend/components/ProdukForm'

export default {
  name: 'FormKatalogProduk',
  components: {ProdukForm},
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
    peserta: {
      type: String,
      default: null
    },
    model: {
      type: Object,
    },
  },
  inject: ["getParentValidator"],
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
    }
  },
  computed: {
    adaGambarProduk() {
      return this.model.gambar_produk.length > 0
    },
  },
  async created() {
    this.model.peserta_id = this.peserta
    this.$validator = this.getParentValidator

    this.model.foto_produk = [
      {id: null, file: null},
      {id: null, file: null},
      {id: null, file: null},
      {id: null, file: null},
      {id: null, file: null}
    ]

    this.model.status = true
  },
  methods: {
    prosesData(res) {
      this.model.foto_produk = res;
    },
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

          Object.keys(data).forEach(key => {
            if (key in this.model) {
              this.model[key] = data[key]
            }
          })

          this.model.foto_produk = Object.assign(this.model.foto_produk, data.gambar);

          Object.keys(data.gambar).forEach(key => {
            if (key in data.gambar) {
              this.photos[key]['image_url'] = data.gambar[key]['image_url']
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
    updateDiscount(value) {
      this.model.harga_diskon = value
    },
  }
}
</script>

<style>
.preview {
  /* max-width: 30rem; */
  z-index: 9999;
}
.produk .v-select .dropdown-toggle {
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
