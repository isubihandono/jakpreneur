<template>
  <div>
    <section v-if="$app.can_register" class="daftar py-4" style="height: auto;">
      <div class="container">
        <Register v-if="ready"></Register>
      </div>
    </section>
    <section v-else class="fullscreen daftar" style="height: auto;">
      <p class="display-4 p-4 text-center">
        Registrasi Mandiri Peserta Program Jakpreneur Ditutup!
        <br /> Untuk informasi coba hubungi SKPD terdekat.
      </p>
    </section>

    <b-modal
      id="modal-pendaftaran-peserta"
      class="pendaftaran-peserta"
      v-model="popup.about"
      size="xl"
      centered
      no-close-on-backdrop
      no-close-on-esc
      hide-header
      hide-footer
    >
      <div class="the-slider mb-4">
        <b-carousel
          id="carousel-utama-pendaftaran"
          :interval="2500"
        >
          <b-carousel-slide>
            <template v-slot:img>
              <b-card-group>
                <b-card img-src="/images/01galeri.jpg" overlay></b-card>
                <b-card img-src="/images/02galeri.jpg" overlay></b-card>
                <b-card img-src="/images/03galeri.jpg" overlay></b-card>
              </b-card-group>
            </template>
          </b-carousel-slide>
          <b-carousel-slide>
            <template v-slot:img>
              <b-card-group>
                <b-card img-src="/images/04galeri.jpg" overlay></b-card>
                <b-card img-src="/images/05galeri.jpg" overlay></b-card>
                <b-card img-src="/images/01galeri.jpg" overlay></b-card>
              </b-card-group>
            </template>
          </b-carousel-slide>
        </b-carousel>
      </div>
      <div class="title-hello">
        <h3 class="text-center text-orange text-alergian text-wrap mt-2" style="font-family: Heart-Blues !important; letter-spacing: 3px !important;">
          Selamat datang Sobat Jakpreneur
        </h3>
      </div>
      <wizard-step
        :steps="pages"
        :current-step="currentStep"
        ref="wizardStep"
        label-size="1rem"
        :no-label="isMobile ? true : false"
      >
      </wizard-step>
      <keep-alive>
        <component
          :is="selectedComponent"
          :selected-page="currentStep"
          :pages="pages"
          :page-name="pageName"
          @nextPage="nextPage()"
          @clickStep="clickStep"
        ></component>
      </keep-alive>

      <div class="mt-4">
        <b-button
          type="button"
          v-if="currentStep === 1"
          class="float-left btn-rounded btn-sm"
          size="md"
          @click="homePage()"
          variant="jakpreneur"
        >
          <i class="fe fe-home"></i> Kembali
        </b-button>
        <b-button
          type="button"
          class="float-left mr-1 btn-rounded btn-sm btn-next-prev"
          v-if="currentStep !== firstStep && currentStep !== 1"
          size="md"
          @click="prevPage()"
        >
          <i class="fe fe-chevron-left"></i> Sebelumnya</b-button>
        <b-button
          type="button"
          class="float-right btn-rounded btn-sm btn-next-prev"
          v-if="currentStep !== lastStep"
          size="md"
          @click="nextPage()"
        >Selanjutnya<i class="fe fe-chevron-right"></i></b-button>
        <b-button
          type="button"
          class="float-right btn-rounded btn-sm btn-finish"
          v-if="currentStep === lastStep"
          size="md"
          variant="jakpreneur"
          @click="goRegister()"
        >Yuk Daftar<i class="fe fe-chevron-right"></i></b-button>
      </div>
    </b-modal>
  </div>
</template>

<script>
import WizardStep from '@/backend/components/Plugins/stepper/WizardStepNew'
import WhatIsJakpreneur from '@/frontend/views/register/WhatIsJakpreneur.vue'
import Register from '@/frontend/views/register/Register.vue'

export default {
  name: 'PreRegister',
   components: {
    WizardStep,
    WhatIsJakpreneur,
    Register
  },
  data() {
    return {
      popup: {
        about: true
        // about: false
      },
      selectedComponent: 'WhatIsJakpreneur',
      pages: [
        {
          id: 1,
          title: 'Apa itu Jakpreneur?',
          icon: 'fe-user'
        },
        {
          id: 2,
          title: 'Manfaat Menjadi Anggota Jakpreneur?',
          icon: 'fe-book'
        },
        {
          id: 3,
          title: 'Syarat Menjadi Anggota Jakpreneur?',
          icon: 'fe-trending-up'
        },
      ],
      currentStep: 1,
      pageName: null,
      // ready: true
      ready: false
    }
  },
  computed: {
    firstStep: function () {
      return _.first(this.pages).id
    },
    lastStep: function () {
      return _.last(this.pages).id
    },
    doneStep: function () {
      return _.last(this.pages).id
    },
    isMobile() {
      if(this.$mq=='tablet' || this.$mq=='mobile') {
        return true;
      }
      return false;
    }
  },
  methods: {
    clickStep(step) {
      this.currentStep = step
    },
    async nextPage() {
      const vm = this
      let error = vm.$validator.validate()
      error.then((result) => {
        if (result) {
          if (vm.currentStep) {
            vm.currentStep = vm.currentStep + 1
            const name = _.filter(vm.pages, ['id', vm.currentStep]).pop()
            vm.pageName = name.title
          }
        }
      })
    },
    async prevPage() {
      if (this.currentStep != this.firstStep) {
        this.currentStep = this.currentStep - 1
        const name = await _.filter(this.pages, ['id', this.currentStep]).pop()
        this.pageName = name.title
      }
    },
    goRegister() {
      this.popup.about = false
      this.ready = true
    },
    homePage() {
      this.$router.push('/')
    },
  }
}
</script>

<style lang="scss">
#carousel-utama-pendaftaran {
  .carousel-inner {
    max-height: 285px !important;
  }
}
.btn-next-prev {
  background-color: #fff !important;
  color: #f46a46 !important;
  border: 1px solid #f46a46 !important;

  &:hover {
    background-color: #f46a46 !important;
    color: #fff !important;
  }
}
.btn-finish {
  &:hover {
    background-color: #fff !important;
    color: #f46a46 !important;
    border: 1px solid #f46a46 !important;
  }
}
</style>
