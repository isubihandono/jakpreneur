<template>
  <b-carousel
    id="sliderHero"
    style="text-shadow: 1px 1px 2px #333;"
    :interval="interval"
    indicators
    class="image-banner"
    @sliding-start="onSlideStart"
    @sliding-end="onSlideEnd"
    @mouseover.native="pause"
    @mouseout.native="resume"
  >
    <b-carousel-slide
      class="slide-dimmer"
      v-for="slide in slides"
      :key="'hero'+slide.id"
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
  </b-carousel>
</template>

<script>
// import SliderItem from './SliderItem'

export default {
  name: 'SliderHero',
  // components: {
  //   SliderItem
  // },
  props: {
    slides: {
      type: Array,
      default: () => [
        {
          id: 1,
          image: '/assets/jakpreneur/hero1.png',
          title: 'Selamat Datang',
          description:
            'di Aplikasi PKT Pengembangan Kewirausahaan Terpadu Pemerintah Provinsi DKI Jakarta'
        }
      ]
    }
  },
  data() {
    return {
      // slide: 0,
      selectedSlide:null,
      sliding: false,
      interval: 5000
    }
  },
  methods: {
    onSlideStart(slide) {
      this.sliding = true
      // this.slide = slide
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
      if(this.$mq=='mobile'){
        // return this.selectedSlide = '/assets/jakpreneur/banner-potrait.jpeg'
        return this.selectedSlide = slide.original_image_mobile
      }
      return this.selectedSlide = slide.original_image
    }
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
#sliderHero {
  .carousel-indicators {
    bottom: 25px;
  }
}
</style>
