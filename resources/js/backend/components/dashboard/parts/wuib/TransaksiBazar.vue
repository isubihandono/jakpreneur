<template>
  <div class="dashboard-components">
    <b-card-title>
      <div class="d-flex justify-content-start align-content-center">
        <div class="dashb-icon sm text-secondary align-self-center">
          <i class="fe fe-shopping-bag"></i>
        </div>
        <div class="pl-3 align-self-center flex-grow-1">
          <div class="h5 mb-0 title">RINCIAN DATA PELATIHAN WUIB</div>
        </div>
        <div class="d-flex flex-row-reverse" v-if="!$app.user.is_admin_bpk">
          <b-dropdown
            size="sm"
            class="mt-n1 mb-0"
            right
            no-caret
            variant="link"
            toggle-class="text-decoration-none"
          >
            <template slot="text">
              <span v-b-tooltip.hover title="Export">
                <i class="fe fe-more-vertical"></i>
              </span>
            </template>
            <b-dropdown-item-button>
              <span> <i class="fe fe-download"></i> Export </span>
            </b-dropdown-item-button>
          </b-dropdown>
        </div>
      </div>
    </b-card-title>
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
          <template slot="jumlah" slot-scope="row">
            {{ row.item.jumlah | currency }}
          </template>
        </b-table>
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
          key: 'nama_pelatihan',
          label: 'Nama Pelatihan',
          class: 'text-left'
        },
        {
          key: 'tanggal_mulai_pelatihan',
          label: 'Tanggal Pelatihan',
          class: 'text-left'
        },
                {
          key: 'nama',
          label: 'SKPD Penyelenggara',
          class: 'text-left'
        },
        {
          key: 'kuota_peserta',
          label: 'Kuota Peserta',
          class: 'text-left'
        },
        {
          key: 'jumlah_peserta',
          label: 'Jumlah Peserta',
          class: 'text-left'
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
        .get(route('admin.dashboard.peserta_wuib_event'))
        .then(data => {
          this.items = data.data
        })
        .catch(error => {
          this.$app.error(error)
        })
        .finally(() => (this.loading = false))
    }
    // async pilihUmur(item) {
    //   let umur = item.split(' ').join('')
    //   let split,
    //     params = null
    //   if (umur.length == 5) {
    //     split = umur.split('-')
    //     params = { min: split[0], max: split[1] }
    //   } else {
    //     split = umur.split('+').join('')
    //     params = { min: split }
    //   }
    //   const encParam = this.encryptParams(JSON.stringify(params))
    //   this.$router.push({
    //     name: 'dashboard_umur_detail',
    //     params: { umur: encParam }
    //   })
    // }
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
