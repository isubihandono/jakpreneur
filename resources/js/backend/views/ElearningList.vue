<template>
  <div>
    <b-card>
      <template slot="header">
        <h3 class="card-title">Daftar Elearning</h3>
        <div class="card-options" v-if="this.$app.user.can('Manage Elearning')">
          <b-button :to="{name: 'elearning_create'}" class="btn-pill mr-1" variant="success" size="sm">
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
        search-route="admin.elearning.search"
        delete-route="admin.elearning.destroy"
        action-route="admin.elearning.batch_action"
        :actions="actions"
        :length-change="true"
        :paging="true"
        :infos="false"
        :search="true"
        :export-data="false"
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
        >
          <template slot="HEAD_checkbox" slot-scope="data"></template>
          <template slot="checkbox" slot-scope="row">
            <b-form-checkbox :value="row.item.id" v-model="selected"></b-form-checkbox>
          </template>
          <template slot="nomor" slot-scope="row">
            <span>{{ getRowNumber(row.index) }}</span>
          </template>
          <template slot="image" slot-scope="row">
            <!-- <b-img fluid :src="row.item.thumbnail_image_path" :alt="row.item.title"></b-img> -->
            <template v-if="row.item.type == 1">
              <lightbox
                v-if="row.item.has_slide_image"
                :images="[row.item.original_image]"
                :thumbnail="row.item.thumbnail_image_path"
                :ref="'lightbox'+row.item.id"
                :show-caption="false"
                :show-light-box="true"
              ></lightbox>
              <lightbox
                v-else
                :images="[row.item.video_cover]"
                :thumbnail="row.item.video_cover"
                :ref="'lightbox'+row.item.id"
                :show-caption="false"
                :show-light-box="true"
              ></lightbox>
            </template>
          </template>
          <template slot="title" slot-scope="row">
            <router-link
              v-if="row.item.can_edit"
              :to="{name: 'elearning_edit', params: {id:row.item.slug_path}}"
              v-text="row.value"
            ></router-link>
            <span v-else v-text="row.value"></span>
          </template>
          <template slot="description" slot-scope="row">
            <span v-text="row.value"></span>
          </template>
          <template slot="video" slot-scope="row">
            <template v-if="row.item.type == 1">
              <div style="min-width: 260px;">
                <b-embed type="iframe" aspect="16by9" v-bind:src="row.item.video" allowfullscreen></b-embed>
              </div>
            </template>
            <template v-else>
              <b-button
                size="sm"
                variant="info"
                :href="row.item.file_materi_url"
                target="_self"
              >
                <i class="fe fe-file-text mr-1"></i>Materi
              </b-button>
            </template>
          </template>
          <template slot="active" slot-scope="row">
            <c-switch
              v-if="row.item.can_edit"
              :checked="row.value"
              @change="onActiveToggle(row.item.slug_path)"
            ></c-switch>
          </template>
          <template slot="type" slot-scope="row">{{ typeElearning(row.item.type) }}</template>
          <template slot="actions" slot-scope="row">
            <b-button
              v-if="row.item.can_edit"
              size="sm"
              variant="primary"
              :to="{name: 'elearning_edit', params: {id: row.item.slug_path}}"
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
  name: 'ElearningList',
  mixins: [table],
  data() {
    return {
      modelName: 'elearning',
      selected: [],
      fields: [
        { key: 'actions', label: this.$t('labels.actions'), class: 'nowrap' },
        { key: 'nomor', label: '#' },
        { key: 'image', label: this.$t('validation.attributes.image') },
        {
          key: 'video',
          label: 'Video/Dokumen',
          class: 'text-left',
          sortable: false
        },
        {
          key: 'title',
          label: 'Title',
          sortable: true
        },
        {
          key: 'description',
          label: 'Description',
          sortable: false
        },
        {
          key: 'active',
          label: 'Aktif',
          class: 'text-center',
          sortable: true
        },
        {
          key: 'type',
          label: 'Jenis Elearning',
          sortable: true
        }
      ],
      actions: null,
      dataType: [],
      pending: false
    }
  },
  created() {
    this.getGeneralReferensi()
  },
  methods: {
    typeElearning(type) {
      return _.find(this.dataType, {code:type})?.nama
    },
    async getGeneralReferensi() {
      this.pending = true
      try {
        let { data } = await this.$http.get(
          this.$app.route(`admin.general.search`, 15)
        )

        this.dataType = data.items
        this.pending = false
      } catch (error) {
        this.pending = false
        this.$app.error(error)
      }
    },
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
