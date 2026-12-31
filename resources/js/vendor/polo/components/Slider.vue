<template>
<div>
  <b-carousel id="slider"
              style="text-shadow: 1px 1px 2px #333;"
              controls
              indicators
              background="#abababbf"
              :interval="interval"
              img-width="1920"
              img-height="669"
              @sliding-start="onSlideStart"
              @sliding-end="onSlideEnd"
              @mouseover.native="pause"
              @mouseout.native="resume"
  >

    <!-- Text slides with image -->
    <!-- <b-carousel-slide caption="First slide"
                      text="Nulla vitae elit libero, a pharetra augue mollis interdum."
                      img-src="https://picsum.photos/1920/669/?image=52"
    ></b-carousel-slide> -->

    <!-- Slides with custom text -->
    <b-carousel-slide class="slide-dimmer" v-for="slide in slides" :key="slide.id" :img-src="slide.image">
      <div class="container">
        <div class="slide-captions text-center">
          <transition name="bounceLeft" appear>
            <h2 v-show="!sliding" class="strong text-dark text-center slide-title" style="animation-duration: 1s;">{{ slide.title }}</h2>
          </transition>
          <transition name="bounceRight" appear>
            <h3 v-show="!sliding" class="text-dark text-center slide-description" style="animation-duration: 1.5s;">{{ slide.description }}</h3>
          </transition>
            <transition name="fadeLeft" appear>
              <div v-show="!sliding" class="slide-link">
                <template v-for="link in slide.links">
                  <b-link v-if="isLocalUrl(link.url)" :to="link.url" class="btn btn-success btn-sm" style="animation-duration: 1.7s;"><fa-icon v-if="link.icon !== null" :icon="link.icon"></fa-icon> {{ link.title }}</b-link>
                  <b-link v-else :href="link.url" class="btn btn-success btn-sm" target="_blank" style="animation-duration: 1.7s;"><fa-icon v-if="link.icon !== null" :icon="link.icon"></fa-icon> {{ link.title }}</b-link>
                </template>
              </div>
            </transition>
        </div>
      </div>
    </b-carousel-slide>

  </b-carousel>
</div>
</template>

<script>
// import SliderItem from './SliderItem'

export default {
  name: 'Slider',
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
          title: 'Selamat Datang',
          description:
            'di Aplikasi PKT Pengembangan Kewirausahaan Terpadu Pemerintah Provinsi DKI Jakarta',
          links: [
            {
              id: 1,
              icon: '',
              title: 'Mulai Pelatihan',
              url: '/register',
            },
          ],
        },
      ],
    },
  },
  data() {
    return {
      slide: 0,
      sliding: false,
      interval: 0,
    }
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
    }
  },
}
</script>

<style>
.carousel-inner {
  position: relative;
  width: 100%;
  max-height: 699px;
}

a.carousel-control-prev,
a.carousel-control-next {
  z-index: 1;
}

.carousel-caption {
  left: 50% !important;
  /* top: 50%; */

  transform: translate(-50%, -50%);

  width: 80%;
  height: 50%;
}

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
  display: inline-block;
  /* margin-top: 30px; */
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
</style>
