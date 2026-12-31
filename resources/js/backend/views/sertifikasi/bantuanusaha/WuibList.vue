<template>
  <div>
    <ve-loading
      :active="loading"
      :is-full-screen="false"
      spinner="spinner"
      color="#f46a46"
      size="65"
    ></ve-loading>
    <b-card>
      <template slot="header">
        <h3 class="card-title">Daftar Pelatihan WUIB</h3>

        <div class="card-options">
          <b-button
            :to="{ name: 'wuib_create' }"
            variant="success"
            class="btn-pill mr-1"
            size="sm"
            v-b-tooltip.hover
            title="Tambah Pelatihan Wuib"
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
      <b-datatables
        ref="datasource"
        @context-changed="onContextChanged"
        search-route="admin.pelatihan-wuib.search"
        delete-route="admin.pelatihan-wuib.destroyPelatihan"
        action-route="admin.event.batch_action"
        :args-route="{ status: selectedFilter ? selectedFilter.value : null }"
        :length-change="true"
        :paging="true"
        :infos="true"
        :search="true"
        :export-data="true"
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
          :empty-text="$t('labels.datatables.no_results')"
          :empty-filtered-text="$t('labels.datatables.no_matched_results')"
          :fields="fields"
          :items="dataLoadProvider"
          sort-by="ref_fasilitas_wuib.created_at"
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
          <template slot="nama_pelatihan" slot-scope="row">
            <span>
              {{ row.item.nama_pelatihan }}
            </span>
          </template>
          <template slot="spesifikasi" slot-scope="row">
            <div class="mb-2">
              <div class="font-weight-bold small mb-0 text-dark">
                Jenis Usaha
              </div>
              <small>
                {{ row.item.jenis_usaha_detail.nama }}
              </small>
              <div class="font-weight-bold small mb-0 text-dark">
                Jenis Barang
              </div>
              <small>
                {{ row.item.jenis_barang }}
              </small>
            </div>
            <h6
              v-b-toggle="'collapse-spesifikasi-' + row.item.slug_path"
              style="cursor: pointer"
            >
              <b-badge variant="light">
                Lihat Detail <i class="fe fe-chevron-down"></i>
              </b-badge>
            </h6>
            <!-- <b-collapse
              :id="`collapse-spesifikasi-${row.item.slug_path}`"
              class="collapse-spesifikasi mt-2"
            >
              <b-list-group>
                <b-list-group-item style="border: transparent">
                  <div class="font-weight-bold small mb-0 text-dark">
                    Jenis Barang 2
                  </div>
                  <small>
                    {{ row.item.nama_barang_detail.nama_barang }}
                  </small>
                </b-list-group-item>
              </b-list-group>
            </b-collapse> -->
          </template>
          <template slot="jadwal" slot-scope="row">
            <div class="mb-2">
              <div class="font-weight-bold small mb-0 text-dark">
                Jadwal Pendaftaran
              </div>
              <small>
                {{ row.item.tanggal_mulai_pendaftaran | formatDateNoTime }} s/d
                {{ row.item.tanggal_selesai_pendaftaran | formatDateNoTime }}
              </small>
            </div>
          </template>
          <template slot="image_banner" slot-scope="row">
            <b-img :src="row.item.thumbnail_image_path" fluid></b-img>
          </template>
          <template slot="dibuat" slot-scope="row">
            <div class="mb-2">
              <div class="font-weight-bold small mb-0 text-dark">Nama</div>
              <small>
                {{ row.item.nama_admin }}
              </small>
              <div class="font-weight-bold small mb-0 text-dark">Tanggal</div>
              <small>
                {{ row.item.created_at }}
              </small>
            </div>
          </template>
          <template slot="penanggung_jawab" slot-scope="row">
            <div class="mb-2">
              <div class="font-weight-bold small mb-0 text-dark">Nama</div>
              <small>
                {{ row.item.penanggung_jawab }}
              </small>
              <div class="font-weight-bold small mb-0 text-dark">Ponsel</div>
              <small>
                {{ row.item.ponsel_pj }}
              </small>
            </div>
          </template>

          <template slot="status" slot-scope="row">
            <div class="mb-2">
              <div class="font-weight-bold small mb-0 text-dark">
                Pendaftaran
              </div>
              <b-badge variant="info">
                {{ row.item.status }}
              </b-badge>
              <h6
                v-b-toggle="'collapse-kecamatan-' + row.item.slug_path"
                style="cursor:pointer;"
              >
                <b-badge variant="light">
                  Lihat Kecamatan <i class="fe fe-chevron-down"></i>
                </b-badge>
              </h6>
              <b-collapse
                :id="`collapse-kecamatan-${row.item.slug_path}`"
                class="collapse-kecamatan mt-2"
              >
                <b-list-group>
                  <template v-for="(kec, key) in row.item.kecamatan_name">
                    <b-list-group-item style="border: transparent;" :key="key">
                      <h5 :key="key">
                        <span class="badge p-2 badge-success badge-pill">{{
                          kec.nama
                        }}</span>
                      </h5>
                    </b-list-group-item>
                  </template>
                </b-list-group>
              </b-collapse>
            </div>
          </template>
          <template slot="actions" slot-scope="row">
            <b-button
              v-if="row.item.can_edit && !$app.user.is_super_admin"
              size="sm"
              variant="primary"
              :to="{
                name: 'wuib_edit',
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
              v-if="row.item.can_delete && !$app.user.is_super_admin"
              size="sm"
              variant="danger"
              v-b-tooltip.hover
              :title="$t('buttons.delete')"
              :disabled="
                row.item.kuota_terpakai > 0 && row.item.angkatan_terpakai > 0
              "
              @click.stop="onDelete(row.item.slug_path)"
            >
              <i class="fe fe-trash"></i>
            </b-button>
            <b-button
              size="sm"
              variant="primary"
              v-b-tooltip.hover
              title="Lihat Pelatihan Angkatan Wuib"
              class="mr-1"
              @click="showAngkatan(row.item)"
              ><i class="fe fe-list"></i
            ></b-button>
          </template>
        </b-table>
      </b-datatables>
      <b-modal
        v-if="modalAngkatan"
        v-model="modalAngkatan"
        hide-footer
        size="xl"
      >
        <modal-angkatan :slug-pelatihan="slugPelatihan"></modal-angkatan>
      </b-modal>
    </b-card>
  </div>
</template>

<script>
import table from '../../../mixins/table'
import form from '../../../mixins/form'
import moment from 'moment'
import _ from 'lodash'
export default {
  name: 'WuibList',
  components: {
    modalAngkatan: () =>
      import('@/backend/views/pendamping/_partWuib/modalAngkatan.vue')
  },
  filters: {
    uppercase: function(value) {
      if (!value) return ''
      value = value.toString()
      return value.toUpperCase()
    }
  },
  mixins: [table, form],
  data() {
    return {
      modalAngkatan: false,
      slugPelatihan: null,
      loading: false,
      modelName: 'wuib',
      showForm: false,
      slugPath: null,
      resourceRoute: 'wuib',
      fields: [
        { key: 'actions', label: this.$t('labels.actions'), class: 'nowrap' },
        // { key: 'checkbox' },
        { key: 'nomor', label: '#' },
        {
          key: 'nama_pelatihan',
          label: 'Nama Pelatihan',
          sortable: true,
          thStyle: 'width: 20%'
        },
        {
          key: 'spesifikasi',
          label: 'Spesifikasi',
          sortable: true,
          thStyle: 'width: 15%'
        },
        {
          key: 'image_banner',
          label: 'Banner',
          sortable: false
        },
        {
          key: 'jadwal',
          label: 'Jadwal',
          sortable: true,
          thStyle: 'width: 20%'
        },
        {
          key: 'penanggung_jawab',
          label: 'Penanggung Jawab',
          sortable: true,
          thStyle: 'width: 15%'
        },
        {
          key: 'status',
          label: 'Status',
          sortable: true,
          thStyle: 'width: 15%'
        },
        {
          key: 'kuota_peserta',
          label: 'Kuota',
          sortable: false
        },
        {
          key: 'kuota_terpakai',
          label: 'Kuota Terpakai',
          sortable: false
        },
        {
          key: 'dibuat',
          label: 'Di Buat',
          sortable: false
        }
        // {
        //   key: 'sisa_peserta',
        //   label: 'Sisa Peserta',
        //   sortable: false,
        // },
      ],
      actions: null,
      selectedFilter: 'Pilih Filter',
      filters: [
        {
          value: null,
          text: 'Semua'
        },
        {
          value: 'pemberkasan_berjalan',
          text: 'Pemberkasan Berjalan'
        },
        {
          value: 'pemberkasan_selesai',
          text: 'Pemberkasan Selesai'
        },
        {
          value: 'pelatihan_berlajalan',
          text: 'Pelatihan Berjalan'
        },
        {
          value: 'pelatihan_selesai',
          text: 'Pelatihan Selesai'
        }
      ]
    }
  },
  watch: {
    checkPenyelenggara: function() {}
  },
  methods: {
    showAngkatan(data) {
      this.modalAngkatan = true
      this.slugPelatihan = data
    },
    mapPendamping(data) {
      let pendamping = _.map(data, function(el) {
        return el.nama + ' (' + el.idphl + ')'
      })
      return pendamping.join()
    },
    setFilter(item) {
      this.selectedFilter = item
      this.onContextChanged()
    }
  }
}
</script>

<style scoped>
.card .card {
  box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
  -webkit-box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
  margin: 0;
}

.card .card .card-body {
  padding: 0.75rem 0.75rem;
}
.b-radius {
  border-radius: 1rem;
}
.btn,
.btn:hover {
  color: white !important;
}
.people-label {
  font-size: 0.7rem;
  font-weight: bold;
}
.skpd-small {
  font-size: 0.66rem;
}
</style>
<!-- <style lang="scss">
#collapse-kecamatan {
  .list-group-item {
    padding: 0.4rem 0.5rem;
    border: transparent!;
  }
}
</style> -->
