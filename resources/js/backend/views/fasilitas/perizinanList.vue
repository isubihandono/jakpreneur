<template>
  <div>
    <b-card>
      <template slot="header">
        <h3 class="card-title">Daftar Fasilitas - Perizinan</h3>
        <div class="card-options" v-if="this.$app.user.can('Manage Content')">
          <b-button :to="{name: 'fasilitas_perizinan_create'}" class="btn-pill mr-1" variant="success" size="sm">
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
        search-route="admin.fasilitas-perizinan.searchFasilitasPerizinan"
        delete-route="admin.fasilitas-perizinan.destroyPerizinan"
        action-route="admin.fasilitas-perizinan.batchActionPerizinan"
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
          <template slot="title" slot-scope="row">
            <span>{{ row.item.title }}</span> <br>
            <b>Urutan :</b>
            <b-badge
              pill
              :variant="getStatusVariant(row.item.urutan_id)">
              {{ getStatusLabel(row.item.urutan_id) }}
            </b-badge>
          </template>
          <template slot="description" slot-scope="row">
            <small>
              <read-more more-str="read more" :text="row.item.description ? row.item.description : '-'" link="#" less-str="read less" :max-chars="250"></read-more>
            </small>
          </template>
          <template slot="active" slot-scope="row">
            <c-switch
              v-if="row.item.can_edit"
              :checked="row.value"
              :disabled="$app.user.is_admin_umkm"
              @change="onActiveToggle(row.item.slug_path)"
            ></c-switch>
          </template>
          <template slot="image" slot-scope="row">
            <b-img :src="row.item.thumbnail_image_path" width="200"></b-img>
          </template>
          <template slot="actions" slot-scope="row">
            <b-button
              v-if="row.item.can_edit"
              size="sm"
              variant="primary"
              :to="{name: 'fasilitas_perizinan_edit', params: {id: row.item.slug_path}}"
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
  name: 'FasilitasPerizinanList',
  mixins: [table],
  data() {
    return {
      actions: null,
      fields: [
        { key: 'actions', label: this.$t('labels.actions'), class: 'nowrap' },
        {
          key: 'title',
          label: 'Title',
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
        {
          key: 'active',
          label: 'Active',
        },
      ]
    }
  },
  methods: {
    onDelete(id) {
      this.$refs.datasource.deleteRow({ perizinan: id })
    },
    onActiveToggle(id) {
      this.$http
        .post(
          this.$app.route('admin.fasilitas-perizinan.activeTogglePerizinan', {
            perizinan: id
          })
        )
        .catch(error => {
          this.$app.error(error)
        })
    },
    getStatusVariant(msg) {
      if (msg == '1') return 'primary'
      if (msg == '2') return 'success'
      if (msg == '3') return 'secondary'
        // return 'warning'
    },
    getStatusLabel(msg) {
      if (msg == '1') return 'Gambar Utama'
      if (msg == '2') return 'Gambar Samping'
      if (msg == '3') return 'Gambar Bawah'
        // return 'Gambar Bawah'
    }
  }
}
</script>
