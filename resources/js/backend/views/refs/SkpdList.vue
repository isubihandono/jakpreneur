<template>
  <div>
    <b-card>
      <template slot="header">
        <h3 class="card-title">Daftar SKPD/Unit Organisasi Pemprov DKI Jakarta</h3>
        <div class="card-options" v-if="this.$app.user.can('Manage Referensi')">
          <!-- <b-button
            to="/skpd/create"
            variant="success"
            class="btn-pill mr-1"
            size="sm"
            v-b-tooltip.hover
            title="Tambah SKPD"
          >
            <i class="fe fe-plus-circle"></i>
          </b-button>-->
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
        search-route="admin.skpd.search"
        delete-route="admin.skpd.destroy"
        action-route="admin.skpd.batch_action"
        :length-change="true"
        :paging="true"
        :infos="false"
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
          :empty-text="$t('labels.datatables.no_results')"
          :empty-filtered-text="$t('labels.datatables.no_matched_results')"
          :fields="fields"
          :items="dataLoadProvider"
          sort-by="created_at"
          :sort-desc="true"
          v-model="showedItems"
        >
          <template slot="HEAD_checkbox" slot-scope="data">
            <b-form-checkbox :value="true" @click.native.stop @change="checkedAll($event)"></b-form-checkbox>
          </template>
          <template slot="checkbox" slot-scope="row">
            <b-form-checkbox class="selector" :value="row.item.id" v-model="selected"></b-form-checkbox>
          </template>
          <template slot="nomor" slot-scope="row">
            <span>{{ getRowNumber(row.index) }}</span>
          </template>
          <template slot="nama" slot-scope="row">
            <router-link
              v-if="row.item.can_edit"
              :to="{name: 'skpd_edit', params: {id: row.item.slug_path}}"
              v-text="row.value"
            ></router-link>
            <span v-else v-text="row.value"></span>
          </template>
          <template slot="jenis" slot-scope="row">
            <b-badge v-if="row.item.is_skpd">SKPD</b-badge>
            <b-badge v-if="row.item.is_ukpd">UKPD</b-badge>
            <b-badge v-if="row.item.is_uke">UKE</b-badge>
          </template>
          <template slot="description" slot-scope="row">
            <p v-html="row.item.description"></p>
          </template>
          <template slot="program" slot-scope="row">
            <p v-html="row.item.program"></p>
          </template>
          <template slot="active" slot-scope="row">
            <c-switch :checked="row.value" @change="onActiveToggle(row.item.slug_path)"></c-switch>
          </template>
          <template slot="created_at" slot-scope="row">{{ row.item.created_at }}</template>
          <template slot="actions" slot-scope="row">
            <b-button
              v-if="row.item.can_edit"
              size="sm"
              variant="primary"
              :to="{name: 'skpd_edit', params: {id: row.item.slug_path}}"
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
import table from '../../mixins/table'

export default {
  name: 'SkpdList',
  mixins: [table],
  data() {
    return {
      modelName: 'skpd',
      resourceRoute: 'skpd',
      fields: [
        // { key: 'actions', label: this.$t('labels.actions'), class: 'nowrap' },
        { key: 'nomor', label: '#' },
        {
          key: 'kode',
          label: 'Kode Unit',
          sortable: true
        },
        {
          key: 'nama',
          label: 'Nama Unit Organisasi',
          sortable: true
        },
        {
          key: 'akronim',
          label: 'Akronim',
          sortable: true
        },
        {
          key: 'jenis',
          label: 'Jenis',
          class: 'text-center',
          sortable: true
        },
        {
          key: 'alamat',
          label: 'Alamat',
          sortable: true
        },
        {
          key: 'description',
          label: 'Deskripsi',
          sortable: true
        },
        {
          key: 'program',
          label: 'Program',
          sortable: true
        },
        // {
        //   key: 'nama_wilayah',
        //   label: 'Wilayah',
        //   sortable: true
        // },
        // {
        //   key: 'nama_bidang',
        //   label: 'Bidang',
        //   sortable: true
        // },
        // {
        //   key: 'nama_komisi',
        //   label: 'Komisi',
        //   sortable: true
        // },
        {
          key: 'tahun_aktif',
          label: 'Tahun Aktif',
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
          label: 'Tanggal Ditambahkan',
          class: 'text-center',
          sortable: true
        }
      ],
      actions: null
      // actions: {
      //   destroy: 'Delete selected SKPD',
      //   activate: 'Activate selected SKPD',
      //   deactivate: 'Deactivate selected SKPD'
      // }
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

.card .card .card-body {
  padding: 0.75rem 0.75rem;
}
</style>
