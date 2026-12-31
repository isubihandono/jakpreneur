<template>
  <div>
    <b-card>
      <template slot="header">
        <h3 class="card-title">Daftar Ceklis Dokumen Pelatihan</h3>
        <div class="card-options" v-if="this.$app.user.can('Manage Referensi SKPD')">
          <b-button
            to="/pelatihan-dokumen/create"
            variant="success"
            class="btn-pill mr-1"
            size="sm"
            v-b-tooltip.hover
            title="Tambah Ceklis Dokumen"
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
        search-route="admin.pelatihan-dokumen.search"
        delete-route="admin.pelatihan-dokumen.destroy"
        action-route="admin.pelatihan-dokumen.batch_action"
        :actions="actions"
        :selected.sync="selected"
        :length-change="true"
        :paging="true"
        :infos="false"
        :search="true"
        :export-data="true"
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
          <template slot="nama" slot-scope="row">
            <router-link
              v-if="row.item.can_edit"
              :to="{name: 'pelatihan_dokumen_edit', params: {id: row.item.slug_path}}"
              v-text="row.value"
            ></router-link>
            <span v-else v-text="row.value"></span>
          </template>
          <template slot="ceklis" slot-scope="row">
            <div v-if="row.item.ceklis">
              <div class="item nowrap" v-for="item in row.item.ceklis" :key="item.id">
                <i class="fe fe-check"></i>
                {{ item.nama_dokumen }}
              </div>
            </div>
          </template>
          <template slot="active" slot-scope="row">
            <c-switch :checked="row.value" @change="onActiveToggle(row.item.slug_path)"></c-switch>
          </template>
          <template slot="created_at" slot-scope="row">{{ row.item.created_at }}</template>
          <template slot="actions" slot-scope="row">
            <b-button
              v-if="row.item.can_edit"
              size="sm"
              variant="primary"
              :to="{name: 'pelatihan_dokumen_edit', params: {id: row.item.slug_path}}"
              v-b-tooltip.hover
              :title="$t('buttons.edit')"
              class="mr-1"
            >
              <i class="fe fe-edit"></i>
            </b-button>
            <b-button
              v-if="row.item.can_delete"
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
import table from '../../mixins/table'

export default {
  name: 'PelatihanDokumenList',
  mixins: [table],
  data() {
    return {
      modelName: 'pelatihan_dokumen',
      resourceRoute: 'pelatihan-dokumen',
      fields: [
        { key: 'actions', label: this.$t('labels.actions'), class: 'nowrap' },
        // { key: 'checkbox' },
        { key: 'nomor', label: '#' },
        {
          key: 'nama',
          label: 'Nama Ceklis',
          sortable: true
        },
        {
          key: 'ceklis',
          label: 'Ceklis Dokumen',
          sortable: true
        },
        {
          key: 'active',
          label: 'Aktif',
          class: 'text-center',
          sortable: true
        },
        {
          key: 'created_at',
          label: 'Tanggal Ditambahkan',
          class: 'text-center',
          sortable: true
        }
      ],
      actions: null
      // actions: {
      //   destroy: 'Delete selected Ceklis Dokumen',
      //   activate: 'Activate selected Ceklis Dokumen',
      //   deactivate: 'Deactivate selected Ceklis Dokumen'
      // }
    }
  }
}
</script>
