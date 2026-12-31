<template>
  <b-row class="indikator-total" no-gutters>
    <b-col cols="4" xl="4" lg="4" @click="$emit('onFilter', 'omset')" class="pl-1 pr-1">
      <b-card
        text-variant="white"
        class="bg-orange filter history-card history-slim"
      >
        <b-card-title>Omset
          <span class="float-right" @click="showDetailIndikator('omset')" v-b-tooltip.hover title="Detail Omset"
          ><i class="fe fe-list"></i>
          </span>
        </b-card-title>
        <b-card-text>{{ total.omset | numeral('$0.00a') }}</b-card-text>
      </b-card>
    </b-col>
    <b-col cols="4" xl="4" lg="4" @click="$emit('onFilter', 'aset')" class="pl-1 pr-1">
      <b-card
        text-variant="white"
        class="bg-blue filter history-card history-slim"
      >
        <b-card-title>Aset
          <span class="float-right" @click="showDetailIndikator('aset')" v-b-tooltip.hover title="Detail Aset"
          ><i class="fe fe-list"></i>
          </span>
        </b-card-title>
        <b-card-text>{{ total.aset ? total.aset : 0 | numeral('$0.00a') }}</b-card-text>
      </b-card>
    </b-col>
    <b-col cols="4" xl="4" lg="4" @click="$emit('onFilter', 'tenaga_kerja')" class="pl-1 pr-1">
      <b-card
        text-variant="white"
        class="bg-green filter history-card history-slim"
      >
        <b-card-title>Tenaga Kerja
          <span class="float-right" @click="showDetailIndikator('tenaga_kerja')" v-b-tooltip.hover title="Detail Tenaga Kerja"
          ><i class="fe fe-list"></i>
          </span>
        </b-card-title>
        <b-card-text>{{ total.tenaga_kerja ? total.tenaga_kerja : 0 }} Orang</b-card-text>
      </b-card>
    </b-col>
    <b-modal
      v-model="showDetail"
      title="Detail"
      size="lg"
      hide-footer
      no-close-on-backdrop
      no-close-on-esc
      no-enforce-focus
      centered>
      <IndikatorKeberhasilanDetail :peserta="peserta" :indikator="jenis_indikator" :is-pkt="isPkt"></IndikatorKeberhasilanDetail>
    </b-modal>
  </b-row>
</template>

<script>
import moment from 'moment'
import IndikatorKeberhasilanDetail from './IndikatorKeberhasilanDetail'

export default {
  name: 'IndikatorTotal',
  components: {
    IndikatorKeberhasilanDetail
  },
  props: ['filter', 'data', 'modalAwal', 'peserta', 'isPkt'],
  data(){
    return {
      jenis_indikator: '',
      showDetail: false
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
    modalawal() {
      return this.modalAwal
    },
    total() {
      return this.data
    },
  },
  methods: {
		setFilter: function(filter) {
      this.currentFilter = filter;
    },
    showDetailIndikator(va){
      this.jenis_indikator = va
      this.showDetail = true
    }
  }
}
</script>

<style lang="scss">
.indikator-total {
  .history-card {
    .card-body {
      .card-title {
        font-size: .9rem;
        font-weight: 600;
        margin-bottom: 8px;
      }
      .card-text {
        font-size: .8rem;
      }
    }
  }
}
</style>
