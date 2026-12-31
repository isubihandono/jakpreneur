<template>
  <div class="dashboard-components">
    <div class="d-flex justify-content-start align-content-center">
      <div class="dashb-icon sm text-info align-self-center">
        <fa-icon icon="sort-numeric-up"></fa-icon>
      </div>
      <div class="pl-3 align-self-center flex-grow-1">
        <div class="title">Statistik Status Pengajuan Peserta</div> 
      </div>
    </div>
    <div class="gender d-flex flex-column mt-4">
      <loading
        v-if="loading"
        :loading="loading"
        :counts="8"
        width="400"
        height="295"
        type="dashboard-wilayah"
      >
      </loading>
      <template v-else>
        <b-table bordered :items="items" :fields="fields">
          <template slot="nm_status" slot-scope="row">
            <span>Belum Proses</span>
          </template></b-table
        >
      </template>
    </div>
  </div>
</template>

<script>
import enc from '@/backend/mixins/enc'

export default {
  name: 'Umur',
  components: {
    Loading: () => import('@/backend/components/Loading.vue')
  },
  mixins: [enc],
  data() {
    return {
      fields: [
        {
          key: 'nama_status',
          label: 'Status Pengajuan',
          class: 'text-left'
        },
        {
          key: 'jumlah',
          label: 'Jumlah',
          class: 'text-right'
        }
      ],
      items: [],
      loading: false
    }
  },
  created() {
    this.fetchData()
  },
  methods: {
    async fetchData() {
      this.loading = true
      this.$http
        .get(route('admin.dashboard.status_pengajuan'))
        .then(data => {
          this.items = data.data
        })
        .catch(error => {
          this.$app.error(error)
        })
        .finally(() => (this.loading = false))
    },
    async pilihUmur(item) {
      let umur = item.split(' ').join('')
      let split,
        params = null
      if (umur.length == 5) {
        split = umur.split('-')
        params = { min: split[0], max: split[1] }
      } else {
        split = umur.split('+').join('')
        params = { min: split }
      }
      const encParam = this.encryptParams(JSON.stringify(params))
      this.$router.push({
        name: 'dashboard_umur_detail',
        params: { umur: encParam }
      })
    }
  }
}
</script>

<style lang="scss">
.w-25 {
  width: 25%;
}

.centering-label {
  position: relative;
  top: -22px;
}
</style>
