<template>
  <div>
    <ve-loading :active="loading" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading>
    <form @submit.prevent="onSubmit">
      <b-row class="justify-content-center profil-usaha">
        <b-col xl="12">
          <b-card class="p-3">
            <h3 class="card-title font-weight-bold" slot="header">
              <i class="fe fe-edit"></i>
              {{ isNew ? 'Tambah Profil Usaha' : 'Edit Profil Usaha' }} - {{ profilPeserta.nama }} ({{ profilPeserta.nik }})
            </h3>

            <b-form-group
              label-for="nama_usaha"
              :label-cols="3"
              :feedback="feedback('nama_usaha')"
              description="Nama UIMK (misal: Kue Wijaya, Warung Mpok Leha)"
            >
              <template slot="label">
                Nama Usaha
                <b-badge pill variant="danger" class="ml-2 badge-required">Wajib</b-badge>
              </template>
              <b-form-input
                id="nama_usaha"
                name="nama_usaha"
                required
                placeholder
                v-model="model.nama_usaha"
                :state="state('nama_usaha')"
              ></b-form-input>
            </b-form-group>
            <b-form-group :label-cols="3">
              <template slot="label">
                Jenis Usaha
                <b-badge pill variant="danger" class="ml-2 badge-required">Wajib</b-badge>
              </template>
              <b-input class="hide-me" :required="!model.jenis_usaha"></b-input>
              <v-select2
                id="jenis_usaha"
                label="nama"
                required
                class="style-chooser p-0 col"
                v-model="model.jenis_usaha"
                :options="dataJenisUsaha"
              >
                <template slot="no-options">Pilih Jenis Usaha</template>
                <template slot="option" slot-scope="option">
                  <div class="d-center">{{ option.nama }}</div>
                </template>
                <template slot="selected-option" slot-scope="option">
                  <div class="selected d-center text-dark">{{ option.nama }}</div>
                </template>
              </v-select2>
            </b-form-group>
            <b-form-group
              label-for="alamat_rumah"
              :label-cols="3"
              :feedback="feedback('alamat_rumah')"
            >
              <b-form-checkbox
                v-model="model.alamat_rumah"
                switch
                size="lg">
                <span class="h5 text-primary">Apakah alamat usaha sama dengan alamat rumah?</span>
              </b-form-checkbox>
            </b-form-group>
            <b-form-group :label-cols="3">
              <ve-loading :active="loadingAlamat" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading>
              <template slot="label">
                Alamat Usaha
                <b-badge pill variant="danger" class="ml-2 badge-required">Wajib</b-badge>
              </template>
              <b-row v-if="model.alamat_rumah">
                <b-col lg="12" md="12" sm="12">
                  <b-card
                    bg-variant="primary"
                    class="rounded alamat-rumah"
                  >
                    <b-row>
                      <b-col lg="4" md="4" sm="12">
                        <div class="label-small">Kabupaten</div>
                        <div>{{ loadingAlamat ? 'loading...' : profilPeserta.kabupaten }}</div>
                      </b-col>
                      <b-col lg="4" md="4" sm="12">
                        <div class="label-small">Kecamatan</div>
                        <div>{{ loadingAlamat ? 'loading...' : profilPeserta.kecamatan }}</div>
                      </b-col>
                      <b-col lg="4" md="4" sm="12">
                        <div class="label-small">Kelurahan</div>
                        <div>{{ loadingAlamat ? 'loading...' : profilPeserta.kelurahan }}</div>
                      </b-col>
                      <b-col lg="12" md="12" sm="12" class="mt-2">
                        <div class="label-small">Alamat Lengkap</div>
                        <div>{{ loadingAlamat ? 'loading...' : profilPeserta.alamat+', RT .'+profilPeserta.no_rt+', RW.'+profilPeserta.no_rw }}</div>
                      </b-col>
                    </b-row>
                  </b-card>
                </b-col>
              </b-row>
              <div v-else>
                <b-row>
                  <b-col lg="6" md="6" sm="12" v-if="false">
                    <b-form-group label="Provinsi">
                      <b-input class="hide-me" :required="!model.provinsi"></b-input>
                      <v-select2
                        id="provinsi"
                        label="nama"
                        required
                        v-model="model.provinsi"
                        :options="dataProvinsi"
                        @search="onSearchProvinsi"
                        @search:focus="startSearchProvinsi"
                      >
                        <template slot="spinner">
                          <ve-loading :active="selectProvinsiLoading" :is-full-screen="false" spinner="spinner" color="#f46a46" size="35"></ve-loading>
                        </template>
                        <template slot="no-options">Ketik Nama Provinsi</template>
                        <template slot="option" slot-scope="option">
                          <div class="d-center">{{ option.nama }}</div>
                        </template>
                        <template slot="selected-option" slot-scope="option">
                          <div class="selected d-center text-dark">{{ option.nama }}</div>
                        </template>
                      </v-select2>
                    </b-form-group>
                  </b-col>
                  <b-col lg="6" md="6" sm="12">
                    <b-form-group label="Kabupaten">
                      <b-input class="hide-me" :required="!model.kabupaten"></b-input>
                      <v-select2
                        id="kabupaten"
                        label="nama"
                        required
                        v-model="model.kabupaten"
                        :options="dataKabupaten"
                        @search="onSearchKabupaten"
                        @search:focus="startSearchKabupaten"
                      >
                        <template slot="spinner">
                          <ve-loading :active="selectKabupatenLoading" :is-full-screen="false" spinner="spinner" color="#f46a46" size="35"></ve-loading>
                        </template>
                        <template slot="no-options">Ketik Nama Kabupaten/Kota</template>
                        <template slot="option" slot-scope="option">
                          <div class="d-center">{{ option.nama }}</div>
                        </template>
                        <template slot="selected-option" slot-scope="option">
                          <div class="selected d-center text-dark">{{ option.nama }}</div>
                        </template>
                      </v-select2>
                    </b-form-group>
                  </b-col>
                  <b-col lg="6" md="6" sm="12">
                    <b-form-group label="Kecamatan">
                      <b-input class="hide-me" :required="!model.kecamatan"></b-input>
                      <v-select2
                        id="kecamatan"
                        label="nama"
                        required
                        v-model="model.kecamatan"
                        :options="dataKecamatan"
                        @search="onSearchKecamatan"
                        @search:focus="startSearchKecamatan"
                      >
                        <template slot="spinner">
                          <ve-loading :active="selectKecamatanLoading" :is-full-screen="false" spinner="spinner" color="#f46a46" size="35"></ve-loading>
                        </template>
                        <template slot="no-options">Ketik Nama Kecamatan</template>
                        <template slot="option" slot-scope="option">
                          <div class="d-center">{{ option.nama }}</div>
                        </template>
                        <template slot="selected-option" slot-scope="option">
                          <div class="selected d-center text-dark">{{ option.nama }}</div>
                        </template>
                      </v-select2>
                    </b-form-group>
                  </b-col>
                  <b-col lg="6" md="6" sm="12">
                    <b-form-group label="Kelurahan">
                      <b-input class="hide-me" :required="!model.kelurahan"></b-input>
                      <v-select2
                        id="kelurahan"
                        label="nama"
                        required
                        v-model="model.kelurahan"
                        :options="dataKelurahan"
                        @search="onSearchKelurahan"
                        @search:focus="startSearchKelurahan"
                      >
                        <template slot="spinner">
                          <ve-loading :active="selectKelurahanLoading" :is-full-screen="false" spinner="spinner" color="#f46a46" size="35"></ve-loading>
                        </template>
                        <template slot="no-options">Ketik Nama Kelurahan/Desa</template>
                        <template slot="option" slot-scope="option">
                          <div class="d-center">{{ option.nama }}</div>
                        </template>
                        <template slot="selected-option" slot-scope="option">
                          <div class="selected d-center text-dark">{{ option.nama }}</div>
                        </template>
                      </v-select2>
                    </b-form-group>
                  </b-col>
                  <b-col lg="3" md="3" sm="12">
                    <b-form-group label="RT">
                      <b-form-input
                        required
                        v-model="model.no_rt"
                        min="1"
                        max="99"
                        type="number"
                        :no-wheel="true"
                        v-mask="'##'"
                        :state="state('no_rt')"
                      ></b-form-input>
                    </b-form-group>
                  </b-col>
                  <b-col lg="3" md="3" sm="12">
                    <b-form-group label="RW">
                      <b-form-input
                        required
                        v-model="model.no_rw"
                        type="number"
                        min="1"
                        max="99"
                        :no-wheel="true"
                        v-mask="'##'"
                        :state="state('no_rw')"
                      ></b-form-input>
                    </b-form-group>
                  </b-col>
                </b-row>
                <b-form-group description="Di isi nama gedung/tempat, nama jalan, nomor">
                  <b-form-textarea
                    required
                    v-model="model.alamat_usaha"
                    placeholder="Alamat Tempat Usaha"
                    :state="state('alamat_usaha')"
                  ></b-form-textarea>
                </b-form-group>
              </div>
            </b-form-group>
            <b-form-group
              label="Alamat Usaha Online"
              label-for="website"
              :label-cols="3"
              :feedback="feedback('website')"
            >
              <b-row v-for="(website, index) in model.websites" :key="index">
                <b-col lg="4" md="4" sm="5">
                  <b-form-group
                    label="Jenis Marketplace"
                    label-for="jenis_web"
                    :feedback="feedback('jenis_web')"
                  >
                    <v-select2
                      id="jenis_web"
                      label="nama"
                      required
                      class="style-chooser p-0 col"
                      v-model="website.jenis"
                      :options="dataWeb"
                    >
                      <template slot="no-options">Pilih Jenis Website</template>
                      <template slot="option" slot-scope="option">
                        <div class="d-center">{{ option.nama }}</div>
                      </template>
                      <template slot="selected-option" slot-scope="option">
                        <div class="selected d-center text-dark">{{ option.nama }}</div>
                      </template>
                    </v-select2>
                  </b-form-group>
                </b-col>
                <b-col lg="7" md="7" sm="6">
                  <b-form-group
                    label="Link URL (http://)"
                    label-for="website"
                    :feedback="feedback('website')"
                  >
                    <b-form-input
                      id="website"
                      name="website"
                      type="url"
                      v-model="website.url"
                      :state="state('website')"
                    ></b-form-input>
                  </b-form-group>
                </b-col>
                <b-col v-if="lebihDariSatu" lg="1" md="1" sm="1">
                  <b-button
                    pill
                    variant="danger"
                    class="mt-6"
                    size="sm"
                    v-b-tooltip.hover
                    title="Hapus"
                    @click="removeWebsite(website)">
                    <i class="fe fe-trash"></i>
                  </b-button>
                </b-col>
              </b-row>
              <b-badge pill variant="success" size="md" @click="addWebsite" class="btn-add-market">
                <i class="fe fe-plus"></i> Tambah Marketplace
              </b-badge>
            </b-form-group>
            <b-form-group
              label="Telepon"
              label-for="ponsel"
              :label-cols="3"
              :feedback="feedback('ponsel')"
            >
              <template slot="label">
                Ponsel
                <b-badge pill variant="danger" class="ml-2 badge-required">Wajib</b-badge>
              </template>
              <b-form-input
                id="ponsel"
                name="ponsel"
                required
                v-model="model.ponsel"
                v-mask="'################'"
                :state="state('ponsel')"
              ></b-form-input>
            </b-form-group>
            <b-form-group
              label="Email"
              label-for="email"
              :label-cols="3"
              :feedback="feedback('email')"
            >
              <template slot="label">
                Email
                <b-badge pill variant="danger" class="ml-2 badge-required">Wajib</b-badge>
              </template>
              <b-form-input
                id="email"
                name="email"
                type="email"
                required
                v-model="model.email"
                :state="state('email')"
              ></b-form-input>
            </b-form-group>
            <b-form-group
              label-for="mulai_beroperasi"
              :label-cols="3"
              :feedback="feedback('mulai_beroperasi')"
            >
              <template slot="label">
                Mulai Beroperasi
                <b-badge pill variant="danger" class="ml-2 badge-required">Wajib</b-badge>
              </template>
              <b-input class="hide-me" :required="!model.mulai_beroperasi"></b-input>
              <b-input-group>
                <p-datetimepicker
                  id="mulai_beroperasi"
                  name="mulai_beroperasi"
                  :config="configDate"
                  class="col-4"
                  :required="true"
                  v-model="model.mulai_beroperasi"
                  :typeable="false"
                ></p-datetimepicker>
                <b-input-group-append>
                  <b-input-group-text data-toggle>
                    <i class="fe fe-calendar"></i>
                  </b-input-group-text>
                  <b-input-group-text data-clear>
                    <i class="fe fe-x-circle"></i>
                  </b-input-group-text>
                </b-input-group-append>
              </b-input-group>
            </b-form-group>
            <b-form-group
              label="Geotagging"
              label-for="geotagging"
              :label-cols="3"
              :feedback="feedback('geotagging')"
              v-if="false"
            >
              <b-form-input
                id="geotagging"
                name="geotagging"
                placeholder
                v-model="model.geotagging"
                :state="state('geotagging')"
              ></b-form-input>
            </b-form-group>
            <b-form-group :label-cols="3">
              <template slot="label">
                Program yang dibutuhkan
                <b-badge pill variant="danger" class="ml-2 badge-required">Wajib</b-badge>
              </template>
              <b-input class="hide-me" :required="!model.bantuans"></b-input>
              <v-multiselect
                v-model="model.bantuans"
                :options="dataBantuan"
                :multiple="true"
                :close-on-select="true"
                placeholder=""
                track-by="nama"
                label="nama"
              >
                <template slot="noResult">Data tidak ditemukan</template>
              </v-multiselect>
            </b-form-group>
            <b-form-group
              label-for="bantuan_desc"
              :label-cols="3"
              :feedback="feedback('bantuan_desc')"
              description="Keterangan untuk jenis bantuan yang dibutuhkan"
            >
              <b-form-textarea
                id="bantuan_desc"
                name="bantuan_desc"
                placeholder
                v-model="model.bantuan_desc"
                :state="state('bantuan_desc')"
              ></b-form-textarea>
            </b-form-group>
            <b-row slot="footer">
              <b-col md>
                <b-button @click.stop="$router.go(-1)" exact variant="danger" class="float-right" size="md">Batal</b-button>
              </b-col>
              <b-col md>
                <b-button
                  type="submit"
                  variant="success"
                  size="md"
                  class="float-left"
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
  name: 'ProfilUsahaPraForm',
  mixins: [form],
  props: ['peserta', 'id'],
  data() {
    return {
      loading: false,
      loadingAlamat: false,
      pesertaKelompokSasaran: {},
      modelName: 'id',
      resourceRoute: 'peserta-pra-profil-usaha',
      selectProvinsiLoading: false,
      selectKabupatenLoading: false,
      selectKecamatanLoading: false,
      selectKelurahanLoading: false,
      dataProvinsi: [],
      dataKabupaten: [],
      dataKecamatan: [],
      dataKelurahan: [],
      dataJenisUsaha: [],
      dataBantuan: [],
      dataWeb: [],
      configDate: {
        wrap: true,
        time_24hr: true,
        enableTime: false,
      },
      profilPeserta: {
        nik: null,
        nama: null,
        kelurahan: null,
        kabupaten: null,
        kecamatan: null,
        provinsi: null,
        no_rt: null,
        no_rw: null,
        alamat: null,
      },
      model: {
        id: null,
        peserta_id: null,
        nama_usaha: null,
        jenis_usaha: null,
        email: null,
        ponsel: null,
        websites: [
          { id: null, jenis: null, url: null}
        ],
        mulai_beroperasi: null,
        keterangan: null,
        alamat_usaha: null,
        kelurahan: null,
        kabupaten: null,
        kecamatan: null,
        provinsi: null,
        no_rt: null,
        no_rw: null,
        geotagging: null,
        bantuans: null,
        bantuan: null,
        bantuan_desc: null,
        alamat_rumah:false
      }
    }
  },
  computed: {
    lebihDariSatu() {
      if(this.model.websites.length > 1) return true
      return false
    },
  },
  watch: {
    'model.provinsi': function() {
      if(!this.model.provinsi) {
        this.model.kabupaten = null
      }
    },
    'model.kabupaten': function() {
      if(!this.model.kabupaten) {
        this.model.kecamatan = null
      }
    },
    'model.kecamatan': function() {
      if(!this.model.kecamatan) {
        this.model.kelurahan = null
      }
    },
    'model.alamat_rumah': function() {
      if(this.model.alamat_rumah) {
        this.fetchDataPeserta()
      }
      else {
        this.clearAlamat()
      }
    },
  },
  async created() {
    this.model.peserta_id = this.peserta
    await this.loadAllReference()
    await this.fetchDataPeserta()
    if (this.$app.profil.ktp_jakarta) {
      this.$set(this.model, 'provinsi',  {id: '31', nama: 'DKI JAKARTA'})
    } else {
      this.$set(this.model, 'provinsi',  {id: '32', nama: 'JAWA BARAT'})
    }
    if(!this.isNew) {
      if(this.model.websites.length == 0) {
        this.model.websites = [{ id: null, jenis: null, url: null}]
      }
    }
  },
  methods: {
    removeWebsite(item) {
      let index = this.model.websites.indexOf(item)
      this.model.websites.splice(index, 1);
    },
    addWebsite() {
      this.model.websites.push({ jenis: null, url: null });
    },
    async onSubmit() {
      this.loading = true
      this.model.bantuan = _.map(this.model.bantuans, 'id').join(',')

      let router = this.$router
      let action = this.isNew
        ? this.$app.route('admin.peserta-pra-profil-usaha.store')
        : this.$app.route('admin.peserta-pra-profil-usaha.update',{
          id: this.id
        })

      let formData = this.$app.objectToFormData(this.model)

      if (!this.isNew) {
        formData.append('_method', 'PATCH')
      }

      try {
        let { data } = await this.$http.post(action, formData)
        this.loading = false

        this.$app.noty[data.status](data.message)

        router.go(-1)
      } catch (error) {
        this.loading = false
        if (error.response.status === 422) {
          this.validation = error.response.data
          return
        }

        if (error.response.status === 419) {
          this.$app.error('auth session has expire, refreshing the page...')
          windows.location.href = '/login'
          return
        }
        this.$app.error(error)
      }
    },
    async loadAllReference() {
      await this.getJenisUsaha()
      await this.getGeneralReferensi()
    },
    async clearAlamat() {
      this.model.alamat_usaha= null
      this.model.kelurahan= null
      this.model.kabupaten= null
      this.model.kecamatan= null
      this.model.no_rt= null
      this.model.no_rw= null
      this.model.$set(this.model, 'provinsi',  {id: '31', nama: 'DKI JAKARTA'})
    },
    async getGeneralReferensi() {
      try {
        let { data } = await this.$http.get(
          this.$app.route(`admin.general.search`)
        )
        this.dataWeb = _.filter(data.items, { 'jenis_referensi': '1' })
        this.dataBantuan = _.filter(data.items, { 'jenis_referensi': '2' })

        return data.items
      } catch (error) {
        this.$app.error(error)
      }
    },
    async getJenisUsaha() {
      try {
        let { data } = await this.$http.get(
          this.$app.route(`admin.event-peserta.get-jenis-usaha`)
        )
        this.dataJenisUsaha = data.items

        return data.items
      } catch (error) {
        this.$app.error(error)
      }
    },
    async fetchDataPeserta() {
      this.loadingAlamat = true
      try {
        let { data } = await this.$http.get(
          this.$app.route(`admin.peserta-prapkt.show`, {
            [this.modelName]: this.peserta
          })
        )
        Object.keys(data).forEach(key => {
          if (key in this.profilPeserta) {
            this.profilPeserta[key] = data[key]
          }
        })
      } catch (error) {
        this.$app.error(error)
      }

      this.loadingAlamat = false
    },
    async fetchData() {
      this.loading = true
      try {
        if (!this.isNew) {
          let { data } = await this.$http.get(
            this.$app.route(`admin.${this.resourceRoute}.show`, {
              [this.modelName]: this.id
            })
          )

          Object.keys(data).forEach(key => {
            if (key in this.model) {
              this.model[key] = data[key]
            }
          })
          this.onModelChanged()
        }
      } catch (error) {
        this.$app.error(error)
      }

      this.loading = false
    },
    onModelChanged() {},
    onSearchProvinsi(search, loading) {
      loading(true)
      this.searchProvinsi(loading, search, this)
    },
    searchProvinsi: _.debounce((loading, search, vm) => {
      vm.selectProvinsiLoading = true
      vm.$http
        .get(vm.$app.route('admin.provinsi.search_all', { q: search }))
        .then(res => {
          vm.dataProvinsi = res.data.items
          return res.data.items
        })
        .then(data => {
          vm.dataProvinsi = data
        })
        .catch(error => {})
        .finally(() => {
          loading(false)
          vm.selectProvinsiLoading = false
        })
    }, 850),
    startSearchProvinsi() {
      this.onSearchProvinsi('', () => {})
    },
    onSearchKabupaten(search, loading) {
      loading(true)
      this.searchKabupaten(loading, search, this)
    },
    searchKabupaten: _.debounce((loading, search, vm) => {
      let prov = vm.model.provinsi !== null ? vm.model.provinsi.id : null
      vm.selectKabupatenLoading = true
      vm.$http
        .get(
          vm.$app.route('admin.kabupaten.search_all', { q: search, prov: prov })
        )
        .then(res => {
          vm.dataKabupaten = res.data.items
          return res.data.items
        })
        .then(data => {
          vm.dataKabupaten = data
        })
        .catch(error => {})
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
        .get(
          vm.$app.route('admin.kecamatan.search_all', { q: search, kab: kab })
        )
        .then(res => {
          vm.dataKecamatan = res.data.items
          return res.data.items
        })
        .then(data => {
          vm.dataKecamatan = data
        })
        .catch(error => {})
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
        .get(
          vm.$app.route('admin.kelurahan.search_all', { q: search, kec: kec })
        )
        .then(res => {
          vm.dataKelurahan = res.data.items
          return res.data.items
        })
        .then(data => {
          vm.dataKelurahan = data
        })
        .catch(error => {})
        .finally(() => {
          loading(false)
          vm.selectKelurahanLoading = false
        })
    }, 850),
    startSearchKelurahan() {
      this.onSearchKelurahan('', () => {})
    },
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
.profil-usaha .badge-required{
  border: 1px solid #f46a46 !important;
  background: #fff !important;
  color: #f46a46 !important;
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
input[type=number] {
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
  right: 90px;
  padding:.3rem;
  cursor: pointer !important;
}
.btn-add-market:hover {
  color: #fff;
  background-color: #4b9400;
  border-color: #448700;
}
</style>
