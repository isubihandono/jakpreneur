<template>
  <div>
    <b-card no-body>
      <template slot="header">
        <h3 class="card-title px-0">
          Daftar Perizinan Sertifikasi yang akan diselenggarakan
        </h3>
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
      <b-card-body class="p-0">
        <ve-loading
          :active="loading"
          :is-full-screen="false"
          spinner="spinner"
          color="#f46a46"
          size="65"
        ></ve-loading>
        <ve-loading :active="loadingMendaftar" :is-full-screen="false">
          <b-card bg-variant="danger" no-body>
            <b-card-body class="p-0">
              <b-progress class="m-3">
                <b-progress-bar variant="danger" :value="100" animated>
                  <span class="px-5 py-5 text-white">Sedang diproses...</span>
                </b-progress-bar>
              </b-progress>
            </b-card-body>
          </b-card>
        </ve-loading>
        <b-datatable
          ref="datasource"
          @context-changed="onContextChanged"
          search-route="admin.facility.search"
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
              <b-form-checkbox
                :value="true"
                @click.native.stop
                @change="checkedAll($event)"
              ></b-form-checkbox>
            </template>
            <template slot="checkbox" slot-scope="row">
              <b-form-checkbox
                class="selector"
                :value="row.item.id"
                v-model="selected"
              ></b-form-checkbox>
            </template>
            <template slot="nomor" slot-scope="row">
              <span>{{ getRowNumber(row.index) }}</span>
            </template>
            <template slot="nama_fasilitasi" slot-scope="row">
              <!-- {{ row.item.kegiatan_fasilitas }} -->
            </template>
            <template slot="jadwal_daftar" slot-scope="row">
              {{ row.item.jadwal_pendaftaran_mulai | formatDateNoTime }} s/d
              {{ row.item.jadwal_pendaftaran_selesai | formatDateNoTime }}
            </template>
            <template slot="jadwal_bimtek" slot-scope="row">
              {{ row.item.jadwal_bimbingan_mulai | formatDateNoTime }} s/d
              {{ row.item.jadwal_bimbingan_selesai | formatDateNoTime }}
            </template>

            <!-- <template slot="active" slot-scope="row">
              <c-switch :checked="row.value" @change="onActiveToggle(row.item.slug_path)"></c-switch>
            </template> -->
            <template slot="actions" slot-scope="row">
              <b-button
                v-if="true"
                size="sm"
                variant="info"
                :to="{
                  name: 'sertifikasi_halal_create',
                  params: {
                    id: row.item.id
                  }
                }"
                v-b-tooltip.hover
                title="Daftar"
                class="mr-1"
                style="color: white !important;"
              >
                Daftar
              </b-button>
            </template>
          </b-table>
        </b-datatable>
      </b-card-body>
    </b-card>
  </div>
</template>

<script>
import table from '../../mixins/table'

export default {
  name: 'SertifikasiAkan',
  mixins: [table],
  data() {
    return {
      modelName: 'facility',
      resourceRoute: 'facility',
      fields: [
        { key: 'nomor', label: '#' },
        // {
        //   key: 'active',
        //   label: 'Aktif',
        //   class: 'text-center',
        //   sortable: true
        // },
        {
          // photo
          key: 'nama_fasilitasi',
          label: 'Nama Fasilitasi',
          class: 'text-center'
        },
        {
          // nama
          key: 'tahun',
          label: 'Tahun',
          sortable: true
        },
        {
          key: 'banner',
          label: 'Banner',
          sortable: true
        },
        {
          // email
          key: 'deskripsi',
          label: 'Deskripsi',
          class: 'text-center',
          sortable: true
        },
        {
          // ponsel
          key: 'jadwal_daftar',
          label: 'Jadwal Pendaftaran',
          class: 'text-center',
          sortable: true
        },
        {
          // ponsel
          key: 'jadwal_bimtek',
          label: 'Jadwal Bimtek ',
          class: 'text-center',
          sortable: true
        },
        {
          // ponsel
          key: 'jumlah_peserta',
          label: 'Kuota',
          class: 'text-center',
          sortable: true
        },
        {
          // ponsel
          key: 'sisa_kuota',
          label: 'Sisa Kuota',
          class: 'text-center',
          sortable: true
        },
        { key: 'actions', label: this.$t('labels.actions'), class: 'nowrap' }
      ],
      actions: null
    }
  }
}
</script>
