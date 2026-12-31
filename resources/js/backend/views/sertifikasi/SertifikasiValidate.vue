<template>
    <div>
      <b-card>
        <template slot="header">
          <h3 class="card-title">Validasi Perizinan Sertifikasi</h3>
  
          <div class="card-options">
            <b-button
              v-if="this.$app.profil.skpd.is_skpd == 1"
              :to="{ name: 'pengumuman_create' }"
              variant="success"
              class="btn-pill mr-1"
              size="sm"
              v-b-tooltip.hover
              title="Tambah Sertifikasi"
            >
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
            search-route="admin.facility.search"
            delete-route="admin.facility.destroyPengumuman"
            action-route="admin.event.batch_action"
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
              sort-by="ref_fasilitas.created_at"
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
              <template slot="tahun" slot-scope="row">
                <span>
                  {{ row.item.tahun }}
                </span>
              </template>
              <template slot="image_banner" slot-scope="row">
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
              <!-- <template slot="active" slot-scope="row">
              <c-switch :checked="row.value" @change="onActiveToggle(row.item.slug_path)"></c-switch>
            </template> -->
              <template slot="actions" slot-scope="row">
                <b-button
                v-if="$app.profil.skpd.is_skpd == 1"
                  size="sm"
                  variant="primary"
                  :to="{
                    name: 'sertifikasi_edit',
                    params: { id: row.item.slug_path }
                  }"
                  v-b-tooltip.hover
                  :title="$t('buttons.edit')"
                  :disabled="row.item.is_validated === 1"
                  class="mr-1"
                >
                  <i class="fe fe-edit"></i>
                </b-button>
                <b-button
                 v-if="$app.profil.skpd.is_skpd == 1"
                  size="sm"
                  variant="danger"
                  v-b-tooltip.hover
                  :title="$t('buttons.delete')"
                  :disabled="row.item.is_validated === 1"
                  @click.stop="
                    row.item.is_validated !== 1
                      ? onDelete(row.item.slug_path)
                      : ''
                  "
                >
                  <i class="fe fe-trash"></i>
                </b-button>
                <b-button
              v-if="$app.profil.skpd.is_skpd == 0"
                size="sm"
                variant="primary"
                title="Lihat Pelatihan Angkatan"
                class="mr-1"
                @click="showAngkatan(row.item.id)"
                ><i class="fe fe-list"></i
              ></b-button>
              </template>
            </b-table>
          </b-datatables>
          <b-modal v-model="modalAngkatan" hide-footer size="xl">
            <modal-angkatan :idFasilitas="fasilitas_id"></modal-angkatan>
          </b-modal>
        </b-card-body>
      </b-card>
    </div>
  </template>
  
  <script>
  import table from '../../mixins/table'
  export default {
    name: 'Sertifikasi',
    components: {
      modalAngkatan: () =>
        import(
          '@/backend/views/pendamping/sertifikasi-peserta/ModalAngkatanSertifikasi.vue'
        )
    },
    filters: {
      uppercase: function(value) {
        if (!value) return ''
        value = value.toString()
        return value.toUpperCase()
      }
    },
    mixins: [table],
    data() {
      return {
        loading: false,
        modelName: 'sertifikasi',
        resourceRoute: 'sertifikasi',
        fasilitas_id: null,
        modalAngkatan: false,
        fields: [
          { key: 'actions', label: this.$t('labels.actions'), class: 'nowrap' },
          // { key: 'checkbox' },
          { key: 'nomor', label: '#' },
          {
            key: 'kegiatan_fasilitas.nama',
            label: 'Nama Fasilitasi',
            class: 'text-center'
          },
          {
            key: 'description',
            label: 'Deskripsi',
            class: 'text-center',
            sortable: true
          },
          {
            key: 'image_banner',
            label: 'Banner',
            sortable: false
          },
          {
            key: 'jadwal',
            label: 'Jadwal',
            sortable: true
          },
          {
            key: 'jumlah_peserta',
            label: 'Kuota',
            sortable: false
          }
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
            text: 'Hak Merek'
          },
          {
            value: 493,
            text: 'Design Kemasan'
          },
          {
            value: 494,
            text: 'Izin Edar Makanan'
          }
        ]
      }
    },
    watch: {
      checkPenyelenggara: function() {}
    },
    
    methods: {
      mapPendamping(data) {
        let pendamping = _.map(data, function(el) {
          return el.nama + ' (' + el.idphl + ')'
        })
        return pendamping.join()
      },
      setFilter(item) {
        this.selectedFilter = item
        this.onContextChanged()
      },
      async showAngkatan(data) {
        this.modalAngkatan = true
        this.fasilitas_id = data
      },
    }
  }
  </script>
  