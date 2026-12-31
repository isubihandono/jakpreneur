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
          <template v-if="isMobile">
            <div class="mb-4 text-center">
              <general-grid title="" search-route="api.berita.index" :slider="true"></general-grid>
            </div>
          </template>
          <template v-else>
            <general-grid
              search-route="api.kolaborator.all"
              value-title="nama"
              value-image="poster"
              value-description="keterangan"
              grid-cols="3"
              :per-page="8"
              image-height="170"
              height="280"
              :truncate="true"
              class-image="border-0"
              class-description="fs-md desc"
              class="cursor-pointer"
              @select="selectPelatihan"
            >
              <template slot="description" slot-scope="{item}">
                <div>
                  <div class="sub-title text-muted text-left">
                    <i class="fe fe-calendar"></i>
                    {{ item.mulai | formatDateFull }}
                    <span v-if="item.selesai === '0000-00-00 00:00:00'">
                      {{ null }}
                    </span>
                    <span v-else>
                      - {{ item.selesai | formatDateFull }}
                    </span>
                  </div>
                  <div :class="`mt-1 mb-1`" style="font-size:.8rem;">
                    {{ item.keterangan }}
                  </div>
                </div>
              </template>
            </general-grid>
          </template>
        </div>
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
          <b-row class="mt-3">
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
          </b-row>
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
      size="md"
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
                  <i class="fe fe-calendar"></i>
                  {{ detailPelatihan.mulai | formatDateFull }}
                  <span v-if="detailPelatihan.selesai === '0000-00-00 00:00:00'">
                    {{ null }}
                  </span>
                  <span v-else>
                    - {{ detailPelatihan.selesai | formatDateFull }}
                  </span>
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
            </b-card-body>
          </b-col>
        </b-row>
      </b-card>
    </b-modal>
  </div>
</template>

<script>
export default {
  name: 'FPelatihan',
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
  },
  data() {
    return {
      title: 'AGENDA PELATIHAN',
      titleVideo: 'VIDEO MATERI PELATIHAN',
      titleMateri: 'MATERI PELATIHAN',
      description: '',
      filter: {
        kategori: '',
        search: '',
      },
      materiPelatihan: null,
      selected: null,
      showDetail: false,
      detailPelatihan: null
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
  },
  methods: {
    selectPelatihan(item) {
      this.detailPelatihan = item
      this.$nextTick(() => {
        this.showDetail = true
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
s