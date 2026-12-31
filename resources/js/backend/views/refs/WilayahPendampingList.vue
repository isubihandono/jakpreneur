<template>
  <div>
    <b-card>
      <template slot="header">
        <h3 class="card-title">List Wilayah Pendamping</h3>
        <div class="card-options" v-if="this.$app.user.can('Manage Referensi')">
          <!-- <b-button class="btn-pill mr-1" variant="success" size="sm">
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
          </b-button> -->
          <b-input-group size="sm">
            <b-form-input
              id="filter-input"
              v-model="filter"
              type="search"
              placeholder="Type to Search"
              class="form-control"
            ></b-form-input>

            <b-input-group-append>
              <b-button :disabled="!filter" @click="filter = ''">
                Clear
              </b-button>
            </b-input-group-append>
          </b-input-group>
          <b-col cols="4">
            <b-form-select
              id="per-page-select"
              v-model="perPage"
              :options="pageOptions"
              size="sm"
            ></b-form-select>
          </b-col>
        </div>
      </template>
      <div class="table-responsive">
        <b-table
          striped
          hover
          :sticky-header="stickyHeader"
          :items="items"
          :fields="fields"
          :current-page="currentPage"
          :per-page="perPage"
          :filter="filter"
          :filter-included-fields="filterOn"
          :sort-by.sync="sortBy"
          :sort-desc.sync="sortDesc"
          :sort-direction="sortDirection"
          stacked="md"
          :style="styleObject"
          show-empty
          small
          @filtered="onFiltered"
          :select-mode="selectMode"
          responsive
          ref="selectableTable"
          selectable
          @row-selected="onRowSelected"
        >
          <template slot="selected" slot-scope="{ rowSelected }">
            <slot :cell(selected)="{ rowSelected }">
              <template v-if="rowSelected">
                <span aria-hidden="true">&check;</span>
                <span class="btn btn-primary">Batal Dipilih</span>
              </template>
              <template v-else>
                <span aria-hidden="true">&nbsp;</span>
                <span class="btn btn-danger">Belum Dipilih</span>
              </template>
            </slot>
          </template>

          <template slot="actions" slot-scope="row">
            <b-button
              size="sm"
              @click="info(row.item, row.index, $event.target)"
              class="mr-1"
            >
              Details
            </b-button>
          </template>
          <b-modal
            :id="infoModal.id"
            :title="infoModal.title"
            ok-only
            @hide="resetInfoModal"
          >
            <p>{{ infoModal.content }}</p>
          </b-modal>
        </b-table>
      </div>
      <b-pagination
        v-model="currentPage"
        :total-rows="totalRows"
        :per-page="perPage"
        size="sm"
        style="justify-content: center"
      ></b-pagination>
    </b-card>
  </div>
</template>

<script>
// import table from '../mixins/table'
import axios from 'axios'
export default {
  name: 'WilayahPendampingList',
  //   mixins: [table],
  data() {
    return {
      modelName: 'wilayah-pendamping-list',
      resourceRoute: 'wilayah-pendamping-list',
      modes: ['multi', 'single', 'range'],
      stickyHeader: true,
      styleObject: {
        color: 'black',
        fontSize: '16px',
      },
      fields: [
        // { key:'selected', label: 'Pilih', sortable: true},
        { key: 'id', label: 'ID', sortable: true },
        { key: 'user_id', label: 'ID User', sortable: true },
        { key: 'kabupaten_id', label: 'ID Kota', sortable: true },
        { key: 'kecamatabn_id', label: 'ID Kecamatan', sortable: true },
        { key: 'created_at', label: 'Tanggal Dibuat', sortable: true },
        { key: 'updated_at', label: 'Update', sortable: true },
        // { key: 'actions', label: 'Detail', sortable: true},
      ],
      items: [],
      totalRows: 1,
      currentPage: 1,
      perPage: 3,
      pageOptions: [3, 5, 10, 15, { value: 100, text: 'Show a lot' }],
      sortBy: '',
      sortDesc: false,
      sortDirection: 'asc',
      filter: null,
      filterOn: [],
      infoModal: {
        id: 'info-modal',
        title: '',
        content: '',
      },
      selectMode: 'single',
      selected: [],
    }
  },

  computed: {
    sortOptions() {
      // Create an options list from our fields
      return this.fields
        .filter((f) => f.sortable)
        .map((f) => {
          return { text: f.label, value: f.key }
        })
    },
  },
  mounted() {
    // Set the initial number of items
    axios.get('/api/pilihwilayahpendampings/index').then((response) => {
      this.items = response.data.data
      // console.log (response.data.data);
    })
    this.totalRows = this.items.length
  },
  methods: {
    info(item, index, button) {
      this.infoModal.title = `Row index: ${index}`
      this.infoModal.content = JSON.stringify(item.user_id, null, 2)
      this.$root.$emit('bv::show::modal', this.infoModal.id, button)
    },
    resetInfoModal() {
      this.infoModal.title = ''
      this.infoModal.content = ''
    },
    onFiltered(filteredItems) {
      // Trigger pagination to update the number of buttons/pages due to filtering
      this.totalRows = filteredItems.length
      this.currentPage = 1
    },
    onRowSelected(items) {
      this.selected = items
    },
    selectAllRows() {
      this.$refs.selectableTable.selectAllRows()
    },
    clearSelected() {
      this.$refs.selectableTable.clearSelected()
    },
    selectThirdRow() {
      // Rows are indexed from 0, so the third row is index 2
      this.$refs.selectableTable.selectRow(2)
    },
    unselectThirdRow() {
      // Rows are indexed from 0, so the third row is index 2
      this.$refs.selectableTable.unselectRow(2)
    },
  },
}
</script>
