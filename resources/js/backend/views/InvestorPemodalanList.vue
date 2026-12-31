<template>
  <div>
    <b-card>
      <template slot="header">
        <h3 class="card-title">Daftar Investor Pemodalan</h3>
        <div class="card-options">
          <b-button
            size="sm"
            variant="success"
            class="btn-pill mr-1"
            v-b-tooltip.hover
            title="Tambah Data"
            :to="{ name: 'investor_pemodalan_create' }"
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
        search-route="admin.investor-pemodalan.search"
        delete-route="admin.investor-pemodalan.destroy"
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
          :stacked="stacked"
          :empty-text="$t('labels.datatables.no_results')"
          :empty-filtered-text="$t('labels.datatables.no_matched_results')"
          :fields="fields"
          :items="dataLoadProvider"
          sort-by="created_at"
          :sort-desc="true"
          v-model="showedItems"
        >
          <template slot="nomor" slot-scope="row">
            <span> {{ getRowNumber(row.index) }} </span>
          </template>

          <template slot="active" slot-scope="row">
            <c-switch :checked="row.value" @change="onActiveToggle(row.item.slug_path)"></c-switch>
          </template>

          <template slot="actions" slot-scope="row">
            <b-button
              v-if="row.item.can_edit"
              size="sm"
              variant="primary"
              :to="{
                name: 'investor_pemodalan_edit',
                params: { id: row.item.slug_path }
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
  name: 'InvestorPemodalanList',

  mixins: [table],
  data() {
    return {
      model: {},
      modelName: 'investor_pemodalan',
      resourceRoute: 'investor-pemodalan',
      fields: [
        {
          key: 'actions',
          label: this.$t('labels.actions'),
          class: 'nowrap'
        },
        {
          key: 'nomor',
          label: '#'
        },
        {
          key: 'nama',
          label: 'Nama',
          sortable: true
        },
        {
          key: 'kategori',
          label: 'Kategori',
          sortable: false
        }
      ],
      actions: null
    }
  }

}
</script>

<style>

</style>
