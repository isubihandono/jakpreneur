<template>
  <div>
    <b-card>
      <template slot="header">
        <h3 class="card-title">Daftar Kelompok Sasaran</h3>
        <div class="card-options" v-if="this.$app.user.can('Manage Referensi')">
          <b-button
            :to="{name: 'kelompok_sasaran_create'}"
            class="btn-pill"
            variant="success"
            size="sm"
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
        search-route="admin.kelompok-sasaran.search"
        delete-route="admin.kelompok-sasaran.destroy"
        action-route="admin.kelompok-sasaran.batch_action"
        :length-change="false"
        :paging="true"
        :infos="false"
        :search="false"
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
          sort-by="created_at"
          :sort-desc="false"
        >
          <template slot="HEAD_checkbox" slot-scope="data">
            <b-form-checkbox :value="true" @click.native.stop @change="checkedAll($event)"></b-form-checkbox>
          </template>
          <template slot="checkbox" slot-scope="row">
            <b-form-checkbox :value="row.item.id" v-model="selected"></b-form-checkbox>
          </template>
          <template slot="nomor" slot-scope="row">
            <span>{{ getRowNumber(row.index) }}</span>
          </template>
          <template slot="verifikator" slot-scope="row">
            <span class="text-uppercase">{{ row.value }}</span>
          </template>
          <template slot="nama" slot-scope="row">
            <router-link
              v-if="row.item.can_edit"
              :to="{name: 'kelompok_sasaran_edit', params: {id: row.item.slug_path}}"
              v-text="row.value"
            ></router-link>
            <span v-else v-text="row.value"></span>
          </template>
          <template slot="tahapans" slot-scope="row">
            <b-list-group>
              <b-list-group-item v-for="item in row.value" :key="item.id">
                <b-badge variant="primary" pill>{{ item.urutan }}</b-badge>
                {{ item.nama }}
                <b-badge variant="light" pill>{{ item.aktifitas }} aktifitas</b-badge>
              </b-list-group-item>
            </b-list-group>
          </template>
          <template slot="dokumen" slot-scope="row">
            <ol v-if="row.value !== null">
              <li v-for="item in row.value.ceklis" :key="item.id">
                {{ item.nama_dokumen }}
              </li>
            </ol>
          </template>
          <template slot="active" slot-scope="row">
            <c-switch
              v-if="row.item.can_edit"
              :checked="row.value"
              @change="onActiveToggle(row.item.slug_path)"
            ></c-switch>
          </template>
          <template slot="created_at" slot-scope="row">{{ row.item.created_at }}</template>
          <template slot="actions" slot-scope="row">
            <b-button
              v-if="row.item.can_edit"
              size="sm"
              variant="primary"
              :to="{name: 'kelompok_sasaran_edit', params: {id: row.item.slug_path}}"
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
  name: 'KelompokSasaranList',
  mixins: [table],
  data() {
    return {
      modelName: 'kelompok_sasaran',
      resourceRoute: 'kelompok-sasaran',
      fields: [
        { key: 'actions', label: this.$t('labels.actions'), class: 'nowrap' },
        // { key: 'checkbox' },
        { key: 'nomor', label: '#' },
        {
          key: 'nama',
          label: 'Kelompok Sasaran',
          sortable: true
        },
        {
          key: 'tahapans',
          label: 'Tahapan',
          sortable: false
        },
        {
          key: 'active',
          label: 'Aktif',
          class: 'text-center',
          sortable: true
        },
        {
          key: 'verifikator',
          label: 'Pemberkasan',
          class: 'text-center',
          sortable: true
        },
        {
          key: 'dokumen',
          label: 'Ceklis Dokumen',
          class: 'text-left m-0',
          sortable: true
        },
        {
          key: 'created_at',
          label: this.$t('labels.created_at'),
          class: 'text-center',
          sortable: true
        }
      ],
      actions: null
      // actions: {
      //   destroy: 'Delete selected Kelompok Sasaran',
      //   activate: 'Activate selected Kelompok Sasaran',
      //   deactivate: 'Deactivate selected Kelompok Sasaran'
      // }
    }
  }
}
</script>
