<template>
  <div>
    <b-card>
      <template slot="header">
        <h3 class="card-title">Daftar Aktifitas Pemasaran</h3>
        <div class="card-options">
          <b-button
            variant="success"
            class="mr-1"
            pill
            size="sm"
            v-b-tooltip.hover
            title="Tambah Produk"
            :to="{name: 'pemasaran_usaha_create', params: { pks: pks }}"
          >
            <i class="fe fe-plus-circle"></i>
          </b-button>
          <b-button
            variant="success"
            pill
            size="sm"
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
        search-route="admin.pemasaran-usaha.search"
        delete-route="admin.pemasaran-usaha.destroy"
        action-route="admin.pemasaran-usaha.batch_action"
        :args-route="{pks: pks}"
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
          <template slot="HEAD_checkbox" slot-scope="data">
            <b-form-checkbox
              :value="true"
              v-model="selectAll"
              @click.native.stop
              @change="checkedAll($event)"
            ></b-form-checkbox>
          </template>
          <template slot="checkbox" slot-scope="row">
            <b-form-checkbox class="selector" :value="row.item.id" v-model="selected"></b-form-checkbox>
          </template>
          <template slot="nomor" slot-scope="row">
            <span>{{ getRowNumber(row.index) }}</span>
          </template>
          <template slot="nama" slot-scope="row">
            <span v-text="row.value"></span>
          </template>
          <template slot="harga" slot-scope="row">
            <span>Rp {{ row.item.harga_min | numeral('0,0.') }} s/d Rp {{ row.item.harga_max | numeral('0,0.') }}</span>
          </template>
          <template slot="gambar" slot-scope="row">
            <!-- <img v-for="(img,idx) in row.item.gambar" :key="idx" v-lazy="img.thumbnail_url" class="img-fluid" @click="openGallery(row.item.id,idx)"> -->
            <lightbox
              v-if="row.item.gambar.length > 0"
              :images="getGambarSlide(row.item.gambar)"
              :thumbnail="row.value[0].thumbnail_url"
              :ref="'lightbox'+row.item.id"
              :show-caption="false"
              :show-light-box="false"
            ></lightbox>
          </template>
          <template slot="created_at" slot-scope="row">{{ row.item.created_at }}</template>
          <template slot="actions" slot-scope="row">
            <b-button
              v-if="row.item.can_edit"
              size="sm"
              variant="primary"
              :to="{name: 'pemasaran_usaha_edit', params: {id: row.item.slug_path}}"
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
  name: 'PemasaranList',
  mixins: [table],
  props: {
    pks: {
      //peserta kelompok sasaran id in format slug_path
      type: String,
      default: null
    }
  },
  data() {
    return {
      modelName: 'pemasaran_usaha',
      resourceRoute: 'pemasaran-usaha',
      jenisDokumens: [],
      model: {},
      fields: [
        { key: 'actions', label: this.$t('labels.actions'), class: 'nowrap' },
        // { key: 'checkbox' },
        { key: 'nomor', label: '#' },
        {
          key: 'gambar',
          label: 'Foto Pemasaran',
          sortable: false
        },
        {
          key: 'nama',
          label: 'Nama Event/Pemasaran',
          sortable: true
        },
        {
          key: 'lokasi',
          label: 'Lokasi Pemasaran',
          sortable: true
        },
        {
          key: 'mulai',
          label: 'Tanggal Mulai',
          sortable: false
        },
        {
          key: 'selesai',
          label: 'Tanggal Selesai',
          sortable: false
        },
        {
          key: 'penyelenggara',
          label: 'Penyelenggara',
          sortable: false
        },
        {
          key: 'keterangan',
          label: 'Keterangan',
          sortable: false
        },
        {
          key: 'created_at',
          label: 'Tanggal Upload',
          class: 'text-center',
          sortable: true
        }
      ],
      actions: null
      // actions: {
      //   destroy: 'Delete selected pemasaran',
      //   activate: 'Activate selected pemasaran',
      //   deactivate: 'Deactivate selected pemasaran'
      // }
    }
  },
  methods: {
    getGambarSlide(gambar) {
      return gambar.map(img => {
        return img.file_url
        // return {
        //   thumb: img.thumnail_url,
        //   src: img.file_url,
        //   caption: img.file_name
        // }
      })
    },
    openGallery(id, idx) {
      this.$refs['lightbox' + id].showImage(idx)
    }
  }
}
</script>

<style>
.lightbox,
.lightbox__thumbnail {
  width: 100%;
  height: 100%;
  z-index: 9999 !important;
}
.hide-me {
  position: absolute;
  width: calc(100% - 1px);
  height: calc(100% - 1px);
  border: none;
  border-radius: 5px;
  background: none;
  left: 0%;
  bottom: 0;
  z-index: -1;
  opacity: 0;
}
.vue-lb-container {
  z-index: 9999 !important;
}
</style>
