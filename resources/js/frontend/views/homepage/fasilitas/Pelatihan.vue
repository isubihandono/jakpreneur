  <template>
    <div class="section-rounded pemasaran">
      <template v-if="isMobile">
        <div class="header-mobile-container">
          <div class="header-illustration-mobile text-center">
            <img src="/assets/jakpreneur/tahapan/img_pemasaran.webp" alt="" class="img-illustration">
          </div>
        </div>
      </template>
      <template v-if="isMobile">
        <div class="header-mobile-rounded mb-0">
          <div class="pt-4 pb-0 text-center">
            <h2 class="mb-0 text-uppercase">{{ title }}</h2>
            <small class="text-muted mb-1">Informasi penting seputar UMKM, bisa Sobat dapatkan disini juga lho! Yuk cari tahu lebih lanjut mengenai informasi yang Sobat butuhkan disini!</small>
          </div>
        </div>
      </template>
      <section class="pt-0">
        <div class="page-pelatihan container">
          <div class="contents mt-3 mb-2">
            <template v-if="!isMobile">
              <div class="mt-n3 mb-4 text-center">
                <h2 class="mb-0 text-uppercase">{{ title }}</h2>
                <small class="text-muted mb-1">Informasi penting seputar UMKM, bisa Sobat dapatkan disini juga lho! Yuk cari tahu lebih lanjut mengenai informasi yang Sobat butuhkan disini!</small>
              </div>
            </template>
            <!-- <template v-if="isMobile">
              <div class="mb-4 text-center">
                <general-grid title="" search-route="api.pelatihan-apbd.all" :slider="true"></general-grid>
              </div>
            </template> -->
            <template>
              <general-grid
              search-route="api.pelatihan-apbd.all"
              value-title="nama"
              value-image="original_image_banner"
              value-description="keterangan"
              grid-cols="3"
              :per-page="8"
              image-height="370"
              height="280"
              :truncate="true"
              class-image="border-0"
              class-description="fs-md desc"
              class="cursor-pointer"
              route-detail="pelatihanDetail"
              >
              <template slot="description" slot-scope="{item}">
                <div>
                  <div class="sub-title text-muted text-left">
                    <i class="fe fe-calendar"></i>
                    {{ item.jadwal_mulai }}
                  </div>
                  <div :class="`mt-1 mb-1`" style="font-size:.8rem;">
                    {{ item.keterangan }}
                  </div>
                </div>
              </template>
            </general-grid>
          </template>
        </div>
        <!-- page2 -->
        <div class="materi-pelatihan mt-5">
          <h2 class="mb-4 text-uppercase">{{ titleVideo }}</h2>
          <div class="selected-video" v-if="hasVideo" ref="selectedVideo">
            <div class="wrapper">
              <h2 class="mb-2 float-right close-button" v-b-tooltip.hover title="Tutup Video" @click="closeVideo()">
                <i class="fe fe-x"></i>
              </h2>
              <div class="inside">
                <div class="pict-wrap">
                  <b-embed type="iframe" aspect="16by9" :src="selected.video" allowfullscreen></b-embed>
                </div>
              </div>
            </div>
          </div>
          <general-grid
          search-route="api.elearning.video"
          value-title="title"
          value-image="video_cover"
          value-description="desc"
          grid-cols="4"
          :per-page="9"
          image-height="370"
          :truncate="false"
          class-image="border-0 pelatihan-thumb-image"
          class="cursor-pointer"
          :no-text="true"
          @select="selectItem"
          >
        </general-grid>
      </div>
      <div class="materi-pelatihan mt-5">
        <h2 class="mb-0 text-uppercase">{{ titleMateri }}</h2>
        <!-- <b-row class="mt-3">
          <template v-for="(materi, key) in materiPelatihan">
            <b-col cols="4" :key="key">
              <div class="file-wrapper">
                <h4 class="mb-1 text-truncate">
                  {{ materi.title }}
                </h4>
                <b-link class="materi-file d-flex align-items-center justify-content-center" :href="materi.file_materi_url">
                  <i class="fe fe-download"></i> <div>Download Materi Pelatihan</div>
                </b-link>
              </div>
            </b-col>
          </template>
        </b-row> -->
      </div>
    </div>
  </section>

  <section>
    <!-- <b-modal v-model="slidePelatihan" size="xl" hide-footer>
      <slider-pelatihan :slides="slidePelatihan"></slider-pelatihan>
    </b-modal> -->
    <!-- <ve-loading :active="loadingSlidesPelatihan" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading>
      <slider-pelatihan :slides="slidePelatihan"></slider-pelatihan> -->
      <div class="page-pelatihan container">
        <div class="contents mt-3 mb-2">
          <template v-if="!isMobile">
            <div class="mt-n3 mb-4 text-center">
              <h2 class="mb-0 text-uppercase"></h2>
              <small class="text-muted mb-1"></small>
            </div>
          </template>
          <template v-if="isMobile">
            <div class="mb-4 text-center">
              <general-grid title="" search-route="api.berita.index" :slider="true"></general-grid>
            </div>
          </template>
          <template v-else>
            <general-grid
            search-route="api.slide-pelatihan.kategori"
            value-image="url"
            value-description="keterangan"
            grid-cols="4"
            :per-page="8"
            image-height="170"
            height="250"
            :truncate="true"
            class-image="border-0"
            class-description="fs-md desc"
            class="cursor-pointer"
            @select="selectPelatihanSlider"
            >
            <template slot="description" slot-scope="{item}">
              <p>{{ item.description }}</p>
            </template>

          </general-grid>
        </template>
      </div>
    </div>
  </section>

  <b-modal
  v-model="showDetail"
  id="modal-detail"
  class="modal-detail"
  hide-header
  hide-footer
  centered
  size="lg"
  >
  <b-card v-if="hasDetail">
    <b-row no-gutters>
      <div class="close-modal" @click="showDetail = false">
        <i class="fe fe-x"></i>
      </div>
      <b-col lg="12" md="12" sm="12" class="p-3">
        <template v-if="detailPelatihan.is_pelatihan_ksbb == true">
          <b-card-img :src="detailPelatihan.url_poster" :alt="detailPelatihan.nama_pelatihan" class="rounded-0"></b-card-img>
        </template>
        <template v-else>
          <b-card-img :src="detailPelatihan.poster" :alt="detailPelatihan.nama" class="rounded-0"></b-card-img>
        </template>
      </b-col>
      <b-col lg="12" md="12" sm="12" class="pl-4 pr-4 pt-1 pb-1">
        <b-card-body class="mt-0">
          <b-card-title class="text-left mb-0">
            <div class="mb-0 truncate">{{ detailPelatihan.nama }}</div>
            <div class="sub-title text-muted text-left">
              <div class="detail-sub-title font-weight-normal">Jadwal Pendaftaran : </div>
              <i class="fe fe-calendar"></i>
              {{ detailPelatihan.berkas_mulai | formatDateNoTime }}
              <div class="detail-sub-title font-weight-normal">Jadwal Pelaksanaan : </div>
              <i class="fe fe-calendar"></i>
              {{ detailPelatihan.jadwal_mulai }}
              <div class="detail-sub-title font-weight-normal">Lokasi Pelatihan : </div>
              <i class="fe fe-map-pin mr-1"></i>
              {{ detailPelatihan.lokasi }}
            </div>
          </b-card-title>
          <b-card-text class="text-left mb-1">
            <read-more
            v-if="detailPelatihan.keterangan != '<p>null</p>'"
            class="description"
            more-str="read more"
            :text="detailPelatihan.keterangan"
            link="#"
            less-str="read less"
            :max-chars="275">
          </read-more>
        </b-card-text>
        <div class="detail-event">
              <div class="card-title">
                <div class="btn-group">
                  <a href="/login" class="btn btn-primary active">
                            <i class="glyphicon glyphicon-floppy-disk" aria-hidden="true"></i> Daftar Event
                        </a>
                </div>
              </div>
            </div>
      </b-card-body>
    </b-col>
  </b-row>
  </b-card>
  </b-modal>


  <b-modal
  v-model="showDetailSlider"
  id="modal-detail"
  class="modal-detail"
  hide-header
  hide-footer
  centered
  size="xl"
  >
  <b-carousel
  id="sliderPelatihan"
  style="text-shadow: 1px 1px 2px #333;"
  controls
  :interval="interval"
  indicators
  class="image-banner"
  @sliding-start="onSlideStart"
  @sliding-end="onSlideEnd"
  @mouseover.native="pause"
  @mouseout.native="resume"
  >
  <div v-for="(value, index) in slidePelatihan" :key="index">
    <b-carousel-slide
    class="slide-dimmer"
    v-for="slide in value"
    :key="slide.id"
    :img-src="checkDevice(slide)"
    >
    <div class="container">
      <div class="slide-captions text-center">
        <transition name="fadeLeft" appear>
          <div v-show="!sliding" class="slide-link">
            <div v-if="slide.has_url">
              <b-link
              v-if="isLocalUrl(slide.url)"
              :to="slide.url"
              class="btn btn-danger btn-rounded btn-sm"
              style="animation-duration: 1.7s;"
              >
              {{ slide.title != null || slide != '' ? slide.title : 'Info Lebih Lanjut' }}
            </b-link>
            <b-link
            v-else
            :href="slide.url"
            class="btn btn-success btn-sm"
            target="_blank"
            style="animation-duration: 1.7s;"
            >
            {{ slide.title != null || slide != '' ? slide.title : 'Info Lebih Lanjut' }}
          </b-link>
        </div>
      </div>
    </transition>
  </div>
  </div>
  </b-carousel-slide>
  </div>
  </b-carousel>
  </b-modal>

  </div>
  </template>

  <script>
  // import SliderPelatihan from '../components/SliderPelatihan'
  export default {
    name: 'FPelatihan',
    props: {
      slides: {
        type: Array,
        default: () => [
        {
          id: 1,
          image: '/assets/jakpreneur/pelatihan1.png',
          title: 'Selamat Datang',
          description:
          'di Aplikasi PKT Pengembangan Kewirausahaan Terpadu Pemerintah Provinsi DKI Jakarta'
        }
        ]
      }
    },
    filters: {
      filterDateOnly(value) {
        if (value) {
          return moment(String(value)).format('DD')
        }
      },
      filterMonthOnly(value) {
        if (value) {
          return moment(String(value)).format('MMM')
        }
      },
      strippedContent: function(string) {
        return string.replace(/<\/?[^>]+>/ig, " ");
      }
    },
    components: {
      GeneralGrid: () =>
      import(/* webpackChunkName: "frontend-berita" */ '@/frontend/components/GeneralGrid'),
      SliderPelatihan: () =>
      import(/* webpackChunkName: "frontend-berita" */ '@/frontend/components/SliderPelatihan'),
    },
    data() {
      return {
        selectedSlide:null,
        sliding: false,
        interval: 5000,
        title: 'AGENDA PELATIHAN',
        titleVideo: 'VIDEO MATERI PELATIHAN',
        titleMateri: 'MATERI PELATIHAN',
        description: '',
        slidePelatihan: null,
        filter: {
          kategori: '',
          search: '',
        },
        materiPelatihan: null,
        selected: null,
        showDetail: false,
        showDetailSlider: false,
        detailPelatihan: null,
        detailPelatihanSlider: null,
        loadingSlidesPelatihan: false
      }
    },
    computed: {
      isMobile() {
        if(this.$mq=='tablet' || this.$mq=='mobile') {
          return true;
        }
        return false;
      },
      hasVideo() {
        return !_.isEmpty(this.selected)
      },
      hasDetail() {
        return !_.isEmpty(this.detailPelatihan)
      },
    },
    created() {
      this.loadData()
      this.fetchSlidesPelatihan()
    },
    methods: {
      onSlideStart(slide) {
        this.sliding = true
        this.slide = slide
      },
      onSlideEnd(slide) {
        this.sliding = false
      },
      pause() {
        this.interval = 0
      },
      resume() {
        this.interval = 5000
      },
      isLocalUrl(url) {
        let http = /^https?:\/\/|^\/\//i
        return !http.test(url)
      },
      checkDevice(slide) {
        // console.log('all', slide)
        // console.log('satu', slide[0])
        // slide.forEach(val => {
          //   if(this.$mq=='mobile'){
            //     return this.selectedSlide = val.original_image_mobile
            //   }
            //   console.log('val', val.original_image)
            //   return this.selectedSlide = val.original_image
            // });
            if(this.$mq=='mobile'){
              return this.selectedSlide = slide.original_image_mobile
            }
            return this.selectedSlide = slide.original_image
          },

          async fetchSlidesPelatihan(item) {
            this.loadingSlidesPelatihan = true
            let vm = this
            let { data } = await this.$http
            .get(this.$app.route('api.slide-pelatihan.index'), {
              params: {
                id: item.id,
                limit: 50
              }
            })
            // .finally((data) => {
            .then((data) => {
              this.showDetails(data)
              vm.loadingSlidesPelatihan = false
            })
            this.slidePelatihan = data
          },


          selectPelatihan(item) {
            this.detailPelatihan = item
            this.$nextTick(() => {
              this.showDetail = false
            });
          },

          selectPelatihanSlider(item) {
            this.fetchSlidesPelatihan(item)
            this.$nextTick(() => {
                  this.showDetailSlider = false
                });
            },

            selectItem(item) {
              this.selected = item
              this.$nextTick(() => {
                this.$refs["selectedVideo"].scrollIntoView({ behavior: "smooth" })
              });
            },
            closeVideo() {
              this.selected = null
            },

            async showDetails(data){
              if (data.data.data[0].media[0].mime_type == 'application/pdf') {
                // window.location.href = data.data.data[0].original_image
                window.open(data.data.data[0].original_image,'_blank');
                return
              } else {
                this.$nextTick(() => {
                  this.showDetailSlider = true
                });
              }
            },

            async loadData() {
              this.loading = true
              let apiURL = this.$app.route('api.elearning.materi')

              let { data } = await this.$http
              .get(apiURL).finally(() => (this.loading = false))

              this.materiPelatihan = data.data
              return data.data
            },
          }
        }
      </script>

      <style>
      /* .carousel-inner > .carousel-item > img {
        object-fit: none;
      } */

      a.carousel-control-prev,
      a.carousel-control-next {
        z-index: 1;
      }

      .carousel-control-prev-icon {
        background-image: url('/assets/jakpreneur/chevron_left_white.png');
        background-color: #ff6600 !important;
        background-size: 30px !important;
        width: 40px !important;
        height: 40px !important;
        -moz-border-radius: 20px;
        -webkit-border-radius: 20px;
        border-radius: 20px;
      }

      .carousel-control-next-icon {
        background-image: url('/assets/jakpreneur/chevron_right_white.png');
        background-color: #ff6600 !important;
        background-size: 30px !important;
        width: 40px !important;
        height: 40px !important;
        -moz-border-radius: 20px;
        -webkit-border-radius: 20px;
        border-radius: 20px;
      }

      .carousel-caption {
        left: 50% !important;
        transform: translate(-50%, -50%);
        width: 80%;
        height: 50%;
      }

      .slide-title {
        font-size: 68px;
      }
      .slide-description {
        font-size: 50px;
        margin-bottom: 0.4em !important;
      }
      .slide-link {
        position: absolute;
        display: inline-block;
        right: 200px;
        bottom: -100px;
      }
      @media (min-width: 769px) {
        .slide-title {
          font-size: 46px !important;
        }
        .slide-description {
          font-size: 26px !important;
        }
      }

      @media (max-width: 768px) {
        .slide-title {
          font-size: 38px !important;
        }
        .slide-description {
          font-size: 20px !important;
        }
      }

      @media (min-width: 480px) and (max-width: 767px) {
        .slide-title {
          font-size: 24px !important;
        }
        .slide-description {
          font-size: 15px !important;
        }
      }

      @media (max-width: 479px) {
        .slide-title {
          width: 280px;
          font-size: 16px !important;
        }
        .slide-description {
          width: 280px;
          font-size: 11px !important;
        }
        .slide-link .btn {
          font-size: 8px !important;
          /* height: 24px !important; */
          line-height: 24px;
          padding: 5px 5px !important;
          display: inline;
        }
      }

      @media(max-width: 414px){

      }
    </style>

    <style lang="scss">
    #sliderPelatihan {
      .carousel-indicators {
        bottom: 25px;
      }
    }
  </style>

  <style lang="scss">
  @import '@sass/backend/_breakpoint.scss';
  @import '@sass/backend/_variables.scss';

  .page-pelatihan {
    text-align: center;

    .pelatihan-thumb-image {
      padding: 0;
      height: 230px !important;
    }
    .desc {
      height: auto !important;
    }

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

    .selected-video {
      margin-bottom: 2.2rem;
      .wrapper {
        border-radius: .8rem;
        padding: 1.6rem;
        box-shadow: rgba(0, 0, 0, 0.1) 0px 1px 6px 0px;

        .close-button {
          transition: all ease-in .3s;
          &:hover {
            font-weight: bolder !important;
            cursor: pointer;
            color: #f46a46 !important;
          }
        }
      }
    }

    .materi-pelatihan {
      border-radius: 0.8rem;
      .image-wrapper {
        height: 20.66rem;
        background: var(--dark);
        overflow: hidden;
        border-radius: 0.8rem;

        img {
          border-radius: 0.8rem;
          object-fit: contain;
          object-position: center;
          height: 100%;
        }
      }
      .file-wrapper {
        margin-top: 1rem;
        .materi-file {
          margin: .9rem 0;
          padding: .8rem;
          font-size: 1.2rem;
          font-weight: 600;
          background: rgb(244, 106, 70);
          color: #fff;
          border: 1px solid #ececee;
          border-radius: 0.8rem;
          transition: .3s all ease-in;

          &:hover {
            background: darken(rgb(244, 106, 70), 10%);
            cursor: pointer;
          }

          i {
            font-size: 1.4rem;
            margin-right: .6rem;
          }
        }
      }
    }
  }
  </style>
