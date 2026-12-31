<template>
  <div class="section-rounded pemasaran">
    <template v-if="isMobile">
      <div class="header-mobile-container">
        <div class="header-illustration-mobile text-center">
          <img src="/assets/jakpreneur/tahapan/img_pemasaran.webp" alt="" class="img-illustration">
        </div>
      </div>
    </template>
    <section class="pt-0 rounded">
      <b-container>
        <div class="fasilitas-perizinan">
          <div class="dashboard-components fasilitas-wrapper">
            <div class="fasilitas-perizinan-desc" style="position:relative">
              <b-button
                @click="$router.go(-1)"
                variant="light"
                class="mr-n2 btn-back x-close"
                v-b-tooltip.hover
                title="Kembali"
                pill><i class="fe fe-arrow-left"></i>
              </b-button>
            </div>
          </div>
        </div>
      </b-container>
    </section>
    <section class="pt-0 rounded">
      <b-container>
        <div>
          <div role="tablist" class="faq">
            <b-card no-body class="mb-4">
              <b-card-header header-tag="header" class="p-1" role="tab">
                <strong class="h1 font-weight-bold d-block">{{ laporanPerizinan.title }}</strong>
              </b-card-header>
              <b-collapse visible accordion="faqs" role="tabpanel">
                <b-card-body class="pt-1 pl-4 pr-4">
                  <p v-html="laporanPerizinan.description"></p>
                </b-card-body>
              </b-collapse>
            </b-card>
          </div>
        </div>
      </b-container>
    </section>
    <section>
      <b-container class="pt-0 rounded">
        <div class="container">
          <div class="col-md-12 text-center">
            <b-button pill variant="btn outline-danger">Pendaftaran ke OSS <br> Kementerian Investasi / BKPM</b-button>
          </div>
        </div>
      </b-container>
    </section>
  </div>
</template>

<script>
export default {

name:'FPerizinanDetail',
props: ['id'],
 data() {
    return {
      loadingDetail: null,
      description: null,
      laporanPerizinan: []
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
  created () {
    window.addEventListener('scroll', this.handleScroll);
    this.fetchLaporanKeuangan()
  },
  destroyed () {
    window.removeEventListener('scroll', this.handleScroll);
  },
  methods: {
    async fetchLaporanKeuangan(){
      this.loadingDetail = true
      let vm = this
      let { data } = await this.$http.get(this.$app.route('api.Fperizinan.tampilkanPerizinan', {
            ['perizinan']: vm.id
          }))

      this.laporanPerizinan = data
    },
    handleScroll(evt) {
      if(this.isMobile) {
        if (window.scrollY > 30) {
          document.getElementsByClassName("img-illustration")[0].style.transform = "scale(.9)";
        } else {
          document.getElementsByClassName("img-illustration")[0].style.transform = "scale(1)";
        }
      }
    },
  }
}
</script>
<style lang="scss">
@mixin btn-white {
  box-shadow: 0 1px 2px -1px rgba(150,170,180,0.5);
  text-align: center;
  padding: 8px 0;
  font-size: 20px;
  line-height: 1.375;
  border-radius: 15px;
  color: #fd0000;
}
  .btn {
    border-radius: 3px;
    font-size: 12px;
    font-weight: 700;
    letter-spacing: 1px;
    outline: none;
    padding: 12px 20px;
    position: relative;
    overflow: hidden;
    text-transform: uppercase;
    background-color: #fd0000;
    border-color: #00ccff;
    border-width: 1px;
    border-style: solid;
    color: #fff;
    -webkit-transition: all 0.3s;
    transition: all 0.3s;
    margin-bottom: 6px;
    outline: none;
    line-height: 14px;
  }
  .faq {
    .card {
      border-radius: 15px;
      border: none;
      box-shadow: rgba(0, 0, 0, 0.1) 0px 1px 6px 0px;
      .card-header {
        border-radius: 15px;
        padding: 1.7rem !important;
        background-color: #fff;
        border-bottom: none;

        a {
          &.collapsed {
            color: #f46a46;
            strong {
              color: rgb(87, 86, 86);
              margin-bottom: 0;
            }
          }
          strong {
           transition: all .2s ease-in;
           color: #f46a46;
            margin-bottom: 0;
          }
          svg {
            position: absolute;
            top: 25px;
            right: 30px;
          }
        }
      }
      .card-body {
        p {
          p {
            margin-bottom: 1em;
          }
        }
      }
    }
  }
  .fasilitas-perizinan {
  .fasilitas-perizinan-desc  {
    .btn-back {
      @include btn-white;
      width: 40px;
      height: 40px;
      position: absolute;
      top: 10px;

      &:after {
        display: none;
      }
    }
    .btn-more {
      @include btn-white;
      width: 40px;
      height: 40px;
      position: absolute;
      top: 5px;
      right: 5px;

      &:after {
        display: none;
      }
    }
  }
}
</style>

