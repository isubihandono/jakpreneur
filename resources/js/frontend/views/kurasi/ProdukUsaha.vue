<template>
    <div>
      <div class="ml-n1 mt-5 h4 mb-2 brand-color"><i class="fe fe-help-circle mr-1"></i>Pertanyaan Data Produk Usaha</div>
      <b-row class="px-3 mb-3">
        <b-col sm="6" xl="12" class="mt-2 bg-white rounded px-0 py-2">
            <b-col sm="12" xl="6" class="mt-2 bg-white rounded px-0 py-2">
                <b-form-group
              label="Masukkan Produk / Merk Anda"
              label-class="mt-1 font-weight-bold"
              class="mb-4"
              label-for="nama"
            >
              <b-form-input
                id="nama_produk"
                type="text"
                v-model="model.nama_produk"
                v-validate="'required'"
                name="nama_produk"
                data-vv-name="nama_produk"
                data-vv-as="Nama Produk"
                class="text-uppercase"
              >
              </b-form-input>
              <div v-show="errors.has('nama_produk')" class="invalid-feedback" v-cloak>
                {{ errors.first('nama_produk') }}
              </div>
            </b-form-group>
            </b-col>
            
  
  
            <b-col sm="12" xl="6" class="mt-2 bg-white rounded px-0 py-2">
              <b-form-group
                label="Masukkan Deskripsi Produk Anda"
                label-class="mt-1 font-weight-bold"
                class="mb-4"
              >
                <b-form-input
                  v-validate="'required'"
                  data-vv-name="deskripsi_produk"
                  data-vv-as="Deskripsi Produk"
                  data-vv-delay="900"
                  id="deskripsi_produk"
                  v-model="model.deskripsi_produk"
                  :class="{'is-invalid': errors.has('deskripsi_produk')}"
                  required></b-form-input>
                <div
                  v-show="errors.has('deskripsi_produk')"
                  class="invalid-feedback"
                  v-cloak>{{ errors.first('deskripsi_produk') }}</div>
              </b-form-group>
            </b-col>
            <b-col sm="12" xl="6" class="mt-2 bg-white rounded px-0 py-2">
              <b-form-group
                label="Masukkan Harga Produk Anda"
                label-class="mt-1 font-weight-bold"
                class="mb-4"
              >
              <currency-input
                class="form-control"
                required
                :decimal-length="0"
                v-model="model.harga_produk"
                autocomplete="off"
                currency="IDR"
                locale="id"
              >
              </currency-input>
                <div
                  v-show="errors.has('harga_produk')"
                  class="invalid-feedback"
                  v-cloak>{{ errors.first('harga_produk') }}</div>
              </b-form-group>
            </b-col>
            <b-col sm="3" xl="3" class="mt-2 bg-white rounded px-0 py-2">
                <b-form-group
              label="Foto Produk"
              label-for="foto_produk"
              :label-cols="3"
            >
              <b-input class="hide-me" :required="!imagePreview"></b-input>
              <image-cropper
                size="md"
                quality="med"
                :aspect-ratio="1 / 1"
                @process="onProcess"
              >
                <b-img
                  class="image-preview"
                  :src="imagePreview"
                  variant="white"
                ></b-img>
              </image-cropper>
              <small class="text-muted">Rasio gambar 1 : 1</small>
            </b-form-group>
            </b-col>
        </b-col>
      </b-row>
    </div>
  </template>
  
  <script>
  import form from '../../../backend/mixins/form'
  import ImageCropper from '@/backend/components/ImageCropper'
  import { Validator } from 'vee-validate'
  export default {
    name: 'InfoUmum',
    components: { ImageCropper },
    props: {
      model: {
        type: Object,
        default: () => {},
      },
      fieldErrors: {
        type: Object,
        default: () => {},
      },
    },
    inject: ["getParentValidator"],
    data() {
      return {
        selectKabupatenLoading: false,
        selectKecamatanLoading: false,
        selectKelurahanLoading: false,
        dataKabupaten: [],
        dataKecamatan: [],
        dataKelurahan: [],
        image: null,
        imagePreview: null,
        foto_produk: null,
      }
    },
    watch: {
        image: function(n, o) {
            if (n) {
                this.imagePreview = n.inputURL
            }
        }
    },
    async created() {
        
    },
    computed: {
      isMobile() {
        if(this.$mq=='tablet' || this.$mq=='mobile') {
          return true;
        }
        return false;
      }
    },
    async created() {
        this.imagePreview = '/images/placeholder-landscape.png'
    },
    methods: {
    onSearchKabupaten(search, loading) {
      loading(true)
      this.searchKabupaten(loading, search, this)
    },
    searchKabupaten: _.debounce((loading, search, vm) => {
      let prov = vm.model.provinsi !== null ? vm.model.provinsi.id : null
      vm.selectKabupatenLoading = true
      vm.$http
        .get(
          vm.$app.route('api.kabupaten.search_all', { q: search, prov: 31 })
        )
        .then((res) => {
          vm.dataKabupaten = res.data.items
          return res.data.items
        })
        .then((data) => {
          vm.dataKabupaten = data
        })
        .catch((error) => {})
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
        .get(vm.$app.route('api.kecamatan.search_all', { q: search, kab: kab }))
        .then((res) => {
          vm.dataKecamatan = res.data.items
          return res.data.items
        })
        .then((data) => {
          vm.dataKecamatan = data
        })
        .catch((error) => {})
        .finally(() => {
          loading(false)
          vm.selectKecamatanLoading = false
        })
    }, 850),
    startSearchKecamatan() {
      this.onSearchKecamatan('', () => {})
    },
    onSearchKelurahan(search, loading) {
      loading(true)
      this.searchKelurahan(loading, search, this)
    },
    searchKelurahan: _.debounce((loading, search, vm) => {
      let kec = vm.model.kecamatan !== null ? vm.model.kecamatan.id : null
      vm.selectKelurahanLoading = true
      vm.$http
        .get(vm.$app.route('api.kelurahan.search_all', { q: search, kec: kec }))
        .then((res) => {
          vm.dataKelurahan = res.data.items
          return res.data.items
        })
        .then((data) => {
          vm.dataKelurahan = data
        })
        .catch((error) => {})
        .finally(() => {
          loading(false)
          vm.selectKelurahanLoading = false
        })
    }, 850),
    startSearchKelurahan() {
      this.onSearchKelurahan('', () => {})
    },
    async onProcess(result) {
      this.image = result
    },

    async onSubmit() {
        let isValid = await this.$validator.validateAll()
        if(!isValid) return false
  
        this.loading = true
        this.$emit('loading', true)
        this.model.identitas_pengusaha.bantuan = _.map(this.model.identitas_pengusaha.bantuans, 'id').join(',')
      },
      cekfield(event) {
        if (event === '') {
          return
        }
      },
    },
  }
  </script>
  <style scoped>
  @media screen and (max-width: 575.98px) {
    .logo {
      display: none;
    }
  }
  </style>
  <style lang="scss">
  .daftar  {
    .custom-select {
      text-align: left;
      text-align-last: left;
    }
  }
  .image-preview {
    border-radius: 0.35rem;
    margin: 0.7rem 0;
    width: 200px;
    height: auto;
    transition: ease-in-out 0.3s;
    img {
      border-radius: 0.35rem;
      width: 350px;
      height: auto;
      &.image-cover {
        object-fit: cover;
        object-position: right top;
      }
    }
  }
  </style>
  