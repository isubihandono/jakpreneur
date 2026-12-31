<template>
  <div>
    <b-card no-body>
      <template slot="header">
        <h3 class="card-title px-0">
          Daftar Perizinan Sertifikasi yang akan diselenggarakan
        </h3>
        <div class="card-options">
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
      <b-card-body class="p-0">
        <ve-loading
          :active="loading"
          :is-full-screen="false"
          spinner="spinner"
          color="#f46a46"
          size="65"
        ></ve-loading>
        <b-datatables
          ref="datasource"
          @context-changed="onContextChanged"
          search-route="admin.facility.searchAngkatan"
          :args-route="{ status: selectedFilter ? selectedFilter.value : null }"
          :length-change="true"
          :paging="true"
          :infos="true"
          :search="true"
          :export-data="false"
          :selected.sync="selected"
        >
          <template slot>
            <div
              no-gutters
              class="d-flex justify-content-end align-items-center mt-n3 mb-3"
            >
              <b-dropdown
                size="md"
                id="dropdown-right"
                right
                pill
                variant="outline-muted"
                class="mb-2"
              >
                <template slot="text">
                  <span class="small pl-1 pr-3"
                  ><i class="fe fe-filter"></i>
                    {{
                      selectedFilter
                        ? selectedFilter.value
                          ? selectedFilter.text
                          : 'Filter'
                        : null
                    }}
                  </span>
                </template>
                <template v-for="(filter, idx) in filters">
                  <b-dropdown-item
                    :active="filter == selectedFilter"
                    :key="idx"
                    @click="setFilter(filter)"
                  >{{ filter.text }}</b-dropdown-item
                  >
                </template>
              </b-dropdown>
            </div>
          </template>
          <b-table
            ref="datatable"
            striped
            bordered
            show-empty
            responsive
            no-local-sorting
            :stacked="stacked"
            :empty-text="$t('labels.datatables.no_results')"
            :empty-filtered-text="$t('labels.datatables.no_matched_results')"
            :fields="fields"
            :items="dataLoadProvider"
            sort-by="created_at"
            :sort-desc="true"
            v-model="showedItems"
          >
            <template slot="HEAD_checkbox" slot-scope="data">
              <b-form-checkbox
                :value="true"
                @click.native.stop
                @change="checkedAll($event)"
              ></b-form-checkbox>
            </template>
            <template slot="checkbox" slot-scope="row">
              <b-form-checkbox
                class="selector"
                :value="row.item.id"
                v-model="selected"
              ></b-form-checkbox>
            </template>
            <template slot="nomor" slot-scope="row">
              <span>{{ getRowNumber(row.index) }}</span>
            </template>
            <template slot="banner" slot-scope="row">
              <b-img :src="row.item.thumbnail_image_path" fluid></b-img>
            </template>
            <template slot="jadwal" slot-scope="row">
              <div class="mb-2" v-if="row.item.jadwal_pendaftaran_mulai">
                <div class="font-weight-bold small mb-0 text-dark">
                  Jadwal Pendaftaran
                </div>
                <small>
                  {{ row.item.jadwal_pendaftaran_mulai | formatDateNoTime }} s/d
                  {{ row.item.jadwal_pendaftaran_selesai | formatDateNoTime }}
                </small>
              </div>
            </template>
            <template slot="actions" slot-scope="row">
              <b-button
                v-if="row.item.jumlah_peserta != row.item.kuota_terpakai"
                :disabled = "disabled(model.profilUsaha)"
                size="sm"
                variant="info"
                :to="{
                  name: 'sertifikasi_halal_create',
                  params: {
                    id: row.item.id
                  }
                }"
                v-b-tooltip.hover
                title="Daftar"
                class="mr-1"
                style="color: white !important;"
              >
                Daftar
              </b-button>
              <b-button
                v-if="row.item.jumlah_peserta == row.item.kuota_terpakai"
                size="sm"
                variant="danger"
                v-b-tooltip.hover
                disabled
                class="mr-1"
                style="color: white !important;"
              >
                FULL BOOKED
              </b-button>
            </template>
          </b-table>
        </b-datatables>
      </b-card-body>
    </b-card>
  </div>
</template>

<script>
import table from '../../mixins/table'

export default {
  name: 'SertifikasiAkan',
  mixins: [table],
  data() {
    return {
      loading:false,
      username:this.$app.user.username,
      modelName: 'sertifikasi',
      resourceRoute: 'sertifikasi',
      model:{
        profilUsaha:false,
      },
      fields: [
        { key: 'nomor', label: '#' },
        {
          // photo
          key: 'kegiatan_fasilitas.nama',
          label: 'Nama Fasilitasi',
          class: 'text-center'
        },
        {
          key: 'banner',
          label: 'Banner',
          sortable: true
        },
        {
          key: 'description',
          label: 'Deskripsi',
          class: 'text-center',
          sortable: true
        },
        {
          key: 'jadwal',
          label: 'Jadwal',
          sortable: true
        },
        {
          // ponsel
          key: 'jumlah_peserta',
          label: 'Kuota',
          class: 'text-center',
          sortable: true
        },
        {
          // ponsel
          key: 'kuota_terpakai',
          label: 'Kuota Terpakai',
          class: 'text-center',
          sortable: true
        },
        { key: 'actions', label: this.$t('labels.actions'), class: 'nowrap' }
      ],
      actions: null,
      selectedFilter: 'Pilih Filter',
      filters: [
        {
          value: null,
          text: 'SEMUA'
        },
        {
          value: 490,
          text: 'Halal'
        },
        {
          value: 492,
          text: 'HKI dan Desain Kemasan'
        },
        {
          value: 494,
          text: 'Izin Edar Makanan'
        }
      ]
    }
  },
  created(){
    this.cekProfilUsaha()
  },
  methods: {
    setFilter(item) {
      this.selectedFilter = item
      this.onContextChanged()
    },

    async cekProfilUsaha(){
      //return true
      vm.$http
        .get(vm.$app.route('admin.facility.cekProfilUsaha', { id: this.username }))
        .then(res => {
          this.model.profilUsaha= res.data.profil_usaha          
        })
        
    },

    disabled(data){
      return data
    }
  }
}
</script>
