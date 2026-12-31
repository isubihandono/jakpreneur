<template>
  <div style="min-height:60px">
    <ve-loading :active="loading" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading>
    <div v-if="months.length == undefined">
      <div v-for="(contents, title) in months" :key="title">
        <b-btn variant="link" v-b-toggle="'dokumen_'+title" class="mb-2 text-dark">
          <i class="fe fe-clock"></i>
          {{ title | formatDateDet }}
        </b-btn>
        <b-collapse :id="'dokumen_'+title">
          <ul class="group-detail list-group mb-4">
            <li v-for="content in contents" :key="content.id" class="list-group-item border-0">
              <b-card
                text-variant="white"
                class="bg-gray filter detail-card"
              >
                <b-card-title v-if="content.jenis_indikator == 'omset'">{{ content.jenis_input | replace_ }}</b-card-title>
                <h5 v-if="content.jenis_indikator != 'tenaga_kerja'" class="float-right">{{ content.nilai | currency }}</h5>
                <h5 v-else class="float-right">{{ content.nilai+' Orang' }}</h5>
                <!-- <div>{{ setTanggalInput(content) }}</div> -->
                <div v-if="content.jenis_input == 'daily' && content.jenis_indikator == 'omset'">{{ content.tanggal_input | formatDate }}</div>
                <div v-if="content.jenis_input == 'monthly' && content.jenis_indikator == 'omset'">{{ content.tanggal_input | formatMonthOnly }}</div>
                <div v-else>{{ getTypeInput(content.jenis_indikator, content.jenis_input, content.tanggaL_input) }}</div>
              </b-card>
            </li>
          </ul>
        </b-collapse>
      </div>
    </div>
    <div v-else>
      <h6 class="text-center">
        Data {{ indikator | replace_ }} kosong!
      </h6>
    </div>
  </div>
</template>

<script>
import _ from 'lodash'
import moment from 'moment'

export default {
  name: 'IndikatorKeberhasilanDetail',
  filters: {
    replace_: function (value) {
      if (!value) return ''
      value = value.toString()
      value = value.replace('_', ' ')
      return value.charAt(0).toUpperCase() + value.slice(1)
    },
    formatDateDet(val) {
      moment.locale('id')
      return moment(val).format('MMMM YYYY')
    },
    formatDate: function(value) {
      moment.locale('id')
      let date = moment(value).format("D MMMM YYYY")
      return date
    },
    formatMonthOnly: function(value) {
      moment.locale('id')
      let date = moment(value).format("MMMM")
      return date
    }
  },
  props: {
    peserta: Number,
    indikator: String,
    isPkt: Boolean,
  },
  data() {
    return {
      loading: false,
      months: '',
      model: {

      }
    }
  },
  created(){
    this.fetchData()
  },
  methods: {
    async fetchData(){
      this.loading = true
      try {
        var pkt = this.isPkt ? 1 : 0;
        let url = this.$app.route('admin.peserta-indikator.getDetail', [this.peserta,  pkt, this.indikator])
        let { data } = await this.$http.get(url)
        var keys = Object.keys( data );
        this.months = data
      } catch (error) {
        this.$app.error(error)
      }
      this.loading=false
    },
    getTypeInput(type,data,inputdate){
      if(type == 'aset' || type == 'tenaga_kerja'){
        let date = moment(inputdate).format("YYYY")
        if(data == 'semester1'){
          return 'Semeseter 1 (Januari - Juni)'
        }
        else if(data == 'semester2') {
          return 'Semeseter 2 (Juli - Desember)'
        }
      }
    },
  }
}
</script>

<style>
.detail-card {
  border-radius: .8rem !important;
  opacity: .8;
  transition: all 0.3s cubic-bezier(.25,.8,.25,1) !important;
  color: #000000;
  margin-bottom: 0px !important;
}
</style>
