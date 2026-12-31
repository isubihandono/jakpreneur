<template>
  <section class="fullscreen p-t-120" style="height: auto;">
    <div class="container container-fullscreen">
      <transition name="zoom" appear>
        <Program :programs="programs" :title="programsTitle" :description="programsDescription"></Program>
      </transition>
    </div>
  </section>
</template>

<script>
import '../../vendor/polo/css/parts/form.css'

export default {
  name: 'WebProgram',
  data() {
    return {
      programsTitle: 'TENTUKAN PILIHANMU DI PKT',
      programsDescription: `Pilihan Program PKT dibagi menjadi 3 jenis sesuai dengan
          kebutuhan dari masing-masing  peserta agar program bisa berjalan optimal
          `,
      programs: [
        {
          icon: '/assets/icons/mencari-kerja.png',
          title: 'Mencari Kerja',
          description: `
            Perseorangan atau kelompok orang yang membutuhkan dan/atau belum mendapatkan pekerjaan.
          `
        },
        {
          icon: '/assets/icons/memulai-usaha.png',
          title: 'Memulai Usaha',
          description: `
            Perseorangan atau kelompok orang berdasarkan BDT dan/atau berkebutuhan khusus yang ingin memulai usaha melalui Usaha Ekonomi Produktif (UEP) dan Kelompok Usaha Bersaman (KUBE).
          `
        },
        {
          icon: '/assets/icons/meningkatkan-usaha.png',
          title: 'Meningkatkan Usaha',
          description: `
            Wirausaha mikro, wirausaha kecil dan wirausaha menengah yang ingin meningkatkan skala usahanya (naik kelas).
          `
        }
      ]
    }
  }
}
</script>
