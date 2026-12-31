
<template>
  <div>

    <b-card>

      <template slot="header">
        <h3 class="card-title">Pelatihan Digital List</h3>
        <div class="card-options" v-if="this.$app.user.can('Manage User')">
          <b-button :to="{name: 'pelatihan-digital-create'}" class="btn-pill mr-1" variant="success" size="sm">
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

    <b-datatables
    ref="datasource"
    @context-changed="onContextChanged"
    search-route="admin.pelatihan-digital.index"
    :length-change="true"
    :paging="true"
    :infos="true"
    :search="true"
    :export-data="true"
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
      <span>{{ getRowNumber(row.index) }}</span>
    </template>
    <template slot="pelatihan_link" slot-scope="row">
      <b-link
      :href="row.value"
      :target="_blank"
      >
        {{ row.value }}
      </b-link>
    </template>
    <template slot="created_at" slot-scope="row">{{ row.item.created_at }}</template>
  </b-table>
</b-datatables>
</b-card>
</div>
</template>

<script>
import table from '../../mixins/table'
import moment from 'moment'

export default {

  name: 'MainPelatihanDigital',
  components: {
    Stat: () => import('@/backend/components/dashboard/parts/Stat.vue'),
    Loading: () => import('@/backend/components/Loading.vue'),
  },
  mixins: [table],
  data() {
    return {
      modelName: 'pelatihan_digital',
      resourceRoute: 'pelatihan-digital',
      dataCounting : [],
      filtersMonth : null,
      fields: [
      { key: 'nomor', label: '#' },
      {
        key: 'pelatihan_link',
        label: 'URL',
        class: 'text-center'
      },
      {
        key: 'nama_pelatihan',
        label: 'NAMA PELATIHAN',
        class: 'text-center'
      },
      {
        key: 'tanggal_mulai_pendaftaran',
        label: 'Tanggal Pendaftaran',
        sortable: true
      },
      {
        key: 'tanggal_selesai_pendaftaran',
        label: 'Tanggal Selesai',
        sortable: true
      },
      {
        key: 'penanggung_jawab',
        label: 'Penanggung Jawab',
        sortable: true
      },
      {
        key: 'created_at',
        label: 'Crated At',
        class: 'text-center',
        sortable: true
      },
      ],
      args: {}
    }
  },
  watch: {

  },
  created() {

  },
  methods: {
    clickUrl (link){
      router.go(link)
    }
  }


}
</script>
