<template>
  <div>
    <b-card no-body class="m-0">
      <template slot="header">
        <h3 class="card-title px-0">
          Daftar Peserta Jakpreneur
        </h3>
        <div class="card-options">
          <b-button
            size="sm"
            class="btn-pill btn-youtube mr-3"
            v-b-tooltip.hover
            title="Refresh Data"
            @click="reloadData()"
          >
            <i class="fe fe-refresh-cw"></i>
          </b-button>
          <b-button
            size="sm"
            class="btn-pill btn-youtube mr-1"
            v-b-tooltip.hover
            title="Close Daftar Peserta"
            @click="$emit('cancelled', true)"
          >
            <i class="fe fe-x"></i>
          </b-button>
        </div>
      </template>
      <b-card-body class="p-0">
        <ve-loading
          :active="loading"
          :is-full-screen="false"
          spinner="spinner"
          color="#f46a46"
          size="65"
        ></ve-loading>
        <b-navbar toggleable="sm" type="light" variant="white">
          <b-navbar-toggle target="nav-collapse"></b-navbar-toggle>

          <b-collapse id="nav-collapse" is-nav>
            <!-- Right aligned nav items -->
            <b-navbar-nav class="ml-auto">
              <b-nav-form @submit.prevent>
                <b-form-input
                  size="sm"
                  class="mr-sm-2"
                  placeholder="Search"
                  v-model="searchText"
                  @keyup.enter="searchData"
                ></b-form-input>
                <b-button
                  size="sm"
                  class="my-2 my-sm-0 btn-google"
                  @click.stop="searchData"
                >
                  Search
                </b-button>
              </b-nav-form>
            </b-navbar-nav>
          </b-collapse>
        </b-navbar>
        <b-table
          ref="selectorPeserta"
          striped
          bordered
          show-empty
          no-local-sorting
          :stacked="stacked"
          :empty-text="$t('labels.datatables.no_results')"
          :empty-filtered-text="$t('labels.datatables.no_matched_results')"
          :fields="fields"
          :items="dataItems"
          :select-mode="selectMode"
          responsive="sm"
          v-model="showedItems"
        >
          <template slot="HEAD_checkbox" slot-scope="row">
            <b-form-checkbox
              v-if="selectMode == 'multi'"
              :value="true"
              @click.native.stop
              @change="checkedAll($event)"
            ></b-form-checkbox>
            <span v-else> Pilih </span>
          </template>
          <template slot="checkbox" slot-scope="row">
            <div v-if="row.item.is_pkt">
              <b-form-checkbox
                v-if="selectMode == 'multi'"
                class="selector"
                :value="row.item.id"
                v-model="selected"
                :disabled=reaktivasiDisabled(row.item)
              ></b-form-checkbox>
              <b-form-radio
                v-else
                :value="row.item.id"
                v-model="selected"
              ></b-form-radio>
            </div>
          </template>
          <template slot="nomor" slot-scope="row">
            <span>{{
              row.index + 1 + (pagination.page - 1) * pagination.perPage
            }}</span>
          </template>
          <template slot="photo" slot-scope="row">
            <b-img fluid :src="row.item.photo" width="96"></b-img>
          </template>
          <template slot="nama" slot-scope="row">
            <h5>
              {{ row.item.nama }}
            </h5>
            <p class="m-0">NIK: {{ row.item.nik }}</p>
          </template>
          <template slot="alamat" slot-scope="row">
            <span> {{ getAlamat(row.item) }} </span>
          </template>
          <template slot="ktp_jakarta" slot-scope="row">
            <i v-if="row.value == '1'" class="fe fe-check-circle"></i>
            <i v-else class="fe fe-x-circle"></i>
          </template>
          <template slot="is_pkt" slot-scope="row">
            <i v-if="row.value" class="fe fe-check-circle"></i>
            <i v-else class="fe fe-x-circle"></i>
          </template>
          <template slot="reaktivasi" slot-scope="row">
            <i v-if="row.item.reaktivasi == '1' && row.item.form_reaktivasi == '0'" class="fe fe-check-circle"></i>
            <i v-else class="fe fe-x-circle"></i>
          </template>
          <template slot="created_at" slot-scope="row">
            <span> {{ row.item.created_at }} </span>
          </template>
          <template slot="actions" slot-scope="row">
            <b-button
              size="sm"
              variant="danger"
              @click.stop="deletePeserta(row.item)"
            >
              <i class="fe fe-trash"></i>
            </b-button>
          </template>
        </b-table>
      </b-card-body>
      <b-card-footer>
        <b-pagination
          v-if="pagination.total > pagination.perPage"
          :total-rows="pagination.total"
          :per-page="pagination.perPage"
          v-model="pagination.page"
          class="justify-content-center"
          @input="gantiPage"
        ></b-pagination>
        <b-button
          size="sm"
          variant="danger"
          class="float-left"
          @click.stop="$emit('cancelled', true)"
        >
          Batal
        </b-button>
        <b-button
          size="sm"
          variant="success"
          class="float-right"
          :disabled="selected.length <= 0"
          @click.stop="$emit('submitted', selected)"
        >
          Pilih
        </b-button>
      </b-card-footer>
    </b-card>
  </div>
</template>

<script>
import { createNamespacedHelpers } from 'vuex'
const appStore = createNamespacedHelpers('app')
const pesertaStore = createNamespacedHelpers('pesertaselector')

export default {
  name: 'SelectorPeserta',
  props: {
    skpd: {
      //filter by skpd
      type: Object,
      default: () => {},
      required: false
    },
    selectMode: {
      type: String,
      default: 'multi' //multi, single, range
    }
  },
  data() {
    return {
      stacked: false,
      searchText: '',
      selected: null,
      showedItems: [],
      selectedAll: false,
      fields: [
        { key: 'checkbox', label: 'Pilih', class: 'text-center nowrap' },
        { key: 'nomor', label: '#' },
        {
          key: 'photo',
          label: 'Foto',
          class: 'text-center',
          sortable: false
        },
        {
          key: 'nama',
          label: 'Nama Peserta',
          class: 'text-left',
          sortable: true
        },
        {
          key: 'alamat',
          label: 'Alamat',
          class: 'text-left',
          sortable: true
        },
        {
          key: 'ktp_jakarta',
          label: 'KTP Jakarta',
          class: 'text-center',
          sortable: false
        },
        {
          key: 'is_pkt',
          label: 'Mendaftar PKT',
          class: 'text-center',
          sortable: true
        },
        {
          key: 'reaktivasi',
          label: 'Reaktivasi',
          class: 'text-center',
          sortable: true
        }
      ]
    }
  },
  computed: {
    ...appStore.mapGetters({
      getStackedStatus: 'getStackedView'
    }),
    ...pesertaStore.mapState({
      dataItems: 'items',
      loading: 'loading',
      pagination: 'pagination'
    })
  },
  created() {
    //jika masih kosong ambil data dari server
    if (_.isEmpty(this.dataItems)) this.reloadData()
    if (this.selectMode == 'multi') this.selected = []
    if (this.selectMode == 'single') this.selected = {}
  },
  mounted() {
    this.stacked = this.getStackedStatus
  },
  methods: {
    ...pesertaStore.mapActions({
      getDataList: 'queryItems'
    }),
    ...pesertaStore.mapMutations({
      setPage: 'setPage',
      setPerPage: 'setItemsPerPage'
    }),

    reaktivasiDisabled(item){
      if (item.reaktivasi == '1' && item.form_reaktivasi == '0') {
        return false
      } else {
        return true
      }
    },

    checkedAll(e) {
      if (e) {
        this.selectAllRows()
      } else {
        this.clearSelected()
      }
    },
    selectAllRows() {
      this.showedItems.forEach(item => {
        if (item.is_pkt) {
          this.selected.push(item.id)
        }
      })
    },
    clearSelected() {
      this.selected = []
    },
    getAlamat(item) {
      let alamat = item.alamat + ' RT ' + item.no_rt + ' RW ' + item.no_rw
      if (item.domisili_ktp) {
        alamat +=
          ', Kel. ' +
          item.kelurahan +
          ', Kec. ' +
          item.kecamatan +
          ', ' +
          item.kabupaten +
          ' ' +
          _.defaultTo(item.kode_pos, '')
      } else {
        alamat =
          item.domisili_alamat +
          ' RT ' +
          item.domisili_rt +
          ' RW ' +
          item.domisili_rw +
          ', Kel. ' +
          item.domisili_kelurahan +
          ', Kec. ' +
          item.domisili_kecamatan +
          ', ' +
          item.domisili_kabupaten +
          ', ' +
          item.domisili_provinsi +
          ' ' +
          _.defaultTo(item.domisili_kodepos, '')
      }
      return alamat
    },
    gantiPage(item) {
      this.setPage(item)
      this.reloadData()
    },
    reloadData() {
      this.getDataList({
        skpd_id: _.get(this.skpd, 'id'),
        search: this.searchText
      })
    },
    searchData() {
      this.reloadData()
    }

  }
}
</script>
<style lang="css">
.modal-body {
  padding: 0;
}
</style>
