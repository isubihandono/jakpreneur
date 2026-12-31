<template>
  <div>
    <b-card>
      <template slot="header">
        <h3 class="card-title">Daftar Peserta Yang Akan Dimundurkan Tahapannya</h3>
        <div class="card-options" v-if="this.$app.user.can('Manage Peserta SKPD')">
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
      <b-datatables
        ref="datasource"
        @context-changed="onContextChanged"
        search-route="admin.tahapan-mundur.peserta-all"
        action-route="admin.tahapan-mundur.store-by-peserta"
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
          sort-by="created_at"
          :sort-desc="true"
          v-model="showedItems"
        >
          <template slot="HEAD_checkbox" slot-scope="data">
            <b-form-checkbox :value="true" @click.native.stop @change="checkedAll($event)"></b-form-checkbox>
          </template>
          <template slot="checkbox" slot-scope="row">
            <b-form-checkbox class="selector" :value="row.item.id" v-model="selected"></b-form-checkbox>
          </template>
          <template slot="nomor" slot-scope="row">
            <span>{{ getRowNumber(row.index) }}</span>
          </template>
          <template slot="nik" slot-scope="row">
            <span v-text="row.value"></span>
          </template>
          <template slot="nama_pelatihan" slot-scope="row">
            {{ row.item.pelatihan ? row.item.pelatihan.pelatihan.nama : null }}
          </template>
          <template slot="pelatihan_angkatan" slot-scope="row">
            {{ row.item.pelatihan ? (row.item.pelatihan.angkatan ? row.item.pelatihan.angkatan.nama : null) : null }}
          </template>
          <!-- <template slot="tahapan_terakhir" slot-scope="row">
            <span v-text="row.item.pelatihan.tahapan.nama"></span>
          </template> -->
          <template slot="urutan_tahapan" slot-scope="row">
            <b-form-select v-model="row.value" @change="updateTahapan(row.item,$event)" :options="tks[row.item.kelompok_sasaran_id]"></b-form-select>
            <ve-loading :active="false" spinner="bar-fade-scale" duration="1.0"></ve-loading>
          </template>
        </b-table>
      </b-datatables>
    </b-card>
  </div>
</template>

<script>
import table from '../../mixins/table'
export default {
  name: 'TahapanMundurPesertaList',
  mixins: [table],
  data() {
    return {
      tks: {},  //tahapan kelompok sasaran
      modelName: 'tahapan_mundur',
      pelatihans: [],
      pelatihan_angkatans: [],
      resourceRoute: 'tahapan-mundur',
      fields: [
        { key: 'checkbox' },
        { key: 'nomor', label: '#' },
        {
          key: 'nama',
          label: 'Nama Lengkap',
          sortable: true
        },
        {
          key: 'nik',
          label: 'NIK',
          sortable: true
        },
        {
          key: 'nama_pelatihan',
          label: 'Nama Pelatihan',
          class: 'text-center',
          sortable: true
        },
        {
          key: 'pelatihan_angkatan',
          label: 'Angkatan',
          class: 'text-center',
          sortable: true
        },
        {
          key: 'kelompok_sasaran',
          label: 'Kelompok Sasaran',
          class: 'text-center',
          sortable: true
        },
        {
          key: 'tahapan_terakhir',
          label: 'Tahapan Sekarang',
          class: 'text-center',
          sortable: true
        },
      ],
      // actions: null
      actions: {
        // up: 'Naik Tahapan',
        down: 'Turun Tahapan',
      }
    }
  },
  methods: {
    updateTahapan(item,value) {
      setTimeout(function(){
        //hanya untuk contoh
      },2700)
    }
  }
}
</script>
