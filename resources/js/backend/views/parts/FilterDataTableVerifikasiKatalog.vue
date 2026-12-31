<template>
  <div>
    <b-card body-class="p-2" class="filter-status small">
      <div class="filter-status--title">Filter</div>
      <div class="row filter-status--group">
        <b-col lg="4" class="group-item">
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
        <b-col lg="8" class="group-item">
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
            :allow-empty="true"
            track-by="nama"
            label="nama"
            name="nama"
            @search-change="onSearchSkpd"
            required
          >
            <template slot="loading">
              <ve-loading
                :active="loadingSkpd"
                :is-full-screen="false"
                spinner="spinner"
                color="#f46a46"
                size="35"
              ></ve-loading>
            </template>
            <template slot="noResult">Data tidak ditemukan</template>
          </v-multiselect>
        </b-col>
      </div>
    </b-card>
  </div>
</template>

<script>
export default {
  name: 'FilterDataTableVerifikasiKatalog',
  data() {
    return {
      loadingSkpd: false,
      loadingKategori: false,
      model: {
        kategori: null,
        skpd: null
      },
      skpdSelected: {},
      optKategori: [],
      optSkpd: [],
      args: {}
    }
  },
  watch: {
    'model.kategori': function(vNew, vOld) {
      this.args.kategori = vNew
    },
    'model.skpd': function(vNew, vOld) {
      this.args.skpd = vNew
    },
    model: {
      deep: true,
      handler: function(newVal) {
        if (newVal) {
          this.$emit('onFilter', newVal)
        }
      },
    }
  },
  async created() {
    this.getKategori()
    this.onSearchSkpd(null, true)
  },
  methods: {
    async getKategori() {
      this.loadingKategori = true
      try {
        let { data } = await this.$http.get(
          this.$app.route(`admin.general.search`, { jenis: '11' })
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
        .get(vm.$app.route('api.skpd.search', { raw: true, search: cari}))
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
    updateSelected(val) {
      if (val) {
        this.model.skpd = val.id
      }
      else {
        this.model.skpd = null
      }
    }
  }
}
</script>

<style lang="scss">
.filter-status {
  &--title {
    font-size: 0.9rem;
    font-weight: 600;
    padding: 0.5rem;
  }
  &--group {
    font-size: 0.8rem;
    padding: 0 0.7rem 0.2rem 0.7rem;
    .group-item {
      padding: 0.5rem;
    }
  }
}
</style>
