<template>
  <div>
    <b-card>
      <template slot="header">
        <h3 class="card-title">Daftar KBLI Jenis Usaha</h3>
        <div class="card-options" v-if="this.$app.user.can('Manage Referensi')">
          <b-button
            :to="{ name: 'kblijenisusaha_create' }"
            class="btn-pill mr-1"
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
        search-route="admin.kblijenisusaha.search"
        delete-route="admin.kblijenisusaha.destroy"
        action-route="admin.kblijenisusaha.batch_action"
        :actions="actions"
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
          :empty-text="$t('labels.datatables.no_results')"
          :empty-filtered-text="$t('labels.datatables.no_matched_results')"
          :fields="fields"
          :items="dataLoadProvider"
          sort-by="created_at"
          :sort-desc="false"
        >
          <!-- <template slot="checkbox" slot-scope="row">
            <b-form-checkbox :value="row.item.id" v-model="selected"></b-form-checkbox>
          </template> -->

          <!-- <template slot="nomor" slot-scope="row">
            <span>{{ getRowNumber(row.index) }}</span>
          </template> -->

          <template slot="nama" slot-scope="row">
            <router-link
              v-if="row.item.can_edit"
              :to="{
                name: 'kblijenisusaha_edit',
                params: { id: row.item.id },
              }"
              v-text="row.value"
            ></router-link>
            <span v-else v-text="row.value"></span>
          </template>

          <template slot="kode_kategori" slot-scope="row">
            <span v-html="row.value"></span>
          </template>

          <template slot="skpd" slot-scope="row">
            <span v-html="row.value"></span>
          </template>

          <template slot="jenis_usaha" slot-scope="row">
            <span v-html="row.value"></span>
          </template>

          <template slot="rincian" slot-scope="row">
            <span v-html="row.value"></span>
          </template>

          <template slot="tingkat_resiko" slot-scope="row">
            <span v-html="row.value"></span>
          </template>

          <template slot="created_at" slot-scope="row">{{
            row.item.created_at
          }}</template>
          <template slot="updated_at" slot-scope="row">{{
            row.item.updated_at
          }}</template>

          <template slot="actions" slot-scope="row">
            <b-button
              v-if="row.item.can_edit"
              size="sm"
              variant="primary"
              :to="{
                name: 'kblijenisusaha_edit',
                params: { id: row.item.id },
              }"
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
              @click.stop="onDelete(row.item.id)"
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
  name: 'KbliList',
  mixins: [table],
  data() {
    return {
      modelName: 'jenis_usaha_kbli',
      resourceRoute: 'kblijenisusaha',
      fields: [
        { key: 'actions', label: this.$t('labels.actions'), class: 'nowrap' },
        // { key: 'checkbox' },
        //custom field value
        {
          key: 'kode_kategori',
          label: 'Kode Kategori',
          formatter: (value, key, item) => {
            return '<b>('+item.kode_kategori+')</b> ' + item.kategori + ' ' + item.kode_kbli
          },
        },

        {
          key: 'skpd',
          label: 'SKPD Pengampu',
          formatter: (value, key, item) => {
              var skpd = item.has_skpd;
              //looping
              var skpd_list = '<ul>';
              for (var i = 0; i < skpd.length; i++) {
                skpd_list += '<li>'+ skpd[i].nama_skpd + '</li>';
              }
              skpd_list += '</ul>';
              return skpd_list;
          },
        },

        {
          key: 'jenis_usaha',
          label: 'Jenis Usaha',
          sortable: false,
        },
        {
          key: 'rincian',
          label: 'Rincian',
          sortable: false,
        },
        {
          key: 'tingkat_resiko',
          label: 'Tingkat Resiko',
          sortable: false,
        },
        {
          key: 'created_at',
          label: this.$t('labels.created_at'),
          class: 'text-center',
          sortable: true,
        },
        {
          key: 'updated_at',
          label: this.$t('labels.updated_at'),
          class: 'text-center',
          sortable: true,
        },
      ],
      actions: null,
      // actions: {
      //   destroy: 'Delete selected Jenis Usaha',
      //   activate: 'Activate selected Jenis Usaha',
      //   deactivate: 'Deactivate selected Jenis Usaha'
      // }
    }
  },
}
</script>
