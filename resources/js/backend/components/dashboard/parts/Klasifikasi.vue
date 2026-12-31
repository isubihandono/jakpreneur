<template>
  <b-card :style="`height:${loading ? height : 564}px`" body-class="pb-6 mb-4">
    <div class="dashboard-components fasilitas-wrapper">
      <div class="d-flex justify-content-start align-content-center">
        <div class="dashb-icon sm text-info align-self-center">
          <fa-icon icon="sitemap"></fa-icon>
        </div>
        <div class="pl-3 align-self-center flex-grow-1">
          <div class="title">Klasifikasi</div>
        </div>
        <div class="ml-auto">
          <b-dropdown
            size="sm"
            class="mt-n1 mb-0"
            right no-caret
            variant="link"
            toggle-class="text-decoration-none"
            v-if="!$app.user.is_admin_bpk"
          >
            <template slot="text">
              <i class="fe fe-more-vertical"></i>
            </template>
            <b-dropdown-item-button @click.prevent="beforeExport">
              <i class="fe fe-download"></i> Export
            </b-dropdown-item-button>
          </b-dropdown>
        </div>
      </div>
      <b-row>
        <b-col cols="12">
          <div class="dhsbrd-klasifikasi pt-2 pb-2">
            <loading
              v-if="loading"
              :loading="loading"
              :counts="4"
              width="400"
              height="660"
              type="klasifikasi">
            </loading>
            <template v-else>
              <div class="fasilitas-title mt-1">Tahun {{ klasifikasi.tahun }}</div>
              <template v-for="(data, key) in klasifikasi.detail">
                <div :key="key" :class="`dhsbrd-klasifikasi--item cls-${data.code}`">
                  <div class="title">{{ data.nama }}</div>
                  <div class="value">{{ data.jumlah | numeral(0,0) }}</div>
                  <b-progress
                    animated
                    height="6px"
                    :striped="true"
                    variant="info"
                    :value="data.jumlah"
                    :max="total">
                  </b-progress>
                </div>
              </template>
            </template>
          </div>
        </b-col>
      </b-row>
    </div>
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
  </b-card>
</template>

<script>
import Loading from "@/backend/components/Loading"

export default {
  name: 'Klasifikasi',
  components: {
    Loading,
    Konfirmasi: () => import('@/backend/components/dashboard/parts/details/Konfirmasi.vue'),
  },
  props: {
    height: {
      type: [String, Number],
      default: 'auto'
    }
  },
  data() {
    return {
      loading: false,
      klasifikasi: null,
      total: 0,
      confirmExport: false,
      exportYear: null,
      exportType: null,
      exportUrl: null,
      optYear: null,
    }
  },
  created() {
    this.fetchKlasifikasi()
  },
  methods: {
    async fetchKlasifikasi() {
      this.loading = true
      try {
        let { data } = await this.$http.get(
          this.$app.route(`admin.dashboard.peserta_klasifikasi`)
        )
        this.klasifikasi = data

        this.total = data.detail.reduce((accum, item) => {
          return accum + parseFloat(item.jumlah)
        }, 0)

        this.loading = false
      } catch (error) {
        this.loading = false
        this.$app.error(error)
      }
    },
    // async exportData() {
    //   window.location = this.$app.route('admin.dashboard.export_peserta_klasifikasi')
    // },
    setOptionYear(data) {
      this.optYear = !_.isEmpty(data) ? _.map(data, function(el){
        return {
          'text' : el,
          'value' : el
        }
      }) : []
      this.optYear.unshift({
        'text' : 'Pilih Tahun',
        'value' : null
      })
    },
    beforeExport() {
      this.confirmExport = true
      let filter = this.klasifikasi.avail_year
      this.setOptionYear(filter)
      this.exportUrl = 'admin.dashboard.export_peserta_klasifikasi'
    },
  }
}
</script>

<style lang="scss">
.dhsbrd-klasifikasi {
  .fasilitas-title {
    padding: .15rem 0;
    margin-bottom: 1.4rem;
    font-size: .85rem;
    color: var(--secondary);
  }
  &--item {
    position: relative;
    z-index:1;
    overflow:hidden; /*if you want to crop the image*/
    padding: .8rem .9rem;
    margin-top: .9rem;
    border-radius: 10px;

    $colors: (
      "cls-1": #36D1DC,
      "cls-2": #00b09b,
      "cls-3": #f7b733,
      "cls-4": #777E87,
    );
    @each $order, $color in $colors {
      &.#{$order} {
        background-color: $color;
      }
    }

    .title {
      font-size: .85rem;
      margin-bottom: .2rem;
      font-weight: lighter;
    }
    .value {
      font-size: 1.5rem;
      font-weight: 500;
    }
    .title, .value {
      color: rgb(255, 255, 255);
    }
    &::before{
      content:url("/assets/jakpreneur/bg-flow.png");
      z-index: -1;
      position: absolute;
      left: 13.5%;
      top: -187px;
      opacity: 0.3;
      transform: scale(.3);
    }
  }
}
</style>
