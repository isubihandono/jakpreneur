<template>
  <div class="pemodalan container">
    <div class="illustration">
      <img src="/assets/jakpreneur/tahapan/img_pemodalan.webp" alt="Pemodalan" class="img-illustration">
    </div>

    <div class="contents no-margin-lr radius-top p-4 text-center">
      <h2 class="mb-0 title text-uppercase">Pemodalan</h2>
      <small class="text-muted">Dapatkan pemodalan dengan bunga ringan khusus peserta Jakpreneur</small>
      <div class="content text-justify mb-4 mt-4">
        Saat ini sudah tergabung dengan Jakpreneur yaitu Bank DKI, Koinworks dan Pegadaian.
        <div class="collaborators mt-2">
          <template v-for="(item, key) in colaborators">
            <scrollactive :key="key">
              <div @click="showPage(item.id)">
                <div class="item mb-4 mt-4">
                  <div class="d-flex item-wrapper p-4 ripple">
                    <div class="logo-collaborator">
                      <img :alt="item.name" :src="item.logo">
                    </div>
                    <div class="title"></div>
                  </div>
                </div>
              </div>
            </scrollactive>
          </template>
        </div>
      </div>

      <section id="1" v-if="showPageDki" ref="contentDki">
        <pageDki></pageDki>
      </section>
      <section id="2" v-if="showPageKoinWorks" ref="contentKoinWorks">
        <pageKoinWorks></pageKoinWorks>
      </section>
      <section id="3" v-if="showPagePegadaian" ref="contentPegadaian">
        <pagePegadaian></pagePegadaian>
      </section>
    </div>
  </div>
</template>

<script>
import pageDki from '../KeuanganBankDki';
import pageKoinWorks from '../KeuanganKoinWorks';
import pagePegadaian from '../KeuanganPegadaian';

export default {
  name: 'Pemodalan',
  components: {
    pageDki,
    pageKoinWorks,
    pagePegadaian,
  },

  data() {
    return {
      colaborators: [
        {
          id:1,
          name: 'Bank DKI',
          logo: '/assets/jakpreneur/logo-bank-dki.png'
        },
        {
          id:2,
          name: 'Koinworks',
          logo: '/assets/jakpreneur/logo-koinworks-notag.png'
        },
        {
          id:3,
          name: 'Pegadaian',
          logo: '/assets/jakpreneur/logo-pegadaian.png'
        },
      ],
      showPageDki: false,
      showPageKoinWorks: false,
      showPagePegadaian: false,
    }
  },
  created() {
    window.addEventListener('scroll', this.handleScroll);
  },
  destroyed () {
    window.removeEventListener('scroll', this.handleScroll);
  },
  methods: {
    handleScroll(evt) {
      if (window.scrollY > 30) {
        document.getElementsByClassName("img-illustration")[0].style.transform = "scale(.87)";
      } else {
        document.getElementsByClassName("img-illustration")[0].style.transform = "scale(1)";
      }
    },
    showPage(data){
      if (data == 1) {
        this.showPageDki = true
        this.showPageKoinWorks = false
        this.showPagePegadaian = false
        window.scrollTo(0, 650);
      } else if (data == 2) {
        this.showPageDki = false
        this.showPageKoinWorks = true
        this.showPagePegadaian = false
        window.scrollTo(0, 650);
      } else if (data == 3) {
        this.showPageDki = false
        this.showPageKoinWorks = false
        this.showPagePegadaian = true
        window.scrollTo(0, 650);
      }
    }
  }
}
</script>

<style lang="scss">
.pemodalan {
  background-color: #DFF1FF;
  .illustration {
    text-align: center;
    .img-illustration {
      width: 45%;
      transition : all ease-in .2s;
      transform-origin : 50% 100%;
    }
  }

  .contents{
    background-color: white;
    box-shadow: rgba(0, 0, 0, 0.1) 0px -2px 6px -2px;
    margin-top: -0.9%;
    min-height: 200px;
    padding: 20px 0;
    position: relative;
    z-index: 1;

    &.no-margin-lr {
      margin-left: -1.55rem !important;
      margin-right: -1.55rem !important;
    }
    &.radius-top {
      border-top-left-radius: 2.5rem !important;
      border-top-right-radius: 2.5rem !important;
    }
    &.radius-bottom {
      border-bottom-left-radius: 2.5rem !important;
      border-bottom-right-radius: 2.5rem !important;
    }

    .collaborators {
      .item {
        .item-wrapper {
          position: relative;
          border-radius: 1rem;
          box-shadow: rgba(0, 0, 0, 0.1) 0px 1px 6px 0px;
          border: none;

          .logo-collaborator {
            img {
              width: 160px;
            }
          }
        }
      }
    }
  }
}
</style>
