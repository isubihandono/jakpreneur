<template>
  <div>
    <b-card>
      <template slot="header">
        <h3 class="card-title">Daftar Peserta Pra PKT Indikator Keberhasilan</h3>
        <div class="card-options" v-if="this.$app.user.can('Lihat Peserta Pendamping')">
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
        search-route="admin.peserta-indikator-prapkt.search"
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
          sort-by="peserta_pra_pkt.created_at"
          :sort-desc="true"
          v-model="showedItems"
        >
          <template slot="nomor" slot-scope="row">
            <span>{{ getRowNumber(row.index) }}</span>
          </template>
          <template slot="nama" slot-scope="row">
            <router-link
              v-if="row.item.can_view"
              :to="{name: 'peserta_show', params: {id: row.item.slug_path}}"
              v-text="row.value"
            ></router-link>
            <span v-else v-text="row.value"></span>
          </template>
          <template slot="kelompok_sasaran" slot-scope="row">
            <span v-text="row.value"></span>
          </template>
          <template slot="pelatihan" slot-scope="row">
            <span v-if="!isEmptyObject(row.value.pelatihan)" v-text="row.value.pelatihan.nama"></span>
          </template>
          <template slot="active" slot-scope="row">
            <c-switch :disabled="true" :checked="row.value"></c-switch>
          </template>
          <template slot="created_at" slot-scope="row">{{ row.item.created_at }}</template>
          <template slot="actions" slot-scope="row">
            <b-button
              v-if="$app.user.can('Manage Indikator Peserta')"
              size="md"
              :variant="isEmptyObject(row.item.indikator_keberhasilan) ? 'warning' : 'primary'"
              :to="{name: 'peserta_indikator_show', params: {id: row.item.slug_path, jenis: 'pra'}}"
              v-b-tooltip.hover
              title="Indikator Keberhasilan"
              class="mr-1"
            >
              <i class="fe fe-dollar-sign"></i>
            </b-button>
          </template>
        </b-table>
      </b-datatable>
    </b-card>
  </div>
</template>

<script>
import table from '../../mixins/table'

export default {
  name: 'PesertaIndikatorPra',
  mixins: [table],
  data() {
    return {
      modelName: 'peserta_pra_indikator',
      resourceRoute: 'peserta-pra-indikator',
      fields: [
        { key: 'actions', label: this.$t('labels.actions'), class: 'nowrap' },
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
          key: 'kecamatan',
          label: 'Kecamatan',
          class: 'text-left',
          sortable: true
        },
        {
          key: 'email',
          label: 'Email',
          class: 'text-center',
          sortable: true
        },
        {
          key: 'ponsel',
          label: 'Telepon',
          class: 'text-center',
          sortable: true
        },
        {
          key: 'nama_kelompok_sasaran',
          label: 'Kelompok Sasaran',
          sortable: false
        },
        {
          key: 'nama_tahapan',
          label: 'Tahapan',
          sortable: false
        },
        {
          key: 'nama_skpd',
          label: 'SKPD',
          sortable: false
        },
      ]
    }
  },
}
</script>
