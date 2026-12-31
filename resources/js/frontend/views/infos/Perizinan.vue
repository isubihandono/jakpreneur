<template>
  <div>
    <div id="is-mobile-content">
      <div class="jumbotron jumbotron-fluid">
        <div class="container text-center">
          <img src="/assets/jakpreneur/tahapan/img_perizinan.webp" alt="" class="icon-head-jumbotron">
        </div>
      </div>
      <div class="box-content">
        <div class="container">
          <b-row>
            <b-col class="d-flex justify-content-center">
              <div class="text-center">
                <h2 class="text-uppercase page-title" style="margin-bottom: 0; line-height:1.5;">Perizinan</h2>
                <small style="margin-bottom: 0;">Info kemudahan beragam izin usaha</small>
              </div>
            </b-col>
          </b-row>

          <div class="mb-1 mt-3">
            <div class="text-justify">
              Sudah punya usaha tetapi belum punya izin usaha, disini kamu akan dibantu mendapatkan izin usaha seperti :
            </div>
            <div class="mt-3">
              <template v-for="(item, key) in list">
                <div class="d-flex align-items-center item-list mb-3" :key="key">
                  <div class="icon" :style="`background:url('/assets/jakpreneur/icons/${item.icon}');`"></div>
                  <div class="text pl-3 p-2">{{ item.text }}</div>
                </div>
              </template>
            </div>
            <div class="text-center">
              <div class="actions-mobile mt-5">
                <b-button
                  block
                  :to="{name: 'daftar'}"
                  class="rounded ripple"
                >Saya Ingin Bergabung</b-button>
              </div>
            </div>
          </div>

        </div>
      </div>
    </div>
  </div>
</template>

<script>
export default {
  name: 'Perizinan',
  data() {
    return {
      list: [
        {
          text: 'Izin Usaha Mikro Kecil (IUMK)',
          icon: 'icon_perizinan_01.png'
        },
        {
          text: 'Pangan Industri Rumah Tangga (PIRT)',
          icon: 'icon_perizinan_02.png'
        },
        {
          text: 'Makanan Dalam (MD)',
          icon: 'icon_perizinan_03.png'
        },
        {
          text: 'Perbekalan Kesehatan Rumah Tangga (PKRT)',
          icon: 'icon_perizinan_04.png'
        },
        {
          text: 'Penyuluhan Keamanan Pangan (PKP)',
          icon: 'icon_perizinan_05.png'
        },
        {
          text: 'Sertifikasi halal Badan Penyelenggara Jaminan Produk Halal (BPJPH)',
          icon: 'icon_perizinan_06.png'
        },
        {
          text: 'Hak Atas Kekayaan Intelektual (HAKI) dari Kemenkumham      ',
          icon: 'icon_perizinan_07.png'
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
        document.getElementsByClassName("icon-head-jumbotron")[0].style.transform = "scale(.9)";
      } else {
        document.getElementsByClassName("icon-head-jumbotron")[0].style.transform = "scale(1)";
      }
    },
  }
}
</script>

<style lang="scss">
#is-mobile-content {
  +.jumbotron {
    background: #DFF1FF;
  }
  .box-content {
    .actions-mobile {
      a {
        border: none !important;
        text-transform: unset;
        font-weight: normal;
        padding: 12px 20px;
        border-radius: 10px !important;
        background: #74CCB4;  /* fallback for old browsers */
        background: -webkit-linear-gradient(to right, #3881E0, #74CCB4);  /* Chrome 10-25, Safari 5.1-6 */
        background: linear-gradient(to right, #3881E0, #74CCB4); /* W3C, IE 10+/ Edge, Firefox 16+, Chrome 26+, Opera 12+, Safari 7+ */
      }
    }
  }

  .item-list {
    border-radius: 10px;
    position: relative;
    overflow: hidden;
    box-shadow: rgba(0, 0, 0, 0.1) 0px 0px 3px 0px;

    .icon {
      margin-bottom: 0 !important;
      width: 46px;
      height: 46px;
      background-repeat: no-repeat !important;
      background-size: 46px 46.8px !important;
    }
    >.text {
      line-height: 1.2;
    }
  }
}
</style>
