<template>
  <div>
    <div class="text-left">
      <h6 class="mb-0">Klasifikasi Jakpreneur</h6>
      <small>Apa itu klasifikasi jakpreeneur? <i @click="showInformation = !showInformation" class="fe fe-help-circle"></i></small>
    </div>
    <b-row class="classification mt-2">
      <b-col lg="8">
        <b-card no-body class="card-classification">
          <div v-if="classification.details" :class="`m-0 inner classification-${classification.details.klasifikasi_code} image`">
            <div class="logo">
              <div class="image"></div>
            </div>
            <div :class="`image-classification image-${classification.details.klasifikasi_code}`"></div>
            <h2 class="text-left">{{ classification.details.klasifikasi_nama }}</h2>
            <div class="pt-2">
              <h5 class="mb-1 font-weight-normal">{{ classification.details.ks_nama }} <i class="fe fe-check-circle"></i></h5>
            </div>
            <div class="pt-2">
              <h5 class="mb-1 font-weight-normal">
                Memiliki Usaha
                <i v-if="classification.details.is_have_usaha" class="fe fe-check-circle"></i>
                <i v-else class="fe fe-x-circle"></i>
              </h5>
            </div>
          </div>
        </b-card>

        <div class="details">
          <b-card>
            <h4 class="mb-4">History <i class="fe fe-list"></i></h4>
            <!-- <b-table borderless class="transaction" :fields="fields" :items="historyIndikators"></b-table> -->
            <table class="table table-striped transaction">
              <tbody>
                <tr class="item">
                  <td class="icon"><i class="fe fe-circle omset"></i></td>
                  <td class="name">
                    <h5 class="mb-0">Omset</h5>
                    <small class="text-muted">Bulanan</small>
                  </td>
                  <td class="nominal">Rp. 4.000.000</td>
                  <td class="date">05 September 2020</td>
                </tr>
                <tr class="item">
                  <td class="icon"><i class="fe fe-circle omset"></i></td>
                  <td class="name">
                    <h5 class="mb-0">Omset</h5>
                    <small class="text-muted">Bulanan</small>
                  </td>
                  <td class="nominal">Rp. 1.000.000</td>
                  <td class="date">02 Agustus 2020</td>
                </tr>
              </tbody>
            </table>
          </b-card>
        </div>
      </b-col>
      <b-col lg="4">
        <b-card class="statistik">
          <h4 class="mb-5">Detail <i class="fe fe-activity"></i></h4>
          <div class="text-info">
            <i class="fe fe-info"></i> <small>Saat ini anda berada di <strong>{{ classification.details.klasifikasi_nama }}</strong>, tetap isi omset & aset kamu untuk naik level berikutnya.</small>
          </div>
          <div class="st-progress" v-if="false">
            <small class="text-muted mr-2">Sudah</small>
            <span class="h2 mr-2">87%</span>
            <small class="text-muted">lagi untuk menuju level berikutnya</small>
            <b-progress class="mt-2" :max="maxProgress" height="1.6rem" striped animated>
              <b-progress-bar :value="43" variant="primary"></b-progress-bar>
              <b-progress-bar :value="32" variant="danger"></b-progress-bar>
              <b-progress-bar :value="12" variant="success"></b-progress-bar>
            </b-progress>

            <div class="st-progress-details">
              <div class="row pl-0 pr-3 pt-3 pb-3">
                <div class="items col-sm-8">
                  <i class="fe fe-circle omset"></i>
                  Omset
                </div>
                <div class="items col-sm-4 text-right text-muted">
                  43%
                </div>
                <div class="items col-sm-8">
                  <i class="fe fe-circle aset"></i>
                  Aset
                </div>
                <div class="items col-sm-4 text-right text-muted">
                  32%
                </div>
                <!-- <div class="items col-sm-8">
                  <i class="fe fe-circle tenaga_kerja"></i>
                  Tenaga Kerja
                </div> -->
                <!-- <div class="items col-sm-4 text-right text-muted">
                  12%
                </div> -->
              </div>
            </div>
          </div>
          <div class="desc mt-5">
            <h4>Keterangan <i class="fe fe-help-circle"></i></h4>
            <div class="desc-detail text-muted">
              <ol style="margin-left:-25px">
                <li class="p-1"><strong>Aset</strong> tidak termasuk tanah dan bangunan</li>
                <li class="p-1">Lorem, ipsum dolor sit amet consectetur adipisicing elit.</li>
                <li class="p-1">Impedit quaerat, minus ex obcaecati laudantium, beatae et nulla cupiditate odit distinctio.</li>
                <li class="p-1">Minus ex obcaecati laudantium, beatae et nulla cupiditate odit distinctio.</li>
              </ol>
            </div>
          </div>
        </b-card>
      </b-col>

      <b-modal
        v-model="showInformation"
        hide-footer
        hide-header
        size="lg"
        centered
      >
        <div class="slider-classification">
          <carousel
            v-if="classifications"
            :autoplay="carouselSettings.autoplay"
            :loop="carouselSettings.loop"
            :nav="carouselSettings.nav"
            :nav-text="['','']"
            :dots="carouselSettings.dots"
            :responsive-class="true"
            :responsive="carouselSettings.responsive"
          >
            <template v-for="(klasifikasi, key) in classifications">
              <b-card :key="key" no-body class="card-classification mb-0">
                <div :class="`m-0 inner image classification-${klasifikasi.code}`">
                  <!-- <div :class="`m-0 inner ${klasifikasi.data.class} ${klasifikasi.data.is_locked ? 'locked' : ''} image`"> -->
                  <div class="logo">
                    <div class="image"></div>
                  </div>
                  <div :class="`image-classification`"></div>
                  <!-- <div :class="`image-classification ${klasifikasi.data.class}`"></div> -->
                  <h2 class="text-left">{{ klasifikasi.nama }}</h2>
                  <div class="pt-2">
                    <h5 class="mb-1 font-weight-normal">Wirausaha Pemula <i class="fe fe-check-circle"></i></h5>
                  </div>
                  <div class="pt-2">
                    <h5 class="mb-1 font-weight-normal">Memiliki Usaha <i class="fe fe-check-circle"></i></h5>
                  </div>
                </div>
              </b-card>
            </template>
          </carousel>
        </div>
      </b-modal>
    </b-row>
  </div>
</template>

<script>
import carousel from 'vue-owl-carousel'
import ProfilUsaha from '../../../components/ProfilUsaha'

export default {
  name: 'Klasifikasi',
  components: {
    carousel,
    ProfilUsaha,
 },
  data() {
    return {
      showInformation: false,
      slide: 0,
      sliding: null,

      loading: false,
      data: null,
      carouselSettings: {
        autoplay: false,
        loop:false,
        nav:false,
        dots:false,
        responsive : {
          0:{
            items:1,
            nav:true
          },
          600:{
            items:1,
            nav:true
          },
          1000:{
            items:1,
            nav:true
          }
        }
      },
      classification: {},
      classifications: [],
      historyIndikators: [],
      fields: [
        {
          key: 'jenis_indikator',
          label: 'Nama',
          sortable: true
        },
        {
          key: 'nilai',
          label: 'Jumlah/Nominal',
          sortable: false
        },
        {
          key: 'created_at',
          label: 'Tanggal',
          class: 'text-center',
          sortable: true
        }
      ],
      maxProgress: 100
    }
  },
  computed: {
    pesertaId() {
      return this.$app.user.profil.slug_path
    },
  },
  created() {
    this.loadIndikatorHistory()
    this.getClasification()
    this.getAllClasifications()
  },
  methods: {
    onSlideStart(slide) {
      this.sliding = true
    },
    onSlideEnd(slide) {
      this.sliding = false
    },
    async getClasification() {
      let apiUrl = this.$app.route('admin.peserta-klasifikasi.klasifikasi', {
        peserta: this.pesertaId,
      })
      this.loading = true

      let { data } = await this.$http.get(apiUrl)

      this.classification = data
      this.loading = false
    },
    async getAllClasifications() {
      let apiUrl = this.$app.route('admin.peserta-klasifikasi.all')
      this.loading = true

      let { data } = await this.$http.get(apiUrl)

      this.classifications = data
      this.loading = false
    },
    async loadIndikatorHistory() {
      let apiUrl = this.$app.route('admin.peserta-indikator.getData', {
        id_: this.$app.user.profil.id,
        is_pkt: true
      })
      this.loading = true

      let { data } = await this.$http.get(apiUrl)

      this.historyIndikators = data.indikator
      this.loading = false
    },
  }
}
</script>

<style lang="scss">
  @import '@sass/backend/_variables.scss';

.beranda {
  #info-umum {
    // background-color: rgba($color: #fff, $alpha: .2) !important;
    .tabs {
      .nav-tabs {
        border-bottom: none;
        // background-color: rgba(#E9EDF2, .5);
        padding: 0 5px;
        border-radius: $radius;
        transition: all .3s ease-in;

        .nav-link {
          color: rgb(73, 80, 87);
          transition: all .3s ease-in;
          border-radius: $radius;
          margin: 10px 5px;
          font-weight: 500;

          &:hover {
            border-color: transparent;
            color: $brand-color;
            background-color: $white;
            box-shadow: $box-shadow-hover-sm;
          }
          &.active {
            color: $brand-color;
            border-color: $white;
            box-shadow: $box-shadow-smooth-sm;
          }
        }
      }
      .tab-content {
        border: none;
        border-radius: $radius;
      }
    }
  }
}

.classification {
  .details {
    .transaction {
      tr {
        transition: all .2s ease-in;

        &:hover {
          transform: scale(.99);
          border-radius: 1rem !important;
          box-shadow: $box-shadow-hover-lg;
          cursor: pointer;
        }
      }
      .item {
        margin-top: 5px;
        padding: 5px;
        text-align: left;

        td {
          vertical-align: middle;
          border-top: none;
          padding: 20px;
        }

        .icon {
          i {
            font-size: 16px;
            padding: 10px;
            border-radius: 10px;
            color: #fff;

            &.omset {
              background: rgba($color: #e95a2f, $alpha: .7);
            }
            &.aset {
              background: rgba($color: #47aaf2, $alpha: .7);
            }
            &.tenaga_kerja {
              background: rgba($color: #21c012, $alpha: .7);
            }
          }
        }
        .name {
          font-weight: bold;
        }
        .nominal {
          font-weight: bold;
          text-align: right;
        }
        .date {
          color: #a4a6a9;
          text-align: right;
        }
      }
    }
  }
  .statistik {
    height: 710px;
    .progress {
      background-color: #e9ecef;
      border-radius: 10px;
      box-shadow: $box-shadow-lg;
    }
    .st-progress {
      margin-top: 20px;
      .st-progress-details {
        margin-top: 5px;

        .items {
          padding: 10px;

          i {
            font-weight: bolder;
            padding-right: 10px;

            &.omset {
              color: #e95a2f;
            }
            &.aset {
              color: #45aaf2;
            }
            &.tenaga_kerja {
              color: #21c012;
            }
          }
        }
      }
    }
  }
}

.card-classification {
  background-color: transparent;
  box-shadow: none;

  &:hover {
    cursor: pointer;
  }

  .inner {
    box-shadow: $box-shadow-lg;
    border-radius: .5rem;
    padding: 35px;
    color: #fff;
    height: 180px;
    transition: all .2s ease-in;

    &:hover {
      transform: scale(.99);
      box-shadow: $box-shadow-hover-lg;
    }

    &.image {
      position: relative;
      z-index:1;
      overflow:hidden; /*if you want to crop the image*/

      &::before{
        content:url("/assets/jakpreneur/bg-flow.png");
        z-index:-1;
        position:absolute;
        left:15px;
        top:5px;
        opacity:0.3;
      }

      .logo {
        background: #fff;
        width: 70px;
        height: 70px;
        float: right;
        bottom: 0;
        border-radius: 10px;
        box-shadow: $box-shadow-md;

        .image {
          background: url("/assets/jakpreneur/logo-jakpreneur-box.png");
          background-size: 70px;
          width: 70px;
          height: 70px;
        }
      }
    }

    $colors: (
      "classification-1": #36D1DC,
      "classification-2": #00b09b,
      "classification-3": #f7b733,
      "classification-4": #777E87,
    );
    @each $order, $color in $colors {
      &.#{$order} {
        background-color: $color;
      }
    }
  }


  $images: (
    "image-1": 'revenue1.svg',
    "image-2": 'revenue2.svg',
    "image-3": 'revenue3.svg'
  );

  .image-classification {
    @each $order, $image in $images {
      &.#{$order} {
        position: relative;
        z-index:1;

        &::before{
          content:url("/assets/jakpreneur/illustration/#{$image}");
          z-index:-1;
          position:absolute;
          right:15px;
          top:-30px;
          transform: scale(.6);
        }
      }
    }
  }
}

.slider-classification {
  .owl-stage {
    min-width: 10317px;
  }
  .owl-theme {
    padding: 10px;
    &:hover {
      .owl-nav {
        .owl-prev, .owl-next {
          opacity: 1 !important;
        }
      }
    }
    .owl-dots {
      position: absolute;
      left: 21%;
      bottom: 8px;

      .owl-dot {
        span {
          border-radius: .1rem;
          width: 20px;
          height: 4px;
          margin: 4px 5px;
          background: rgba(255, 255, 255, .6);
        }
        &.active {
          span {
            background: rgba(255, 255, 255, 1);
          }
        }
      }
    }

    .owl-stage {
      .owl-item {
        border-radius: .5rem;
        overflow: hidden;
      }
    }

    .owl-nav {
      .owl-prev, .owl-next {
        &:hover {
          background-color: rgba(255, 255, 255, 1) !important;
        }
        width: 35px;
        height: 35px;
        position: absolute;
        top: 50%;
        transform: translateY(-50%);
        display: block !important;
        border-radius: 50%;
        color:#343a40 !important;
        opacity: 0;
        transition: all 0.25s ease 0s;
        box-shadow: rgba(49, 53, 59, 0.12) 0px 1px 6px 0px;
        padding: 0px !important;
        background-color: rgba(255, 255, 255, .8);
        background-image: url('/assets/jakpreneur/chevron-up.svg') !important;
        background-repeat: no-repeat !important;
        background-position: center center !important;
        background-size: 40px !important;
      }
      .owl-prev {
        left: -20px;
        transform: translateY(-50%) rotate(-90deg);
      }
      .owl-next {
        right: -20px;
        transform: translateY(-50%) rotate(90deg);
      }
      .owl-prev i, .owl-next i {transform : scale(2,5); color: #ccc;}
    }
  }

  @media (max-width: 479px) {
    .slider-classification {
      min-height: unset !important;
    }
  }
  @media screen and (max-width: 990px) {
    .owl-theme {
      .owl-nav {
        position: absolute;
        top: 35%;
        display: none;
      }
      .owl-dots {
        top: 87%;
        left: 50%;
        transform: translate(-50%, -50%);
      }
    }
  }
}
</style>
