<template>
  <div>
    <div id="is-mobile-content">
      <div class="jumbotron jumbotron-fluid">
        <div class="container text-center">
          <img
            src="/assets/jakpreneur/tahapan/img_pendampingan.webp"
            alt=""
            class="icon-head-jumbotron"
          />
        </div>
      </div>
      <div class="box-content">
        <div class="container">
          <b-row>
            <b-col class="d-flex justify-content-center">
              <div class="text-center">
                <h2
                  class="text-uppercase page-title"
                  style="margin-bottom: 0; line-height:1.5;"
                >
                  Pendampingan
                </h2>
                <small style="margin-bottom: 0;"
                >Dapatkan bimbingan langsung dari para mentor</small
                >
              </div>
            </b-col>
          </b-row>

          <div class="mb-1 mt-3">
            <div class="text-justify">
              Pada program yang ditawarkan Jakpreneur salah satunya yaitu
              pendampingan. Melalui pendampingan, kamu akan mendapatkan solusi
              dari berbagai permasalahan dalam berwirausaha, yaitu dengan
              memperoleh :
            </div>
            <div class="mt-3">
              <template v-for="(item, key) in list">
                <div
                  class="d-flex align-items-center item-list mb-3"
                  :key="key"
                >
                  <div
                    class="icon"
                    :style="
                      `background:url('/assets/jakpreneur/icons/${item.icon}');`
                    "
                  ></div>
                  <div class="text pl-3 p-2">{{ item.text }}</div>
                </div>
              </template>
            </div>
            <div class="text-center">
              <div class="actions-mobile mt-5">
                <b-button block :to="{ name: 'daftar' }" class="rounded ripple"
                >Saya Ingin Bergabung</b-button
                >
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
  name: 'Pendampingan',
  data() {
    return {
      list: [
        {
          text: 'Pembuatan katalog produkmu agar lebih menarik',
          icon: 'icon_pendampingan_01.png'
        },
        {
          text: 'Fasilitasi dalam memperoleh izin usaha',
          icon: 'icon_pendampingan_02.png'
        },
        {
          text: 'Fasilitasi dalam memasarkan produk',
          icon: 'icon_pendampingan_03.png'
        },
        {
          text: 'Fasilitasi dalam akses ke permodalan',
          icon: 'icon_pendampingan_04.png'
        },
        {
          text: 'Fasilitasi dalam membuat laporan keuangan',
          icon: 'icon_pendampingan_05.png'
        },
        {
          text: 'Bantuan ide-ide kreatif untuk memajukan usaha',
          icon: 'icon_pendampingan_06.png'
        },
        {
          text: 'Bantuan untuk penyelesaian permasalahan usaha',
          icon: 'icon_pendampingan_07.png'
        }
      ]
    }
  },
  computed: {
    isMobile() {
      if (this.$mq == 'tablet' || this.$mq == 'mobile') {
        return true
      }
      return false
    }
  },
  created() {
    window.addEventListener('scroll', this.handleScroll)
  },
  destroyed() {
    window.removeEventListener('scroll', this.handleScroll)
  },
  methods: {
    handleScroll(evt) {
      if (window.scrollY > 30) {
        document.getElementsByClassName(
          'icon-head-jumbotron'
        )[0].style.transform = 'scale(.9)'
      } else {
        document.getElementsByClassName(
          'icon-head-jumbotron'
        )[0].style.transform = 'scale(1)'
      }
    }
  }
}
</script>

<style lang="scss">
#is-mobile-content {
  + .jumbotron {
    background: #dff1ff;
  }
  .box-content {
    .actions-mobile {
      .btn {
        border: none !important;
        text-transform: unset;
        font-weight: normal;
        padding: 12px 20px;
        border-radius: 10px !important;
        background: #74ccb4; /* fallback for old browsers */
        background: -webkit-linear-gradient(
          to right,
          #3881e0,
          #74ccb4
        ); /* Chrome 10-25, Safari 5.1-6 */
        background: linear-gradient(
          to right,
          #3881e0,
          #74ccb4
        ); /* W3C, IE 10+/ Edge, Firefox 16+, Chrome 26+, Opera 12+, Safari 7+ */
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
    > .text {
      line-height: 1.2;
    }
  }
}
</style>
