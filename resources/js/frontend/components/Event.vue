<template>
  <section class="width-max d-flex justify-content-center section-fullwidth no-padding">
    <div class="text-center flow-jakpreneur mt-2 pt-2">
      <div class="container">
        <h1 class="mb-1 mt-2 text-orange">Event</h1>
      </div>

      <b-row class="flow-tahapan-container">
        <b-col cols="6" lg="6" md="6">
          <b-img fluid src="/assets/pkt/calendar.png"></b-img>
        </b-col>
        <b-col cols="6" lg="6" md="6">
          <b-img fluid src="/assets/pkt/event-twotor.png"></b-img>
        </b-col>
      </b-row>
      <b-row class="container mx-auto" style="gap: 1rem; margin-left: 12rem !important;">
        <b-col v-for="(event, key) in events" :key="key" cols="3" lg="3" md="3" class="d-flex justify-content-between align-items-center" style="height: 8rem; background: #D9D9D9;">
          <div class="bg-white text-center" style="height: 5rem; width: 5rem;">
            <h1>
              {{ key + 1 }}
            </h1>
          </div>
          <div>
            <h5>
              {{ event.name }}
            </h5>
          </div>
        </b-col>
      </b-row>
    </div>
  </section>
</template>

<script>
export default {
name: 'Event',
  data() {
    return {
      showModal: false,
      selected: null,
      events: [
        {
           name: 'Keterangan Acara',
        },
        {
           name: 'Keterangan Acara',
        },
        {
           name: 'Keterangan Acara',
        },
        {
           name: 'Keterangan Acara',
        },
        {
           name: 'Keterangan Acara'
        },
        {
          name: 'Keterangan Acara'
        },
        {
           name: 'Keterangan Acara'
        },
        {
           name: 'Keterangan Acara'
        },
        {
           name: 'Keterangan Acara'
        },
        {
           name: 'Keterangan Acara'
        },
        {
          name: 'Keterangan Acara'
        },
        {
          name: 'Keterangan Acara'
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
      this.showModal = !this.showModal
      this.selected = item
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

  .flow-tahapan-container {
    justify-content: center;
    margin-top: 2rem;
    margin-bottom: 3rem;
    .flow-tahapan {
      .flow-tahapan-wrapper {
        padding: 1.2rem 1rem;
        position: relative;
        height: 12rem;
        background-color: rgba($color: #fff, $alpha: .5);
        border-radius: 1rem;
        transition: all ease-in-out .3s;

        &--icon {
          // width: 7.5rem;
          margin: auto;
          @include for-size(phone-only) {
            width: 5rem;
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
            font-size: .88rem;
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
</style>
