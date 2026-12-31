<template>
    <!-- 13 juli 2023 -->
    <b-card>
      <template slot="header">
        <h3 class="card-title">Daftar Peserta Waiting List Sertifikasi</h3>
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
        search-route="admin.facility.show-wait-list"
        delete-route="admin.facility.destroy-peserta-waiting-list"
        :args-route="{ is_angkatan: angkatan_id }"
        :length-change="true"
        :paging="true"
        :infos="false"
        :search="true"
        :export-data="false"
        :selected.sync="selected.peserta_id"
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
          sort-by="ref_sertifikasi.created_at"
          :sort-desc="true"
          v-model="showedItems"
        >
          
          <template slot="actions" slot-scope="row">
            <!-- {{ row.item }} -->
            <b-button
              size="sm"
              variant="danger"
              v-b-tooltip.hover
              :title="$t('buttons.delete')"
              @click.stop="onDelete(row.item.id)"
            >
              <i class="fe fe-trash"></i>
            </b-button>
          </template>
          <template slot="nik" slot-scope="row">
              <small>{{ row.item.username }}</small>
            </template>
            <template slot="nama" slot-scope="row">
              <small>{{ row.item.nama_peserta }}</small>
            </template>
            <template slot="usaha" slot-scope="row">
              <template v-if="!isEmptyObject(row.item)">
                <div class="mb-2">
                  <div class="font-weight-bold small mb-0">Nama Usaha</div>
                  <small>{{
                    row.item.nama_komersil ? row.item.nama_komersil : null
                  }}</small>
                </div>
                <div class="mb-2">
                  <div class="font-weight-bold small mb-0">Alamat</div>
                  <small>{{
                    row.item.alamat_usaha ? row.item.alamat_usaha : null
                  }}</small>
                </div>
                <div class="mb-2">
                  <div class="font-weight-bold small mb-0">Jenis Usaha</div>
                  <small>{{
                    row.item.jenis_usaha ? row.item.jenis_usaha : null
                  }}</small>
                </div>
              </template>
            </template>
        </b-table>
      </b-datatables>
    </b-card>
  </template>
  
  <script>
  import table from '@/backend/mixins/table'
  
  export default {
    modelName: 'sertifikasi',
    resourceRoute: 'sertifikasi',
    mixins: [table],
    props: {
    angkatan_id: {
      type: [Number, String],
      default: null
    }
  },
    data() {
      return {
        is_angkatan: null,
        fields: [
          { key: 'actions', label: this.$t('labels.actions'), class: 'nowrap' },
          // { key: 'checkbox' },
          {
          key: 'nik',
          label: 'NIK',
          sortable: true
        },
        {
          key: 'nama',
          label: 'Nama',
          sortable: true
        },
        {
          key: 'usaha',
          label: 'Usaha',
          class: 'nowrap',
          sortable: false
        }
        ]
      }
    }
  }
  </script>
  
  <style></style>
  