<template>
  <div>
    <b-card>
      <template slot="header">
        <h3 class="card-title">Inbox Contact Us</h3>
        <div class="card-options" v-if="this.$app.user.can('Manage Content')">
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
        search-route="admin.hubungikami.search"
        delete-route="admin.hubungikami.destroy"
        action-route="admin.hubungikami.batch_action"
        :actions="actions"
        :length-change="true"
        :paging="true"
        :infos="true"
        :search="true"
        :selected.sync="selected"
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
          sort-by="created_at"
          :sort-desc="false"
        >
          <template slot="HEAD_checkbox" slot-scope=""></template>
          <template slot="checkbox" slot-scope="row">
            <b-form-checkbox :value="row.item.id" v-model="selected"></b-form-checkbox>
          </template>
          <template slot="created_at" slot-scope="row">
            {{ row.item.created_at.date | formatDate }}
          </template>
          <template slot="active" slot-scope="row">
            <c-switch
              v-if="row.item.can_edit"
              :checked="row.value"
              :disabled="$app.user.is_admin_umkm"
              @change="onActiveToggle(row.item.slug_path)"
            ></c-switch>
          </template>
          <template slot="actions" slot-scope="row">
            <b-button
              v-if="row.item.can_edit"
              size="sm"
              variant="primary"
              :to="{name:&quot;hubungikami_edit&quot;,params:{id:row.item.slug_path}}"
              v-b-tooltip.hover
              :title="$t('buttons.edit')"
              class="mr-1 text-light"
            >
              <i class="fe fe-edit"></i>
            </b-button>
            <!-- <router-link :to='{name:"hubungikami_edit",params:{id:row.item.slug_path}}' class="btn btn-success">Edit</router-link> -->
            <!-- <b-button
              v-if="row.item.can_delete"
              size="sm"
              variant="danger"
              v-b-tooltip.hover
              :title="$t('buttons.delete')"
              @click.stop="onDelete(row.item.slug_path)"
            >
              <i class="fe fe-trash"></i>
            </b-button> -->
          </template>
        </b-table>
      </b-datatables>
    </b-card>
  </div>
</template>

<script>
import table from '../mixins/table'

export default {
  name: 'HubungiKamiList',
  mixins: [table],
  data() {
    return {
      modelName: 'hubungikami',
      resourceRoute: 'hubungikami',
      fields: [
        { key: 'actions', label: this.$t('labels.actions'), class: 'nowrap' },
        {
          key: 'nama',
          label: 'Nama',
          sortable: true
        },
        {
          key: 'ponsel',
          label: 'Phone',
          class: 'text-center',
          sortable: true
        },
        {
          key: 'jenis_usaha',
          label: 'Jenis Usaha',
          sortable: true
        },
        {
          key: 'deskripsi_jenis_usaha',
          label: 'Deskripsi',
          sortable: true
        },
        {
          key: 'status',
          label: 'Status',
          sortable: true
        },
        {
          key: 'created_at',
          label: this.$t('labels.created_at'),
          class: 'text-center',
          sortable: false
        },
      ],
      actions: null
    }
  },
}
</script>
