<template>
  <div>
    <section class="section-kolaborator">
      <div class="logo-kolaborator">
        <b-img-lazy :src="kolaborator.logo" fluid alt="Image" width="135px"></b-img-lazy>
      </div>
      <div class="desc-kolaborator">
        {{ kolaborator.description }}
      </div>
      <div class="maskot-female"></div>
    </section>
    <!-- </b-modal> -->
  </div>
</template>

<script>
export default {
  name: 'ModalKolaborator',
  props: {
    kolaborator:{},
  }
}
</script>

<style>
.section-kolaborator {
  background-image: url('/assets/jakpreneur/bg-round.png');
  background-size: contain;
  background-repeat: no-repeat;
  padding-bottom: 0 !important;
  border-radius: 1rem;
}
.logo-kolaborator {
  position: relative;
  top: -1.5rem;
  margin: auto;
  text-align: center;
}
.maskot-female {
  background-image: url('/assets/jakpreneur/maskot-female-half.png');
  background-size: contain;
  background-repeat: no-repeat;
  min-height: 225px;
  background-position: left bottom;
  overflow: hidden;
}
.desc-kolaborator {
  color: #000;
  border: 3px solid #8CC052;
  background: #fff;
  font-weight: 600;
  border-radius: 1.5rem;
  padding: 1rem 1.2rem;
  position: absolute;
  font-size: 1.1rem;
  margin: 0 2rem 0 12rem;
  display: flex;
  flex-direction: column;
}

.desc-kolaborator:before {
  content: "";
  width: 0px;
  height: 0px;
  position: absolute;
  border-left: 10px solid transparent;
  border-right: 10px solid #8CC052;
  border-top: 10px solid transparent;
  border-bottom: 10px solid transparent;
  left: -23px;
  top: 40%;
}

.desc-kolaborator:after {
  content: "";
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
#modal-kolaborator .modal-header {
  border-bottom: none !important;
  border-radius: 1.2rem !important
}
#modal-kolaborator .modal-body {
  padding: 0 !important
}
#modal-kolaborator .modal-content {
  border: none !important;
  border-radius: 1.2rem !important
}
</style>
