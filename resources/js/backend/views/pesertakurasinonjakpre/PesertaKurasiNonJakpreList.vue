<template>
  <div>
    <b-card>
      <template slot="header">
        <h3 class="card-title">Daftar Peserta Kurasi</h3>
        <div class="card-options" v-if="this.$app.user.can('Manage Kurasi Non Jakpre')">
          <b-button
            to="/pesertakurasinonjakpre/create"
            variant="success"
            class="btn-pill mr-1"
            size="sm"
            v-b-tooltip.hover
            title="Tambah Peserta Kurasi"
          >
            <i class="fe fe-plus-circle"></i>
          </b-button>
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
        search-route="admin.pesertakurasinonjakpre.search"
        delete-route="admin.pesertakurasinonjakpre.destroy"
        action-route="admin.pesertakurasinonjakpre.batch_action"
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
          <template slot="nomor" slot-scope="row">
            <span>{{ getRowNumber(row.index) }}</span>
          </template>
          <template slot="photo" slot-scope="row">
            <b-img :src="row.item.thumbnail_image_path" fluid></b-img>
          </template>
          <template slot="actions" slot-scope="row">
            <b-button
            v-if="row.item.status == 0"
                    size="sm"
                    variant="info"
                    @click="showDetailPeserta(row.item)"
                    v-b-tooltip.hover
                    title="Kurasi Peserta"
                    class="mr-1"
                  >
                    <i class="fe fe-box"></i>
                  </b-button>
            
          </template>
        </b-table>
      </b-datatable>
    </b-card>
    <b-modal
      size="xl"
      id="lihat-peserta"
      hide-footer
      centered
      body-class="p-0"
      v-model="showModalDetail"
      no-enforce-focus
      no-close-on-backdrop
      no-close-on-esc
    >
      <kurasi-peserta :peserta_kurasi="peserta"  @close-modal="onCloseModal"></kurasi-peserta>
    </b-modal>
  </div>
</template>

<script>
import table from '../../mixins/table'
import KurasiPeserta from '@/backend/views/pesertakurasinonjakpre/PenilaianKurasi'
export default {
  name: 'PesertaKurasiNonJakpreList',
  components: {
    KurasiPeserta
  },
  mixins: [table],
  data() {
    return {
      modelName: 'pesertakurasinonjakpre',
      resourceRoute: 'pesertakurasinonjakpre',
      showModalDetail: false,
      peserta:{},
      fields: [
        { key: 'actions', label: this.$t('labels.actions'), class: 'nowrap' },
        { key: 'nomor', label: '#' },
        {
          key: 'photo',
          label: 'Foto Produk',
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
          key: 'nama_perusahaan',
          label: 'Nama Perusahaan',
          class: 'text-center',
          sortable: true
        },
        {
          key: 'grade',
          label: 'Nilai Grade',
          class: 'text-center',
          sortable: true
        },
      ],
      actions: null
    }
  },
  methods:{
    showDetailPeserta(item) {
      this.peserta = item
      this.showModalDetail = true
    },
    onCloseModal() {
      this.showModalDetail = false
    }
  }
}
</script>
