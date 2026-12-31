<template>
  <div>
    <b-card>
      <template slot="header">
        <h3 class="card-title">Peserta Detail</h3>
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
        search-route="admin.rekrutmen-seleksi.search-peserta-detail"
        :args-route="{param: param, tahun: tahun, jenis: jenis}"
        :length-change="true"
        :paging="true"
        :infos="true"
        :search="true"
        :export-data="true"
        :selected.sync="selected"
      >
        <b-table
          ref="datatable"
          striped
          bordered
          show-empty
          responsive
          no-local-sorting
          :empty-text="$t('labels.datatables.no_results')"
          :empty-filtered-text="$t('labels.datatables.no_matched_results')"
          :fields="fields"
          :items="dataLoadProvider"
          sort-by="created_at"
          :sort-desc="false"
        >
          <template slot="checkbox" slot-scope="row">
            <b-form-checkbox :value="row.item.id" v-model="selected"></b-form-checkbox>
          </template>
          <template slot="nomor" slot-scope="row">
            <span>{{ getRowNumber(row.index) }}</span>
          </template>
          <template slot="nama" slot-scope="row">
            <span>{{ row.item.partisipan.nama }}</span>
          </template>
          <template slot="email" slot-scope="row">
            <span>{{ row.item.partisipan.email }}</span>
          </template>
          <template slot="telepon" slot-scope="row">
            <span>{{ row.item.partisipan.ponsel }}</span>
          </template>
          <template slot="seleksi_nama" slot-scope="row">
            <span>{{ row.item.seleksi.nama }}</span>
          </template>
          <template slot="seleksi_skpd" slot-scope="row">
            <span>{{ row.item.seleksi.nama_skpd }}</span>
          </template>
          <template slot="tahapan" slot-scope="row">
            <span>{{ row.item.tahapan.nama }}</span>
          </template>
          <template slot="tanggal_daftar" slot-scope="row">
            <span>{{ row.item.created_at | formatDateFull }}</span>
          </template>
        </b-table>
      </b-datatable>
    </b-card>
  </div>
</template>

<script>
import table from '../../mixins/table'

export default {
  name: 'PesertaSeleksi',
  mixins: [table],
  props: ['param','tahun','jenis'],
  data() {
    return {
      selected: [],
      fields: [
        { key: 'nomor', label: '#' },
        { key: 'nik', label: 'NIK' },
        { key: 'nama', label: 'Nama Lengkap' },
        { key: 'email', label: 'Email' },
        { key: 'telepon', label: 'Telepon' },
        { key: 'seleksi_nama', label: 'Seleksi' },
        { key: 'seleksi_skpd', label: 'SKPD' },
        { key: 'tanggal_daftar', label: 'Tanggal Daftar' },
        { key: 'tahapan', label: 'Tahapan' },
      ]
    }
  }
}
</script>

<style>

</style>
