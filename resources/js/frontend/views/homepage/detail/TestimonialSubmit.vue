<template>
  <div class="testi-form-submit">
    <h4>Bagikan Pengalamanmu Disini</h4>
    <div class="wrapper">
      <ve-loading :active="pending" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading>
      <b-form @submit.prevent="onSubmit" :novalidate="true">
        <b-form-group
          label="NIK Peserta"
          label-for="nik"
        >
          <b-input-group
            class="mb-2 mr-sm-2 mb-sm-0 w-50"
          >
            <b-form-input
              id="nik"
              name="nik"
              type="text"
              v-mask="'################'"
              v-model.trim="peserta.nik"
              autocomplete="off"
              style="border-radius: .4rem 0 0 .4rem !important;height:auto;"
            ></b-form-input>
            <b-input-group-append>
              <b-button
                size="sm"
                variant="success"
                :disabled="!peserta.nik"
                @click="cariPeserta()"
                class="mb-0 text-capitalize"
                style="border-radius: 0 .4rem .4rem 0 !important"
              >
                Cari
              </b-button>
            </b-input-group-append>
          </b-input-group>
          <div class="detail-peserta pt-2">
            <ve-loading :active="loadingFind" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading>
            <b-row>
              <b-col lg="5">
                <b-form-group
                  label-class="mb-0 pb-0"
                >
                  <template slot="label"><small class="font-weight-bold ">Nama Peserta</small></template>
                  {{ peserta.nama | nullOrDash }}
                  <b-form-input
                    id="nama_peserta"
                    class="hide-me"
                    name="nama_peserta"
                    type="text"
                    v-validate="'required'"
                    data-vv-name="nama_peserta"
                    data-vv-as="Nama Peserta"
                    :class="{'is-invalid': errors.has('nama_peserta')}"
                    v-model="model.nama_peserta"
                  ></b-form-input>
                  <div
                    v-show="errors.has('nama_peserta')"
                    class="invalid-feedback"
                    v-cloak
                  >{{ errors.first('nama_peserta') }}</div>
                </b-form-group>
              </b-col>
              <b-col lg="7">
                <b-form-group
                  label-class="mb-0 pb-0"
                >
                  <template slot="label"><small class="font-weight-bold">Nama Usaha</small></template>
                  <b-form-input
                    id="nama_usaha"
                    class="hide-me"
                    name="nama_usaha"
                    v-validate="'required'"
                    data-vv-name="nama_usaha"
                    data-vv-as="Nama Usaha"
                    type="text"
                    v-model="model.nama_usaha"
                    :class="{'is-invalid': errors.has('nama_usaha')}"
                  ></b-form-input>
                  {{ peserta.nama_usaha | nullOrDash }}
                  <div
                    v-show="errors.has('nama_usaha')"
                    class="invalid-feedback"
                    v-cloak
                  >{{ errors.first('nama_usaha') }}</div>
                </b-form-group>
              </b-col>
            </b-row>
          </div>
        </b-form-group>

        <b-form-group
          label="Testimoni"
          label-for="desc"
          description="Maksimal 250 karakter"
        >
          <b-form-textarea
            id="desc"
            name="desc"
            v-validate="'required|max:250'"
            data-vv-name="desc"
            data-vv-as="Deskripsi"
            :class="{'is-invalid': errors.has('desc')}"
            v-model="model.desc"
            autocomplete="off"
            style="overflow:hidden;"
            rows="3"
            max-rows="8"
          ></b-form-textarea>
          <div
            v-show="errors.has('desc')"
            class="invalid-feedback"
            v-cloak
          >{{ errors.first('desc') }}</div>
        </b-form-group>

        <b-row>
          <b-col cols="3">
            <b-form-group
              label="Foto Pengusaha"
              label-for="image"
            >
              <b-input
                class="hide-me"
                :required="!images.pengusahaPreview"
                name="foto_pengusaha"
                v-validate="'required'"
                data-vv-name="foto_pengusaha"
                :class="{'is-invalid': errors.has('foto_pengusaha')}"
                data-vv-as="Foto Pengusaha"
                v-model="images.pengusaha"
              ></b-input>
              <image-cropper
                size="md"
                quality="med"
                :aspect-ratio="4/5"
                @process="onProcess($event, 'pengusaha')"
              >
                <b-img
                  class="image-preview"
                  :src="images.pengusahaPreview"
                  variant="white"
                ></b-img>
              </image-cropper>
              <div
                v-show="errors.has('foto_pengusaha')"
                class="invalid-feedback"
                v-cloak
              >{{ errors.first('foto_pengusaha') }}</div>
            </b-form-group>
          </b-col>
          <b-col cols="3">
            <b-form-group
              label="Foto Produk"
              label-for="image"
            >
              <b-input
                class="hide-me"
                :required="!images.produkPreview"
                name="foto_produk"
                v-validate="'required'"
                data-vv-name="foto_produk"
                :class="{'is-invalid': errors.has('foto_produk')}"
                data-vv-as="Foto Produk"
                v-model="images.produk"
              ></b-input>
              <image-cropper
                size="md"
                quality="med"
                :aspect-ratio="4/5"
                @process="onProcess($event, 'produk')"
              >
                <b-img
                  class="image-preview"
                  :src="images.produkPreview"
                  variant="white"
                ></b-img>
              </image-cropper>
              <div
                v-show="errors.has('foto_produk')"
                class="invalid-feedback"
                v-cloak
              >{{ errors.first('foto_produk') }}</div>
            </b-form-group>
          </b-col>
        </b-row>
        <div class="mt-4 text-center" style="padding:0 6rem;">
          <b-button type="submit" pill block variant="jakpreneur" size="md">Submit</b-button>
        </div>
      </b-form>
    </div>
  </div>
</template>

<script>
import ImageCropper from '@/backend/components/ImageCropper'
import form from '@/backend/mixins/form'
import { nextTick } from 'vue'

export default {
  name: 'TestimonialSubmit',
  components: {ImageCropper},
  filters: {
    nullOrDash(val) {
      return val ? val : '-'
    }
  },
  mixins: [form],
  data() {
    return {
      model: {
        title: null,
        desc: null,
        peserta_id: null,
        nama_peserta: null,
        nama_usaha: null,
        order: null,
        has_pengusaha_image: false,
        has_produk_image: false,
      },
      peserta: {
        nik: null,
        nama: null,
        nama_usaha: null
      },
      loadingFind: false,
      images: {
        pengusaha: null,
        pengusahaPreview: null,
        produk: null,
        produkPreview: null
      }
    }
  },
  watch: {
    'images.pengusaha': function(n, o) {
      if(n) {
        this.images.pengusahaPreview = n.inputURL
      }
    },
    'images.produk': function(n, o) {
      if(n) {
        this.images.produkPreview = n.inputURL
      }
    },
  },
  async created() {
    if(this.isNew) {
      this.images.pengusahaPreview = '/images/placeholder-portrait.png'
      this.images.produkPreview = '/images/placeholder-portrait.png'
    }
  },
  methods: {
    async onProcess(e, type) {
      this.images[type] = e
    },
    resetPeserta() {
      this.model.nama_peserta = null
      this.model.nama_usaha = null
      this.peserta.nama = null
      this.peserta.nama_usaha = null
    },
    resetAll() {
      this.peserta.nik = null
      this.peserta.nama = null
      this.peserta.nama_usaha = null

      this.model.title = null
      this.model.desc = null
      this.model.peserta_id = null
      this.model.nama_peserta = null
      this.model.nama_usaha = null
      this.model.order = null
      this.model.has_pengusaha_image = false
      this.model.has_produk_image = false

      this.images.pengusaha= null
      this.images.pengusahaPreview= null
      this.images.produk= null
      this.images.produkPreview= null

      this.$nextTick(() => {
        this.$validator.reset()
      })
    },
    async cariPeserta(){
      this.resetPeserta()
      this.loadingFind = true
      let vm = this
      let { data } = await this.$http
      .get(this.$app.route('api.peserta.show-by-nik', {peserta:this.peserta.nik}))
      .finally(() => {
        vm.loadingFind = false
      })

      if(data.data === null) {
        this.$app.error('Peserta tidak ditemukan!')
        return false
      }

      this.peserta = data?.data
      this.model.peserta_id = data.data.id
      this.model.nama_peserta = data?.data?.nama
      this.model.nama_usaha = data?.data?.nama_usaha
    },
    onModelChanged() {
      this.images.pengusahaPreview = this.model.has_pengusaha_image ? this.model.image_pengusaha : './images/placeholder-portrait.png'
      this.images.produkPreview = this.model.has_produk_image ? this.model.image_produk : './images/placeholder-portrait.png'
    },
    async onSubmit() {
      let isSuccess = await this.$validator.validate()
      if(!isSuccess) return false

      this.pending = true
      let router = this.$router
      let action = this.$app.route(`api.testimonial.submit`)

      let frm = new FormData()

      let formData = this.$app.objectToFormData(this.model, frm)

      formData.append('image_pengusaha', this.images.pengusaha.output, this.images.pengusaha.output.name)
      formData.append('image_produk', this.images.produk.output, this.images.produk.output.name)

      try {
        let { data } = await this.$http.post(action, formData)
        this.pending = false
        this.$app.noty[data.status](data.message)

        this.resetAll()

        this.$emit('done')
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
  }
}
</script>

<style lang="scss">
  .testi-form-submit {
    .image-editor {
      padding: 0 0 .6rem 0;
    }

    .image-preview {
      width: 100%;
      border-radius: .35rem;
      width: calc(1080px/8.8);
      height: calc(1350px/8.8);
      transition: ease-in-out 0.3s;
    }

    .wrapper {
      padding: 1.88rem 2.4rem;
      border-radius: .8rem;
      // border: 1px solid #f46a46;
      box-shadow: rgba(0, 0, 0, 0.1) 0px 1px 6px 0px;
      margin-bottom: 1.2rem;
    }
  }
</style>
