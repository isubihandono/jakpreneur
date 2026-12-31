<template>
  <div class="width-max">
    <ve-loading :active="loading" :is-full-screen="false">
      <img src="/assets/pkt/loader-kalikklik.gif" alt="" width="64px" height="64px">
    </ve-loading>

    <section
      id="page-title-daftar"
    >
      <b-container class="mt-0 pt-0">
        <div class="cara-daftar-title border-rounded">
          <h2>Cara Daftar</h2>
          <div class="daftar-img daftar-male"></div>
          <div class="daftar-img daftar-female"></div>
        </div>
      </b-container>
    </section>

    <section id="page-content-cara-daftar">
      <b-container>
        <b-row>
          <b-col>
            <span
              v-html="model.file_viewer"
            >
            </span>
          </b-col>
        </b-row>
      </b-container>
    </section>
  </div>
</template>

<script>
export default {
  name:'CaraDaftar',
  data(){

    return{
      loading: false,
      model: {
        file_viewer: '<iframe src ="/pedoman/Registrasi_JakPreneur.pdf" width="100%" height="1024" allowfullscreen webkitallowfullscreen></iframe>'
      }
    }

  }
}
</script>

<style>
.width-max{
  max-width: 1440px;
  margin: 0 auto;
}
#page-title-daftar{
  text-align: center;
}
.cara-daftar-title {
  padding-left: 9.3rem !important;
  padding-right: 9.3rem !important;
  position: relative;
  text-transform: uppercase;
}
.cara-daftar-title h2 {
  color: #F76B3A;
  position: relative;
  margin-bottom: 0 !important;
  font-weight: bold;
}
.daftar-img {
  width: 100px;
  height: 125px;
  background-position: top;
  background-size: cover;
  position: absolute;
  border-radius: 25px;
  top: -38px;
}
.daftar-male {
  background-image: url('/assets/jakpreneur/kolab-male.png');
  left: 13px;
}
.daftar-female {
  background-image: url('/assets/jakpreneur/kolab-female.png');
  right: 13px;
}
.border-rounded {
  border: 3px solid #8BC152;
  border-radius: 5rem;
  padding: 1.5rem 2rem;
  display: inline-block;
}

@media (max-width: 320px){
  .border-rounded{
    width: 90%;
    height: 50px;
  }
  .daftar-img {
    margin-top: 40px;
    width: 50px;
    height: 54px;
    background-position: top;
    background-size: cover;
    /* position: absolute; */
    border-radius: 20px;
    top: -50px;
  }
  .daftar-male {
    left: 3px;
  }
  .daftar-female {
    right: 3px;
  }
  .cara-daftar-title {
    padding-left: 10px !important;
    padding-right: 10px !important;
    position: relative;
  }
  .cara-daftar-title h2 {
    margin-top: -9px;
    font-size: 14px !important;
    color: #F76B3A;
    position: relative;
    font-weight: bold !important;
  }

}
@media (min-width: 321px) and (max-width: 415px) {
  .border-rounded{
    width: 90%;
    height: 50px;
  }

  .daftar-img {
    margin-top: 44px;
    width: 55px;
    height: 59px;
    background-position: top;
    background-size: cover;
    border-radius: 20px;
    top: -58px;
  }
  .daftar-male {
    left: 3px;
  }
  .daftar-female {
    right: 3px;
  }
  .cara-daftar-title {
    padding-left: 10px !important;
    padding-right: 10px !important;
    position: relative;
  }
  .cara-daftar-title h2 {
    margin-top: -4%;
    font-size: 16px !important;
    color: #F76B3A;
    position: relative;
    font-weight: bold !important;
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

  .daftar-img {
    margin-top: 30px;
    width: 70px;
    height: 74px;
    background-position: top;
    background-size: cover;
    /* position: absolute; */
    border-radius: 20px;
    top: -50px;
  }
  .daftar-male {
    left: 3px;
  }
  .daftar-female {
    right: 3px;
  }
  .cara-daftar-title {
    padding-left: 10px !important;
    padding-right: 10px !important;
    position: relative;
  }
  .cara-daftar-title h2 {
    margin-top: -10px;
    font-size: 18px !important;
    color: #F76B3A;
    position: relative;
    font-weight: bold !important;
  }
}

</style>
