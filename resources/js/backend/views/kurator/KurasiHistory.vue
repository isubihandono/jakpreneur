<template>
  <div>
    <b-col lg="12" v-if="this.$app.user.is_tugas == 1">
      <b-card>
        <b-form>
          <!-- <b-row> -->
            <div v-for="(pilih, index) in model.addFilter" :key="index">
              <b-row class="col-lg-12">
                <div class="col-lg-5">
                  <template>
                    <div class="title">Pilih Filter</div>
                    <b-form-select
                    id="filterMaster"
                    v-model="filterMaster"
                    :options="dataMasterFilter"
                    size="sm"
                    class="mt-2 mb-4"
                    text-field="text"
                    value-field="value">
                    <template slot="first">
                      <option :value="null" selected>Semua</option>
                    </template>
                  </b-form-select>
                  <template slot="first">
                    <option :value="null" selected>Semua</option>
                  </template>
                </template>
                
              </div>
              
              
              
              <template v-if="resultMasterFilter == 'nama_kurator'">
                
                <b-col lg="5">
                  <div class="title">Nama Kurator :</div>
                  <b-form-select
                  id="filterOpsi"
                  v-model="filterIskurator"
                  :options="dataJenis"
                  size="sm"
                  class="mt-2"
                  text-field="nama"
                  value-field="id"
                  >
                  <template slot="first">
                    <option :value="null" selected>Semua Kurator</option>
                  </template></b-form-select
                  ></b-col>
                </template>
                
                <template v-else-if="resultMasterFilter == 'jenis_kelamin'">
                  <b-col lg="5">
                    <div class="title">Jenis Kelamin :</div>
                    <b-form-select
                    v-model="filterIsKelamin"
                    :options="OptKelamin"
                    size="sm"
                    class="mt-2"
                    text-field="text"
                    value-field="value"
                    >
                    <template slot="first">
                      <option :value="null" selected>Semua</option>
                    </template></b-form-select
                    ></b-col>
                  </template>
                  
                  <!-- wilayah_binaan -->
                  <template v-else-if="resultMasterFilter == 'skala_usaha'">
                    <b-col lg="5">
                      <div class="title">skala usaha :</div>
                      <b-form-select
                      v-model="filterIsSkala"
                      :options="OptSkala"
                      size="sm"
                      class="mt-2"
                      text-field="text"
                      value-field="value"
                      >
                      <template slot="first">
                        <option :value="null" selected>Semua</option>
                      </template>
                    </b-form-select>
                  </b-col>
                </template>
                
                <!-- Usia -->
                <template v-else-if="resultMasterFilter == 'usia'">
                  <b-col lg="5">
                    <div class="title">Usia :</div>
                    <b-form-input
                    id="usia"
                    name="usia"
                    v-model="filterIsUsia"
                    v-validate="'required'"
                    data-vv-name="usia"
                    data-vv-as="Usia"
                    data-vv-delay="600"
                    required
                    :class="{ 'is-invalid': errors.has('usia') }"
                    autocomplete="off"
                    >
                  </b-form-input>
                  <invalid-feedback
                  :error="errors.first('usia')"
                  ></invalid-feedback>
                </b-col>
              </template>
              
              <!-- wilayah_binaan -->
              <template v-else-if="resultMasterFilter == 'wilayah_binaan'">
                <b-col lg="5">
                  <div class="title">Wilayah Binaan :</div>
                  <b-form-select
                  v-model="filterIsWilayahBinaan"
                  :options="dataWilayahBinaan"
                  size="sm"
                  class="mt-2"
                  text-field="wilayah_binaan"
                  value-field="value"
                  >
                  <template slot="first">
                    <option :value="null" selected>Semua</option>
                  </template>
                </b-form-select>
              </b-col>
            </template>
            
            <!-- Kategori Produk -->
            <template v-else-if="resultMasterFilter == 'kategori_produk'">
              <b-col lg="5">
                <div class="title">Kategori Produk :</div>
                <b-form-select
                v-model="filterIsKategori"
                :options="dataKategori"
                size="sm"
                class="mt-2"
                text-field="jenis_usaha"
                value-field="value"
                >
                <template slot="first">
                  <option :value="null" selected>Semua</option>
                </template>
              </b-form-select>
            </b-col>
          </template>
          
          <!-- Tanggal Mulai Usaha -->
          <template v-else-if="resultMasterFilter == 'tanggal_mulai_usaha'">
            <b-col lg="5">
              <div class="title">Tanggal Mulai Usaha :</div>
              <p-datetimepicker
              id="tanggal_mulai_usaha"
              name="tanggal_mulai_usaha"
              v-model="filterIsMulaiUsaha"
              class="col-10"
              v-validate="'required'"
              data-vv-name="tanggal_mulai_usaha"
              data-vv-as="Tanggal Mulai Usaha "
              data-vv-delay="600"
              :class="{
                'is-invalid': errors.has('tanggal_mulai_usaha')
              }"
              required
              ></p-datetimepicker>
            </b-col>
          </template>
          
          <!-- Apakah Pernah Mengikuti Pameran Luar Negeri -->
          <template v-else-if="resultMasterFilter == 'pernah_mengikuti'">
            <b-col lg="5">
              <div class="title">Apakah Pernah Mengikuti Pameran Luar Negeri :</div>
              <b-form-select
              v-model="filterIsKelamin"
              :options="OptPernahMengikuti"
              size="sm"
              class="mt-2"
              text-field="text"
              value-field="value"
              >
              <template slot="first">
                <option :value="null" selected>Semua</option>
              </template>
            </b-form-select>
          </b-col>
        </template>
        
        <!-- Kepemilikan dapur untuk pembuatan produk (jika kategori food) -->
        <template v-else-if="resultMasterFilter == 'pemilik_dapur'">
          <b-col lg="5">
            <div class="title">Kepemilikan dapur untuk pembuatan produk (jika kategori food) :</div>
            <b-form-select
            v-model="filterIsPemilikDapur"
            :options="OptPemilikDapur"
            size="sm"
            class="mt-2"
            text-field="text"
            value-field="value"
            >
            <template slot="first">
              <option :value="null" selected>Semua</option>
            </template>
          </b-form-select>
        </b-col>
      </template>
      
      
      <!-- Apakah produk tersebut ramah lingkungan? -->
      <template v-else-if="resultMasterFilter == 'ramah_lingkungan'">
        <b-col lg="5">
          <div class="title">Apakah produk tersebut ramah lingkungan? :</div>
          <b-form-select
          v-model="filterIsRamahLingkungan"
          :options="OptRamahLingkungan"
          size="sm"
          class="mt-2"
          text-field="text"
          value-field="value"
          >
          <template slot="first">
            <option :value="null" selected>Semua</option>
          </template>
        </b-form-select>
      </b-col>
    </template>
    
    
    <!-- food_grade -->
    <template v-else-if="resultMasterFilter == 'food_grade'">
      <b-col lg="5">
        <div class="title">Apakah produk tersebut menggunakan material Food Grade? :</div>
        <b-form-select
        v-model="filterIsFoodGrade"
        :options="OptFoodGrade"
        size="sm"
        class="mt-2"
        text-field="text"
        value-field="value"
        >
        <template slot="first">
          <option :value="null" selected>Semua</option>
        </template>
      </b-form-select>
    </b-col>
  </template>
  
  
  <!-- material_plastik -->
  <template v-else-if="resultMasterFilter == 'material_plastik'">
    <b-col lg="5">
      <div class="title">Apakah produk tersebut menggunakan material plastik sebagai kemasan? :</div>
      <b-form-select
      v-model="filterIsMaterialPlastik"
      :options="OptMaterialPlastik"
      size="sm"
      class="mt-2"
      text-field="text"
      value-field="value"
      >
      <template slot="first">
        <option :value="null" selected>Semua</option>
      </template>
    </b-form-select>
  </b-col>
</template>

<!-- Legalitas usaha -->
<template v-else-if="resultMasterFilter == 'legalitas_usaha'">
  <b-col lg="5">
    <div class="title">Legalitas usaha :</div>
    <b-form-select
    v-model="filterIsLegalitasUsaha"
    :options="OptLegalitasUsaha"
    size="sm"
    class="mt-2"
    text-field="text"
    value-field="value"
    >
    <template slot="first">
      <option :value="null" selected>Semua</option>
    </template>
  </b-form-select>
</b-col>
</template>


<!-- branding -->
<template v-else-if="resultMasterFilter == 'branding'">
  <b-col lg="5">
    <div class="title">Branding & Storage Pemasaran :</div>
    <b-form-select
    v-model="filterIsBranding"
    :options="OptBranding"
    size="sm"
    class="mt-2"
    text-field="text"
    value-field="value"
    >
    <template slot="first">
      <option :value="null" selected>Semua</option>
    </template>
  </b-form-select>
</b-col>
</template>

<!-- rating -->
<template v-else-if="resultMasterFilter == 'rating'">
  <b-col lg="5">
    <div class="title">Rating :</div>
    <b-form-select
    v-model="filterIsRating"
    :options="OptRating"
    size="sm"
    class="mt-2"
    text-field="text"
    value-field="value"
    >
    <template slot="first">
      <option :value="null" selected>Semua</option>
    </template>
  </b-form-select>
</b-col>
</template>


<!-- rekomendasi -->
<template v-else-if="resultMasterFilter == 'rekomendasi'">
  <b-col lg="5">
    <div class="title">Rekomendasi :</div>
    <b-form-select
    v-model="filterIsRekomendasi"
    :options="OptRekomendasi"
    size="sm"
    class="mt-2"
    text-field="text"
    value-field="value"
    >
    <template slot="first">
      <option :value="null" selected>Semua</option>
    </template>
  </b-form-select>
</b-col>
</template>


<template v-else>
  <div class="col-lg-5">
    <div class="title">Opsi Filter</div>
    <b-form-select
    v-model="filterIsRekomendasi"
    :options="OptRekomendasi"
    size="sm"
    class="mt-2"
    text-field="text"
    value-field="value"
    >
    <template slot="first">
      <option :value="null" selected>Semua</option>
    </template>
  </b-form-select>
</div>

<template slot="first">
  <option :value="null" selected>Semua</option>
</template>
</template>

<div class="col-lg-2">
  <b-button
  @click="addPilihan(index)"
  :data-target="index"
  variant="success"
  class="mt-5"
  size="md"
  >+</b-button>

  <b-button
  v-if="lebihDariSatu(index)"
  @click="removePilihan(index)"
  variant="danger"
  class="mt-5"
  size="md"
  ><i class="fe fe-trash"></i
    ></b-button>
    
  </div>
  
  
</b-row>
</div>

<template>
  <b-col lg="1">
    <!-- <div class="title">Clear Filter</div> -->
    
  </b-col>
</template>
<!-- </b-row> -->
</b-form>

</b-card>
</b-col>  
<ve-loading :active="loading" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading>
<b-card>
  <template slot="header" v-if="this.$app.user.is_tugas == 1">
    <h3 class="card-title">Riwayat Kurasi</h3>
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

<template slot="header" v-if="this.$app.user.is_tugas != 1">
  <h3 class="card-title">Riwayat Kurasi</h3>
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

<b-datatables
ref="datasource"
@context-changed="onContextChanged"
search-route="admin.peserta-kurasi.history-produk-kurasi"
:args-route="{peserta: this.$app.user.profil.slug_path,
  is_kurator: filterIskurator,
  is_kelamin: filterIsKelamin,
  is_skala: filterIsSkala,
  is_wilayahbinaan: filterIsWilayahBinaan,
  is_tanggalmulaiusaha: filterIsMulaiUsaha,
  is_kategori: filterIsKategori,
  is_usia: filterIsUsia,
  is_pemilikdapur: filterIsPemilikDapur,
  is_ramahlingkungan: filterIsRamahLingkungan,
  is_foodgrade: filterIsFoodGrade,
  is_materialplastik: filterIsMaterialPlastik,
  is_legalitasusaha: filterIsLegalitasUsaha,
  is_branding: filterIsBranding,
  is_rating: filterIsRating,
  is_rekomendasi: filterIsRekomendasi}"
  :length-change="true"
  :paging="true"
  :infos="true"
  :search="true"
  :export-data="false"
  :selected.sync="selected"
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
  sort-by="peserta_kurasi.created_at"
  :sort-desc="true"
  v-model="showedItems"
  >
  <template slot="HEAD_checkbox" slot-scope>
    <b-form-checkbox :value="true" @click.native.stop @change="checkedAll($event)"></b-form-checkbox>
  </template>
  <template slot="checkbox" slot-scope="row">
    <b-form-checkbox class="selector" :value="row.item.id" v-model="selected"></b-form-checkbox>
  </template>
  <template slot="nomor" slot-scope="row">
    <span>{{ getRowNumber(row.index) }}</span>
  </template>
  <template slot="produk" slot-scope="{ item }">
    <div class="d-flex">
      <b-img :src="item.produk.image" class="rounded" width="55px"></b-img>
      <div>
        <div class="produk-details px-3">
          <div class="fs-sm">{{ item.produk.nama_produk }}</div>
          <div class="fw-600">Rp. {{ item.produk.harga_asli | separator }}</div>
        </div>
      </div>
    </div>
    <hr class="my-2">
    <div class="peserta">
      <div class="fs-nano fw-600">Nama Peserta</div>
      <div class="fw-600">{{ item.peserta.nama }}</div>
    </div>
  </template>
  <template slot="kurasi" slot-scope="{ item }">
    <div class="fw-600">{{ item.kurasi.nama_kurasi }}</div>
    <div class="fs-nano fw-600 mt-1">Penyelenggara</div>
    <div class="fs-sm">{{ item.kurasi.penyelenggara }}</div>
    <div class="fs-nano fw-600">Pelaksanaan</div>
    <div class="fs-sm">{{ item.kurasi.pelaksanaan }}</div>
  </template>
  <template slot="status_kurasi" slot-scope="{ item }">
    <div class="fw-600">{{ item.produk.status_kurasi }}</div>
    <template v-if="item.nilai_akhir">
      <div class="fs-nano fw-600 mt-2">Nilai Akhir</div>
      <div class="fs-lg fw-600"><b-badge variant="info" pill class="px-2 py-1">{{ item.hasil_akhir }}</b-badge></div>
    </template>
  </template>
  <template slot="kriteria" slot-scope="{ item }">
    <div class="fs-sm">{{ item.kriteria ? item.kriteria.nama : null }}</div>
  </template>
  <template slot="actions" slot-scope="{ item }">
    <b-button
    size="sm"
    variant="primary"
    @click="showDetail(item)"
    v-b-tooltip.hover
    title="Detail"
    class="mr-1"
    >
    <i class="fe fe-list"></i>
  </b-button>
</template>
</b-table>
</b-datatables>
</b-card>

<b-modal
size="md"
id="penilaian-produk-peserta"
hide-footer
centered
v-model="modal.show"
no-enforce-focus
no-close-on-backdrop
no-close-on-esc
>
<template slot="modal-title">Detail Penilaian</template>
<detail-penilaian :selected="modal.selected"></detail-penilaian>
</b-modal>
</div>
</template>

<script>
import form from '../../mixins/form'
import table from '@/backend/mixins/table'
import _ from 'lodash'


export default {
  name: 'KurasiHistory',
  components: {
    DetailPenilaian: () =>
    import(/* webpackChunkName: "kurasi-history" */ '@/backend/views/peserta/kurasi/DetailPenilaian'),
  },
  mixins: [table],
  data() {
    return {
      loading: false,
      modelName: 'kurasi',
      resourceRoute: 'kurasi',
      filterIskurator: null,
      filterIsKelamin: null,
      filterIsSkala: null,
      filterIsWilayahBinaan: null,
      filterIsKategori: null,
      filterMaster: null,
      filterIsUsia: null,
      filterIsPemilikDapur: null,
      filterIsRamahLingkungan: null,
      filterIsFoodGrade: null,
      filterIsMaterialPlastik: null,
      filterIsLegalitasUsaha: null,
      filterIsBranding: null,
      filterIsRating: null,
      filterIsRekomendasi: null,
      filterIsMulaiUsaha: null,
      resultMasterFilter: null,
      model:{
        addFilter:[
        {
          filterMaster:null,
          filterOpsi: null
        }
        ],
      },
      fields: [
      { key: 'actions', label: this.$t('labels.actions'), class: 'nowrap w-2' },
      { key: 'nomor', label: '#' },
      {
        key: 'produk',
        label: 'Nama Produk/Peserta',
        sortable: true
      },
      {
        key: 'kurasi',
        label: 'Nama Kurasi',
        sortable: true
      },
      {
        key: 'kriteria',
        label: 'Kriteria',
        sortable: true
      },
      {
        key: 'status_kurasi',
        label: 'Status Kurasi',
        sortable: true
      },
      ],
      modal: {
        show: false,
        selected: null
      },
      actions: null,
      OptTahun: [
      { value: '2023', text: '2023' },
      { value: '2022', text: '2022' },
      { value: '2021', text: '2021' },
      { value: '2020', text: '2021' },
      { value: '2019', text: '2019' },
      ],
      OptKelamin: [
      { value: '1', text: 'Laki laki' },
      { value: '2', text: 'Perempuan' },
      ],
      OptSkala: [
      { value: 'B2B', text: 'B2B' },
      { value: 'C2C', text: 'C2C' },
      ],
      OptPernahMengikuti: [
      { value: 'pernah', text: 'Pernah' },
      { value: 'belumpernah', text: 'Belum Pernah' },
      ],
      OptPemilikDapur: [
      { value: '100', text: 'Dapur rumah tangga' },
      { value: '50', text: 'Dapur terpisah' },
      { value: null, text: 'Bukan kuliner' },
      ],
      OptRamahLingkungan: [
      { value: '100', text: 'Ya' },
      { value: '50', text: 'Mungkin' },
      { value: null, text: 'Tidak' },
      ],
      OptFoodGrade: [
      { value: '100', text: 'Ya' },
      { value: '50', text: 'Mungkin' },
      { value: null, text: 'Tidak' },  
      ],
      OptMaterialPlastik: [
      { value: '100', text: 'Ya' },
      { value: '50', text: 'Mungkin' },
      { value: null, text: 'Tidak' },  
      ],
      OptLegalitasUsaha: [
      { value: 'NIB', text: 'NIB' },
      { value: 'bpom', text: 'BPOM' },
      { value: 'md', text: 'MD' },
      { value: 'iumk', text: 'IUMK' },
      { value: 'pirt', text: 'PIRT' },
      { value: 'halal', text: 'HALAL' },
      { value: 'hak paten', text: 'HAK PATEN' },
      { value: null, text: 'Tidak ada' },
      { value: 'lainnya', text: 'Lainnya' },
      ],
      OptBranding: [
      { value: 'Instagram', text: 'Instagram' },
      { value: 'Facebook', text: 'Facebook' },
      { value: 'TikTok', text: 'TikTok' },
      { value: 'WhatsApp', text: 'WhatsApp' },
      { value: 'Antar teman', text: 'Antar teman' },
      { value: 'Tokopedia', text: 'Tokopedia' },
      { value: 'Lazada', text: 'Lazada' },
      { value: 'Bukalapak', text: 'Bukalapak' },
      { value: 'BliBli', text: 'BliBli' },
      { value: 'JD.ID', text: 'JD.ID' },
      { value: 'GoFood', text: 'GoFood' },
      { value: 'GrabFood', text: 'GrabFood' },
      { value: 'Shopee Food', text: 'Shopee Food' },
      { value: 'Pameran', text: 'Pameran' },
      { value: 'Lainnya', text: 'Lainnya' },
      ],
      OptRating: [
      { value: 'A', text: 'Grade A' },
      { value: 'B', text: 'Grade B' },
      { value: 'C', text: 'Grade C' },
      { value: 'D', text: 'Grade D' },
      ],
      OptRekomendasi: [
      { value: 'Pameran Luar Negeri', text: 'Pameran Luar Negeri' },
      { value: 'Pameran Dalam Negeri', text: 'Pameran Dalam Negeri' },
      { value: 'Ekspor', text: 'Ekspor' },
      { value: 'Mall Kelas A', text: 'Mall Kelas A' },
      { value: 'Mall Kelas B', text: 'Mall Kelas B' },
      { value: 'Balai Kota', text: 'Balai Kota' },
      { value: 'Walikota', text: 'Walikota' },
      { value: 'Kecamatan', text: 'Kecamatan' },
      { value: 'Tidak direkomendasikan', text: 'Tidak direkomendasikan' },
      ],
      dataMasterFilter: [
      { value: 'nama_kurator', text: 'Nama Kurator' },
      { value: 'jenis_kelamin', text: 'Jenis Kelamin' },
      { value: 'skala_usaha', text: 'Sekala Usaha' },
      { value: 'usia', text: 'Usia' },
      { value: 'wilayah_binaan', text: 'Wilayah Binaan' },
      { value: 'kategori_produk', text: 'Kategori Produk' },
      { value: 'tanggal_mulai_usaha', text: 'Tanggal Mulai Usaha' },
      { value: 'pernah_mengikuti', text: 'Apakah Pernah Mengikuti Pameran Luar Negeri' },
      { value: 'pemilik_dapur', text: 'Kepemilikan dapur untuk pembuatan produk (jika kategori food)' },
      { value: 'ramah_lingkungan', text: 'Apakah produk tersebut ramah lingkungan?' },
      { value: 'food_grade', text: 'Apakah produk tersebut menggunakan material Food Grade?' },
      { value: 'material_plastik', text: 'Apakah produk tersebut menggunakan material plastik sebagai kemasan?' },
      { value: 'legalitas_usaha', text: 'Legalitas usaha' },
      { value: 'branding', text: 'Branding & Storage Pemasaran' },
      { value: 'rating', text: 'Rating' },
      { value: 'rekomendasi', text: 'Rekomendasi' },
      ],
      dataJenisUsaha: [],
      dataJenis: [],
      dataWilayahBinaan: [],
      dataKategori: [],
      args: {}
    }
  },
  watch: {
    filterIskurator: {
      handler(data) {
        this.onFilterIsKurator(data)
      }
    },
    filterIsKelamin: {
      handler(data) {
        this.onFilterIsKelamin(data)
      }
    },
    filterIsSkala: {
      handler(data) {
        this.onFilterIsSkala(data)
      }
    },
    filterIsWilayahBinaan: {
      handler(data) {
        this.onfilterIsWilayahBinaan(data)
      }
    },
    filterIsKategori: {
      handler(data) {
        this.onfilterIsKategori(data)
      }
    },
    filterIsUsia: {
      handler(data) {
        this.onfilterIsUsia(data)
      }
    },
    filterIsPemilikDapur: {
      handler(data) {
        this.onfilterIsPemilikDapur(data)
      }
    },
    filterIsRamahLingkungan: {
      handler(data) {
        this.onfilterIsRamahLingkungan(data)
      }
    },
    filterIsFoodGrade: {
      handler(data) {
        this.onfilterIsFoodGrade(data)
      }
    },
    filterIsMaterialPlastik: {
      handler(data) {
        this.onfilterIsMaterialPlastik(data)
      }
    },
    filterIsLegalitasUsaha: {
      handler(data) {
        this.onfilterIsLegalitasUsaha(data)
      }
    },
    filterIsBranding: {
      handler(data) {
        this.onfilterIsBranding(data)
      }
    },
    filterIsRating: {
      handler(data) {
        this.onfilterIsRating(data)
      }
    },
    filterIsMulaiUsaha:  {
      handler(data) {
        this.onfilterIsMulaiUsaha(data)
      }
    },
    filterIsRekomendasi: {
      handler(data) {
        this.onfilterIsRekomendasi(data)
      }
    },
    filterMaster: {
      handler(data) {
        this.onFilterMaster(data)
      }
    },
    
  },
  created() {
    this.getKurator()
    this.getWilayahBinaan()
    this.getKategori()
  },
  
  methods: {
    addPilihan(data) {
      this.model.addFilter.push({
        filterMaster: null,
      })
    },
    lebihDariSatu(data) {
      if (data > 0) return true
      return false
    },
    removePilihan(id) {
      let index = this.model.addFilter.indexOf(id)
      this.model.addFilter.splice(index, 1)
    },
    async getKurator() {
      vm.$http.get(vm.$app.route('admin.kurasi.getKurator')).then(res => {
        this.dataJenis = res.data
      })
    },
    async getWilayahBinaan() {
      vm.$http.get(vm.$app.route('admin.kurasi.getWilayahBinaan')).then(res => {
        this.dataWilayahBinaan = res.data.data
      })
    },
    async getKategori() {
      vm.$http.get(vm.$app.route('admin.kurasi.getKategori')).then(res => {
        this.dataKategori = res.data
      })
    },
    onFilterIsKurator(data) {
      this.filterIskurator = data
      this.onContextChanged()
    },
    
    onFilterIsKelamin(data) {
      this.filterIsKelamin = data
      this.onContextChanged()
    },
    onFilterIsSkala(data) {
      this.filterIsSkala = data
      this.onContextChanged()
    },
    onfilterIsWilayahBinaan(data) {
      this.filterIsWilayahBinaan = data
      this.onContextChanged()
    },
    onfilterIsKategori(data) {
      this.filterIsKategori = data
      this.onContextChanged()
    },
    onfilterIsUsia(data) {
      this.filterIsUsia = data
      this.onContextChanged()
    },
    onfilterIsPemilikDapur(data) {
      this.filterIsPemilikDapur = data
      this.onContextChanged()
    },
    onfilterIsRamahLingkungan(data) {
      this.filterIsRamahLingkungan = data
      this.onContextChanged()
    },
    onfilterIsFoodGrade(data) {
      this.filterIsFoodGrade = data
      this.onContextChanged()
    },
    onfilterIsMaterialPlastik(data) {
      this.filterIsMaterialPlastik = data
      this.onContextChanged()
    },
    onfilterIsLegalitasUsaha(data) {
      this.filterIsLegalitasUsaha = data
      this.onContextChanged()
    },
    onfilterIsBranding(data) {
      this.filterIsBranding = data
      this.onContextChanged()
    },
    onfilterIsRating(data) {
      this.filterIsRating = data
      this.onContextChanged()
    },
    onfilterIsRekomendasi(data) {
      this.filterIsRekomendasi = data
      this.onContextChanged()
    },
    onfilterIsMulaiUsaha(data) {
      this.filterIsMulaiUsaha = data
      this.onContextChanged()
    },
    
    
    onFilterMaster(data) {
      this.resultMasterFilter = data
    },
    
    showDetail(item) {
      let {produk, peserta, kriteria, penilaian, kurasi, tgl_kurasi, hasil_akhir} = item
      this.modal.selected = {produk, peserta, kriteria, penilaian, kurasi, tgl_kurasi, hasil_akhir}
      this.modal.show = true
    },
    
    clearFilter(){
      window.location.reload()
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

.card .card .card-body{
  padding: 0.75rem 0.75rem;
}
.b-radius {
  border-radius: 1rem;
}
.btn, .btn:hover {
  color: white !important;
}
.people-label {
  font-size: .7rem;
  font-weight: bold;
}
.skpd-small {
  font-size: .66rem;
}
</style>
<style lang="scss">
.collapse-pendamping {
  .list-group-item {
    padding: .4rem .5rem;
  }
}
.w-2 {
  width: 2% !important;
}
</style>
