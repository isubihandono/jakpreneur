<template>
  <div>
    <b-card>
      <template slot="header">
        <h3 class="card-title">Kategori Pilihan</h3>
        <div class="card-options" v-if="this.$app.user.can('Manage Content')">
          <b-button :to="{name: 'kategori_pilihan_create'}" class="btn-pill mr-1" variant="success" size="sm">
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
      <b-alert show>Hanya 5 Kategori yang akan di ditampilkan di halaman pemasaran</b-alert>
      <b-datatable
        ref="datasource"
        @context-changed="onContextChanged"
        :search-route="`admin.${resourceRoute}.search`"
        :delete-route="`admin.${resourceRoute}.destroy`"
        :action-route="`admin.${resourceRoute}.batch_action`"
        :actions="actions"
        :length-change="true"
        :paging="true"
        :infos="true"
        :search="true"
        :selected.sync="selected"
        :export-data="false"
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
          sort-by="created_at"
          :sort-desc="false"
        >
          <template slot="nomor" slot-scope="row">
            <span>{{ getRowNumber(row.index) }}</span>
          </template>
          <template slot="active" slot-scope="row">
            <c-switch
              v-if="row.item.can_edit"
              :checked="row.value"
              @change="onActiveToggle(row.item.slug_path)"
            ></c-switch>
          </template>
          <template slot="jenis_usaha" slot-scope="row">
            <div class="font-weight-bold">{{ row.item.jenis_usaha.nama }}</div>
            <div class="text-muted">{{ row.item.jenis_usaha.keterangan }}</div>
          </template>
          <template slot="image" slot-scope="row">
            <b-img :src="row.item.image" width="130"></b-img>
          </template>
          <template slot="order" slot-scope="row">
            <h3 class="text-center"><b-badge pill variant="success">{{ row.item.order }}</b-badge></h3>
          </template>
          <template slot="background_color" slot-scope="row">
            <h4 class="text-center">
              <b-badge class="p-2" :style="`background:${row.item.background_color}`">{{ row.item.background_color }}</b-badge>
            </h4>
          </template>
          <template slot="actions" slot-scope="row">
            <b-button
              v-if="row.item.can_edit"
              size="sm"
              variant="primary"
              :to="{name: 'kategori_pilihan_edit', params: {id: row.item.slug_path}}"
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
import moment from 'moment'

export default {
  name: 'KategoriPilihanList',
  mixins: [table],
  data() {
    return {
      modelName: 'kategori_pilihan',
      resourceRoute: 'kategori-pilihan',
      pending: false,
      fields: [
        { key: 'actions', label: this.$t('labels.actions'), class: 'nowrap' },
        { key: 'nomor', label: '#' },
        {
          key: 'active',
          label: 'Active',
        },
        {
          key: 'order',
          label: 'Urutan',
        },
        {
          key: 'jenis_usaha',
          label: 'Jenis Usaha',
          sortable: true
        },
        {
          key: 'background_color',
          label: 'Warna Backround',
        },
        {
          key: 'image',
          label: 'Gambar',
        },
      ],
      actions: null
    }
  },
  methods: {
  }
}
</script>

<style lang="scss">
  #modal-kategori-pilihan {
    .modal-content {
      box-shadow: 0 5px 25px rgba(0,0,0,.1);
      border: none;
      border-radius: .5rem;

      .image-preview {
        border-radius: .35rem;
        margin: .7rem 0;
        width: 350px;
        height: auto;
        transition: ease-in-out 0.3s;
        img {
          border-radius: .35rem;
          width: 350px;
          height: auto;
          &.image-cover {
            object-fit: cover;
            object-position: right top;
          }
        }
      }
    }
  }
</style>
