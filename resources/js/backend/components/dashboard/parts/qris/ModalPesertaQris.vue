<template>
  <div id="indikator-peserta-qris">
    <div class="dashboard-components">
      <div class="d-flex justify-content-start align-content-center">
        <div class="dashb-icon sm text-info align-self-center">
          <i class="fe fe-activity"></i>
        </div>
        <div class="pl-3 align-self-center flex-grow-1">
          <div class="title">Indikator Peserta QRIS</div>
        </div>
      </div>

      <div class="tab-actions">
        <div class="filter d-flex align-items-center">
          <b-row>
            <b-col lg="12" md="12" sm="12">
              <b-form-checkbox-group
              v-model="selectedFilter"
              :options="filters"
              value-field="value"
              text-field="name"
              :disabled="loading"
              ></b-form-checkbox-group>
            </b-col>
          </b-row>
        </div>
      </div>

      <b-tabs content-class="mt-3" align="left" class="mt-5 dshbrd-indikator" pills>
        <b-tab title="Omset">
          <div class="d-flex flex-column mt-2">
            <loading
            v-if="loading"
            :loading="loading"
            :counts="1"
            class="mt-n2"
            width="700"
            height="300"
            type="single-full2"
            >
          </loading>
          <template v-else>
            <div class="text-center">
              <omset :loading="loading" :tahun="selectedFilter" :owner_nik="this.owner_nik"></omset>
            </div>
          </template>
        </div>
      </b-tab>
      <b-tab title="Omset QRIS" active>
        <div class="d-flex flex-column mt-2">
          <loading
          v-if="loading"
          :loading="loading"
          :counts="1"
          class="mt-n2"
          width="700"
          height="300"
          type="single-full2"
          >
        </loading>
        <template v-else>
          <div class="text-center">
            <omset-qris :loading="loading" :tahun="selectedFilter" :owner_nik="this.owner_nik"></omset-qris>
          </div>
        </template>
      </div>
    </b-tab>
    <b-tab title="Aset">
      <div class="d-flex flex-column mt-2">
        <loading
        v-if="loading"
        :loading="loading"
        :counts="1"
        class="mt-n2"
        width="700"
        height="300"
        type="single-full2"
        >
      </loading>
      <template v-else>
        <div class="text-center">
          <aset :loading="loading" :tahun="selectedFilter" :owner_nik="this.owner_nik"></aset>
        </div>
      </template>
    </div>
  </b-tab>
  <b-tab title="Tenaga Kerja">
    <div class="d-flex flex-column mt-2">
      <loading
      v-if="loading"
      :loading="loading"
      :counts="1"
      class="mt-n2"
      width="700"
      height="300"
      type="single-full2"
      >
    </loading>
    <template v-else>
      <div class="text-center">
        <tenaga-kerja :loading="loading" :tahun="selectedFilter" :owner_nik="this.owner_nik"></tenaga-kerja>
      </div>
    </template>
  </div>
</b-tab>
</b-tabs>
</div>
</div>
</template>

<script>
import Loading from "@/backend/components/Loading"

export default {
  name:'ModalPesertaQris',
  components:{
    Omset: () => import('@/backend/components/dashboard/parts/qris/_omsetChart.vue'),
    OmsetQris: () => import('@/backend/components/dashboard/parts/qris/_qrisChart.vue'),
    Aset: () => import('@/backend/components/dashboard/parts/qris/_asetChart.vue'),
    TenagaKerja: () => import('@/backend/components/dashboard/parts/qris/_tenagaKerjaChart.vue'),
    Loading
  },
  props: {
    owner_nik: {
      type: [Number, String],
      default: null,
    },
  },
  data(){
    return {
      loading: false,
      selectedFilter: [],
      filters: [],
    }
  },
  watch: {
    selectedFilter(newVal) {
      this.startFilterIndikator()
    }
  },
  async created() {
    this.getFilters()
  },
  methods: {
    async getFilters(){
      let { data } = await this.$http.get(
      this.$app.route(`admin.filters`)
      )

      this.filters = data
      let cy = _.filter(data, { 'cy': true }).map(v => v.value)
      this.selectedFilter = cy
    },
    startFilterIndikator() {
      this.onFilterIndikator('', () => {})
    },
    onFilterIndikator(search, loadingIndikator) {
      this.loading = true
      this.filterIndikator(loadingIndikator, search, this)
    },
    filterIndikator: _.debounce((loadingIndikator, search, vm) => {
      vm.loading = false
    }, 400),
  },
}
</script>

<style lang="scss">
@import '@sass/backend/_variables.scss';
@import '@sass/backend/_breakpoint.scss';

#indikator-peserta-qris{
  .dashboard-components{
    .tab-actions {
      float: right;
      max-width: 65%;
      .filter {
        margin-top: 10px;
        font-size: .8rem;
        background: rgba(233, 237, 242, 0.4);
        padding: 14px;
        padding-bottom: 12px;
        border-radius: $radius;
        margin-bottom: 10px;
        box-shadow: $box-shadow-hover-sm;

        .custom-checkbox {
          min-width: 55px;
          margin-right: .6rem
        }
      }
    }
    .dshbrd-indikator{
      .tab-content{
        border: none !important;

        .tab-pane {
          padding: 0;
        }
      }

      .nav-pills {
        .nav-link{
          border-radius: 10px;
        }
      }
    }
  }
}
</style>
