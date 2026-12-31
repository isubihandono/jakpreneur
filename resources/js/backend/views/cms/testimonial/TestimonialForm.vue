<template>
  <div>
    <ve-loading :active="pending" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading>
    <b-card id="testimonial-form">
      <h3 class="card-title font-weight-bold" slot="header">
        <i class="fe fe-edit"></i>
        {{ isNew ? 'Tambah Testimonial' : 'Edit Testimonial' }}
      </h3>

      <b-form class="p-4" @submit.prevent="onSubmit" :novalidate="true">
        <b-form-group
          label="Testimoni"
          label-for="desc"
          :label-cols="3"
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
            max-rows="8"
          ></b-form-textarea>
          <div
            v-show="errors.has('desc')"
            class="invalid-feedback"
            v-cloak
          >{{ errors.first('desc') }}</div>
        </b-form-group>

        <b-form-group
          label="Pilihan Input"
          :label-cols="3"
        >
          <b-form-radio-group
            id="type"
            v-model="selected"
            :options="options"
            button-variant="outline-primary"
            size="sm"
            name="type"
            class="cursor-pointer"
            buttons
          ></b-form-radio-group>
        </b-form-group>

        <template v-if="selected">
          <b-form-group
            label="Nama Peserta"
            label-for="nama_peserta"
            :label-cols="3"
          >
            <b-form-input
              id="nama_peserta"
              name="nama_peserta"
              type="text"
              v-validate="'required'"
              data-vv-name="nama_peserta"
              data-vv-as="Nama Peserta"
              :class="{'is-invalid': errors.has('nama_peserta')}"
              v-model="model.nama_peserta"
              autocomplete="off"
            ></b-form-input>
            <div
              v-show="errors.has('nama_peserta')"
              class="invalid-feedback"
              v-cloak
            >{{ errors.first('nama_peserta') }}</div>
          </b-form-group>
          <b-form-group
            label="Nama Usaha"
            label-for="nama_usaha"
            :label-cols="3"
          >
            <b-form-input
              id="nama_usaha"
              name="nama_usaha"
              v-validate="'required'"
              data-vv-name="nama_usaha"
              data-vv-as="Nama Usaha"
              type="text"
              v-model="model.nama_usaha"
              :class="{'is-invalid': errors.has('nama_usaha')}"
              autocomplete="off"
            ></b-form-input>
            <div
              v-show="errors.has('nama_usaha')"
              class="invalid-feedback"
              v-cloak
            >{{ errors.first('nama_usaha') }}</div>
          </b-form-group>
        </template>
        <template v-else>
          <b-form-group
            label="NIK Peserta"
            label-for="nik"
            :label-cols="3"
          >
            <b-input-group
              class="mb-3"
            >
              <b-form-input
                id="nik"
                name="nik"
                type="text"
                v-mask="'################'"
                v-model.trim="peserta.nik"
                autocomplete="off"
              ></b-form-input>
              <b-input-group-append>
                <b-button size="sm" variant="success" :disabled="!peserta.nik" @click="cariPeserta()">Cari</b-button>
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
        </template>


        <b-form-group
          label="Gambar"
          label-for="image"
          :label-cols="3"
          :feedback="feedback('image')"
        >
          <b-input class="hide-me" :required="!imagePreview"></b-input>
          <image-cropper
            size="md"
            quality="med"
            :aspect-ratio="4/5"
            @process="onProcess"
          >
            <b-img
              class="image-preview"
              :src="imagePreview"
              variant="white"
            ></b-img>
          </image-cropper>
          <small class="text-muted">Recomended image size 1080*1350px pixel or Ratio 4:5</small>
        </b-form-group>

        <div class="mt-5 text-right">
          <b-button type="button" variant="danger" size="sm" @click="$router.go(-1)" class="mr-1">Batal</b-button>
          <b-button type="submit" variant="success" size="sm">Simpan</b-button>
        </div>
      </b-form>
    </b-card>
  </div>
</template>

<script>
import axios from 'axios'
import form from '@/backend/mixins/form'
import ImageCropper from '@/backend/components/ImageCropper'
import _ from 'lodash'
// eslint-disable-next-line no-unused-vars
import { groupBy, forEach } from 'lodash/collection'

export default {
  name: 'TestimonialForm',
  components: {ImageCropper},
  filters: {
    nullOrDash(val) {
      return val ? val : '-'
    }
  },
  mixins: [form],
  data() {
    return {
      permissions: [],
      modelName: 'testimonial',
      resourceRoute: 'testimonial',
      listPath: '/testimonial',
      image: null,
      model: {
        title: null,
        desc: null,
        peserta_id: null,
        nama_peserta: null,
        nama_usaha: null,
        order: null,
        has_image: false,
        image: null,
      },
      peserta: {
        nik: null,
        nama: null,
        nama_usaha: null
      },
      loadingFind: false,
      selected: true,
      options: [
        { text: 'Manual', value: true },
        { text: 'Menggunakan NIK', value: false },
      ],
      dataJenisUsaha: [],
      imagePreview: null,
    }
  },
  watch: {
    'image': function(n, o) {
      if(n) {
        this.imagePreview = n.inputURL
      }
    },
  },
  async created() {
    if(this.isNew) {
      this.imagePreview = '/images/placeholder-portrait.png'
    }
  },
  methods: {
    async onProcess(result) {
      this.image = result
    },
    onModelChanged() {
      this.imagePreview = this.model.has_image ? this.model.image : '/images/placeholder-portrait.png'
    },
    async cariPeserta(){
      this.loadingFind = true
      let vm = this
      let { data } = await this.$http
      .get(this.$app.route('api.peserta.show-by-nik', {peserta:this.peserta.nik}))
      .finally(() => {
        vm.loadingFind = false
      })

      this.peserta = data?.data
      this.model.peserta_id = data.data.id
      this.model.nama_peserta = data?.data?.nama
      this.model.nama_usaha = data?.data?.nama_usaha
    },
    async onSubmit() {
      let isSuccess = await this.$validator.validate()
      if(!isSuccess) return false

      this.pending = true
      let router = this.$router
      let action = this.isNew
        ? this.$app.route(`admin.${this.resourceRoute}.store`)
        : this.$app.route(`admin.${this.resourceRoute}.update`, {
            [this.modelName]: this.id
          })

      let frm = new FormData()
      if (!this.isNew) {
        frm.append('_method', 'PATCH') //ini perlu diset diawal untuk mengantisipasi data yang banyak
      }

      let formData = this.$app.objectToFormData(this.model, frm)
      if(this.image) {
        formData.append('image', this.image.output, this.image.output.name)
      }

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
    },
  }
}
</script>
<style lang="scss">
  #testimonial-form {
    .image-preview {
      border-radius: .35rem;
      width: calc(1080px/5);
      height: calc(1350px/5);
      transition: ease-in-out 0.3s;
    }
  }

.hide-me {
  position: absolute;
  width: calc(100% - 1px);
  height: calc(100% - 1px);
  border: none;
  border-radius: 5px;
  background: none;
  left: 0%;
  bottom: 0;
  z-index: -1;
  opacity: 0;
}
</style>
