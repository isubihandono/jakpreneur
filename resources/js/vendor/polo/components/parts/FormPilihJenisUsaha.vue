<template>
  <div>
    <!-- <ve-loading :active="loading" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading> -->
    <b-row>
      <b-col
        sm="8"
        xl="8"
        style="
          background: #f46a46;
          padding:  10px;
          border-radius: 1em;
          height: 10%;
        "
        class="d-flex justify-content-between"
      >
        <h5 class="text-center text-white center w-100">Pilih Jenis Usaha Anda / Rencana Usaha</h5>
      </b-col>
      <b-col lg="4" class="">
        <b-input-group>
          <b-form-input
            id="pilih_jenis_usaha"
            type="text"
            v-model="filter"
            name="filter"
            data-vv-name="filter"
            data-vv-as="Filter"
            placeholder="Cari Jenis Usaha"
            style="height: 38px"
            :class="{ 'is-invalid': errors.has('filter') }"
          ></b-form-input>
          <b-input-group-append>
            <b-button
              :disabled="!filter"
              @click="filter = ''"
              class="btn btn-sm"
              >X</b-button
            >
          </b-input-group-append>
          <div v-show="errors.has('filter')" class="invalid-feedback" v-cloak>
            {{ errors.first('filter') }}
          </div>
        </b-input-group>
      </b-col>

      <b-col cols="2" class="lead font mt-4">
        <b-form-select
          id="per-page-select"
          v-model="perPage"
          :options="pageOptions"
          size="sm"
        ></b-form-select>
      </b-col>
      <b-col cols="10" class="mt-4 text-right">
         Klik galeri usaha untuk refrensi jenis usaha yang sobat inginkan
        <button type="button" @click="goGaleriUsaha()" class="btn btn-rounded btn-sm btn-primary" variant="success">Galeri Usaha</button>
      </b-col>

      <b-col cols="12" class="lead font shadow p-2">
        <!-- Table -->
        <div class="table-responsive">
        <b-table
          id="my-table"
          bordered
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
          class="p-2"
        >
          <template slot="pilih" slot-scope="{ rowSelected }">
            <slot :cell(selected)="{ rowSelected }">
              <template v-if="rowSelected">
                <span class="btn btn-danger">Batal</span>
              </template>
              <template v-else>
                <span class="btn btn-primary">Pilih</span>
              </template>
            </slot>
          </template>
          <template slot="no" slot-scope="row">
            {{ row.index + 1 }}
          </template>
          <template slot="skpd" slot-scope="row">
            <div v-html="row.item.skpd">

            </div>
          </template>
          <template slot="actions" slot-scope="row">
            <b-button
              size="sm"
              @click="info(row.item, row.index, $event.target)"
              class="mr-1 btn btn-warning"
            >
              Detail
            </b-button>

          </template>
        </b-table>
        </div>
        <!-- Pagenavigation Table -->
        <!-- <b-col>
          <b-pagination
            v-model="currentPage"
            :total-rows="totalRows"
            :per-page="perPage"
            size="md"
            aria-controls="my-table"
            style="justify-content: center"
          ></b-pagination>
        </b-col> -->
        <!-- dataTable ends -->
      </b-col>

      <!-- {{ model.jenis_usaha }} -->
    </b-row>
    <br />

    <b-row>
      <b-col md="12" class="text-center shadow">
        <i class="text-danger bold">
          Jika <b>Jenis Usaha</b> anda tidak terdaftar di atas, silahkan klik di
          sini.
        </i>
        <br />
        <router-link to="/contact-us" class="btn btn-rounded btn-primary"
          ><i class="fe fe-phone"></i>&nbsp;HUBUNGI KAMI</router-link
        >
      </b-col>
    </b-row>

    <b-modal
      :id="infoModal.id"
      :title="infoModal.title"
      ok-only
      @hide="resetInfoModal"
    >
      <p>{{ infoModal.content }}</p>
    </b-modal>
  </div>
</template>

<script>
// import { Carousel, Slide } from 'vue-carousel'

export default {
  name: 'FormPilihJenisUsaha',
  props: {
    model: {
      type: Object,
      default: () => {},
    },
    attrPage: {
      type: Object,
      default: () => {},
    },
    pages: {
      type: Array,
      default: () => {
        return []
      },
    },
  },
  data() {
    let vm = this
    return {
      // id:id,
      rowSelected : true,
      loading: false,
      modes: ['multi', 'single', 'range'],
      stickyHeader: true,
      styleObject: {
        color: 'black',
        fontSize: '9pt',
      },
      fields: [
        { key: 'no', label: 'No', sortable: true },
        { key: 'pilih', label: 'Pilih', sortable: true },
        { key: 'kategori', label: 'Kategori', sortable: true },
        { key: 'jenis_usaha', label: 'Jenis Usaha', sortable: true },
        { key: 'actions', label: 'Deskripsi', sortable: true },
        { key: 'skpd', label: 'SKPD Pengampu', sortable: true},
      ],
      items: [],
      totalRows: 1,
      currentPage: 1,
      perPage: 10,
      pageOptions: [10, 15, 30, { value: 100, text: 'Show a lot' }],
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
  watch: {},
  async created() {
    //get api to jenis usaha kbli to items
    await this.getJenisUsaha()
  },
  mounted() {
    // Set the initial number of items
    this.totalRows = this.items.length
  },
  components: {},
  methods: {
    getJenisUsaha() {
      this.$http
        .get('/api/global/jenis-usaha/1')
        .then((response) => {
          this.items = response.data
        })
        .catch((error) => {
          // console.log(error)
        })
    },
    info(item, index, button) {
      this.infoModal.title = `${item.jenis_usaha}`
      this.infoModal.content = JSON.stringify(item.rincian, null, 2)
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
      this.model.jenis_usaha = items
      this.model.skpd_pengampu = null
      this.rowSelected = false
    },
    selectAllRows() {
      this.$refs.selectableTable.selectAllRows()
    },
    clearSelected() {
      this.$refs.selectableTable.clearSelected()
      this.model.jenis_usaha = []
    },
    selectThirdRow() {
      // Rows are indexed from 0, so the third row is index 2
      this.$refs.selectableTable.selectRow(2)
    },
    unselectThirdRow() {
      // Rows are indexed from 0, so the third row is index 2
      this.$refs.selectableTable.unselectRow(2)
    },
    async goGaleriUsaha() {
      this.$emit('goGaleriUsaha')
    }
  },
}
</script>

<style>
.b-table-row-selected {
  background: #f46a46 !important;
  color: white !important;
  font-weight: bold;
  padding: 5px;
}
.b-table-row-selected tr:hover {
  background: #f46a46 !important;
  color: white !important;
  font-weight: bold;
  padding: 5px;
}
.table tr:hover {
  background: #f46a46 !important;
  color: white !important;
  font-weight: bold;
  padding: 5px;
}
.center {
  display: block;
  margin-left: auto;
  margin-right: auto;
  width: 50%;
}

.card-pagination {
  display: flex;
  align-items: center;
  justify-content: center;
  padding: 20px;
}
.page-index {
  margin-left: 10px;
  width: 15px;
  height: 15px;
  border-radius: 15px;
  background: #f46a46;
}
/* .active {
  width: 20px;
  height: 20px;
  border-radius: 20px;
} */

footer {
  display: flex;
  justify-content: space-between;
}
.btn-float-left {
  float: left;
}
.btn-float-right {
  float: right;
}

.background {
  background-color: #f46a46;
  border: 2px solid white;
  color: #ffffff;
}
select {
  text-align: center;
  text-align-last: center;

  /* webkit*/
}
option {
  text-align: left;
  /* reset to left*/
}
.containeri {
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  margin-top: 0;
  margin-bottom: 0;
  top: 0;
  bottom: 0;
}

p.child {
  margin-left: auto;
  margin-right: auto;
  left: 0;
  right: 0;
  text-align: center;
}

p.font {
  color: #ffffff;
  margin-left: (20 * 0.25) !important;
}

a.btn.btn-orange {
  background-color: #f46a46;
  border: 2px solid white;
  color: #ffffff;
}

.choba {
  margin-left: auto;
  margin-right: auto;
  margin-top: 0 !important;
  bottom: 0%;
  left: 0;
  right: 0;
  text-align: center;
}

#field3 > div:nth-child(1) {
  width: 100%;
}
.cover {
  display: flex;
  justify-content: center;
  align-items: center;
  overflow: hidden;
}
.cover img {
  flex-shrink: 0;
  min-width: 100%;
  min-height: 100%;
}
.remember-me .custom-control-label {
  justify-content: left !important;
}
.btn-confirm-cust,
.btn-cancel-cust {
  border-style: solid !important;
  border-width: 2px !important;
  border-top-color: rgb(70, 127, 207) !important;
  border-bottom-color: rgb(70, 127, 207) !important;
  border-left-color: rgb(70, 127, 207) !important;
  border-right-color: rgb(70, 127, 207) !important;
  font-size: 1.6rem !important;
  margin-bottom: 15px !important;
}
.btn-confirm-cust {
  color: #f46a46 !important;
  border-top-color: #f46a46 !important;
  border-bottom-color: #f46a46 !important;
  border-left-color: #f46a46 !important;
  border-right-color: #f46a46 !important;
}
.btn-confirm-cust:hover {
  background: #f46a46 !important;
  color: #ffffff !important;
}
.bb-radius {
  border-radius: 15px !important;
}
.bb-radius-left {
  border-top-left-radius: 15px;
  border-bottom-left-radius: 15px;
}
.bb-radius-right {
  border-top-right-radius: 15px;
  border-bottom-right-radius: 15px;
}
a.right > p {
  margin-top: -10px;
}
@media (max-width: 767px) {
  a.right {
    float: none !important;
  }

  .remember-me {
    float: right;
    margin-top: -45px;
  }
}
.error-feedback {
  width: 100%;
  margin-top: 0.25rem;
  font-size: 80%;
  color: #dc3545;
}
.flex-end {
  background-color: #f46a46;
  padding: 10px 0;
  display: flex;
  justify-content: flex-end;
}
</style>

<style lang="scss">
.btn-login {
  box-shadow: 0px 4px 6px rgba(0, 0, 0, 0.1);
  background-color: rgba(var(--brand-color), 1) !important;
  border: 1px solid rgba(var(--brand-color), 1) !important;
  color: #ffffff !important;
}

.already {
  .btn-daftar {
    color: rgba(var(--brand-color), 1) !important;
    background-color: var(--white) !important;
    border: 1px solid rgba(var(--brand-color), 1) !important;
  }
}
</style>


