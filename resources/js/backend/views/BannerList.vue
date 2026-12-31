<template>
  <div>
    <b-card>
      <template slot="header">
        <h3 class="card-title">Daftar Banner</h3>
        <div class="card-options" v-if="this.$app.user.can('Manage Content')">
          <b-button :to="{name: 'banner_create'}" class="btn-pill mr-1" variant="success" size="sm">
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
          <template slot="HEAD_checkbox" slot-scope="data"></template>
          <template slot="checkbox" slot-scope="row">
            <b-form-checkbox :value="row.item.id" v-model="selected"></b-form-checkbox>
          </template>
          <template slot="show_start" slot-scope="row">
            {{ row.item.show_start | formatDateNoTime }}
          </template>
          <template slot="show_end" slot-scope="row">
            {{ row.item.show_end | formatDateNoTime }}
          </template>
          <template slot="active" slot-scope="row">
            <c-switch
              v-if="row.item.can_edit"
              :checked="row.value"
              :disabled="$app.user.is_admin_umkm"
              @change="onActiveToggle(row.item.slug_path)"
            ></c-switch>
          </template>
          <template slot="type" slot-scope="row">
            <div class="font-weight-bold">{{ row.item.type.nama }}</div>
            <div class="text-muted">{{ row.item.type.description }}</div>
          </template>
          <template slot="image" slot-scope="row">
            <!-- <lightbox
              v-if="row.item.has_banner_image"
              :images="getGambarSlide([row.item.original_image])"
              :thumbnail="row.item.thumbnail_image_path"
              :ref="'lightbox'+row.item.id"
              :show-caption="false"
              :show-light-box="false"
            ></lightbox> -->
            <b-img :src="row.item.thumbnail_image_path" width="200"></b-img>
          </template>
          <template slot="actions" slot-scope="row">
            <b-button
              v-if="row.item.can_edit"
              size="sm"
              variant="primary"
              :to="{name: 'banner_edit', params: {id: row.item.slug_path}}"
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
  name: 'BannerList',
  mixins: [table],
  data() {
    return {
      modelName: 'banner',
      resourceRoute: 'banner',
      pending: false,
      fields: [
        { key: 'actions', label: this.$t('labels.actions'), class: 'nowrap' },
        {
          key: 'active',
          label: 'Active',
        },
        {
          key: 'type',
          label: 'Tipe',
          sortable: true
        },
        {
          key: 'show_start',
          label: 'Mulai Tampil',
          sortable: true
        },
        {
          key: 'show_end',
          label: 'Selesai Tampil',
          sortable: true
        },
        {
          key: 'description',
          label: 'Deskripsi',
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
    getGambarSlide(gambar) {
      return gambar.map(img => {
        return img
      })
    },
  }
}
</script>

<style lang="scss">
  #modal-banner {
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
