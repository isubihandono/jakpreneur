<template>
  <div class="slide" :style="slideImage">
    <div class="container">
      <div class="slide-captions text-right">
        <h2 class="strong text-dark text-center" data-animation="fadeInUp" data-animation-delay="700">{{ slide.title }}</h2>
        <h3 class="text-dark text-center" data-animation="fadeIn" data-animation-delay="500">{{ slide.description }}</h3>
        <div data-animation="fadeInDown" data-animation-delay="900">
          <a v-for="link in slide.links" :key="link.id" :href="link.url" class="btn btn-dark">{{ link.title }}</a>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
export default {
  name: 'SliderItem',
  props:{
    slide: {
      type: Object,
      default:function () {
        return {
          id: 1,
          image: '/images/slider/slide1.png',
          title: 'Selamat Datang',
          description: 'di Aplikasi PKT Pengembangan Kewirausahaan Terpadu Pemerintah Provinsi DKI Jakarta',
          links: [
            {
              id: 1,
              title: 'Mulai Pelatihan',
              url: '/register'
            }
          ]
        }
      }
    }
  },
  computed: {
    slideImage() {
      return 'background-image:url(' + this.slide.image + ');'
    }
  }
}
</script>
