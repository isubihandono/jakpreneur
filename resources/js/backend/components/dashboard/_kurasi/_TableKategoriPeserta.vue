<template>
  <div class="dashboard-components">
    <div class="d-flex justify-content-start align-content-center">
      <div class="dashb-icon sm text-info align-self-center">
        <fa-icon icon="sort-numeric-up"></fa-icon>
      </div>
      <div class="pl-3 align-self-center flex-grow-1">
        <div class="title">Rekapitulasi Hasil Kurasi</div>
      </div>
    </div>
    <div class="gender d-flex flex-column mt-4">
      <loading
      v-if="loading"
      :loading="loading"
      :counts="8"
      width="400"
      height="295"
      type="dashboard-wilayah">
    </loading>
    <template v-else>
      <b-table
      bordered
      :items="items"
      :fields="fields"
      >
      
      <template slot="kategori" slot-scope="row">
        <b-list-group>
          <template v-for="(kat, key) in row.item.datas">
            <b-list-group-item style="border: transparent;" :key="key">
              <h5 :key="key" class="border-bottom text-center">{{ kat.kategori }}</h5>
            </b-list-group-item>
          </template>
        </b-list-group>
      </template>
      <template slot="eligeble" slot-scope="row">
        <b-list-group>
          <template v-for="(kat, key) in row.item.datas">
            <b-list-group-item style="border: transparent;" :key="key">
              <h5 :key="key">{{ kat.eligeble }}</h5>
            </b-list-group-item>
          </template>
        </b-list-group>
      </template>
      <template slot="jumlah" slot-scope="row">
        <b-list-group>
          <template v-for="(kat, key) in row.item.datas">
            <b-list-group-item style="border: transparent;" :key="key">
              <h5 :key="key" class="border-bottom text-center">{{ kat.jumlah }}</h5>
            </b-list-group-item>
          </template>
        </b-list-group>
      </template>
    </b-table>
  </template>
</div>
</div>
</template>

<script>
import enc from '@/backend/mixins/enc'

export default {
  name: 'TableKategoriPeserta',
  components: {
    Loading: () => import('@/backend/components/Loading.vue'),
  },
  mixins: [enc],
  data() {
    return {
      filterSelected:null,
      filterKategoriPeserta:null,
      fields: [
      {
        key: 'rating',
        label: 'Rating',
        class: 'text-center fw-bold align-middle'
      },
      {
        key: 'kategori',
        label: 'Kategori',
      },
      {
        key: 'eligeble',
        label: 'Eligeble',
      },
      {
        key: 'jumlah',
        label: 'Jumlah',
        
      },
      {
        key: 'total',
        label: 'Total',
        class: 'text-center fw-bold align-middle'
      },
      
      ],
      items: [],
      loading: false,
    }
  },
  created() {
    this.fetchDataKategoriPeserta(this.filterSelected)
  },
  methods: {
    async fetchDataKategoriPeserta(filterSelected) {
      if(filterSelected == null){
        this.filterKategoriPeserta = '2023'
      }else{
        this.filterKategoriPeserta = filterSelected
      }
      this.loading = true

      this.$http.get(
      route('admin.kurasi.table_kategori', {filter: this.filterKategoriPeserta})
      ).then(data => {
        this.items = data.data
      }).catch(error => {
        this.$app.error(error)
      }).finally(()=> this.loading = false)
    },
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
