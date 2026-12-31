<template>
  <div class="statistik-verifikasi-kategori">
    <b-card body-class="p-2" class="filter-status small">
      <div class="filter-status--title">Filter</div>
      <div class="row filter-status--group">
        <b-col lg="3" class="group-item">
          <div class="title">Kategori Pemasaran</div>
          <b-form-select
            v-model="model.kategori"
            :options="optKategori"
            size="sm"
            class="mt-2"
            value-field="id"
            text-field="nama"
          >
            <template slot="first">
              <option :value="null" selected>Pilih Kategori</option>
            </template>
          </b-form-select>
        </b-col>
        <!-- JBL, etc -->
        <b-col lg="3" class="group-item">
          <div class="title">Status</div>
          <b-form-select
            v-model="model.status"
            :options="optStatus"
            size="sm"
            class="mt-2"
          >
            <template slot="first">
              <option :value="null" selected>Pilih Status</option>
            </template>
          </b-form-select>
        </b-col>
        <b-col lg="6" class="group-item" v-if="$app.user.is_super_admin">
          <div class="title">SKPD</div>
          <v-multiselect
            class="mt-2 size-sm"
            v-model="skpdSelected"
            @input="updateSelected"
            :options="optSkpd"
            :multiple="false"
            :close-on-select="true"
            :clear-on-select="false"
            placeholder="Pilih SKPD"
            :allow-empty="false"
            track-by="nama"
            label="nama"
            name="nama"
            @search-change="onSearchSkpd"
            required
          >
            <template slot="loading">
              <ve-loading :active="loadingSkpd" :is-full-screen="false" spinner="spinner" color="#f46a46" size="35"></ve-loading>
            </template>
            <template slot="noResult">Data tidak ditemukan</template>
          </v-multiselect>
        </b-col> <!-- admin pusat only -->
      </div>
    </b-card>
    <b-row class="small statistik">
      <b-col lg="3">
        <b-card body-class="p-4" class="statistik--wrapper">
          <div class="stat-wrapper stat-wrapper--white">
            <loading
              v-if="loading"
              :loading="loading"
              :counts="1"
              width="70"
              height="22"
              type="statistik-total">
            </loading>
            <template v-else>
              <div class="d-flex flex-column align-items-start p-1">
                <div class="label-left">
                  <div class="h4 font-weight-500">
                    Total Katalog
                  </div>
                </div>
                <div class="label-right text-left mt-1">
                  <h2 class="mb-0 jakpreneur-color">{{ statistik.total_katalog | numeral('0,0.') }}</h2>
                </div>
                <div class="small-label">Produk</div>
              </div>
            </template>
          </div>
        </b-card>
      </b-col>
      <b-col lg="3">
        <b-card body-class="p-4" class="statistik--wrapper">
          <loading
            v-if="loading"
            :loading="loading"
            :counts="1"
            width="70"
            height="22"
            type="statistik">
          </loading>
          <template v-else>
            <stat
              :jumlah="statistik.terverifikasi"
              :max-value="statistik.total_katalog"
              title="Terverifikasi"
              icon="check"
              bg-color="green"
              group-label=""
            ></stat>
          </template>
        </b-card>
      </b-col>
      <b-col lg="3">
        <b-card body-class="p-4" class="statistik--wrapper">
          <loading
            v-if="loading"
            :loading="loading"
            :counts="1"
            width="70"
            height="22"
            type="statistik">
          </loading>
          <template v-else>
            <stat
              :jumlah="statistik.belum_terverifikasi"
              :max-value="statistik.total_katalog"
              title="Belum Terverifikasi"
              icon="circle-notch"
              bg-color="dark-gray"
              group-label=""
            ></stat>
          </template>
        </b-card>
      </b-col>
      <b-col lg="3">
        <b-card body-class="p-4" class="statistik--wrapper">
          <loading
            v-if="loading"
            :loading="loading"
            :counts="1"
            width="70"
            height="22"
            type="statistik">
          </loading>
          <template v-else>
            <stat
              :jumlah="statistik.ditolak"
              :max-value="statistik.total_katalog"
              title="Ditolak"
              icon="times"
              bg-color="red"
              group-label=""
            ></stat>
          </template>
        </b-card>
      </b-col>
    </b-row>
  </div>
</template>

<script>
export default {
  name: "StatistikVerifikasiKatalog",
  components: {
    Stat: () => import('@/backend/components/dashboard/parts/Stat.vue'),
    Loading: () => import('@/backend/components/Loading.vue'),
  },
  data() {
    return {
      loading: false,
      loadingSkpd: false,
      loadingKategori: false,
      statistik: {
        total_katalog: 0,
        terverifikasi: 0,
        belum_terverifikasi: 0,
        ditolak: 0,
      },
      model: {
        kategori: null,
        status: null,
        skpd: null
      },
      skpdSelected: {},
      optKategori: [],
      optSkpd: [],
      optStatus: [
        { value: 1, text: 'Terverifikasi' },
        { value: 0, text: 'Belum Diverifikasi' },
        { value: 2, text: 'Ditolak' },
      ],
      args: {}
    }
  },
  watch: {
    'model.kategori': function(vNew, vOld) {
      this.args.kategori = vNew
    },
    'model.status': function(vNew, vOld) {
      this.args.status = vNew
    },
    'model.skpd': function(vNew, vOld) {
      this.args.skpd = vNew
    },
    model: {
      handler: function(newVal) {
        this.$emit('onFilter', newVal)
      },
      deep: true
    }
  },
  async created() {
    this.fetchData()
    this.getKategori()
    await this.onSearchSkpd(null,true)
  },
  methods: {
    async fetchData() {
      this.loading = true
      try {
        let { data } = await this.$http.get(
          this.$app.route(`admin.dashboard.statistik_katalog`, this.args)
        )
        this.statistik = data
        this.loading = false
      } catch (error) {
        this.loading = false
        this.$app.error(error)
      }
    },
    async getKategori() {
      this.loadingKategori = true
      try {
        let { data } = await this.$http.get(
          this.$app.route(`admin.general.search`, {jenis:'11'})
        )
        this.optKategori = data.items

        this.loadingKategori = false
        return data.items
      } catch (error) {
        this.$app.error(error)
        this.loadingKategori = false
      }
    },
    onSearchSkpd(search, loading) {
      this.searchSkpd(loading, search, this)
    },
    searchSkpd: _.debounce((loading, search, vm) => {
      let cari = search === true ? null : search
      vm.loadingSkpd = true
      vm.$http
        .get(vm.$app.route('api.skpd.search', {raw: true, search : cari}))
        .then(res => {
          vm.optSkpd = res.data.data
          return res.data.data
        })
        .catch(error => {})
        .finally(() => {
          vm.loadingSkpd = false
        })
    }, 350),
    startSearchSkpd() {
      this.onSearchSkpd('', () => {})
    },
    async refresh() {
      this.fetchData()
    },
    updateSelected(val) {
      this.model.skpd = val.id
    }
  }
}
</script>

<style lang="scss">
.statistik-verifikasi-kategori {
  .filter-status {
    &--title {
      font-size: .9rem;
      font-weight: 600;
      padding: .5rem;
    }
    &--group {
      font-size: .8rem;
      padding: 0 .7rem .2rem .7rem;
      .group-item {
        padding: .5rem;
      }
    }
  }
}
</style>
