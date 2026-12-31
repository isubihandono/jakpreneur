<template>
  <div>
    <ve-loading :active="loading" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading>
    <b-card>
      <template slot="header">
        <h3 class="card-title">Daftar Pelatihan Kolaborasi Peserta</h3>
        <div class="card-options">
          <b-button
            size="sm"
            variant="success"
            class="btn-pill mr-1"
            v-b-tooltip.hover
            title="Tambah Data"
            :to="{name: 'peserta_pelatihan_kolaborators_create'}"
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
        search-route="admin.pesertapltkolaborators.search"
        delete-route="admin.pesertapltkolaborators.destroy"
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
          sort-by="ref_pelatihan_kolaborator.created_at"
          :sort-desc="true"
          v-model="showedItems"
        >
          <template
            slot="nomor"
            slot-scope="row"
          >
            <span> {{ getRowNumber(row.index) }} </span>
          </template>
          <template slot="nama_pelatihan" slot-scope="row">
            <h5>
              {{ row.item.nama_pelatihan }}
            </h5>
            <small class="mt-1">Kolaborator :</small>
            <h6>
              <template v-for="penyelenggara in row.item.penyelenggara_detail">
                <b-badge pill variant="success" :key="penyelenggara.id" class="mt-1 mr-1 pl-2 pr-2">{{ penyelenggara.nama_penyelenggara }}</b-badge>
              </template>
            </h6>
          </template>
          <template
            slot="tanggal_pelatihan"
            slot-scope="row"
          >
            <span> {{ row.item.tanggal_pelatihan | formatDateNoTime }} </span>
          </template>
          <template
            slot="status_validasi"
            slot-scope="row"
          >
            <b-badge
              pill
              :variant="getStatus(row.item.status_validasi)"
              class="p-1 pl-2 pr-2"
            >{{ getStatusValidasi(row.item.status_validasi) }}</b-badge>
          </template>

          <template slot="actions" slot-scope="row">
            <b-button
              v-if="row.item.can_delete"
              :disabled="row.item.status_validasi != null"
              size="sm"
              variant="danger"
              v-b-tooltip.hover
              :title="$t('buttons.delete')"
              @click.stop="onDelete(row.item.slug_path)"
            >
              <i class="fe fe-trash"></i>
            </b-button>
          </template>
        </b-table>
      </b-datatable>
    </b-card>
  </div>
</template>

<script>
import table from '../mixins/table'

export default {
  name: 'PesertaPltKolab',
  mixins: [table],
  data(){
    return {
      loading: false,
      modelName: 'pelatihan_kolaborator',
      resourceRoute: 'pelatihan_kolaborator',
      listPath: '/pelatihan-kolaborators',
      fields: [
        { key: 'actions', label: this.$t('labels.actions'), class: 'nowrap' },
        {
          key: 'nomor', label: '#'
        },
        {
          key: 'nama_pelatihan', label: 'Nama Pelatihan', sortable: true
        },
        {
          key: 'tanggal_pelatihan', label: 'Tanggal Pelatihan', sortable: false
        },
        {
          key: 'lokasi_pelatihan', label: 'Lokasi Pelatihan', sortable: false
        },
        {
          key: 'status_validasi', label: 'Status Validasi', sortable: false
        },
      ],
      actions: null
    }
  },
  methods: {
    getStatus(item){
      if(item != null){
        if(item == 1 || 2){
          return 'success'
        }
        return 'danger'
      }
      return 'secondary'
    },
    getStatusValidasi(item) {
      if(item != null){
        if(item == 2){
          return 'Tervalidasi Oleh Kasatpel'
        } else if(item == 1){
          return 'Terverifikasi Oleh Pendamping'
        }
        return 'Ditolak'
      }
      return 'Belum Validasi'
    },
  }

}
</script>

<style lang="scss" scoped>

</style>
