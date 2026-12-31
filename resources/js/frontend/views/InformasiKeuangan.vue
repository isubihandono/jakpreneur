<template>
  <div>
    <div class="width-max">
      <section id="hero">
        <b-img src="/assets/jakpreneur/ilus-money.png" fluid alt=""></b-img>
        <div class="container">
          <div class="jumbotron-text">
            <h1>Dapatkan permodalan dengan bunga ringan khusus peserta Jakpreneur.</h1>
            <!-- <span>Lorem ipsum dolor sit amet consectetur adipisicing elit. Dolores libero fugiat nostrum nisi eos quam aperiam nulla sit? Culpa, enim!</span> -->
          </div>
        </div>
      </section>

      <div id="card-content">
        <section id="content-head-literasi">
          <div class="container">
            <div class="text-center text-head-literasi">
              <h2>Klik pada card agar bisa mendapatkan info lebih lanjut.</h2>
              <h5>
              </h5>
            </div>
            <b-row class="justify-content-center">


              <b-col lg="3" md="3" sm="6" cols="6">
                <scrollactive>
                  <a href="#page-bank-dki" class="scrollactive-item">
                    <div class="d-flex justify-content-center align-items-center box-info-literasi image-content text-center pointer" @click="showPage(1)">
                      <img alt="Bank DKI" src="/assets/jakpreneur/logodki.png" class="img-dki">
                    </div>
                  </a>
                </scrollactive>
              </b-col>
              <b-col lg="3" md="3" sm="6" cols="6">
                <scrollactive>
                  <a href="#page-koin-works" class="scrollactive-item">
                    <div class="d-flex justify-content-center align-items-center box-info-literasi image-content text-center pointer" @click="showPage(2)">
                      <img alt="Bank DKI" src="/assets/jakpreneur/logokoinworks.png" class="img-koinworks">
                    </div>
                  </a>
                </scrollactive>
              </b-col>
              <b-col lg="3" md="3" sm="6">
                <scrollactive>
                  <a href="#page-pegadaian" class="scrollactive-item">
                    <div class="d-flex justify-content-center align-items-center box-info-literasi image-content text-center pointer" @click="showPage(3)">
                      <img alt="Bank DKI" src="/assets/jakpreneur/logopegadaian.png" class="img-pegadaian">
                    </div>
                  </a>
                </scrollactive>
              </b-col>
            </b-row>
          </div>
        </section>
      </div>

      <section id="page-bank-dki" v-if="showPageDki" ref="contentDki">
        <pageDki></pageDki>
      </section>
      <section id="page-koin-works" v-if="showPageKoinWorks" ref="contentKoinWorks">
        <pageKoinWorks></pageKoinWorks>
      </section>
      <section id="page-pegadaian" v-if="showPagePegadaian" ref="contentPegadaian">
        <pagePegadaian></pagePegadaian>
      </section>
    </div>
  </div>
</template>

<script>
import pageDki from '../views/KeuanganBankDki';
import pageKoinWorks from '../views/KeuanganKoinWorks';
import pagePegadaian from '../views/KeuanganPegadaian';

export default {
  name: 'InformasiKeuangan',
  components: {
    pageDki,
    pageKoinWorks,
    pagePegadaian,
  },
  data() {
    return {
      showPageDki: false,
      showPageKoinWorks: false,
      showPagePegadaian: false,
    }
  },

  methods:{
    showPage(data){

      if (data == 1) {
        this.showPageDki = true
        this.showPageKoinWorks = false
        this.showPagePegadaian = false
      } else if (data == 2) {
        this.showPageDki = false
        this.showPageKoinWorks = true
        this.showPagePegadaian = false
      } else if (data == 3) {
        this.showPageDki = false
        this.showPageKoinWorks = false
        this.showPagePegadaian = true
      }
    }
  }
}
</script>

<style lang="scss">
@import '@sass/backend/_variables.scss';
@import '@sass/backend/_breakpoint.scss';

#hero{
  img{
    float: right;
    position: relative;
    top: -70px;
    width: 500px;
    height: 500px;

    @include for-size(phone-only) {
      margin-top: -15%;
      height: 250px;
      width: 250px;
      top: 0;
      float: none;
      left: 10%;
    }
    @include for-size(tablet-portrait-up) {
      height: 350px;
      width: 350px;
      top: 0;
      margin-top: -15%;
    }
  }

  .jumbotron-text{
    margin-top: 100px;
    margin-left: 150px;

    h1{
      font-size: 48px;
      font-weight: bold;
    }
    span{
      margin-top: 30px;
    }

    @include for-size(phone-only) {
      margin-left: 0;
      margin-bottom: 70%;
      margin-top: -8%;
      h1{
        font-size: 22px;
      }
    }
    @include for-size(tablet-portrait-up) {
      margin-left: 0;
      margin-bottom: 30%;
      margin-top: 2%;
      h1{
        font-size: 24px;
      }
    }
  }
}

#card-content{
  position: relative;
  margin-top: -220px;

  a:hover{
    color: rgb(54, 25, 5) !important;
  }

  img{
    max-width: 180px;
  }

  .image-content{
    min-height: 235px;
    transition: all .3s ease;
    transform: scale(.96);

    &:hover{
      transform: scale(1);
    }
  }

  .pointer{
    cursor: pointer;
  }

    @include for-size(phone-only) {
      .box-info-literasi{
        margin: 10px 0;
      }

      .image-content{
        min-height: 100px;
        height: 140px;
        img.img-dki{
          margin-left: 0;
        }
        .img-koinworks{
          margin-top: 5%;
        }
        .img-pegadaian{
          margin-top: 5%;
        }
      }
      .image-content > img{
        width: 130px;
      }
    }
    @include for-size(tablet-portrait-up) {
      .text-head-literasi h2{
        font-size: 24px;
      }

      .box-info-literasi{
        margin: 10px 0;
      }

      .image-content{
        min-height: 100px;
        height: 140px;
        img.img-dki{
          margin-left: 0;
        }
        .img-koinworks{
          margin-top: 7%;
        }
        .img-pegadaian{
          margin-top: 20%;
        }
      }
      .image-content > img{
        width: 130px;
      }
    }

}


</style>
