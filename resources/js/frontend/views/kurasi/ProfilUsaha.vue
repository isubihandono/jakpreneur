<template>
    <div>
      <div class="ml-n1 mt-5 h4 mb-2 brand-color"><i class="fe fe-help-circle mr-1"></i>Pertanyaan Data Profil Usaha</div>
      <b-row class="px-3 mb-3">
        <b-col sm="6" xl="12" class="mt-2 bg-white rounded px-0 py-2">
            <b-col sm="12" xl="6" class="mt-2 bg-white rounded px-0 py-2">
                <b-form-group label="Jenis Usaha"
                    label-class="font-weight-bold"
                    label-for="jenis_usaha">
                    <v-select2
                    id="jenis_usaha"
                    label="jenis_usaha"
                    required
                    class="style-chooser p-0 col"
                    v-model="model.jenis_usaha"
                    :options="dataJenisUsaha"
                    :class="{ 'is-invalid': errors.has('jenis_usaha') }"
                    v-validate="'required'"
                    data-vv-name="jenis_usaha"
                    data-vv-as="Jenis Usaha"
                >
                <template slot="no-options">Pilih Jenis Usaha</template>
                <template slot="option" slot-scope="option">
                <div class="d-center">{{ option.jenis_usaha }}</div>
                </template>
                <template slot="selected-option" slot-scope="option">
                <div class="selected d-center text-dark">
                {{ option.jenis_usaha }}
                </div>
                </template>
                </v-select2>
                <invalid-feedback :error="errors.first('jenis_usaha')"></invalid-feedback>
                </b-form-group>
            </b-col>
            
            <b-col sm="12" xl="6" class="mt-2 bg-white rounded px-0 py-2">
                <b-form-group>
                    <template slot="label"> NIB </template>
                    <b-form-input
                        id="nib"
                        name="nib"
                        placeholder
                        v-model="model.nib"
                        :class="{ 'is-invalid': errors.has('nib') }"
                        data-vv-name="nib"
                        data-vv-as="NIB"
                    ></b-form-input>
                </b-form-group>
            </b-col>
            <b-col sm="12" xl="6" class="mt-2 bg-white rounded px-0 py-2">
                <b-form-group >
                    <template slot="label"> Nama Lengkap Perusahaan / Usaha </template>
                    <b-form-input
                        id="nama_lengkap_usaha"
                        type="text"
                        v-model="model.nama_lengkap_usaha"
                        :class="{ 'is-invalid': errors.has('nama_lengkap_usaha') }"
                        v-validate="'required'"
                        name="nama_lengkap_usaha"
                        data-vv-name="nama_lengkap_usaha"
                        data-vv-as="Nama Lengkap Usaha"
                        class="text-uppercase">
                    </b-form-input>
                </b-form-group>
            </b-col>
            <b-col sm="12" xl="6" class="mt-2 bg-white rounded px-0 py-2">
                <b-form-group>
                    <template slot="label"> Nama Komersil / Brand Produk </template>
                    <b-form-input
                        id="komersil"
                        name="komersil"
                        placeholder
                        v-model="model.komersil"
                        :class="{ 'is-invalid': errors.has('komersil') }"
                        data-vv-name="komersil"
                        data-vv-as="komersil"
                    ></b-form-input>
                </b-form-group>
            </b-col>
            <b-col sm="12" xl="6" class="mt-2 bg-white rounded px-0 py-2">
                <b-form-group>
                    <template slot="label"> Modal Awal Usaha </template>
                    <currency-input
                class="form-control"
                required
                :decimal-length="0"
                v-model="model.modal_usaha"
                autocomplete="off"
                currency="IDR"
                locale="id"
              >
              </currency-input>
                </b-form-group>
            </b-col>
            

      <b-col sm="12" xl="6" class="mt-2 bg-white rounded px-0 py-2">
          <b-form-group
            label="Kabupaten/Kota Usaha"
            label-class="font-weight-bold"
            label-for="kabupaten_usaha"
          >
            <b-input class="hide-me"></b-input>
            <v-select2
              id="kabupaten_usaha"
              label="nama"
              v-validate="'required'"
              name="kabupaten"
              data-vv-name="kabupaten_usaha"
              data-vv-as="kabupaten_usaha"
              v-model="model.kabupaten_usaha"
              :options="dataKabupaten"
              @search="onSearchKabupaten"
              @search:focus="startSearchKabupaten"
              transition="none"
            >
              <template slot="spinner">
                <ve-loading
                  :active="selectKabupatenLoading"
                  :is-full-screen="false"
                  spinner="spinner"
                  color="#f46a46"
                  size="36"
                ></ve-loading>
              </template>
              <template slot="no-options">Ketik Nama Kabupaten/Kota Usaha Anda</template>
              <template slot="option" slot-scope="option">
                <div class="d-center">{{ option.nama }}</div>
              </template>
              <template slot="selected-option" slot-scope="option">
                <div class="selected d-center text-dark">{{ option.nama }}</div>
              </template>
            </v-select2>
            <div
              v-show="errors.has('kabupaten_usaha')"
              class="invalid-feedback"
              v-cloak
            >
              {{ errors.first('kabupaten_usaha') }}
            </div>
          </b-form-group>
        </b-col>
        <b-col sm="12" xl="6" class="mt-2 bg-white rounded px-0 py-2">
          <b-form-group
            label="Kecamatan Usaha"
            label-for="kecamatan_usaha"
            label-class="font-weight-bold"
          >
            <b-input class="hide-me"></b-input>
            <v-select2
              id="kecamatan_usaha"
              label="nama"
              v-validate="'required'"
              :disabled="!model.kabupaten_usaha ? true : false"
              name="kecamatan_usaha"
              data-vv-name="kecamatan Usaha"
              data-vv-as="kecamatan Usaha"
              v-model="model.kecamatan_usaha"
              :options="dataKecamatan"
              @search="onSearchKecamatan"
              @search:focus="startSearchKecamatan"
              transition="none"
            >
              <template slot="spinner">
                <ve-loading
                  :active="selectKecamatanLoading"
                  :is-full-screen="false"
                  spinner="spinner"
                  color="#f46a46"
                  size="36"
                ></ve-loading>
              </template>
              <template slot="no-options">Ketik Nama Kecamatan Usaha</template>
              <template slot="option" slot-scope="option">
                <div class="d-center" style="position: relative;">{{ option.nama }}</div>
              </template>
              <template slot="selected-option" slot-scope="option">
                <div class="selected d-center text-dark">{{ option.nama }}</div>
              </template>
            </v-select2>
            <div
              v-show="errors.has('kecamatan_usaha')"
              class="invalid-feedback"
              v-cloak
            >
              {{ errors.first('kecamatan_usaha') }}
            </div>
          </b-form-group>
        </b-col>
        <b-col sm="12" xl="6" class="mt-2 bg-white rounded px-0 py-2">
          <b-form-group
            label="Kelurahan Usaha"
            label-for="kelurahan_usaha"
            label-class="font-weight-bold"
          >
            <b-input class="hide-me"></b-input>
            <v-select2
              id="kelurahan_usaha"
              label="kelurahan_usaha"
              :disabled="!model.kecamatan_usaha ? true : false"
              v-validate="'required'"
              name="kelurahan_usaha"
              data-vv-name="kelurahan_usaha"
              data-vv-as="kelurahan Usaha"
              v-model="model.kelurahan_usaha"
              :options="dataKelurahan"
              @search="onSearchKelurahan"
              @search:focus="startSearchKelurahan"
              transition="none"
            >
              <template slot="spinner">
                <ve-loading
                  :active="selectKelurahanLoading"
                  :is-full-screen="false"
                  spinner="spinner"
                  color="#f46a46"
                  size="36"
                ></ve-loading>
              </template>
              <template slot="no-options">Ketik Nama Kelurahan/Desa Usaha</template>
              <template slot="option" slot-scope="option">
                <div class="d-center">{{ option.nama }}</div>
              </template>
              <template slot="selected-option" slot-scope="option">
                <div class="selected d-center text-dark">{{ option.nama }}</div>
              </template>
            </v-select2>
            <div
              v-show="errors.has('kelurahan_usaha')"
              class="invalid-feedback"
              v-cloak
            >
              {{ errors.first('kelurahan_usaha') }}
            </div>
          </b-form-group>
        </b-col>
        <b-col sm="12" xl="6" class="mt-2 bg-white rounded px-0 py-2">
            <b-form-group
        label="Alamat Usaha"
        label-for="alamat"
        label-class="font-weight-bold"
      >
        <b-form-textarea
          id="alamat"
          type="text"
          v-model="model.alamat_usaha"
          v-validate="'required'"
          name="alamat"
          data-vv-name="alamat"
          data-vv-as="Alamat Usaha"
          :class="{ 'is-invalid': errors.has('alamat') }"
        ></b-form-textarea>
        <div v-show="errors.has('alamat')" class="invalid-feedback" v-cloak>
          {{ errors.first('alamat') }}
        </div>
      </b-form-group>
        </b-col>
        
        </b-col>
      </b-row>
    </div>
  </template>
  
  <script>
  import { Validator } from 'vee-validate'
  export default {
    name: 'ProfilUsaha',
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
        dataJenisUsaha: [],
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
    created() {
    this.$validator = this.getParentValidator
    this.getJenisUsaha()
      
  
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
      let kab = vm.model.kabupaten_usaha !== null ? vm.model.kabupaten_usaha.id : null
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
      let kec = vm.model.kecamatan_usaha !== null ? vm.model.kecamatan_usaha.id : null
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
    async getJenisUsaha() {
      this.$http
        .get('/api/global/jenis-usaha/1')
        .then(response => {
          this.dataJenisUsaha = response.data
        })
        .catch(error => {
          // console.log(error)
        })
    },
    async onSubmit() {
        let isValid = await this.$validator.validateAll()
        if(!isValid) return false
  
        this.loading = true
        this.$emit('loading', true)
        this.model.identitas_pengusaha.bantuan = _.map(this.model.identitas_pengusaha.bantuans, 'id').join(',')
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
  </style>
  