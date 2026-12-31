
<!-- eslint-disable vue/no-template-shadow -->
<template>
  <div>
    <div class="d-flex align-items-center mb-2">
      <div class="ml-n1 h4 mt-n2 mb-0 brand-color mr-auto">
        Hai <span class="jakpreneur-color">{{ model.nama }},</span>
        Yuk Pilih Jenis Usaha Anda / Rencana Usaha
      </div>
      <div class="gallery-usaha">
        <b-button
          class="btn-rounded
          text-capitalize"
          size="sm"
          variant="jakpreneur"
          @click="showGalery = !showGalery"
        >
          <i class="fe fe-image mr-0"></i>
          Galeri Usaha
        </b-button>
      </div>
    </div>
    <div class="text-muted mb-4">
      <i class="fe fe-help-circle mr-0"></i> Jika merasa kebingungan memilih <strong>Jenis Usaha</strong>, kira-kira usaha anda masuk dalam jenis usaha yang mana.
      Silakan klik <strong class="jakpreneur-color">Galeri Usaha</strong>.
    </div>
    <div class="table-jenis-usaha">
      <b-datatables
        ref="datasource"
        @context-changed="onContextChanged"
        search-route="api.global.jenis-usaha-v2"
        :length-change="true"
        :paging="true"
        :infos="true"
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
          small
          :stacked="false"
          :sticky-header="true"
          :empty-text="$t('labels.datatables.no_results')"
          :empty-filtered-text="$t('labels.datatables.no_matched_results')"
          :fields="fields"
          :items="dataLoadProvider"
          :sort-desc="true"
          select-mode="single"
          selectable
          @row-selected="onRowSelected"
        >
          <template slot="pilih" slot-scope="{ rowSelected }">
            <slot :cell(selected)="{ rowSelected }">
              <span
                :class="`btn btn-xs btn-${rowSelected ? 'danger' : 'primary'} text-capitalize`"
                size="xs"
              >
                {{ rowSelected ? 'Batal' : 'Pilih' }}
              </span>
            </slot>
          </template>
          <template slot="nomor" slot-scope="row">
            <span>{{ getRowNumber(row.index) }}</span>
          </template>
          <template slot="jenis_usaha" slot-scope="{item}">
            <div style="line-height:1.3;">{{ item ? item.jenis_usaha : '-' }}</div>
          </template>
          <template slot="deskripsi" slot-scope="{item}">
            <div style="line-height:1.3;">{{ item ? item.deskripsi : '-' }}</div>
          </template>
          <template slot="skpd_pengampu" slot-scope="{item}">
            <template v-if="item && item.skpd_pengampu.length">
              <template v-for="(skpd, key) in item.skpd_pengampu">
                <div
                  class="d-flex font-weight-600"
                  :key="key"
                  style="
                    line-height:1.3;
                    margin-bottom: .4rem;
                  "
                >
                  <div class="rn pr-2">{{ key+1 }}.</div>
                  <div class="txt">{{ skpd.text }}</div>
                </div>
              </template>
            </template>
          </template>
        </b-table>
      </b-datatables>
    </div>

    <b-row>
      <b-col md="12" class="text-center">
        <i class="text-danger bold">
          Jika <b>Jenis Usaha</b> anda tidak terdaftar di atas, silahkan klik di
          sini.
        </i>
        <br />
        <router-link to="/contact-us" class="btn btn-rounded btn-primary"><i class="fe fe-phone"></i>&nbsp;HUBUNGI KAMI</router-link
        >
      </b-col>
    </b-row>

    <b-modal
      v-model="showGalery"
      hide-footer
      size="xl"
      title="Galeri Jenis Usaha"
    >
      <gallery-usaha></gallery-usaha>
    </b-modal>
  </div>
</template>

<script>
import table from '@/backend/mixins/table'
import GalleryUsaha from '../frontend/views/register/__GalleryUsaha.vue'

export default {
  name: 'FormPilihJenisUsaha',
  components: {
    GalleryUsaha,
  },
  mixins: [table],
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
  inject: ["getParentValidator"],
  data() {
    let vm = this
    return {
      rowSelected : true,
      loading: false,
      modes: ['multi', 'single', 'range'],
      stickyHeader: true,
      styleObject: {
        color: 'black',
        fontSize: '9pt',
      },
      fields: [
        {
          key: 'nomor',
          label: '#',
          sortable: true,
          // class: 'w-1'
        },
        {
          key: 'pilih',
          label: 'Pilih',
          sortable: true,
          // class: 'w-5'
        },
        {
          key: 'kategori',
          label: 'Kategori',
          // class: 'w-5 fs-md',
          sortable: true
        },
        {
          key: 'jenis_usaha',
          label: 'Jenis Usaha',
          // class: 'w-25 fs-md',
          sortable: true
        },
        {
          key: 'deskripsi',
          label: 'Deskripsi',
          class: 'w-25 fs-md',
          sortable: true
        },
        {
          key: 'skpd_pengampu',
          label: 'SKPD Pengampu',
          // class: 'w-25 fs-md',
          sortable: true
        },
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
      selected: {},
      showGalery: false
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
    isMobile() {
      if(this.$mq=='tablet' || this.$mq=='mobile') {
        return true;
      }
      return false;
    },

  },
  watch: {},
  async created() {
    //get api to jenis usaha kbli to items
    // await this.getJenisUsaha()
    this.$validator = this.getParentValidator
  },
  mounted() {
    // Set the initial number of items
    this.totalRows = this.items.length
  },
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
    checkItemSelected(item) {
      return _.isEqual(this.selected, item)
    },
    onRowSelected(items) {
      this.selected = items
      this.model.jenis_usaha = items
      this.$emit('input', {data:items, type:'jenis_usaha'})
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
  font-weight: normal;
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

.fs-md {
  font-size:.88rem
}
.w-1 {
  width: 1%;
}
.w-5 {
  width: 5%;
}
</style>


