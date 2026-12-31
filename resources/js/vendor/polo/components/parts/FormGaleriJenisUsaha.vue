<template>
  <div>
    <!-- <ve-loading :active="loading" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading> -->
    <b-row>
      <b-col
        sm="6"
        xl="6"
        style="background: #f46a46; padding: 10px; border-radius: 1em"
        class="d-flex justify-content-between"
      >
        <h5 class="text-center text-title text-white center text-wrap">
          Galeri Jenis Usaha
        </h5>
      </b-col>
      <b-col md="6">
        <!-- Input Search -->
        <b-input-group>
          <b-form-input
            v-model="searchJenisUsaha"
            placeholder="Cari Jenis Usaha"
            style="height: 38px"
            @keyup="filterJenisUsaha"
          >
            ></b-form-input
          >
          <b-input-group-append>
            <b-button variant="outline-secondary btn-sm btn" @click="onSearch">
              <i class="fe fe-search"></i> Cari
            </b-button>
          </b-input-group-append>
        </b-input-group>
      </b-col>
    </b-row>

    <b-row class="mt-2">
      <b-col cols="12" class="">
        <carousel
          :perPageCustom="[
            [320, 1],
            [1199, 4],
          ]"
          :paginationColor="`#000000`"
          :paginationActiveColor="`#F46A46`"
          :paginationSize="10"
          :paginationEnabled="false"
          :perPage="4"
        >
          <slide
            class="p-2 b-1"
            v-for="(showData, i) in showDataRef"
            :key="i"
            data-index="0"
            :mouse-drag="false"
            :autoplay="true"
            :autoplayHoverPause="true"
          >
            <b-card
              class="text-center m-t-20 text-warp shadow"
              style="height: 450px"
            >
              <b-carousel
                id="carousel-1"
                fade
                :interval="8000"
              >
                <b-carousel-slide
                v-for="(img, indexImg) in showData.img_src"
                :key="indexImg"
                :img-src="img">
                </b-carousel-slide>
              </b-carousel>
              <span class="btn btn-sm btn-orange shadow rounded-circle" variant="outline-secondary btn-sm btn">{{ showData.kode }}</span><br/>
              <b>{{ showData.kategori }}</b>
              <br />
              {{ showData.description }}
              <!-- <div style="height: 150px">
                <b-carousel
                  :interval="0"
                >
                  <b-carousel-slide
                    class="m-0"
                    v-for="(img, indexImg) in showData.img_src"
                    :key="indexImg"
                  >
                    <img
                      :src="`${img}`"
                      class="center rounded logo shadow img-rounded"
                      img-alt="Img"
                      img-top
                      height="150"
                      style="width: 230px; border-radius: 1em"
                    />
                  </b-carousel-slide>
                </b-carousel>
              </div> -->
                <!-- <carousel
                  :perPage="4"
                  :autoplay="true"
                  :autoplayHoverPause="true"
                >
                  <slide
                    class="p-2 b-1"
                    v-for="(img, indexImg) in showData.img_src"
                    :key="indexImg"
                    data-index="0"
                    :mouse-drag="false"
                  >
                  <img
                    :src="`${img}`"
                    class="center rounded logo shadow img-rounded"
                    img-alt="Img"
                    img-top
                    height="150"
                    style="width: 230px; border-radius: 1em"
                  />
                  </slide>
                </carousel> -->
              <!-- <img
                :src="`${showData.img_src[0]}`"
                class="center rounded logo shadow img-rounded"
                img-alt="Img"
                img-top
                height="150"
                style="width: 230px; border-radius: 1em; object-fit: cover; object-position: center;"
              />
              <span class="btn btn-sm btn-orange shadow rounded-circle" variant="outline-secondary btn-sm btn">{{ showData.kode }}</span><br/>
              <b>{{ showData.kategori }}</b>
              <br />
              {{ showData.description }} -->
            </b-card>
          </slide>
        </carousel>
      </b-col>
    </b-row>
  </div>
</template>

<script>
import { Carousel, Slide } from 'vue-carousel'

export default {
  name: 'FormGaleriJenisUsaha',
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
      slide: 0,
      sliding: null,
      loading: false,
      data: [
        // {
        //   id: 3,
        //   kode : 'C',
        //   kategori: 'Industri Pengolahan',
        //   description: 'Jenis Usaha Aktivitas Pengolahan Industri',
        //   img_src: '/images/galeri-jenis-usaha/industri-pengolahan.jpg',
        // },
        // {
        //   id: 9,
        //   kode : 'I',
        //   kategori: 'Penyediaan, Akomodasi dan Penyediaan Makan Minum',
        //   description:
        //     'Jenis Usaha Penyediaan, Akomodasi dan Penyediaan Makan Minum',
        //   img_src:
        //     '/images/galeri-jenis-usaha/penyediaan-akomodasi-dan-penyediaan-makan-minum.jpg',
        // },
        // {
        //   id: 7,
        //   kode : 'G',
        //   kategori: 'Perdagangan Besar dan Eceran, Reparasi dan Perawatan Mobil dan Sepeda Motor',
        //   description:
        //     'Jenis Usaha Aktivitas Perdagangan Besar dan Eceran Reparasi dan Perawatan Mobil dan Sepeda Motor',
        //   img_src:
        //     '/images/galeri-jenis-usaha/7.perdagangan besar dan eceran reparasi dan perawatan mobil dan sepeda motor.jpg',
        // },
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


        // {
        //   id: 19,
        //   kode : 'S',
        //   kategori: 'Aktivitas Jasa Lainnya',
        //   description: 'Jenis Usaha Aktivitas Jasa Lainnya',
        //   img_src:
        //     '/images/galeri-jenis-usaha/19.aktivitas jasa lainnya(1).jpg',
        // },
        // {
        //   id: 18,
        //   kode : 'R',
        //   kategori: 'Kesenian, Hiburan dan Rekreasi',
        //   description: 'Jenis Usaha Aktivitas Kesenian, Hiburan dan Rekreasi',
        //   img_src:
        //     '/images/galeri-jenis-usaha/18.kesenian hiburan dan rekreasi(1).jpg',
        // },
        // {
        //   id: 2,
        //   kode : 'B',
        //   kategori: 'Pertambangan dan Penggalian',
        //   description: 'Jenis Usaha Pertambangan dan Penggalian',
        //   img_src: '/images/galeri-jenis-usaha/pertambangan-dan-penggalian.jpg',
        // },
        // {
        //   id: 4,
        //   kode : 'D',
        //   kategori: 'Pengadaan Listrik, Gas, Uap/Air Panas dan Udara Dingin',
        //   description:
        //     'Jenis Usaha Aktivitas Pengadaan Gas Listrik, Uap Air Panas dan Udara Dingin',
        //   img_src:
        //     '/images/galeri-jenis-usaha/pengadaan-gas-listrik-uap-air-panas-dan-udara-dingin.jpg',
        // },
        // {
        //   id: 5,
        //   kode : 'E',
        //   kategori:
        //     'Treatment Air, Treatment Air Limbah, dan Pemulihan Material Sampah dan Remediasi',
        //   description:
        //     'Treatment Air, Treatment Air Limbah, dan Pemulihan Material Sampah dan Remediasi',
        //   img_src:
        //     '/images/galeri-jenis-usaha/pengelolaanairairlimbahpengelolaandandaurulangsampahdanremediasi.jpg',
        // },
        // {
        //   id: 6,
        //   kode : 'F',
        //   kategori: 'Konstruksi',
        //   description: 'Jenis Usaha Konstruksi',
        //   img_src: '/images/galeri-jenis-usaha/konstruksi.jpg',
        // },

        // {
        //   id: 8,
        //   kode : 'H',
        //   kategori: 'Pengangkutan dan Pergudangan',
        //   description: 'Jenis Usaha Aktivitas Pengangkutan dan Pergudangan',
        //   img_src:
        //     '/images/galeri-jenis-usaha/8.pengangkutan dan pergudangan (2).jpeg',
        // },

        // {
        //   id: 10,
        //   kode : 'J',
        //   kategori: 'Informasi dan Komunikasi',
        //   description: 'Jenis Usaha Aktivitas Informasi dan Komunikasi',
        //   img_src:
        //     '/images/galeri-jenis-usaha/10.informasi dan komunikasi (1).jpg',
        // },
        // {
        //   id: 11,
        //   kode : 'K',
        //   kategori: 'Aktivitas Keuangan dan Asuransi',
        //   description: 'Jenis Usaha Aktivitas Keuangan dan Asuransi',
        //   img_src:
        //     '/images/galeri-jenis-usaha/11.aktivitas keuangan dan asuransi(1).jpg',
        // },
        // {
        //   id: 12,
        //   kode : 'L',
        //   kategori: 'Real Estate',
        //   description: 'Jenis Usaha untuk Developer Perumahan',
        //   img_src: '/images/galeri-jenis-usaha/real-estate.jpg',
        // },
        // {
        //   id: 13,
        //   kode : 'M',
        //   kategori: 'Aktivitas Profesional Ilmiah dan Teknis',
        //   description: 'Jenis Usaha Aktivitas Profesional Ilmiah dan Teknis',
        //   img_src:
        //     '/images/galeri-jenis-usaha/13.aktivitas professional ilmiah dan teknis(2).jpg',
        // },
        // {
        //   id: 14,
        //   kode : 'N',
        //   kategori: 'Aktivitas Penyewaan dan Sewa Guna Usaha Tanpa Hak Opsi, Ketenagakerjaan, Agen Perjalanan dan Penunjang Usaha Lainnya',
        //   description:
        //     'Jenis Usaha Aktivitas Penyewaan dan Sewa Guna Usaha Tanpa Hak Opsi, Ketenagakerjaan, Agen Perjalanan dan Penunjang Usaha Lainnya',
        //   img_src:
        //     '/images/galeri-jenis-usaha/14.Aktivitas Penyewaan dan Sewa Guna Usaha Tanpa Hak Opsi, Ketenagakerjaan, Agen Perjalanan dan Penunjang Usaha Lainnya(1).jpg',
        // },
        // {
        //   id: 15,
        //   kode : 'O',
        //   kategori: 'Administrasi Pemerintahan, Pertahanan dan Jaminan Sosial',
        //   description:
        //     'Jenis Usaha Aktivitas Administrasi Pemerintahan, Pertahanan dan Jaminan Sosial',
        //   img_src:
        //     '/images/galeri-jenis-usaha/15.administrasi pemerintahan pertanahan dan jaminan sosial wajib(1).jpeg',
        // },
        // {
        //   id: 16,
        //   kode : 'P',
        //   kategori: 'Pendidikan',
        //   description: 'Jenis Usaha Aktivitas Pendidikan',
        //   img_src: '/images/galeri-jenis-usaha/16.pendidikan(1).jpg',
        // },
        // {
        //   id: 17,
        //   kode : 'Q',
        //   kategori: 'Aktivitas Kesehatan Manusia dan Aktivitas Sosial',
        //   description:
        //     'Jenis Usah Aktivitas Kesehatan Manusia dan Aktivitas Sosial',
        //   img_src:
        //     '/images/galeri-jenis-usaha/aktivitaskesehatanmanusiadanaktivitassosial.jpg',
        // },

        // {
        //   id: 20,
        //   kode : 'T',
        //   kategori: 'Aktivitas Rumah Tangga',
        //   description:
        //     'Jenis Usaha Aktivitas Rumah Tangga sebagai Pemberi Kerja, Aktivitas yang menghasilkan barang dan jasa oleh rumah tangga',
        //   img_src:
        //     '/images/galeri-jenis-usaha/20.aktivitas rumah tangga sebagai pemberi kerja aktivitas yang menghasilkan barang dan jasa oleh rumah tangga yang digunakan untuk memenuhi kebutuhan sendiri(1).jpg',
        // },
        // {
        //   id: 21,
        //   kode : 'U',
        //   kategori:
        //     'Aktivitas Badan internasional dan badan ekstra internasional lainnya',
        //   description:
        //     'Jenis Usaha Aktivitas Badan internasional dan badan ekstra internasional lainnya',
        //   img_src:
        //     '/images/galeri-jenis-usaha/aktivitas-badan-internasional-dan-badan-ekstra-internasional-lainnya.jpg',
        // },
      ],
      showDataRef: [],
      // nbPages:0,
      // nbRowPerPage:4,
      // currentPageIndex:0
    }
  },
  computed: {},
  mounted() {
    this.showDataRef = this.data
  },
  watch: {},
  async created() {},
  components: {
    Carousel,
    Slide,
  },
  methods: {
    filterJenisUsaha() {
      if (this.searchJenisUsaha == '') {
        this.showDataRef = this.data
      } else {
        this.showDataRef = this.data.filter((item) => {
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
