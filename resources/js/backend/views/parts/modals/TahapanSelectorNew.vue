<template>
  <div :class="`${!withTitle ? 'p-0' : 'p-0'} text-center`">
    <ve-loading :active="loading" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading>
    <div v-if="!isFinished">
      <h4 :class="`title-nyok ${isMobile ? 'mt-0 mb-2' : 'text-uppercase mt-5 mb-4'}`" v-if="withTitle">
        Nyok ikut program-program menarik di Jakpreneur
      </h4>
      <template v-if="!isMobile">
        <div class="row no-gutters">
          <template v-for="(tahap, index) in tahapans">
            <b-col cols="4" lg="4" md="6" sm="4" :key="index">
              <div class="group-tahapan m-2 mt-4">
                <b-card
                  @click="chooseTahapan(tahap)"
                  class="mt-0"
                >
                  <div class="icon-tahapan mx-auto mt-n5 mb-3">
                    <b-img class="illustration" :src="getIllustration(tahap.urutan)" width="65"></b-img>
                  </div>
                  <div class="mt-1">
                    <h6 class="mb-1 title-tahapan">{{ tahap.nama }}</h6>
                    <div class="p-1 pl-2 pr-2 detail-tahapan" v-if="withDescription">
                      {{ tahap.description }}
                    </div>
                  </div>
                </b-card>
              </div>
            </b-col>
          </template>
        </div>
      </template>
      <template v-else>
        <div class="row no-gutters">
          <template v-for="(tahap, index) in tahapans">
            <b-col cols="4" lg="4" md="6" sm="4" :key="index">
              <div class="group-tahapan-mobile m-1">
                <b-card
                  @click="chooseTahapan(tahap)"
                  class="mt-0"
                >
                  <div :class="`d-flex flex-column justify-content-center align-items-center icon-tahapan mx-auto tahapan-${tahap.urutan}`">
                    <b-img class="illustration" :src="getIllustration(tahap.urutan)" width="70"></b-img>
                    <div class="mt-1 pl-2 pr-2">
                      <div :class="`mb-1 mt-0 title-tahapan title-${tahap.urutan}`">{{ tahap.nama | capitalize }}</div>
                    </div>
                    <span></span>
                  </div>
                </b-card>
              </div>
            </b-col>
          </template>
        </div>
      </template>
    </div>
    <div v-else class="w-75 mx-auto">
      <h4 class="mt-3 font-weight-600">Selamat, {{ $app.user.profil.nama }}</h4>
      <b-img :src="getFinishImage()" width="375"></b-img>
      <p class="h4 mt-3 font-weight-normal" style="line-height: 1.55">Anda telah menyelesaikan tahapan <span class="font-weight-bold jakpreneur-color">Jakpreneur</span> DKI Jakarta untuk kelompok sasaran <strong>{{ kelompokSasaran.kelompok_sasaran.nama }}</strong> Periode <strong>{{ kelompokSasaran.periode }}</strong>, Salam sukses selalu.</p>
    </div>
  </div>
</template>

<script>
export default {
  name: 'TahapanSelector',
  filters: {
    capitalize: function (text) {
      if (!text) return ''
      let wordsArray = text.toLowerCase().split(' ')
      let capsArray = []

      wordsArray.forEach(word => {
          capsArray.push(word[0].toUpperCase() + word.slice(1))
      });

      return capsArray.join(' ')
    }
  },
  props: {
    kelompokSasaran: {
      type: Object
    },
    pesertaTahapan: {
      type: Array,
    },
    tahapanNow: {
      type: Number
    },
    withTitle: {
      type: Boolean,
      default: true
    },
    withDescription: {
      type: Boolean,
      default: false
    },
    tahapanExcept: {
      type: Array,
      default () {
        return []
      }
    },
  },
  data() {
    return {
      loading: false,
      tahapans: [],
      disableTahapan: false,
      isFinished: false,
    }
  },
  computed: {
    currentTahapan() {
      return _.filter(this.tahapans, ['urutan', this.tahapanNow]).pop()
    },
    isMobile() {
      if(this.$mq=='tablet' || this.$mq=='mobile') {
        return true;
      }
      return false;
    }
  },
  async created() {
    await this.mappingTahapan()
  },
  methods: {
    chooseTahapan(tahapan) {
      let pks = this.kelompokSasaran.slug_path;
        if(tahapan.urutan === 2) {
          this.$router.push({name: 'peserta_pelatihan_list'})
        }
        if(tahapan.urutan === 3) {
          this.$router.push({name: 'peserta_pendampingan_list', params: {pks: pks}})
        }
        if(tahapan.urutan === 4) {
          this.$router.push({name: 'peserta_perizinan_list', params: {pks: pks}})
        }
        if(tahapan.urutan === 5) {
          this.$router.push({name: 'peserta_pemasaran_list', params: {pks: pks}})
        }
        if(tahapan.urutan === 6) {
          this.$router.push({name: 'peserta_pelaporan_list', params: {pks: pks}})
        }
        if(tahapan.urutan === 7) {
          this.$router.push({name: 'peserta_pemodalan_list', params: {pks: pks}})
        }
    },
    checkStatus(active) {
      if(active === true) {
        return 'on-progress'
      }
      else if(active === false) {
        return 'finish'
      }
      else {
        return 'available'
      }
    },
    variantColor(tahapan) {
      if(tahapan == this.tahapanNow) return 'outline-secondary'
      return 'jakpreneur'
    },
    getFinishImage() {
      return `/assets/jakpreneur/winner.svg`
    },
    getIllustration(tahapan) {
      return `/assets/jakpreneur/tahapan/${tahapan}.svg`
    },
    mappingTahapan() {
      let mapTahapanPeserta = _.map(this.pesertaTahapan, function(f){
        return {
          id: f.id,
          nama: f.label,
          urutan: f.urutan,
          active: f.urutan != 2 ? f.active : null,
          selesai: f.selesai,
        }
      })
      let mapTahapanAll = _.map(this.$app.tahapan_pkt, function(hh){
        let urutan = hh.urutan
        let description = ''
        if(urutan == 2) {
          description = 'Ikut pelatihan. Buat kamu yang ingin menambah/melatih skill.'
        }
        if(urutan == 3) {
          description = 'Buat kamu yang butuh pendampingan dengan para ahlinya silahkan mengikuti pendampingan yang tersedia.'
        }
        if(urutan == 4) {
          description = 'Butuh Perizinan? Silahkan ajukan disini!'
        }
        if(urutan == 5) {
          description = 'Bingung memasarkan produk kamu? Yuk pasarkan produk kamu disini.'
        }
        if(urutan == 6) {
          description = 'Butuh info terkait dengan Pelaporan Keuangan? Yuk, langsung disini.'
        }
        if(urutan == 7) {
          description = 'Butuh modal? Yuk, ajukan modal disini sekarang juga'
        }

        return {
          id: hh.id,
          nama: hh.nama,
          urutan: hh.urutan,
          active: null,
          selesai: null,
          description: description,
          slug_path: hh.slug_path,
        }
      })

      var merged = _.merge(_.keyBy(mapTahapanAll, 'id'), _.keyBy(mapTahapanPeserta, 'id'));
      if(!_.isEmpty(this.tahapanExcept)){
        this.tahapans = _.omit(merged, this.tahapanExcept);
      }
      else {
        this.tahapans = _.values(merged);
      }

      let active = _.reject(this.tahapans, ['active', false])
      if(this.tahapans.length == 7 && active.length == 0 ) {
        this.isFinished = true
      }
    }
  },
}
</script>

<style lang="scss">
  @import '@sass/backend/_variables.scss';
  @import '@sass/backend/_breakpoint.scss';

  $o-color: rgb(244, 106, 70);
  .title-nyok {
    font-weight: 600;
    @include for-size(phone-only) {
      font-size: 1.15rem;
    }
  }
  .group-tahapan {
    .card {
      margin-top: 1.2rem;
      margin-bottom: 15px;
      box-shadow: $box-shadow-hover-lg;
      transition: all .3s ease;
      transform: scale(1);
      color: $o-color;
      background: #45aaf2;
      height: 150px;
      @include for-size(phone-only) {
        height: 100px;
      }

      .card-body {
        padding: .8rem;
      }

      &:hover {
        cursor: pointer;
        transform: scale(.98);
        box-shadow: $box-shadow-hover-sm;

        .icon-tahapan {
          transform: scale(.93);
          margin-top: -30px !important;
        }
      }

      &.disabled {
        cursor: not-allowed;
        filter: grayscale(1)
      }

      .title-tahapan {
        color: var(--white);
        @include for-size(phone-only) {
          font-size: .6rem;
        }
      }

      .detail-tahapan {
        color: var(--white);
        font-size: .7rem;
        line-height: 1.5;

        @include for-size(phone-only) {
          display: none;
        }
      }

      .icon-tahapan {
        transition: all .3s ease;
        width: 80px;
        height: 60px;
        padding: 3px;
        border-radius: 10px;
        background: #fff;
        border: 1px solid #45aaf2;
        box-shadow: $box-shadow-hover-lg;
      }
    }
  }

  .group-tahapan-mobile {
    .card {
      margin-top: 1.2rem;
      margin-bottom: 5px;
      // box-shadow: $box-shadow-hover-lg;
      box-shadow: none;
      transition: all .3s ease;
      transform: scale(1);
      color: $o-color;

      .card-body {
        padding: 0;
      }

      &.disabled {
        cursor: not-allowed;
        filter: grayscale(1)
      }

      .title-tahapan {
        color: #fff;
        // color: #645b82;
        font-weight: 500;
        @include for-size(phone-only) {
          font-size: .6rem;
          line-height: 1.2;
        }

        // $colors: (
        //   "title-2": rgba(238, 115, 66, 1),
        //   "title-3": rgba(201, 212, 255, 1),
        //   "title-4": rgba(104, 225, 253, 1),
        //   "title-5": rgba(255, 211, 72, 1),
        //   "title-6": rgba(13, 210, 128, 1),
        //   "title-7": rgba(169, 210, 160, 1),
        // );
        // @each $order, $color in $colors {
        //   &.#{$order} {
        //     color: $color;
        //   }
        // }
      }

      .detail-tahapan {
        color: var(--white);
        font-size: .7rem;
        line-height: 1.5;

        @include for-size(phone-only) {
          display: none;
        }
      }

      .icon-tahapan {
        margin-top: 1rem;
        margin-bottom: .66rem;
        transition: all .3s ease;
        width: 98%;
        height: 68px;
        padding: 3px;
        border-radius: 10px;
        background: #fff;
        box-shadow: 0px 0px 15px -5px rgba(151,163,184, .5);

        .illustration {
          margin-top: -1.9rem;
          margin-bottom: 5px;
        }

        $colors: (
          "tahapan-2": #EE7342,
          "tahapan-3": #7C89C1,
          "tahapan-4": #324F67,
          "tahapan-5": #FEBF01,
          "tahapan-6": #68E1FD,
          "tahapan-7": #308A74,
        );
        @each $order, $color in $colors {
          &.#{$order} {
            background-color: $color;
          }
        }

        &::after {
          content: '';
          width: 85px;
          height: 85px;
          background: rgba($color: #ffffff, $alpha: .2);
          border-radius: 50%;
          position: absolute;
          margin-right: -2rem;
          margin-bottom: -3.2rem;
          right: 0;
        }
        &::before {
          content: '';
          width: 70px;
          height: 70px;
          background: rgba($color: #ffffff, $alpha: .2);
          border-radius: 50%;
          position: absolute;
          margin-right: -2rem;
          margin-bottom: -3rem;
          right: 0;
        }

        span {
          &::before {
            content: '';
            width: 6px;
            height: 6px;
            background: rgba($color: #ffffff, $alpha: .8);
            border-radius: 50%;
            position: absolute;
            left: 8px;
            top: 23px;
          }
          &::after {
            content: '';
            width: 6px;
            height: 6px;
            background: rgba($color: #ffffff, $alpha: .4);
            border-radius: 50%;
            position: absolute;
            left: 8px;
            top: 26.5px;
          }
        }
      }
    }
  }

  .btn-confirm-cust, .btn-cancel-cust {
    border-style: solid !important;
    border-width: 1px !important;
    border-top-color: rgb(70, 127, 207) !important;
    border-bottom-color: rgb(70, 127, 207) !important;
    border-left-color: rgb(70, 127, 207) !important;
    border-right-color: rgb(70, 127, 207) !important;
    font-size: 1rem !important;
    margin-bottom: 15px !important;
    transition: all .2s ease;
  }
  .btn-confirm-cust {
    transition: all .2s ease;
    color: #f46a46 !important;
    border-top-color: #f46a46 !important;
    border-bottom-color: #f46a46 !important;
    border-left-color: #f46a46 !important;
    border-right-color: #f46a46 !important;
  }
  .btn-confirm-cust:hover {
    background: #f46a46 !important;
    color: #ffffff !important
  }
</style>
