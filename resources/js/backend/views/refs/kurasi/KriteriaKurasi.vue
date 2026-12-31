<template>
  <div>
    <ve-loading :active="loading" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading>
    <b-card>
      <template slot="header">
        <h3 class="card-title">Daftar Kriteria Kurasi</h3>
        <div class="card-options">
          <b-button
            v-if="$app.user.can('Manage Referensi')"
            :to="{name: 'kriteria-kurasi-create'}"
            variant="success"
            class="btn-pill mr-1"
            size="sm"
            v-b-tooltip.hover
            title="Tambah Kriteria"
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
      <b-datatables
        ref="datasource"
        @context-changed="onContextChanged"
        search-route="admin.kriteria-kurasi.search"
        delete-route="admin.kriteria-kurasi.destroy"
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
          <template slot="HEAD_checkbox" slot-scope>
            <b-form-checkbox :value="true" @click.native.stop @change="checkedAll($event)"></b-form-checkbox>
          </template>
          <template slot="checkbox" slot-scope="row">
            <b-form-checkbox class="selector" :value="row.item.id" v-model="selected"></b-form-checkbox>
          </template>
          <template slot="nomor" slot-scope="row">
            <span>{{ getRowNumber(row.index) }}</span>
          </template>
          <template slot="icon" slot-scope="{ item }">
            <b-img :src="item.icon" width="125px"></b-img>
          </template>
          <template slot="actions" slot-scope="{ item }">
            <b-button
              size="sm"
              variant="success"
              :to="{name:'kriteria-kurasi-edit', params:{id:item.slug_path}}"
              v-b-tooltip.hover
              title="Ubah Kriteria"
              class="mr-1"
            >
              <i class="fe fe-edit"></i>
            </b-button>
            <b-button
              size="sm"
              variant="info"
              @click="showDetail(item)"
              v-b-tooltip.hover
              title="Detail Kriteria"
              class="mr-1"
            >
              <i class="fe fe-list"></i>
            </b-button>
          </template>
        </b-table>
      </b-datatables>
    </b-card>

    <b-modal
      size="lg"
      id="modal-kriteria-details"
      title="Lihat Kriteria Kurasi"
      hide-footer
      no-enforce-focus
      centered
      v-if="modal.show"
      v-model="modal.show"
    >
      <template v-if="modal.selected">
        <b-row class="align-items-center p-2">
          <b-col lg="6">
            <div class="fs-nano fw-600 mb-0">
              Nama Kriteria
            </div>
            <div>{{ modal.selected.nama }}</div>
          </b-col>
          <b-col lg="6" class="text-right">
            <div class="p-0">
              <b-img :src="modal.selected.icon" width="60px"></b-img>
            </div>
          </b-col>
        </b-row>
        <hr>
        <div class="h4">Detail Kriteria</div>
        <template v-for="(item, key) in modal.selected.details">
          <div class="item" :key="key">
            <div class="d-flex">
              <div class="w-5 nowrap">{{ key+1 }}.</div>
              <div class="item">
                {{ item.nama }}
              </div>
            </div>
          </div>
        </template>
      </template>
    </b-modal>
  </div>
</template>

<script>
import table from '@/backend/mixins/table'
import _ from 'lodash'

export default {
  name: 'KriteriaKurasi',
  mixins: [table],
  data() {
    return {
      loading: false,
      modelName: 'kurasi',
      resourceRoute: 'kurasi',
      fields: [
        { key: 'actions', label: this.$t('labels.actions'), class: 'nowrap w-2' },
        { key: 'nomor', label: '#' },
        {
          key: 'nama',
          label: 'Nama Kriteria',
          sortable: true
        },
        {
          key: 'icon',
          label: 'Icon',
          sortable: true
        },
        {
          key: 'jumlah_kriteria',
          label: 'Jumlah Kriteria',
          sortable: true
        },
        {
          key: 'kategori',
          label: 'Kategori',
          sortable: false
        },
      ],
      actions: null,
      modal: {
        show: false,
        selected: []
      }
    }
  },
  methods: {
    showDetail(item) {
      this.modal.show = true
      this.modal.selected = item
    }
  }
}
</script>

<style scoped>
  .card .card {
    box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
    -webkit-box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
    margin: 0;
  }

  .card .card .card-body{
    padding: 0.75rem 0.75rem;
  }
  .b-radius {
    border-radius: 1rem;
  }
  .btn, .btn:hover {
    color: white !important;
  }
  .people-label {
    font-size: .7rem;
    font-weight: bold;
  }
  .skpd-small {
    font-size: .66rem;
  }
</style>
<style lang="scss">
  .collapse-pendamping {
    .list-group-item {
      padding: .4rem .5rem;
    }
  }
  .w-2 {
    width: 2% !important;
  }
</style>
