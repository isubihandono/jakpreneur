<template>
  <div>
    <ve-loading
      :active="loading"
      :is-full-screen="false"
      spinner="spinner"
      color="#f46a46"
      size="65"
    ></ve-loading>
    <b-card>
      <template slot="header">
        <h3 class="card-title">Daftar Monitoring</h3>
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
      <b-datatables
        ref="datasource"
        @context-changed="onContextChanged"
        search-route="admin.monitoring-bantuan-usaha.search-monitoring"
        delete-route="admin.barang.destroy"
        :args-route="{ slug_path: this.$router.id }"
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
          :empty-text="$t('labels.datatables.no_results')"
          :empty-filtered-text="$t('labels.datatables.no_matched_results')"
          :fields="fields"
          :items="dataLoadProvider"
          sort-by="ref_bantuan_usaha.created_at"
          :sort-desc="true"
          v-model="showedItems"
        >
          <template slot="nik" slot-scope="row">
            <span><strong>KK :</strong> {{ row.item.kk }} </span><br />
            <span><strong>KTP :</strong> {{ row.item.nik }} </span><br />
            <span><strong>Nomor Hp :</strong> {{ row.item.ponsel }} </span
            ><br />
          </template>
          <template slot="barang" slot-scope="row">
            <span
            ><strong>Nama Barang :</strong> {{ row.item.nama_barang }} </span
            ><br />
            <span
            ><strong>Kode Barang :</strong> {{ row.item.kode_barang }} </span
            ><br />
          </template>
          <template slot="tanggal_pemberian" slot-scope="row">
            {{ row.item.tanggal_pemberian | formatDateNoTime }}
          </template>
          <template slot="foto" slot-scope="row">
            <b-img
              :src="row.item.thumbnail_image"
              style="height: 100px; width: 100px"
            ></b-img>
          </template>
          <template slot="actions" slot-scope="row">
            <b-button
              v-if="row.item.can_edit && !$app.user.is_super_admin"
              size="sm"
              variant="primary"
              v-b-tooltip.hover
              title="Lihat detail monitoring"
              class="mr-1"
            >
              <i class="fe fe-book"></i>
            </b-button>
          </template>
        </b-table>
      </b-datatables>
    </b-card>
  </div>
</template>

<script>
import table from '../../../../mixins/table'
export default {
  name: 'ListMonitoring',
  mixins: [table],
  data() {
    return {
      loading: false,
      fields: [
        { key: 'actions', label: this.$t('labels.actions'), class: 'nowrap' },
        {
          key: 'nik',
          label: 'Data Peserta',
          sortable: false,
        },
        {
          key: 'nama',
          label: 'Nama Peserta',
          sortable: true,
        },
        {
          key: 'nama_usaha',
          label: 'Nama Usaha',
          sortable: true,
        },
        {
          key: 'alamat_usaha',
          label: 'Nama Usaha',
          sortable: false,
        },
        {
          key: 'jenis_usaha',
          label: 'Jenis Usaha',
          sortable: false,
        },
        {
          key: 'jenis_peralatan',
          label: 'Jenis Peralatan',
          sortable: false,
        },
        {
          key: 'barang',
          label: 'Barang',
          sortable: false,
        },
        {
          key: 'tanggal_pemberian',
          label: 'Tanggal Pemberian',
          sortable: false,
        },
        {
          key: 'foto',
          label: 'Foto Monitoring',
          sortable: false,
        },
      ],
    }
  },
}
</script>

<style>
</style>
