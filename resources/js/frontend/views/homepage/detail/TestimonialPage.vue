<template>
  <div class="section-rounded pemasaran">
    <section class="pt-0">
      <div class="page-testimoni container" ref="testimonial">
        <div class="contents mt-3 mb-2">
          <div class="mt-n3 text-center">
            <h2 class="mb-0 text-uppercase">TESTIMONIAL</h2>
            <!-- <small class="text-muted mb-1">Berbagai info kegiatan jakpreneur</small> -->
          </div>
          <general-grid
            search-route="api.index.testimonial"
            value-title="nama_produk"
            value-image="image_thumbnail"
            value-description="desc"
            grid-cols="4"
            :per-page="9"
            image-height="400"
            height="480"
            :truncate="false"
            class-image="border-0 testi-image"
            class-description="text-center blck fs-md desc"
          >
            <template slot="detailFooter" slot-scope="row">
              <div class="desc-foot text-right">
                <div class="peserta h4 mb-0 fw-600 orange text-uppercase">
                  {{ row.item.nama_peserta }}
                </div>
                <div class="usaha">
                  {{ row.item.nama_usaha }}
                </div>
              </div>
            </template>
          </general-grid>
        </div>
        <testimonial-submit class="mt-5"></testimonial-submit>
      </div>
    </section>
  </div>
</template>

<script>
export default {
  name: 'TestimonialPage',
  components: {
    GeneralGrid: () =>
      import(/* webpackChunkName: "frontend-testimonial" */ '@/frontend/components/GeneralGrid'),
    TestimonialSubmit: () =>
      import(/* webpackChunkName: "frontend-testimonial" */ '@/frontend/views/homepage/detail/TestimonialSubmit'),
  },
  data() {
    return {
      testimonals: [],
      loading: false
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
  methods: {}
}
</script>

<style lang="scss">
@import '@sass/backend/_breakpoint.scss';
@import '@sass/backend/_variables.scss';

.page-testimoni {
  .testi-image {
    padding: 1rem 4rem 0 4rem;
    height: 230px !important;
  }
  .desc {
    padding: 0 1rem;
    height: 200px !important;
  }
  .desc-foot {
    position: absolute;
    right: 0;
    bottom: 0;
  }
  .blck {
    color: #1e1e1c !important;
  }
  .orange {
    color: #f46a46 !important;
  }

  &.container {
    width: 75%;
    padding-left: 3rem;
    padding-right: 3rem;
    @include for-size(phone-only) {
      // width: 100% !important;
      padding-left: 0;
      padding-right: 0;
    }
  }

  .title {
    font-weight: bold;
    color: $brand-color;
    margin-bottom: .7rem;
  }
  .sub-title {
    color: var(--dark);
  }

  .contents {
    text-align: left;
    color: rgb(68, 66, 98);

    .filter {
      .custom-select {
        width:auto;
      }
    }

    .event-content {
      &.slider {
        margin-bottom: 1rem;
        padding: 1.5rem 0;
        background: #0350B4;
        background: -webkit-linear-gradient(to left, #4AB4FE, #0350B4);
        background: linear-gradient(to left, #4AB4FE, #0350B4);
      }

      .event-wrapper {
        padding: 8px 11px;
        .event-inside {
          height: 275px;
          &--slider {
            height: unset;
          }

          background: var(--white);
          padding: 0 0 .8rem 0;
          border-radius: $radius;
          box-shadow: rgba(0, 0, 0, 0.1) 0px 1px 6px 0px;

          .event-pict-wrap {
            overflow: hidden;
            min-height: 153px;
            position: relative;

            .event-pict {
              object-fit: cover;
              object-position: center top;
              width: 100%;
              height: 153px;
              border-radius: $radius $radius 0 0;
            }

            .event-location {
              background: rgba($color: #fff, $alpha: .7);
              box-shadow: rgba(0, 0, 0, 0.1) 0px 1px 6px 0px;
              transition: background .3s ease;
              display: inline-block;
              padding: .3rem .75rem;
              border-radius: .8rem 0 0 0;
              font-size: .8rem;
              position: absolute;
              bottom: 0;
              right: 0;
            }

            .date-event {
              display: inline-block;
              padding: .6rem .7rem;
              position: absolute;
              background: rgba(255, 255, 255, .83);
              box-shadow: rgba(0, 0, 0, 0.1) 0px 1px 6px 0px;
              border-radius: $radius;
              top: 12px;
              left: 12px;

              .day {
                line-height: 1.2;
              }
              .month {
                line-height: 1.2;
              }
            }
          }

          .event-detail {
            text-align: center;
            margin-top: .9rem;
            // margin-bottom: .6rem;
            padding: 0 1rem;

            .schedule {
              font-size:1.2rem;

              .day {
                font-size:.8rem;
                font-weight: 600;
                line-height: 1.2;
                color: $brand-color;
              }

              .date {
                font-weight: bolder;
              }

              .month {
                font-size:.9rem;
                font-weight: normal;
              }
            }

            .description {
              text-align: left;
              min-height: 66.23px;
              &--slider {
                min-height: unset;
              }
              @include for-size(phone-only) {
                min-height: 74.48px;
                &--slider {
                  min-height: unset;
                }
                &.pl {
                  padding-left: .8rem;
                }
              }
              .event-title {
                font-size: .95rem;
                font-weight: 600;
                line-height: 1.2;
                color: var(--secondary);

                &.truncate {
                  @include for-size(phone-only) {
                    height: unset;
                  }
                  display: -webkit-box;
                  -webkit-line-clamp: 3;
                  -webkit-box-orient: vertical;
                  overflow: hidden;
                }
              }
              $font-size: .75rem;
              $line-height: 1.2;
              $lines-to-show: 2;

              .event-description {
                font-size: .75rem;
                margin-top: .45rem;
                margin-bottom: .35rem;
                color: var(--secondary);

                &.truncate {
                  line-height: $line-height;
                  height: $font-size*$line-height*$lines-to-show; /* Fallback for non-webkit */
                  @include for-size(phone-only) {
                    height: 1.7rem;
                  }
                  display: -webkit-box;
                  -webkit-line-clamp: $lines-to-show;
                  -webkit-box-orient: vertical;
                  overflow: hidden;
                }
              }
            }

            .view-more {
              border-top: 1px solid #ebebeb;
              margin-top: .3rem;
              padding-top: .3rem;
              .btn-more {
                font-size: .8rem;
                transition: all .3s ease;
                color: #444262;
                &:hover {
                  cursor:pointer;
                }
              }
            }
          }
        }

        &:hover {
          .event-inside {
            .event-detail {
              .view-more {
                .btn-more {
                  font-weight: 600;
                }
              }
            }
            .event-pict-wrap {
              .event-location {
                background: rgba($color: #fff, $alpha: .9);
              }
            }
          }
        }
      }
    }

    .load-more {
      .btn {
        border: none;
        background: rgba(244, 106, 70, .1);
        color: $brand-color;
        padding: 8px 16px;
        font-size: .8rem;
        &:hover {
          color: var(--white);
          border: none;
          background: $brand-color;
        }
      }
    }
  }
}

.pemasaran {
  .header-mobile-container {
    background: #DFF1FF;
    min-height: 200px;
    .header-illustration-mobile {
      .img-illustration {
        transition : all ease-in .2s;
        margin: 2%;
        margin-top: -2%;
        width: 42%;
        transform-origin : 50% 100%;
      }
    }
  }
  .header-mobile-rounded {
    background-color: var(--white);
    box-shadow: rgba(0, 0, 0, 0.1) 0px -2px 6px -2px;
    border-top-left-radius: 2.5rem !important;
    border-top-right-radius: 2.5rem !important;
    margin-top: -4.55rem;
    z-index: 2;
    position: relative;
  }
}

.event-carousel {
  >.owl-carousel {
    .owl-item {
      transition: transform ease .2s;
      transform: scale(.88);
      &.active {
        transform: scale(.99);
      }
    }

    >.owl-dots {
      >.owl-dot {
        &.active {
          >span {
            background: var(--white);
          }
        }
        >span {
          background: rgba($color: #fff, $alpha: 0);
          border: 2px solid var(--white);
          width: 12px;
          height: 12px;
          margin:3px 4px;
        }
      }
    }
  }
}

.actions-mobile {
  padding: 0 20px;
  .btn {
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

</style>
