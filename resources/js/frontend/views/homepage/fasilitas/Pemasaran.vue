<template>
  <div class="section-rounded pemasaran">
    <section class="pt-0">
      <div class="mb-5 hero-for-pemasaran">
        <slider-katalog filter="2" :stage-padding="0" :rounded="false"></slider-katalog>
      </div>
      <div class="page-pemasaran container">
        <div class="contents mt-5 mb-2">
          <template>
            <div class="mt-n3 mb-3 text-center">
              <h2 class="mb-0 text-uppercase">{{ title }}</h2>
            </div>
          </template>
          <general-grid
            search-route="api.acara.by_year"
            value-title="nama_event"
            value-image="image_banner"
            value-description="deskripsi_event"
            grid-cols="4"
            route-detail="acaraShow"
          >
            <template slot="title" slot-scope="{item}">
              <div class="blck">{{ item.nama_event }}</div>
            </template>
            <template slot="description" slot-scope="{item}">
              <div>
                <div class="sub-title text-muted text-left">
                  <i class="fe fe-calendar"></i>
                  {{ item.pendaftaran_mulai | formatDateFull }}
                </div>
              </div>
              <div :class="`mt-1 mb-1`" style="font-size:.8rem;" v-html="item.deskripsi_event"></div>
            </template>
          </general-grid>
        </div>
      
        <video-pemasaran :items="videoPemasaran"></video-pemasaran>
    
    
        <katalog-produk></katalog-produk>

        <div class="nav-pemasaran mt-5 mb-5">
          <b-row class="mt-3 justify-content-center">
            <template v-for="(nav, key) in navTemp">
              <b-col cols="6" :key="key">
                <div
                  class="image-wrapper ripple cursor-pointer"
                  :style="`background:${nav.color};`"
                >
                  <a :href="nav.url" target="_blank">
                    <b-img :src="nav.image" fluid></b-img>
                  </a>
                </div>
              </b-col>
            </template>
          </b-row>
        </div>
        <!-- <e-order></e-order>
    <close-loop></close-loop> -->
      </div>
    </section>
  </div>
</template>

<script>

export default {
  name: 'Pemasaran',
  components: {
    ElearningGrid: () =>
      import(/* webpackChunkName: "frontend-elearning" */ '@/frontend/components/ElearningGrid'),
    SliderKatalog: () =>
    import(/* webpackChunkName: "frontend-berita" */ '@/frontend/views/SliderKatalog'),
    GeneralGrid: () =>
    import(/* webpackChunkName: "frontend-berita" */ '@/frontend/components/GeneralGrid'),
    VideoPemasaran: () =>
      import(/* webpackChunkName: "frontend-index" */'@/frontend/views/homepage/VideoPemasaran'),
    KatalogProduk: () =>
    import(/* webpackChunkName: "frontend-berita" */ '@/frontend/views/homepage/fasilitas/__KatalogProduk'),
    // EOrder: () =>
    //   import(/* webpackChunkName: "frontend-berita" */ '@/frontend/views/homepage/fasilitas/__EOrder'),
    // CloseLoop: () =>
    //   import(/* webpackChunkName: "frontend-berita" */ '@/frontend/views/homepage/fasilitas/__CloseLoop'),
  },
  data() {
    return {
      title: 'AGENDA EVENT',
      description: '',
      filter: {
        kategori: '',
        search: '',
      },
      navTemp: [
      {
        image: '/assets/jakpreneur/fasilitas/pemasaran/eorder.png',
        url: 'https://eorder-bppbj.jakarta.go.id/eorder'
      },
      {
        image: '/assets/jakpreneur/fasilitas/pemasaran/closeloop.png',
        url: '#'
      }
      ],
      loadingVideoPemasaran: false,
      videoPemasaran: null,
    }
  },

  computed: {
    isMobile() {
      if(this.$mq=='tablet' || this.$mq=='mobile') {
        return true;
      }
      return false;
    }
  },
  created() {
    this.fetchVideoPemasaran()
  },
  methods: {
    selectItem(item) {
      this.selected = item
      this.$nextTick(() => {
        this.$refs["selectedVideo"].scrollIntoView({ behavior: "smooth" })
      });
    },
    closeVideo() {
      this.selected = null
    },
    isSelected(item) {
      return !_.isEmpty(this.selected) ? this.selected.slug_path == item.slug_path : false
    },
    async fetchVideoPemasaran() {
      this.loadingVideoPemasaran = true
      let vm = this
      let { data } = await this.$http
        .get(this.$app.route('api.video-pemasaran.index'), {
          params: {
            limit: 4
          }
        })
        .finally(() => {
          vm.loadingVideoPemasaran = false
        })
      this.videoPemasaran = data
    },


  }
}
</script>

<style lang="scss">
@import '@sass/backend/_breakpoint.scss';
@import '@sass/backend/_variables.scss';

.page-pemasaran {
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

  .materi-pemasaran {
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

  .nav-pemasaran {
    border-radius: 0.8rem;
    .image-wrapper {
      height: 26.3rem;
      overflow: hidden;
      border-radius: 0.8rem;
      box-shadow: rgba(0, 0, 0, 0.1) 0px 1px 6px 0px;

      img {
        border-radius: 0.8rem;
        object-fit: contain;
        object-position: center;
        height: 100%;
      }
    }
    .title {
      color: rgb(244, 106, 70);
      font-size: 1.3rem;
    }
  }
}
</style>
