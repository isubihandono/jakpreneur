<template>
  <div>
    <b-card>
      <template slot="header">
        <h3 class="card-title">Daftar Pengajuan Penggantian Kelompok Sasaran</h3>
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
        search-route="admin.ganti-sasaran.search"
        delete-route="admin.ganti-sasaran.destroy"
        action-route="admin.ganti-sasaran.batch_action"
        :length-change="true"
        :paging="true"
        :infos="false"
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
          <template slot="photo" slot-scope="row">
            <b-img fluid :src="row.item.peserta.photo" :alt="row.item.peserta.nama"></b-img>
          </template>
          <template slot="peserta" slot-scope="row">
            <b-btn v-b-toggle="'peserta'+row.item.id" variant="secondary">{{ row.value.nama }} <i class="fe fe-chevrons-down"></i></b-btn>
            <b-collapse :id="'peserta'+row.item.id" class="mt-2">
              <b-card>
                <p>NIK: {{ row.value.nik }}</p>
                <p>{{ row.value.email }}</p>
                <p>HP: {{ row.value.ponsel }}</p>
              </b-card>
            </b-collapse>
          </template>
          <template slot="lama" slot-scope="row">
            <strong v-text="row.value.nama"></strong>
          </template>
          <template slot="baru" slot-scope="row">
            <strong v-text="row.value.nama"></strong>
          </template>
          <template slot="status" slot-scope="row">
            <b-badge :variant="statusVariant(row.value)">{{ statusLabel(row.value) }}</b-badge>
          </template>
          <template slot="created_at" slot-scope="row">{{ row.item.created_at }}</template>
          <template slot="actions" slot-scope="row">
            <b-button
              v-if="isAllowEdit(row.item)"
              size="sm"
              variant="primary"
              :to="{name: 'ganti_kelompok_sasaran_edit', params: {id: row.item.slug_path}}"
              v-b-tooltip.hover.top="'Validasi Pengajuan Penggantian Kelompok Sasaran'"
              class="shadow mr-1"
            >
              <i class="fe fe-refresh-cw"></i> Proses
            </b-button>
            <b-button
              v-if="row.item.can_delete"
              size="sm"
              variant="danger"
              v-b-tooltip.top
              title="Hapus"
              @click.stop="onDelete(row.item.slug_path)"
            >
              <i class="fe fe-trash"></i> Hapus
            </b-button>
          </template>
        </b-table>
      </b-datatable>
    </b-card>
  </div>
</template>

<script>
import table from '../../mixins/table'
import { getStatusVariant, getStatusLabel } from '../../reference/status'
export default {
  name: 'GantiKelompokSasaranList',
  mixins: [table],
  data() {
    return {
      modelName: 'model',
      resourceRoute: 'ganti-sasaran',
      fields: [
        { key: 'actions', label: this.$t('labels.actions'), class: 'nowrap' },
        { key: 'nomor', label: '#' },
        {
          key: 'status',
          label: 'Status',
          class: 'text-center',
          sortable: true
        },
        {
          key: 'photo',
          label: 'Foto Profil',
          class: 'text-center'
        },
        {
          key: 'peserta',
          label: 'Nama Peserta',
          sortable: true
        },
        {
          key: 'lama',
          label: 'Kelompok Sasaran Saat Ini',
          class: 'text-center',
          sortable: true
        },
        {
          key: 'baru',
          label: 'Kelompok Sasaran Diajukan Diganti',
          class: 'text-center',
          sortable: true
        },
        {
          key: 'created_at',
          label: 'Tanggal Pengajuan',
          class: 'text-center',
          sortable: true
        }
      ],
      actions: null
      // actions: {
      //   // destroy: 'Delete selected Pendamping',
      //   activate: 'Activate selected Pendamping',
      //   deactivate: 'Deactivate selected Pendamping'
      // }
    }
  },
  methods: {
    statusVariant(val) {
     return getStatusVariant(val) 
    },
    statusLabel(val) {
      return getStatusLabel(val)
    },
    isAllowEdit(item) {
      if (this.$app.user.is_kasatpel && item.can_verify) return true
      if (this.$app.user.is_peserta && item.can_edit) return true
      return false;
    }
  },

}
</script>
