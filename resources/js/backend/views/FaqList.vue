<template>
  <div>
    <b-card>
      <template slot="header">
        <h3 class="card-title">Daftar FAQ</h3>
        <div class="card-options" v-if="this.$app.user.can('Manage Content')">
          <b-button :to="{name: 'faqs_create'}" class="btn-pill mr-1" variant="success" size="sm">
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
        search-route="admin.faqs.search"
        delete-route="admin.faqs.destroy"
        action-route="admin.faqs.batch_action"
        :actions="actions"
        :length-change="false"
        :paging="true"
        :infos="false"
        :search="false"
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
          sort-by="urutan"
          :sort-desc="false"
        >
          <template slot="HEAD_checkbox" slot-scope="data"></template>
          <template slot="checkbox" slot-scope="row">
            <b-form-checkbox :value="row.item.id" v-model="selected"></b-form-checkbox>
          </template>
          <template slot="question" slot-scope="row">
            <router-link
              v-if="row.item.can_edit"
              :to="`/faqs/${row.item.slug_path}/edit`"
              v-text="row.value"
            ></router-link>
            <span v-else v-text="row.value"></span>
          </template>
          <template slot="active" slot-scope="row">
            <c-switch
              v-if="row.item.can_edit"
              :checked="row.value"
              @change="onActiveToggle(row.item.slug_path)"
            ></c-switch>
          </template>
          <template slot="actions" slot-scope="row">
            <b-button
              v-if="row.item.can_edit"
              size="sm"
              variant="primary"
              :to="`/faqs/${row.item.slug_path}/edit`"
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
import table from '../mixins/table'

export default {
  name: 'FaqList',
  mixins: [table],
  data() {
    return {
      modelName: 'faqs',
      resourceRoute: 'faqs',
      fields: [
        { key: 'actions', label: this.$t('labels.actions'), class: 'nowrap' },
        // { key: 'checkbox' },
        {
          key: 'question',
          label: 'Pertanyaan',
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
      //   destroy: 'Delete selected FAQs',
      //   activate: 'Activate selected FAQs',
      //   deactivate: 'Deactivate selected FAQs'
      // }
    }
  },
  // methods: {
  //   dataLoadProvider(ctx) {
  //     return this.$refs.datasource.loadData(ctx.sortBy, ctx.sortDesc)
  //   },
  //   onContextChanged() {
  //     return this.$refs.datatable.refresh()
  //   },
  //   onDelete(id) {
  //     this.$refs.datasource.deleteRow({ faq: id })
  //   },
  //   onActiveToggle(id) {
  //     this.$http
  //       .post(this.$app.route('admin.faqs.active', { faq: id }))
  //       .catch(error => {
  //         this.$app.error(error)
  //       })
  //   }
  // }
}
</script>
