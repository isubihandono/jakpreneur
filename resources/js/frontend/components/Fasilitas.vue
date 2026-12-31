<template>
  <section class="width-max d-flex justify-content-center section-fullwidth no-padding">
    <div class="text-center flow-jakpreneur mt-2 pt-2">
      <div class="container">
        <h1 class="mb-1 mt-2 text-orange">Program Jakpreneur</h1>
        <div class="flow-desc mt-4 mb-4">
          <div style="font-size:1.2rem;" class="text-muted">
            Melalui <span class="jakpreneur-color font-weight-bold">Jakpreneur</span>, berbagai program fasilitasi yang disediakan oleh Pemerintah Provinsi DKI Jakarta dapat diakses oleh para peserta Jakpreneur untuk lebih mudah dalam mengembangkan usahanya. Sehingga, setiap orang dapat memiliki keterampilan dan kemandirian berwirausaha serta berkesempatan untuk meraih kesuksesannya.
          </div>
        </div>
      </div>

      <div class="bg-flow bg-left"></div>
      <div class="bg-flow bg-right"></div>

      <div :style="`${!isMobile ? 'padding-left:5rem;padding-right:5rem;' : ''}`">
        <b-row class="flow-tahapan-container">
          <template v-for="(flow, key) in flows">
            <b-col cols="6" lg="2" md="4" class="flow-tahapan" :key="key">
              <div class="flow-tahapan-wrapper" @click="onClickFasilitas(flow)">
                <div class="flow-tahapan-wrapper--icon">
                  <b-img fluid :src="flow.icon"></b-img>
                </div>
                <!-- <div class="flow-tahapan-wrapper--name">{{ flow.name }}
                </div> -->
                <router-link @click.native="clickMenu" :to="flow.link" class="flow-tahapan-wrapper--name">{{ flow.name }}</router-link>
                <div class="flow-tahapan-wrapper--desc" v-html="flow.desc"></div>
                <div class="flow-tahapan-wrapper--more" @click="onClickFasilitas(flow)"><span>Selengkapnya</span> <i class="fe fe-arrow-right"></i></div> &nbsp;
              </div>
            </b-col>
          </template>
        </b-row>
      </div>
    </div>
    <b-modal
      v-model="showModal"
      @hidden="onHidden"
      title="Lihat Fasilitas"
      body-class="pt-0"
      size="md"
      hide-footer
      no-enforce-focus
      centered
    >
      <div class="flow-detail-popup" v-if="selected">
        <div class="flow-detail-popup--icon">
          <b-img :src="selected.icon"></b-img>
        </div>
        <div class="flow-detail-popup--name">{{ selected.name }}</div>
        <div class="flow-detail-popup--desc" v-html="selected.description"></div>
      </div>
    </b-modal>
  </section>
</template>

<script>
export default {
  name: 'Fasilitas',
  data() {
    return {
      showModal: false,
      selected: null,
      flows: [
        {
          icon: '/assets/pkt/fasilitas/pelatihan.png',
          name: 'Pelatihan',
          link: '#'
        },
        {
          icon: '/assets/pkt/fasilitas/pendampingan.png',
          name: 'Pendampingan',
          link: '#'
        },
        {
          icon: '/assets/pkt/fasilitas/perizinan.png',
          name: 'Perizinan',
          link: 'f/perizinan'
        },
        {
          icon: '/assets/pkt/fasilitas/pemasaran.png',
          name: 'Pemasaran',
          link: '#'
        },
        {
          icon: '/assets/pkt/fasilitas/pelaporan-keuangan.png',
          name: 'Pelaporan Keuangan',
          link: 'f/pelaporanKeuangan'
        },
        {
          icon: '/assets/pkt/fasilitas/permodalan.png',
          name: 'Permodalan',
          link: '#'
        },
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
  methods: {
    onClickFasilitas(item) {
      // return false
      return this.$router.push({name: `f${_.kebabCase(item.name)}`})
    },
    onHidden() {
      this.selected = null
    },
  }
}
</script>

<style lang="scss">
.flow-jakpreneur {
  width: 100%;
  position: relative;
  height: 100%;
  margin-bottom: 20px;
  .bg-flow {
    width: 140px;
    height: 420px;
    background-repeat: no-repeat;
    background-position-y: top;
    background-size: cover;
    position: absolute;
    top: -55px;
  }
  .flow-desc {
    font-size: 16px;
    color: #000000;
    max-width: 800px;
    margin: auto;
  }
  .bg-left {
    left: 0;
    background-image: url('/assets/jakpreneur/bg-flow.png');
    background-position-x: right;
    z-index: -9;
  }
  .bg-right {
    right: 0;
    background-image: url('/assets/jakpreneur/bg-flow.png');
    background-position-x: left;
    z-index: -9;
  }

  .flow-tahapan-container {
    justify-content: center;
    margin-top: 2rem;
    margin-bottom: 1.5rem;
    .flow-tahapan {
      .flow-tahapan-wrapper {
        padding: 1.2rem 1rem;
        position: relative;
        height: auto;
        background-color: rgba($color: #fff, $alpha: .5);
        border-radius: 1rem;
        transition: all ease-in-out .3s;

        &--icon {
          // width: 7.5rem;
          margin: auto;
          @include for-size(phone-only) {
            width: 9rem;
          }
        }
        &--name {
          font-size: 1rem;
          font-weight: 600;
          margin-top: 0;
          margin-bottom: .56rem;
          line-height: 1.25;
          transition: all ease-in-out .3s;
          @include for-size(phone-only) {
            font-size: 1.2rem;
          }
        }
        &--desc {
          font-size: .9rem;
          display: -webkit-box;
          max-width: 200px;
          -webkit-line-clamp: 3;
          -webkit-box-orient: vertical;
          overflow: hidden;
          line-height: 1.3;
        }
        &--more {
          position: absolute;
          padding: .08rem .2rem;
          margin-left: auto;
          margin-right: auto;
          left: 27%;
          right: 27%;
          font-size: .8rem;
          font-weight: 600;
          bottom: 1.35rem;
          transition: all ease .3s;
          border-radius: .8rem;
          color: rgb(244, 105, 70);
          display: flex;
          justify-content: space-between;
          align-items: center;

          @include for-size(phone-only) {
            display: none;
          }
          &:hover {
            font-weight: bolder;
          }
        }
        &:hover {
          cursor: pointer;
          .flow-tahapan-wrapper--name {
            color: rgb(244, 105, 70);
          }
          .flow-tahapan-wrapper--more {
            right: 24.5%;
          }
          @include for-size(phone-only) {
            box-shadow: 0px 20px 28px rgba(0, 0, 0, 0.09);
          }
        }
        @include for-size(phone-only) {
          box-shadow: 0px 8px 15px rgba(0, 0, 0, 0.08);
          height: 14rem;
          margin: .3rem;
          padding: 1rem;
          align-items: center;
        }
        @include for-size(tablet-portrait-up) {
          margin: 1.2rem 1rem;
        }
      }
      @include for-size(phone-only) {
        padding-left: .2rem;
        padding-right: .2rem;
        margin-bottom: .8rem;
      }
      @include for-size(tablet-portrait-up) {
        padding-left: .2rem;
        padding-right: .2rem;
      }
    }
    @include for-size(tablet-portrait-up) {
      padding: 0 1.8rem;
    }
    @include for-size(phone-only) {
      padding: 0 1.8rem;
    }
  }
}

.flow-detail-popup {
  padding: 0 1rem 1rem 1rem;
  &--icon {
    width: 14rem;
    margin: auto;
    margin-top: 0rem;
    margin-bottom: 1.4rem;
  }
  &--name {
    text-align: center;
    line-height: 1.15;
    font-size: 2rem;
    font-weight: 600;
    margin-bottom: 1.2rem;
  }
  &--desc {
    font-size: 1.1rem;
    font-weight: 400;
    margin-bottom: .4rem;
  }
}
</style>
