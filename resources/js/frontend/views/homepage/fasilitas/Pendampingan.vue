<template>
  <div class="section-rounded pemasaran">
    <template v-if="isMobile">
      <div class="header-mobile-container">
        <div class="header-illustration-mobile text-center">
          <img src="/assets/jakpreneur/tahapan/img_pemasaran.webp" alt="" class="img-illustration">
        </div>
      </div>
    </template>
    <template v-if="isMobile">
      <div class="header-mobile-rounded mb-0">
        <div class="pt-4 pb-0 text-center">
          <h2 class="mb-0 text-uppercase">{{ title }}</h2>
          <small class="text-muted mb-1">{{ description }}</small>
        </div>
      </div>
    </template>
    <section class="pt-0">
      <div class="page-pendampingan container">
        <div class="contents mt-3 mb-2">
          <template v-if="!isMobile">
            <div class="mt-n3 text-center">
              <h2 class="mb-0 text-uppercase">{{ title }}</h2>
              <small class="text-muted mb-1">{{ description }}</small>
            </div>
          </template>
          <div class="nav-pendampingan mt-2 mb-4">
            <b-row class="mt-3 justify-content-center">
              <template v-for="(nav, key) in navMenu">
                <b-col cols="3" :key="key">
                  <div class="image-wrapper cursor-pointer" @click="navClick(nav.type)">
                    <b-img :src="nav.image" fluid></b-img>
                  </div>
                  <div class="title">{{ nav.title }}</div>
                </b-col>
              </template>
            </b-row>
          </div>
          <div class="nav-inkubator mt-3 mb-5">
            <b-row class="mt-3 justify-content-center">
              <template v-for="(nav, key) in navInkubator">
                <b-col cols="5" :key="key">
                  <div class="image-wrapper" :style="`background:${nav.color};border:1px solid ${nav.color};`">
                    <b-img :src="nav.image" fluid></b-img>
                  </div>
                  <div class="title">{{ nav.title }}</div>
                </b-col>
              </template>
            </b-row>
          </div>
          <div>
            <h2 ref="inkubasi" class="mb-4 text-uppercase">{{ title2 }}</h2>
            <general-grid
              search-route="api.inkubasi-usah.index"
              value-title="nama"
              value-image="image"
              value-description="keterangan"
              :per-page="4"
              grid-cols="3"
              @select="selectItem"
            >
              <template slot="description" slot-scope="{item}">
                <div>
                  <div class="sub-title text-muted text-left">
                    <i class="fe fe-calendar"></i>
                    {{ item.tanggal_mulai | formatDateNoTime }}
                    <span v-if="item.tanggal_selesai === '0000-00-00 00:00:00'">
                      {{ null }}
                    </span>
                    <span v-else>
                      - {{ item.tanggal_selesai | formatDateNoTime }}
                    </span>
                  </div>
                </div>
              </template>
            </general-grid>
          </div>
        </div>
        <div ref="kolaborasi">
          <kolaborator></kolaborator>
        </div>
      </div>
    </section>

    <b-modal
      v-model="showDetail"
      id="modal-detail"
      class="modal-detail"
      hide-header
      hide-footer
      centered
      size="md"
    >
      <b-card v-if="hasDetail">
        <b-row no-gutters>
          <div class="close-modal" @click="showDetail = false">
            <i class="fe fe-x"></i>
          </div>
          <b-col lg="12" md="12" sm="12" class="p-3">
            <b-card-img :src="detailInkubasi.image" :alt="detailInkubasi.nama" class="rounded-0"></b-card-img>
          </b-col>
          <b-col lg="12" md="12" sm="12" class="pl-4 pr-4 pt-1 pb-1">
            <b-card-body class="mt-0">
              <b-card-title class="text-left mb-0">
                <div class="mb-0 truncate">{{ detailInkubasi.nama }}</div>
                <div class="sub-title text-muted text-left">
                  <i class="fe fe-calendar"></i>
                  {{ detailInkubasi.tanggal_mulai | formatDateFull }}
                  <span v-if="detailInkubasi.tanggal_selesai === '0000-00-00 00:00:00'">
                    {{ null }}
                  </span>
                  <span v-else>
                    - {{ detailInkubasi.tanggal_selesai | formatDateFull }}
                  </span>
                </div>
              </b-card-title>
              <b-card-text class="text-left mb-1">
                <read-more
                  v-if="detailInkubasi.keterangan != '<p>null</p>'"
                  class="description"
                  more-str="read more"
                  :text="detailInkubasi.keterangan"
                  link="#"
                  less-str="read less"
                  :max-chars="275">
                </read-more>
              </b-card-text>
            </b-card-body>
          </b-col>
        </b-row>
      </b-card>
    </b-modal>
  </div>
</template>

<script>
export default {
  name: 'FPendampingan',
  components: {
    GeneralGrid: () =>
      import(/* webpackChunkName: "frontend-berita" */ '@/frontend/components/GeneralGrid'),
    Kolaborator: () =>
      import(/* webpackChunkName: "frontend-berita" */ '@/frontend/views/Kolaborator'),
  },
  data() {
    return {
      title: 'Pendampingan',
      title2: 'Agenda Inkubasi Usaha',
      description: 'Melalui Jakpreneur, usaha Sobat akan mendapatkan fasilitasi pendampingan Oleh Mentor Jakpreneur dalam kegiatan pemasaran, permodalan, laporan keuangan, konsultasi ide-ide kreatif dan inovatif, perubahan mindset kewirausahaan, mencari penyelesaian permasalahan usaha, hingga pembentukan karakter untuk menjadi UMKM Naik Kelas. Fasilitasitersebut, dapat diakses melalui sistem Jakpreneur pada kolom Inkubasi Usaha, Chat Mentor, maupun Kolaborator.',
      filter: {
        kategori: '',
        search: '',
      },
      showDetail: false,
      detailInkubasi: null,
      navMenu: [
        {
          title: 'Inkubasi Usaha',
          type: 'inkubasi',
          image: '/assets/jakpreneur/fasilitas/pendampingan/inkubasi.png',
        },
        {
          title: 'Chat Mentor',
          type: 'chat',
          image: '/assets/jakpreneur/fasilitas/pendampingan/chat.png',
        },
        {
          title: 'Kolaborator',
          type: 'kolaborasi',
          image: '/assets/jakpreneur/fasilitas/pendampingan/kolaborator.png',
        },
      ],
      navInkubator: [
        {
          image: '/assets/jakpreneur/fasilitas/pendampingan/ruangrasa.svg',
          color: '#ffc03f'
        },
        {
          image: '/assets/jakpreneur/fasilitas/pendampingan/wiranesia.svg',
          color: '#9b0a0d'
        }
      ]
    }
  },
  computed: {
    isMobile() {
      if(this.$mq=='tablet' || this.$mq=='mobile') {
        return true;
      }
      return false;
    },
    hasDetail() {
      return !_.isEmpty(this.detailInkubasi)
    },
  },
  created () {
    window.addEventListener('scroll', this.handleScroll);
  },
  destroyed () {
    window.removeEventListener('scroll', this.handleScroll);
  },
  methods: {
    handleScroll(evt) {
      if(this.isMobile) {
        if (window.scrollY > 30) {
          document.getElementsByClassName("img-illustration")[0].style.transform = "scale(.9)";
        } else {
          document.getElementsByClassName("img-illustration")[0].style.transform = "scale(1)";
        }
      }
    },
    selectItem(item) {
      this.detailInkubasi = item
      this.$nextTick(() => {
        this.showDetail = true
      });
    },
    navClick(item) {
      let vm = this
      if(item != 'chat') {
        this.$nextTick(() => {
          vm.$refs[item].scrollIntoView({block: "center"})
        });
      }
      else {
        vm.doChat()
      }
    },
    async doChat() {
      let redirectTo = 'peserta-pendampingan'
      try {
        this.$router.push({ name: 'login', query: { redirect: redirectTo } })
      } catch (error) {
        this.$app.error(error)
      }
    }
  }
}
</script>

<style lang="scss">
@import '@sass/backend/_breakpoint.scss';
@import '@sass/backend/_variables.scss';

.page-pendampingan {
  text-align: center;

  &.container {
    width: 75%;
    padding-left: 3rem;
    padding-right: 3rem;
    @include for-size(phone-only) {
      // width: 100% !important;
      padding-left: 0;
      padding-right: 0;
    }
  }

  .title {
    font-weight: bold;
    color: $brand-color;
    margin-bottom: .7rem;
  }
  .sub-title {
    color: var(--dark);
  }

  .nav-pendampingan {
    border-radius: 0.8rem;
    .image-wrapper {
      height: 10rem;
      overflow: hidden;
      border-radius: 0.8rem;

      img {
        border-radius: 0.8rem;
        object-fit: contain;
        object-position: center;
        height: 100%;
      }
    }
    .title {
      color: rgb(244, 106, 70);
      font-size: 1.3rem;
    }
  }

  .nav-inkubator {
    border-radius: 0.8rem;
    .image-wrapper {
      height: 26.3rem;
      overflow: hidden;
      border-radius: 0.8rem;

      img {
        border-radius: 0.8rem;
        object-fit: contain;
        object-position: center;
        height: 100%;
      }
    }
    .title {
      color: rgb(244, 106, 70);
      font-size: 1.3rem;
    }
  }
}
</style>
