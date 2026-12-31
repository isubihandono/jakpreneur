<template>
  <div>
    <b-card>
      <template slot="header">
        <h3 class="card-title">Daftar Laporan Keuangan</h3>
        <div class="card-options">
          <b-button
            :to="{name: 'laporan_keuangan_create', params: {pks: pks}}"
            variant="success"
            class="mr-1"
            pill
            size="sm"
            v-b-tooltip.hover
            title="Tambah Laporan Keuangan"
          >
            <i class="fe fe-plus-circle"></i>
          </b-button>
          <b-button
            variant="success"
            class="mr-1"
            pill
            size="sm"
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
        search-route="admin.laporan-keuangan.search"
        delete-route="admin.laporan-keuangan.destroy"
        action-route="admin.laporan-keuangan.batch_action"
        :args-route="{pks: pks}"
        :actions="actions"
        :length-change="true"
        :paging="true"
        :infos="false"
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
          <template slot="no" slot-scope="row">
            <span>{{ getRowNumber(row.index) }}</span>
          </template>
          <template slot="periode" slot-scope="row">
            <span>{{ row.item.bulan }}-{{ row.item.tahun }}</span>
          </template>
          <template slot="nilai_aset" slot-scope="row">
            <span>{{ row.value | currency }}</span>
          </template>
          <template slot="nilai_kewajiban" slot-scope="row">
            <span>{{ row.value | currency }}</span>
          </template>
          <template slot="nilai_modal" slot-scope="row">
            <span>{{ row.value | currency }}</span>
          </template>
          <template slot="saldo_laba_total" slot-scope="row">
            <span>{{ row.value | currency }}</span>
          </template>
          <template slot="created_at" slot-scope="row">{{ row.item.created_at }}</template>
          <template slot="actions" slot-scope="row">
            <b-button
              v-if="row.item.can_edit"
              variant="primary"
              size="sm"
              :to="{name: 'laporan_keuangan_edit', params: {id: row.item.slug_path}}"
              v-b-tooltip.hover
              :title="$t('buttons.edit')"
              class="text-uppercase mr-1 shadow"
            >
              <i class="fe fe-edit"></i> Ubah
            </b-button>
            <b-button
              v-if="row.item.can_delete"
              size="sm"
              variant="danger"
              class="text-uppercase shadow"
              v-b-tooltip.hover
              :title="$t('buttons.delete')"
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

export default {
  name: 'LaporanKeuanganList',
  mixins: [table],
  props: {
    pks: {
      //peserta kelompok sasaran id in format slug_path
      type: String,
      default: null
    }
  },
  data() {
    return {
      modelName: 'laporan_keuangan',
      resourceRoute: 'laporan-keuangan',
      fields: [
        { key: 'actions', label: this.$t('labels.actions'), class: 'nowrap' },
        // { key: 'checkbox' },
        { key: 'no', label: '#', class: 'text-right' },
        {
          key: 'periode',
          label: 'Periode',
          class: 'text-center',
          sortable: true
        },
        {
          key: 'nilai_aset',
          label: 'Aset',
          class: 'text-right',
          sortable: true
        },
        {
          key: 'nilai_kewajiban',
          label: 'Kewajiban',
          class: 'text-right',
          sortable: true
        },
        {
          key: 'nilai_modal',
          label: 'Modal',
          class: 'text-right',
          sortable: true
        },
        {
          key: 'saldo_laba_total',
          label: 'Saldo Laba',
          class: 'text-right',
          sortable: true
        },
        {
          key: 'created_at',
          label: 'Tanggal Input',
          class: 'text-center',
          sortable: true
        }
      ],
      actions: null
      // actions: {
      //   destroy: 'Hapus Data'
      // }
    }
  }
}
</script>

<style scoped>
.card .card {
  box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
  -webkit-box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
  margin: 0;
}

.card .card .card-body {
  padding: 0.75rem 0.75rem;
}
</style>
