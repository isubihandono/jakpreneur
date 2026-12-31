<template>
    <div>
      <div class="ml-n1 mt-5 h4 mb-2 brand-color"><i class="fe fe-help-circle mr-1"></i>Pertanyaan Data Diri</div>
      <b-row class="px-3 mb-3">
        <b-col sm="6" xl="12" class="mt-2 bg-white rounded px-0 py-2">
            <b-col sm="12" xl="6" class="mt-2 bg-white rounded px-0 py-2">
            <b-form-group
              label="Masukkan Nama Anda"
              label-class="mt-1 font-weight-bold"
              description="Masukkan Nama anda sesuai KTP"
              class="mb-4"
              label-for="nama"
            >
              <b-form-input
                id="nama"
                type="text"
                v-model="model.nama"
                v-validate="'required'"
                name="nama"
                data-vv-name="nama"
                data-vv-as="Nama Lengkap"
                class="text-uppercase"
              >
              </b-form-input>
              <div v-show="errors.has('nama')" class="invalid-feedback" v-cloak>
                {{ errors.first('nama') }}
              </div>
            </b-form-group>
            </b-col>
            
  
  
            <b-col sm="12" xl="6" class="mt-2 bg-white rounded px-0 py-2">
              <b-form-group
                label="Masukkan NIK Anda"
                label-class="mt-1 font-weight-bold"
                description="Masukkan NIK anda sesuai KTP"
                class="mb-4"
                label-for="Nik"
              >
                <b-form-input
                  v-validate="'required|numeric|nikNotExist'"
                  data-vv-name="nik"
                  data-vv-as="Nomor Induk Kependudukan"
                  data-vv-delay="900"
                  id="nik"
                  v-mask="'################'"
                  v-model.trim="model.nik"
                  :class="{'is-invalid': errors.has('nik')}"
                  required></b-form-input>
                <div
                  v-show="errors.has('nik')"
                  class="invalid-feedback"
                  v-cloak>{{ errors.first('nik') }}</div>
              </b-form-group>
            </b-col>

            <b-col sm="12" xl="6" class="mt-2 bg-white rounded px-0 py-2">
                <b-form-group id="field2" label="No Kartu Keluarga" label-for="kk">
                    
                <b-form-input
                    v-validate="'required|numeric'"
                    data-vv-name="kk"
                    data-vv-as="Nomor Kartu Keluarga"
                    id="kk"
                    v-mask="'################'"
                    v-model.trim="model.kk"
                    :class="{'is-invalid': errors.has('kk')}"
                    required></b-form-input>
                    <div v-show="errors.has('kk')" class="invalid-feedback" v-cloak>{{ errors.first('kk') }}</div>
                </b-form-group>
            </b-col>
            <b-col sm="12" xl="6" class="mt-2 bg-white rounded px-0 py-2">
            <b-form-group
              label="No Whatsapp"
              label-class="mt-1 font-weight-bold"
              description="Masukkan No Whatsapp Anda"
              class="mb-4"
              label-for="nama"
            >
              <b-form-input
                id="ponsel"
                type="text"
                v-model="model.ponsel"
                v-validate="'required'"
                name="ponsel"
                data-vv-name="ponsel"
                data-vv-as="Ponsel"
                class="text-uppercase"
              >
              </b-form-input>
              <div v-show="errors.has('ponsel')" class="invalid-feedback" v-cloak>
                {{ errors.first('ponsel') }}
              </div>
            </b-form-group>
            </b-col>
            <b-col sm="12" xl="6" class="mt-2 bg-white rounded px-0 py-2">
            <b-form-group
              label="Akun Instagram"
              label-class="mt-1 font-weight-bold"
              description="Masukkan Akun Instagram Anda"
              class="mb-4"
              label-for="instagram"
            >
              <b-form-input
                id="instagram"
                type="text"
                v-model="model.instagram"
                v-validate="'required'"
                name="instagram"
                data-vv-name="instagram"
                data-vv-as="instagram"
              >
              </b-form-input>
              <div v-show="errors.has('instagram')" class="invalid-feedback" v-cloak>
                {{ errors.first('instagram') }}
              </div>
            </b-form-group>
            </b-col>
            <b-form-group label="Jenis Kelamin">
        <b-form-radio-group
          id="jenis_kelamin"
          v-validate="'required'"
          data-vv-name="jenis_kelamin"
          data-vv-as="Jenis Kelamin"
          v-model="model.jenis_kelamin"
          :class="`${
            errors.has('jenis_kelamin') ? 'is-invalid' : ''
          }`"
          name="jenis_kelamin"
        >
          <b-form-radio value="1">Laki-laki</b-form-radio>
          <b-form-radio value="2">Perempuan</b-form-radio>
        </b-form-radio-group>
        <div
          v-show="errors.has('jenis_kelamin')"
          class="invalid-feedback"
          v-cloak
        >
          {{ errors.first('jenis_kelamin') }}
        </div>
      </b-form-group>
      <b-col sm="12" xl="6" class="mt-2 bg-white rounded px-0 py-2">
          <b-form-group
            label="Kabupaten/Kota"
            label-class="font-weight-bold"
            label-for="kabupaten"
          >
            <b-input class="hide-me"></b-input>
            <v-select2
              id="kabupaten"
              label="nama"
              v-validate="'required'"
              name="kabupaten"
              data-vv-name="kabupaten"
              data-vv-as="Kabupaten"
              v-model="model.kabupaten"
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
              <template slot="no-options">Ketik Nama Kabupaten/Kota</template>
              <template slot="option" slot-scope="option">
                <div class="d-center">{{ option.nama }}</div>
              </template>
              <template slot="selected-option" slot-scope="option">
                <div class="selected d-center text-dark">{{ option.nama }}</div>
              </template>
            </v-select2>
            <div
              v-show="errors.has('kabupaten')"
              class="invalid-feedback"
              v-cloak
            >
              {{ errors.first('kabupaten') }}
            </div>
          </b-form-group>
        </b-col>
        <b-col sm="12" xl="6" class="mt-2 bg-white rounded px-0 py-2">
          <b-form-group
            label="Kecamatan"
            label-for="kecamatan"
            label-class="font-weight-bold"
          >
            <b-input class="hide-me"></b-input>
            <v-select2
              id="kecamatan"
              label="nama"
              v-validate="'required'"
              :disabled="!model.kabupaten ? true : false"
              name="kecamatan"
              data-vv-name="kecamatan"
              data-vv-as="Kecamatan"
              v-model="model.kecamatan"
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
              <template slot="no-options">Ketik Nama Kecamatan</template>
              <template slot="option" slot-scope="option">
                <div class="d-center" style="position: relative;">{{ option.nama }}</div>
              </template>
              <template slot="selected-option" slot-scope="option">
                <div class="selected d-center text-dark">{{ option.nama }}</div>
              </template>
            </v-select2>
            <div
              v-show="errors.has('kecamatan')"
              class="invalid-feedback"
              v-cloak
            >
              {{ errors.first('kecamatan') }}
            </div>
          </b-form-group>
        </b-col>
        <b-col sm="12" xl="6" class="mt-2 bg-white rounded px-0 py-2">
          <b-form-group
            label="Kelurahan"
            label-for="kelurahan"
            label-class="font-weight-bold"
          >
            <b-input class="hide-me"></b-input>
            <v-select2
              id="kelurahan"
              label="nama"
              :disabled="!model.kecamatan ? true : false"
              v-validate="'required'"
              name="kelurahan"
              data-vv-name="kelurahan"
              data-vv-as="Kelurahan"
              v-model="model.kelurahan"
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
              <template slot="no-options">Ketik Nama Kelurahan/Desa</template>
              <template slot="option" slot-scope="option">
                <div class="d-center">{{ option.nama }}</div>
              </template>
              <template slot="selected-option" slot-scope="option">
                <div class="selected d-center text-dark">{{ option.nama }}</div>
              </template>
            </v-select2>
            <div
              v-show="errors.has('kelurahan')"
              class="invalid-feedback"
              v-cloak
            >
              {{ errors.first('kelurahan') }}
            </div>
          </b-form-group>
        </b-col>
        <b-col sm="12" xl="6" class="mt-2 bg-white rounded px-0 py-2">
            <b-form-group
        label="Alamat"
        label-for="alamat"
        label-class="font-weight-bold"
      >
        <b-form-textarea
          id="alamat"
          type="text"
          v-model="model.alamat"
          v-validate="'required'"
          name="alamat"
          data-vv-name="alamat"
          data-vv-as="Alamat"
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
    name: 'InfoUmum',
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
    async created() {
      let vm = this
      let validCheck = null
      this.$validator = this.getParentValidator
  
      const isExist = value => {
        if(value.length < 16) return false
        this.loading = true
        //call api check email if exist
        return this.$http
          .post(this.$app.route('api.registrasi.checknik'), {
            nik: vm.model.nik
          })
          .then(response => {
            this.loading = false
            return response.data
          })
      }
  
      Validator.localize('id')
      Validator.extend(
        'nikNotExist',
        {
          validate: isExist,
          getMessage: (field, params, data) =>
            (data && data.message) || 'Format NIK tidak sesuai'
        },
        {
          immediate: false
        }
      )
  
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
  </style>
  