<template>
  <div>
    <b-row class="justify-content-center">
      <b-col xl="12" v-if="selectedPage == 1">
        <FormAlamatUsaha :model="model"></FormAlamatUsaha>
      </b-col>

      <b-col xl="12" v-if="selectedPage == 2">
        <FormIdentitasPengusaha :model="model"></FormIdentitasPengusaha>
      </b-col>

      <!-- <b-col xl="12" v-if="selectedPage == 3">
        <FormIzinStandarUsaha :model="model"></FormIzinStandarUsaha>
      </b-col> -->

      <b-col xl="12" v-if="selectedPage == 3">
        <FormPenghargaan :model="model"></FormPenghargaan>
      </b-col>

      <!-- <b-col xl="12" v-if="selectedPage == 5">
            <FormBahanBaku :model="model"></FormBahanBaku>
        </b-col>

        <b-col xl="12" v-if="selectedPage == 6">
            <FormProduksi :model="model"></FormProduksi>
        </b-col>

        <b-col xl="12" v-if="selectedPage == 7">
            <FormTenagaKerja :model="model"></FormTenagaKerja>
        </b-col>

        <b-col xl="12" v-if="selectedPage == 8">
            <FormProsesProduksi :model="model"></FormProsesProduksi>
        </b-col>

        <b-col xl="12" v-if="selectedPage == 9">
            <FormKemitraan :model="model"></FormKemitraan>
        </b-col>

        <b-col xl="12" v-if="selectedPage == 10">
            <FormLaporanKeuangan :model="model"></FormLaporanKeuangan>
        </b-col>

        <b-col xl="12" v-if="selectedPage == 11">
            <FormPembinaan :model="model"></FormPembinaan>
        </b-col> -->
    </b-row>
  </div>
</template>

<script>
import _ from 'lodash'
// import FormIndikator from '../parts/FormIndikator'
import FormIndikator from '../parts/onpendaftaran/FormIndikator'
import FormProfilUsaha from '../parts/onpendaftaran/FormProfilUsaha'
import FormKatalogProduk from '../parts/onpendaftaran/FormKatalogProduk'
import SelectorSkpdCustom from '../../../components/SelectorSkpdCustom.vue'

//Reaktivasi
import FormAlamatUsaha from '../parts/reaktivasi/FormAlamatUsaha'
import FormIdentitasPengusaha from '../parts/reaktivasi/FormIdentitasPengusaha'
import FormIzinStandarUsaha from '../parts/reaktivasi/FormIzinStandarUsaha'
import FormPenghargaan from '../parts/reaktivasi/FormPenghargaan'
import FormBahanBaku from '../parts/reaktivasi/FormBahanBaku'
import FormProduksi from '../parts/reaktivasi/FormProduksi'
import FormTenagaKerja from '../parts/reaktivasi/FormTenagaKerja'
import FormProsesProduksi from '../parts/reaktivasi/FormProsesProduksi'
import FormKemitraan from '../parts/reaktivasi/FormKemitraan'
import FormLaporanKeuangan from '../parts/reaktivasi/FormLaporanKeuangan'
import FormPembinaan from '../parts/reaktivasi/FormPembinaan'

export default {
  name: 'FormStepReaktivasi',
  components: {
    FormIndikator,
    FormProfilUsaha,
    FormKatalogProduk,
    SelectorSkpdCustom,
    //Reaktivasi
    FormAlamatUsaha,
    FormIdentitasPengusaha,
    FormIzinStandarUsaha,
    FormPenghargaan,
    FormBahanBaku,
    FormProduksi,
    FormTenagaKerja,
    FormProsesProduksi,
    FormKemitraan,
    FormLaporanKeuangan,
    FormPembinaan,
  },
  props: {
    model: {
      type: Object,
      default: () => {},
    },
    selectedPage: {
      type: Number,
      default: 1,
    },
    pageName: {
      type: String,
      default: '',
    },
    pages: {
      type: Array,
      default: () => {
        return []
      },
    },
  },
  inject: ['getParentValidator'],
  data() {
    return {
      data: {
        pelatihan: null, //ini diperlukan untuk mengatasi reset model onChange event
      },
      selectedPelatihan: null,
      selectedJenisUsaha: null,
      decimalLength: 0,
      dataSkpd: [],
      jenisUsaha: [],
      jenisPerizinan: [],
      showSelectorSkpd: false,
      selectedSkpd: null,
      haveUsaha: false,
      skpd: null,
      optionHaveUsaha: [
        { value: true, text: 'Punya' },
        { value: false, text: 'Tidak' },
      ],
      optionTahapan: [
        { value: 4, text: 'PERIJINAN' },
        { value: 6, text: 'PELAPORAN KEUANGAN' },
        { value: 7, text: 'PEMODALAN' },
      ],
      optionTahapanDki: [
        { value: 2, text: 'PELATIHAN' },
        { value: 3, text: 'PENDAMPINGAN' },
        { value: 4, text: 'PERIJINAN' },
        { value: 5, text: 'PEMASARAN' },
        { value: 6, text: 'PELAPORAN KEUANGAN' },
        { value: 7, text: 'PEMODALAN' },
      ],
      skpdId: null,
    }
  },
  computed: {
    dipilihPelatihan() {
      return this.data.pelatihan !== null
    },
    pesertaNonDki() {
      return !this.$app.profil.ktp_jakarta
    },
    dipilihSkpd() {
      return this.skpd !== null
    },
  },
  watch: {
    'model.pelatihan': function (newValue, oldValue) {
      //ini diperlukan untuk mengatasi reset model onChange event
      if (newValue == null) this.model.pelatihan = this.data.pelatihan
    },
    'model.kelompok_sasaran': function (newValue, oldValue) {
      //ini diperlukan untuk mengatasi reset model onChange event
      if (newValue.id == 3) this.haveUsaha = true
      this.$emit('have-usaha', this.haveUsaha)
    },
  },
  created() {
    this.$validator = this.getParentValidator
    // this.loading = true
    this.searchJenisUsaha(() => {}, '', this)
    this.searchJenisPerizinan(() => {}, '', this)
    this.checkBeforeStatus(this.$app.profil.nik)
    this.model.alamat_usaha.websites = [{ id: null, jenis: null, url: null }] //set website default 1

    // this.searchSkpd(() => {}, '', this)
    if (typeof this.model.punya_usaha == 'undefined')
      this.$set(this.model, 'punya_usaha', false)
    this.loading = false
    // this.$set(this.model, 'pelatihan', null)
  },
  methods: {
    changeHaveUsaha() {
      this.haveUsaha = this.haveUsaha ? false : true
      this.$emit('have-usaha', this.haveUsaha)
    },
    handlePilihPelatihanOk(event) {
      this.data.pelatihan = this.selectedPelatihan
      this.model.pelatihan = this.selectedPelatihan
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
        .then((res) => {
          vm.dataSkpd = res.data.items
          return res.data.items
        })
        .then((data) => {
          vm.dataSkpd = data
        })
        .catch((error) => {})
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
        .then((res) => {
          vm.jenisUsaha = res.data.items
          return res.data.items
        })
        .then((data) => {
          vm.jenisUsaha = data
        })
        .catch((error) => {})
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
        .then((res) => {
          vm.jenisPerizinan = res.data.items
          return res.data.items
        })
        .then((data) => {
          vm.jenisPerizinan = data
        })
        .catch((error) => {})
        .finally(() => {
          loading(false)
        })
    }, 350),
    async checkBeforeStatus(nik) {
      let { data } = await this.$http.get(
        this.$app.route('admin.peserta-profil.before-jakpreneur', { nik })
      )
      this.skpdId = data.status ? data.data.kode : null
    },
  },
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

<style lang="scss">
@mixin btn-white {
  box-shadow: 0 1px 4px -1px rgba(150, 170, 180, 0.5);
  text-align: center;
  padding: 6px 0;
  font-size: 16px;
  line-height: 1.375;
  border-radius: 15px;
  color: #aaa;
}
#have-usaha,
.f-indikator {
  .custom-switch {
    padding-left: 0;
    margin-top: 8px;
  }
}
.pendaftaran .badge-required {
  border: 1px solid #f46a46 !important;
  background: #fff !important;
  color: #f46a46 !important;
}

.btn-details {
  width: 30px;
  height: 30px;
  box-shadow: 0 1px 4px -1px rgba(150, 170, 180, 0.5);
  text-align: center;
  padding: 6px 0;
  font-size: 16px;
  line-height: 1.5;
  border-radius: 15px;
  color: #aaa;
  transition: all 0.25s ease 0s;
  transform: rotate(0deg);
  &.collapsed {
    transform: rotate(180deg);
  }
  i {
    position: relative;
    top: -3px;
  }
}
</style>
