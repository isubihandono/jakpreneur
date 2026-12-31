<template>
  <div id="pilih-kriteria" class="px-4 pb-4">
    <div class="kurasi-kriteria mt-3">
      <ve-loading :active="loading" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading>
      <b-tabs
        small
        id="tabs-kriteria"
        class="mt-5"
        align="center"
        active-tab-class="act-custom"
      >
        <b-tab
          title="2. Pilih Jenis Usaha"
          :active="step == 1"
          @click="selectTab(1)"
        >
          <jenis-usaha @selected="onSelectJenisUsaha"></jenis-usaha>
          <b-alert show variant="info" class="mb-0">
            <div class="fs-sm">
              <i class="fe fe-info"></i>
              Pilih Jenis Usaha yang sesuai dari produk terpilih sebelumnya
            </div>
          </b-alert>
        </b-tab>
        <b-tab
          title="3. Kriteria Kurasi Produk"
          :disabled="selectedJenisUsaha == null"
          :active="step == 2"
          @click="selectTab(2)"
        >
          <kurasi-quest :items="kriterias" @selected="onSelectKriteria"></kurasi-quest>
        </b-tab>
      </b-tabs>
      <div class="d-flex justify-content-between mt-3">
        <div>
          <b-button
            variant="jakpreneur"
            class="nav-btn"
            v-if="step != 1"
            @click="onPrev"
          >Sebelumnya</b-button>
        </div>
        <div>
          <b-button
            variant="jakpreneur"
            class="nav-btn"
            v-if="step != lastStep"
            :disabled="!canNextStep"
            @click="onNext"
          >Selanjutnya</b-button>
          <b-button
            variant="jakpreneur"
            class="nav-btn"
            v-if="step == lastStep"
            @click="onSubmit"
          >Submit</b-button>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
export default {
  name: 'StepTerbuka',
  components: {
    JenisUsaha: () =>
      import(/* webpackChunkName: "admin-ref" */ '@/backend/views/kurasi/peserta/step/__JenisUsaha'),
    KurasiQuest: () =>
      import(/* webpackChunkName: "admin-ref" */ '@/backend/views/kurasi/peserta/step/__KurasiQuest'),
  },
  props: {
    selectedProduk: {
      type: Object,
      default: () => {}
    },
    peserta: {
      type: Object,
      default: () => {}
    },
    kurasi: {
      type: [String, Number],
      default: null
    }
  },
  data() {
    return {
      loading: false,
      model: {
        kriteria: []
      },
      step: 1,
      lastStep: 2,
      // selectedProduk: null,
      selectedJenisUsaha: null,
      selectedKriteria: [],
    }
  },
  computed: {
    canNextStep() {
      if(this.step == 1 && this.selectedProduk) return true
      if(this.step == 2 && this.selectedJenisUsaha) return true
      return false
    },
    kriterias() {
      return this.selectedJenisUsaha ? this.selectedJenisUsaha.details : []
    }
  },
  watch: {
    selectedJenisUsaha(o, n) {
      this.selectedKriteria = []
      this.model.kriteria = []
    }
  },
  methods: {
    selectTab(tab) {
      this.step = tab
    },
    onPrev() {
      this.step = this.step-1
    },
    onNext() {
      if(this.step == 1 && !this.selectedProduk) return false
      this.step = this.step+1
    },
    // onSelectProduct(produk) {
    //   this.selectedProduk = produk
    // },
    onSelectJenisUsaha(jenis) {
      this.selectedJenisUsaha = jenis
    },
    onSelectKriteria(kriteria) {
      this.selectedKriteria = kriteria
    },
    onBeforeSubmit() {
      let vm = this
      vm.model.kriteria = vm.selectedKriteria.sort()
    },
    afterSubmit() {
      setTimeout(() => {
        // this.selectedProduk = null
        // this.selectedJenisUsaha = null
        // this.selectedKriteria = []
        this.$emit('close-modal')
        this.loading = false
      }, 250);
    },
    async onSubmit() {
      let vm = this
      this.loading = true

      vm.onBeforeSubmit()

      let action = this.$app.route('admin.peserta-kurasi.update', {id:vm.selectedProduk.slug_path})
      let formData = this.$app.objectToFormData(this.model)

      try {
        let { data } = await this.$http.post(action, formData)
        this.$app.noty[data.status](data.message)
        this.afterSubmit()
      } catch (error) {
        if (error.response.status === 419) {
          this.$app.error('auth session has expire, refreshing the page...')
          windows.location.href = '/login'
          return
        }
        this.loading = false
        this.$app.error(error)
      }
    },
  }
}
</script>

<style lang="scss">
#pilih-kriteria {
  .selected-kurasi {
    .w-selected-produk {
      padding: .5rem;
      .selected-produk {
        padding: .8rem;
        border-radius: .6rem;
        transition: all ease-in .3s;
        box-shadow: rgba(0, 0, 0, 0.06) 0px 1px 8px 1px;
      }
    }
  }

  .nav-btn {
    border-radius: .8rem !important;
  }

  #tabs-kriteria {
    .nav-tabs {
      .nav-link {
        transition: all ease-in .2s;
        &.active {
          background: #f46a46;
          color: #fff;
          border: 1px solid #f46a46;
          border-radius: .8rem .8rem 0 0;
          margin: 0 .4rem;
        }
        &:hover {
          border-radius: .8rem .8rem 0 0;
        }
      }
    }
    // .tab-content {
    //   border-radius: .6rem;
    // }
  }
}
</style>
