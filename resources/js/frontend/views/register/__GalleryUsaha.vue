<template>
  <div>
    <b-row class="align-items-center justify-content-center">
      <b-col md="5" class="text-center mb-3">
        <b-input-group>
          <b-form-input
            v-model="searchJenisUsaha"
            placeholder="Cari Jenis Usaha"
            style="height: 38px"
            @keyup="filterJenisUsaha"
          ></b-form-input>
          <!-- <b-input-group-append>
            <b-button variant="outline-secondary btn-sm btn" @click="onSearch">
              <i class="fe fe-search"></i> Cari
            </b-button>
          </b-input-group-append> -->
        </b-input-group>
      </b-col>
    </b-row>

    <div class="gallery-jenis-usaha">
      <b-row class="gallery-list justify-content-center">
        <template v-for="(galeri, key) in showDataRef">
          <b-col cols="12" lg="4" class="item ripple" :key="key" @click="clickEvent(galeri.slug_path)">
            <div class="gallery-wrapper">
              <div class="gallery-slider">
                <b-carousel
                  :id="`carousel-gallery-image-${key}`"
                  class="carousel-gallery-image"
                  v-model="galeri.slide"
                  :interval="9999998000"
                  :controls="false"
                  indicators
                  background="#202124"
                  style="text-shadow: 1px 1px 2px #333;"
                >
                  <b-carousel-slide
                    v-for="(data, index) in galeri.img_src"
                    :key="`${key}-${index}`"
                    :img-src="data"
                  ></b-carousel-slide>
                </b-carousel>
              </div>
              <div class="status">
                <div :class="`status-badge`">
                  {{ galeri.kode }}
                </div>
              </div>
              <div class="details mt-auto">
                <div class="title">{{ galeri.kategori }}</div>
                <div class="description" v-html="galeri.description"></div>
              </div>
            </div>
          </b-col>
        </template>
      </b-row>
    </div>
  </div>
</template>

<script>
import { Carousel, Slide } from 'vue-carousel'

export default {
  name: 'FormGaleriJenisUsaha',
  components: {
    Carousel,
    Slide,
  },
  props: {
    model: {
      type: Object,
      default: () => {},
    },
    attrPage: {
      type: Object,
      default: () => {},
    },
    pages: {
      type: Array,
      default: () => {
        return []
      },
    },
  },
  data() {
    let vm = this
    return {
      searchJenisUsaha: '',
      sliding: null,
      loading: false,
      listGallery: [
        {
          id: 2,
          kode : 'C',
          kategori: 'Industri Pengolahan',
          description: 'Jenis Usaha untuk Industri Pengolahan',
          img_src: [
            '/images/galeri-jenis-usaha/c/dcraft-Indonesia.jpg',
            '/images/galeri-jenis-usaha/c/fashion.jpg',
            '/images/galeri-jenis-usaha/c/industri-minuman.jpg',
            '/images/galeri-jenis-usaha/c/industri-sabun.jpg',
            '/images/galeri-jenis-usaha/c/industri-sambel.jpg',
            '/images/galeri-jenis-usaha/c/industri-tas.jpeg',
            '/images/galeri-jenis-usaha/c/kue-basah.jpg',
          ]
        },
        {
          id: 6,
          kode : 'I',
          kategori: 'Penyediaan Akomodasi dan Penyediaan Makanan dan Minuman',
          description: 'Jenis Usaha untuk Penyediaan Akomodasi dan Penyediaan Makanan dan Minuman',
          img_src: [
            '/images/galeri-jenis-usaha/i/difabis-kendal.jpg',
            '/images/galeri-jenis-usaha/i/haouse-of-tea.jpg',
            '/images/galeri-jenis-usaha/i/kopi-keliling.jpg',
            '/images/galeri-jenis-usaha/i/loksem-makanan.jpg',
            '/images/galeri-jenis-usaha/i/siomay-keliling.jpg',
          ]
        },
        {
          id: 4,
          kode : 'G',
          kategori: 'Perdagangan Besar Dan Eceran Reparasi Dan Perawatan Mobil Dan Sepeda Motor',
          description: 'Jenis Usaha untuk Perdagangan Besar Dan Eceran Reparasi Dan Perawatan Mobil Dan Sepeda Motor',
          img_src: [
            '/images/galeri-jenis-usaha/g/bengkel-motor.jpg',
            '/images/galeri-jenis-usaha/g/jual-baju.jpg',
            '/images/galeri-jenis-usaha/g/jual-sayur.jpg',
            '/images/galeri-jenis-usaha/g/jual-sepatu.jpg',
            '/images/galeri-jenis-usaha/g/toko-pecah-belah.jpg',
            '/images/galeri-jenis-usaha/g/warung-sembako.jpg',
          ]
        },
        {
          id: 1,
          kode : 'A',
          kategori: 'Pertanian, Kehutanan dan Perikanan',
          description: 'Jenis Usaha untuk pertanian, kehutanan, perikanan',
          img_src: [
            '/images/galeri-jenis-usaha/a/budidaya-lele.jpg',
            '/images/galeri-jenis-usaha/a/jual-bibit-tanaman.jpg',
            '/images/galeri-jenis-usaha/a/jualan-tanaman-hias.jpg',
            '/images/galeri-jenis-usaha/a/tanaman-hidroponik.jpg',
            '/images/galeri-jenis-usaha/a/ternak-unggas.jpg',
          ]
        },
        {
          id: 11,
          kode : 'S',
          kategori: 'Aktivitas Jasa Lainnya',
          description: 'Jenis Usaha untuk Aktivitas Jasa Lainnya',
          img_src: [
            '/images/galeri-jenis-usaha/s/bengkel-sepeda.jpg',
            '/images/galeri-jenis-usaha/s/laundry.jpg',
            '/images/galeri-jenis-usaha/s/salon.jpg',
            '/images/galeri-jenis-usaha/s/service-ac.jpg',
            '/images/galeri-jenis-usaha/s/service-hp.jpg',
          ]
        },
        {
          id: 10,
          kode : 'R',
          kategori: 'Aktivitas Hiburan, Kesenian dan Kreativitas',
          description: 'Jenis Usaha untuk Aktivitas Hiburan, Kesenian dan Kreativitas',
          img_src: [
            '/images/galeri-jenis-usaha/r/lenong-betawi.jpg',
            '/images/galeri-jenis-usaha/r/mural.jpg',
            '/images/galeri-jenis-usaha/r/pantomim.jpg',
            '/images/galeri-jenis-usaha/r/sanggar-tari.jpg',
            '/images/galeri-jenis-usaha/r/vocal-grup.jpg',
          ]
        },


        {
          id: 3,
          kode : 'D',
          kategori: 'Industri Pengadaan Listrik, Gas, Uap atau Air Panas dan Udara Dingin',
          description: 'Jenis Usaha untuk Industri Pengadaan Listrik, Gas, Uap atau Air Panas dan Udara Dingin',
          img_src: [
            '/images/galeri-jenis-usaha/d/industri-mobil-listrik.jpg',
            '/images/galeri-jenis-usaha/d/jual-token-listrik.jpg',
            '/images/galeri-jenis-usaha/d/reparasi-listrik.jpg',
            '/images/galeri-jenis-usaha/d/toko-listrik.jpg',
          ]
        },

        {
          id: 5,
          kode : 'H',
          kategori: 'Pengangkutan dan Pergudangan',
          description: 'Jenis Usaha untuk Pengangkutan dan Pergudangan',
          img_src: [
            '/images/galeri-jenis-usaha/h/gudang-ekspedisi.jpg',
            '/images/galeri-jenis-usaha/h/kurir.jpg',
            '/images/galeri-jenis-usaha/h/pangkalan-ojeg.jpg',
          ]
        },

        {
          id: 7,
          kode : 'J',
          kategori: 'Informasi dan Komunikasi',
          description: 'Jenis Usaha untuk Informasi dan Komunikasi',
          img_src: [
            '/images/galeri-jenis-usaha/j/jual-kuota.jpg',
            '/images/galeri-jenis-usaha/j/jual-pulsa.jpg',
            '/images/galeri-jenis-usaha/j/jual-voucher.jpg',
          ]
        },
        {
          id: 8,
          kode : 'N',
          kategori: 'Aktivitas Penyewaan dan Sewa Guna Usaha Tanpa Hak Opsi, Ketenagakerjaan, Agen Perjalanan dan Penunjang Usaha Lainnya',
          description: 'Jenis Usaha untuk Aktivitas Penyewaan dan Sewa Guna Usaha Tanpa Hak Opsi, Ketenagakerjaan, Agen Perjalanan dan Penunjang Usaha Lainnya',
          img_src: [
            '/images/galeri-jenis-usaha/n/kota-tua.jpg',
            '/images/galeri-jenis-usaha/n/pulau-tidung.jpg',
            '/images/galeri-jenis-usaha/n/travel-agen.jpg',
          ]
        },
        {
          id: 9,
          kode : 'P',
          kategori: 'Pendidikan',
          description: 'Jenis Usaha untuk Pendidikan',
          img_src: [
            '/images/galeri-jenis-usaha/p/bimbel.jpg',
            '/images/galeri-jenis-usaha/p/les-privat.jpg',
            '/images/galeri-jenis-usaha/p/tempat-ngaji.jpg',
          ]
        },
      ],
      showDataRef: [],

    }
  },
  computed: {},
  mounted() {
    this.showDataRef = this.listGallery
  },
  async created() {},
  methods: {
    filterJenisUsaha() {
      if (this.searchJenisUsaha == '') {
        this.showDataRef = this.listGallery
      } else {
        this.showDataRef = this.listGallery.filter((item) => {
          return item.description.toLowerCase().includes(this.searchJenisUsaha)
        })
      }
    },
    onSearch() {
      this.filterJenisUsaha()
    },
    onSlideStart(slide) {
      this.sliding = true
    },
    onSlideEnd(slide) {
      this.sliding = false
    },
    currentPage(i) {
      return i - 1 === this.currentPageIndex
    },
    createPages() {
      let lengthAll = Object.keys(this.clubs).length
      this.nbPages = 0
      for (let i = 0; i < lengthAll; i = i + this.nbRowPerPage) {
        this.paginatedClubs[this.nbPages] = this.clubs.slice(
          i,
          i + this.nbRowPerPage
        )
        this.nbPages++
      }
    },
    goto(i) {
      this.currentPageIndex = i - 1
    },
  },
}
</script>

<style scoped>
@media screen and (max-width: 575.98px) {
  .logo {
    display: none;
  }
}
.img-fluid{
  width: 230px;
  border-radius: 1em;
  object-fit: cover;
  object-position: center;
  height: 150px;

}
.carousel-inner .carousel-item{
  min-height: 300px !important;
}
#carousel-1{
  max-height: 220px !important;
  height: 220px !important;
}
</style>

<style lang="scss">
.gallery-jenis-usaha {
  .gallery-list {
    padding: .75rem;
    .item {
      padding: .8rem;
      .gallery-wrapper {
        background: #fff;
        border-radius: 10px;
        box-shadow: rgba(0, 0, 0, 0.1) 0px 1px 6px 0px;
        position:relative;
        display: flex;
        flex-direction: column;

        .gallery-slider {
          .carousel-gallery-image {
            height: 300px;
            border-top-left-radius: .8rem;
            border-top-right-radius: .8rem;
            .carousel-inner {
              border-top-left-radius: .8rem;
              border-top-right-radius: .8rem;
              height: 100%;
              > .carousel-item {
                height: 100%;
                >img {
                  object-fit: contain;
                  object-position: center;
                  height: 100%;
                }
              }
            }
          }
        }
        .status {
          .status-badge {
            position: absolute;
            top: 0;
            text-align: center;
            background: #f46a46;
            color: #fff;
            font-size: 1.7rem;
            font-weight: 600;
            padding: .6rem;
            margin: .9rem;
            width: 45px;
            height: 45px;
            display: inline-block;
            border-radius: 8px;
            line-height: 1.2;
          }
        }

        .details {
          padding: .8rem;
          background: #fff;
          border-radius: 8px;
          margin: .8rem;
          min-height: 60%;
          .title {
            font-size: 1.2rem;
            margin-top: .3rem;
            margin-bottom: .6rem;
            font-weight: 600;
            line-height: 1.3;
            color: #252525;
            height: .74rem*1.3*5; /* Fallback for non-webkit */
            display: -webkit-box;
            -webkit-line-clamp: 5;
            -webkit-box-orient: vertical;
            overflow: hidden;
          }

          $font-size: .7rem;
          $line-height: 1.5;
          $lines-to-show: 6;
          .description {
            line-height: $line-height;
            height: $font-size*$line-height*$lines-to-show; /* Fallback for non-webkit */
            display: -webkit-box;
            -webkit-line-clamp: $lines-to-show;
            -webkit-box-orient: vertical;
            overflow: hidden;
            p {
              margin-bottom: 0;
              font-size: $font-size;
              line-height: $line-height;
              height: $font-size*$line-height*$lines-to-show; /* Fallback for non-webkit */
              display: -webkit-box;
              -webkit-line-clamp: $lines-to-show;
              -webkit-box-orient: vertical;
              overflow: hidden;
            }
          }
        }
      }
    }
  }
}
</style>
