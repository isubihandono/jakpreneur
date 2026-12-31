<template>
  <div>
    <b-modal
      size="lg"
      id="modal-banner"
      hide-footer
      hide-header
      no-enforce-focus
      centered
      v-model="hasBanner"
    >
      <!-- <div v-if="typeModal == 1"> -->
      <div>
        <b-carousel
          id="carousel-banner"
          style="text-shadow: 0px 0px 2px #000"
          fade
          :indicators="moreThanOne"
          :controls="moreThanOne"
          :interval="3000"
        >
          <template v-for="(announc, key) in announcements">
            <b-carousel-slide
              :img-src="announc.original_image"
              :key="key"
            >
            </b-carousel-slide>
          </template>
        </b-carousel>
      </div>
      <!-- <div id="modal-type2" v-else>
        <template v-for="(announc, key) in announcements">
          <section class="section-popup-acara" :key="key">
            <div class="deskripsi-popup-acara">
              <span class="p-2">
                {{ announc.description }}
              </span>
            </div>
            <div class="maskot-female-half"></div>
          </section>
        </template>
      </div> -->
    </b-modal>
  </div>
</template>

<script>
export default {
  name: 'Pengumuman',
  props: ['announcementCode', 'typeModal'],
  data() {
    return {
      loading: false,
      resourceRoute: 'banner', //admin.banner.show
      announcements: [],
      announcement: {
        name: null,
        src: null,
        description: null,
        status: false
      },
      hasBanner: false,
      moreThanOne: false
    }
  },
  created() {
    this.getPengumuman()
  },
  methods: {
    async getPengumuman() {
      let { data } = await this.$http.get(
        this.$app.route(`api.${this.resourceRoute}.index`, {banner:this.announcementCode})
      )

      if(data.status === 'success') {
        this.announcements = data.data
      }

      this.hasBanner = !_.isEmpty(data.data)
      this.moreThanOne = _.size(data.data) > 1 ? true : false
    }
  }
}
</script>

<style lang="scss">
  #modal-banner {
    // #carousel-banner {
    //   .carousel-caption {
    //     text-shadow: none;
    //     width: 100%;
    //     height: 25%;
    //     background: rgba($color: rgb(244, 106, 70), $alpha: .26);
    //     bottom: -27px;
    //     display: flex;
    //     justify-content: center;
    //     align-items: flex-end;
    //     p, h3 {
    //       color: #fff;
    //       font-size: 17px;
    //       // text-shadow: #000;
    //       align-self: flex-end;
    //       padding-bottom: 30px;
    //     }
    //   }
    // }

    #modal-type2 {
      .section-popup-acara {
        background-image: url('/assets/jakpreneur/bg-round.png');
        background-size: contain;
        background-repeat: no-repeat;
        padding-bottom: 0 !important;
        border-radius: 1rem;
      }
      .maskot-female-half {
        background-image: url('/assets/jakpreneur/maskot-female-half.png');
        background-size: contain;
        background-repeat: no-repeat;
        min-height: 225px;
        background-position: left bottom;
        overflow: hidden;
      }
      .deskripsi-popup-acara {
        color: #000;
        border: 3px solid #8cc052;
        background: #fff;
        font-weight: 600;
        border-radius: 1.5rem;
        padding: 5px;
        position: absolute;
        font-size: 1.1rem;
        margin: 7rem 2rem 0 12rem;
        display: flex;
        flex-direction: column;
        min-height: 100px;
      }

      .deskripsi-popup-acara:before {
        content: '';
        width: 0px;
        height: 0px;
        position: absolute;
        border-left: 10px solid transparent;
        border-right: 10px solid #8cc052;
        border-top: 10px solid transparent;
        border-bottom: 10px solid transparent;
        left: -23px;
        top: 40%;
      }

      .deskripsi-popup-acara:after {
        content: '';
        width: 0px;
        height: 0px;
        position: absolute;
        border-left: 10px solid transparent;
        border-right: 10px solid #fff;
        border-top: 10px solid transparent;
        border-bottom: 10px solid transparent;
        left: -17px;
        top: 40%;
      }
    }
  }
  .carousel-inner {
    .carousel-item {
      min-height: 400px !important;
    }
  }
</style>
