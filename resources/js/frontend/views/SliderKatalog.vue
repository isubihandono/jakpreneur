<template>
  <div class="slider-katalog">
    <template v-if="loading">
      <skeleton-loading
        v-if="loading"
        :loading="loading"
        :counts="3"
        width="400"
        height="165"
        type="slider-full">
      </skeleton-loading>
    </template>
    <template v-else>
      <carousel
        v-if="!loading"
        :autoplay="carouselSettings.autoplay"
        :loop="carouselSettings.loop"
        :nav="carouselSettings.nav"
        :nav-text="['','']"
        :responsive-class="true"
        :responsive="carouselSettings.responsive"
      >
        <template v-for="(banner, key) in bannerPemasarans">
          <b-link :key="key" :href="banner.url" target="_blank">
            <b-img :src="banner.image" :class="{'owl-rounded':rounded}"></b-img>
          </b-link>
        </template>
      </carousel>
    </template>
  </div>
</template>

<script>
import carousel from 'vue-owl-carousel'
export default {
  name: 'SliderKatalog',
  components: { carousel },
  props: {
    filter: {
      type: String,
      default: ''
    },
    stagePadding: {
      type: Number,
      default: 200
    },
    rounded: {
      type: Boolean,
      default: true
    },
  },
  data() {
    let vm = this
    return {
      loading: false,
      data: null,
      carouselSettings: {
        autoplay: true,
        loop:true,
        nav:false,
        responsive : {
          0:{
            items:1,
            nav:true
          },
          600:{
            items:1,
            nav:true
          },
          1000:{
            items:1,
            stagePadding: vm.stagePadding,
            dots: false,
            nav:true
          }
        }
      },
      bannerPemasarans: []
    }
  },
  created() {
    this.fetchBannerPemasaran()
  },
  methods: {
    async fetchBannerPemasaran() {
      let apiUrl = this.$app.route('api.banner-pemasaran.all', {type:this.filter})
      this.loading = true

      let { data } = await this.$http.get(apiUrl)

      this.bannerPemasarans = data.items
      this.loading = false
    },
  }
}
</script>

<style lang="scss">
  .slider-katalog {
    // min-height: 200px;
    .owl-theme {
      &:hover {
        .owl-nav {
          .owl-prev, .owl-next {
            opacity: 1 !important;
          }
        }
      }
      .owl-dots {
        position: absolute;
        left: 21%;
        bottom: 8px;

        .owl-dot {
          span {
            border-radius: .1rem;
            width: 20px;
            height: 4px;
            margin: 4px 5px;
            background: rgba(255, 255, 255, .6);
          }
          &.active {
            span {
              background: rgba(255, 255, 255, 1);
            }
          }
        }
      }
      .owl-item {
        overflow: hidden;
        transform: scale(.9);

        &.active {
          transform: scale(1);
        }
        .owl-rounded {
          border-radius: .8rem;
        }
      }

      .owl-nav {
        .owl-prev, .owl-next {
          border-color: rgba(255, 255, 255, 0) !important;
          &:hover {
            background-color: rgba(255, 255, 255, 1) !important;
          }
          width: 35px;
          height: 35px;
          position: absolute;
          top: 50%;
          transform: translateY(-50%);
          display: block !important;
          border-radius: 50%;
          color:#343a40 !important;
          opacity: 0;
          transition: all 0.25s ease 0s;
          box-shadow: rgba(49, 53, 59, 0.12) 0px 1px 6px 0px;
          padding: 0px !important;
          background-color: rgba(255, 255, 255, .8);
          background-image: url('/assets/jakpreneur/chevron-up.svg') !important;
          background-repeat: no-repeat !important;
          background-position: center center !important;
          background-size: 40px !important;
        }
        .owl-prev {
          left: 10px;
          transform: translateY(-50%) rotate(-90deg);
        }
        .owl-next {
          right: 10px;
          transform: translateY(-50%) rotate(90deg);
        }
        .owl-prev i, .owl-next i {transform : scale(2,5); color: #ccc;}
      }
    }

    @media (max-width: 479px) {
      .slider-katalog {
        min-height: unset !important;
      }
    }
    @media screen and (max-width: 990px) {
      .owl-theme {
        .owl-nav {
          position: absolute;
          top: 35%;
          display: none;
        }
        .owl-dots {
          top: 87%;
          left: 50%;
          transform: translate(-50%, -50%);
        }
      }
    }
  }
</style>
