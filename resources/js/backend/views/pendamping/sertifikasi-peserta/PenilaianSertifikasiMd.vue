<template>
  <div class="merk">
    <div id="formMerk" class="form-merk">
      <wizard-step
        :steps="pages"
        :current-step="currentStep"
        ref="wizardStep"
        :no-label="isMobile ? true : false"
      >
      </wizard-step>
      <template v-if="currentStep == 1">
        <cppob :idSertifikasi="id" class="mt-n5" :pages="pages"></cppob>
      </template>
      <template v-if="currentStep == 2">
        <uji-lab :idSertifikasi="id" :pages="pages"></uji-lab>
      </template>
      <template v-if="currentStep == 3">
        <pembayaran-pnpb :idSertifikasi="id" :pages="pages"></pembayaran-pnpb>
      </template>
      <template v-if="currentStep == 4">
        <nie :idSertifikasi="id" :pages="pages"></nie>
      </template>
      <template v-if="currentStep == 5">
        <sertifikat-md :idSertifikasi="id" :pages="pages"></sertifikat-md>
      </template>

    </div>
  </div>
</template>

<script>
import WizardStep from '@/backend/components/Plugins/stepper/WizardStepNew'
import cppob from './parts/Cppob.vue'
import UjiLab from './parts/UjiLab.vue'
import PembayaranPnpb from './parts/PembayaranPnpb.vue'
import Nie from './parts/Nie.vue'
import SertifikatMd from './parts/SertifikatMd.vue'
export default {
  name: 'PenilaianSertifikasiMd',
  components: {
    WizardStep,
    cppob,
    UjiLab,
    PembayaranPnpb,
    Nie,
    SertifikatMd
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
          title: '1. CPPOB'
        },
        {
          id: 2,
          title: '2. Uji Laboratorium'
        },
        {
          id: 3,
          title: '3. Pembayaran PNPB'
        },
        {
          id: 4,
          title: '4.Penerbitan NIE'
        },
        {
          id: 5,
          title: '5. Penerbitan Sertifikat'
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
#formMerk {
  &.form-merk {
    box-shadow: 0 0 25px rgba(0, 0, 0, 0.1);
    padding-bottom: 0;
    transition: all 0.3s ease;
    border-radius: 0.9rem;
    // min-height: 650px;
  }
}
</style>
