<template>
  <b-card id="slider-event" class="mb-4">
    <ve-loading :active="loading" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading>
    <h6>Info menarik buat kamu</h6>
    <div class="slider-event-foryou">
      <template v-if="!isEmptyObject(events)">
        <carousel
          v-if="!loading"
          :autoplay="carouselSettings.autoplay"
          :loop="carouselSettings.loop"
          :nav="carouselSettings.nav"
          :nav-text="['','']"
          :dots="carouselSettings.dots"
          :responsive-class="true"
          :responsive="carouselSettings.responsive"
        >
          <template v-for="(event, key) in events">
            <b-card :key="key" no-body class="event mb-0">
              <div :class="`wrapper d-flex align-items-start flex-column m-0`">
                <div class="pict-wrap">
                  <b-img class="pict" :src="event.image"></b-img>
                </div>
              </div>
            </b-card>
          </template>
        </carousel>
      </template>
      <template v-else>
        <error-message
          v-if="!loading"
          message="Nantikan event-event menarik dari kami!"
          :font-size="13"
          image="/assets/jakpreneur/illustration/event.svg"
          :image-size="155"
        ></error-message>
      </template>
    </div>
  </b-card>
</template>

<script>
import carousel from 'vue-owl-carousel'

export default {
  name: 'EventForYou',
  components: {
    carousel
 },
  data() {
    return {
      loading: false,
      data: null,
      carouselSettings: {
        autoplay: true,
        loop:false,
        nav:false,
        dots:true,
        responsive : {
          0:{
            items:1,
            nav:false,
            stagePadding: 10,
            dots:true
          },
          600:{
            items:2,
            nav:false,
            dots:false
          },
          1000:{
            items:2,
            nav:false,
            dots:false
          },
          1800:{
            items:3,
            nav:false,
            dots:false
          }
        }
      },
      events: [],
    }
  },
  created() {
    this.fetchBannerPemasaran()
  },
  methods: {
    async fetchBannerPemasaran() {
      let apiUrl = this.$app.route('api.banner-pemasaran.all', {limit:6})
      this.loading = true

      let { data } = await this.$http.get(apiUrl)

      this.events = data.items
      this.loading = false
    },
  }
}
</script>

<style lang="scss">
@import '@sass/backend/_breakpoint.scss';

.slider-event-foryou {
  .owl-stage {
    min-width: 10317px;
  }
  .owl-theme {
    padding: 0px;
    // padding-bottom: 0;
    &:hover {
      .owl-nav {
        .owl-prev, .owl-next {
          opacity: 1 !important;
        }
      }
    }
    .owl-dots {
      bottom: 8px;

      .owl-dot {
        span {
          transition: all 0.25s ease 0s;
          border-radius: .1rem;
          width: 8px;
          height: 5px;
          margin: 2px;
          background: rgba(202, 202, 202, .5);

          &:hover {
            background: rgba(202, 202, 202, .7);
          }
        }
        &.active {
          span {
            width: 20px;
            background: rgba(202, 202, 202, .8);
          }
        }

      }
      @include for-size(phone-only) {
        text-align: left;

        .owl-dot {
          span {
            border-radius: .3rem;
            width: 12px;
            height: 8px;
          }

          &.active {
            span {
              width: 26px;
            }
          }
        }
      }
    }

    .owl-stage {
      .owl-item {
        border-radius: .5rem;
        overflow: hidden;
      }
    }

    .owl-nav {
      .owl-prev, .owl-next {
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
        left: -10px;
        transform: translateY(-50%) rotate(-90deg);
      }
      .owl-next {
        right: -10px;
        transform: translateY(-50%) rotate(90deg);
      }
      .owl-prev i, .owl-next i {transform : scale(2,5); color: #ccc;}
    }
  }

  @media (max-width: 479px) {
    .slider-event-foryou {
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
      // .owl-dots {
      //   top: 87%;
      //   left: 50%;
      //   transform: translate(-50%, -50%);
      // }
    }
  }
}
</style>

<style lang="scss" scoped>
@import '@sass/backend/_variables.scss';
@import '@sass/backend/_breakpoint.scss';


#slider-event {
  min-height: 150px;
}
.slider-event-foryou {
  .event {
    padding: .4rem;

    .wrapper {
      overflow: hidden;
      border-radius: $radius;
      box-shadow: $box-shadow-hover-md;
      transition: all 0.25s ease 0s;
      cursor:pointer;
      min-height: 155px;
      @include for-size(phone-only) {
        min-height: 125px;
      }

      &:hover {
        box-shadow: $box-shadow-hover-sm;
        transform: scale(.98);
      }

      .pict-wrap {
        overflow: hidden;
        min-height: 155px;
        @include for-size(phone-only) {
          min-height: 125px;
        }

        .pict {
          width: 100%;
          height: auto;
          border-radius: $radius $radius 0 0;

          @include for-size(phone-only) {
            height: 125px;
            object-fit: cover;
          }
        }
      }
    }
  }
}
</style>
