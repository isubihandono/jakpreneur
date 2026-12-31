<template>
  <div class="dashboard-components">
    <div class="d-flex justify-content-start align-content-center">
      <div class="dashb-icon sm text-info align-self-center">
        <fa-icon icon="sort-numeric-up"></fa-icon>
      </div>
      <div class="pl-3 align-self-center flex-grow-1">
        <div class="title">Klasifikasi Berdasarkan Umur</div>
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
          <template slot="thead-top">
            <tr class="border-0">
              <th class="border-bottom-0"></th>
              <th colspan="2" class="border-bottom text-center">Laki - Laki</th>
              <th colspan="2" class="border-bottom text-center">Perempuan</th>
              <th colspan="2" class="border-bottom text-center">Jumlah</th>
            </tr>
          </template>
          <template slot="kelompok_umur" slot-scope="{value}">
            <b-link class="font-weight-bold" @click.stop="pilihUmur(value)">{{ value }}</b-link>
          </template>
          <template slot="male_n" slot-scope="row">
            {{ row.item.male_n | numeral('0,0.') }}
          </template>
          <template slot="male_percent" slot-scope="row">
            {{ row.item.male_percent }} %
          </template>
          <template slot="female_n" slot-scope="row">
            {{ row.item.female_n | numeral('0,0.') }}
          </template>
          <template slot="female_percent" slot-scope="row">
            {{ row.item.female_percent }} %
          </template>
          <template slot="jumlah" slot-scope="row">
            {{ row.item.jumlah | numeral('0,0.') }}
          </template>
          <template slot="jumlah_percent" slot-scope="row">
            {{ row.item.jumlah_percent }} %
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
    Loading: () => import('@/backend/components/Loading.vue'),
  },
  mixins: [enc],
  data() {
    return {
      fields: [
        {
          key: 'kelompok_umur',
          label: 'Kelompok Umur',
          class: 'text-left w-25',
          thClass: 'border-top-0 centering-label'
        },
        {
          key: 'male_n',
          label: 'n',
          class: 'text-right',
          thClass: 'text-center border-top-0'
        },
        {
          key: 'male_percent',
          label: '%',
          thClass: 'text-center border-top-0',
          class: 'text-right'
        },
        {
          key: 'female_n',
          label: 'n',
          thClass: 'text-center border-top-0',
          class: 'text-right'
        },
        {
          key: 'female_percent',
          label: '%',
          thClass: 'text-center border-top-0',
          class: 'text-right'
        },
        {
          key: 'jumlah',
          label: 'n',
          thClass: 'text-center border-top-0',
          class: 'text-right'
        },
        {
          key: 'jumlah_percent',
          label: '%',
          thClass: 'text-center border-top-0',
          class: 'text-right'
        },
      ],
      items: [],
      loading: false,
    }
  },
  created() {
    this.fetchData()
  },
  methods: {
    async fetchData() {
      this.loading = true
      this.$http.get(
        route('admin.dashboard.klasifikasi_umur')
      ).then(data => {
        this.items = data.data
      }).catch(error => {
        this.$app.error(error)
      }).finally(()=> this.loading = false)
    },
    async pilihUmur(item) {
      let umur = item.split(' ').join('')
      let split, params = null
      if(umur.length == 5) {
        split = umur.split("-")
        params = {'min':split[0], 'max':split[1]}
      }
      else {
        split = umur.split("+").join('')
        params = {'min':split}
      }
      const encParam = this.encryptParams(JSON.stringify(params))
      this.$router.push({name: 'dashboard_umur_detail', params: {umur:encParam}})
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
