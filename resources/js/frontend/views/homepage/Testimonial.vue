<template>
  <section class="width-max d-flex flex-column justify-content-center section-fullwidth no-padding mb-5">
    <div class="text-center flow-jakpreneur mt-0 pt-2 mb-0">
      <div class="container">
        <h1 class="mb-1 mt-2 text-orange">Testimoni Peserta</h1>
        <div class="flow-desc mt-4 mb-4">
          <div style="font-size:1.2rem;" class="text-muted">
            Sobat masih belum yakin dengan keuntungan yang diperoleh ketika bergabung dengan <span class="jakpreneur-color font-weight-bold">Jakpreneur</span>? Yuk lihat testimoni dari pelaku UMKM yang telah bergabung dengan Jakpreneur!
          </div>
        </div>
      </div>
    </div>
    <div class="testimonial px-5 row justify-content-center">
      <template v-for="(testi, key) in items">
        <b-col lg="3" :key="key" class="testimonial--wrapper mb-2">
          <div class="testimonial-inside ripple testimonial-inside--slider d-flex flex-column">
            <div class="testimonial-pict-wrap align-self-center">
              <b-img class="testimonial-pict" :src="testi.image_thumbnail"></b-img>
            </div>
            <div class="testimonial-detail">
              <div class="description">
                <span v-html="testi.desc"></span>
              </div>
              <div class="testi-from text-center mb-2 mt-3">
                <div class="nama jakpreneur-color">
                  &mdash; {{ testi.nama_peserta }}
                </div>
                <div class="usaha text-muted">
                  {{ testi.nama_usaha }}
                </div>
              </div>
            </div>
          </div>
        </b-col>
      </template>
      <b-col cols="12" class="text-right mt-3" style="margin-right:18rem;">
        <span class="h5 font-weight-bolder jakpreneur-color cursor-pointer" @click="$router.push({name:'testimonial-show'})">
          Lainnya <i class="fe fe-chevrons-right"></i>
        </span>
      </b-col>
    </div>
  </section>
</template>

<script>
import carousel from 'vue-owl-carousel'

export default {
  name: 'Testimonial',
  components: { carousel },
  props: {
    items: {
      type: Array,
      default: () => []
    },
    loading: {
      type: Boolean,
      default: false
    }
  },
  data() {
    return {
      testimonials: [],
      carouselSettings: {
        stagePadding: 50,
        loop:true,
        margin:10,
        nav:false,
        responsive:{
          0:{
            items:4,
            stagePadding: 0,
            nav:false,
          },
        }
      },
    }
  }
}
</script>

<style lang="scss">
.testimonial {
  &--wrapper {
    margin: 1.2rem;
    box-shadow: rgba(0, 0, 0, 0.1) 0px 1px 6px 0px;
    border-radius: .9rem;
    padding: .8rem;
    min-height: 394px;
    max-height: 394px;

    .testimonial-inside {
      .testimonial-pict-wrap {
        .testimonial-pict {
          width: 150px;
        }
      }

      .testimonial-detail {
        position: relative;
        &::before {
          top: 4rem;
          left: 0;
          color: rgba(194, 194, 194, .3);
          content: "“";
          font-size: 12rem;
          position: absolute;
          z-index: -1;
        }
        .description {
          padding: .9rem;
          font-size: .88rem;
          text-align: center;
          line-height: 1.5;
          display: -webkit-box;
          -webkit-line-clamp: 5;
          -webkit-box-orient: vertical;
          overflow: hidden;
        }

        .testi-from {
          line-height: 1.5;
          .nama {
            font-size: 1.3rem;
            font-weight: 600;
            line-height: 1.2;
          }
          .usaha {
            font-size: .9rem;
            font-weight: 600;
          }
        }
      }
    }
  }
}
</style>
