<template>
  <div>
    <b-row class="justify-content-center">
      <b-col xl="12">
        <!-- <b-form-group label="Apakah sudah memiliki usaha?" horizontal :label-cols="3">
          <b-form-radio-group
            id="status"
            required
            v-model="model.punya_usaha"
            name="status_validasi"
          >
            <b-form-radio :value="true">Sudah</b-form-radio>
            <b-form-radio :value="false">Belum</b-form-radio>
          </b-form-radio-group>
        </b-form-group>-->
        <b-form-group :label-cols="3" horizontal>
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
        <FormIndikator :model="model" v-if="model.punya_usaha"></FormIndikator>
        <b-form-group v-if="model.punya_usaha" label-for="jenis_usaha" horizontal :label-cols="3">
          <template slot="label">
            Kategori Usaha yang diinginkan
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
        <b-form-group v-if="pesertaNonDki" label-for="tahapan" horizontal :label-cols="3">
          <template slot="label">
            Tahapan yang diinginkan saat ini:
            <i class="fe fe-check-square text-danger"></i>
          </template>
          <b-form-select
            v-model="model.tahapan"
            required
            :options="optionTahapan"
            v-validate="'required'"
            data-vv-name="tahapan"
            data-vv-as="Tahapan yang diinginkan"
          ></b-form-select>
          <div
            v-show="errors.has('tahapan')"
            class="invalid-feedback"
            v-cloak
          >{{ errors.first('tahapan') }}</div>
        </b-form-group>
        <b-form-group v-else :label-cols="3" horizontal>
          <template slot="label">
            Pilih pelatihan yang akan anda ikuti:
            <i class="fe fe-check-square text-danger"></i>
          </template>
          <div v-if="dipilihPelatihan">
            <b-card bg-variant="info" text-variant="white">
              <b-card-text>
                <h3 v-text="model.pelatihan.nama"></h3>
                <b-row>
                  <b-col cols="4">
                    <h5>SKPD Penyelenggara:</h5>
                  </b-col>
                  <b-col>
                    <p v-text="model.pelatihan.skpd.nama"></p>
                  </b-col>
                </b-row>
                <b-row>
                  <b-col cols="4">
                    <h5>Lokasi:</h5>
                  </b-col>
                  <b-col>
                    <p v-text="model.pelatihan.lokasi"></p>
                  </b-col>
                </b-row>
                <!-- <b-row>
                  <b-col cols="4">
                    <h5>Jadwal Pelatihan:</h5>
                  </b-col>
                  <b-col>
                    <p>{{ model.pelatihan.mulai | formatDate }} s/d {{ model.pelatihan.selesai | formatDate }}</p>
                  </b-col>
                </b-row> -->
              </b-card-text>
            </b-card>
          </div>
          <div class="mt-1">
            <b-input class="hide-me" :required="!model.pelatihan"></b-input>
            <div
              v-show="errors.has('pelatihan')"
              class="invalid-feedback"
              v-cloak
            >{{ errors.first('pelatihan') }}</div>
            <b-button
              variant="outline-primary"
              v-b-modal.pilih-pelatihan
              ref="btnPilihPelatihan"
            >Pilih Pelatihan</b-button>
            <b-modal
              id="pilih-pelatihan"
              size="xl"
              title="Pilih Pelatihan yang akan anda ikuti"
              @ok="handlePilihPelatihanOk"
            >
              <div>
                <selector-pelatihan
                  modal-id="pilih-pelatihan"
                  :jenis-usaha="model.jenis_usaha == null ? 0 : model.jenis_usaha.id"
                  @pilih="pilih"
                  @dipilih="dipilih"
                ></selector-pelatihan>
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
  name: 'ProfilMulaiUsaha',
  components: { FormIndikator },
  props: {
    model: {
      type: Object,
      default: () => {}
    }
  },
  data() {
    return {
      data: {
        pelatihan: null,  //ini diperlukan untuk mengatasi reset model onChange event
      },
      selectedPelatihan: null,
      selectedJenisUsaha: null,
      decimalLength: 0,
      dataSkpd: [],
      jenisUsaha: [],
      jenisPerizinan: [],
      optionTahapan: [
        { value: 4, text: 'PERIJINAN' },
        { value: 6, text: 'PELAPORAN KEUANGAN' },
        { value: 7, text: 'PEMODALAN' }
      ]
    }
  },
  computed: {
    dipilihPelatihan() {
      return this.data.pelatihan !== null
    },
    pesertaNonDki() {
      return !this.$app.profil.ktp_jakarta
    }
  },
  watch: {
    'model.pelatihan': function (newValue, oldValue) {
      //ini diperlukan untuk mengatasi reset model onChange event
      if (newValue == null) this.model.pelatihan = this.data.pelatihan
    }
  },
  created() {
    this.loading = true
    this.searchJenisUsaha(() => {}, '', this)
    this.searchJenisPerizinan(() => {}, '', this)
    // this.searchSkpd(() => {}, '', this)
    if (typeof this.model.punya_usaha == 'undefined')
      this.$set(this.model, 'punya_usaha', false)
    this.loading = false
    // this.$set(this.model, 'pelatihan', null)
  },
  methods: {
    handlePilihPelatihanOk(event) {
      this.data.pelatihan = this.selectedPelatihan
      this.model.pelatihan = this.selectedPelatihan
    },
    dipilih(item) {
      this.data.pelatihan = item
      this.model.pelatihan = item
    },
    pilih(item) {
      this.selectedPelatihan = item
    },
    onSearchSkpd(search, loading) {
      loading(true)
      this.searchSkpd(loading, search, this)
    },
    searchSkpd: _.debounce((loading, search, vm) => {
      vm.$http
        .get(vm.$app.route('api.skpd.search_all', { q: search }))
        .then(res => {
          vm.dataSkpd = res.data.items
          return res.data.items
        })
        .then(data => {
          vm.dataSkpd = data
        })
        .catch(error => {})
        .finally(() => {
          loading(false)
        })
    }, 350),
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
    }, 350),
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
