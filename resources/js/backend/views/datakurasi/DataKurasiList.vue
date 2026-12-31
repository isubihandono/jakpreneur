<template>
  <div>
    <b-card>
      <template slot="header">
        <h3 class="card-title">Daftar data kurasi</h3>
        <div class="card-options"> 
          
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
        search-route="admin.datakurasi.search"
        delete-route="admin.datakurasi.destroy"
        action-route="admin.datakurasi.batch_action"
        :actions="actions"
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
          <template slot="HEAD_checkbox" slot-scope="data">
            <b-form-checkbox :value="true" @click.native.stop @change="checkedAll($event)"></b-form-checkbox>
          </template>
          <template slot="checkbox" slot-scope="row">
            <b-form-checkbox class="selector" :value="row.item.id" v-model="selected"></b-form-checkbox>
          </template>
          <template slot="nomor" slot-scope="row">
            <span>{{ getRowNumber(row.index) }}</span>
          </template>
          <template slot="photo" slot-scope="row">
            <b-img fluid :src="row.item.photo" :alt="row.item.nama"></b-img>
          </template>
          <template slot="nama" slot-scope="row">
            <router-link
              v-if="row.item.can_edit"
              :to="{name: 'data_kurasi_edit', params: {id: row.item.slug_path}}"
              v-text="row.value"
            ></router-link>
            <span v-else v-text="row.value"></span>
          </template>
          <template slot="nrk" slot-scope="row">
            <span v-text="row.value"></span>
          </template>
          <!-- <template slot="active" slot-scope="row">
            <c-switch :checked="row.value" @change="onActiveToggle(row.item.slug_path)"></c-switch>
          </template> -->
          <template slot="actions" slot-scope="row">
            <b-button
              v-if="row.item.can_view"
              size="sm"
              variant="secondary"
              :to="{name: 'datakurasi_show', params: {id: row.item.slug_path}}"
              v-b-tooltip.hover
              title="Lihat Admin Bank DKI"
              class="mr-1"
            >
              <i class="fe fe-eye"></i>
            </b-button>
            <b-button
              v-if="row.item.can_edit"
              size="sm"
              variant="primary"
              :to="{name: 'datakurasi_edit', params: {id: row.item.slug_path}}"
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
  name: 'DataKurasiList',
  mixins: [table],
  data() {
    return {
      modelName: 'datakurasi',
      resourceRoute: 'datakurasi',
      fields: [
        // { key: 'actions', label: this.$t('labels.actions'), class: 'nowrap' },
        { key: 'nomor', label: '#' },
        // {
        //   key: 'active',
        //   label: 'Aktif',
        //   class: 'text-center',
        //   sortable: true
        // },
        {
          key: 'photo',
          label: 'Foto Profil',
          class: 'text-center'
        },
        {
          key: 'nama',
          label: 'Nama Lengkap',
          sortable: true
        },
        {
          key: 'nik',
          label: 'NIK',
          sortable: true
        },
        {
          key: 'tanggal_kurasi',
          label: 'Tanggal Kurasi',
          class: 'text-center',
          sortable: true
        },
        {
          key: 'jenis_kelamin',
          label: 'Jenis Kelamin',
          class: 'text-center',
          sortable: true
        },
        {
          key: 'usia',
          label: 'Usia',
          class: 'text-center',
          sortable: true
        },
        {
          key: 'wilayah',
          label: 'Wilayah',
          class: 'text-center',
          sortable: true
        },
        {
          key: 'nama_produk',
          label: 'Nama Produk',
          class: 'text-center',
          sortable: true
        },
        {
          key: 'jenis_produk',
          label: 'Jenis Produk',
          class: 'text-center',
          sortable: true
        },
        {
          key: 'kategori_produk',
          label: 'Kategori Produk',
          class: 'text-center',
          sortable: true
        },
        {
          key: 'mulai_usaha',
          label: 'Tahun Mulai Usaha',
          class: 'text-center',
          sortable: true
        },
        {
          key: 'ponsel',
          label: 'Telepon',
          class: 'text-center',
          sortable: true
        },
        {
          key: 'instagram',
          label: 'Instagram',
          class: 'text-center',
          sortable: true
        },
        {
          key: 'penilaian',
          label: 'Penilaian',
          class: 'text-center',
          sortable: true
        },
        {
          key: 'rating',
          label: 'Rating',
          class: 'text-center',
          sortable: true
        },
        {
          key: 'catatatan',
          label: 'Catatan',
          class: 'text-center',
          sortable: true
        },
        {
          key: 'nama_reaktivasi',
          label: 'Nama Reaktivasi',
          class: 'text-center',
          sortable: true
        },
        {
          key: 'nama_komersil',
          label: 'Nama Komersil',
          class: 'text-center',
          sortable: true
        },
      ],
      actions: null
    }
  }
}
</script>
