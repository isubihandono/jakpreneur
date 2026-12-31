<template>
    <div>
        <div>
          <b-carousel
          id="carousel-banner"
          style="text-shadow: 0px 0px 2px #000"
          fade
          :interval="3000"
        >
        <b-carousel-slide
              :img-src="foto_produks[0].image_url" fluid
            >
            </b-carousel-slide>
        </b-carousel>
        </div>
    </div>
  </template>
  
  <script>
  export default {
    name: 'ImageView',
    props: ['foto_produks'],
    data() {
      return {
        loading: false,
      }
    },
  }
  </script>
  
  <style lang="scss">
    #modal-banner {
      #carousel-banner {
        .carousel-caption {
          text-shadow: none;
          width: 10%;
          height: 25%;
          background: rgba($color: rgb(244, 106, 70), $alpha: .26);
          bottom: -27px;
          display: flex;
          justify-content: center;
          align-items: flex-end;
          p, h3 {
            color: #fff;
            font-size: 17px;
            // text-shadow: #000;
            align-self: flex-end;
            padding-bottom: 30px;
          }
        }
      }
    }
    .carousel-inner {
      .carousel-item {
        min-height: 200px !important;
      }
    }
  </style>
  