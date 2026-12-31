<template>
  <div>
    <ve-loading :active="loading" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading>
    <b-card>
      <template slot="header">
        <h3 class="card-title">Validasi Indikator Keberhasilan (2018)</h3>
        <div class="card-options">
          <b-button
            size="sm"
            variant="success"
            class="btn-pill"
            v-b-tooltip.hover
            title="Refresh Data"
            @click.stop="onContextChanged"
          >
            <i class="fe fe-refresh-cw"></i>
          </b-button>
        </div>
      </template>
      <b-datatable
        ref="datasource"
        @context-changed="onContextChanged"
        search-route="admin.validasi-indikator.list-pra"
        :args-route="{is_pkt: false}"
        :actions="actions"
        :length-change="true"
        :paging="true"
        :infos="true"
        :search="true"
        :export-data="false"
        :selected.sync="selected"
      >
        <b-table
          ref="datatable"
          striped
          bordered
          show-empty
          responsive
          no-local-sorting
          :stacked="stacked"
          :empty-text="$t('labels.datatables.no_results')"
          :empty-filtered-text="$t('labels.datatables.no_matched_results')"
          :fields="fields"
          :items="dataLoadProvider"
          :sort-desc="true"
          v-model="showedItems"
        >
          <template slot="nomor" slot-scope="row">
            <span>{{ getRowNumber(row.index) }}</span>
          </template>
          <template slot="tanggal_input" slot-scope="row">
            {{ row.item.tanggal_input | formatDateFull }}
          </template>
          <template slot="is_validated" slot-scope="row">
            <b-badge
              pill
              :variant="getStatus(row.item.is_validated)"
              class="p-1 pl-2 pr-2"
            >
              {{ getStatusValidasi(row.item.is_validated) }}
            </b-badge>
          </template>
          <template slot="validated_by" slot-scope="row">
            {{ row.item.validated_by ? row.item.validated_by.nama+' ('+row.item.validated_by.user+')' : '-' }}
          </template>
          <template slot="actions" slot-scope="row">
            <b-button
              v-if="$app.user.can('Manage Indikator Kasatpel')"
              size="sm"
              :variant="getStatus(row.item.not_validate, row.item.validated, row.item.rejected)"
              :to="{name: 'confirm_validasi_indikator', params: {id: row.item.slug_peserta, pkt: 0}}"
              v-b-tooltip.hover
              title="Validasi"
              class="mr-1"
            >
              <i class="fe fe-check-circle"></i> Validasi
            </b-button>
          </template>
        </b-table>
      </b-datatable>
    </b-card>
    <!-- <b-modal
      v-model="showConfirm"
      title="Indikator"
      size="xl"
      hide-footer
      no-close-on-backdrop
      no-close-on-esc
      no-enforce-focus
      centered>
      <ConfirmValidasiIndikator :model="selectedPeserta"></ConfirmValidasiIndikator>
    </b-modal> -->
  </div>
</template>

<script>
import table from '../../mixins/table'
import ConfirmValidasiIndikator from './ConfirmValidasiIndikator.vue'

export default {
  name: 'ValidasiIndikator',
  components: {ConfirmValidasiIndikator},
  mixins: [table],
  data(){
    return {
      loading: false,
      is_validated: '',
      showConfirm: false,
      selectedPeserta: '',
      fields: [
        { key: 'actions', label: this.$t('labels.actions'), class: 'nowrap' },
        { key: 'nomor', label: '#' },
        {
          key: 'nik',
          label: 'NIK',
          sortable: true
        },
        {
          key: 'nama',
          label: 'Nama Peserta',
          sortable: true
        },
        {
          key: 'email',
          label: 'Email',
          sortable: false
        },
        {
          key: 'kecamatan',
          label: 'Kecamatan',
          sortable: false
        },
        {
          key: 'ponsel',
          label: 'No. HP',
          sortable: false
        },
        {
          key: 'pelatihan',
          label: 'Pelatihan',
          sortable: false
        },
        {
          key: 'not_validate',
          label: 'Belum',
          sortable: false
        },
        {
          key: 'validated',
          label: 'Diterima',
          sortable: false
        },
        {
          key: 'rejected',
          label: 'Ditolak',
          sortable: false
        },
      ],
      actions: null
    }
  },
  methods: {
    validatePeserta(item){
      this.selectedPeserta = item
      this.showConfirm = true
    },
    getStatusValidasi(item){
      if(item != null){
        if(item == 1){
          return 'Tervalidasi'
        }
        return 'Ditolak'
      }
      return 'Belum Validasi'
    },
    getStatus(notyet, done, reject){
      if(notyet == 0 && reject == 0) {
        return 'success'
      }
      else if(notyet == 0 && done == 0) {
        return 'danger'
      }
      return 'warning'
    }
  }

}
</script>

<style>
</style>
