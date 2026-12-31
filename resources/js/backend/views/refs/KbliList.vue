<template>
  <div>
    <b-card>
      <template slot="header">
        <h3 class="card-title">Daftar KBLI</h3>
        <div class="card-options" v-if="this.$app.user.can('Manage Referensi')">
          <b-button
            :to="{name: 'refkbli_create'}"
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
        search-route="admin.refkbli.search"
        delete-route="admin.refkbli.destroy"
        action-route="admin.refkbli.batch_action"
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
              :to="{name: 'refkbli_edit', params: {id: row.item.id}}"
              v-text="row.value"
            ></router-link>
            <span v-else v-text="row.value"></span>
          </template>

          <template slot="kategori" slot-scope="row">
            <span v-html="row.value"></span>
          </template>

          <template slot="kode" slot-scope="row">
            <span v-html="row.value"></span>
          </template>

          <template slot="digit" slot-scope="row">
            <span v-html="row.value"></span>
          </template>

          <template slot="judul" slot-scope="row">
            <span v-html="row.value"></span>
          </template>

          <template slot="deskripsi" slot-scope="row">
            <span v-html="row.value"></span>
          </template>


          <template slot="created_at" slot-scope="row">{{ row.item.created_at }}</template>
          <template slot="updated_at" slot-scope="row">{{ row.item.updated_at }}</template>

          <template slot="actions" slot-scope="row">
            <b-button
              v-if="row.item.can_edit"
              size="sm"
              variant="primary"
              :to="{name: 'refkbli_edit', params: {id: row.item.id}}"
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
      modelName: 'refkbli',
      resourceRoute: 'refkbli',
      fields: [
        { key: 'actions', label: this.$t('labels.actions'), class: 'nowrap' },
        // { key: 'checkbox' },
        { key: 'kategori', label: 'Kategori' },
        {
          key: 'kode',
          label: 'Kode',
          sortable: true
        },
        {
          key: 'digit',
          label: 'Digit',
          sortable: false
        },
        {
          key: 'judul',
          label: 'Judul',
          sortable: false
        },
        {
          key: 'deskripsi',
          label: 'Deskripsi',
          sortable: false
        },
        {
          key: 'created_at',
          label: this.$t('labels.created_at'),
          class: 'text-center',
          sortable: true
        },
        {
          key: 'updated_at',
          label: this.$t('labels.updated_at'),
          class: 'text-center',
          sortable: true
        }
      ],
      actions: null
      // actions: {
      //   destroy: 'Delete selected Jenis Usaha',
      //   activate: 'Activate selected Jenis Usaha',
      //   deactivate: 'Deactivate selected Jenis Usaha'
      // }
    }
  }
}
</script>
