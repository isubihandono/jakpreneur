<template>
  <div>
    <b-row class="justify-content-center">
      <b-col xl="12">
        <b-form-group label-for="upload_produk" label-cols="4" label-cols-lg="3">
          <template slot="label">
            Upload Foto Produk Usaha:
            <i class="fe fe-check-square text-danger"></i>
          </template>
          <b-form-file
            id="upload_produk"
            name="upload_produk"
            ref="uploadProdukInput"
            accept="image/*"
            placeholder="Foto Produk"
            v-model="model.upload_produk"
            v-validate="'required|size:1024'"
            data-vv-name="upload_produk"
            required
            v-b-tooltip.hover
            title="File yang dibolehkan hanya foto/gambar dengan ukuran maksimum 1MB."
            :class="{'is-invalid': errors.has('upload_produk')}"
          ></b-form-file>
          <div
            v-show="errors.has('upload_produk')"
            class="error-feedback"
            v-cloak
          >{{ errors.first('upload_produk') }}</div>
        </b-form-group>
        <b-form-group label-for="upload_tempat" label-cols="4" label-cols-lg="3">
          <template slot="label">
            Upload Tempat Usaha:
            <i class="fe fe-check-square text-danger"></i>
          </template>
          <b-form-file
            id="upload_tempat"
            name="upload_tempat"
            ref="uploadTempatInput"
            accept="image/*"
            placeholder="Foto Tempat Usaha"
            v-model="model.upload_tempat"
            v-validate="'required|size:1024'"
            data-vv-name="upload_tempat"
            required
            v-b-tooltip.hover
            title="File yang dibolehkan hanya foto/gambar dengan ukuran maksimum 1MB."
            :class="{'is-invalid': errors.has('upload_tempat')}"
          ></b-form-file>
          <div
            v-show="errors.has('upload_tempat')"
            class="error-feedback"
            v-cloak
          >{{ errors.first('upload_tempat') }}</div>
        </b-form-group>
        <b-form-group :label-cols="3">
          <template slot="label">
            Alamat Usaha:
            <i class="fe fe-check-square text-danger"></i>
          </template>
          <b-row>
            <b-col lg="3" md="6" sm="12" class="mb-4">
              <!-- <b-form-input required v-model="model.provinsi" placeholder="Provinsi"></b-form-input> -->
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
            </b-col>
            <b-col lg="3" md="6" sm="12" class="mb-4">
              <!-- <b-form-input required v-model="model.kabupaten" placeholder="Kabupaten/Kota"></b-form-input> -->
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
            </b-col>
            <b-col lg="3" md="6" sm="12" class="mb-4">
              <!-- <b-form-input required v-model="model.kecamatan" placeholder="Kecamatan"></b-form-input> -->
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
            </b-col>
            <b-col lg="3" md="6" sm="12" class="mb-4">
              <!-- <b-form-input required v-model="model.kelurahan" placeholder="Desa/Kelurahan"></b-form-input> -->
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
            </b-col>
          </b-row>
          <b-form-input required v-model="model.alamat" placeholder="Alamat Tempat Usaha"></b-form-input>
        </b-form-group>
        <FormIndikator :model="model" v-if="model.punya_usaha"></FormIndikator>
        <b-form-group :label-cols="3">
          <template slot="label">
            NPWP:
            <!-- <i class="fe fe-check-square text-danger"></i> -->
          </template>
          <b-form-input
            v-mask="'##.###.###.#-###.###'"
            placeholder="00.111.222.3-444.000"
            v-model="model.npwp"
          ></b-form-input>
        </b-form-group>
        <b-form-group label-for="jenis_usaha" :label-cols="3">
          <template slot="label">
            Kategori Usaha yang dijalankan:
            <i class="fe fe-check-square text-danger"></i>
          </template>
          <b-input class="hide-me" :required="!model.jenis_usaha"></b-input>
          <v-select2
            id="jenis_usaha"
            label="nama"
            required
            v-model="model.jenis_usaha"
            :options="jenisUsaha"
            @search="onSearchJenisUsaha"
          >
            <template slot="no-options">Ketik Jenis Usaha</template>
            <template slot="option" slot-scope="option">
              <div class="d-center">{{ option.nama }}</div>
            </template>
            <template slot="selected-option" slot-scope="option">
              <div class="selected d-center text-dark">{{ option.nama }}</div>
            </template>
          </v-select2>
        </b-form-group>
        <b-form-group :label-cols="3">
          <template slot="label">
            Produk Usaha yang dijalankan :
            <i class="fe fe-check-square text-danger"></i>
          </template>
          <b-form-input required v-model="model.produk_usaha"></b-form-input>
        </b-form-group>
        <b-form-group label-for="tahapan" :label-cols="3">
          <template slot="label">
            Tahapan yang diinginkan saat ini:
            <i class="fe fe-check-square text-danger"></i>
          </template>
          <b-form-select v-model="model.tahapan" :options="optionTahapan"></b-form-select>
        </b-form-group>
        <b-form-group
          v-if="pilihTahapanPelatihan"
          label="Pilih pelatihan yang akan anda ikuti"
          :label-cols="3"

        >
          <b-input class="hide-me" :required="!model.pelatihan"></b-input>
          <div v-if="dipilihPelatihan">
            <b-card bg-variant="info" text-variant="white">
              <b-card-text>
                <h3 v-text="model.pelatihan.nama"></h3>
                <b-row>
                  <b-col cols="4">
                    <h5>SKPD Penyelenggara:</h5>
                  </b-col>
                  <b-col>
                    <p v-text="model.pelatihan.nama_skpd"></p>
                  </b-col>
                </b-row>
                <b-row>
                  <b-col cols="4">
                    <h5>Lokasi:</h5>
                  </b-col>
                  <b-col>
                    <p v-text="model.pelatihan.alamat"></p>
                  </b-col>
                </b-row>
                <b-row>
                  <b-col cols="4">
                    <h5>Jadwal Pelatihan:</h5>
                  </b-col>
                  <b-col>
                    <p>{{ model.pelatihan.mulai | formatDate }} s/d {{ model.pelatihan.selesai | formatDate }}</p>
                  </b-col>
                </b-row>
              </b-card-text>
            </b-card>
          </div>
          <div class="mt-1">
            <div
              v-show="errors.has('pelatihan')"
              class="invalid-feedback"
              v-cloak
            >{{ errors.first('pelatihan') }}</div>
            <b-button
              variant="outline-primary"
              @click="$bvModal.show('pilihJadwal')"
              ref="btnPilihPelatihan"
            >Pilih Pelatihan</b-button>
            <b-modal
              id="pilihJadwal"
              size="xl"
              title="Pilih Pelatihan yang akan anda ikuti"
              @ok="handlePilihPelatihanOk"
            >
              <div>
                <selector-pelatihan
                  id="select-pelatihan"
                  modal-id="pilihJadwal"
                  :jenis-usaha="model.jenis_usaha == null ? 0 : model.jenis_usaha.id"
                  @pilih="pelatihanPilih"
                  @dipilih="pelatihanDipilih"
                ></selector-pelatihan>
              </div>
            </b-modal>
          </div>
        </b-form-group>
        <b-form-group v-else :label-cols="3">
          <template slot="label">
            SKPD yang diminati:
            <i class="fe fe-check-square text-danger"></i>
          </template>
          <div v-if="dipilihSkpd">
            <b-card bg-variant="success" :title="skpd.nama">
              <b-card-text>
                <h5>Lokasi:</h5>
                <p>
                  <span v-text="skpd.alamat"></span>
                </p>
                <h5>Deskripsi SKPD:</h5>
                <p>
                  <span v-html="skpd.description"></span>
                </p>
                <h5>Program yang di jalankan:</h5>
                <p>
                  <span v-html="skpd.description"></span>
                </p>
              </b-card-text>
            </b-card>
          </div>
          <div v-if="this.$app.profil.ktp_jakarta" class="mt-1">
            <b-input
              class="hide-me"
              v-model="model.skpd_id"
              :required="!dipilihSkpd"
              v-validate="'required'"
              data-vv-name="skpd_id"
              data-vv-as="SKPD"
            ></b-input>
            <div
              v-show="errors.has('skpd_id')"
              class="invalid-feedback"
              v-cloak
            >{{ errors.first('skpd_id') }}</div>
            <b-button
              variant="outline-success"
              @click="showSelectorSkpd = !showSelectorSkpd"
              ref="btnPilihSkpd"
            >Pilih SKPD</b-button>
            <b-modal
              id="pilihSkpd"
              v-model="showSelectorSkpd"
              size="xl"
              title="Pilih SKPD yang diminati"
              @ok="handlePilihSkpdOk"
            >
              <div>
                <selector-skpd modal-id="pilihSkpd" @pilih="skpdPilih" @dipilih="skpdDipilih"></selector-skpd>
              </div>
            </b-modal>
          </div>
        </b-form-group>
      </b-col>
    </b-row>
  </div>
</template>

<script>
import _ from 'lodash'
import FormIndikator from '../parts/onpendaftaran/FormIndikator'

export default {
  name: 'ProfilMeningkatkanUsaha',
  components: { FormIndikator },
  props: {
    model: {
      type: Object,
      default: () => {}
    }
  },
  data() {
    return {
      selectProvinsiLoading: false,
      selectKabupatenLoading: false,
      selectKecamatanLoading: false,
      selectKelurahanLoading: false,
      dataProvinsi: [],
      dataKabupaten: [],
      dataKecamatan: [],
      dataKelurahan: [],
      selectedPelatihan: null,
      showSelectorSkpd: false,
      selectedSkpd: null,
      skpd: null,
      decimalLength: 0,
      loadPerijinan: false,
      loadSkpd: false,
      perijinanPtsp: [],
      dataSkpd: [],
      jenisUsaha: [],
      jenisPerizinan: [],
      optionTahapan: null,
      tahapanDki: [
        { value: 2, text: 'PELATIHAN' },
        { value: 3, text: 'PENDAMPINGAN' },
        { value: 4, text: 'PERIJINAN' },
        { value: 5, text: 'PEMASARAN' },
        { value: 6, text: 'PELAPORAN KEUANGAN' },
        { value: 7, text: 'PEMODALAN' }
      ],
      tahapanNonDki: [
        { value: 4, text: 'PERIJINAN' },
        { value: 6, text: 'PELAPORAN KEUANGAN' },
        { value: 7, text: 'PEMODALAN' }
      ]
    }
  },
  computed: {
    pilihTahapanPelatihan() {
      if (this.model.tahapan == null) return false
      if (this.model.tahapan == 2) return true
      return false
    },
    dipilihPelatihan() {
      return this.model.pelatihan !== null
    },
    dipilihSkpd() {
      return this.skpd !== null
    }
  },
  watch: {
    'model.ijin_ptsp': function(n, o) {
      if (!_.isEmpty(n)) {
        this.model.ijin_usaha = n.sk
        this.model.nama_usaha = n.nama_usaha
        this.model.jenis_perizinan = this.jenisPerizinan.find(function(item) {
          return item.kode == n.kode
        })
      } else {
        this.model.ijin_usaha = null
      }
    }
  },
  created() {
    this.loading = true
    this.searchJenisUsaha(() => {}, '', this)
    this.searchJenisPerizinan(() => {}, '', this)
    this.searchPtsp(() => {}, '', this)
    this.loading = false
    if (this.$app.profil.ktp_jakarta) {
      this.optionTahapan = this.tahapanDki
      this.$set(this.model, 'provinsi',  {id: '31', nama: 'DKI JAKARTA'})
      // this.model.provinsi = {id: '31', nama: 'DKI JAKARTA'}
    } else {
      this.optionTahapan = this.tahapanNonDki
      this.$set(this.model, 'provinsi',  {id: '32', nama: 'JAWA BARAT'})
      this.skpdDipilih(this.$app.profil.skpd)
    }
  },
  methods: {
    handlePilihPelatihanOk(event) {
      this.model.pelatihan = this.selectedPelatihan
    },
    pelatihanDipilih(item) {
      this.model.pelatihan = item
    },
    pelatihanPilih(item) {
      this.selectedPelatihan = item
    },
    handlePilihSkpdOk(event) {
      this.model.skpd_id = this.selectedSkpd.id
      this.skpd = this.selectedSkpd
    },
    skpdDipilih(item) {
      this.model.skpd_id = item.id
      this.skpd = item
    },
    skpdPilih(item) {
      this.selectedSkpd = item
    },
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
    onSearchJenisUsaha(search, loading) {
      loading(true)
      this.searchJenisUsaha(loading, search, this)
    },
    searchJenisUsaha: _.debounce((loading, search, vm) => {
      vm.$http
        .get(vm.$app.route('api.jenis-usaha.search_all', { q: search }))
        .then(res => {
          vm.jenisUsaha = res.data.items
          return res.data.items
        })
        .then(data => {
          vm.jenisUsaha = data
        })
        .catch(error => {})
        .finally(() => {
          loading(false)
        })
    }, 850),
    onSearchJenisPerizinan(search, loading) {
      loading(true)
      this.searchJenisPerizinan(loading, search, this)
    },
    searchJenisPerizinan: _.debounce((loading, search, vm) => {
      vm.$http
        .get(vm.$app.route('api.jenis-perizinan.search_all', { q: search }))
        .then(res => {
          vm.jenisPerizinan = res.data.items
          return res.data.items
        })
        .then(data => {
          vm.jenisPerizinan = data
        })
        .catch(error => {})
        .finally(() => {
          loading(false)
        })
    }, 350),
    onSearchPtsp(search, loading) {
      loading(true)
      this.searchPtsp(loading, search, this)
    },
    searchPtsp: _.debounce((loading, search, vm) => {
      vm.loadPerijinan = true
      vm.$http
        .get(vm.$app.route('api.ptsp.nik', { nik: vm.$app.profil.nik }))
        .then(res => {
          vm.perijinanPtsp = res.data.items
          return res.data.items
        })
        .then(data => {
          vm.perijinanPtsp = data
        })
        .catch(error => {})
        .finally(() => {
          loading(false)
          vm.loadPerijinan = false
        })
    }, 350)
  }
}
</script>

<style>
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
#pilih-pelatihan .card {
  box-shadow: none !important;
}
</style>
