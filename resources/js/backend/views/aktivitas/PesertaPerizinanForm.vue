<template>
  <div>
    <ve-loading :active="loading || pending" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading>
    <form @submit.prevent="onSubmit">
      <b-row class="justify-content-center">
        <b-col xl="12">
          <b-card>
            <h3
              class="card-title"
              slot="header"
            >
              {{ isNew ? 'Tambah Perizinan Usaha &nbsp;&nbsp;&nbsp;' : 'Edit Perizinan Usaha' }}
              <b-form-group label="" v-if="isNew" ref="tipePerijinan" class="float-right">
                <b-form-radio-group id="tipePerijinan" v-model="tipePerijinan" name="tipe_perijinan">
                  <!-- <b-form-radio value="PTSP">Perijinan PTSP</b-form-radio> -->
                  <!-- <b-form-radio value="NONPTSP">Perijinan Non PTSP</b-form-radio> -->
                </b-form-radio-group>
              </b-form-group>
            </h3>
            <b-form-group
              v-if="isPtsp"
              label-for="ijin_ptsp"
              :description="'Perijinan disini adalah semua ijin yang terdaftar di PTSP dengan NIK pemohon/pemilik '+$app.profil.nik"
              :label-cols="3"
            >
              <template slot="label">
                Perijinan PTSP <i class="fe fe-check-square text-danger"></i>
              </template>
              <b-input class="hide-me" :required="!model.nomor"></b-input>
              <v-select2
                id="ijin_ptsp"
                label="sk"
                required
                :searchable="false"
                v-model="model.ijin_ptsp"
                :options="perijinanPtsp"
                @search="onSearchPtsp"
                @search:focus="startSearchPtsp"
              >
                <template slot="spinner">
                  <ve-loading :active="loadPerijinan" :is-full-screen="false" spinner="spinner" color="#f46a46" size="35"></ve-loading>
                </template>
                <template slot="no-options">Pilih Perijinan PTSP Usaha Anda</template>
                <template slot="option" slot-scope="option">
                  <div v-if="typeof option.sk !== 'undefined'" class="border shadow p-3">
                    <div class="d-flex w-100 justify-content-between">
                      <h5
                        class="mb-1"
                        style="white-space:pre-wrap;"
                      >{{ option.kode }}: {{ option.jenis_usaha }}, {{ option.nama_usaha }}</h5>
                    </div>
                    <small class="font-italic">{{ option.nama }}</small>
                    <p class="mb-1 mt-1" style="white-space:pre-wrap;">{{ option.keterangan }}</p>
                    <small
                      style="white-space:pre-wrap;"
                    >Nomor SK: {{ option.sk }}, Tanggal SK: {{ option.tanggal_sk }}</small>
                  </div>
                </template>
                <template slot="selected-option" slot-scope="option">
                  <div v-if="typeof option.sk !== 'undefined'" class="border shadow p-3 text-dark">
                    <div class="d-flex w-100 justify-content-between">
                      <h5
                        class="mb-1"
                        style="white-space:pre-wrap;"
                      >{{ option.kode }}: {{ option.jenis_usaha }}, {{ option.nama_usaha }}</h5>
                    </div>
                    <small class="font-italic">{{ option.nama }}</small>
                    <p class="mb-1 mt-1" style="white-space:pre-wrap;">{{ option.keterangan }}</p>
                    <small
                      style="white-space:pre-wrap;"
                    >Nomor SK: {{ option.sk }}, Tanggal SK: {{ option.tanggal_sk }}</small>
                  </div>
                </template>
              </v-select2>
            </b-form-group>
            <b-form-group
              label-for="jenis"
              :label-cols="3"
              :feedback="feedback('jenis')"
            >
              <template slot="label">
                Jenis Perizinan <i class="fe fe-check-square text-danger"></i>
              </template>
              <b-input class="hide-me" :required="!model.jenis_perizinan_id"></b-input>
              <v-select2
                id="jenis_perizinan"
                label="nama"
                required
                v-model="model.jenis_perizinan"
                :options="jenisPerizinan"
                @search="onSearchJenisPerizinan"
                @search:focus="startSearchJenisPerizinan"
              >
                <template slot="no-options">Ketik Jenis Perizinan</template>
                <template slot="option" slot-scope="option">
                  <div class="d-center">{{ option.nama }}</div>
                </template>
                <template slot="selected-option" slot-scope="option">
                  <div class="selected d-center text-dark">{{ option.nama }}</div>
                </template>
              </v-select2>
            </b-form-group>
            <b-form-group
              label-for="nama_usaha"
              :label-cols="3"
              :feedback="feedback('nama_usaha')"
            >
              <template slot="label">
                Nama Usaha <i class="fe fe-check-square text-danger"></i>
              </template>
              <b-form-input
                id="nama_usaha"
                name="nama_usaha"
                ref="nama_usaha"
                required
                v-model="model.nama_usaha"
                :state="state('nama_usaha')"
              ></b-form-input>
            </b-form-group>
            <b-form-group
              label-for="alamat_usaha"
              horizontal
              :label-cols="3"
              :feedback="feedback('alamat_usaha')"
            >
              <template slot="label">
                Lokasi/Alamat Usaha <i class="fe fe-check-square text-danger"></i>
              </template>
              <b-form-input
                id="alamat_usaha"
                name="alamat_usaha"
                required
                v-model="model.alamat_usaha"
                :state="state('alamat_usaha')"
              ></b-form-input>
            </b-form-group>
            <b-form-group
              label-for="nomor"
              :label-cols="3"
              :feedback="feedback('nomor')"
            >
              <template slot="label">
                Nomor Izin Usaha <i class="fe fe-check-square text-danger"></i>
              </template>
              <b-form-input
                id="nomor"
                name="nomor"
                required
                :readonly="isPtsp"
                v-model="model.nomor"
                :state="state('nomor')"
              ></b-form-input>
            </b-form-group>
            <!-- <b-form-group
              label="NIK Pemohon Perizinan"
              label-for="nik"
              horizontal
              description="Disi jika pemohon izin usaha bukan anda sendiri."
              :label-cols="3"
              :feedback="feedback('nik')"
            >
              <b-form-input
                id="nik"
                name="nik"
                v-mask="'################'"
                v-model="model.nik"
                :state="state('nik')"
              ></b-form-input>
            </b-form-group> -->
            <b-form-group
              label="Keterangan"
              label-for="keterangan"
              horizontal
              :label-cols="3"
              :feedback="feedback('keterangan')"
            >
              <b-form-textarea
                id="keterangan"
                name="keterangan"
                v-model="model.keterangan"
                :state="state('keterangan')"
                :rows="5"
                :max-rows="15"
              ></b-form-textarea>
            </b-form-group>
            <b-row slot="footer">
              <b-col md>
                <b-button
                  :to="{ name: 'perizinan_usaha_list', params: { pks: pesertaKelompokSasaran.slug_path } }"
                  exact
                  class="float-right"
                  variant="danger"
                  size="sm"
                >{{ $t('buttons.back') }}</b-button>
              </b-col>
              <b-col md>
                <b-button
                  type="submit"
                  variant="success"
                  size="sm"
                  class="float-left"
                  :disabled="pending"
                >{{ isNew ? 'Simpan' : 'Ubah' }}</b-button>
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
  name: 'PesertaPerizinanForm',
  mixins: [form],
  props: {
    pks: {
      //tahapan peserta perizinan
      type: String,
      default: null
    }
  },
  data() {
    return {
      loading: false,
      loadPerijinan: false,
      tipePerijinan: 'PTSP',
      perijinanPtsp: [],
      jenisPerizinan: [],
      pesertaKelompokSasaran: {},
      modelName: 'peserta_perizinan',
      resourceRoute: 'peserta-perizinan',
      // listPath: '/peserta-perizinan',
      model: {
        peserta_id: null,
        peserta_kelompok_sasaran_id: null,
        ijin_ptsp: null,
        jenis_perizinan_id: null,
        nama_usaha: null,
        alamat_usaha: null,
        nomor: null,
        nik: null,
        keterangan: null,
        jenis_perizinan: null,
        peserta_kelompok_sasaran: null
      }
    }
  },
  computed: {
    isPtsp: function () {
      if (this.tipePerijinan == 'PTSP') return true
      return false
    }
  },
  watch: {
    'model.ijin_ptsp': function(n, o) {
      if (! _.isEmpty(n)) {
        this.model.nomor = n.sk
        // this.model.nomor = n.sk ? n.sk : n.no_sk_atau_penolakan
        this.model.nama_usaha = n.nama_usaha
        this.model.alamat_usaha = n.alamat_usaha
        this.model.keterangan = n.keterangan
        this.model.jenis_perizinan = this.jenisPerizinan.find(function(item) {
          return item.kode == n.kode
        })
      }
    },
    'model.jenis_perizinan': function(n,o) {
      if (! _.isEmpty(n)) {
        this.model.jenis_perizinan_id = n.id
      }
    }
  },
  // mounted() {
  //   this.model.peserta_id = this.tahapan.peserta_id
  //   this.model.peserta_kelompok_sasaran_id = this.tahapan.peserta_kelompok_sasaran_id
  // },
  async created() {
    this.loading = true

    await this.fetchData()

    try {
      if (this.isNew) {
        let { data } = await this.$http.get(
          this.$app.route('admin.peserta-profil.peserta_kelompok_sasaran', {
            kelompok_sasaran: this.pks
          })
        )
        this.pesertaKelompokSasaran = data
        this.model.peserta_id = this.pesertaKelompokSasaran.peserta_id
        this.model.peserta_kelompok_sasaran_id = this.pesertaKelompokSasaran.id
      } else {
        this.pesertaKelompokSasaran = this.model.peserta_kelompok_sasaran
      }
    } catch (error) {
      this.$app.error(error)
    }

    this.onSearchJenisPerizinan('', () => {})
    // this.searchPtsp(() => {}, '', this)

    this.loading = false
  },
  methods: {
    onSearchJenisPerizinan(search, loading) {
      loading(true)
      this.searchJenisPerizinan(loading, search, this)
    },
    searchJenisPerizinan: _.debounce((loading, search, vm) => {
      vm.$http
        .get(vm.$app.route('admin.jenis-izin.search_all', { q: search }))
        .then(res => {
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
    startSearchJenisPerizinan() {
      this.onSearchJenisPerizinan('', () => {})
    },
    onSearchPtsp(search, loading) {
      loading(true)
      this.searchPtsp(loading, search, this)
    },
    searchPtsp: _.debounce((loading, search, vm) => {
      vm.loadPerijinan = true
      vm.$http
        .get(vm.$app.route('api.ptsp.nik.local', { nik: vm.$app.profil.nik }))
        .then(res => {
          vm.perijinanPtsp = res.data.items
          return res.data.items
        })
        .then(data => {
          vm.perijinanPtsp = data
          if (! vm.isNew) {
            vm.model.ijin_ptsp = vm.perijinanPtsp.find(function(item) {
              return item.sk == vm.model.nomor
            })
          }
          if (vm.perijinanPtsp.length <= 0) {
            vm.$app.noty.info('Tidak ada perijinan PTSP yang terdaftar menggunakan NIK '+vm.$app.profil.nik)
          }
        })
        .catch(error => {})
        .finally(() => {
          loading(false)
          vm.loadPerijinan = false
        })
    }, 350),
    startSearchPtsp() {
      if(!this.loadPerijinan) {
        this.onSearchPtsp('', () => {})
      }
    }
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
</style>
