<template>
  <b-row>
    <b-col lg="3">
      <div class="fw-600 blck mb-3 mt-n1">Peserta</div>
      <b-card>
        <div class="d-flex justify-content-start align-content-center">
          <div class="dashb-icon text-primary align-self-center">
            <fa-icon icon="user"></fa-icon>
          </div>
          <div class="pl-3 align-self-center flex-grow-1">
            <div class="content-dashboard fw-600">
              <div class="total-peserta mb-0">{{ stats.peserta.all }} <span class="title-suffix">Orang</span></div>
            </div>
            <div class="title small text-muted">Jumlah</div>
          </div>
        </div>
      </b-card>
    </b-col>
    <b-col lg="3">
      <div class="fw-600 blck mb-3 mt-n1">&nbsp;</div>
      <b-card>
        <div class="d-flex justify-content-start align-content-center">
          <div class="dashb-icon text-primary align-self-center">
            <fa-icon icon="user-clock"></fa-icon>
          </div>
          <div class="pl-3 align-self-center flex-grow-1">
            <div class="content-dashboard fw-600">
              <div class="total-peserta mb-0">{{ stats.peserta.waiting }} <span class="title-suffix">Orang</span></div>
            </div>
            <div class="title small text-muted">Waiting List</div>
          </div>
        </div>
      </b-card>
    </b-col>
    <b-col lg="3">
      <div class="fw-600 blck mb-2">Produk</div>
      <b-card>
        <div class="d-flex justify-content-start align-content-center">
          <div class="dashb-icon text-primary align-self-center">
            <fa-icon icon="box"></fa-icon>
          </div>
          <div class="pl-3 align-self-center flex-grow-1">
            <div class="content-dashboard fw-600">
              <div class="total-peserta mb-0">{{ stats.produk.all }} <span class="title-suffix">Produk</span></div>
            </div>
            <div class="title small text-muted">Jumlah Produk</div>
          </div>
        </div>
      </b-card>
    </b-col>
    <b-col lg="3">
      <div class="fw-600 blck mb-3 mt-n1">&nbsp;</div>
      <b-card>
        <div class="d-flex justify-content-start align-content-center">
          <div class="dashb-icon text-success align-self-center">
            <fa-icon icon="box"></fa-icon>
          </div>
          <div class="pl-3 align-self-center flex-grow-1">
            <div class="content-dashboard fw-600">
              <div class="total-peserta mb-0">{{ stats.produk.currated }} <span class="title-suffix">Produk</span></div>
            </div>
            <div class="title small text-muted">Produk Terkurasi</div>
          </div>
        </div>
      </b-card>
    </b-col>
  </b-row>
</template>

<script>
export default {
  name: 'KurasiStats',
  props: {
    tahun: {
      type: [Number,String],
      default: null
    },
  },
  data() {
    return {
      loading: false,
      stats: {
        peserta: {
          all: 0,
          waiting: 0
        },
        produk: {
          all: 0,
          currated: 0
        }
      },
    }
  },
  watch: {
    tahun(newVal) {
      this.fetchData()
    }
  },
  created() {
    this.fetchData()
  },
  methods: {
    async fetchData() {
      let vm = this
      vm.loading = true
      this.$http.get(
        route('admin.dashboard-kurasi.statistik', {
          tahun: this.tahun
        })
      ).then(data => {
        vm.stats = data.data
      }).catch(error => {
        vm.$app.error(error)
      }).finally(()=> vm.loading = false)
    }
  }
}
</script>

<style>

</style>
