<template>
  <div :class="`${isMobile ? 'bg-white p-4' : ''}`">
    <div v-if="$app.user.is_pendamping || ($app.profil.pks.kelompok_sasaran_id != 1 && model.is_have_usaha)">
      <ve-loading :active="loading" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading>
      <form @submit.prevent="onSubmit">
        <b-row class="justify-content-center">
          <b-col xl="8" lg="8">
            <IndikatorTotal
              @onFilter="setFilter"
              :data="total"
              :peserta="model.peserta_id"
              :is-pkt="model.is_pkt"
            ></IndikatorTotal>
            <FormIndikator
              v-if="finishedLoading"
              :edit="isEdit"
              :isloading="loading"
              :model="model"
              @onClear="clearForm"
            ></FormIndikator>
          </b-col>
          <b-col xl="4" lg="4">
            <IndikatorHistory
              :history="history"
              :filter="currentFilter"
              :color="bgColor"
              :edit="isEdit"
              @onFilter="setFilter"
              @onEdit="editIndikator"
              @onRemove="removeIndikator"
            ></IndikatorHistory>
          </b-col>
          <b-col xl="12" lg="12" v-if="$app.user.is_peserta">
            <b-card>
              <template v-slot:header>
                <h4 class="mb-0"><i class="fe fe-bar-chart-2"></i> Grafik Indikator</h4>
              </template>
              <b-tabs pills lazy class="tabs--indikator">
                <b-tab title="Omset" active>
                  <omset ref="omsetChart" :tahun="selectedFilter" :loading="loading"></omset>
                </b-tab>
                <b-tab title="Aset">
                  <aset ref="asetChart" :tahun="selectedFilter" :loading="loading"></aset>
                </b-tab>
                <b-tab title="Tenaga Kerja">
                  <tenaga-kerja ref="tkChart" :tahun="selectedFilter" :loading="loading"></tenaga-kerja>
                </b-tab>
              </b-tabs>
            </b-card>
          </b-col>
        </b-row>
      </form>
    </div>
    <div v-else>
      <b-card>
        <ve-loading :active="loading" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading>
        <b-row class="justify-content-center text-center">
          <b-col lg="12" md="12" sm="12" class="mb-4">
            <b-img src="/assets/icons/indikator.svg" width="460" alt="Forbidden"></b-img>
          </b-col>
          <b-col v-if="!loading" lg="12" md="12" sm="12" class="mt-4">
            <div class="h1">Anda tidak diperkenankan mengakses halaman ini!</div>
            <div class="h3 font-weight-normal">Anda belum memilik profil usaha</div>
          </b-col>
        </b-row>
      </b-card>
    </div>
  </div>
</template>

<script>
import _ from 'lodash'
import PesertaInfoMin from './parts/PesertaInfoMin'
import IndikatorHistory from './parts/IndikatorHistory'
import IndikatorTotal from './parts/IndikatorTotal'
import FormIndikator from './parts/FormIndikator'
import moment from 'moment'

export default {
  name: 'PesertaIndikatorShow',
  components: {
    PesertaInfoMin,
    IndikatorHistory,
    IndikatorTotal,
    FormIndikator,
    'omset': () => import('@/backend/views/peserta/beranda/OmsetChart'),
    'aset': () => import('@/backend/views/peserta/beranda/AsetChart'),
    'tenaga-kerja': () => import('@/backend/views/peserta/beranda/TenagaKerjaChart'),
  },
  props: {
    id: {
      type: String
    },
    jenis: {
      type: String
    },
  },
  data() {
    return {
      validation: {},
      loading: false,
      listPath: '',
      indikator_status: false,
      configDate: {
        wrap: true,
        time_24hr: true,
        enableTime: true,
        dateFormat: 'd-m-Y',
        enableTime: false,
        maxDate: new Date()
      },
      model: {
        id_indikator: '',
        jenis_indikator: 'omset',
        jenis_input: 'monthly',
        tanggal: '',
        tanggal_ori: '',
        peserta_id: '',
        nik: '',
        nama: '',
        kelompok_sasaran: '',
        is_pkt: '',
        is_have_usaha: '',
        pelatihan: '',
        omset: null,
        aset_tidak_tetap: null,
        aset_tetap: null,
        total_aset: '',
        tenaga_kerja: null
      },
      currentFilter: 'All',
      history: '',
      isEdit: false,
      total: {
        omset: 0,
        aset: 0,
        tenaga_kerja: 0
      },
      selectedFilter: [],
      finishedLoading: false
    }
  },
  computed: {
    isDisabled() {
      return false
    },
    isMobile() {
      if(this.$mq=='tablet' || this.$mq=='mobile') {
        return true;
      }
      return false;
    }
  },
  async created() {
    this.loading = true
    let data = null;
    if(this.jenis != 'pra') {
      data = await this.$http.get(
        this.$app.route('admin.peserta.show', { peserta: this.id })
      )
      setTimeout(() => {
        this.finishedLoading = true
      }, 250)
    }
    else {
      data = await this.$http.get(
        this.$app.route('admin.peserta-prapkt.show', { peserta: this.id })
      )
    }
    data = data.data
    this.model.peserta_id = data.id
    this.model.nik = data.nik
    this.model.nama = data.nama
    this.model.is_have_usaha = data.is_have_usaha
    this.model.is_pkt = data.is_pkt
    this.model.kelompok_sasaran = data.kelompok_sasaran ? data.kelompok_sasaran : data.nama_kelompok_sasaran
    this.model.pelatihan = data.pelatihan ? data.pelatihan.pelatihan.nama : ''
    this.fetchData();
    this.getFilters();
    // this.getProfilUsaha();

    this.loading = false
  },
  methods: {
    async getProfilUsaha(){
      let url = this.$app.route('admin.peserta-profil-usaha.get-profil-usaha', {
        id : this.id
      })
      let { startOprational } = await this.$http.get(url)
    },
    async getTotal(val, idk_awal) {
      const omset = await _.filter(val, ['jenis_indikator', 'omset']);
      const aset = await _.filter(val, ['jenis_indikator', 'aset']);
      const tenaga_kerja = await _.filter(val, ['jenis_indikator', 'tenaga_kerja']);

      let sum_omset = 0;
      if(omset.length!=0){
        sum_omset = await _.sumBy(omset, function(o) { return o.nilai; });
      }
      this.total.omset = sum_omset

      let aset_maxdate = 0;
      let res_aset_maxdate = 0;
      let sum_aset = 0;
      if(aset.length != 0){
        aset_maxdate = await _.maxBy(aset, function(o) { return o.tanggal_input; });
        res_aset_maxdate = await _.filter(aset, ['tanggal_input', aset_maxdate.tanggal_input]);
        sum_aset = await _.maxBy(res_aset_maxdate, function(o) { return o.jenis_input; });
      }
      this.total.aset = sum_aset ? sum_aset.nilai : 0

      let tk_maxdate = 0;
      let res_tk_maxdate = 0;
      let sum_tk = 0;
      if(tenaga_kerja.length){
        tk_maxdate = await _.maxBy(tenaga_kerja, function(o) { return o.tanggal_input; });
        res_tk_maxdate = await _.filter(tenaga_kerja, ['tanggal_input', tk_maxdate.tanggal_input]);
        sum_tk = await _.maxBy(res_tk_maxdate, function(o) { return o.jenis_input; });
      }
      this.total.tenaga_kerja = sum_tk ? sum_tk.nilai : 0
    },
    async editIndikator(id) {
      this.loading = true
      let url = this.$app.route('admin.peserta-indikator.getData', {
        action: 'edit',
        id_: id,
        is_pkt: this.model.is_pkt
      })
      let { data } = await this.$http.get(url)

      setTimeout(() => {
        try {
          moment.locale('id')
          this.model.id_indikator = data.indikator.id
          this.model.jenis_indikator = data.indikator.jenis_indikator
          this.model.jenis_input = data.indikator.jenis_input
          this.model.tanggal_ori = data.indikator.tanggal_input
          let details = JSON.parse(data.indikator.details) //parse data.indikator json

          if(data.indikator.jenis_indikator == 'omset'){
            if(data.indikator.jenis_input == 'daily'){
              this.model.tanggal = this.model.tanggal_ori
            }
            else if(data.indikator.jenis_input == 'monthly'){
              this.model.tanggal = this.model.tanggal_ori
            }
            this.model.omset = Number(data.indikator.nilai)
          }
          if(data.indikator.jenis_indikator == 'aset'){
            this.model.tanggal = moment(data.indikator.tanggal_input).format('YYYY')
            this.model.aset_tidak_tetap = Number(details.aset_tidak_tetap)
            this.model.aset_tetap = Number(details.aset_tetap)
            this.model.total_aset = Number(data.indikator.nilai)
          }
          if(data.indikator.jenis_indikator == 'tenaga_kerja'){
            this.model.tanggal = moment(data.indikator.tanggal_input).format('YYYY')
            this.model.tenaga_kerja = Number(data.indikator.nilai)
          }

          this.isEdit = true
        } catch (error) {
          this.$app.error(error)
        }
        this.loading=false
      }, 500);
    },
    async removeIndikator(id) {
      let ask = await this.$app.swal({
        title:'Apakah anda yakin?',
        text:'Indikator tersebut akan di hapus?',
        type: 'question',
        showCancelButton: true,
        cancelButtonText: 'Tidak',
        cancelButtonColor: '#cd201f',
        confirmButtonText: 'Ya.'
      })

      if (ask.value) {
        try {
          this.loading = true
          let { data } = await this.$http.post(
            this.$app.route('admin.peserta-indikator.delete'), { _method : 'DELETE', id_: id }
          )
          this.loading = false
          this.fetchData(id)
          this.$app.noty.success(
            'Hapus indikator berhasil!.'
          )
        } catch (e) {
          this.$app.error(e)
        }
      }
    },
		setFilter: function(filter) {
      this.currentFilter = filter;
		},
    bgColor(val) {
      let bgCard = 'success'
      if(val=='omset'){
        bgCard = 'orange'
      }
      if(val=='aset'){
        bgCard = 'blue'
      }
      if(val=='tenaga_kerja'){
        bgCard = 'green'
      }
      return bgCard
    },
    async fetchData() {
      this.loading = true

      try {
        let url = this.$app.route('admin.peserta-indikator.getData', {
          id_: this.model.peserta_id,
          is_pkt: this.model.is_pkt
        })
        let { data } = await this.$http.get(url)

        this.history = data
        this.getTotal(data.indikator, data.indikator_awal)
      } catch (error) {
        this.$app.error(error)
      }
      this.loading=false
    },
    changeJenis(args){
      this.model.tanggal = null
    },
    feedback(name) {
      if (this.state(name)) {
        return this.validation.errors[name][0]
      }
    },
    state(name) {
      return this.validation.errors !== undefined &&
        this.validation.errors.hasOwnProperty(name)
        ? 'invalid'
        : null
    },
    async onSubmit() {
      this.loading = true
      let isEdit = this.isEdit
      let tgl = moment(this.model.tanggal, "DD-MM-YYYY")
      let tglformated = tgl.format("YYYY-MM-DD")
      tgl = tgl.format("D MMMM YYYY")

      let payload = {...this.model, ...{tanggal:tglformated}}

      let action = isEdit ? this.$app.route(`admin.peserta-indikator.update`,
      { id_: this.model.id_indikator }) : this.$app.route(`admin.peserta-indikator.store`)

      let frm = new FormData()
      if (isEdit) {
        frm.append('_method', 'PUT') //ini perlu diset diawal untuk mengantisipasi data yang banyak
      }
      let formData = this.$app.objectToFormData(payload, frm)

      try {
        let { data } = await this.$http.post(action, formData)
        this.loading = false
        var jenis = this.model.jenis_indikator

        if(data.status == 'exist') {
          this.$app.swal({
            title: 'PERINGATAN',
            type: 'warning',
            html: 'Anda sudah melakukan pengisian <strong>'+jenis.toUpperCase(jenis.replace('_', ' '))+'</strong> pada tanggal '+tgl+'!<br> Jika ada perubahan/kesalahan silakan ubah data tersebut',
            showCloseButton: true,
            showCancelButton: false,
          })
        }
        else {
          this.$app.noty[data.status](data.message)
          this.fetchData()
          this.clearForm()
          if(this.model.jenis_indikator == 'omset' && this.$app.user.is_peserta) {
            this.$refs.omsetChart.getSeriesOmset()
          }
          // if (this.listPath) {
          //   router.push(this.listPath)
          // }
        }
        // this.$app.noty[data.status](data.message)
      } catch (e) {
        this.loading = false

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

        this.$app.error(e)
      }
    },
    clearForm(wdate=true) {
      this.loading = true
      setTimeout(() => {
        this.isEdit = false
        this.model.omset = null
        this.model.aset_tidak_tetap = null
        this.model.aset_tetap = null
        this.model.total_aset = ''
        this.model.tenaga_kerja = null
        this.loading = false
        if(wdate==true){
          this.model.tanggal = null
        }
      }, 500);
    },
    async getFilters(){
      let { data } = await this.$http.get(
        this.$app.route(`admin.filters`)
      )

      this.selectedFilter = data.map(filter => filter.value)
    },
  }
}
</script>

<style lang="scss">
.tabs--indikator {
  .nav-pills {
    .nav-item {
      padding: .3rem;
      .nav-link {
        color: rgba(var(--brand-color), 1);
        font-weight: 500;
        &.active {
          background-color: rgba(var(--brand-color), .2);
          border-radius: .5rem;
        }
      }
    }
  }

  .tab-content {
    margin-top: .5rem;
    border: none;
    .tab-pane {
      padding: .8rem .1rem;
    }
  }
}
</style>

<style scoped>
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
.desc {
  padding-inline-start: 20px;
}
.scroll-area {
  position: relative;
  height: calc(68vh - 55px);
  margin: auto;
}
.history-card {
  border-radius: .8rem !important;
  opacity: .8;
  transition: all 0.3s cubic-bezier(.25,.8,.25,1) !important;
}
.history-card:hover {
  cursor: pointer;
  opacity: .7;
  box-shadow: 0 2px 5px rgba(0,0,0,0.1), 0 3px 3px rgba(0,0,0,0.1) !important;
}
.filter {
  cursor: pointer;
}
.history-btn-group {
  position: absolute;
  right: 15px;
  top: 10px;
}
.filter.active {
  opacity: 0.5;
	box-shadow:0px 1px 3px 0px #00000026;
}
</style>
