<template>
  <div class="register">
    <div id="formRegister" class="form-register">
      <wizard-step
        :steps="pages"
        :current-step="currentStep"
        ref="wizardStep"
        :no-label="isMobile ? true : false"
      >
      </wizard-step>
      <template v-if="currentStep == 1">
        <sttd :idSertifikasi="id" class="mt-n5" :pages="pages"></sttd>
      </template>
      <template v-if="currentStep == 2">
        <lph :idSertifikasi="id" :pages="pages"></lph>
      </template>
      <template v-if="currentStep == 3">
        <sfk :idSertifikasi="id" :pages="pages"></sfk>
      </template>
      <template v-if="currentStep == 4">
        <pkh :idSertifikasi="id" :pages="pages"></pkh>
      </template>
      <template v-if="currentStep == 5">
        <sh :idSertifikasi="id" :pages="pages"></sh>
      </template>
      <!-- <div class="d-flex justify-content-between mb-3">
        <b-button type="button" variant="success" size="md" @click="nextPage()"
          >NEXT<i class="fe fe-chevron-right"></i
        ></b-button>
      </div> -->
    </div>
  </div>
</template>

<script>
import WizardStep from '@/backend/components/Plugins/stepper/WizardStepNew'
import sttd from './parts/SttdForm.vue'
import lph from './parts/Lph.vue'
import sfk from './parts/SfkForm.vue'
import pkh from './parts/PkhForm.vue'
import sh from './parts/ShForm.vue'
export default {
  name: 'PenilaianSertifikasi',
  components: {
    WizardStep,
    sttd,
    lph,
    sfk,
    pkh,
    sh
  },
  props: {
    id: {
      type: String
    }
  },
  data() {
    return {
      pages: [
        {
          id: 1,
          title: '1. STTD'
        },
        {
          id: 2,
          title: '2. LPH'
        },
        {
          id: 3,
          title: '3. Sidang Fatwa Komisi'
        },
        {
          id: 4,
          title: '4. Penerbitan Ketetapan Halal'
        },
        {
          id: 5,
          title: '5. Sertifikat Halal'
        }
      ],
      currentStep: null
    }
  },
  created() {
    this.getCurrenstep()
  },
  methods: {
    async getCurrenstep() {
      vm.$http
        .get(
          vm.$app.route('admin.facility.getStep', {
            id: this.id
          })
        )
        .then(res => {
          this.currentStep = res.data
        })
    }
  }
}
</script>

<style lang="scss" scoped>
#formRegister {
  &.form-register {
    box-shadow: 0 0 25px rgba(0, 0, 0, 0.1);
    padding-bottom: 0;
    transition: all 0.3s ease;
    border-radius: 0.9rem;
    // min-height: 650px;
  }
}
</style>
