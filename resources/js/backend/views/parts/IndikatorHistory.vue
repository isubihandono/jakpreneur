<template>
  <b-card title="" class="history">
    <template v-slot:header>
      <b-row no-gutters>
        <b-col lg="12">
          <h4 class="mb-0 mr-2"><i class="fe fe-clock"></i> History</h4>
        </b-col>
        <b-col lg="12" class="mt-2">
          <div class="filters" v-if="history.indikator ? history.indikator.length : null">
            <span
              class="badge badge-pill badge-dark filter"
              :class="{ active: currentFilter == 'All' }"
              @click="$emit('onFilter', 'All')"
            >All</span>
            <span
              class="badge badge-pill bg-orange filter"
              :class="{ active: currentFilter == 'omset' }"
              @click="$emit('onFilter', 'omset')"
            >Omset</span>
            <span
              class="badge badge-pill bg-blue filter"
              :class="{ active: currentFilter == 'aset' }"
              @click="$emit('onFilter', 'aset')"
            >Aset</span>
            <span
              class="badge badge-pill bg-green filter"
              :class="{ active: currentFilter == 'tenaga_kerja' }"
              @click="$emit('onFilter', 'tenaga_kerja')"
            >Tenaga Kerja</span>
          </div>
        </b-col>
      </b-row>
    </template>
    <b-row no-gutters class="justify-content-center history-content p-2">
      <b-col xl="12">
        <VuePerfectScrollbar class="scroll-area" :settings="psSettings" @ps-scroll-y="scrollHandle">
          <div class="history" v-if="currentFilter === hist.jenis_indikator || currentFilter === 'All'" v-bind:key="hist.id" v-for="hist in history.indikator">
            <b-card title="" :bg-variant="bgColor(hist.jenis_indikator)" class="rounded history-card history-slim p-0">
              <div class="text-right history-btn-group">
                <b-badge
                  v-if="hist.is_validated == 0"
                  pill
                  size="sm"
                  variant="danger"
                  @click="showMsg(hist)"
                  class="history-btn p-2 pl-3 pr-3"
                  v-b-tooltip.hover
                  title="Ditolak, klik untuk detail"
                ><i class="fe fe-x"></i> Ditolak</b-badge>
                <b-button
                  v-if="!isEdit && !hist.is_validated"
                  pill
                  size="sm"
                  variant="light"
                  class="history-btn"
                  @click="$emit('onEdit', hist.id)"
                  v-b-tooltip.hover
                  title="Edit Indikator"
                ><i class="fe fe-edit"></i></b-button>
                <b-badge
                  v-if="hist.is_validated == 1"
                  pill
                  size="sm"
                  variant="success"
                  class="history-btn p-2"
                  v-b-tooltip.hover
                  title="Indikator telah disetujui"
                ><i class="fe fe-check"></i> Disetujui</b-badge>
                <!-- <b-button
                  pill size="sm"
                  variant="light"
                  class="history-btn"
                  @click="$emit('onRemove', hist.id)"
                  v-b-tooltip.hover
                  title="Hapus Indikator"
                ><i class="fe fe-trash"></i></b-button> -->
              </div>
              <h6 class="mb-1">{{ hist.jenis_indikator | replace_ }}</h6>
              <span v-if="hist.jenis_indikator != 'tenaga_kerja'">{{ hist.nilai | numeral('$0,0') }}</span>
              <span v-else>{{ hist.nilai+' Orang' }}</span>
              <!-- <div>{{ setTanggalInput(hist) }}</div> -->
              <div class="jenis-input font-italic" v-if="hist.jenis_input == 'daily' && hist.jenis_indikator == 'omset'">{{ hist.tanggal_input | formatDate }}</div>
              <div class="jenis-input font-italic" v-if="hist.jenis_input == 'monthly' && hist.jenis_indikator == 'omset'">{{ hist.tanggal_input | formatMonthAndYear }}</div>
              <div class="jenis-input font-italic" v-else>
                {{ getTypeInput(hist.jenis_indikator, hist.jenis_input, hist.tanggal_input) }}
              </div>
            </b-card>
          </div>
          <!-- <div v-if="history.indikator_awal">
            <b-card
              title=""
              class="rounded bg-orange history-card history-slim p-0"
              v-if="history.indikator_awal.omzet_perbulan"
            >
              <h6>Omset</h6>
              <h6 class="float-right">{{ history.indikator_awal.omzet_perbulan ? history.indikator_awal.omzet_perbulan : 0 | numeral('$0a') }}</h6>
              <div>Pendaftaran</div>
            </b-card>
            <b-card
              title=""
              class="rounded bg-blue history-card history-slim p-0"
              v-if="history.indikator_awal.aset_tetap"
            >
              <h6>Aset</h6>
              <h6 class="float-right">{{ history.indikator_awal.aset_tetap || history.indikator_awal.aset_tidak_tetap ? Number(history.indikator_awal.aset_tetap) : 0 + history.indikator_awal ? Number(history.indikator_awal.aset_tidak_tetap) : 0 | numeral('$0a') }}</h6>
              <div>Pendaftaran</div>
            </b-card>
            <b-card
              title=""
              class="rounded bg-green history-card history-slim p-0"
              v-if="history.indikator_awal.tenaga_kerja"
            >
              <h6>Tenaga Kerja</h6>
              <h6 class="float-right">{{ history.indikator_awal.tenaga_kerja ? history.indikator_awal.tenaga_kerja : 0 }} Orang</h6>
              <div>Pendaftaran</div>
            </b-card>
          </div> -->
          <!-- <div v-else class="text-center align-self-center mt-3">
            <h2><i class="fe fe-feather"></i></h2>
            <div>Data History Kosong</div>
          </div> -->
        </VuePerfectScrollbar>
      </b-col>
    </b-row>
  </b-card>
</template>

<script>
import VuePerfectScrollbar from 'vue-perfect-scrollbar'
import moment from 'moment'

export default {
  components: {
    VuePerfectScrollbar
  },
  filters: {
    replace_: function (value) {
      if (!value) return ''
      value = value.toString()
      value = value.replace('_', ' ')
      return value.charAt(0).toUpperCase() + value.slice(1)
    },
    formatDate: function(value) {
      moment.locale('id')
      let date = moment(value).format("D MMMM YYYY")
      return date
    },
    formatMonthAndYear: function(value) {
      moment.locale('id')
      let date = moment(value).format("MMMM YYYY")
      return date
    },
    formatYearOnly: function(value) {
      moment.locale('id')
      let date = moment(value).format("YYYY")
      return date
    }
  },
  props: [ 'history', 'filter', 'color', 'edit' ],
  data() {
    return {
      psSettings: {
        maxScrollbarLength: 200,
        minScrollbarLength: 40,
        suppressScrollX: true,
        wheelPropagation: false,
        interceptRailY: (styles) => ({ ...styles, height: 0 })
      },
    }
  },
  computed: {
    currentFilter: {
      get: function() {
        return this.filter
      },
      set: function(val) {
        this.filter = val
      }
    },
    bgColor() {
      return this.color
    },
    isEdit() {
      return this.edit
    },
  },
  methods: {
		setFilter: function(filter) {
      this.currentFilter = filter;
    },
    getTypeInput(type,data,inputdate){
      if(type == 'aset' || type == 'tenaga_kerja'){
        let date = moment(inputdate).format("YYYY")
        if(data == 'semester1'){
          return 'Semeseter 1 (Januari - Juni '+date+')'
        }
        else if(data == 'semester2') {
          return 'Semeseter 2 (Juli - Desember '+date+')'
        }
      }
    },
    scrollHandle (evt) {
    },
    showMsg(msg){
      let tgl = ''
      let indikator = msg.jenis_indikator.replace('_', ' ')
      indikator = indikator.toUpperCase()
      if(msg.jenis_indikator == 'omset'){
        if(msg.jenis_input == 'daily'){
          tgl = moment(msg.tanggal_input).format('DD MMMM YYYY')
        }
        else {
          tgl = moment(msg.tanggal_input).format('MMMM YYYY')
        }
      }
      else {
        if(msg.jenis_input == 'semester1'){
          tgl = 'Semester 1 - '+moment(msg.tanggal_input).format('YYYY')
        }
        else {
          tgl = 'Semester 1 - '+moment(msg.tanggal_input).format('YYYY')
        }
      }
      this.$app.swal({
        title:'Perhatian!',
        html: '<b>'+indikator+'</b> pada <b>'+tgl+'</b> telah ditolak,<br>Silakan ubah/perbaiki inputan anda!<br><br>Catatan : '+msg.catatan_validasi,
        type: 'warning',
      })
    }
  }
}
</script>

<style>
  .history-content {
    height: calc(66vh - 56px);
  }
  .history-round {
    border-radius: .8rem !important;
  }
  .history-slim .card-body {
    padding: 1.2rem;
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
  .scroll-area {
    position: relative;
    height: calc(68vh - 55px);
    margin: auto;
  }
  .filter {
    cursor: pointer;
  }
  .filter.active {
    opacity: 0.5;
    box-shadow:0px 1px 3px 0px #00000026;
  }
  .history-btn-group {
    position: absolute;
    right: 15px;
    top: 10px;
  }
  .bg-blue {
    color: #ffffff;
    background: #00c6ff !important;
    transition: 0.5s !important;
    background-size: 200% auto !important;
    background-image: linear-gradient(to right, #00c6ff 0%, #0072ff 51%, #00c6ff 100%) !important;
  }
  .bg-green {
    color: #ffffff;
    background: #00b09b !important;
    transition: 0.5s !important;
    background-size: 200% auto !important;
    background-image: linear-gradient(to right, #96c93d 0%, #00b09b 51%, #96c93d 100%) !important;
  }
  .bg-orange {
    color: #ffffff;
    background: #ee0979 !important;
    transition: 0.5s !important;
    background-size: 200% auto !important;
    background-image: linear-gradient(to right, #ff6a00 0%, #ee0979 51%, #ff6a00 100%) !important;
  }
  .bg-mystic {
    background: #757F9A;
    transition: 0.5s !important;
    background-size: 200% auto !important;
    background-image: linear-gradient(to right, #D7DDE8 0%, #757F9A 51%, #D7DDE8 100%) !important;
  }
  .bg-orange:hover, .bg-green:hover, .bg-blue:hover {
    background-position: right center !important;
   }
</style>

<style lang="scss">
.filters {
  font-size: .8rem;
  .filter {
    padding: 5px 8px;
    margin: 2px;
  }
}
.history {
  .card-header {
    padding: 1rem;
  }
  .card-body {
    padding-left: .8rem;
    padding-right: .8rem;
  }
  .history-card {
    font-size: .8rem;

    h6 {
      margin-bottom: 0;
    }
    .jenis-input {
      font-size: .65rem;
    }
  }
}
</style>
