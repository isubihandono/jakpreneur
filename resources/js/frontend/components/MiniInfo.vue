<template>
  <!-- start: Info -->
  <div class="container">
    <div class="d-flex mini-info justify-content-between align-items-center">
      <div class="info-text">
        <i class="fe fe-info"></i> SURVEI- COVID 19, UMKM DAN TRANSFORMASI DIGITAL 2020
      </div>
      <b-link
        target="_blank"
        href="https://uniofqueensland.syd1.qualtrics.com/jfe/form/SV_8FYcK6KEjPrmgOV"
        class="info-url
      ">
        IKUTI SURVEY
      </b-link>
    </div>
  </div>
  <!-- end: Info -->
</template>

<script>
export default {
  name: 'MiniInfo',
  data() {
    return {

    }
  }
}
</script>

<style lang="scss">
  .mini-info {
    background-color: #7984ee;
    padding: .5rem 1.2rem;
    margin: auto;
    margin-bottom: 1.3rem;
    border-radius: .5rem;
    width: 65%;

    .info-text {
      color: #fff;
      margin-right: 1rem;
    }
    .info-url {
      text-decoration: none !important;
      border-radius: .5rem;
      text-align: center;
      padding: .2rem .8rem;
      min-width: 145px;
      max-width: 200px;
      transition: all 0.3s ease 0s;
      color: #7984ee;
      border: 1px solid #7984ee;
      background-color: #fff;
      font-weight: bolder;

      &:hover {
        background-color: #7984ee;
        color: #fff;
        border: 1px solid #fff;
      }
    }
  }

  @media (max-width: 768px) {
    .mini-info {
      width: 100% !important;
      margin-bottom: .8rem;

      .info-url {
        min-width: 115px;
      }
    }
  }
</style>
