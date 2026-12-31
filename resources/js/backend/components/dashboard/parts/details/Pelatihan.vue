<template>
  <div>
    <div class="d-flex justify-content-center align-self-center">
      <div class="flex-grow-1 text-center align-self-center">
        <img :src="`/assets/jakpreneur/tahapan/2.svg`" width="90px" class="align-self-center">
        <div class="align-self-center title title-fasilitas text-uppercase">
          Pelatihan
        </div>
      </div>
      <div class="ml-auto">
        <b-dropdown
          v-if="!$app.user.is_admin_bpk"
          size="sm"
          class="mt-n1 mb-0"
          right
          no-caret
          variant="link"
          toggle-class="text-decoration-none"
        >
          <template slot="text">
            <b-button variant="light" class="mr-n2 btn-more x-close" pill v-b-tooltip.hover title="Export"><i class="fe fe-more-vertical"></i></b-button>
          </template>
          <b-dropdown-item-button @click.prevent="beforeExport('pelatihan-apbd')">
            <span>
              <i class="fe fe-download"></i> Export APBD
            </span>
          </b-dropdown-item-button>
          <b-dropdown-item-button @click.prevent="beforeExport('pelatihan-kolaborasi')">
            <span>
              <i class="fe fe-download"></i> Export Kolaborasi
            </span>
          </b-dropdown-item-button>
          <b-dropdown-item-button @click.prevent="beforeExport('pelatihan-wuib')">
            <span>
              <i class="fe fe-download"></i> Export WUIB
            </span>
          </b-dropdown-item-button>
          <b-dropdown-item-button @click.prevent="beforeExport('pelatihan-dilaksanakan')">
            <span>
              <i class="fe fe-download"></i> Export Nama Pelatihan
            </span>
          </b-dropdown-item-button>
          <b-dropdown-item-button @click.prevent="exportPesertaPelatihanHasNoDetail">
            <span>
              <i class="fe fe-download"></i> Export Peserta Pelathian Tidak Punya Detail
            </span>
          </b-dropdown-item-button>
        </b-dropdown>
      </div>
    </div>
    <div class="line-divider w-75 mx-auto"></div>
    <div class="realisasi d-flex flex-wrap no-gutter mt-4">
      <b-col cols="6" lg="4" class="text-center">
        <div class="mb-4 title medium">Realisasi Pelatihan APBD</div>
        <loading
          v-if="loadingApbd"
          :loading="loadingApbd"
          :counts="1"
          class="mt-n4"
          width="700"
          height="620"
          type="single-full2">
        </loading>
        <template v-else>
          <chart
            :options="seriesAPBD"
            :init-options="initOptions"
            ref="seriesAPBD"
            :theme="theme"
            autoresize
          ></chart>
        </template>
      </b-col>
      <b-col cols="6" lg="4" class="text-center">
        <div class="mb-4 title medium">Realisasi Pelatihan Kolaborasi</div>
        <loading
          v-if="loadingKolaborasi"
          :loading="loadingKolaborasi"
          :counts="1"
          class="mt-n4"
          width="700"
          height="620"
          type="single-full2">
        </loading>
        <template v-else>
          <chart
            :options="seriesKolaborasi"
            :init-options="initOptions"
            ref="seriesKolaborasi"
            :theme="theme"
            autoresize
          ></chart>
        </template>
      </b-col>
      <b-col cols="6" lg="4" class="text-center">
        <div class="mb-4 title medium">Realisasi Pelatihan WUIB</div>
        <loading
          v-if="loadingWuib"
          :loading="loadingWuib"
          :counts="1"
          class="mt-n4"
          width="700"
          height="620"
          type="single-full2">
        </loading>
        <template v-else>
          <chart
            :options="seriesWuib"
            :init-options="initOptions"
            ref="seriesWuib"
            :theme="theme"
            autoresize
          ></chart>
        </template>
      </b-col>
      <b-col cols="12" lg="12" class="text-center">
        <div :class="`mb-4 title medium ${loadingDilaksanakan ? 'mt-4' : ''}`">Pelatihan yang telah dilaksanakan</div>
        <loading
          v-if="loadingDilaksanakan"
          :loading="loadingDilaksanakan"
          :counts="1"
          class="mt-n4"
          width="700"
          height="335"
          type="single-full2">
        </loading>
        <template v-else>
          <chart
            :options="seriesPelatihan"
            :init-options="initOptions"
            ref="seriesPelatihan"
            :theme="theme"
            autoresize
          ></chart>
        </template>
      </b-col>
      <div class="line-divider w-75 mx-auto"></div>
      <b-col cols="12" lg="12" class="text-center">
        <div :class="`mb-4 title medium ${loadingDilaksanakan ? 'mt-4' : ''}`">Tiap Bulan Di Masing-masing SKPD</div>
        <div class="mb-6">
          <h6 class="text-left"><i class="fe fe-grid"></i> Pelatihan APBD</h6>
          <table-per-month route-url="admin.dashboard.pelatihan_apbd_tiap_bulan"></table-per-month>
        </div>
        <div class="mb-6">
          <h6 class="text-left"><i class="fe fe-grid"></i> Peserta Pelatihan APBD</h6>
          <table-per-month route-url="admin.dashboard.peserta_pelatihan_apbd_tiap_bulan"></table-per-month>
        </div>
        <div class="line-divider w-75 mx-auto"></div>
        <div class="mt-6">
          <h6 class="text-left"><i class="fe fe-grid"></i> Pelatihan Kolaborasi</h6>
          <table-per-month route-url="admin.dashboard.pelatihan_kolaborasi_tiap_bulan"></table-per-month>
        </div>
        <div class="mt-6">
          <h6 class="text-left"><i class="fe fe-grid"></i> Peserta Pelatihan Kolaborasi</h6>
          <table-per-month route-url="admin.dashboard.peserta_pelatihan_kolaborasi_tiap_bulan"></table-per-month>
        </div>
        <div class="line-divider w-75 mx-auto"></div>
        <div class="mt-6">
          <h6 class="text-left"><i class="fe fe-grid"></i> Pelatihan WUIB</h6>
          <table-per-month route-url="admin.dashboard.pelatihan_wuib_tiap_bulan"></table-per-month>
        </div>
        <div class="mt-6">
          <h6 class="text-left"><i class="fe fe-grid"></i> Peserta Pelatihan WUIB</h6>
          <table-per-month route-url="admin.dashboard.peserta_pelatihan_wuib_tiap_bulan"></table-per-month>
        </div>
      </b-col>
      <br><br>
      <!-- ================================= -->
      <!-- Start For Chart Peserta Pelatihan Has No Details -->
      <div class="line-divider w-75 mx-auto"></div>
      <b-col cols="12" lg="12" class="text-center">
        <div class="mb-4 title medium">Peserta Pelatihan Tidak Punya Detail</div>
        <loading
          v-if="loadingHasNoDetails"
          :loading="loadingHasNoDetails"
          :counts="1"
          class="mt-n4"
          width="700"
          height="335"
          type="single-full2"
        ></loading>
        <template v-else>
          <chart
            :options="seriesPelatihanHasNoDetails"
            :init-options="initOptions"
            ref="seriesPelatihanHasNoDetails"
            :theme="theme"
            autoresize
          ></chart>
        </template>
      </b-col>
      <!-- End For Chart Peserta Pelatihan Has No Details -->
      <!-- ================================= -->
      <!-- ================================= -->
      <!-- Start For Table Peserta Pelatihan Has No Details -->
      <div class="line-divider w-75 mx-auto"></div>
      <b-col cols="12" lg="12" class="text-center">
        <div class="mb-4 title medium">Peserta Pelatihan Tidak Punya Detail Tiap Bulan</div>
        <div class="mb-6">
          <table-peserta-tidak-ada-detail route-url="admin.dashboard.pelatihan_tiap_bulan_has_no_details"></table-peserta-tidak-ada-detail>
        </div>
      </b-col>
      <!-- End For Table Peserta Pelatihan Has No Details -->
      <!-- ================================= -->

    </div>
    
    <!-- Start For Dashboard WUIB -->
    <!-- ================================= -->
    <div class="dashboard-jakpreneur">
      <b-row>
        <b-col lg="3" class="d-flex align-items-stretch">
          <b-card bg-variant="info" class="card2">
            <b-card-header class="h7 text-center"
              > Jumlah Kuota Peserta WUIB</b-card-header
            >
            <b-card-body class="text-center">
              <span class="text-nowrap font-weight-bold h3 text-margin">
                {{statistikData.kuota_peserta | numeral('0,0.')}} &nbsp; Kuota
              </span>
             
            </b-card-body>
          </b-card>

        </b-col>

        <b-col lg="9" md="9" sm="12">
          <b-card>
            <b-row no-gutters>
              <b-col lg="3" md="3" sm="6">
                <b-button
                  variant="outline-primary w-75 p-3 mb-1 success"
                  @click="FilterStatus('satu')"
                >
                  <div
                    class="d-flex justify-content-start align-content-center"
                  >
                    <div class="dashb-icon text-info">
                      <fa-icon icon="store-alt"></fa-icon>
                    </div>
                    <div class="pl-3 align-self-center flex-grow-1">
                      <div class="content-dashboard">
                        <div class="total-peserta mb-0">
                          {{ statistikData.tervalidasi_pedamping }}
                        </div>
                      </div>
                      <div class="title small">Tervalidasi Pedamping</div>
                    </div>
                  </div>
                </b-button>
              </b-col>

              <b-col lg="3" md="3" sm="6">
                <b-button
                  variant="outline-primary w-75 p-3 mb-1 success"
                  @click="FilterStatus('dua')"
                >
                  <div
                    class="d-flex justify-content-start align-content-center"
                  >
                    <div class="dashb-icon text-info">
                      <fa-icon icon="store-alt"></fa-icon>
                    </div>
                    <div class="pl-3 align-self-center flex-grow-1">
                      <div class="content-dashboard">
                        <div class="total-peserta mb-0">
                          {{ statistikData.tervalidasi_kasatpel }}
                        </div>
                      </div>
                      <div class="title small">Tervalidasi Kasatpel</div>
                    </div>
                  </div>
                </b-button>
              </b-col>

              <b-col lg="3" md="3" sm="6">
                <b-button
                  variant="outline-primary w-75 p-3 mb-1 success"
                  @click="FilterStatus('tiga')"
                >
                  <div
                    class="d-flex justify-content-start align-content-center"
                  >
                    <div class="dashb-icon text-info">
                      <fa-icon icon="store-alt"></fa-icon>
                    </div>
                    <div class="pl-3 align-self-center flex-grow-1">
                      <div class="content-dashboard">
                        <div class="total-peserta mb-0">
                          {{ statistikData.peserta_absensi }}
                        </div>
                      </div>
                      <div class="title small">Mengikuti Pelatihan</div>
                    </div>
                  </div>
                </b-button>
              </b-col>

              <b-col lg="3" md="3" sm="6">
                <b-button
                  variant="outline-primary w-75 p-3 mb-1 success"
                  @click="FilterStatus('empat')"
                >
                  <div
                    class="d-flex justify-content-start align-content-center"
                  >
                    <div class="dashb-icon text-info">
                      <fa-icon icon="store-alt"></fa-icon>
                    </div>
                    <div class="pl-3 align-self-center flex-grow-1">
                      <div class="content-dashboard">
                        <div class="total-peserta mb-0">
                          {{ statistikData.peserta_bantuan }}
                        </div>
                      </div>
                      <div class="title small">Penerima Bantuan</div>
                    </div>
                  </div>
                </b-button>
              </b-col>

            </b-row>
          </b-card>
        </b-col>

        

      </b-row>
    </div>

    <div class="dashboard-jakpreneur">
      <b-row>
        <b-col lg="3" class="d-flex align-items-stretch">
          <b-card bg-variant="success" class="card2">
            <b-card-header class="h7 text-center"
              > Jumlah Monitoring WUIB</b-card-header
            >
            <b-card-body class="text-center">
              <span class="text-nowrap font-weight-bold h3 text-margin">
                {{ statistikData2.jml_peserta_monitoring | numeral('0,0.') }} &nbsp; Peserta
              </span>
              
            </b-card-body>
          </b-card>
        </b-col>

        <b-col lg="9" md="9" sm="12">
          <b-card>
            <b-row no-gutters>
              <b-col lg="3" md="3" sm="6">
                <b-button
                  variant="outline-primary w-75 p-3 mb-1 success"
                  @click="FilterStatus('lima')"
                >
                  <div
                    class="d-flex justify-content-start align-content-center"
                  >
                    <div class="dashb-icon text-info">
                      <fa-icon icon="store-alt"></fa-icon>
                    </div>
                    <div class="pl-3 align-self-center flex-grow-1">
                      <div class="content-dashboard">
                        <div class="total-peserta mb-0">
                          {{ statistikData2.after_monitoring }}
                        </div>
                      </div>
                      
                      <div class="title small">Peserta Termonitoring</div>
                    </div>
                  </div>
                </b-button>
              </b-col>

              <b-col lg="3" md="3" sm="6">
                <b-button
                  variant="outline-primary w-75 p-3 mb-1 success"
                  @click="FilterStatus('enam')"
                >
                  <div
                    class="d-flex justify-content-start align-content-center"
                  >
                    <div class="dashb-icon text-info">
                      <fa-icon icon="store-alt"></fa-icon>
                    </div>
                    <div class="pl-3 align-self-center flex-grow-1">
                      <div class="content-dashboard">
                        <div class="total-peserta mb-0">
                          {{ statistikData2.before_monitoring }}
                        </div>
                      </div>
                      <div class="title small">Belum Termonitoring</div>
                    </div>
                  </div>
                </b-button>
              </b-col>

              <b-col lg="3" md="3" sm="6">
                <b-button
                  variant="outline-primary w-75 p-3 mb-1 success"
                  @click="FilterStatus('tujuh')"
                >
                  <div
                    class="d-flex justify-content-start align-content-center"
                  >
                    <div class="dashb-icon text-info">
                      <fa-icon icon="store-alt"></fa-icon>
                    </div>
                    <div class="pl-3 align-self-center flex-grow-1">
                      <div class="content-dashboard">
                        <div class="total-peserta mb-0">
                          {{ statistikData2.barang_tersedia }}
                        </div>
                      </div>
                      <div class="title small">Barang <br/> Tersedia</div>
                    </div>
                  </div>
                </b-button>
              </b-col>

              <b-col lg="3" md="3" sm="6">
                <b-button
                  variant="outline-primary w-75 p-3 mb-1 success"
                  @click="FilterStatus('delapan')"
                >
                  <div
                    class="d-flex justify-content-start align-content-center"
                  >
                    <div class="dashb-icon text-info">
                      <fa-icon icon="store-alt"></fa-icon>
                    </div>
                    <div class="pl-3 align-self-center flex-grow-1">
                      <div class="content-dashboard">
                        <div class="total-peserta mb-0">
                          {{ statistikData2.barang_tidak_tersedia }}
                        </div>
                      </div>
                      <div class="title small">Barang Tidak Tersedia</div>
                    </div>
                  </div>
                </b-button>
              </b-col>

            </b-row>
          </b-card>
        </b-col>

        

      </b-row>
    </div>

    <b-card>
      <template slot="header">
        <h3 class="card-title">List Peserta Wuib</h3>
        <div class="card-options"></div>
      </template>
      <b-datatables
        ref="datasource"
        @context-changed="onContextChanged"
        :args-route="args"
        search-route="admin.dashboard.list-monitoring-wuib"
        :length-change="true"
        :paging="true"
        :infos="true"
        :search="true"
        :export-data="true"
        :selected.sync="selected"
      >
        <b-table
          ref="datatable"
          striped
          bordered
          show-empty
          responsive
          no-local-sorting
          :stacked="stacked"
          @context-changed="onContextChanged"
          :empty-text="$t('labels.datatables.no_results')"
          :empty-filtered-text="$t('labels.datatables.no_matched_results')"
          :fields="fields2"
          :items="dataLoadProvider"
          :export-data="true"
          :sort-desc="true"
          v-model="showedItems"
        >
          <template slot="nomor" slot-scope="row">
            <span>{{ getRowNumber(row.index) }}</span>
          </template>
          <template slot="status" slot-scope="row">
            <template v-if="row.item.is_cetak_bast == 1">
              <b-badge pill variant="success"> Termonitoring</b-badge>
            </template>
            <template v-else-if="row.item.id && row.item.verifikasi == 2">
              <b-badge pill variant="danger">Ditolak</b-badge>
            </template>
            <template v-else-if="row.item.id && row.item.verifikasi == null">
              <b-badge pill variant="secondary">Belum Diverifikasi</b-badge>
            </template>
            <template v-else-if="row.item.is_cetak_bast == 0">
              <b-badge pill variant="warning">Belum Termonitoring</b-badge>
            </template>
          </template>
          <template slot="peserta" slot-scope="row">
            <template v-if="row.item.peserta">
              <div class="small font-weight-bold">
                {{ row.item.peserta.nama }}
              </div>
              <div class="small">
                {{ row.item.peserta.nik }}
              </div>
            </template>
          </template>
          <template slot="created_at" slot-scope="row">
            <div class="small">
              {{ row.value }}
            </div>
          </template>

          <template slot="kategori_pelatihan" slot-scope="row">
            <div class="small" v-if="row.item.rekomendasi">
              <ol>
                <li
                  v-for="(rekomendasi, index) in row.item.rekomendasi"
                  :key="index"
                >
                  {{ rekomendasi.kategori_pelatihan }} -
                  {{ rekomendasi.nama_pelatihan }}
                </li>
              </ol>
            </div>
            <b-badge v-else pill variant="secondary"
              >Belum Termonitoring</b-badge
            >
          </template>
        </b-table>
      </b-datatables>
    </b-card>
    <!-- ================================= -->
    <!-- End For Dashboard WUIB -->
    
   <!-- Start For Dashboard Penerima Bantuan -->
   <!-- ================================= --> 
   <b-card>
    <template slot="header">
      <h3 class="card-title">Daftar Penerima Bantuan Pra System</h3>
      <div class="card-options" v-if="!$app.user.is_admin_skpd && !$app.user.is_pendamping">
          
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
        search-route="admin.penerimabantuan.search"
        delete-route="admin.penerimabantuan.destroy"
        action-route="admin.penerimabantuan.batch_action"
        :length-change="true"
        :paging="true"
        :infos="true"
        :search="true"
        :export-data="true"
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
          sort-by="created_at"
          :sort-desc="false"
        >
          <template slot="nomor" slot-scope="row">
            <span>{{ getRowNumber(row.index) }}</span>
          </template>
          <template slot="active" slot-scope="row">
            <c-switch
              v-if="row.item.can_edit"
              :checked="row.value"
              :disabled="$app.user.is_admin_umkm"
              @change="onActiveToggle(row.item.slug_path)"
            ></c-switch>
          </template>
          <template slot="photo" slot-scope="row">
            <b-img fluid :src="row.item.photo" :alt="row.item.nama"></b-img>
          </template>
          <template slot="tanggal" slot-scope="{item}">
            <div>
              <div class="fw-600 fs-nano">
                Tanggal Mulai :
              </div>
              {{ item.tanggal_mulai ? item.tanggal_mulai : '-' | formatDateNoTime }}
            </div>
            <div>
              <div class="fw-600 fs-nano">
                Tanggal Selesai :
              </div>
              {{ item.tanggal_selesai ? item.tanggal_selesai : '-' | formatDateNoTime }}
            </div>
          </template>
          <template slot="keterangan" slot-scope="row">
            <small>
              <read-more more-str="read more" :text="row.item.keterangan ? row.item.keterangan : '-'" link="#" less-str="read less" :max-chars="250"></read-more>
            </small>
          </template>
          <template slot="poster" slot-scope="row">
            <div class="text-center">
              <b-img :src="row.item.image" width="150"></b-img>
            </div>
          </template>
          <template slot="actions" slot-scope="row">
            <b-button
              v-if="row.item.can_edit"
              size="sm"
              variant="primary"
              :to="{name: 'penerimabantuan_edit', params: {id: row.item.slug_path}}"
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
      </b-datatables>
   </b-card>
   <!-- ================================= -->
   <!-- End For Dashboard Penerima Bantuan -->


    <b-modal
      v-model="confirmExport"
      id="modal-show-confirm"
      size="sm"
      title="Pilih Tahun"
      hide-footer
      centered
    >
      <konfirmasi
        :url="exportUrl"
        :type="exportType"
        :tahun="exportYear"
        :opt-year="optYear"
      ></konfirmasi>
    </b-modal>
  </div>
</template>

<script>
import table from '@/backend/mixins/table'
import ECharts from 'vue-echarts'
import 'echarts/lib/chart/pie'
import 'echarts/lib/component/tooltip'
import 'echarts/lib/component/legend'
import 'echarts/lib/component/title'
import 'echarts/lib/component/dataset'


import "@/vendor/echart/theme/walden"
import {getPesertaAPBD, getPesertaKolaborasi, getPesertaWuib, getPelatihanDilaksanakan, getPelatihanHasNoDetails} from '@/frontend/data/jakpreneur';
import Loading from "@/backend/components/Loading"


export default {
  name: "Pelatihan",
 
  components: {
    chart:ECharts,
    Loading,
    Konfirmasi: () => import('@/backend/components/dashboard/parts/details/Konfirmasi.vue'),
    TablePerMonth: () => import('@/backend/components/dashboard/parts/details/_DetailTablePerMonth'),
    TablePesertaTidakAdaDetail: () => import('@/backend/components/dashboard/parts/details/_DetailDataPeserta'),
  },
  mixins: [table],
  data() {
    return {
      filtersSkpd : 'all',
      filtersSudin : null,
      loadingApbd: false,
      loadingKolaborasi: false,
      loadingWuib: false,
      loadingDilaksanakan: false,
      loadingHasNoDetails: false,
      seriesAPBD: {},
      seriesKolaborasi: {},
      seriesPelatihan: {},
      seriesWuib: {},
      seriesPelatihanHasNoDetails: {},
      dataAPBD: {},
      dataKolaborasi: {},
      dataWuib: {},
      dataPelatihanHasNoDetails: {},
      theme: 'walden',
      tahun: '2021',
      initOptions: {
        renderer: 'canvas',
      },
      confirmExport: false,
      exportYear: null,
      exportType: null,
      exportUrl: null,
      optYear: [],
      statistikData: {
        total_peserta: 0,
        peserta_sudah_punya_usaha: 0,
        peserta_tidak_punya_usaha: 0,
        peserta_terverifikasi: 0,
        peserta_belum_verifikasi: 0,
        sudah_rekomendasi: 0,
        belum_rekomendasi: 0
      },
      statistikData2: [],
      args: {},
      fields2: [
        // { key: 'actions', label: 'Act', class: 'nowrap' },
        { key: 'nomor', label: '#' },
        {
          key: 'nik',
          label: 'NIK',
          sortable: true,
          class: ''
        },

        {
          key: 'nama',
          label: 'Nama Peserta',
          sortable: false,
          class: ''
        },
        {
          key: 'skpd',
          label: 'SKPD',
          sortable: true,
          class: ''
        },
        {
          key: 'alamat',
          label: 'Alamat',
          sortable: true,
          class: ''
        },
        {
          key: 'kecamatan',
          label: 'Kecamatan',
          sortable: true,
          class: ''
        },
        {
          key: 'kabupaten',
          label: 'Kota',
          sortable: true,
          class: ''
        },
        {
          key: 'ponsel',
          label: 'Ponsel',
          sortable: false,
          class: 'text-center'
        },
        {
          key: 'nama_pelatihan',
          label: 'Nama Pelatihan',
          sortable: false,
          class: 'text-center'
        },
        {
          key: 'tgl_mulai_pelatihan',
          label: 'Tanggal Pelatihan',
          sortable: false,
          class: 'text-center'
        },
        {
          key: 'penyelenggara_pelatihan',
          label: 'Penyelenggara Pelatihan',
          sortable: false,
          class: 'text-center'
        },
        {
          key: 'nama_barang',
          label: 'Alat diterima',
          sortable: false,
          class: 'text-center'
        },
        // {
        //   key: 'email',
        //   label: 'Email',
        //   sortable: false,
        //   class: ''
        // },
        {
          key: 'no_bast',
          label: 'No BAST',
          class: 'text-center',
          sortable: true
        },
        {
          key: 'tgl_bast',
          label: 'Tgl BAST',
          class: 'text-center',
          sortable: true
        },
        {
          key: 'nominal',
          label: 'Nominal',
          class: 'text-center',
          sortable: true
        },

        {
          key: 'status',
          label: 'Status',
          class: 'text-left',
          sortable: true
        }
      ]
    }
  },
  created() {

    this.fetchRealisasiAPBD()
    this.fetchRealisasiKolaborasi()
    this.fetchRealisasiWuib()
    
    this.fetchPelatihanDilaksanakan()
    this.fetchPelatihanHasNoDetails()
    this.fetchDataStatistik()
    this.fetchDataStatistik2()
  },
  methods: {
    async fetchRealisasiAPBD() {
      this.loadingApbd = true
      this.$http.get(
        route('admin.dashboard.pelatihan_apbd')
      ).then(apbd => {
        this.seriesAPBD = getPesertaAPBD(apbd.data)
        this.dataAPBD = apbd.data.pop()
      }).catch(error => {
        this.$app.error(error)
      }).finally(()=> this.loadingApbd = false)
    },
    async fetchRealisasiKolaborasi() {
      this.loadingKolaborasi = true
      this.$http.get(
        route('admin.dashboard.pelatihan_kolaborasi')
      ).then(kolaborasi => {
        this.seriesKolaborasi = getPesertaKolaborasi(kolaborasi.data)
        this.dataKolaborasi = kolaborasi.data.pop()
      }).catch(error => {
        this.$app.error(error)
      }).finally(()=> this.loadingKolaborasi = false)
    },
    async fetchRealisasiWuib() {
      this.loadingWuib = true
      this.$http.get(
        route('admin.dashboard.pelatihan_wuib')
      ).then(wuib => {
        this.seriesWuib = getPesertaWuib(wuib.data)
        this.dataWuib = wuib.data.pop()
      }).catch(error => {
        this.$app.error(error)
      }).finally(()=> this.loadingWuib = false)
    },
    async fetchPelatihanDilaksanakan() {
      this.loadingDilaksanakan = true
      this.$http.get(
        route('admin.dashboard.pelatihan_dilaksanakan')
      ).then(pelatihan => {
        this.seriesPelatihan = getPelatihanDilaksanakan(pelatihan.data)
        this.dataPelatihan = pelatihan.data.pop()
      }).catch(error => {
        this.$app.error(error)
      }).finally(()=> this.loadingDilaksanakan = false)
    },
    async fetchPelatihanHasNoDetails() {
      this.loadingHasNoDetails = true
      this.$http.get(
        route('admin.dashboard.pelatihan_has_no_details')
      ).then(pelatihanHasNoDetails => {
        this.seriesPelatihanHasNoDetails = getPelatihanHasNoDetails(pelatihanHasNoDetails.data)
      }).catch(error => {
        this.$app.error(error)
      }).finally(()=> this.loadingHasNoDetails = false)
    },
    async exportPesertaPelatihanHasNoDetail(){
      window.location = this.$app.route('admin.dashboard.export_peserta_pelatihan_has_no_detail')
    },
    setOptionYear(data) {
      this.optYear = !_.isEmpty(data) ? _.map(data, function(el){
        return {
          'text' : el.tahun,
          'value' : el.tahun
        }
      }) : []
      this.optYear.unshift({
        'text' : 'Pilih Tahun',
        'value' : null
      }),
      this.optYear.unshift({
        'text' : 'Semua Tahun',
        'value' : 'all'
      })
    },
    beforeExport(type) {
      this.confirmExport = true
      this.exportType = type

      var plthn = ''
      var filter = ''
      if(type == 'pelatihan-apbd') {
        plthn = 'admin.dashboard.export_peserta_pelatihan_apbd'
        filter = this.dataAPBD
      }
      else if(type == 'pelatihan-kolaborasi') {
        plthn = 'admin.dashboard.export_peserta_pelatihan_kolaborasi'
        filter = this.dataKolaborasi
      }
      else if(type == 'pelatihan-wuib') {
        plthn = 'admin.dashboard.export_peserta_pelatihan_wuib'
        filter = this.dataWuib
      }
      else if(type == 'pelatihan-dilaksanakan') {
        plthn = 'admin.dashboard.export_peserta_pelatihan_dilaksanakan'
        filter = this.dataPelatihan
      }
      this.setOptionYear(filter)
      this.exportUrl = plthn
    },
    async fetchDataStatistik() {
      this.loading = true
      this.$http
        .get(route('admin.dashboard.statistik-monitoring-wuib',{
            skpd : this.filtersSkpd ? this.filtersSkpd : '',
            sudin : this.filtersSudin ? this.filtersSudin : '',
        }))
        .then(data => {
          this.statistikData = data.data
        })
        .catch(error => {
          this.$app.error(error)
        })
        .finally(() => (this.loading = false))
    },

    async fetchDataStatistik2() {
      this.loading = true
      this.$http
        .get(route('admin.dashboard.statistik-monitoring-wuib2',{
          skpd : this.filtersSkpd ? this.filtersSkpd : '',
            sudin : this.filtersSudin ? this.filtersSudin : '',
        }))
        .then(data => {
          this.statistikData2 = data.data
        })
        .catch(error => {
          this.$app.error(error)
        })
        .finally(() => (this.loading = false))
    },
    async FilterStatus(message) {
    // alert(message)
      this.args = { status: message }
      this.onContextChanged()
    },
    async exportData() {
      window.location = this.$app.route(
        'admin.dashboard.export-monitoring-wuib'
      )
    },
    async onRiwayatDetail(id, detail, profil) {
      this.$router.push({
        name: 'detail_profil_usaha',
        params: {
          id: id,
          detail: detail
        }
      })
    }
  }
}
</script>

<style lang="scss">
.dashboard-jakpreneur {
  .dashb-icon {
    position: relative;
    overflow: hidden;
    &.slashed-right {
      &::before {
        position: absolute;
        bottom: 0;
        left: -18px;
        content: '';
        height: 100%;
        width: 100%;
        border-right: 5.5px solid rgb(220, 220, 220);
        transform: skew(45deg);
      }
    }
    &.slashed-left {
      &::after {
        position: absolute;
        bottom: 0;
        left: -18px;
        content: '';
        height: 100%;
        width: 100%;
        border-right: 5.5px solid rgb(220, 220, 220);
        transform: skew(-45deg);
      }
    }

    &--gray {
      color: rgb(195, 195, 195);
    }
    &--gray-light {
      color: rgb(220, 220, 220);
    }
  }
}
#dashboard-verifikasi {
  .card {
    &--orange {
      color: var(--white);
      background: rgba(var(--brand-color), 0.85);
    }
  }

  .dashboard-content {
    margin-top: 0.8rem;

    .data-group {
      padding: 0.4rem 0;
      font-size: 0.9rem;
      .can-detail {
        color: var(--primary);
        &:hover {
          // text-decoration: underline;
          font-weight: 500;
          cursor: pointer;
        }
      }
      .total {
        font-weight: 600;
      }
    }
  }
}
</style>