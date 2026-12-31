<template>
  <div>
    <b-carousel
      id="sliderKisah"
      style="text-shadow: 1px 1px 2px #333;"
      controls
      indicators
      background="#abababbf"
      :interval="interval"
      @sliding-start="onSlideStart"
      @sliding-end="onSlideEnd"
      @mouseover.native="pause"
      @mouseout.native="resume"
    >
      <b-carousel-slide
        class="slide-dimmer"
        v-for="slide in slides"
        :key="'kisah'+slide.id"
        :img-src="getCoverImage(slide)"
      >
        <div class="container">
          <a v-b-modal="'video'+slide.id">
            <img src="/assets/jakpreneur/play.png" alt class="img-play" />
          </a>
          <!-- <div class="slide-captions text-center">
            <transition name="bounceLeft" appear>
              <h2
                v-show="!sliding"
                class="strong bg-light text-dark text-center slide-title"
                style="animation-duration: 1s;"
              >{{ slide.title }}</h2>
            </transition>
            <transition name="bounceRight" appear>
              <h3
                v-show="!sliding"
                class="text-dark text-center slide-description"
                style="animation-duration: 1.5s;"
                v-html="slide.description"
              ></h3>
            </transition>
          </div> -->
        </div>
        <b-modal :id="'video'+slide.id" size="xl" hide-backdrop hide-footer :title="slide.title != null ? slide.title : 'Video Inspiratif Kisah Peserta Jakpreneur'">
          <b-embed type="iframe" aspect="16by9" v-bind:src="slide.video" allowfullscreen></b-embed>
        </b-modal>
      </b-carousel-slide>
    </b-carousel>
  </div>
</template>

<script>
// import SliderItem from './SliderItem'

export default {
  name: 'SliderKisah',
  // components: {
  //   SliderItem
  // },
  props: {
    slides: {
      type: Array,
      default: () => [
        {
          id: 1,
          image: '/images/slider/slide1.png',
          video: '',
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
      sliding: false,
      interval: 0
    }
  },
  methods: {
    openVideo(id) {
      var vid = 'video' + id
      this.$refs['video1'].show()
    },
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
    getCoverImage(slide) {
      if (slide.has_slide_image) return slide.original_image
      return slide.video_cover
    }
  }
}
</script>

<style>
a.carousel-control-prev,
a.carousel-control-next {
  z-index: 1;
}

.carousel-control-prev-icon {
  /* background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' fill='%23fff' …3cpath d='M5.25 0l-4 4 4 4 1.5-1.5-2.5-2.5 2.5-2.5-1.5-1.5z'/%3e%3c/svg%3e"); */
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
  /* background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' fill='%23fff' …3cpath d='M2.75 0l-1.5 1.5 2.5 2.5-2.5 2.5 1.5 1.5 4-4-4-4z'/%3e%3c/svg%3e"); */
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
  /* top: 50%; */

  transform: translate(-50%, -50%);

  width: 80%;
  height: 50%;
}
/* .carousel-control-prev {
    left: -150px !important;
}
.carousel-control-next {
    right: -150px !important;
} */
.slide-title {
  /* width: 80%; */
  font-size: 68px;
}
.slide-description {
  /* width: 80%; */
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
  /* .slide-link {
    margin-top: 20px;
  } */
}

@media (max-width: 768px) {
  .slide-title {
    font-size: 38px !important;
  }
  .slide-description {
    font-size: 20px !important;
  }
  /* .slide-link {
    margin-top: 20px;
  } */
}

@media (min-width: 480px) and (max-width: 767px) {
  .slide-title {
    font-size: 24px !important;
  }
  .slide-description {
    font-size: 15px !important;
  }
  /* .slide-link {
    margin-top: 10px;
  } */
  .img-play{
    width: 20%;
    background-position: center;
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

@media (max-width: 415px){
  .img-play{
    width: 20%;
    background-position: center;
  }
}
</style>
