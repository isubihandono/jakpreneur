<template>
  <div>
    <section>
      <b-container class="mt-0 pt-0">
        <div class="d-flex justify-content-center">
          <div class="elearning-title border-rounded">
            <h2>E-LEARNING</h2>
            <div class="elearn-img elearning-male"></div>
            <div class="elearn-img elearning-female"></div>
          </div>
        </div>
        <div class="elearning-content mt-5">
          <div class="elearning-box p-4">
            <div class="elearn-text p-4">
              Nantikan video-video pembelajaran dari para pakar yang akan berbagi ilmu tentang serba-serbi wirausaha. Disini kita bisa belajar lebih banyak tentang pengembangan dari para ahlinya kapan saja.
            </div>
          </div>
        </div>
      </b-container>
    </section>
  </div>
</template>

<script>
export default {

}
</script>

<style>
  .elearning-title {
    padding-left: 9.3rem !important;
    padding-right: 9.3rem !important;
    position: relative;
  }
  .elearning-title h2 {
    color: #F76B3A;
    position: relative;
    margin-bottom: 0 !important;
    font-weight: bold;
  }
  .elearn-img {
    width: 100px;
    height: 125px;
    background-position: top;
    background-size: cover;
    position: absolute;
    border-radius: 25px;
    top: -38px;
  }
  .elearning-male {
    background-image: url('/assets/jakpreneur/kolab-male.png');
    left: 13px;
  }
  .elearning-female {
    background-image: url('/assets/jakpreneur/kolab-female.png');
    right: 13px;
  }
  .border-rounded {
    border: 3px solid #8BC152;
    border-radius: 5rem;
    padding: 1.5rem 2rem;
    display: inline-block;
  }
  .elearning-box {
    margin: auto;
    max-width: 45rem;
    border-radius: 15px;
    box-shadow: 0px 8px 15px rgba(0, 0, 0, 0.1);
  }
  .elearn-text {
    /* border: 2px solid #f46a46; */
    border-radius: 15px;
    /* box-shadow: 0px 8px 15px rgba(0, 0, 0, 0.1); */
  }

  /* responsive mobile version in potrait (iphone 5/SE or iphone plus >> 4 inch) */
@media (max-width: 320px){
  .border-rounded{
    width: 90%;
    height: 50px;
  }
  .elearn-img {
    margin-top: 40px;
    width: 50px;
    height: 54px;
    background-position: top;
    background-size: cover;
    /* position: absolute; */
    border-radius: 20px;
    top: -50px;
  }
  .elearning-male {
    left: 3px;
  }
  .elearning-female {
    right: 3px;
  }
  .elearning-title {
    padding-left: 10px !important;
    padding-right: 10px !important;
    position: relative;
  }
  .elearning-title h2 {
    margin-top: -9px;
    font-size: 14px !important;
    color: #F76B3A;
    position: relative;
    font-weight: bold !important;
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

  .elearn-img {
    margin-top: 44px;
    width: 55px;
    height: 59px;
    background-position: top;
    background-size: cover;
    border-radius: 20px;
    top: -58px;
  }
  .elearning-male {
    left: 3px;
  }
  .elearning-female {
    right: 3px;
  }
  .elearning-title {
    padding-left: 10px !important;
    padding-right: 10px !important;
    position: relative;
  }
  .elearning-title h2 {
    margin-top: -6px;
    font-size: 14px !important;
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

  .elearn-img {
    margin-top: 30px;
    width: 70px;
    height: 74px;
    background-position: top;
    background-size: cover;
    /* position: absolute; */
    border-radius: 20px;
    top: -50px;
  }
  .elearning-male {
    left: 3px;
  }
  .elearning-female {
    right: 3px;
  }
  .elearning-title {
    padding-left: 10px !important;
    padding-right: 10px !important;
    position: relative;
  }
  .elearning-title h2 {
    margin-top: -10px;
    font-size: 18px !important;
    color: #F76B3A;
    position: relative;
    font-weight: bold !important;
  }
}

</style>
