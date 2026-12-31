<template>
    <div class="dashboard-components">
      <div class="d-flex justify-content-start align-content-center">
        <div class="dashb-icon sm text-info align-self-center">
          <fa-icon icon="sort-numeric-up"></fa-icon>
        </div>
        <div class="pl-3 align-self-center flex-grow-1">
          <div class="title">List Peserta Profil Usaha</div>
        </div>
  
      </div>
  
      <div class="gender d-flex flex-column mt-4">
        <b-datatables
        ref="datasource"
        @context-changed="onContextChanged"
        :args-route="{ filterMessage: filterMessage}"
        search-route="admin.dashboard.list_peserta_profil_usaha"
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
        @context-changed="onContextChanged"
        :empty-text="$t('labels.datatables.no_results')"
        :empty-filtered-text="$t('labels.datatables.no_matched_results')"
        :fields="fields"
        :items="dataLoadProvider"
        :export-data="true"
  
        :sort-desc="true"
        v-model="showedItems"
        >
        <template slot="nomor" slot-scope="row">
          <span>{{ getRowNumber(row.index) }}</span>
        </template>
      </b-table>
    </b-datatables>
  
  </div>
  
  
  </div>
  </template>
  
  <script>
  
  import table from '@/backend/mixins/table'
  import moment from 'moment'
  
  export default {
    name: 'EventQris',
    components: {
      modalEventQris: () =>
      import('@/backend/components/dashboard/parts/qris/ModalEventQrisDetails.vue'),
      Loading: () => import('@/backend/components/Loading.vue')
    },
    props: {
        filterMessage: {
        type: String,
        default: null
      }
    },
    mixins: [table],
    data() {
      return {
        filter_message : null,
        loading: false,
        fields: [
        { key: 'nomor', label: '#' },
        {
          key: 'nik',
          label: 'NIK',
          sortable: true,
          class: ''
        },
  
        {
          key: 'nama',
          label: 'Nama Lengkap',
          sortable: false,
          class: ''
        },
        {
          key: 'email',
          label: 'Email',
          sortable: true,
          class: ''
        },
        {
          key: 'ponsel',
          label: 'Ponsel',
          sortable: true,
          class: ''
        },
        ],
        items: []
      }
    },

    created() {
      //  alert(filter)
      this.fetchData(filter)
    },
  
    // methods: {
  
    // }
  }
  </script>
  
  <style lang="scss">
  .w-25 {
    width: 25%;
  }
  
  .centering-label {
    position: relative;
    top: -22px;
  }
  </style>
  