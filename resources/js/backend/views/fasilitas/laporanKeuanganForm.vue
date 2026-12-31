<template>
  <div>
    <ve-loading :active="pending" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading>
    <b-card id="perizinan-form">
      <h3 class="card-title font-weight-bold" slot="header">
        <i class="fe fe-edit"></i>
        {{ isNew ? 'Tambah Fasilitas Laporan Keuangan' : 'Edit Fasilitas Laporan Keuangan' }}
      </h3>
      <form class="p-4" @submit.prevent="onSubmit">
        <b-form-group
          label="Gambar Fasiitas"
          label-for="gambar_fasilitas"
          :label-cols="2"
          :feedback="feedback('gambar_fasilitas')"
        >
          <b-input class="hide-me" :required="!image_preview"></b-input>
          <image-cropper
            size="md"
            quality="med"
            :aspect-ratio="1/1"
            @process="onProcess"
          >
            <b-img
              class="image-preview"
              :src="image_preview"
              variant="white"
            ></b-img>
          </image-cropper>
          <small class="text-muted">Rasio gambar 1 : 1</small>
        </b-form-group>
        <b-form-group
          :label="$t('validation.attributes.title')"
          label-for="title"
          horizontal
          :label-cols="2"
          :feedback="feedback('title')"
        >
          <b-form-input
            id="title"
            name="title"
            required
            placeholder="title"
            v-model="model.title"
            :state="state('title')"
          ></b-form-input>
        </b-form-group>
        <b-form-group
          label="Sub Title"
          label-for="sub_title"
          horizontal
          :label-cols="2"
          :feedback="feedback('sub_title')"
        >
          <b-form-input
            id="sub_title"
            name="sub_title"
            required
            placeholder="sub title"
            v-model="model.sub_title"
            :state="state('sub_title')"
          ></b-form-input>
        </b-form-group>
        <b-form-group
          label="Link"
          label-for="link"
          horizontal
          :label-cols="2"
          :feedback="feedback('link')"
        >
          <b-form-input
            id="link"
            name="link"
            required
            placeholder="Link"
            v-model="model.link"
            :state="state('link')"
          ></b-form-input>
        </b-form-group>
        <b-form-group label="Urutan" label-for="urutan" :label-cols="2">
          <b-form-input
            id="urutan"
            name="urutan"
            type="number"
            v-model="model.urutan_id"
            required
            no-wheel
            autocomplete="off"
          ></b-form-input>
        </b-form-group>
        <b-form-group label="Deskripsi" label-for="description" :label-cols="2">
          <p-richtexteditor
            name="description"
            v-model="model.description"
          ></p-richtexteditor>
          <!-- <b-form-textarea
            id="description"
            name="description"
            v-model="model.description"
            autocomplete="off"
          ></b-form-textarea> -->
        </b-form-group>
        <div class="mt-4 text-right">
          <b-button type="button" variant="danger" @click="$router.go(-1)" class="mr-1">Batal</b-button>
          <b-button type="submit" variant="success">Simpan</b-button>
        </div>
      </form>
    </b-card>
  </div>
</template>

<script>
import form from '../../mixins/form'
import ImageCropper from '../../components/ImageCropper'

export default {
  name: 'FasilitasLaporanKeuanganCreate',
  components: {ImageCropper},
  mixins: [form],
  data() {
    return {
      modelName: 'fasilitas-laporan-keuangan',
      resourceRoute: 'fasilitas-laporan-keuangan',
      listPath: '/fasilitas-laporan-keuangan',
      image: null,
      image_preview: null,
      model: {
        title: null,
        sub_title: null,
        urutan_id: null,
        description: null,
        has_fasilitas_laporan_keuangan_image: null,
        thumbnail_image_path: null,
        link: null,
      }

    }
  },
  watch: {
    'model.has_fasilitas_laporan_keuangan_image': function(n, o) {
      if(n) {
        this.image_preview = this.model.thumbnail_image_path
      }
    },
    'image': function(n, o) {
      if(n) {
        this.image_preview = n.inputURL
      }
    },
  },
    async created() {
    // await this.getAllBanner()()
    if(this.isNew) {
      this.image_preview = '/images/placeholder-landscape.png'
    }
  },
  methods:{
    selectImage(e) {
      let input = e.target
      if (!input.files) return
      if (!URL) return
      this.output = input.files[0]
      this.outputURL = URL.createObjectURL(input.files[0])
      this.image_preview = this.outputURL
    },
    async fetchData(){
      this.loading = true
      try {
        if (this.isNew == false) {
          let { data } = await this.$http.get(this.$app.route('admin.fasilitas-laporan-keuangan.show', {
            ['keuangan']: this.id
          }))

          Object.keys(data).forEach(key => {
            if (key in this.model) {
              this.model[key] = data[key]
            }
          })
        }      } catch (error) {
        this.$app.error(error)
      }

      this.loading = false
    },
    async onProcess(result) {
      this.image = result
    },
    async onSubmit(){
      this.pending = true
      let router = this.$router
      let action = this.isNew
          ? this.$app.route(`admin.${this.resourceRoute}.store`)
          : this.$app.route(`admin.${this.resourceRoute}.update`, {
              ['keuangan']: this.id
      })
      // console.log({action: action});
      // return false
      let frm = new FormData()
      if (!this.isNew) {
        frm.append('_method', 'PATCH') //ini perlu diset diawal untuk mengantisipasi data yang banyak
      }

      // console.log({router: action});
      // return false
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
    }
  }
}
</script>
<style lang="scss">
  #perizinan-form {
    .image-preview {
      border-radius: .35rem;
      margin: .7rem 0;
      width: 200px;
      height: auto;
      transition: ease-in-out 0.3s;
      img {
        border-radius: .35rem;
        width: 350px;
        height: auto;
        &.image-cover {
          object-fit: cover;
          object-position: right top;
        }
      }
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
