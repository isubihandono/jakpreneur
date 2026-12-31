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
        <permohonan
          :idSertifikasi="id"
          class="mt-n5"
          :pages="pages"
        ></permohonan>
      </template>
      <template v-if="currentStep == 2">
        <pembayaran :idSertifikasi="id" :pages="pages"></pembayaran>
      </template>
      <template v-if="currentStep == 3">
        <sertifikat :idSertifikasi="id" :pages="pages"></sertifikat>
      </template>

    </div>
  </div>
</template>

<script>
import WizardStep from '@/backend/components/Plugins/stepper/WizardStepNew'
import permohonan from './parts/PermohonanMerkForm.vue'
import pembayaran from './parts/PembayaranForm.vue'
import sertifikat from './parts/SertifikatForm.vue'
export default {
  name: 'PenilaianSertifikasiMerk',
  components: {
    WizardStep,
    permohonan,
    pembayaran,
    sertifikat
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
          title: '1. Permohonan HAKI Merk'
        },
        {
          id: 2,
          title: '2. Pembayaran HAKI Merk'
        },
        {
          id: 3,
          title: '3. Sertifikat HAKI Merk'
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
