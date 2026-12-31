<template>
  <div>
    <section id="page-elearning" class="pt-0 pb-4 page-elearning-detail">
      <ve-loading :active="loading" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading>
      <template v-if="!isEmptyObject(elearning)">
        <b-container>
          <!-- Container PC -->
          <div v-if="!isMobile" class="event-detail" style="width: 75%;float: left;">
            <div class="event-detail-header text-center">
              <b-embed type="iframe" aspect="16by9" v-bind:src="'https://www.youtube.com/embed/'+elearning.watch_id" allowfullscreen></b-embed>
              <div v-if="!isMobile" class="event-wrapper">
                <div class="event-name">{{ elearning.title }}</div>
                <div class="event-organizer">
                  <div style="line-height:1.3" class="mb-1 font-weight-600">Penyelenggara</div>
                  <div>{{ penyelenggara }}</div>
                </div>
              </div>
            </div>

            <div class="event-detail-content mt-2">
              <b-row>
                <b-col cols="12" lg="8">
                  <div class="detail-event">
                    <div class="detail-title">Deskripsi</div>
                    <div class="detail-desc" v-html="elearning.description"></div>
                  </div>
                </b-col>              
              </b-row>
            </div>
          </div>

          <!-- Container Mobile -->
          <div v-if="isMobile" class="event-detail">
            <div class="event-detail-header text-center">
              <b-embed type="iframe" aspect="16by9" v-bind:src="'https://www.youtube.com/embed/'+elearning.watch_id" allowfullscreen></b-embed>              
            </div>

            <div class="event-detail-content mt-2">
              <b-row>
                <b-col cols="12" lg="8">
                  <div v-if="isMobile" class="detail-event">
                    <div class="detail-title">{{ elearning.title }}</div>
                    <div class="detail-title">Penyelenggara</div>
                    <div class="detail-desc">
                      <div class="event-organizer">
                        <div>{{ penyelenggara }}</div>
                      </div>
                    </div>
                  </div>
                  <div class="detail-event">
                    <div class="detail-title">Deskripsi</div>
                    <div class="detail-desc" v-html="elearning.description"></div>
                  </div>
                </b-col>              
              </b-row>
            </div>
          </div>

          <!-- Elearning Related Contents -->
          <!-- related PC -->
          <div v-if="!isMobile" class="event-detail-related" style="width: 25%;float: left;">
            <div class="event-detail-content related-contents mt-0 pt-0">
              <!-- Section Related Contents -->
              <section class="pt-0">
                <div class="page-elearning-related">
                  <div class="contents mt-0 mb-2">
                    <template>
                    </template>
                    <template>
                      <elearning-grid-related title="" search-route="api.elearning.related"></elearning-grid-related>
                    </template>
                  </div>
                </div>
              </section>
              <!-- Section Related Contents -->
            </div>
          </div>

          <!-- Related Mobile -->
          <div v-if="isMobile" class="event-detail-related">
            <div class="event-detail-content related-contents mt-0 pt-0">
              <!-- Section Related Contents -->
              <section class="pt-0">
                <div class="page-elearning-related">
                  <div class="contents mt-0 mb-2">
                    <template>
                      <div class="mb-1 text-center">
                        <elearning-grid-related title="" search-route="api.elearning.related" :slider="true"></elearning-grid-related>
                      </div>
                    </template>
                  </div>
                  <div class="actions-mobile mt-5">
                    <b-button
                      block
                      :to="{name: 'daftar'}"
                      class="rounded ripple"
                    >Saya Ingin Bergabung</b-button>
                  </div>
                </div>
              </section>
              <!-- Section Related Contents -->
            </div>
          </div>
        </b-container>
      </template>
      <template v-else>
        <error-message
          v-if="!loading"
          message="Event tidak ditemukan!"
          :font-size="22"
          image="/assets/jakpreneur/question.svg"
          :image-size="385"
        ></error-message>
      </template>
    </section>
    <b-modal
      v-model="showBanner"
      id="modal-show-image"
      size="xl"
      hide-footer
      centered
    >
      <template slot="default">
        <b-img fluid-grow :src="elearning ? elearning.image_banner_orig : ''"></b-img>
      </template>
    </b-modal>
  </div>
</template>

<script>
import moment from 'moment';

export default {
  name: 'ElearningShow',
  components: {
    ElearningGrid: () =>
      import(/* webpackChunkName: "frontend-elearning" */ '@/frontend/components/ElearningGrid'),
    ElearningGridRelated: () =>
      import(/* webpackChunkName: "frontend-elearning" */ '@/frontend/components/ElearningGridRelated'),
  },
  props: ['id'],
  data() {
    return {
      elearning: null,
      loading: false,
      showBanner: false,
    }
  },
  computed: {
    hasGambar() {
      if (this.elearning == null) return false
      return typeof this.elearning.image !== 'undefined'
    },
    penyelenggara() {
      if (this.elearning == null) return
      return !_.isEmpty(this.elearning.penyelenggara) ? this.elearning.penyelenggara.nama : this.elearning.nama_penyelenggara
    },
    pendaftaran() {
      if (this.elearning == null) return
      let result = ''
      let daftar_start = this.elearning.pendaftaran_mulai
      let daftar_end = this.elearning.pendaftaran_selesai
      moment.locale('id')
      if(!moment(daftar_start).isValid()) return null

      if(!moment(daftar_start).isSame(daftar_end, 'year')) {
        result = moment(String(daftar_start)).format('DD MMMM YYYY')+' - '+moment(String(daftar_end)).format('DD MMMM YYYY')
      }
      else {
        result = moment(String(daftar_start)).format('DD MMMM')+' - '+moment(String(daftar_end)).format('DD MMMM YYYY')
      }
      return result
    },
    pelaksanaan() {
      if (this.elearning == null) return
      let result = ''
      let start = this.elearning.jadwal_pelaksanaan_mulai
      let end = this.elearning.jadwal_pelaksanaan_selesai
      moment.locale('id')

      if(!moment(start).isSame(end, 'year')) {
        result = moment(String(start)).format('DD MMMM YYYY')+' - '+moment(String(end)).format('DD MMMM YYYY')
      }
      else {
        result = moment(String(start)).format('DD MMMM')+' - '+moment(String(end)).format('DD MMMM YYYY')
      }
      return result
    },
    isMobile() {
      if(this.$mq=='tablet' || this.$mq=='mobile') {
        return true;
      }
      return false;
    }
  },
  created() {
    this.fetchElearning()
  },
  methods: {
    getDefaultImage() {
      return this.$app.app_url + '/images/elearning.png'
    },
    async fetchElearning() {

      this.loading = true
      let { data } = await this.$http
        .get(this.$app.route('api.elearning.show-detail', { id: this.id }))
        .finally(() => (this.loading = false))
      this.elearning = data.data
    }
  }
}
</script>


<style lang="scss">
@import '@sass/backend/_breakpoint.scss';
@import '@sass/backend/_variables.scss';

.page-elearning-detail {
  color: rgb(68, 66, 98);
  min-height: 50vh;
  .container {
    width: 75%;
    // @include for-size(phone-only) {
    //   width: 100% !important;
    // }
  }
  
  .event-detail-header{
    overflow: hidden;
    max-width: 860px;
    min-height: 480px;
    max-height: 480px;
    box-shadow: rgba(0, 0, 0, 0.1) 0px 1px 6px 0px;
    border-radius: 10px;
    position: relative;

    @include for-size(phone-only) {
      min-height: 210px;
    }

    .event-banner {
      border-radius: 10px;
      object-fit: fill;
      width: 100%;
    }

    .event-wrapper {
      background: rgba($color: #fff, $alpha: .92);
      transition: all .6s ease;
      display: inline-block;
      padding: 1.2rem 1.4rem;
      border-radius: 10px;
      font-size: .8rem;
      position: absolute;
      bottom: 2rem;
      left: 2rem;
      min-width: 65%;
      max-width: 65%;
      box-shadow: rgba(0, 0, 0, 0.1) 0px 1px 6px 0px;

      @include for-size(phone-only) {
        min-width: 93%;
        max-width: 93%;
        bottom: 1.5rem;
        left: 1.5rem;
      }

      text-align: left;
      opacity:1;

      .event-name {
        font-size: 1.8rem;
        font-weight: 600;
        line-height: 1.3;
        margin-bottom: 1.1rem;
      }
      .event-organizer {
        font-size: .9rem;
        line-height: 1.3;
      }
      &:hover {
        opacity:1 !important;
      }
    }

    &:hover {
      .event-wrapper {
        opacity:0;
      }
    }
  }

  .event-detail-content {
    padding: 1.5rem 3rem;
    @include for-size(phone-only) {
      padding: 0;
    }

    .detail-event {
      margin-top: 1.4rem;
      margin-bottom: 1.4rem;
      .detail-title {
        font-weight: 600;
        font-size: 1.35rem;
        margin-bottom: .7rem;
      }
      .detail-sub-title {
        font-weight: 600;
        font-size: .9rem;
      }
      .detail-desc {
        font-size: .9rem;
        color: rgba(68, 66, 98, .95);
        p {
          font-size: .9rem;
          line-height: 23.2px;
          font-weight: 400;
          color: rgba(68, 66, 98, .95);
        }
        .location-place {
          font-size: 1.15rem;
        }
      }
    }
  }
}
#modal-show-image {
  .modal-header {
    padding: 0;
    .close {
      color: var(--white);
      font-size: 3rem;
    }
  }
  .modal-content {
    background: transparent;
    .modal-body {
      padding: 0;
    }
  }
}

.event-detail-related {
  text-align: center;

  &.container {
    width: 75%;
    padding-left: 3rem;
    padding-right: 3rem;
    @include for-size(phone-only) {
      // width: 100% !important;
      padding-left: 0;
      padding-right: 0;
    }
  }

  .title {
    font-weight: bold;
    color: $brand-color;
    margin-bottom: .7rem;
  }
  .sub-title {
    color: var(--dark);
  }

  .contents {
    text-align: left;
    color: rgb(68, 66, 98);

    .filter {
      .custom-select {
        width:auto;
      }
    }

    .event-content {
      &.slider {
        margin-bottom: 1rem;
        padding: 1.5rem 0;
        background: #0350B4;
        background: -webkit-linear-gradient(to left, #4AB4FE, #0350B4);
        background: linear-gradient(to left, #4AB4FE, #0350B4);
      }

      .event-wrapper {
        padding: 8px 11px;
        .event-inside {
          height: unset;
          &--slider {
            height: unset;
          }

          background: var(--white);
          padding: 0 0 .8rem 0;
          border-radius: $radius;
          box-shadow: rgba(0, 0, 0, 0.1) 0px 1px 6px 0px;

          .event-pict-wrap {
            overflow: hidden;
            min-height: 153px;
            position: relative;

            .event-pict {
              object-fit: cover;
              object-position: center top;
              width: 100%;
              height: 153px;
              border-radius: $radius $radius 0 0;
            }

            .event-location {
              background: rgba($color: #fff, $alpha: .7);
              box-shadow: rgba(0, 0, 0, 0.1) 0px 1px 6px 0px;
              transition: background .3s ease;
              display: inline-block;
              padding: .3rem .75rem;
              border-radius: .8rem 0 0 0;
              font-size: .8rem;
              position: absolute;
              bottom: 0;
              right: 0;
            }

            .date-event {
              display: inline-block;
              padding: .6rem .7rem;
              position: absolute;
              background: rgba(255, 255, 255, .83);
              box-shadow: rgba(0, 0, 0, 0.1) 0px 1px 6px 0px;
              border-radius: $radius;
              top: 12px;
              left: 12px;

              .day {
                line-height: 1.2;
              }
              .month {
                line-height: 1.2;
              }
            }
          }

          .event-detail {
            text-align: center;
            margin-top: .9rem;
            // margin-bottom: .6rem;
            padding: 0 1rem;

            .schedule {
              font-size:1.2rem;

              .day {
                font-size:.8rem;
                font-weight: 600;
                line-height: 1.2;
                color: $brand-color;
              }

              .date {
                font-weight: bolder;
              }

              .month {
                font-size:.9rem;
                font-weight: normal;
              }
            }

            .description {
              text-align: left;
              &--slider {
                min-height: unset;
              }
              @include for-size(phone-only) {
                min-height: 74.48px;
                &--slider {
                  min-height: unset;
                }
                &.pl {
                  padding-left: .8rem;
                }
              }
              .event-title {
                font-size: .95rem;
                font-weight: 600;
                line-height: 1.2;
                color: var(--secondary);

                &.truncate {
                  @include for-size(phone-only) {
                    height: unset;
                  }
                  display: -webkit-box;
                  -webkit-line-clamp: 3;
                  -webkit-box-orient: vertical;
                  overflow: hidden;
                }
              }
              $font-size: .75rem;
              $line-height: 1.2;
              $lines-to-show: 2;

              .event-description {
                font-size: .75rem;
                margin-top: .45rem;
                margin-bottom: .35rem;
                color: var(--secondary);

                &.truncate {
                  line-height: $line-height;
                  height: $font-size*$line-height*$lines-to-show; /* Fallback for non-webkit */
                  @include for-size(phone-only) {
                    height: 1.7rem;
                  }
                  display: -webkit-box;
                  -webkit-line-clamp: $lines-to-show;
                  -webkit-box-orient: vertical;
                  overflow: hidden;
                }
              }
            }

            .view-more {
              border-top: 1px solid #ebebeb;
              margin-top: .3rem;
              padding-top: .3rem;
              .btn-more {
                font-size: .8rem;
                transition: all .3s ease;
                color: #444262;
                &:hover {
                  cursor:pointer;
                }
              }
            }
          }
        }

        &:hover {
          .event-inside {
            .event-detail {
              .view-more {
                .btn-more {
                  font-weight: 600;
                }
              }
            }
            .event-pict-wrap {
              .event-location {
                background: rgba($color: #fff, $alpha: .9);
              }
            }
          }
        }
      }
    }

    .load-more {
      .btn {
        border: none;
        background: rgba(244, 106, 70, .1);
        color: $brand-color;
        padding: 8px 16px;
        font-size: .8rem;
        &:hover {
          color: var(--white);
          border: none;
          background: $brand-color;
        }
      }
    }
  }
}
</style>
