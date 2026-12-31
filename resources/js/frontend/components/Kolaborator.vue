<template>
  <div :style="`${!isMobile ? 'margin-right: 10rem;margin-left: 10rem;' : ''}`">
    <div class="row d-flex flex-row justify-content-center">
      <div
        v-for="d in data"
        :key="d.id"
        class="col-xs-5 col-sm-5 col-md-3 col-lg-2 img-kolaborator justify-content-center d-flex mb-3 p-3"
      >
        <div v-if="d.url !== null" class="p-4">
          <b-link
            v-if="isLocalUrl(d.url)"
            :to="d.url"
            style="animation-duration: 1.7s;"
            v-b-tooltip.hover
            :title="d.description"
          >
            <b-img fluid :src="d.image" alt class="img-kolab"></b-img>
          </b-link>
          <b-link
            v-else
            :href="d.url"
            target="_blank"
            style="animation-duration: 1.7s;"
            v-b-tooltip.hover
            :title="d.description"
          >
            <b-img fluid class="logo" :src="d.image" alt></b-img>
          </b-link>
        </div>
        <div class="p-4" v-else>
          <b-link v-b-modal="'sponsor_'+d.id">
            <b-img fluid class="logo" :src="d.image" alt></b-img>
          </b-link>
          <b-modal
            size="lg"
            hide-footer
            no-enforce-focus
            centered
            :id="'sponsor_'+d.id"
          >
            <div>
              <section class="section-kolaborator">
                <div class="logo-kolaborator">
                  <b-img-lazy :src="d.logo" fluid alt="Image"></b-img-lazy>
                </div>
                <div class="desc-kolaborator">{{ d.description }}</div>
                <div class="maskot-female-half"></div>
              </section>
            </div>
          </b-modal>
        </div>
      </div>
    </div>
  </div>
</template>

<script>

export default {
  name: 'Kolaborator',
  props: {
    data: {
      type: Array,
      default: () => [
        {
          id: 1,
          logo: '/assets/jakpreneur/logo-bankdki.png',
          image: '/assets/jakpreneur/logo-bankdki.png',
          title: 'Selamat Datang',
          description:
            'di Aplikasi PKT Pengembangan Kewirausahaan Terpadu Pemerintah Provinsi DKI Jakarta'
        }
      ]
    }
  },
  data() {
    return {
      kolaborator: this.data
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
    isLocalUrl(url) {
      let http = /^https?:\/\/|^\/\//i
      return !http.test(url)
    }
  }
}
</script>

<style scoped>
.img-kolab{
  width: auto;
  height: 200px;
}
.section-kolaborator {
  background-image: url('/assets/jakpreneur/bg-round.png');
  background-size: contain;
  background-repeat: no-repeat;
  padding-bottom: 0 !important;
  border-radius: 1rem;
}
.logo-kolaborator {
  position: relative;
  top: -3.5rem;
  margin: auto;
  text-align: center;
}
.maskot-female-half {
  background-image: url('/assets/jakpreneur/maskot-female-half.png');
  background-size: contain;
  background-repeat: no-repeat;
  min-height: 225px;
  background-position: left bottom;
  overflow: hidden;
}
.desc-kolaborator {
  color: #000;
  border: 3px solid #8cc052;
  background: #fff;
  font-weight: 600;
  border-radius: 1.5rem;
  padding: 5px;
  position: absolute;
  font-size: 1.1rem;
  margin: 0 2rem 0 12rem;
  display: flex;
  flex-direction: column;
}

.desc-kolaborator:before {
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

.desc-kolaborator:after {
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
div[id^="sponsor"] .modal-header {
  border-bottom: none !important;
  border-radius: 1.2rem !important;
}
div[id^="sponsor"] .modal-body {
  padding: 0 !important;
}
div[id^="sponsor"] .modal-content {
  border: none !important;
  border-radius: 1.2rem !important;
}
.bubble {
  position: relative;
  width: 100%;
  height: auto;
  padding: 0px;
  background: #ffffff;
  -webkit-border-radius: 10px;
  -moz-border-radius: 10px;
  border-radius: 10px;
  border: #ff6600 solid 3px;
}

.bubble:after {
  content: '';
  position: absolute;
  border-style: solid;
  border-width: 10px 22px 10px 0;
  border-color: transparent #ffffff;
  display: block;
  width: 0;
  z-index: 1;
  left: -22px;
  top: 23px;
}

.bubble:before {
  content: '';
  position: absolute;
  border-style: solid;
  border-width: 12px 24px 12px 0;
  border-color: transparent #ff6600;
  display: block;
  width: 0;
  z-index: 0;
  left: -27px;
  top: 21px;
}
.img-kolaborator{
  min-height: 150px ;
  max-height: 150px ;
  width: auto;
}
.logo {
  transition: all 0.3s ease 0s;
  transform: scale(.85);
}
.logo:hover {
  transform: scale(1);
}

@media (max-width: 320px){
  .img-kolaborator{
    width: auto;
    max-height: 100px;
  }
  .logo{
    height: 100px;
  }

}
@media (min-width: 321px) and (max-width: 734px){
  .logo{
    height: 120px;
  }
  .img-kolaborator{
    width: auto;
    max-height: 130px;
  }

  .maskot-female-half {
    max-width: 60px;
    background-position: left;
    margin-top: -25%;
    margin-left: -1%;
  }

  .desc-kolaborator {
    font-size: 70%;
    margin: -20% 0 0 18%;
    width: 77%;
  }

}
@media (min-width: 991px) and (max-width: 1024px){
  .img-kolaborator{
    width: 50% !important;
  }
}

</style>
