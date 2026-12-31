<template>
  <div class="ontop" ref="content">
    <div class="App o- o---s o-vertical-spacing o-vertical-spacing--xl">
      <!-- <transition name="zoom" appear> -->
      <section class="App__example o-vertical-spacing o-vertical-spacing--l">
        <About>
          <div class="text-center">
          </div>
          <div class="header-about">
            <img src="/assets/pkt/logo-jakpreneur.png" alt="PKT Logo">
            <h1>PENDIDIKAN KEWIRAUSAHAAN TERPADU</h1>
          </div>
          <AboutItem
            :width="432"
            :height="289"
            :factor="0.3"
          >
            <img
              src="../../vendor/polo/images/header-img.png"
              alt="PKT"
            >
          </AboutItem>
        </About>
      </section>
      <div class="section section-about-us">
        <div class="container">
          <div class="row">
            <div class="col-md-8 ml-auto mr-auto text-center">
              <h2 class="title">Apa Itu PKT</h2>
              <h4 class="description">
                PKT adalah kegiatan yang dilakukan dalam mengembangkan potensi keterampilan dan kemandirian berusaha dengan cara kolaboratif antara Pemerintah Provinsi DKI Jakarta, dunia pendidikan, dunia usaha, masyarakat dan/atau lembaga dan/atau pihak lainnya.
              </h4>
            </div>
          </div>
          <div>
            <div class="row">
              <div class="col-md-6">
                <img class="web-pkt" src="../../vendor/polo/images/img3.png" alt="pkt">
                <!-- Second image on the left side of the article -->
                <img class="web-pkt2" src="../../vendor/polo/images/img-phone1.png" alt="pkt">
              </div>
              <div class="col-md-5">
                <h3 class="find">
                  TEMUKAN PKT DI ANDROID/WEB
                </h3>
                <!-- First image on the right side, above the article -->
                <!-- <img class="img-pkt" src="../../vendor/polo/images/cok-wisnu-ohzMzm9zWuA-unsplash.jpg" alt=""> -->
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import About from '../../vendor/polo/components/About.vue';
import AboutElement from '../../vendor/polo/components/AboutElement.vue';
import AboutItem from '../../vendor/polo/components/AboutItem.vue';

export default {
  name: 'App',
  components: {
    About,
    AboutElement,
  },
};
</script>

<style lang="scss" scoped>
// ...
.App__example-element {
  padding: 1em;
  max-width: 12em;
}
.ontop {
  top: -170px;
  margin-bottom: -80px;
  z-index: 1;
  overflow: hidden;
  position: relative;
}
.header-about {
    height: 10em;
    position: relative;
    z-index: 99;
    }
div.header-about h1 {
    margin: 0;
    color: white;
    position: absolute;
    top: 50%;
    font-weight:bold;
    left: 50%;
    margin-right: -50%;
    transform: translate(-50%, 450%) }
div.header-about img {
    margin: 0;
    width: 200px;
    position: absolute;
    top: 50%;
    font-weight:bold;
    left: 50%;
    margin-right: -50%;
    transform: translate(-50%, 450%) }
h2.title{
    font-weight: bold;
}
h4.description{
    font-family: roboto;
    color: rgb(170, 170, 170);
}
img.web-pkt{
  width: 500px;
  position: absolute;
  z-index: 0;
  margin-top: 50px;
  transition: 0.5s;
}
img.web-pkt:hover{
  width: 500px;
  transition: 0.5s;
  cursor: pointer;
  align-content: center;
  // z-index: 1;
  margin-top: -50px;
}
img.web-pkt2{
  width: 250px;
  position: relative;
  margin-left: 300px;
  margin-top: 150px;
  transition: 0.5s;
}
img.web-pkt2:hover{
  cursor: pointer;
  margin-top: 100px;
  transition: 0.5s;
}
.find{
  margin-top: 300px;
  position: absolute;
  font-weight: bold;
  text-align: center;

}
img.img-pkt{
  width: 300px;
  position: relative;
  z-index: 0;
  margin-top: 100%;
  transition: 0.5s;
}
body{
  background: #ffffff
}
</style>
