<template>
  <div>
    <b-modal
      size="lg"
      hide-footer
      hide-header
      no-enforce-focus
      centered
      v-model="popup_acara"
    >
      <div id="acara">
        <section class="section-popup-acara">
          <div class="deskripsi-popup-acara">
            <span>
              EVENT DI BULAN MARET DAN APRIL DITUNDA SEBAGAI ANTISIPASI RESIKO PENYEBARAN COVID-19
            </span>
          </div>
          <div class="maskot-female-half"></div>
        </section>
      </div>
    </b-modal>
  </div>
</template>

<script>
export default {
  name: 'PopupAcara',
  // props: ['imgSrc'],
  data() {
    return {
      popup_acara: this.$app.popup_acara,
    }
  },
}
</script>

<style lang="scss">
  #acara {
    .section-popup-acara {
      background-image: url('/assets/jakpreneur/bg-round.png');
      background-size: contain;
      background-repeat: no-repeat;
      padding-bottom: 0 !important;
      border-radius: 1rem;
    }
    .maskot-female-half {
      background-image: url('/assets/jakpreneur/maskot-female-half.png');
      background-size: contain;
      background-repeat: no-repeat;
      min-height: 225px;
      background-position: left bottom;
      overflow: hidden;
    }
    .deskripsi-popup-acara {
      color: #000;
      border: 3px solid #8cc052;
      background: #fff;
      font-weight: 600;
      border-radius: 1.5rem;
      padding: 5px;
      position: absolute;
      font-size: 1.1rem;
      margin: 7rem 2rem 0 12rem;
      display: flex;
      flex-direction: column;
      min-height: 100px;
    }

    .deskripsi-popup-acara:before {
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

    .deskripsi-popup-acara:after {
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
  }
</style>
