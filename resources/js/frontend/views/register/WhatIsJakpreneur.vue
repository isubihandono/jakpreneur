<template>
  <div class="px-5 pb-3 whatisjakpreneur">
    <template v-if="selectedPage == 1">
      <div>
        <h4 class="text-orange mb-0">Hai, Sobat Jakpreneur!</h4>
        <p class="mb-3">
          Kamu sudah gabung Jakpreneur belum? Jakpreneur ini merupakan platform kreasi, fasilitasi, dan kolaborasi multisektor pengembangan UMKM di provinsi DKI Jakarta. Jakpreneur juga bekerja sama  dengan banyak kolabolator untuk mendukung para pelaku UMKM DKI Jakarta yang ingin mengembangkan usahanya.
        </p>
        <p class="m-0 text-bold">
          Anggota Jakpreneur dibina oleh 6 SKPD sesuai dengan tugas, pokok dan fungsi pelayanan yang diberikan yang terdiri dari:
        </p>
        <ol class="pl-2 mt-2">
          <li v-for="(item, key) in listSKPD" :key="key+1" class="my-2">
            <span v-html="item.name" class="text-justify"></span>
          </li>
        </ol>
      </div>
    </template>

    <template v-if="selectedPage == 2">
      <div>
        <h3 class="text-orange my-1">
          <b>Apasih Manfaat menjadi anggota Jakpreneur?</b>
        </h3>
        <p class="mb-0">Dengan menjadi anggota Jakpreneur, kamu akan mendapat pendampingan mulai dari pendaftaran hingga mengurus perizinan dan permodalan. Semuanya ini difasilitasi dalam <b>7 Langkah Pasti Sukses (7 PAS)</b> yang bisa kamu cek lengkapnya di bawah ini.</p>
        <div class="text-center">
          <br>
          <img src="/images/fasilitasi-website.jpg" class="img-fluid" alt="" width="750">
        </div>
      </div>
    </template>

    <template v-if="selectedPage == 3">
      <div>
        <h3 class="text-orange my-1">
          <b>Jadi, apa saja syarat menjadi anggota Jakpreneur?</b>
        </h3>
        <div class="mb-2">Untuk bergabung menjadi anggota Jakpreneur, kamu hanya perlu memenuhi beberapa persyaratan, seperti:</div>
        <ol class="pl-3">
          <li class="my-1">Warga DKI Jakarta</li>
          <li class="my-1">Warga non-DKI Jakarta berdomisili usaha di Jakarta</li>
          <li class="my-1">Usia minimal 15 tahun untuk yang telah memiliki usaha</li>
          <li class="my-1">Usia minimal 18 tahun untuk yang belum memiliki usaha</li>
        </ol>
        <b-row no-gutters>
          <div>Nah, apabila kamu sudah memenuhi persyaratan di atas, kini saatnya daftarkan dirimu menjadi anggota Jakpreneur! Caranya:</div>
          <b-col sm="12" md="8" lg="8">
            <ol class="pl-3 mb-2">
              <li class="my-2">Pendaftaran online  <em>online </em>melalui <em>website</em> <a href="https://jakpreneur.jakarta.go.id/daftar" target="_self" style=""><u>Jakpreneur</u></a> secara mandiri atau didampingi oleh Pendamping Kewirausahaan di seluruh Kantor Kecamatan di Provinsi DKI Jakarta</li>
              <li class="my-2"> Berkas-berkas yang harus kamu siapkan:</li>
              <ol class="pl-4">
                <li class="my-1">KTP</li>
                <li class="my-1">KK</li>
                <li class="my-1"><em>E-mail</em> aktif jika ada (bukan <em>dot trick</em> atau <em>e-mail</em> sekali pakai )</li>
                <li class="my-1"><strong>Nomor Telepon Aktif</strong></li>
                <li class="my-1">Domisili Usaha (jika non-DKI Jakarta)</li>
                <li class="my-1">Identitas Usaha (jika sudah memiliki usaha):</li>
                <ul class="pl-4">
                  <li>Alamat usaha</li>
                  <li>Nomor telepon usaha</li>
                  <li>Alamat pemasaran <em>online</em></li>
                  <li><em>Link</em> usaha</li>
                  <li>Data produk meliputi nama, foto, harga, dan deskripsi produk</li>
                </ul>
              </ol>
            </ol>
          </b-col>
          <!-- <b-col sm="12" md="4" lg="4" class="d-flex align-items-stretch mt-md-0">
            <div class="card-body p-1">
              <h4 class="card-title"><a href="">Tutorial Pendaftaran Jakpreneur</a></h4>
              <iframe style="width:100%;height:200px" src="https://www.youtube.com/embed/vnblgOOXRtQ"></iframe>
            </div>
          </b-col> -->
        </b-row>
        <div class="mt-4">Mudah sekali kan, Sobat? Tunggu apa lagi? Yuk, daftarkan dirimu sekarang untuk rasakan langsung manfaatnya menjadi anggota Jakpreneur!</div>
        <div>Sstt… pendaftaran menjadi anggota Jakpreneur tidak dipungut biaya alias <b class="jakpreneur-color">GRATIS</b>!</div>
        <!-- <b-row>
          <h3 class="text-orange my-1">
            <b>Tutorial Pendaftaran Jakpreneur</b>
          </h3>
          <b-col sm="8" md="8" lg="8">

          </b-col>
        </b-row> -->
      </div>
      <div>
        <h3 class="text-orange my-1">
          <b>Nyok, Diliet tutorial Jakpreneur</b>
        </h3>
        <b-container class="bv-example-row">
          <b-row>
            <b-col sm="6" md="6" lg="6">
              <h4 class="card-title mb-1"><a href="">Tutorial Pendaftaran Jakpreneur</a></h4>
              <div class="card-body px-0">
                <iframe style="width:100%;height:300px" src="https://youtube.com/embed/Xop1EZnpyKs"></iframe>
              </div>
            </b-col>
            <b-col sm="6" md="6" lg="6">
              <h4 class="card-title mb-1"><a href="">Tutorial Reaktivasi Jakpreneur</a></h4>
              <div class="card-body px-0">
                <iframe style="width:100%;height:300px" src="https://www.youtube.com/embed/2ISekKS3uUY"></iframe>
              </div>
            </b-col>
          </b-row>
        </b-container>
      </div>
    </template>
  </div>
</template>

<script>
export default {
  name: 'WhatIsJakpreneur',
  props: {
    selectedPage: {
      type: Number,
      default: 1
    },
    // selectedPage: {
    //   type: Number,
    //   default: 1
    // }
  },
  data() {
    return {
      listSKPD: [
        {
          name: 'Dinas Perindustrian, Perdagangan, Koperasi, Usaha Kecil dan Menengah Provinsi DKI Jakarta <strong>(Dinas PPKUKM)</strong>',
        },
        {
          name: 'Dinas Ketahanan Pangan, Kelautan dan Pertanian Provinsi DKI Jakarta <strong>(Dinas KPKP)</strong>',
        },
        {
          name: 'Dinas Tenaga Kerja Transmigrasi dan Energi Provinsi DKI Jakarta <strong>(Dinas TKTE)</strong>',
        },
        {
          name: 'Dinas Pemberdayaan Perlindungan Anak dan Pengendalian Penduduk Provinsi DKI Jakarta <strong>(Dinas PPAPP)</strong>',
        },
        {
          name: 'Dinas Pariwisata dan Ekonomi Kreatif Provinsi DKI Jakarta <strong>(Dinas Parekraf)</strong>',
        },
        {
          name: 'Dinas Sosial Provinsi DKI Jakarta <strong>(Dinas Sosial)</strong>',
        },
      ],
    }
  }

}
</script>

<style lang="scss" scoped>
  ol {
    list-style-type: auto;
  }

  .whatisjakpreneur {
    p {
      font-size: 1.2rem;
    }
    font-size: 1.2rem;
  }
</style>
