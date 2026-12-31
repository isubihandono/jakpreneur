<template>
  <div>
    <b-card v-if="this.$app.user.can('Manage Referensi')">
      <form inline @submit.prevent="onSubmit">
        <b-container fluid>
          <b-row class="my-1">
            <b-col lg="2">
              <b-form-input v-model="model.urutan" type="number" placeholder="Urutan" required></b-form-input>
            </b-col>
            <b-col lg="6">
              <b-form-input v-model="model.nama" type="text" placeholder="Nama Tahapan" required></b-form-input>
            </b-col>
            <b-col lg="4">
              <b-button type="submit" variant="primary">Save</b-button>
              <b-button v-if="!isNew" variant="warning" @click.stop="cancelEdit">Cancel</b-button>
            </b-col>
          </b-row>
        </b-container>
      </form>
    </b-card>
    <b-card>
      <template slot="header">
        <h3 class="card-title">Daftar Tahapan</h3>
        <div class="card-options" v-if="this.$app.user.can('Manage Content')">
          <b-button size="sm" variant="success" class="btn-pill" v-b-tooltip.hover title="Refresh Data" @click.stop="onContextChanged">
            <i class="fe fe-refresh-cw"></i>
          </b-button>          
        </div>
      </template>
      <b-datatable
        ref="datasource"
        @context-changed="onContextChanged"
        search-route="admin.tahapan.search"
        delete-route="admin.tahapan.destroy"
        :length-change="true"
        :paging="true"
        :infos="false"
        :search="false"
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
          <!-- <template slot="HEAD_checkbox" slot-scope="data"></template>
          <template slot="checkbox" slot-scope="row">
            <b-form-checkbox :value="row.item.id" v-model="selected"></b-form-checkbox>
          </template> -->
          <template slot="urutan" slot-scope="row">
            <span v-text="row.value"></span>
          </template>
          <template slot="nama" slot-scope="row">
            <b-link
              v-if="row.item.can_edit"
              @click="onEdit(row.item)"
              v-text="row.value"
            ></b-link>
            <span v-else v-text="row.value"></span>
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
              @click.stop="onEdit(row.item)"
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
import referensi from '../../mixins/referensi'
import table from '../../mixins/table'

export default {
  name: 'TahapanList',
  mixins: [referensi,table],
  data() {
    return {
      modelName: 'tahapan',
      resourceRoute: 'tahapan',
      selected: [],
      fields: [
        { key: 'actions', label: this.$t('labels.actions'), class: 'nowrap' },
        // { key: 'checkbox' },
        {
          key: 'urutan',
          label: 'Urutan',
          sortable: true
        },
        {
          key: 'nama',
          label: 'Tahapan',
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
      model: {
        id: null,
        urutan: null,
        nama: null
      }
    }
  }
}
</script>
