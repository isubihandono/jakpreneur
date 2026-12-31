<template>
  <div>
    <b-card>
      <template slot="header">
        <h3 class="card-title">Daftar Peserta yang belum memiliki Pendamping</h3>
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
        search-route="admin.peserta.search_nondkinopendamping"
        delete-route="admin.peserta.destroy"
        action-route="admin.peserta.batch_action"
        :actions="actions"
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
          <template slot="photo" slot-scope="row">
            <b-img fluid :src="row.item.photo" :alt="row.item.nama"></b-img>
          </template>
          <template slot="nama" slot-scope="row">
            <span v-text="row.value"></span>
          </template>
          <template slot="nik" slot-scope="row">
            <span v-text="row.value"></span>
            <div>
              <b-badge v-b-tooltip.hover title="Warga Non DKI Jakarta" v-if="!row.item.ktp_jakarta" pill variant="info">Non DKI</b-badge>
              <b-badge v-b-tooltip.hover title="Warga DKI Jakarta" v-else pill variant="success">DKI</b-badge>
            </div>
          </template>
          <template slot="kecamatan" slot-scope="row">
            <span v-text="row.value"></span>
          </template>
          <template slot="lokasi_usaha" slot-scope="row">
            <div class="fs-nano fw-600">Kecamatan:</div>
            <div>
              {{ row.item.wilayah_pendamping ? row.item.wilayah_pendamping.kecamatan : null }}
            </div>
            <div class="fs-nano fw-600">Kabupaten:</div>
            <div>
              {{ row.item.wilayah_pendamping ? row.item.wilayah_pendamping.kabupaten : null }}
            </div>
          </template>
          <template slot="actions" slot-scope="row">
            <b-button
              v-if="row.item.can_view"
              size="sm"
              variant="secondary"
              :to="{name: 'peserta_show', params: {id: row.item.slug_path}}"
              v-b-tooltip.hover
              title="Lihat Peserta"
              class="mr-1"
            >
              <i class="fe fe-eye"></i>
            </b-button>
            <b-button
              size="sm"
              variant="primary"
              :to="{name: 'setpendamping_peserta_nondki_form', params: {id: row.item.slug_path}}"
              v-b-tooltip.hover
              title="Set Pendamping"
              class="mr-1"
            >
              <i class="fe fe-users"></i>
            </b-button>
          </template>
        </b-table>
      </b-datatables>
    </b-card>
  </div>
</template>

<script>
import table from '../mixins/table'

export default {
  name: 'SetPendampingPesertaNonDkiList',
  mixins: [table],
  data() {
    return {
      modelName: 'peserta',
      resourceRoute: 'peserta',
      fields: [
        { key: 'actions', label: this.$t('labels.actions'), class: 'nowrap' },
        // { key: 'checkbox' },
        { key: 'nomor', label: '#' },
        {
          key: 'photo',
          label: 'Foto Profil',
          class: 'text-center'
        },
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
          key: 'alamat',
          label: 'Alamat',
          class: 'text-left',
          sortable: false
        },
        {
          key: 'lokasi_usaha',
          label: 'Lokasi Usaha/Rencana Usaha',
          sortable: true
        },
        {
          key: 'ponsel',
          label: 'Telepon',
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
          key: 'kecamatan',
          label: 'Kecamatan',
          class: 'text-center',
          sortable: true
        },
      ],
      actions: null
    }
  }
}
</script>
