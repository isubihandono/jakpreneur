<template>
  <div>
    <ve-loading
      :active="loading"
      :is-full-screen="false"
      spinner="spinner"
      color="#f46a46"
      size="65"
    ></ve-loading>
    <div>
      <b-datatable
        ref="datasource"
        @context-changed="onContextChanged"
        search-route="admin.peserta-bantuan-usaha.getPesertaPelatihan"
        :args-route="{ slug_path: $route.params.id }"
        :length-change="true"
        :paging="true"
        :infos="true"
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
          :sort-desc="true"
          v-model="showedItems"
        >
          <template slot="HEAD_checkbox" slot-scope="data">
            <b-form-checkbox
              :value="true"
              v-model="selectAll"
              @click.native.stop
              @change="checkedAll($event)"
            ></b-form-checkbox>
          </template>
          <template slot="checkbox" slot-scope="row">
            <b-form-checkbox
              class="selector"
              :value="row.item"
              v-model="peserta.selected"
            ></b-form-checkbox>
          </template>
        </b-table>
      </b-datatable>
    </div>
  </div>
</template>

<script>
import table from '../../../../mixins/table'

export default {
  name: 'AddPeserta',
  mixins: [table],
  props: {
    peserta: {
      type: Object,
      default: () => {},
    },
  },
  data() {
    return {
      loading: false,
      fields: [
        { key: 'checkbox' },
        {
          key: 'nik',
          label: 'NIK',
          sortable: true,
        },
        {
          key: 'kk',
          label: 'Nomor KK',
          sortable: true,
        },
        {
          key: 'nama',
          label: 'Nama',
          sortable: true,
        },
        {
          key: 'ponsel',
          label: 'Nomor Hp',
          sortable: true,
        },
        {
          key: 'nama_usaha',
          label: 'Nama Usaha',
          sortable: true,
        },
        {
          key: 'jenis_usaha',
          label: 'Jenis Usaha',
          sortable: true,
        },
      ],
    }
  },
}
</script>

<style>
</style>vue
