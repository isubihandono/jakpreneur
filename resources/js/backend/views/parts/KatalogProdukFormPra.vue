<template>
  <div>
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

            <b-form-group
              label="Nama Produk"
              label-for="nama_produk"
              :label-cols="3"
              :feedback="feedback('nama_produk')"
              description="Nama produk terdiri dari jenis produk, merek, dan keterangan seperti warna, bahan, atau tipe."
            >
              <b-row>
                <b-col md="12">
                  <b-form-input
                    id="nama_produk"
                    name="nama_produk"
                    required
                    placeholder
                    v-model="model.nama_produk"
                    :state="state('nama_produk')"
                  ></b-form-input>
                </b-col>
              </b-row>
            </b-form-group>
            <b-form-group
              label="Foto Produk"
              label-for="foto_produk"
              :label-cols="3"
              :feedback="feedback('foto_produk')"
            >
              <b-row class="foto_produk_group pt-2 pb-2">
                <template v-for="(foto, index) in model.foto_produk">
                  <div class="product-image" :key="index">
                    <label :ref="`labelImg${index}`" :for="`produk_${index}`">
                      <div class="product-image-container">
                        <div class="image-square">
                          <span :ref="`imgIcon${index}`" class="image-icon"></span>
                          <b-form-file
                            :id="`produk_${index}`"
                            :ref="`imgProduk${index}`"
                            class="d-none"
                            accept="image/*"
                            value=""
                            @change="selectProductPict"
                          >
                          </b-form-file>
                          <b-img :src="photos[index].image_url" fluid class="img-product" width="100%"></b-img>
                        </div>
                      </div>
                    </label>
                    <h3 class="btn-remove-pict" v-if="hasImage(foto.id, index)">
                      <b-badge
                        @click="removeGambar(index)"
                        pill
                        variant="danger"
                        v-b-tooltip.hover
                        title="Hapus Gambar"
                      >
                        <i class="fe fe-trash"></i>
                      </b-badge>
                    </h3>
                  </div>
                </template>
                <div class="small text-muted">Format gambar .jpg .jpeg .png dan ukuran maksimal 10 Mb</div>
              </b-row>
            </b-form-group>
            <b-form-group
              label="Harga"
              label-for="harga"
              :label-cols="3"
              :feedback="feedback('harga')"
            >
              <currency-input
                class="form-control"
                required
                :decimal-length="0"
                v-model="model.harga_min"
                currency="IDR"
                locale="id">
              </currency-input>
            </b-form-group>
            <b-form-group
              label="Keterangan Produk"
              label-for="keterangan"
              :label-cols="3"
              :feedback="feedback('keterangan')"
            >
              <b-row>
                <b-col md="12">
                  <b-form-textarea
                    id="keterangan"
                    name="keterangan"
                    placeholder
                    v-model="model.keterangan"
                    :state="state('keterangan')"
                  ></b-form-textarea>
                </b-col>
              </b-row>
            </b-form-group>
            <b-form-group
              label="Status Produk"
              label-for="status_produk"
              :label-cols="3"
              :feedback="feedback('status_produk')"
            >
              <c-switch
                :checked="model.status"
                @change="onActiveToggle(row.item.slug_path)"
              ></c-switch>
            </b-form-group>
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
  mixins: [form],
  props: {
    profilusaha: {
      type: String,
      default: null
    },
    // pks: {
    //   type: String,
    //   default: null
    // }
  },
  data() {
    return {
      loading: false,
      pesertaKelompokSasaran: {},
      resourceRoute: 'katalog-usaha-pra',
      // listPath: '/katalog-usaha',
      photos: [
        {image_url: null},
        {image_url: null},
        {image_url: null}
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
          {id: null, file: null}
        ],
        images: [],
        harga_min: 0,
        keterangan: null,
        status: true
      }
    }
  },
  computed: {
    adaGambarProduk() {
      return this.model.gambar_produk.length > 0
    },
  },
  async created() {
    await this.fetchProfilUsaha()
  },
  methods: {
    hasImage(id = null, index) {
      if(id) {
        this.$refs[`labelImg${index}`][0].setAttribute('for', [`produk_${index} has-image`])
        return true
      }

      return false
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
        this.$app.route('admin.peserta-pra-profil-usaha.show', { id: this.profilusaha })
      )
      this.profilUsaha = data
      this.model.peserta_id = this.profilUsaha.peserta_id
      this.model.peserta_kelompok_sasaran_id = this.profilUsaha.peserta.kelompok_sasaran_id
      this.model.profil_usaha_id = this.profilUsaha.id
      this.loading = false
    },
    selectProductPict(pict) {
      let vm = this
      var input = pict.target
      var id = pict.target.id.split('_').pop()
      let label = [...vm.$refs[`labelImg${id}`]].shift()
      let img = [...vm.$refs[`imgProduk${id}`]].shift()

      if (input.files && input.files[0]) {
        if(input.files[0].size > 1024 * 1024 * 10) {
          this.$app.swal({
            title: 'Mohon maaf',
            type: 'warning',
            text: 'File gambar produk total size maksimum 10MB!',
            showCloseButton: false,
            showCancelButton: false,
            confirmButtonClass: 'btn-confirm-cust',
            confirmButtonColor: '#ffffff',
            reverseButtons: true,
          })
          img.reset()
          return false
        }

        var reader = new FileReader()
        reader.onload = (e) => {
          vm.model.foto_produk[id].id = id
          vm.model.foto_produk[id].file = input.files[0]
          vm.photos[id].image_url = e.target.result
          label.setAttribute('for', [`produk_${id} has-image`])
        }
        reader.readAsDataURL(input.files[0])
      }
    },
    removeGambar(id) {
      this.model.images = this.model.foto_produk.filter((file, index) => {
        return index === id
      })
      this.model.foto_produk[id].id = null
      this.photos[id].image_url = null
      this.$refs[`labelImg${id}`][0].setAttribute('for', [`produk_${id}`])
      this.$refs[`imgProduk${id}`][0].reset()
    },
    async onSubmit() {
      this.pending = true
      let router = this.$router
      let action = this.isNew
        ? this.$app.route(`admin.${this.resourceRoute}.store`, {
          profil_usaha: this.profilusaha
        })
        : this.$app.route(`admin.${this.resourceRoute}.update-v2`, {
            katalog_usaha: this.id,
            profil_usaha: this.profilusaha
          })
      let frm = new FormData()

      if (!this.isNew) {
        frm.append('_method', 'PATCH')  //ini perlu diset diawal untuk mengantisipasi data yang banyak
      }

      let formData = this.$app.objectToFormData(this.model, frm)

      try {
        let { data } = await this.$http.post(action, formData)
        this.pending = false

        this.$app.noty[data.status](data.message)
        if (this.listPath) {
          router.push(this.listPath)
        } else {
          router.go(-1)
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
    }
  }
}
</script>

<style>
.preview {
  /* max-width: 30rem; */
  z-index: 9999;
}
.v-select .dropdown-toggle {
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
  .foto_produk_group {
    display: inline-block;
    padding-left: 0.75rem;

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
      label[for*="has-image"] {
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
        opacity: .5;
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
        opacity: .5;
        background-size: contain;
        background-position: center center;
        background-repeat: no-repeat;
        background-image: url('/assets/jakpreneur/imgplaceholder.svg');
      }
    }
  }
</style>
