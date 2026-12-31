<template>
  <div id="dashboard-profil-usaha">
    <b-container fluid>
      <b-row>
        <b-col lg="6">
          
          <b-card body-class="p-3">
            <div class="mr-3 small">
              Nama Kurasi:
            </div>
            <b-form inline @submit.prevent="onSubmit">
              
              <b-form-select
              v-model="filterSelected"
              :options="dataNamaKurasi"
              @change="selectedNama(filterSelected)"
              class="w-25"
              
              text-field="nama"
              value-field="id"
              >
              <template slot="first">
                <option :value="2023" selected>Semua Nama Kurasi</option>
              </template>
            </b-form-select>
          </b-form>
        </b-card>
      </b-col>
      
      
      <template>
        <b-col lg="6">
          <b-card body-class="p-3">
            <div class="mr-3 small">
              Tanggal Kurasi:
            </div>
            <br/>
            <h4>
              {{ resName[0] != null ? formatDate(resName[0]['created_at']) : '-' }}
            </h4>
          </b-card>
        </b-col>
      </template>
    </b-row>
    
    <!-- ICON -->
    
    
    <b-tabs content-class="border-0" active-tab-class="p-0 mt-4">
      <b-tab title="Kurasi" lazy active>
        
        <b-row>
          <b-col lg="5">
            <b-card ref="chartJenisUsaha" :style="`min-height:${chartHeight+20}px;max-height:${chartHeight+20}px`">
              <b-card-title>
                <div class="d-flex justify-content-start align-content-center">
                  <div class="dashb-icon sm text-secondary align-self-center">
                    <i class="fe fe-shopping-bag"></i>
                  </div>
                  <div class="pl-3 align-self-center flex-grow-1">
                    <div class="h5 mb-0 title">Berdasarkan Kategori</div>
                  </div>
                  <div class="d-flex flex-row-reverse">
                    <b-button variant="light" pill class="btn-more"  @click.prevent="exportDataKategori" v-b-tooltip.hover title="Export">
                      <i class="fe fe-download"></i>
                    </b-button>
                  </div>
                  
                  
                </div>
              </b-card-title>
              <ve-loading :active="loadingSeriesKategoriKurasi" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading>
              <ul class="list-unstyled list-unstyled-border chart-jenis-usaha" :style="`min-height:${chartHeight-85}px;max-height:${chartHeight-85}px`">
                <li class="media" v-for="kategoriKurasi in series_Kategori_Kurasi" :key="kategoriKurasi.nama">
                  <div class="media-body">
                    <div class="float-right"><div class="font-weight-600 text-muted text-small">{{ kategoriKurasi.jumlah }} Total Usaha</div></div>
                    <div class="media-title">{{ kategoriKurasi.jenis_usaha }}</div>
                    <div class="mt-1">
                      <div class="budget-price">
                        <b-progress
                        :value="(parseInt(kategoriKurasi.jumlah) / totalUsaha)*100"
                        class="budget-price-square"
                        animated>
                      </b-progress>
                      <div class="budget-price-label">{{ (parseInt(kategoriKurasi.jumlah) / totalUsaha)*100 | numeral('0,0.[00]') }}%</div>
                    </div>
                  </div>
                </div>
              </li>
            </ul>
          </b-card>
        </b-col>
        <!-- END Kategori -->
        
        <!-- Klasifikasi -->
        <b-col lg="7" sm="12">
          <klasifikasi ref="klasifikasi" :height="height" ></klasifikasi>
        </b-col>
        <!--END Klasifikasi -->
        
        
        <!-- <b-col lg="12" md="12" sm="12">
          <b-card>
            <kategori></kategori>
          </b-card>
        </b-col>  -->
        <!-- gender-->
        
        
        
        <!-- usia -->
        <b-col lg="6" sm="6">
          <div class="flex-grow-1 font-weight-normal h5 mb-0 pl-2">SEBARAN USIA, GENDER & KEPEMILIKAN USAHA </div>
          <b-col lg="6"><br></b-col>
          <b-card>
            <usia ref="usia"></usia>
          </b-card>
        </b-col>
        <!-- end usia -->
        
        <!-- gender -->
        <b-col lg="6" sm="12">
          <b-col lg="6"><br></b-col>
          <b-col lg="6"><br></b-col>
          <b-card>
            <gender ref="gender"></gender>
          </b-card>
        </b-col>
        <!-- end gender -->
        
        <!-- pemilikusaha -->
        <b-col lg="6" sm="12">
          <b-col lg="6"><br></b-col>
          <b-col lg="6"><br></b-col>
          <b-card>
            <PemilikUsaha ref="pemilikusaha"></PemilikUsaha>
          </b-card>
        </b-col>
        
        <!-- END pemilikusaha -->
        
        <!-- skala usaha -->
        <b-col lg="6" sm="6">
          <div class="flex-grow-1 font-weight-normal h5 mb-0 pl-2">SEBARAN USAHA </div>
          <b-col lg="6"><br></b-col>
          <b-card>
            <Skalausaha ref="skalausaha"></Skalausaha>
          </b-card>
        </b-col>
        <!-- end skala usaha -->
        
        
        <!-- Wilayah -->
        <div class="flex-grow-1 font-weight-normal h5 mb-0 pl-2">SEBARAN BERDASARKAN WILAYAH </div>
        <b-col lg="12"><br></b-col>
        
        
        <b-col lg="12" sm="6">
          <b-card>
            <kecamatan ref="place" :type="'dashboard_general'"></kecamatan>
          </b-card>
        </b-col>
        <!-- END Wilayah -->
        
        <!-- Kabupaten -->
        <b-col lg="12" sm="6">
          <b-card >
            <b-card-title>
              <div class="d-flex justify-content-start align-content-center">
                <div class="dashb-icon sm text-danger align-self-center">
                  <i class="fe fe-bar-chart-2"></i>
                </div>
                <div class="pl-3 align-self-center flex-grow-1">
                  <div class="h5 mb-0 title">Persebaran Kurasi Jakpreneur Per Kabupaten</div>
                </div>
                <div class="d-flex flex-row-reverse">
                  <b-button variant="light" pill class="btn-more" @click.prevent="exportDatakabupaten" v-b-tooltip.hover title="Export">
                    <i class="fe fe-download"></i>
                  </b-button>
                </div>
              </div>
              
            </b-card-title>
            <ve-loading :active="loadingSeriesWilayah" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading>
            <figure>
              <chart
              :options="series_by_wilayah"
              :init-options="initOptions"
              ref="barWilayah"
              :theme="theme"
              autoresize
              ></chart>
              
            </figure>
          </b-card>
        </b-col>
        <!-- Kabupaten -->
        
        <!-- KUALITAS -->
        
        <div class="flex-grow-1 font-weight-normal h5 mb-0 pl-2">SEBARAN BERDASARKAN KUALITAS PRODUK </div>
        <b-col lg="12"><H6>A. Produk Kuliner, Minuman dan EOrder</H6><br></b-col>
        <b-col lg="6" sm="12">
          <div class="flex-grow-1 font-weight-normal h5 mb-0 pl-2"> <br></div>
          <b-col lg="6"><br></b-col>
          <b-card>
            <KualitasMakanan ref="kualitasmakanan"></KualitasMakanan>
          </b-card>
        </b-col>
        <!-- KUALITAS -->
        
        <!-- makanan -->
        <b-col lg="6" sm="12">
          <div class="flex-grow-1 font-weight-normal h5 mb-0 pl-2"> <br></div>
          <b-col lg="6"><br></b-col>
          <b-card>
            <rasamakanan ref="rasamakanan"></rasamakanan>
          </b-card>
        </b-col>
        
        <!-- end makanan -->
        
        
        <!-- legalitas -->
        <b-col lg="12"><H6>B. Produk Fashion, Modest Wear, Busana Muslim dan Craft</H6><br></b-col>
        <!-- Jahitan -->
        <b-col lg="6" sm="12">
          <div class="flex-grow-1 font-weight-normal h5 mb-0 pl-2"><br></div>
          <b-col lg="6"><br></b-col>
          <b-card>
            <KualitasJahitan ref="kualitasjahitan"></KualitasJahitan>
          </b-card>
        </b-col>
        <!-- end jahitan -->
        
        <div class="flex-grow-1 font-weight-normal h5 mb-0 pl-2"> </div>
        
        
        <!-- ramah -->
        <b-col lg="12" sm="12"></b-col>
        <div class="flex-grow-1 font-weight-normal h5 mb-0 pl-2"> Sebaran Berdasarkan Produk Ramah Lingkungan</div>
        <b-col lg="6"><br></b-col>
        <b-col lg="4" sm="6">
          <div class="flex-grow-1 font-weight-normal h5 mb-0 pl-2"><br></div>
          <b-col lg="4"><br></b-col>
          <b-card>
            <RamahLingkungan ref="ramahlingkungan"></RamahLingkungan>
          </b-card>
        </b-col>
        
        <!-- Packing Product -->
        <b-col lg="4" sm="4">
          <div class="flex-grow-1 font-weight-normal h5 mb-0 pl-2">Packing Product </div>
          <b-col lg="4"><br></b-col>
          <b-card>
            <FoodGrade ref="foodgrade"></FoodGrade>
          </b-card>
        </b-col>
        
        <b-col lg="4" sm="12">
          <b-col lg="4"><br></b-col>
          <b-col lg="4"><br></b-col>
          <b-card>
            <KemasanPlastik ref="kemasanplastik"></KemasanPlastik>
          </b-card>
        </b-col>
        
        <b-col lg="12" sm="12"></b-col>
        <div class="flex-grow-1 font-weight-normal h5 mb-0 pl-2"> SEBARAN LEGALITAS USAHA</div>
        <b-col lg="6"><br></b-col>
        
        <b-col lg="6" sm="12">
          <div class="flex-grow-1 font-weight-normal h5 mb-0 pl-2"></div>
          
          <b-col lg="6"><br></b-col>
          
          <b-card ref="chartTopEorder" :style="`min-height:${chartHeight2+10}px;max-height:${chartHeight2+10}px`" class="shadow rounded-card">
            
            
            <div class="d-flex justify-content-start align-content-center">
              <div class="dashb-icon sm text-danger align-self-center">
                <i class="fe fe-bar-chart-2"></i>
              </div>
              <div class="pl-3 align-self-center flex-grow-1">
                <div class="h5 mb-0 title">Legalitas Usaha</div>
              </div>
              <div class="d-flex flex-row-reverse">
                <b-button variant="light" pill class="btn-more" @click.prevent="exportDataLegalitasUsaha" v-b-tooltip.hover title="Export">
                  <i class="fe fe-download"></i>
                </b-button>
              </div>
            </div>
            
            <b-card-body class="text-center">
              
              <figure>
                <chart
                :options="chart_legalitas"
                :init-options="initOptions"
                ref="barTopEorder"
                :theme="theme"
                autoresize
                ></chart>
              </figure>
            </b-card-body>
          </b-card>
        </b-col>
        <b-col lg="12" sm="12"></b-col>
        <div class="flex-grow-1 font-weight-normal h5 mb-0 pl-2"> Sebaran Berdasarkan Rating</div>
        <b-col lg="6"><br></b-col>
        <!-- ramah -->
        <b-col lg="6" sm="6">
          <div class="flex-grow-1 font-weight-normal h5 mb-0 pl-2"><br></div>
          <b-col lg="6"><br></b-col>
          <b-card>
            <Rekomendasi ref="rekomendasi"></Rekomendasi>
          </b-card>
        </b-col>
        <b-col lg="6" sm="6">
          <div class="flex-grow-1 font-weight-normal h5 mb-0 pl-2"><br></div>
          <b-col lg="6"><br></b-col>
          <b-card>
            <RatingKurasi ref="rating"></RatingKurasi>
          </b-card>
        </b-col>
        
      </b-row>
    </b-tab>
    <b-tab title="Event Kurasi" lazy>
      <div id="dashboard-klasterisasi" class="dashboard-jakpreneur">
        <b-row>
          <b-col lg="3" sm="12">
            <b-card class="data-group bg-gradient-success1 card-img-holder text-white" @click="FilterStatus('mapan')">
              <loading
              v-if="loading"
              :loading="loading"
              :counts="1"
              width="80"
              height="30"
              type="statistik-identifikasi"
              >
            </loading>
            <div v-else>
              <h4 class="font-weight-normal mb-3">Peserta Terkurasi</h4>
              <h1>
                <b-img src="/assets/jakpreneur/peserta_terkurasi.png" :width="110" style="float: right;"></b-img>
              </h1>
              <h2 class="mb-5">{{ statistikData.pesertakurasi | numeral('0,0.') }} Orang</h2>
              <h6 class="card-text"></h6>
            </div>
          </b-card>
        </b-col>
        
        <b-col lg="3" sm="12">
          <b-card class="data-group bg-gradient-primary2 card-img-holder text-white" @click="FilterStatus('pemula')">
            <loading
            v-if="loading"
            :loading="loading"
            :counts="1"
            width="80"
            height="30"
            type="statistik-identifikasi"
            >
          </loading>
          <div v-else>
            <h4 class="font-weight-normal mb-3">Peserta Terdaftar Belum Terkurasi</h4>
            <h1>
              <b-img src="/assets/jakpreneur/peserta_terdaftar_belum_terverifikasi.png" :width="110" style="float: right;"></b-img>
            </h1>
            <h2 class="mb-5">{{ statistikData.pesertabelumkurasi | numeral('0,0.') }} Produk</h2>
            <h6 class="card-text"></h6>
          </div>
        </b-card>
      </b-col>
      
      
      <b-col lg="3" sm="12">
        <b-card class="data-group bg-gradient-primary1 card-img-holder text-white" @click="FilterStatus('pemula')">
          <loading
          v-if="loading"
          :loading="loading"
          :counts="1"
          width="80"
          height="30"
          type="statistik-identifikasi"
          >
        </loading>
        <div v-else>
          <h4 class="font-weight-normal mb-3">Produk Terkurasi </h4>
          <h1>
            <b-img src="/assets/jakpreneur/produk_terkurasi.png" :width="110" style="float: right;"></b-img>
          </h1>
          <h2 class="mb-5">{{ statistikData.produkterkurasi | numeral('0,0.') }} Produk</h2>
          <h6 class="card-text"></h6>
        </div>
      </b-card>
    </b-col>
    
    
    
    
    
    <b-col lg="3" sm="12">
      <b-card class="data-group bg-gradient-primary3 card-img-holder text-white" @click="FilterStatus('pemula')">
        <loading
        v-if="loading"
        :loading="loading"
        :counts="1"
        width="80"
        height="30"
        type="statistik-identifikasi"
        >
      </loading>
      <div v-else>
        <h4 class="font-weight-normal mb-3">Produk Belum Terkurasi</h4>
        <h1>
          <b-img src="/assets/jakpreneur/produk_belum_terkurasi.png" :width="110" style="float: right;"></b-img>
        </h1>
        <h2 class="mb-5">{{ statistikData.produkbelumterkurasi | numeral('0,0.') }} Produk</h2>
        <h6 class="card-text"></h6>
      </div>
    </b-card>
  </b-col>
  
  
  <!-- icon event -->
  
  
  
  <!-- end icon -->
  
  
  <b-col lg="3" sm="12">
    <b-card class="data-group bg-gradient-primary5 card-img-holder text-white" @click="FilterStatus('pemula')">
      <loading
      v-if="loading"
      :loading="loading"
      :counts="1"
      width="80"
      height="30"
      type="statistik-identifikasi"
      >
    </loading>
    <div v-else>
      <h4 class="font-weight-normal mb-3">Jumlah Peserta Terverikasi Pendamping</h4>
      <h1>
        <b-img src="/assets/jakpreneur/jumlah_peserta_terverifikasi_pendamping.png" :width="110" style="float: right;"></b-img>
      </h1>
      <h2 class="mb-5">{{ statistikData.pesertatervalidasipedamping | numeral('0,0.') }} Produk</h2>
      <h6 class="card-text"></h6>
    </div>
  </b-card>
</b-col>


<b-col lg="3" sm="12">
  <b-card class="data-group bg-gradient-primary6 card-img-holder text-white" @click="FilterStatus('pemula')">
    <loading
    v-if="loading"
    :loading="loading"
    :counts="1"
    width="80"
    height="30"
    type="statistik-identifikasi"
    >
  </loading>
  <div v-else>
    <h4 class="font-weight-normal mb-3">Jumlah Peserta Tervalidasi Kasatpel Kecamatan</h4>
    <h1>
      <b-img src="/assets/jakpreneur/jumlah_peserta_tervalidasi_kasatpel_kecamatan.png" :width="110" style="float: right;"></b-img>
    </h1>
    <h2 class="mb-5">{{ statistikData.pesertatervalidasikasatpelkecamatan | numeral('0,0.') }} Produk</h2>
    <h6 class="card-text"></h6>
  </div>
</b-card>
</b-col>


<b-col lg="3" sm="12">
  <b-card class="data-group bg-gradient-primary7 card-img-holder text-white" @click="FilterStatus('pemula')">
    <loading
    v-if="loading"
    :loading="loading"
    :counts="1"
    width="80"
    height="30"
    type="statistik-identifikasi"
    >
  </loading>
  <div v-else>
    <h4 class="font-weight-normal mb-3">Jumlah Peserta Tervalidasi Kepala Sudin</h4>
    <h1>
      <b-img src="/assets/jakpreneur/jumlah_peserta_tervalidasi _kepala_sudin.png" :width="110" style="float: right;"></b-img>
    </h1>
    <h2 class="mb-5">{{ statistikData.pesertatervalidasikasudin | numeral('0,0.') }} Produk</h2>
    <h6 class="card-text"></h6>
  </div>
</b-card>
</b-col>

<b-col lg="3" sm="12">
  <b-card class="data-group bg-gradient-primary8 card-img-holder text-white" @click="FilterStatus('pemula')">
    <loading
    v-if="loading"
    :loading="loading"
    :counts="1"
    width="80"
    height="30"
    type="statistik-identifikasi"
    >
  </loading>
  <div v-else>
    <h4 class="font-weight-normal mb-3">Jumlah Peserta Tervalidasi Kasatpel Dinas</h4>
    <h1>
      <b-img src="/assets/jakpreneur/jumlah_peserta _tervalidasi _kasatpel_dinas.png" :width="110" style="float: right;"></b-img>
    </h1>
    <h2 class="mb-5">{{ statistikData.pesertakasatpelsudin | numeral('0,0.') }} Produk</h2>
    <h6 class="card-text"></h6>
  </div>
</b-card>
</b-col>
</b-row>

</div>

<b-row>
  <b-col lg="12" sm="12">
    <b-col lg="12"><br></b-col>
    <b-col lg="12"><br></b-col>
    <b-card>
      <TableKategoriPeserta ref="tablekategoripeserta"></TableKategoriPeserta>
    </b-card>
  </b-col>
</b-row>

<b-row>
  <b-col lg="12" sm="12">
    <b-col lg="12"><br></b-col>
    <b-col lg="12"><br></b-col>
    <b-card>
      <list-peserta-terkurasi></list-peserta-terkurasi>
    </b-card>
  </b-col>
  
  
  
</b-row>

<b-row>
  <b-col lg="12" sm="12">
    <b-col lg="12"><br></b-col>
    <b-col lg="12"><br></b-col>
    <b-card>
      <IkutSertaanKurasi></IkutSertaanKurasi>
    </b-card>
  </b-col>
  
  
  
</b-row>


<b-row>
  <b-col lg="12" sm="12">
    <b-col lg="12"><br></b-col>
    <b-col lg="12"><br></b-col>
    <b-card>
      <DaftarPesertaKurasi></DaftarPesertaKurasi>
    </b-card>
  </b-col>
  
  
  
</b-row>


</b-tab>
</b-tabs>



<!-- END ICON -->


<!-- Kategori -->

</b-container>
</div>
</template>

<script>
import ECharts from 'vue-echarts'
import moment from 'moment'
import * as chartEorder from '../../../frontend/data/eorder'
// import Closeloop from '@/backend/components/dashboard/_closeloop/TrxCloseLoop.vue'
import * as chartCloseloop from '@/frontend/data/closeloop'

import 'echarts/lib/chart/bar'
import 'echarts/lib/chart/line'
import 'echarts/lib/chart/pie'
import 'echarts/lib/component/tooltip'
import 'echarts/lib/component/legend'
import 'echarts/lib/component/title'
import 'echarts/lib/component/dataset'
import "@/vendor/echart/theme/walden"
import Loading from "@/backend/components/Loading"


import * as series from '../../../frontend/data/pkt'
//import moment from 'moment'
import _ from 'lodash'
import table from '../../mixins/table'
import Pivot from '../Plugins/PivotTable/Pivot'
import PivotTable from '../Plugins/PivotTable/PivotTable'
import Hashids from 'hashids'
//import ListPesertaProfilUsaha from '@/backend/components/dashboard/parts/profil_usaha/ListPesertaProfilUsaha'
import Kategori from '@/backend/components/dashboard/_kurasi/_kategori'
import ListPesertaTerkurasi from '@/backend/components/dashboard/_kurasi/ListPesertaTerkurasi'
import IkutSertaanKurasi from '@/backend/components/dashboard/_kurasi/IkutSertaanKurasi'
import DaftarPesertaKurasi from '@/backend/components/dashboard/_kurasi/DaftarPesertaKurasi'


export default {
  name: 'DashboardProfilKurasi',
  components: {
    KurasiEvent: () =>
    import(/* webpackChunkName: "admin-ref" */ '@/backend/components/dashboard/_kurasi/_EventKurasi.vue'),
    ListPesertaTerkurasi,
    IkutSertaanKurasi,
    DaftarPesertaKurasi,
    chart: ECharts,
    Pivot,
    PivotTable,
    Kategori,
    
    // GoDigital: () => import('@/backend/components/dashboard/parts/profil_usaha/GoDigital.vue'),
    Usia: () => import('@/backend/components/dashboard/_kurasi/_Usia.vue'),
    Skalausaha: () => import('@/backend/components/dashboard/_kurasi/_skalausaha.vue'),
    Gender: () => import('@/backend/components/dashboard/_kurasi/_Gender.vue'),
    RamahLingkungan: () => import('@/backend/components/dashboard/_kurasi/_RamahLingkungan.vue'),
    RatingKurasi: () => import('@/backend/components/dashboard/_kurasi/_RatingKurasi.vue'),
    FoodGrade: () => import('@/backend/components/dashboard/_kurasi/_FoodGrade.vue'),
    Rekomendasi: () => import('@/backend/components/dashboard/_kurasi/_Rekomendasi.vue'),
    KemasanPlastik: () => import('@/backend/components/dashboard/_kurasi/_KemasanPlastik.vue'),
    KualitasMakanan: () => import('@/backend/components/dashboard/_kurasi/_KualitasMakanan.vue'),
    Rasamakanan: () => import('@/backend/components/dashboard/_kurasi/_RasaMakanan.vue'),
    KualitasJahitan: () => import('@/backend/components/dashboard/_kurasi/_KualitasJahitan.vue'),
    MaterialFood: () => import('@/backend/components/dashboard/_kurasi/_MaterialFood.vue'),
    Materialplastik: () => import('@/backend/components/dashboard/_kurasi/_MaterialPlastik.vue'),
    PemilikUsaha: () => import('@/backend/components/dashboard/_kurasi/_PemilikUsaha.vue'),
    kecamatan: () => import('@/backend/components/dashboard/_kurasi/_kecamatan.vue'),
    Klasifikasi: () => import('@/backend/components/dashboard/_kurasi/_Klasifikasi.vue'),
    TablePesertaKurasiPerbulan: () => import('@/backend/components/dashboard/_kurasi/_KurasiPesertaPerbulan'),
    TableKategoriPeserta: () => import('@/backend/components/dashboard/_kurasi/_TableKategoriPeserta'),  
  },
  data() {
    return {
      sumData: null,
      chart_legalitas: {},
      // pie_skpd_event: {},
      // chartEorder: {},
      theme: 'walden',
      linkStatus:false,
      filterMessage : null,
      kirim:'all',
      height: 'auto',
      statistikData : 0,
      // statistikData: {
        //   total_peserta: 0,
        //   pesertakurasi: 0,
        //   waiting: 0,
        //   produk: 0,
        //   produkterkurasi: 0
        // },
        
        loadingLegalitas:false,
        
        loadingPesertaProfilUsaha: false,
        // loadingPesertaProfKurasi: false,
        loadingSeriesKategoriKurasi: false,
        loadingSeriesLegalitasKurasi: false,
        loadingSeriesWilayah: false,
        loadingSeriesBranding: false,
        loadingPivotProfilUsaha: false,
        loadingJumlahUsaha: false,
        // loadingSKPDPembina: false,
        loadingPktNonPkt: false,
        loadingBelumInputUsaha: false,
        loadingKualitasProduk: false,
        total: false,
        loading: false,
        filterSelected: '2023',
        filterOptions: [],
        
        seriesBelumInputUsaha: [],
        seriesPesertaProfilUsaha: [],
        // series_kualitas_makanan:[],
        
        dataNamaKurasi: [],
        resName: [],
        initOptions: {
          renderer: 'canvas'
        },
        
        series_peserta_Kurasi: {},
        series_Kategori_Kurasi: [],
        series_by_wilayah: {},
        series_branding: {},
        series_legalitas: {},
        // pie_skpd_event: {},
        
        
        totPercent: 0,
        // chartHeight: 465,
        chartHeight: 570,
        chartHeight1: 490,
        chartHeight2: 470,
        
        //  checked: false,
      }
    },
    computed: {
      totalUsaha: function() {
        var sum = 0
        sum = this.series_Kategori_Kurasi.reduce(function(accumulator, item) {
          return accumulator + parseInt(item.jumlah)
        }, 0)
        return sum
      },
      totalTransaksi: function() {
        var sum = 0
        sum = this.series_kualitas_makanan.reduce(function(accumulator, item) {
          return accumulator + parseInt(item.jumlah)
        }, 0)
        return sum
      }
    },
    
    
    watch: {
      filterSelected(newVal) {
        
        // this.monthYear = this.filterSelected
        this.tahun = this.filterSelected
        // this.filterChartEvent()
        this.loadData(true)
      }
    },
    
    created: async function() {
      this.getNamaKurasi()
      moment.locale('id')
      this.loadData()
      // this.onFilter()
      this.getFilters()
      
      
    },
    methods:{
      formatDate(date) {
        return moment(date).format('DD MMMM YYYY')
      },
      
      getNama(item) {
        var data = JSON.parse(item)
        return data.nama
      },
      
      async getNamaKurasi() {
        vm.$http.get(vm.$app.route('admin.kurasi.search_nama_kurasi')).then(res => {
          this.dataNamaKurasi = res.data
        })
      },
      
      selectedNama(namaId){
        vm.$http.get(vm.$app.route('admin.kurasi.search_nama_kurasi', {
          find: namaId
        }))
        .then(res => {
          this.resName = res.data
        })
      },
      
      async getFilters(){
        let { data } = await this.$http.get(
        this.$app.route(`admin.filterstahun`)
        )
        
        this.filterOptions = data
        let cy = _.filter(data, { 'cy': true }).map(v => v.value)
        this.filterSelected = cy?.pop()
        this.tahun = cy?.pop()
        this.filterOptions.unshift({
          'name' : 'Semua Tahun',
          'value' : 'all'
        })
      },
      
      async loadData() {
        let vm = this
        
        // wilayah
        vm.loadingSeriesWilayah = true
        this.$http.get(
        route('admin.kurasi.kabupaten-Kurasi', {filter: this.filterSelected})
        ).then(dataWilayah => {
          vm.series_by_wilayah = series.getWilayahKurasi(dataWilayah.data)
        }).catch(error => {
          vm.$app.error(error)
        }).finally(()=> vm.loadingSeriesWilayah = false)
        
        // wilayah
        vm.loadingSeriesBranding = true
        this.$http.get(
        route('admin.kurasi.kurasi-branding', {filter: this.filterSelected})
        ).then(dataBranding => {
          vm.series_branding = series.getBrandingKurasi(dataBranding.data)
        }).catch(error => {
          vm.$app.error(error)
        }).finally(()=> vm.loadingSeriesBranding = false)
        
        
        // kulkulasi
        this.$http
        .get(route('admin.kurasi.KulkulasiKurasi', {filter: this.filterSelected}))
        .then(data => {
          this.statistikData = data.data
        })
        .catch(error => {
          this.$app.error(error)
        })
        .finally(() => (this.loading = false))
        vm.loadingSeriesKategoriKurasi = true
        
        this.$http.get(
        route('admin.kurasi.profil_kategori_kurasi', {filter: this.filterSelected})
        ).then(dataJenisUsaha => {
          vm.series_Kategori_Kurasi = dataJenisUsaha.data
        }).catch(error => {
          vm.$app.error(error)
        }).finally(()=> vm.loadingSeriesKategoriKurasi = false)
        vm.loadingLegalitas = true
        
        this.$http.get(
        route('admin.kurasi.legalitas_kurasi', {filter: this.filterSelected})
        ).then(dataLegalitas => {
          vm.chart_legalitas = chartEorder.getLegalitas(dataLegalitas.data)
        }).catch(error => {
          vm.$app.error(error)
        }).finally(()=> vm.loadingSeriesLegalitasKurasi = false)
        vm.loadingLegalitas = true
        
        if(this.filterSelected != null){
          vm.$refs.klasifikasi.fetchDataKlasifikasi(this.filterSelected)
        }
        if(this.filterSelected != null){
          vm.$refs.usia.fetchDataUsia(this.filterSelected)
        }
        if(this.filterSelected != null){
          vm.$refs.gender.fetchDataGender(this.filterSelected)
        }
        if(this.filterSelected != null){
          vm.$refs.place.fetchDataPlace(this.filterSelected)
        }
        if(this.filterSelected != null){
          vm.$refs.ramahlingkungan.fetchRamahLingkungan(this.filterSelected)
        }
        if(this.filterSelected != null){
          vm.$refs.rekomendasi.fetchRekomendasi(this.filterSelected)
        }
        if(this.filterSelected != null){
          vm.$refs.skalausaha.fetchDataSkalaUsaha(this.filterSelected)
        }
        if(this.filterSelected != null){
          vm.$refs.pemilikusaha.fetchDataPemilikUsaha(this.filterSelected)
        }
        if(this.filterSelected != null){
          vm.$refs.rasamakanan.fetchRasaMakanan(this.filterSelected)
        }
        // if(this.filterSelected != null){
        //   vm.$refs.tablekategoripeserta.fetchDataKategoriPeserta(this.filterSelected)
        // }
        if(this.filterSelected != null){
          vm.$refs.kualitasjahitan.fetchKualitasJahitan(this.filterSelected)
        }
        if(this.filterSelected != null){
          vm.$refs.foodgrade.fetchFoodGrade(this.filterSelected)
        }
        if(this.filterSelected != null){
          vm.$refs.kemasanplastik.fetchKemasanPlastik(this.filterSelected)
        }
        if(this.filterSelected != null){
          vm.$refs.kualitasmakanan.fetchKualitasMakanan(this.filterSelected)
        }
        if(this.filterSelected != null){
          vm.$refs.rating.fetchRating(this.filterSelected)
        }
      },
      
      encryptParams(str){
        let salt = btoa(this.$app.appName);
        const hashids = new Hashids(salt, 5) // pad to length 10
        var hex = Buffer(str).toString('hex');
        let encoded = hashids.encodeHex(hex)
        return encoded
      },
      
      exportDataKategori() {
        window.location = this.$app.route('admin.kurasi.export_peserta_kurasi_kategori', {filter: this.filterSelected})
      },
      
      exportDataLegalitasUsaha() {
        window.location = this.$app.route('admin.kurasi.export_peserta_kurasi_legalitas', {filter: this.filterSelected})
      },
      exportDatakabupaten() {
        window.location = this.$app.route('admin.kurasi.export_peserta_kurasi_kabupaten', {filter: this.filterSelected})
      },
      
      exportDataKualitasProduk() {
        
        window.location = this.$app.route('admin.kurasi.export-kurasi-kulitas-produk', {filter: this.filterSelected})
      },
      exportDataBranding() {
        
        window.location = this.$app.route('admin.kurasi.export-kurasi-branding', {filter: this.filterSelected})
      },
    }
  }
</script>



<style scoped>

.body {
  margin: 0;
  font-family: "Poppins", "Montserrat", "Open Sans", "Segoe UI", "Source Sans Pro", -apple-system, BlinkMacSystemFont, "Helvetica Neue", Arial, sans-serif;
  font-size: 0.9375rem;
  font-weight: 400;
  line-height: 1.5;
  color: #495057;
  text-align: left;
  /* background-color: #f5f7fb; */
}
.dashboard-jakpreneur .bg-gradient-primary {
  background: -webkit-gradient(linear, left top, right top, from(#96b7ff), to(#7970fe)) !important;
  background: linear-gradient(to right, #f46a46, #f1c40f) !important;
}
.bg-gradient-success1
{
  background: -webkit-gradient(linear, left top, right top, from(#96b7ff), to(#7970fe)) !important;
  background: linear-gradient(to right, #FBB03B, #FBB03B) !important;
}
.bg-gradient-primary5
{
  background: -webkit-gradient(linear, left top, right top, from(#96b7ff), to(#7970fe)) !important;
  background: linear-gradient(to right, #f46a46, #f46a46) !important;
}
.bg-gradient-primary6
{
  background: -webkit-gradient(linear, left top, right top, from(#96b7ff), to(#7970fe)) !important;
  background: linear-gradient(to right, #F97C3E, #F97C3E) !important;
}
.bg-gradient-primary7
{
  background: -webkit-gradient(linear, left top, right top, from(#96b7ff), to(#7970fe)) !important;
  background: linear-gradient(to right, #F9983F, #F9983F) !important;
}
.bg-gradient-primary8
{
  background: -webkit-gradient(linear, left top, right top, from(#96b7ff), to(#7970fe)) !important;
  background: linear-gradient(to right, #FBB03B, #FBB03B) !important;
}
.bg-gradient-primary3 {
  background: -webkit-gradient(linear, left top, right top, from(#96b7ff), to(#7970fe)) !important;
  background: linear-gradient(to right, #F9643E, #F9643E) !important;
}
.bg-gradient-primary2 {
  background: -webkit-gradient(linear, left top, right top, from(#96b7ff), to(#7970fe)) !important;
  background: linear-gradient(to right, #F9643E, #F9643E) !important;
}
/* .noty_body{
  display: none;
}
.noty_progressbar
{
  display: none;
} */
.bg-gradient-primary1 {
  background: -webkit-gradient(linear, left top, right top, from(#96b7ff), to(#7970fe)) !important;
  background: linear-gradient(to right, #F9983F, #F9983F) !important;
}
.echarts {
  width: auto;
  height: 380px;
}
a.disabled:hover {
  text-decoration: none;
}
.rounded-card {
  border-radius:1rem !important;
}
.width-max{
  max-width: 100% !important;
}

.dashb-icon {
  background-color: rgb(255, 246, 231);
  padding: .45rem .55rem;
  border-radius: 6px;
  width: 40px;
  height: 40px;
  text-align: center;
  display: flex;
  justify-content: center;
  align-content: center;
  svg {
    align-self: center;
    font-size: 1.25rem;
  }
  
  &--orange {
    color: rgba(var(--brand-color),1);
  }
  &--purple {
    color: var(--purple);
  }
  &--gray {
    color: rgba(var(--brand-color),.3);
  }
  
  &.sm {
    width: 30px;
    height: 30px;
    svg {
      font-size: .95rem;
    }
  }
}
.list-unstyled-border li {
  border-bottom: 1px solid #f9f9f9;
  padding-bottom: 15px;
  margin-bottom: 15px; }
  .list-unstyled-border li .custom-checkbox {
    margin-right: 15px; }
    .list-unstyled-border li:last-child {
      margin-bottom: 0;
      padding-bottom: 0;
      border-bottom: none; }
      
      /* 3.13 Media */
      .media .media-title {
        margin-top: 0;
        margin-bottom: 5px;
        font-weight: 600;
        font-size: 15px;
        color: #34395e; }
        
        .budget-price {
          display: inline-block;
          width: 100%;
          display: flex;
          align-items: center;
          margin-bottom: 3px; }
          .budget-price .budget-price-square {
            width: 100%;
            height: 12px;
            background-color: #f9f9f9; }
            .budget-price .budget-price-label {
              font-size: 14px;
              font-weight: 600;
              margin-left: 30px; }
            </style>
            
            <style lang="scss">
            #dashboard-profil-usaha {
              .dashb-icon{
                background-color: #fff6e7;
                padding: .45rem .55rem;
                border-radius: 6px;
                text-align: center;
                display: -webkit-box;
                display: -ms-flexbox;
                display: flex;
                -webkit-box-pack: center;
                -ms-flex-pack: center;
                justify-content: center;
                -ms-flex-line-pack: center;
                align-content: center;
              }
              .chart-jenis-usaha {
                overflow-x: hidden;
                overflow-y: scroll;
                padding-right: 15px;
                
                *:focus {
                  outline: none;
                }
                
                &:hover {
                  &::-webkit-scrollbar{
                    background-color: rgba(230, 230, 230, .8);
                    &:hover {
                      background-color: rgba(230, 230, 230, 1);
                    }
                  }
                  &::-webkit-scrollbar-track {
                    box-shadow: inset 0 0 6px rgba(0, 0, 0, 0.1);
                    background-color: rgba(230, 230, 230, .8);
                    
                    &:hover {
                      background-color: rgba(230, 230, 230, 1);
                    }
                  }
                  &::-webkit-scrollbar-thumb {
                    box-shadow: inset 0 0 6px rgba(0, 0, 0, .1);
                    background-color: rgba(115, 115, 115, .3);
                    
                    &:hover {
                      background-color: rgba(115, 115, 115, .5);
                    }
                  }
                }
                
                &::-webkit-scrollbar {
                  width: .6rem;
                  background-color: rgba(230, 230, 230, 0);
                  
                  &:hover {
                    background-color: rgba(230, 230, 230, 0);
                  }
                }
                
                &::-webkit-scrollbar-track {
                  border-radius: 1.5rem;
                  background-color: rgba(230, 230, 230, 0);
                  
                  &:hover {
                    background-color: rgba(230, 230, 230, 0);
                  }
                }
                
                &::-webkit-scrollbar-thumb {
                  border-radius: 1.5rem;
                  background-color: rgba(115, 115, 115, 0);
                  
                  &:hover {
                    background-color: rgba(115, 115, 115, 0);
                  }
                }
              }
            }
          </style>