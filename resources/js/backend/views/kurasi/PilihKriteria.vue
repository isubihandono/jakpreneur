<template>
  <div id="pilih-kriteria">
    <div class="peserta-kurasi-infos">
      <b-row>
        <b-col cols="3">
          <div class="fs-nano fw-600">Nama Peserta</div>
          <div class="fs-sm">{{ peserta.nama }}</div>
          <div class="fs-nano fw-600 mt-2">NIK</div>
          <div class="fs-sm">{{ peserta.nik }}</div>
        </b-col>
        <b-col cols="3">
          <div class="fs-nano fw-600">Email</div>
          <div class="fs-sm">{{ peserta.email }}</div>
          <div class="fs-nano fw-600 mt-2">Ponsel</div>
          <div class="fs-sm">{{ peserta.ponsel }}</div>
        </b-col>
        <b-col cols="6">
          <template v-if="selectedProduk">
            <div class="fs-nano fw-600">Produk Yang Akan Dikurasi</div>
            <div class="d-flex my-2">
              <div class="img-produk">
                <b-img :src="selectedProduk.image" class="rounded" width="55px"></b-img>
              </div>
              <div class="produk-details px-3">
                <div class="fs-sm">{{ selectedProduk.nama_produk }}</div>
                <div class="fw-600">Rp. {{ selectedProduk.harga_asli | separator }}</div>
                <template v-if="selectedJenisUsaha">
                  <div class="fs-nano">{{ selectedJenisUsaha.nama }}</div>
                </template>
              </div>
            </div>
          </template>
        </b-col>
      </b-row>
    </div>
    <hr>
    <div class="kurasi-kriteria mt-3">
      <!-- <div class="fw-600 fs-xl pl-2"><i class="fe fe-list mr-1"></i> Pilih Kriteria</div> -->
      <ve-loading :active="loading" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading>
      <b-tabs
        small
        id="tabs-kriteria"
        class="mt-5"
        align="center"
        active-tab-class="act-custom"
      >
        <b-tab
          title="1. Pilih Produk"
          :active="step == 1"
          @click="selectTab(1)"
        >
          <produk ref="produk" :peserta="peserta" :kurasi="kurasi" @selected="onSelectProduct"></produk>
          <b-alert show variant="info" class="mb-0">
            <div class="fs-sm">
              <i class="fe fe-info"></i>
              Pilih Salah Satu Produk Yang Akan dikurasi
              <div class="fs-nano mt-2">
                <div>Produk yang ditampilkan hanya produk yang memiliki foto produk yang sudah <i class="fw-600">Terverifikasi</i></div>
                <div>Jika produk terdapat status <i class="fw-600">Menunggu</i>, <i class="fw-600">Tervalidasi</i>, <i class="fw-600">Ditolak</i> produk tersebut tidak dapat dipilih lagi</div>
                <div><span class="fw-600">Menunggu : </span>Status produk <i>dalam pengajuan</i> kurasi</div>
                <div><span class="fw-600">Tervalidasi : </span>Status produk sudah <i>tervalidasi</i> oleh kasatpel</div>
                <div><span class="fw-600">Ditolak : </span>Status produk sudah <i>tertolak</i> oleh kasatpel</div>
              </div>
            </div>
          </b-alert>
        </b-tab>
        <b-tab
          title="2. Pilih Jenis Usaha"
          :disabled="selectedProduk == null"
          :active="step == 2"
          @click="selectTab(2)"
          v-if="!produkOnly"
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
          :active="step == 3"
          @click="selectTab(3)"
          v-if="!produkOnly"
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
            v-if="step != lastStep && !produkOnly"
            :disabled="!canNextStep"
            @click="onNext"
          >Selanjutnya</b-button>
          <b-button
            variant="jakpreneur"
            class="nav-btn"
            :disabled="!canNextStep"
            v-if="step == lastStep"
            @click="onSubmit"
          >Submit</b-button>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import enc from '@/backend/mixins/enc'
export default {
  name: 'PilihKriteria',
  components: {
    Produk: () =>
      import(/* webpackChunkName: "admin-ref" */ '@/backend/views/kurasi/peserta/step/__Produk'),
    JenisUsaha: () =>
      import(/* webpackChunkName: "admin-ref" */ '@/backend/views/kurasi/peserta/step/__JenisUsaha'),
    KurasiQuest: () =>
      import(/* webpackChunkName: "admin-ref" */ '@/backend/views/kurasi/peserta/step/__KurasiQuest'),
  },
  mixins: [enc],
  props: {
    peserta: {
      type: Object,
      default: () => {}
    },
    kurasi: {
      type: [String, Number],
      default: null
    },
    produkOnly: {
      type: Boolean,
      default: false
    },
  },
  data() {
    return {
      loading: false,
      model: {
        peserta_id: null,
        kurasi_id: null,
        produk_id: null,
        kriteria: []
      },
      step: 1,
      lastStep: 3,
      selectedProduk: null,
      selectedJenisUsaha: null,
      selectedKriteria: [],
    }
  },
  computed: {
    canNextStep() {
      if(this.produkOnly) {
        return this.step == 1 && this.selectedProduk
      }
      if(this.step == 1 && this.selectedProduk) return true
      if(this.step == 2 && this.selectedJenisUsaha) return true
      if(this.step == 3 && this.selectedKriteria.length) return true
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
  mounted() {
    if(this.produkOnly) {
      this.lastStep = 1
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
    onSelectProduct(produk) {
      this.selectedProduk = produk
    },
    onSelectJenisUsaha(jenis) {
      this.selectedJenisUsaha = jenis
    },
    onSelectKriteria(kriteria) {
      this.selectedKriteria = kriteria
    },
    onBeforeSubmit() {
      let vm = this
      vm.model.peserta_id = vm.peserta.id,
      vm.model.kurasi_id = vm.kurasi,
      vm.model.produk_id = vm.selectedProduk.id,
      vm.model.kriteria = vm.selectedKriteria.sort()

      // this.encryptParams(JSON.stringify(perizinan))
      vm.model.extras = this.encryptParams(JSON.stringify({
        ponsel: vm.peserta.ponsel,
        nama: vm.peserta.nama,
        produk: vm.selectedProduk.nama_produk
      }))
    },
    afterSubmit() {
      this.$refs.produk.fetchProduk()

      setTimeout(() => {
        this.$refs.produk.reset()
        this.selectedProduk = null
        this.selectedJenisUsaha = null
        this.selectedKriteria = []
        this.step = 1
        this.loading = false
      }, 250);
    },
    async onSubmit() {
      let vm = this
      this.loading = true

      vm.onBeforeSubmit()
      let params = !vm.$app.user.is_peserta ? {peserta:vm.peserta.slug_path} : {peserta:vm.peserta.slug_path, ref:'peserta'}

      let action = this.$app.route('admin.peserta-kurasi.save', params)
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
