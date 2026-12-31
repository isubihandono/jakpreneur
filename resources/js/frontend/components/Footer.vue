<template>
  <div class="p-0 width-max">
    <Footer>
      <template>
        <div class="container">
          <div class="footer-content">
            <div class="row">
              <div class="col-lg-12 col-md-12 col-sm-5 col-xs-5 d-flex justify-content-center">
                <div class="mb-4 mt-2">
                  <!-- <b-img src="/assets/jakpreneur/plusjakarta-logo-black.svg" width="120px" alt="Logo Jakarta Plus" style="fill:orange;"></b-img> -->
                </div>
              </div>
              <div class="col-lg-12 col-md-12 col-sm-5 col-xs-5 text-dark">
                <div class="row px-4 mx-5 justify-content-center mb-5 mt-1">
                  <div :class="`col-lg-8 col-md-12 col-sm-6 col-xs-5 text-muted ${isMobile ? 'text-center mb-3' : ''}`">
                    <div class="address text-center">
                      <div class="font-weight-600">
                        Dinas Perindustrian, Perdagangan, Koperasi, Usaha Kecil dan Menengah
                      </div>
                      <div style="font-size:.88rem">
                        Jl. Perintis Kemerdekaan BGR I No.3, RW.5, Kel. Kelapa Gading Barat, Kec. Kelapa Gading, Jakarta Utara 14240
                      </div>
                      <div style="font-size:.88rem">
                        (021) 458 48008,
                        (021) 458 48011,
                        (021) 458 48014
                      </div>
                    </div>
                  </div>
                </div>
              </div>



              <div class="footer-social col-lg-12 col-md-12 col-sm-7 col-xs-7 d-flex justify-content-center align-items-center">
                <div class="font-weight-normal border-social">
                  <a class="url" href="https://www.youtube.com/channel/UC2MYjAgYMviUJp_F1PUXLhQ" target="_blank">
                    <img src="/assets/jakpreneur/youtube-black.svg" class="img-social" alt="">
                    <span class="text-social">Jakpreneur</span>
                  </a>
                </div>
                <div class="ml-2 text-secondary border-social font-weight-normal">
                  <a class="url" href="https://www.instagram.com/jakpreneur" target="_blank">
                    <img src="/assets/jakpreneur/instagram-black.svg" class="img-social" alt="">
                    <span class="text-social">@jakpreneur</span>
                  </a>
                </div>
                <div class="ml-2 text-secondary font-weight-normal">
                  <a class="url" href="mailto:disppkukm@jakarta.go.id" target="_blank">
                    <img src="/assets/jakpreneur/email.svg" class="img-social" alt="">
                    <span class="text-social">disppkukm@jakarta.go.id</span>
                  </a>
                </div>
              </div>
            </div>
          </div>
        </div>
        <!-- <floatingWa></floatingWa> -->
        <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.5.0/css/font-awesome.min.css">
        <a href="https://api.whatsapp.com/send?phone=+6281398044943&text=hallo...admin." class="float" target="_blank">
          <i class="fa fa-whatsapp my-float"></i>
        </a>

        <!-- <div class="copyright-content2">
          <div class="copyright-text" style="font-size:.88rem">
            Hak cipta &copy; {{ tahun }} {{ ipunique }} Jakpreneur DKI Jakarta. Seluruh hak cipta dilindungi undang-undang.
          </div>
        </div> -->
        <div class="copyright-content2">
          <div class="copyright-text" style="font-size:.88rem">
            Hak cipta &copy; {{ tahun }} Jakpreneur DKI Jakarta. Seluruh hak cipta dilindungi undang-undang.
          </div>
        </div>

        <div class="copyright-content2">
          <div class="copyright-text" style="font-size:.88rem">
            Jumlah Pengunjung Hari ini : {{ ipunique }} Pengunjung
          </div>
        </div>
      </template>
    </Footer>
  </div>
</template>



<script>
export default {
  name: 'WebFooter',
  // components: { floatingWa },
  data() {
    return {
      loadingipunique: false,
      ipunique: [],
    }
  },
  computed: {
    tahun: function() {
      return new Date().getFullYear();
    },
    isMobile() {
      if(this.$mq=='tablet' || this.$mq=='mobile') {
        return true;
      }
      return false;
    }
  },

  created: async function() {
     this.fetchipunique()


    },
 methods: {
    async fetchipunique(){
      // console.log(this.fetchipunique)
      this.loadingipunique = true
      let vm = this
      // let { data } =
      // .get(this.$app.route('api.ipunique.index'), {
      //   // params: {
      //   //   limit: 3,
      //   // }
      // })
      // console.log(data)
      // ====================== //

      vm.$http
        .get(this.$app.route('api.ipunique.index',))
        .then(res => {
          vm.ipunique = res.data
          // console.log(this.ipunique)
        })

    },



}
}
</script>

<style>

.float{
  position:fixed;
  width:60px;
  height:60px;
  bottom:40px;
  right:40px;
  background-color:#25d366;
  color:#FFF;
  border-radius:50px;
  text-align:center;
  font-size:30px;
  box-shadow: 2px 2px 3px #999;
  z-index:100;
}

.my-float{
  margin-top:16px;
}

.width-max{
  max-width: 1440px;
  margin: 0 auto;
}
.copyright-text {
  font-size: 20px !important;
  color: #1e1e1c;
  text-align: center !important;
  padding: 15px 0;
}
.footer-line {
  margin: auto;
  width: 74px;
  height: 0;
  border: solid 5px rgb(244, 106, 70);
}
.img-footer{
  margin-bottom: 30px;
}
.img-social{
  width: 24px;
}
.border-social{
  border-right: 1px solid #CED4DA !important;
  padding: 0 10px;
}
.border-left{
  border-left: 2px !important;
  padding: 0 10px;
}

@media (min-width: 0) and (max-width: 640px) {
  .copyright-text {
    font-size: 10px !important;
    color: #1e1e1c;
    text-align: center !important;
    padding: 15px 15px;
  }
  .text-social{
    font-size: 10px;
    color: var(--secondary);
    /* display: block; */
    text-decoration: none !important;
  }
  .img-social{
    width: 25px;
    height: 25px;
  }
  .img-footer{
    width: 80px;
  }

}

@media (min-width: 641px) and (max-width: 768px) {
  .copyright-text {
    font-size: 1.1rem !important;
    color: #1e1e1c;
    text-align: center !important;
    padding: 15px 15px;
  }
  .text-social{
    font-size: 13px;
    display: block;
  }
  .img-social{
    width: 25px;
    height: 25px;
  }
  .img-footer{
    width: 80px;
  }
}

@media (min-width: 769px) and (max-width: 869px) {
  .copyright-text {
    font-size: 1.1rem !important;
    color: #1e1e1c;
    text-align: center !important;
    padding: 15px 15px;
  }

}
</style>

<style lang="scss">
$brand-color: rgb(255, 255, 255);
#footer {
  background-color: $brand-color;
  border-top: 1px solid #CED4DA;
  margin: 0 2rem;
}

.copyright-content2{
  width: 100%;
  height: 100%;
  // background-color: darken($brand-color, 2%);
}

#footer {
  .footer-content {
    padding: 1rem 0 1rem 0;
    .img-footer {
      width: 45px;
      margin-bottom: .8rem;
    }
  }
  .copyright-content2 {
    .copyright-text {
      font-size: .9rem !important;
      padding: .5rem 0;
      margin-bottom: .5rem;
      text-transform: unset;
    }
  }

  .footer-social {
    .url {
      text-decoration: none !important;
      color: #565656 !important;
      transition: all .3s ease;

      &:hover {
        color: #F46A46 !important;
      }
    }
  }
}
</style>
