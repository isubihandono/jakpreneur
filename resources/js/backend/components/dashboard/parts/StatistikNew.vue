<template>
  <b-card body-class="p-0 ml-n2 mr-n2" bg-variant="transparent" style="box-shadow:none;">
    <div class="d-flex mb-0 align-items-center">
      <div class="flex-grow-1 font-weight-normal h5 mb-0 pl-2">Statistik</div>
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
          <b-dropdown-item-button @click.prevent="exportData">
            <i class="jakpreneur-color fe fe-download"></i> <small>Export</small>
          </b-dropdown-item-button>
          <b-dropdown-item-button @click.prevent="exportPraPktData">
            <i class="text-info fe fe-download"></i> <small>Export Pra PKT</small>
          </b-dropdown-item-button>
          <b-dropdown-item-button
            @click.prevent="exportSelisih"
            v-b-tooltip.hover.right
            title="Selisih peserta Pra-PKT yang sudah registrasi ulang tapi belum memilih SKPD"
          >
            <i class="text-secondary fe fe-download"></i> <small>Export Selisih</small>
          </b-dropdown-item-button>
        </b-dropdown>
      </div>
    </div>
    <b-row>
      <b-col cols="12" lg="12">
        <b-row class="dashb-statistik">
          <b-col cols="12" lg="3" md="6" class="stat stat--white">
            <div class="stat-wrapper stat-wrapper--white">
              <loading
                v-if="loading"
                :loading="loading"
                :counts="1"
                width="70"
                height="22"
                type="statistik-total">
              </loading>
              <template v-else>
                <div class="d-flex flex-column align-items-start p-1">
                  <div class="label-left">
                    <div class="font-weight-500">
                      Total Peserta
                    </div>
                    <div class="small text-muted">
                      Jakpreneur
                    </div>
                  </div>
                  <div class="label-right text-left mt-3">
                    <h3 class="mb-0 jakpreneur-color">{{ statistik.total_peserta | numeral('0,0.') }}</h3>
                  </div>
                  <div class="small-label">Orang</div>
                </div>
              </template>
            </div>
          </b-col>
          <b-col cols="12" lg="3" md="6" class="stat stat--white">
            <div class="stat-wrapper stat-wrapper--white">
              <loading
                v-if="loading"
                :loading="loading"
                :counts="1"
                width="70"
                height="22"
                type="statistik">
              </loading>
              <template v-else>
                <stat :jumlah="statistik.peserta_aktif" :max-value="statistik.total_peserta" title="Aktif" icon="user-check" bg-color="green"></stat>
              </template>
            </div>
          </b-col>
          <b-col cols="12" lg="3" md="6" class="stat stat--white">
            <div class="stat-wrapper stat-wrapper--white stat-wrapper--floating">
              <loading
                v-if="loading"
                :loading="loading"
                :counts="1"
                width="70"
                height="22"
                type="statistik">
              </loading>
              <template v-else>
                <stat
                  :jumlah="statistik.peserta_nonaktif"
                  :max-value="statistik.total_peserta"
                  title="Non Aktif"
                  icon="user-times"
                  bg-color="dark-gray"
                >
                  <template slot="detail">
                    <div :class="`detail-prapkt ${showDetail.detailNonaktif ? 'expand' : 'collapsed'}`">
                      <div class="btn-show-detail" @click="onShowDetail('detailNonaktif')">
                        <i :class="`fe fe-chevrons-${showDetail.detailNonaktif ? 'up' : 'down'}`"></i>
                      </div>
                      <div :class="`${showDetail.detailNonaktif ? 'expand' : 'collapsed'} noselect`">
                        <div class="mt-3">
                          <loading
                            v-if="loading"
                            :loading="loading"
                            :counts="1"
                            width="70"
                            height="22"
                            type="statistik">
                          </loading>
                          <template v-else>
                            <div class="d-flex flex-column align-items-start">
                              <div class="label-left">
                                <div class="small font-weight-500">
                                  Detail Peserta Non Aktif
                                </div>
                              </div>
                              <div class="stat-detail-nonaktif">
                                <template v-for="(detail, key) in statistik.detail_nonaktif">
                                  <div class="label-right item-detail" :key="key">
                                    <div class="item-detail--icon">
                                      <fa-icon :icon="`${detail.icon}`"></fa-icon>
                                    </div>
                                    <div class="item-detail--name">
                                      {{ detail.nama }}
                                      <div class="description">
                                        {{ detail.description }}
                                      </div>
                                    </div>
                                    <div class="item-detail--total">
                                      {{ detail.jumlah }}
                                    </div>
                                  </div>
                                </template>
                              </div>
                            </div>
                          </template>
                        </div>
                      </div>
                    </div>
                  </template>
                </stat>
              </template>
            </div>
          </b-col>
          <b-col cols="12" lg="3" md="6" class="stat stat--white">
            <div class="stat-wrapper stat-wrapper--white stat-wrapper--floating">
              <loading
                v-if="loading"
                :loading="loading"
                :counts="1"
                width="70"
                height="22"
                type="statistik">
              </loading>
              <template v-else>
                <stat
                  :jumlah="statistik.pra_pkt_aktif"
                  :max-value="statistik.total_peserta"
                  title="Pra PKT Belum Reaktivasi"
                  icon="user-clock"
                  bg-color="blue"
                  group-label="Pra PKT"
                >
                  <template slot="detail">
                    <div :class="`detail-prapkt ${showDetail.praPkt ? 'expand' : 'collapsed'}`">
                      <div class="btn-show-detail" @click="onShowDetail('praPkt')">
                        <i :class="`fe fe-chevrons-${showDetail.praPkt ? 'up' : 'down'}`"></i>
                      </div>
                      <div :class="`${showDetail.praPkt ? 'expand' : 'collapsed'} noselect`">
                        <div class="mt-3">
                          <loading
                            v-if="loading"
                            :loading="loading"
                            :counts="1"
                            width="70"
                            height="22"
                            type="statistik">
                          </loading>
                          <template v-else>
                            <div class="d-flex flex-column align-items-start">
                              <div class="label-left">
                                <div class="small font-weight-bold">
                                  Total Peserta
                                </div>
                              </div>
                              <div class="label-right text-left mt-1">
                                <h4 class="mb-0 text-info">{{ statistik.pra_pkt | numeral('0,0.') }}</h4>
                              </div>
                              <div class="small-label">Orang</div>
                            </div>
                          </template>
                        </div>
                        <div class="mt-2">
                          <loading
                            v-if="loading"
                            :loading="loading"
                            :counts="1"
                            width="70"
                            height="22"
                            type="statistik">
                          </loading>
                          <template v-else>
                            <div
                              class="d-flex flex-column align-items-start c-pointer"
                              @click="showDetailNonaktif = !showDetailNonaktif"
                            >
                              <div class="label-left">
                                <div class="small font-weight-bold">
                                  Non Aktif
                                </div>
                              </div>
                              <div class="label-right text-left mt-1 d-flex justify-content-between">
                                <h4 class="mb-0 text-muted">{{ statistik.pra_pkt_nonaktif | numeral('0,0.') }}</h4>
                              </div>
                              <div class="small-label">Orang</div>
                              <div
                                class="small-label can-hover"
                                v-b-tooltip.hover.left
                                title="Klik untuk melihat detail peserta Pra PKT non aktif"
                              >
                                Klik untuk detail <i class="fe fe-chevrons-right"></i>
                              </div>
                            </div>
                          </template>
                        </div>
                      </div>
                    </div>
                  </template>
                </stat>
              </template>
            </div>
          </b-col>
        </b-row>
      </b-col>
    </b-row>
    <b-modal
      v-model="showDetailNonaktif"
      id="detail-prapkt-nonaktif"
      hide-header
      hide-footer
      centered
      size="sm"
    >
      <div class="header-title">
        <h5>Rincian Jumlah Peserta Pra PKT</h5>
      </div>
      <div class="items">
        <template v-if="statistik">
          <template v-for="(item, key) in statistik.detail_nonaktif_pra">
            <div class="item-detail" :key="key">
              <div class="label">
                <i class="fe fe-file-text"></i>
                {{ item.nama }}
              </div>
              <div class="value">{{ item.jumlah }}</div>
            </div>
          </template>
        </template>
      </div>
    </b-modal>
  </b-card>
</template>

<script>
export default {
  name: 'StatistikNew',
  components: {
    Stat: () => import('@/backend/components/dashboard/parts/Stat.vue'),
    Loading: () => import('@/backend/components/Loading.vue'),
  },
  data() {
    return {
      loading: false,
      showDetailNonaktif: false,
      showDetail: {
        detailNonaktif: false,
        praPkt: false
      },
      statistik: null,
    }
  },
  created() {
    this.fetchRealisasi()
  },
  methods: {
    async fetchRealisasi() {
      this.loading = true
      try {
        let { data } = await this.$http.get(
          this.$app.route(`admin.dashboard.peserta_statistik`)
        )
        this.statistik = data
        this.loading = false
      } catch (error) {
        this.loading = false
        this.$app.error(error)
      }
    },
    async fetchPraPktNonaktif() {
      this.loading = true
      try {
        let { data } = await this.$http.get(
          this.$app.route(`admin.dashboard.peserta_statistik`)
        )
        this.statistik = data
        this.loading = false
      } catch (error) {
        this.loading = false
        this.$app.error(error)
      }
    },
    async exportData() {
      window.location = this.$app.route('admin.dashboard.export_peserta_statistik')
    },
    async exportPraPktData() {
      window.location = this.$app.route('admin.dashboard.export_peserta_prapkt_statistik')
    },
    async exportSelisih() {
      window.location = this.$app.route('admin.dashboard.export_peserta_selisih')
    },
    onShowDetail(data) {
      this.showDetail[data] = !this.showDetail[data]
    }
  }
}
</script>

<style lang="scss">
@import '@sass/backend/_variables.scss';

@mixin dshbrd {
  padding: .8rem;
  border-radius: .5rem;
}

.dashb-statistik {
  padding: .2rem .6rem 0rem .6rem;
  .stat {
    padding: .3rem .3rem 0 .3rem;
    // padding: 0 .2rem .2rem .8rem;
    &--white {
      .dashboard-components {
        @include dshbrd;
        background-color: rgb(255, 255, 255);

        .content-dashboard, .title {
          color: rgba($color: #fff, $alpha: 1.0);
        }
        .dashb-icon {
          color: rgb(255, 255, 255);
        }
      }
    }
    &--first {
      .dashboard-components {
        @include dshbrd;
        background-color: rgba(255, 117, 72, .9);

        .content-dashboard, .title {
          color: rgba($color: #fff, $alpha: 1.0);
        }
        .dashb-icon {
          color: rgba(255, 117, 72, .9);
        }
      }
    }
    &--second {
      padding: 0 1.6rem .2rem 1rem;
      .stat-wrap {
        @include dshbrd;
        background-color: rgba(237, 239, 243, .55);
      }
    }

    .stat-wrapper {
      border: none;
      margin: .3rem .3rem 0 .3rem;
      padding: .8rem;
      border-radius: .6rem;
      box-shadow: 0 5px 25px rgba(0, 0, 0, .06);
      min-height: 8.28rem;

      &--white {
        background-color: rgb(255, 255, 255);
      }
      &--orange {
        background-color: rgba(255, 117, 72, .099);
      }
      &--blue {
        background-color: rgba(75, 168, 225, .099);
      }

      @include for-size(tablet-landscape-up) {
        &--floating {
          position: absolute;
          width: 93%;
          z-index: 99;
        }
      }

      .stat-wrapper-group {
        padding: 0 .45rem;
      }

      .small-label {
        font-size: .65rem;
        color: #a1a6b8;

        &.can-hover {
          font-weight: 500;
          transition: all ease-in .3s;
          margin-top: .3rem;
          i {
            transition: all ease-in .3s;
          }
          &:hover {
            color: var(--black);

            i {
              padding-left: .3rem;
            }
          }
        }
      }
    }
  }
}
.detail-prapkt {
  position: relative;
  transition: all .3s ease-in;

  .btn-show-detail {
    transition: all .3s ease-in;
    font-size: 1rem;
    display: inline-block;
    position: absolute;
    right: 0;
    top: -25px;
    cursor: pointer;
    color: #a1a6b8;
  }
  .collapsed {
    display: none;
  }
  .expand {
    display: unset;
  }
  &.collapsed {
    .btn-show-detail {
      top: -23px;
    }
  }
  &.expand {
    .btn-show-detail {
      top: -35px;
    }
  }
}
.stat-detail-nonaktif {
  width: 100%;
  .item-detail {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-top: .4rem;
    padding: .4rem .6rem;
    background-color: rgb(229, 249, 253);
    border-radius: .4rem;

    &--icon {
      font-size: .94rem;
      width: 12%;
      text-align: center;
    }
    $font-size: .58rem;
    $line-height: 1.3;
    $lines-to-show: 2;
    &--name {
      width: 70%;
      font-size: .66rem;
      line-height: $line-height;
      font-weight: 500;
      padding-left: .5rem;
      padding-right: .5rem;
      .description {
        color: #a1a6b8;
        font-weight: 400;
        display: block;
        max-width: 140px;
        max-height: $font-size*$line-height*$lines-to-show;
        margin-top: .2rem;
        font-size: $font-size;
        line-height: $line-height;
        -webkit-line-clamp: $lines-to-show;
        -webkit-box-orient: vertical;
        overflow: hidden;
        text-overflow: ellipsis;
        text-transform: capitalize;

      }
    }
    &--total {
      font-size: .88rem;
      font-weight: 600;
      background-color: rgb(229, 249, 253);
      padding: .25rem .4rem;
      border-radius: .6rem;
    }
  }
}
#detail-prapkt-nonaktif {
  .header-title {
    display: flex;
    justify-content: space-between;
    margin-bottom: .4rem;
  }
  .items {
    .item-detail {
      background-color: #f5f7fb;
      border-radius: .6rem;
      display: flex;
      justify-content: space-between;
      padding: .4rem .8rem;
      margin-bottom: .35rem;
      .label {
        font-size: .85rem;
        font-weight: 600;
        i {
          font-weight: 400;
          padding-right: .4rem;
        }
      }
      .value {
        font-size: .85rem;
      }
    }
  }
}
</style>
