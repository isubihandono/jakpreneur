<template>
  <section class="width-max d-flex flex-column justify-content-center section-fullwidth no-padding mb-3">
    <div class="text-center flow-jakpreneur mt-0 pt-2 mb-0">
      <div class="container">
        <h1 class="mb-1 mt-2 text-orange">Event Jakpreneur</h1>
        <div class="flow-desc mt-4 mb-4">
          <div style="font-size:1.2rem;" class="text-muted">
            Berikut merupakan kalender mengenai acara-acara yang diselenggarakan oleh <span class="jakpreneur-color font-weight-bold">Jakpreneur</span>. Ayo Sobat, daftar <span class="jakpreneur-color font-weight-bold">Jakpreneur</span> sekarang juga dan nikmati berbagai fasilitas pemasaran produk melalui acara Jakpreneur secara gratis, lho!
          </div>
        </div>
      </div>
    </div>
    <div :class="`event-jakpreneur ${!isMobile ? 'px-5 mx-5' : 'px-3'}`">
      <div class="container">
        <b-row>
          <b-col cols="12" lg="6">
            <div :class="`event-calendar ${isMobile ? 'mb-4' : ''}`">
              <div class="toolbar d-flex align-items-center justify-content-between mb-4">
                <div style="padding:.5rem .8rem;color:#000;background:#000;border-radius:.7rem;">
                  <h4 class="fs-xl mb-0 fw-500 text-white">
                    <i class="fe fe-calendar mr-0"></i>
                    {{ title.split(' ').shift() }}
                    <span class="fw-300"
                    >{{ title.split(' ').pop() }}</span
                    >
                  </h4>
                </div>
                <div class="grup">
                  <b-button
                    variant="success"
                    size="xs"
                    class="mb-0"
                    @click="jumpTo('prev')"
                    data-toggle="tooltip"
                    data-placement="top"
                    v-b-tooltip.hover.top="'Bulan Sebelumnya'"
                  >
                    <i class="fe fe-chevron-left"></i>
                  </b-button>
                  <b-button
                    variant="info"
                    size="xs"
                    class="mb-0"
                    data-toggle="tooltip"
                    data-placement="top"
                    v-b-tooltip.hover.top="'Hari Ini'"
                    @click="jumpTo('today')"
                    :disabled="disabledCurrent"
                  >
                    <i class="fe fe-calendar mr-0"></i>
                  </b-button>
                  <b-button
                    variant="success"
                    size="xs"
                    class="mb-0"
                    data-toggle="tooltip"
                    data-placement="top"
                    v-b-tooltip.hover.top="'Bulan Berikutnya'"
                    @click="jumpTo('next')"
                  >
                    <i class="fe fe-chevron-right"></i>
                  </b-button>
                </div>
              </div>
              <full-calendar
                :options="calendarOptions"
                ref="fullCalendar"
              ></full-calendar>
            </div>
          </b-col>
          <b-col cols="12" lg="6">
            <!-- <b-carousel
              id="carousel-event-image"
              class="main"
              v-model="slide"
              :interval="8000"
              :controls="false"
              indicators
              background="#202124"
              style="text-shadow: 1px 1px 2px #333;"
              @sliding-start="onSlideStart"
              @sliding-end="onSlideEnd"
            >
              <b-carousel-slide
                v-for="(data, index) in upcomingEvents.main"
                :key="index"
                :img-src="data.image"
              ></b-carousel-slide>
            </b-carousel> -->
            <h3 class="mb-1 mt-2 text-orange">DAFTAR ACARA</h3>
            <ul class="cards1">
              <template v-for="(sub, key) in upcomingEvents.sub">
                <b-col cols="6" lg="6" class="px-2" :key="key">
                  <!-- <li cols="6" lg="6" class="cards__item" :key="key"> -->
                  <div class="card1">
                    <b-img style="height: 215px"
                           class="card__image1"
                           fluid :src="sub.image"
                           @click="
                             $router.push({
                               name: 'acaraShow',
                               params: { id: sub.slug_path },
                             })
                           "
                    >
                    </b-img>

                    <!-- <div class="card__content1"> -->
                  <!-- <div class="card__title1"><span>{{ sub.nama_event }}</span></div> -->
                  <!-- <p class="card__text"><span>{{ sub.deskripsi_event }}</span></p> -->
                  <!-- <button class="btn btn--block1 card__btn1">Klik</button> -->
                    <!-- </div> -->
                  </div>

                </b-col>
              </template>
            </ul>
            <br>

            <h3 class="mb-1 mt-2 text-orange">DAFTAR PELATIHAN </h3>
            <ul class="cards1">
              <template v-for="(sub, key) in upcomingPelatihans">
                <b-col cols="6" lg="6" class="px-2" :key="key">
                  <div class="card1">
                    <b-img style="height: 215px"
                           class="card__image1"
                           fluid :src="sub.image"
                           @click="
                             $router.push({
                               name: 'pelatihanDetail',
                               params: { id: sub.slug_path },
                             })
                           "
                    >
                    </b-img>
                  </div>
                </b-col>
              </template>
            </ul>
          </b-col>

          <b-col cols="12">
            <div v-if="hasEvent && event.title" class="text-center h3 mb-2 mt-4">Event Pada Tanggal, {{ event.title }}</div>
            <b-row class="event-home-list">
              <template v-for="(evt, key) in events">
                <b-col cols="6" lg="3" class="item ripple" :key="key" @click="clickEvent(evt.slug_path)">
                  <div class="event-wrapper" :style="`background-image:url('${evt.image}');${style}`">
                    <div class="status">
                      <div :class="`status-badge ${evt.status}`">
                        {{ evt.status == 'running' ? 'Sedang Berjalan' : 'Selesai' }}
                      </div>
                    </div>
                    <div class="details mt-auto">
                      <div class="title">{{ evt.title }}</div>
                      <div class="date text-secondary"><i class="fe fe-calendar mr-1"></i>{{ evt.date }}</div>
                      <div class="description" v-html="evt.description"></div>
                    </div>
                  </div>
                </b-col>
              </template>
            </b-row>
          </b-col>
        </b-row>
      </div>
    </div>
  </section>
</template>

<script>
import FullCalendar from '@fullcalendar/vue'
import dayGridPlugin from '@fullcalendar/daygrid'
import interactionPlugin from '@fullcalendar/interaction'
import moment from 'moment'

export default {
  name: 'EventJakpreneur',
  components: {
    FullCalendar // make the <FullCalendar> tag available
  },
  data() {
    let vm = this
    return {
      title: '',
      thbl: moment(this.$app.current_date).format('YYYYMM'),
      event: {
        title: null,
        selected: []
      },
      context: null,
      $fullCalendar: null,
      disabledCurrent: false,
      calendarOptions: {
        locales: 'id',
        aspectRatio: 1,
        locale: 'id',
        contentHeight: 'auto',
        plugins: [ dayGridPlugin, interactionPlugin ],
        initialView: 'dayGridMonth',
        events: {
          pelatihan : null,
          event : null
        },
        eventClick: function(info) {
          vm.clickDate(info.event.start)
        },
        dateClick: function({date}) {
          vm.clickDate(date)
        }
      },
      style: 'background-size:cover; background-repeat:no-repeat; background-position:center center;',
      loading: false,
      loadingUpcoming: false,
      events: [],
      upcomingEvents: {
        main: null,
        sub: null
      },
      upcomingPelatihans : [],
      slide: 0,
    }
  },
  computed: {
    isMobile() {
      if(this.$mq=='tablet' || this.$mq=='mobile') {
        return true;
      }
      return false;
    },
    hasEvent() {
      return !_.isEmpty(this.events)
    }
  },
  watch: {
    context: {
      deep: true,
      handler: function (n, o) {
        if (n && n != o) {
          this.thbl = moment(n).format('YYYYMM')
          this.fetchEvents()
        }
      },
    },
  },
  mounted() {
    let calendarApi = this.$refs.fullCalendar.getApi()
    this.$fullCalendar = calendarApi
    this.setTitle()
  },
  beforeDestroy() {
    if (this.$fullCalendar) this.$fullCalendar.destroy()
  },
  created() {
    this.upcomingEvent(),
    this.upcomingPelatihan()
  },
  methods: {
    jumpTo(section = 'next') {
      let vm = this
      if (section === 'today')
        vm.$root.$emit('bv::hide::tooltip', 'current-month')

      vm.disabledCurrent = section === 'today'
      vm.$fullCalendar[section]()
      vm.setTitle()
    },
    setTitle: _.debounce(function () {
      this.title = this.$fullCalendar
        ? this.$fullCalendar.currentData.viewTitle
        : ''
      this.context = this.$fullCalendar
        ? moment(this.$fullCalendar.currentData.currentDate).format(
            'YYYY-MM-DD'
          )
        : null
    }, 500),


    async fetchEvents(){
      this.loading = true
      let vm = this
      let { data } = await this.$http
      .get(this.$app.route('api.acara.fe_by_month', {thbl:this.thbl}))
      .finally(() => {
        vm.loading = false
      })
      this.calendarOptions.events = data.data
    },

    async upcomingEvent(){
      this.loadingUpcoming = true
      let vm = this
      let { data } = await this.$http
      .get(this.$app.route('api.acara.upcoming'))
      .finally(() => {
        vm.loadingUpcoming = false
      })
      this.upcomingEvents.main = [data[0]]
      this.upcomingEvents.sub = data
    },

    async upcomingPelatihan() {
      this.loading = true
      let apiURL = this.$app.route('api.acara.upcoming-pelatihan')
      let { data } = await this.$http.get(apiURL)
      .finally(() => (
        this.loading = false
      ))
      this.upcomingPelatihans = data
    },

    btnShowDetail(slug_path){
      alert('ini slug', slug_path)
    },

    clickDate(date) {
      moment.locale('id')
      let mDate = moment(date)
      let fDate = mDate.format('YYYY-MM-DD')
      this.event.title = mDate.format('D MMMM YYYY')
      let find = _.find(this.calendarOptions.events, {start: fDate})
      this.events = find?.children
    },
    clickEvent(slug) {
      setTimeout(() => {
        this.$router.push({name: 'acaraShow', params: {id: slug}})
      }, 300);
      setTimeout(() => {
        this.$router.push({name: 'PelatihanDetail', params: {id: slug}})
      }, 300);
    },


    onSlideStart(slide) {
      this.sliding = true
    },
    onSlideEnd(slide) {
      this.sliding = false
    },
  }
}
</script>

<style lang="scss">
:root {
  --approved: #1dc9b7;
  --rejected: #fd3995;
  --process: #ffc241;
  --active: #886ab5;
  --today: #868e96;
}
.event-jakpreneur {
  .container {
    width: 90%;
  }

  .event-home-list {
    padding: .75rem;
    .item {
      padding: .4rem;
      .event-wrapper {
        height: 255px;
        background: #fff;
        border-radius: 10px;
        box-shadow: rgba(0, 0, 0, 0.1) 0px 1px 6px 0px;
        position:relative;
        display: flex;
        flex-direction: column;
        .status {
          .status-badge {
            background: #fff;
            &.running {
              background: #543ced;
              color: #fff;
            }
            &.done {
              background: #55d045;
              color: #fff;
            }
            font-size: .7rem;
            font-weight: 600;
            padding: .4rem;
            margin: .8rem;
            display: inline-block;
            border-radius: 8px;
            line-height: 1.2;
          }
        }

        .vueconf {
  background-color: #00a65a !important;
}

        .details {
          padding: .9rem;
          background: #fff;
          border-radius: 8px;
          margin: 1rem;
          min-height: 60%;
          box-shadow: rgba(0, 0, 0, 0.1) 0px 1px 6px 0px;
          .title {
            font-size: 1rem;
            font-weight: 600;
            line-height: 1.3;
            color: #252525;
            height: .74rem*1.3*4; /* Fallback for non-webkit */
            display: -webkit-box;
            -webkit-line-clamp: 4;
            -webkit-box-orient: vertical;
            overflow: hidden;
          }

          .date {
            margin-top: .4rem;
            margin-bottom: .3rem;
            font-size: .85rem;
          }

          $font-size: .75rem;
          $line-height: 1.5;
          $lines-to-show: 5;
          .description {
            line-height: $line-height;
            height: $font-size*$line-height*$lines-to-show; /* Fallback for non-webkit */
            display: -webkit-box;
            -webkit-line-clamp: $lines-to-show;
            -webkit-box-orient: vertical;
            overflow: hidden;
            p {
              margin-bottom: 0;
              font-size: .75rem;
              line-height: $line-height;
              height: $font-size*$line-height*$lines-to-show; /* Fallback for non-webkit */
              display: -webkit-box;
              -webkit-line-clamp: $lines-to-show;
              -webkit-box-orient: vertical;
              overflow: hidden;
            }
          }
        }
      }
    }
  }
}
.event-calendar {
  border-radius: .8rem;
  padding: 1.3rem;
  box-shadow: rgba(0, 0, 0, 0.1) 0px 1px 6px 0px;
}

#carousel-event-image {
  border-radius: .8rem;
  height: 390px;
  margin-bottom: 1rem;
  .carousel-inner {
    border-radius: .8rem;
    height: 100%;
    > .carousel-item {
      height: 100%;
      border-radius: .8rem;
      >img {
        border-radius: .8rem;
        object-fit: contain;
        object-position: center;
        height: 100%;
      }
    }
  }
}

.sub {
  .sub-item {
    border-radius: .8rem;
    height: 154px;
    box-shadow: rgba(0, 0, 0, 0.1) 0px 1px 6px 0px;
    background: rgb(32, 33, 36);
    position: relative;
    overflow: hidden;
    text-align: center;
    .image-src {
      object-fit: contain;
      height: 100%;
    }
  }
}

.fc {
  margin: 0 auto;

  .fc-header-toolbar {
    &.fc-toolbar {
      display: none !important;
    }
  }

  .fc-daygrid {
    .fc-scrollgrid {
      margin-bottom: 0;
      .fc-scrollgrid-section {
        .fc-scroller-harness {
          .fc-scroller {
            .fc-col-header  {
              margin-bottom: 0;
            }
            .fc-daygrid-body {
              .fc-daygrid-day {
                transition: all ease-in .3s;
                &:hover {
                  cursor: pointer;
                  background-color: rgba(244, 106, 70, .2);
                }
              }
              .fc-scrollgrid-sync-table {
                margin-bottom: 0;
              }
            }
          }
        }
      }
    }
  }

  .fc-daygrid-day-top {
    &.has-flag::before {
      content: '\f413';
      font-family: 'nextgen-icons';
      position: absolute;
      top: 7px;
      left: 6px;
      font-size: 10px;
      height: 10px;
      width: auto;
    }

    &.has-approved::before {
      color: var(--approved);
    }

    &.has-rejected::before {
      color: var(--rejected);
    }

    &.has-process::before {
      color: var(--process);
    }

    &.has-active::before {
      color: var(--active);
    }

    &.has-today::before {
      color: var(--today);
    }
  }

  .fc-daygrid-day-number {
    cursor: pointer;
    padding-top: 1.5px;
    margin: 5px 5px -5px -5px;
    background-color: transparent;
    border: 1px solid transparent;
    border-radius: 50%;
    text-align: center;
    width: calc(1.5rem + 5px);
    height: calc(1.5rem + 5px);

    &.disabled {
      cursor: not-allowed;
      &:hover {
        transition: none;
        background-color: transparent;
        border: unset;
      }
    }

    &:hover {
      transition: background-color 0.5s ease-in-out;
      background-color: #eee;
      border: 1px solid #ccc;
    }
  }
}
.cards1 {
  display: flex;
  flex-wrap: wrap;
  list-style: none;
  margin: 0;
  padding: 0;
}

.card1 {
  background-color: white;
  border-radius: 0.25rem;
  box-shadow: 0 20px 40px -14px rgba(0,0,0,0.25);
  display: flex;
  flex-direction: column;
  overflow: hidden;
  &:hover {
    .card__image {
      filter: contrast(100%);
    }
  }
}

.card__content1 {
  display: flex;
  flex: 1 1 auto;
  flex-direction: column;
  padding: 1rem;
}
.card__image1 {
  background-position: center center;
  background-repeat: no-repeat;
  background-size: cover;
  border-top-left-radius: 0.25rem;
  border-top-right-radius: 0.25rem;
  // filter: contrast(70%);
  filter: saturate(100%);
  overflow: hidden;
  position: relative;
  transition: filter 0.5s cubic-bezier(.43,.41,.22,.91);;
  &::before {
    content: "";
	  display: block;
    padding-top: 56.25%; // 16:9 aspect ratio
  }
  @media(min-width: 40rem) {
    &::before {
      padding-top: 66.6%; // 3:2 aspect ratio
    }
  }
}


.card__image1 :hover img {
	opacity: .5;
}


.card__title1 {
  color: #696969;
  font-size: 1.25rem;
  font-weight: 300;
  letter-spacing: 2px;
  text-transform: uppercase;
}
.card__text1 {
  flex: 1 1 auto;
  font-size: 0.875rem;
  line-height: 1.5;
  margin-bottom: 1.25rem;
}



</style>

