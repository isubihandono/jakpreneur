<template>
  <div>
    <b-card>
      <template slot="header">
        <h3 class="card-title">Daftar Testimonial</h3>
        <div class="card-options" v-if="this.$app.user.can('Manage Content')">
          <b-button :to="{name: 'testimonial_create'}" class="btn-pill mr-1" variant="success" size="sm">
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
        :export-data="false"
        :selected.sync="selected"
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
          :sort-desc="true"
        >
          <template slot="nomor" slot-scope="row">
            <span>{{ getRowNumber(row.index) }}</span>
          </template>
          <template slot="active" slot-scope="row">
            <c-switch
              v-if="row.item.can_edit"
              :checked="row.value"
              :disabled="$app.user.is_admin_umkm"
              @change="onActiveToggle(row.item.slug_path)"
            ></c-switch>
          </template>
          <template slot="title" slot-scope="row">
            {{ row.item.title ? row.item.title : '-' }}
          </template>
          <template slot="desc" slot-scope="row">
            <small>
              <read-more more-str="read more" :text="row.item.desc ? row.item.desc : '-'" link="#" less-str="read less" :max-chars="250"></read-more>
            </small>
          </template>
          <template slot="nama_peserta" slot-scope="row">
            {{ row.item.nama_peserta ? row.item.nama_peserta : '-' }}
            <div class="usaha mt-2">
              <div class="font-weight-bold">Nama Usaha :</div>
              <div>
                {{ row.item.nama_usaha ? row.item.nama_usaha : '-' }}
              </div>
            </div>
          </template>
          <template slot="image" slot-scope="row">
            <div class="text-center">
              <b-img :src="row.item.image_thumbnail" width="125"></b-img>
            </div>
          </template>
          <template slot="validated" slot-scope="{item}">
            <b-badge :variant="`${item.validated ? 'success' : 'danger'}`" pill class="px-2 py-1">
              {{ item.validated ? 'Tervalidasi' : 'Belum Tervalidasi' }}
            </b-badge>
          </template>
          <template slot="actions" slot-scope="row">
            <b-button
              v-if="row.item.can_edit"
              size="sm"
              variant="primary"
              :to="{name: 'testimonial_edit', params: {id: row.item.slug_path}}"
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
import table from '@/backend/mixins/table'
import moment from 'moment'

export default {
  name: 'TestimonialList',
  mixins: [table],
  data() {
    return {
      modelName: 'testimonial',
      resourceRoute: 'testimonial',
      pending: false,
      fields: [
        { key: 'actions', label: this.$t('labels.actions'), class: 'nowrap' },
        { key: 'nomor', label: '#' },
        {
          key: 'validated',
          label: 'Status Validasi',
        },
        {
          key: 'desc',
          label: 'Deskripsi',
        },
        {
          key: 'nama_peserta',
          label: 'Nama Peserta',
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
  #modal-testimonial {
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
