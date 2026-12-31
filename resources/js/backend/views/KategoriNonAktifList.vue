<template>
  <div>
    <b-card>
      <template slot="header">
        <h3 class="card-title">Daftar Kategori</h3>
        <div class="card-options">
          <b-button
            size="sm"
            variant="success"
            class="btn-pill mr-1"
            v-b-tooltip.hover
            title="Tambah Data"
            :to="{ name: 'kategori_non_aktif_create' }"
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
        search-route="admin.peserta-aktif-history.index"
        delete-route="admin.peserta-aktif-history.destroy"
        action-route="admin.peserta-aktif-history.batch_action"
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

          <template slot="active" slot-scope="row" v-if="!$app.user.is_admin_bank_dki">
            <c-switch :checked="row.value" @change="onActiveToggle(row.item.slug_path)"></c-switch>
          </template>

          <template slot="actions" slot-scope="row">
            <b-button
              v-if="row.item.can_edit"
              size="sm"
              variant="primary"
              :to="{
                name: 'kategori_non_aktif_edit',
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
  name: 'KategoriNonAktifList',

  mixins: [table],
  data() {
    return {
      modelName: 'peserta_aktif_history',
      resourceRoute: 'peserta-aktif-history',
      model: {},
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
          label: 'Nama Kategori',
          sortable: true
        },
        {
          key: 'description',
          label: 'Deskripsi',
          sortable: false
        },
        {
          key: 'active',
          label: 'Aktif',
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
