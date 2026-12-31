<template>
  <b-card>
    <div class="dashboard-components fasilitas-wrapper">
      <div class="d-flex justify-content-start align-content-center">
        <div class="dashb-icon sm text-info align-self-center">
          <fa-icon icon="file-contract"></fa-icon>
        </div>
        <div class="pl-3 align-self-center flex-grow-1">
          <div class="title">Capaian Realisasi</div>
        </div>
      </div>
      <div class="capaian-realisasi d-flex flex-column mt-2 mb-3">
        <div v-if="loading" class="fasilitas d-flex justify-content-start">
          <div class="fasilitas-title align-self-center mr-auto">Fasilitas</div>
          <div class="fasilitas-title align-self-center">Jumlah Peserta</div>
          <div class="fasilitas-title align-self-center"></div>
        </div>
        <loading
          v-if="loading"
          :loading="loading"
          :counts="7"
          width="180"
          height="123"
          type="dashboard-fasilitas">
        </loading>
        <template v-else>
          <div class="fasilitas d-flex justify-content-start">
            <div class="fasilitas-title align-self-center mr-auto">Fasilitas</div>
            <div class="fasilitas-title align-self-center">Jumlah Peserta</div>
            <div class="fasilitas-title align-self-center"></div>
            <div class="fasilitas-title align-self-center"></div>
          </div>
          <template v-for="(item, key) in realisasi">
            <div :key="key" :class="`fasilitas d-flex justify-content-start ${(key % 2) ? 'odd' : 'even'}`">
              <div class="fasilitas--icon align-self-center">
                <img :src="`/assets/jakpreneur/tahapan/${item.urutan}.svg`" width="50px">
              </div>
              <div class="fasilitas--name text-uppercase align-self-center mr-auto">{{ item.nama }}</div>
              <div class="fasilitas--count align-self-center">{{ item.jumlah | numeral('0,0.') }}</div>

              <!-- Export Start -->
              <div class="fasilitas--action align-self-center">
                <b-button variant="light" pill class="btn-more" @click.prevent="beforeExport(item.nama)" v-b-tooltip.hover title="Export">
                  <i class="fe fe-download"></i>
                </b-button>
              </div>
              <!-- Export END -->

              <div class="fasilitas--action align-self-center">
                <b-button variant="light" pill class="btn-more" @click="selectFasilitas(item)" v-b-tooltip.hover title="Lihat Detail">
                  <i class="fe fe-chevron-right"></i>
                </b-button>
              </div>
            </div>
          </template>
        </template>
      </div>
      <b-modal
        v-model="confirmExport"
        id="modal-show-confirm"
        size="sm"
        :title="'EXPORT '+exportType"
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
  </b-card>
</template>

<script>
import Hashids from 'hashids'

import "@/vendor/echart/theme/walden"
import {getDetailRealisasi, getSeriesPendamping} from '@/frontend/data/jakpreneur';
import Loading from "@/backend/components/Loading"

export default {
  name: 'CapaianRealisasi',
  components: {
    Loading,
    Konfirmasi: () => import('@/backend/components/dashboard/parts/details/Konfirmasi.vue'),
  },
  props: {
    height: {
      type: [String, Number],
      default: 530
    }
  },
  data() {
    return {
      loading: false,
      realisasi: [],
      loadingPendamping: false,
      confirmExport: false,
      exportYear: null,
      exportType: null,
      exportUrl: null,
      optYear: [],
      seriesRealisasi: {},
      seriesDoesntHavePendamping: {},
      dataRealisasi: {},
      dataDoesntHavePendamping: {},
      theme: 'walden',
      tahun: null,
      type: null,
      initOptions: {
        renderer: 'canvas',
      },
    }
  },
  created() {
    this.fetchRealisasi()
    this.fetchRealisasiExport()
    this.fetchDoesntHavePendamping()
  },
  methods: {
    async fetchRealisasi() {
      this.loading = true
      try {
        let { data } = await this.$http.get(
          this.$app.route(`admin.dashboard.peserta_realisasi`)
        )
        this.realisasi = data
        this.loading = false
      } catch (error) {
        this.loading = false
        this.$app.error(error)
      }
    },
    selectFasilitas(e) {
      let obj = _.omit(e, ['jumlah']);
      let param = this.encryptParams(JSON.stringify(obj))
      this.$router.push({name: 'dashboard_fasilitas', params: {urutan: param}})
    },
    encryptParams(str){
      let salt = btoa(this.$app.appName);
      const hashids = new Hashids(salt, 5) // pad to length 10
      var hex = Buffer(str).toString('hex');
      let encoded = hashids.encodeHex(hex)
      return encoded
    },
    // Export Start
    async fetchRealisasiExport() {
      this.loading = true
      this.$http.get(
        route('admin.dashboard.details_realisasi')
      ).then(realisasi => {
        this.seriesRealisasi = getDetailRealisasi(realisasi.data)
        this.dataRealisasi = realisasi.data.pop()
      }).catch(error => {
        this.$app.error(error)
      }).finally(()=> this.loading = false)
    },
    async fetchDoesntHavePendamping() {
      this.loadingPendamping = true
      this.$http.get(
        route('admin.dashboard.have_pendamping')
      ).then(data => {
        this.seriesDoesntHavePendamping = getSeriesPendamping(data.data)
        // this.dataDoesntHavePendamping = data.data
      }).catch(error => {
        this.$app.error(error)
      }).finally(()=> this.loadingPendamping = false)
    },
    setOptionYear(data) {
      this.optYear = !_.isEmpty(data) ? _.map(data, function(el){
        return {
          'text' : el.tahun,
          'value' : el.tahun
        }
      }) : []
      this.optYear.unshift({
        'text' : 'Semua Tahun',
        'value' : 'all'
      }),
      this.optYear.unshift({
        'text' : 'Pilih Tahun',
        'value' : null
      })
    },
    beforeExport(type) {
      this.confirmExport = true
      this.exportType = type
      let filter = type == 'realisasi-capaian' ? this.dataRealisasi : this.dataRealisasi
      this.setOptionYear(filter)
      // Export type var Start
      if(type=='PENDAFTARAN')
        this.exportUrl = type == 'PENDAFTARAN' ? 'admin.dashboard.export_capreal_peserta_pendaftaran' : 'admin.dashboard.export_peserta_belum_set'
      else if(type=='PELATIHAN')
        this.exportUrl = type == 'PELATIHAN' ? 'admin.dashboard.export_capreal_peserta_pelatihan' : 'admin.dashboard.export_peserta_belum_set'
      else if(type=='PENDAMPINGAN')
        this.exportUrl = type == 'PENDAMPINGAN' ? 'admin.dashboard.export_capreal_peserta_pendampingan' : 'admin.dashboard.export_peserta_belum_set'
      else if(type=='PERIJINAN')
        this.exportUrl = type == 'PERIJINAN' ? 'admin.dashboard.export_capreal_peserta_perijinan_export' : 'admin.dashboard.export_peserta_belum_set'
      else if(type=='PEMASARAN')
        this.exportUrl = type == 'PEMASARAN' ? 'admin.dashboard.export_capreal_peserta_pemasaran' : 'admin.dashboard.export_peserta_belum_set'
      else if(type=='PELAPORAN KEUANGAN')
        this.exportUrl = type == 'PELAPORAN KEUANGAN' ? 'admin.dashboard.export_capreal_peserta_pelaporan_keuangan' : 'admin.dashboard.export_peserta_belum_set'
      else if(type=='PEMODALAN')
        this.exportUrl = type == 'PEMODALAN' ? 'admin.dashboard.export_capreal_peserta_pemodalan' : 'admin.dashboard.export_peserta_belum_set'
      // Export type var END
      // this.exportUrl = type == 'realisasi-capaian' ? 'admin.dashboard.export_peserta_pendaftaran' : 'admin.dashboard.export_peserta_belum_set'
      
    },
  }
}
</script>

<style lang="scss">
@mixin btn-white {
  box-shadow: 0 1px 2px -1px rgba(150,170,180,0.5);
  text-align: center;
  padding: 8px 0;
  font-size: 20px;
  line-height: 1.375;
  border-radius: 15px;
  color: #aaa;
}

.fasilitas-wrapper {
  .btn-more {
    @include btn-white;
    width: 40px;
    height: 40px;

    &:after {
      display: none;
    }
  }
}

.capaian-realisasi {
  .fasilitas {
    padding: .45rem 0;
    font-size: .8rem;

    [class^="fasilitas--"],
    [class*=" fasilitas--"] {
      padding: .15rem .6rem;
    }

    .fasilitas-title {
      padding: .15rem .6rem;
      font-size: .85rem;
      color: var(--secondary);
    }

    &--count {
      padding-right: 1.2rem !important;
      font-size: 1.15rem;
      font-weight: 500;
    }
    &.even {
      background-color: var(--white);
    }
    &.odd {
      background-color: rgb(249, 251, 254);
    }
  }
}
</style>
