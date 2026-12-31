<template>
  <div>
    <b-card>
      <template slot="header">
        <h3 class="card-title">Daftar Role</h3>
        <div class="card-options" v-if="this.$app.user.can('Manage User')">
          <b-button
            to="/roles/create"
            variant="info"
            class="text-uppercase shadow mr-1"
            size="sm"
          >
            <i class="fe fe-plus-circle"></i> Tambah
          </b-button>
          <b-button
            size="sm"
            variant="success"
            class="text-uppercase bg-orange border-warning shadow"
            v-b-tooltip.hover
            title="Refresh Data"
            @click.stop="onContextChanged"
          >
            <i class="fe fe-refresh-cw"></i> Perbaharui
          </b-button>
        </div>
      </template>
      <b-datatables
        ref="datasource"
        @context-changed="onContextChanged"
        search-route="admin.roles.search"
        delete-route="admin.roles.destroy"
        :length-change="false"
        :paging="false"
        :infos="false"
        :search="false"
      >
        <b-table
          ref="datatable"
          striped
          bordered
          show-empty
          responsive
          :stacked="stacked"
          no-local-sorting
          :empty-text="$t('labels.datatables.no_results')"
          :empty-filtered-text="$t('labels.datatables.no_matched_results')"
          :fields="fields"
          :items="dataLoadProvider"
          sort-by="order"
          :sort-desc="false"
        >
          <template slot="nomor" slot-scope="row">
            <span>{{ getRowNumber(row.index) }}</span>
          </template>
          <template slot="name" slot-scope="row">
            <router-link
              v-if="row.item.can_edit"
              :to="`/roles/${row.item.slug_path}/edit`"
              v-text="row.value"
            ></router-link>
            <span v-else v-text="row.value"></span>
          </template>
          <template slot="actions" slot-scope="row">
            <b-button
              v-if="row.item.can_edit"
              size="sm"
              variant="primary"
              :to="`/roles/${row.item.slug_path}/edit`"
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
      </b-datatables>
    </b-card>
  </div>
</template>

<script>
import table from '../mixins/table'

export default {
  name: 'RoleList',
  mixins: [table],
  data() {
    return {
      stacked: false,
      fields: [
        { key: 'actions', label: this.$t('labels.actions'), class: 'nowrap' },
        { key: 'nomor', label: '#' },
        {
          key: 'name',
          label: this.$t('validation.attributes.name'),
          sortable: true
        },
        {
          key: 'order',
          label: this.$t('validation.attributes.order'),
          class: 'text-right',
          sortable: true
        },
        {
          key: 'display_name',
          label: this.$t('validation.attributes.display_name'),
          sortable: true
        },
        {
          key: 'description',
          label: this.$t('validation.attributes.description'),
          sortable: true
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
      ]
    }
  },
  // mounted() {
  //   let winsize = window.innerWidth
  //   if (winsize < 430) {
  //     this.stacked = true
  //   }
  // },
  // methods: {
  //   dataLoadProvider(ctx) {
  //     return this.$refs.datasource.loadData(ctx.sortBy, ctx.sortDesc)
  //   },
  //   onContextChanged() {
  //     return this.$refs.datatable.refresh()
  //   },
  //   onDelete(id) {
  //     this.$refs.datasource.deleteRow({ role: id })
  //   }
  // }
}
</script>
