<template>
  <div>
    <ve-loading :active="loading" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading>
    <form @submit.prevent="onSubmit">
      <b-row class="justify-content-center">
        <b-col xl="8" lg="8">
          <IndikatorTotal
            @onFilter="setFilter"
            :data="total"
            :modal-awal="model.modal_awal"
            :peserta="model.peserta_id"
          ></IndikatorTotal>
          <FormIndikator
            :edit="isEdit"
            :isloading="loading"
            :model="model"
            @onClear="clearForm"
          ></FormIndikator>
        </b-col>
        <b-col xl="4" lg="4">
          <IndikatorHistory
            v-if="history"
            :history="history"
            :filter="currentFilter"
            :color="bgColor"
            :edit="isEdit"
            @onFilter="setFilter"
            @onEdit="editIndikator"
          ></IndikatorHistory>
        </b-col>
      </b-row>
    </form>
  </div>
</template>

<script>
import _ from 'lodash'
import form from '../../mixins/form'
import { log } from 'util'
import moment from 'moment'
import IndikatorHistory from '../parts/IndikatorHistory'
import IndikatorTotal from '../parts/IndikatorTotal'
import FormIndikator from '../parts/FormIndikator'

export default {
  name: 'PesertaIndikator',
  components: {
    IndikatorHistory, IndikatorTotal, FormIndikator
  },
  filters: {
    replace_: function (value) {
      if (!value) return ''
      value = value.toString()
      value = value.replace('_', ' ')
      return value.charAt(0).toUpperCase() + value.slice(1)
    },
    formatDate: function(value) {
      let date = moment(value).format("D MMMM YYYY")
      return date
    }
  },
  mixins: [form],
  data() {
    return {
      loading: false,
      loadingModal: false,
      listPath: '/peserta-indikator',
      indikator_status: false,
      configDate: {
        wrap: true,
        time_24hr: true,
        enableTime: true,
        dateFormat: 'd-m-Y',
        enableTime: false,
        maxDate: new Date()
      },
      fields: ['jenis_indikator', 'nilai', 'tanggal_input'],
      filter: {
        omset: false,
        aset: false,
        tenaga_kerja: false
      },
      showDetail: false,
      model: {
        id_indikator: '',
        jenis_indikator: 'omset',
        jenis_input: 'daily',
        tanggal: null,
        peserta_id: null,
        nik: null,
        nama: null,
        kelompok_sasaran: null,
        pelatihan: null,
        omset: null,
        // modal_awal: 0,
        aset_tidak_tetap: null,
        aset_tetap: null,
        // biaya_aset: '',
        total_aset: '',
        tenaga_kerja: null
      },
      currentFilter: 'All',
      history: '',
      total: {
        omset: 0,
        aset: 0,
        tenaga_kerja: 0
      },
      isEdit: false,
      psSettings: {
        maxScrollbarLength: 200,
        minScrollbarLength: 40,
        suppressScrollX: true,
        wheelPropagation: false,
        interceptRailY: (styles) => ({ ...styles, height: 0 })
      },
      monthIndikator: 0
    }
  },
  computed: {
    isDisabled() {
      // return this.monthIndikator != 6 || this.monthIndikator != 12
      return false
    },
  },
  async created() {
    this.model.peserta_id = this.$app.user.profil_id
    // this.checkIndikator();
  },
  methods: {
   //Check Kelompok Sasaran
    // async checkKS(id) {
    //   this.loadingModal = true
    //   let url = this.$app.route('admin.peserta-indikator.checkKS', {
    //     peserta_id: id,
    //     type: 'profil_usaha'
    //   })
    //   let { data } = await this.$http.get(url)
    //   setTimeout(() => {
    //     this.model.modal_awal = data.modal_awal
    //     this.loadingModal = false
    //   }, 500)
    // },
    async getTotal(val, idk_awal) {
      const omset = await _.filter(val, ['jenis_indikator', 'omset']);
      const aset = await _.filter(val, ['jenis_indikator', 'aset']);
      const tenaga_kerja = await _.filter(val, ['jenis_indikator', 'tenaga_kerja']);

      let sum_omset = 0;
      if(omset.length!=0){
        sum_omset = await _.sumBy(omset, function(o) { return o.nilai; });
      }
      this.total.omset = sum_omset + Number(idk_awal.omzet_perbulan)

      let aset_maxdate = 0;
      let res_aset_maxdate = 0;
      let sum_aset = 0;
      let idk_total_aset = 0;
      if(aset.length != 0){
        aset_maxdate = await _.maxBy(aset, function(o) { return o.tanggal_input; });
        res_aset_maxdate = await _.filter(aset, ['tanggal_input', aset_maxdate.tanggal_input]);
        sum_aset = await _.maxBy(res_aset_maxdate, function(o) { return o.jenis_input; });
        idk_total_aset = Number(idk_awal.aset_tetap) + Number(idk_awal.aset_tidak_tetap)
      }
      this.total.aset = sum_aset ? sum_aset.nilai : idk_total_aset

      let tk_maxdate = 0;
      let res_tk_maxdate = 0;
      let sum_tk = 0;
      if(tenaga_kerja.length){
        tk_maxdate = await _.maxBy(tenaga_kerja, function(o) { return o.tanggal_input; });
        res_tk_maxdate = await _.filter(tenaga_kerja, ['tanggal_input', tk_maxdate.tanggal_input]);
        sum_tk = await _.maxBy(res_tk_maxdate, function(o) { return o.jenis_input; });
      }
      this.total.tenaga_kerja = sum_tk ? sum_tk.nilai : idk_awal.tenaga_kerja
    },
    async editIndikator(id) {
      this.loading = true
      let url = this.$app.route('admin.peserta-indikator.getData', {
        action: 'edit',
        id_: id,
      })

      let { data } = await this.$http.get(url)
      setTimeout(() => {
        try {
            // this.model.tanggal = moment(data.tanggal_input, 'YYYY-MM-DD').format('DD-MM-YYYY')
            this.model.tanggal = data.indikator.tanggal_input

            this.model.id_indikator = data.indikator.id
            this.model.jenis_input = data.indikator.jenis_input
            this.model.jenis_indikator = data.indikator.jenis_indikator
            let details = JSON.parse(data.indikator.details) //parse data.indikator json

            if(data.indikator.jenis_indikator == 'omset'){
              this.model.omset = Number(data.indikator.nilai)
            }
            if(data.indikator.jenis_indikator == 'aset'){
              this.model.aset_tidak_tetap = Number(details.aset_tidak_tetap)
              this.model.aset_tetap = Number(details.aset_tetap)
              this.model.total_aset = Number(data.indikator.nilai)
            }
            if(data.indikator.jenis_indikator == 'tenaga_kerja'){
              this.model.tenaga_kerja = Number(data.indikator.nilai)
            }
            this.isEdit = true
        } catch (error) {
          this.$app.error(error)
        }
      }, 500);
      this.loading=false
    },
    // async removeIndikator(id) {
    //   let ask = await this.$app.swal({
    //     title:'Apakah anda yakin?',
    //     text:'Indikator tersebut akan di hapus?',
    //     type: 'question',
    //     showCancelButton: true,
    //     cancelButtonText: 'Tidak',
    //     cancelButtonColor: '#cd201f',
    //     confirmButtonText: 'Ya.'
    //   })

    //   if (ask.value) {
    //     try {
    //       this.loading = true
    //       let { data } = await this.$http.post(
    //         this.$app.route('admin.peserta-indikator.delete'), { _method : 'DELETE', id_: id }
    //       )
    //       this.loading = false
    //       this.fetchData(id)
    //       this.$app.noty.success(
    //         'Hapus indikator berhasil!.'
    //       )
    //     } catch (e) {
    //       this.$app.error(e)
    //     }
    //   }
    // },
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
      this.model.peserta_id = this.$app.user.profil_id

      try {
        let url = this.$app.route('admin.peserta-indikator.getData', {
          id_: this.model.peserta_id,
        })
        let { data } = await this.$http.get(url)

        this.history = data
        this.getTotal(data.indikator, data.indikator_awal)
      } catch (error) {
        this.$app.error(error)
      }
      this.loading=false
    },
    scrollHandle (evt) {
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
      let router = this.$router
      let tgl = moment(this.model.tanggal, "DD-MM-YYYY")
      tgl = tgl.format("D MMMM YYYY")

      let action = isEdit ? this.$app.route(`admin.peserta-indikator.update`,
      { id_: this.model.id_indikator }) : this.$app.route(`admin.peserta-indikator.store`)

      let frm = new FormData()
      if (isEdit) {
        frm.append('_method', 'PUT') //ini perlu diset diawal untuk mengantisipasi data yang banyak
      }
      let formData = this.$app.objectToFormData(this.model, frm)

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
        }
        // this.$app.noty[data.status](data.message)
        if (this.listPath) {
          router.push(this.listPath)
          this.fetchData(this.model.peserta_id)
          this.clearForm()
        }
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
    // async checkIndikator() {
    //   let currentDate = await this.$http.get(this.$app.route('admin.peserta-indikator.getsysdate'))
    //   let month = moment(currentDate.data.date).format('M')
    //   this.monthIndikator = month
    // }
  },
}
</script>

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
</style>
<style>
.filter-history .btn {
  border-radius: 50rem !important;
  font-size: 10px;
}
</style>
