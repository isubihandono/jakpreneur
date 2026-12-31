<template>
  <div>
    <b-card>
      <template slot="header">
        <h3 class="card-title">Daftar Slide</h3>
        <div class="card-options" v-if="this.$app.user.can('Manage Content')">
          <b-button :to="{name: 'slides_create'}" class="btn-pill mr-1" variant="success" size="sm">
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
        search-route="admin.slides.search"
        delete-route="admin.slides.destroy"
        action-route="admin.slides.batch_action"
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
            <router-link v-if="row.item.can_edit" :to="`/slides/${row.item.slug_path}/edit`">
              <b-img fluid :src="row.item.thumbnail_image_path" :alt="row.item.title"></b-img>
            </router-link>
            <b-img v-else fluid :src="row.item.thumbnail_image_path" :alt="row.item.title"></b-img>
          </template>
          <template slot="title" slot-scope="row">
            <router-link
              v-if="row.item.can_edit"
              :to="`/slides/${row.item.slug_path}/edit`"
              v-text="row.value"
            ></router-link>
            <span v-else v-text="row.value"></span>
          </template>
          <template slot="description" slot-scope="row">
            <span v-text="row.value"></span>
          </template>
          <template slot="links" slot-scope="row">
            <a
              v-for="link in row.item.links"
              :key="link.id"
              :href="link.url"
              :alt="link.title"
              class="btn btn-block btn-ghost-info"
            >{{ link.title }}</a>
          </template>
          <template slot="active" slot-scope="row">
            <c-switch
              v-if="row.item.can_edit"
              :checked="row.value"
              @change="onActiveToggle(row.item.slug_path)"
            ></c-switch>
          </template>
          <template slot="created_at" slot-scope="row">{{ row.item.created_at }}</template>
          <template slot="actions" slot-scope="row">
            <b-button
              v-if="row.item.can_edit"
              size="sm"
              variant="primary"
              :to="`/slides/${row.item.slug_path}/edit`"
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
  name: 'SliderList',
  mixins: [table],
  data() {
    return {
      selected: [],
      fields: [
        { key: 'actions', label: this.$t('labels.actions'), class: 'nowrap' },
        // { key: 'checkbox' },
        { key: 'nomor', label: '#' },
        { key: 'image', label: this.$t('validation.attributes.image') },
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
          key: 'links',
          label: 'Links',
          class: 'text-center',
          sortable: false
        },
        {
          key: 'active',
          label: 'Aktif',
          class: 'text-center',
          sortable: true
        },
        {
          key: 'created_at',
          label: this.$t('labels.created_at'),
          class: 'text-center',
          sortable: true
        }
      ],
      actions: null
      // actions: {
      //   destroy: 'Delete selected Slides',
      //   activate: 'Activate selected Slides',
      //   deactivate: 'Deactivate selected Slides'
      // }
    }
  },
  // methods: {
  //   dataLoadProvider(ctx) {
  //     return this.$refs.datasource.loadData(ctx.sortBy, ctx.sortDesc)
  //   },
  //   onContextChanged() {
  //     return this.$refs.datatable.refresh()
  //   },
  //   onDelete(id) {
  //     this.$refs.datasource.deleteRow({ slide: id })
  //   },
  //   onActiveToggle(id) {
  //     this.$http
  //       .post(this.$app.route('admin.slides.active', { slide: id }))
  //       .catch(error => {
  //         this.$app.error(error)
  //       })
  //   }
  // }
}
</script>
