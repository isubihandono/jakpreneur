<template>
  <div>
    <b-card>
      <template slot="header">
        <h3 class="card-title">Daftar Berita</h3>
        <div class="card-options" v-if="this.$app.user.can('Manage Content')">
          <b-button
            to="/posts/create"
            variant="success"
            size="sm"
            class="btn-pill"
            v-b-tooltip.hover
            title="Tambah Data"
          >
            <i class="fe fe-plus-circle"></i>
          </b-button>&nbsp;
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
        search-route="admin.posts.search"
        delete-route="admin.posts.destroy"
        action-route="admin.posts.batch_action"
        :actions="actions"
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
          sort-by="posts.created_at"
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
            <router-link v-if="row.item.can_edit" :to="`/posts/${row.item.slug_path}/edit`">
              <b-img fluid :src="row.item.thumbnail_image_path" :alt="row.item.title"></b-img>
            </router-link>
            <b-img v-else fluid :src="row.item.thumbnail_image_path" :alt="row.item.title"></b-img>
          </template>
          <template slot="title" slot-scope="row">
            <router-link
              v-if="row.item.can_edit"
              :to="`/posts/${row.item.slug_path}/edit`"
              v-text="row.value"
            ></router-link>
            <span v-else v-text="row.value"></span>
          </template>
          <template slot="status" slot-scope="row">
            <b-badge :variant="row.item.state">{{ $t(row.item.status_label) }}</b-badge>
          </template>
          <template slot="pinned" slot-scope="row">
            <c-switch
              v-if="row.item.can_edit"
              :checked="row.value"
              @change="onPinToggle(row.item.id)"
            ></c-switch>
          </template>
          <template slot="promoted" slot-scope="row">
            <c-switch
              v-if="row.item.can_edit"
              :checked="row.value"
              @change="onPromoteToggle(row.item.id)"
            ></c-switch>
          </template>
          <template slot="owner" slot-scope="row">
            <span v-if="row.item.owner">{{ row.item.owner.name }}</span>
            <span v-else>{{ $t('labels.anonymous') }}</span>
          </template>
          <template slot="posts.created_at" slot-scope="row">{{ row.item.created_at }}</template>
          <template slot="posts.updated_at" slot-scope="row">{{ row.item.updated_at }}</template>
          <template slot="actions" slot-scope="row">
            <!-- <b-button size="sm" variant="success" :to="$app.route('berita.show', { slug: row.item.slug})" target="_blank" v-b-tooltip.hover :title="$t('buttons.preview')" class="mr-1">
              <i class="fe fe-eye"></i>
            </b-button>-->
            <b-button
              v-if="row.item.can_edit"
              size="sm"
              variant="primary"
              :to="`/posts/${row.item.slug_path}/edit`"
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
// import axios from 'axios'
import table from '../mixins/table'

export default {
  name: 'PostList',
  mixins: [table],
  data() {
    return {
      selected: [],
      stacked: false,
      fields: [
        { key: 'actions', label: this.$t('labels.actions'), class: 'nowrap' },
        // { key: 'checkbox' },
        { key: 'nomor', label: '#' },
        { key: 'image', label: this.$t('validation.attributes.image') },
        {
          key: 'title',
          label: this.$t('validation.attributes.title'),
          sortable: true
        },
        {
          key: 'status',
          label: this.$t('validation.attributes.status'),
          class: 'text-center'
        },
        {
          key: 'pinned',
          label: this.$t('validation.attributes.pinned'),
          class: 'text-center'
        },
        {
          key: 'promoted',
          label: this.$t('validation.attributes.promoted'),
          class: 'text-center'
        },
        { key: 'owner', label: this.$t('labels.author'), sortable: true },
        {
          key: 'posts.created_at',
          label: this.$t('labels.created_at'),
          class: 'text-center',
          sortable: true
        },
        {
          key: 'posts.updated_at',
          label: this.$t('labels.updated_at'),
          class: 'text-center',
          sortable: true
        }
      ],
      actions: null
      // actions: {
      //   destroy: this.$t('labels.backend.posts.actions.destroy'),
      //   publish: this.$t('labels.backend.posts.actions.publish'),
      //   pin: this.$t('labels.backend.posts.actions.pin'),
      //   promote: this.$t('labels.backend.posts.actions.promote')
      // }
    }
  },
  // mounted() {
  //   let winsize = window.innerWidth
  //   if (winsize < 430) {
  //     this.stacked = true
  //   }
  // },
  methods: {
    // dataLoadProvider(ctx) {
    //   return this.$refs.datasource.loadData(ctx.sortBy, ctx.sortDesc)
    // },
    // onContextChanged() {
    //   return this.$refs.datatable.refresh()
    // },
    // onDelete(id) {
    //   this.$refs.datasource.deleteRow({ post: id })
    // },
    onPinToggle(id) {
      this.$http
        .post(this.$app.route('admin.posts.pinned', { post: id }))
        .catch(error => {
          this.$app.error(error)
        })
    },
    onPromoteToggle(id) {
      this.$http
        .post(this.$app.route('admin.posts.promoted', { post: id }))
        .catch(error => {
          this.$app.error(error)
        })
    }
  }
}
</script>
