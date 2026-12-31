<template>
  <div>
    <section class="pt-2">
      <div class="d-flex justify-content-center">
        <div class="page-title title-container text-center mx-auto">
          <h2 class="text-uppercase mb-0">Para Kolaborator</h2>
          <small class="text-muted">Kolaborasi Jakpreneur bersama para kolaborator</small>
        </div>
      </div>
      <b-container>
        <div>
          <ve-loading :active="loadingKolaborator" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading>
          <div class="row d-flex flex-row justify-content-center image-kolab mb-2">
            <div v-for="d in kolaborator" :key="d.id" style="margin: 0 auto;" class="col-xs-12 col-sm-6 col-md-3 col-lg-2">
              <div v-if="d.url !== null">
                <b-link
                  v-if="isLocalUrl(d.url)"
                  :to="d.url"
                  style="animation-duration: 1.7s;"
                  v-b-tooltip.hover
                  :title="d.description"
                >
                  <b-img class="logo" fluid :src="d.image" alt></b-img>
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
              <div v-else>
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
                        <b-img-lazy :src="d.logo" fluid alt="Image" width="135px"></b-img-lazy>
                      </div>
                      <div class="desc-kolaborator" v-if="d.description">{{ d.description }}</div>
                      <div class="maskot-female-half"></div>
                    </section>
                  </div>
                </b-modal>
              </div>
            </div>
          </div>
        </div>
      </b-container>
    </section>
  </div>
</template>

<script>
export default {
  name: 'Kolaborator',
  data() {
    return {
      loadingKolaborator: null,
      kolaborator: [],
    }
  },
  created() {
    this.fetchKolaborator()
  },
  methods: {
    async fetchKolaborator() {
      this.loadingKolaborator = true
      let vm = this
      let { data } = await this.$http
        // .get(this.$app.route('api.kolaborator.index'), {
        //   params: {
        //     limit: 100
        //   }
        // })
        .get(this.$app.route('api.kolaborator.index'))
        .finally(() => {
          vm.loadingKolaborator = false
        })
      this.kolaborator = data
    },
    isLocalUrl(url) {
      let http = /^https?:\/\/|^\/\//i
      return !http.test(url)
    }
  }
}
</script>

<style>
  .width-max{
    max-width: 1440px;
    height: 100%;
    margin: 0 auto;
  }
  .image-kolab{
    width: auto;
    margin-top: 30px;
    margin-bottom: 50px;
  }
  .logo {
    max-height: 175px;
    width: auto;
    transition: all 0.3s ease 0s;
    transform: scale(.85);
  }
  .logo:hover {
    transform: scale(1);
  }

  .kolaborator-title {
    padding-left: 9.3rem !important;
    padding-right: 9.3rem !important;
    position: relative;
  }
  .kolaborator-title h2 {
    color: #F76B3A;
    position: relative;
    margin-bottom: 0 !important;
    font-weight: bold;
  }
  .kolab-img {
    width: 100px;
    height: 125px;
    background-position: top;
    background-size: cover;
    position: absolute;
    border-radius: 25px;
    top: -38px;
  }
  .kolaborator-male {
    background-image: url('/assets/jakpreneur/kolab-male.png');
    left: 13px;
  }
  .kolaborator-female {
    background-image: url('/assets/jakpreneur/kolab-female.png');
    right: 13px;
  }
  .border-rounded {
    border: 3px solid #8BC152;
    border-radius: 5rem;
    padding: 1.5rem 2rem;
    display: inline-block;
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
  top: -2.5rem;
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
.image-kolab img{
  width: auto;
  height: auto;
}

/* responsive mobile version in potrait (iphone 5/SE or iphone plus >> 4 inch) */
@media (max-width: 320px){
  .border-rounded{
    width: 90%;
    height: 50px;
  }
  .kolab-img {
    margin-top: 40px;
    width: 50px;
    height: 54px;
    background-position: top;
    background-size: cover;
    /* position: absolute; */
    border-radius: 20px;
    top: -50px;
  }
  .kolaborator-male {
    background-image: url('/assets/jakpreneur/kolab-male.png');
    left: 3px;
  }
  .kolaborator-female {
    background-image: url('/assets/jakpreneur/kolab-female.png');
    right: 3px;
  }
  .kolaborator-title {
    padding-left: 10px !important;
    padding-right: 10px !important;
    position: relative;
  }
  .kolaborator-title h2 {
    margin-top: -5px;
    font-size: 11px !important;
    color: #F76B3A;
    position: relative;
    font-weight: bold !important;
  }
  .image-kolab img{
    width: auto;
    height: 150px;
  }
  .maskot-female-half {
    max-width: 60px;
    background-position: left;
    margin-top: -20%;
    margin-left: -1%;
  }
  .desc-kolaborator {
    font-size: 70%;
    margin: -40px 0 0 22%;
    width: 77%;
  }
}
/* responsive mobile version in potrait (iphone 6/7/8 or iphone plus >> 4.7 inch up) */
@media (min-width: 321px) and (max-width: 415px) {
    /* #page-content-catalog {
      margin-left: 0px;
    } */
  .border-rounded{
    width: 90%;
    height: 50px;
  }

  .kolab-img {
    margin-top: 44px;
    width: 55px;
    height: 59px;
    background-position: top;
    background-size: cover;
    /* position: absolute; */
    border-radius: 20px;
    top: -50px;
  }
  .kolaborator-male {
    background-image: url('/assets/jakpreneur/kolab-male.png');
    left: 3px;
  }
  .kolaborator-female {
    background-image: url('/assets/jakpreneur/kolab-female.png');
    right: 3px;
  }
  .kolaborator-title {
    padding-left: 10px !important;
    padding-right: 10px !important;
    position: relative;
  }
  .kolaborator-title h2 {
    margin-top: -6px;
    font-size: 14px !important;
    color: #F76B3A;
    position: relative;
    font-weight: bold !important;
  }
  .image-kolab img{
    width: auto;
    height: 200px;
  }
  .maskot-female-half {
    max-width: 20%;
    background-position: left;
    margin-top: -10%;
    margin-left: -1%;
  }
  .desc-kolaborator {
    font-size: 80%;
    margin: -40px 0 0 22%;
    width: 77%;
  }


}
@media (min-width: 555px) and (max-width: 740px) {
    /* #page-content-catalog {
      margin-left: 0px;
    } */
  .border-rounded{
    width: 90% !important;
    height: 60px;
  }

  .kolab-img {
    margin-top: 30px;
    width: 70px;
    height: 74px;
    background-position: top;
    background-size: cover;
    /* position: absolute; */
    border-radius: 20px;
    top: -50px;
  }
  .kolaborator-male {
    background-image: url('/assets/jakpreneur/kolab-male.png');
    left: 3px;
  }
  .kolaborator-female {
    background-image: url('/assets/jakpreneur/kolab-female.png');
    right: 3px;
  }
  .kolaborator-title {
    padding-left: 10px !important;
    padding-right: 10px !important;
    position: relative;
  }
  .kolaborator-title h2 {
    margin-top: -10px;
    font-size: 18px !important;
    color: #F76B3A;
    position: relative;
    font-weight: bold !important;
  }
  .logo {
    max-height: 200px !important;
    width: auto;
  }
  .image-kolab img{
    width: auto;
    height: 150px;
  }
  .maskot-female-half {
    max-width: 60px;
    background-position: left;
    margin-top: -20%;
    margin-left: -1%;
  }
  .desc-kolaborator {
    font-size: 70%;
    margin: -12% 0 0 15%;
    width: 77%;
  }
}

</style>
