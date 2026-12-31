<template>
  <div>
    <b-row>
      <b-col
        sm="12"
        xl="12"
        style="background: #FFFFFF; padding: 10px; border-radius: 1em"
        class=""
      >
        <!-- <b-col
          class="logo bg-white"
          style="border-radius: 1em; max-width: 120px; height: 80px"
        >
          <img src="assets/pkt/logo-jakpreneur.png" width="100" />
        </b-col> -->
        <!-- <img src="/images/banner_utama.png" class="img-fluid" alt="" width="100%"> -->
        <b-carousel
          id="carousel-utama"
          :interval="2500"
        >
          <b-carousel-slide
          class=""
          >
            <template v-slot:img>
              <b-card-group>
                <b-card img-src="/images/01galeri.jpg" overlay></b-card>
                <b-card img-src="/images/02galeri.jpg" overlay></b-card>
                <b-card img-src="/images/03galeri.jpg" overlay></b-card>
              </b-card-group>
            </template>
          </b-carousel-slide>
          <b-carousel-slide
          class=""
          >
            <template v-slot:img>
              <b-card-group>
                <b-card img-src="/images/04galeri.jpg" overlay></b-card>
                <b-card img-src="/images/05galeri.jpg" overlay></b-card>
                <b-card img-src="/images/01galeri.jpg" overlay></b-card>
              </b-card-group>
            </template>
          </b-carousel-slide>
        </b-carousel>
        <h2 class="text-center text-orange text-alergian text-wrap mt-2" style="font-family: Heart-Blues !important; letter-spacing: 3px !important;">
          Selamat datang Sobat Jakpreneur
        </h2>
      </b-col>

      <b-col
        sm="12"
        xl="12"
        style="padding: 1.5%; margin-top: -5px"
        class="shadow text-wrap"
      >
        <b-row>
          <b-col sm="12" xl="12" class="m-3">
            <h4 class="text-orange mb-0">
              Hai, Sobat Jakpreneur!

            </h4>
            <p class="mb-0">
              Kamu sudah gabung Jakpreneur belum? Jakpreneur ini merupakan platform kreasi, fasilitasi, dan kolaborasi multisektor pengembangan UMKM di provinsi DKI Jakarta. Jakpreneur juga bekerja sama  dengan banyak kolabolator untuk mendukung para pelaku UMKM DKI Jakarta yang ingin mengembangkan usahanya.


            </p>
            <p class="m-0 text-bold">
            Anggota Jakpreneur dibina oleh 6 SKPD sesuai dengan tugas, pokok dan fungsi pelayanan yang diberikan yang terdiri dari:
            </p>
            <ol style="padding-left: 15px">
              <li v-for="item in listSKPD" :key="item.no">
                <span v-html="item.skpd" class="text-justify"></span>
              </li>
            </ol>
            <h3 class="text-orange my-1">
              <b>Manfaat menjadi anggota Jakpreneur</b>
            </h3>
            <p class="mb-0">Dengan menjadi anggota Jakpreneur, kamu akan mendapat pendampingan mulai dari pendaftaran hingga mengurus perizinan dan permodalan. Semuanya ini difasilitasi dalam <b>7 Langkah Pasti Sukses (7 PAS)</b> yang bisa kamu cek lengkapnya di bawah ini.</p>
            <div class="text-center">
              <br>
              <img src="/images/fasilitasi-website.jpg" class="img-fluid" alt="" width="600">
            </div>
            <h3 class="text-orange my-1">
              <b>Jadi, apa saja syarat menjadi anggota Jakpreneur?</b>
            </h3>
            <p class="mb-0">Untuk bergabung menjadi anggota Jakpreneur, kamu hanya perlu memenuhi beberapa persyaratan, seperti:</p>
            <ol>
              <li>Warga DKI Jakarta</li>
              <li>Warga non-DKI Jakarta berdomisili usaha di Jakarta</li>
              <li>Usia minimal 15 tahun untuk yang telah memiliki usaha</li>
              <li>Usia minimal 18 tahun untuk yang belum memiliki usaha</li>
            </ol>
            <b-row>
              <p class="my-1">Nah, apabila kamu sudah memenuhi persyaratan di atas, kini saatnya daftarkan dirimu menjadi anggota Jakpreneur! Caranya:</p>
              <b-col sm="12" md="8" lg="8">
                <ol>
                  <li>Pendaftaran online  <em>online </em>melalui <em>website</em> <a href="https://jakpreneur.jakarta.go.id/daftar" target="_self" style=""><u>Jakpreneur</u></a> secara mandiri atau didampingi oleh Pendamping Kewirausahaan di seluruh Kantor Kecamatan di Provinsi DKI Jakarta</li>
                  <li> Berkas-berkas yang harus kamu siapkan:</li>
                  <ol>
                  <li>KTP</li>
                  <li>KK</li>
                  <li><em>E-mail</em> aktif jika ada(bukan <em>dot trick</em> atau <em>e-mail</em> sekali pakai )</li>
                  <li>Nomor telepon aktif</li>
                  <li>Domisili usaha (jika non-DKI Jakarta)</li>
                  <li>Identitas usaha (jika sudah memiliki usaha):</li>
                  </ol>
                  <ul>
                    <li>Alamat usaha</li>
                    <li>Nomor telepon usaha</li>
                    <li>Alamat pemasaran <em>online</em></li>
                    <li><em>Link</em> usaha</li>
                    <li>Data produk meliputi nama, foto, harga, dan deskripsi produk</li>
                  </ul>
                </ol>
              </b-col>
              <b-col sm="12" md="4" lg="4" class="d-flex align-items-stretch mt-md-0">
                <div class="card-body p-1">
                  <h4 class="card-title"><a href="">Tutorial Pendaftaran Jakpreneur</a></h4>
                  <iframe style="width:100%;height:200px" src="https://www.youtube.com/embed/vnblgOOXRtQ"></iframe>
                </div>
              </b-col>
            </b-row>
            <p class="my-1">Mudah sekali kan, Sobat? Tunggu apa lagi? Yuk, daftarkan dirimu sekarang untuk rasakan langsung manfaatnya menjadi anggota Jakpreneur!</p>
            <p class="my-1">Sstt… pendaftaran menjadi anggota Jakpreneur tidak dipungut biaya alias <b>GRATIS</b>!</p>
            <button type="button" @click="nextPage()" class="btn btn-rounded btn-sm btn-orange btn-daftar" variant="success">Yuk Daftar</button>
          </b-col>
          <!-- <b-col sm="12" xl="8">
            <p class="m-0 text-bold">
            Anggota Jakpreneur dibina oleh 6 SKPD sesuai dengan tugas, pokok dan fungsi pelayanan yang diberikan yang terdiri dari:
            </p>
            <ol style="padding-left: 15px">
              <li v-for="item in listSKPD" :key="item.no">
                <span v-html="item.skpd" class="text-justify"></span>
              </li>
            </ol>
            <p class="m-0 text-bold">
            Sobat bisa juga memberikan testimoni atas keberhasilan yang telah Sobat dapatkan setelah bergabung dengan Jakpreneur
            Sebelum mendaftar, Sobat perlu menyiapkan berkas berikut :
            </p>
            <ol style="padding-left: 15px">
              <li v-for="item in listSyarat" :key="item">
                <span v-html="item" class="text-justify"></span>
              </li>
            </ol>
            <button type="button" @click="nextPage()" class="btn btn-rounded btn-sm btn-orange btn-daftar" variant="success">Yuk Daftar</button>
          </b-col>
          <b-col sm="12" xl="4" class="d-flex align-items-stretch mt-md-0">
            <div class="card-body p-0">
              <h4 class="card-title"><a href="">Tutorial Pendaftaran Jakpreneur</a></h4>
              <iframe class="mb-1" style="width:100%;height:200px" src="https://www.youtube.com/embed/vnblgOOXRtQ"></iframe>
              <p class="m-0 text-bold">
              Jakpreneur memiliki fasilitas 7P yang bisa Sobat pilih sesuai kebutuhan:
              </p>
              <ol style="padding-left: 15px">
                <li v-for="item in listFasilitas" :key="item.no">
                  <span v-html="item.fasilitas" class="text-justify"></span>
                </li>
              </ol>
            </div>
          </b-col> -->
        </b-row>
      </b-col>
    </b-row>
  </div>
</template>

<script>
export default {
  name: 'formInfo',
  props: {
    model: {
      type: Object,
      default: () => {},
    },
    fieldErrors: {
      type: Object,
      default: () => {},
    },
  },
  data() {
    return {
      error: this.fieldErrors,
      loading: false,
      showOther: false,
      img_src: [
        '/images/01galeri.jpg',
        '/images/02galeri.jpg',
        '/images/03galeri.jpg',
        '/images/04galeri.jpg',
      ],
      listSKPD: [
        {
          no: 1,
          skpd: 'Dinas Perindustrian, Perdagangan, Koperasi, Usaha Kecil dan Menengah Provinsi DKI Jakarta <strong>(Dinas PPKUKM)</strong>',
        },
        {
          no: 2,
          skpd: 'Dinas Ketahanan Pangan, Kelautan dan Pertanian Provinsi DKI Jakarta <strong>(Dinas KPKP)</strong>',
        },
        {
          no: 3,
          skpd: 'Dinas Tenaga Kerja Transmigrasi dan Energi Provinsi DKI Jakarta <strong>(Dinas TKTE)</strong>',
        },
        {
          no: 4,
          skpd: 'Dinas Pemberdayaan Perlindungan Anak dan Pengendalian Penduduk Provinsi DKI Jakarta <strong>(Dinas PPAPP)</strong>',
        },
        {
          no: 5,
          skpd: 'Dinas Pariwisata dan Ekonomi Kreatif Provinsi DKI Jakarta <strong>(Dinas Parekraf)</strong>',
        },
        {
          no: 6,
          skpd: 'Dinas Sosial Provinsi DKI Jakarta <strong>(Dinas Sosial)</strong>',
        },
      ],
      listFasilitas: [
        {
          no: 1,
          fasilitas: '<strong>P</strong>endaftaran',
        },
        {
          no: 2,
          fasilitas: '<strong>P</strong>elatihan',
        },
        {
          no: 3,
          fasilitas: '<strong>P</strong>endampingan',
        },
        {
          no: 4,
          fasilitas: '<strong>P</strong>erijinan',
        },
        {
          no: 5,
          fasilitas: '<strong>P</strong>emasaran',
        },
        {
          no: 6,
          fasilitas: '<strong>P</strong>elaporan Keuangan',
        },
        {
          no: 7,
          fasilitas: '<strong>P</strong>emodalan',
        },
      ],
      listSyarat: [
        'Kartu Keluarga (KK)', 'KTP', 'Surat Keterangan Domisili Usaha (untuk yang ber-KTP Non- DKI)', 'NPWP (jika ada)', 'Foto Produk (jika ada)'
      ],
      optionInfo: [
        { value: 'Dinas PPKUKM', text: '1. Dinas Perindustrian, Perdagangan, Koperasi, Usaha Kecil dan Menengah Provinsi DKI Jakarta' },
        { value: 'Dinas KPKP', text: '2. Dinas Ketahanan Pangan, Kelautan dan Pertanian Provinsi DKI Jakarta' },
        { value: 'Dinas TKTE', text: '3. Dinas Tenaga Kerja Transmigrasi dan Energi Provinsi DKI Jakarta' },
        { value: 'Dinas DPAPP', text: '4. Dinas Pemberdayaan Perlindungan Anak dan Pengendalian Penduduk Provinsi DKI Jakarta' },
        { value: 'Dinas Parekraf', text: '5. Dinas Pariwisata dan Ekonomi Kreatif Provinsi DKI Jakarta' },
        { value: 'Dinas Sosial', text: '6. Dinas Sosial Provinsi DKI Jakarta' },
        { value: 'Walikota Jakarta Pusat', text: '7. Walikota Jakarta Pusat' },
        { value: 'Walikota Jakarta Utara', text: '8. Walikota Jakarta Utara' },
        { value: 'Walikota Jakarta Barat', text: '9. Walikota Jakarta Barat' },
        { value: 'Walikota Jakarta Timur', text: '10. Walikota Jakarta Timur' },
        { value: 'Walikota Jakarta Selatan', text: '11. Walikota Jakarta Selatan' },
        {
          value: 'Kabupaten Kepupauan Seribu',
          text: '12. Kabupaten Kepupauan Seribu',
        },
        { value: 'Sosial Media Jakpreneur', text: '13. Sosial Media Jakpreneur' },
        { value: 'Lainnya', text: '14. Lainnya' },
      ],
      loadingAlamat: false,
    }
  },
  computed: {},
  watch: {},
  async created() {},
  components: {},
  methods: {
    cekfield(event) {
      if (event === '') {
        return
      }
    },
    async nextPage() {
      this.$emit('nextPage')
    },
  },
}
</script>
<style scoped>
@font-face {
  font-family: 'Heart-Blues';
  src: url("/fonts/Heart-Blues.ttf");
  font-weight: normal;
  font-style: normal;
}
@media screen and (max-width: 575.98px) {
  .logo {
    display: none;
  }
}
.carousel-inner {
  max-height: 270px !important;
}
</style>
