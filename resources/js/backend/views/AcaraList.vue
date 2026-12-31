<template>
  <div>
    <b-card>
      <template slot="header">
        <h3 class="card-title">Daftar Acara</h3>
        <div class="card-options">
          <b-button
            size="sm"
            variant="success"
            class="btn-pill mr-1"
            v-b-tooltip.hover
            title="Tambah Data"
            :to="{name: 'acara_create'}"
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
        search-route="admin.acara.search"
        delete-route="admin.acara.destroy"
        action-route="admin.acara.batch_action"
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
          <template
            slot="nomor"
            slot-scope="row"
          >
            <span> {{ getRowNumber(row.index) }} </span>
          </template>
          <template slot="active" slot-scope="row">
            <c-switch
              v-if="row.item.can_edit"
              :checked="row.value"
              @change="onActiveToggle(row.item.slug_path)"
            ></c-switch>
          </template>
          <template slot="nama_acara" slot-scope="row">
            <span v-text="row.value"></span>
          </template>
          <template slot="gambar" slot-scope="row">
            <lightbox
              v-if="row.item.has_logo_image"
              :images="[row.item.original_image]"
              :thumbnail="row.item.thumbnail_image_path"
              :ref="'lightbox'+row.item.id"
              :show-caption="false"
              :show-light-box="true"
            >
            </lightbox>
          </template>
          <template slot="status_terlaksana" slot-scope="row">
            <span v-if="row.item.status_terlaksana" class="badge badge-success p-1">
              Acara Sudah Terlaksana
            </span>
            <span v-else class="badge badge-warning">
              Acara Yang Akan Terlaksana
            </span>
          </template>

          <template
            slot="actions"
            slot-scope="row"
          >
            <b-button
              v-if="row.item.can_edit"
              size="sm"
              variant="primary"
              :to="{name: 'acara_edit', params: {id: row.item.slug_path}}"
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
  import UploadFile from './parts/UploadFile'
  import table from '../mixins/table'

  export default {
    name: 'AcaraList',
    components: {
      UploadFile
    },
    mixins: [table],
    data(){
      return{
        modelName: 'acara',
        resourceRoute: 'acara',
        jenisDokumens: [],
        model: {},
        fields: [
          {
            key: 'actions', label: this.$t('labels.actions'),
            class: 'nowrap'
          },
          {
            key: 'nomor', label: '#'
          },
          {
            key: 'active',
            label: 'Aktif',
            class: 'text-center',
            sortable: true
          },
          {
            key: 'nama_acara',
            label: 'Nama Acara',
            sortable: true
          },
          {
            key: 'gambar',
            label: 'Banner Acara',
            sortable: false
          },
          {
            key: 'status_terlaksana',
            label: 'Status Terlaksana',
            sortable: false
          }
        ],
        actions: null
      }
    },
    methods: {
      getGambarSlide(gambar){
        return gambar.map(img => {
          return img.file_url
        })
      },
      openGallery(id, idx){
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
.lightbox__thumbnail > img {
  max-width: 120px;
  height: auto;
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
