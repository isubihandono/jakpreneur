<template>
  <div>
    <b-card>
      <h3 class="card-title">Detail Pertanyaan</h3>
      <b-table :fields="fields" :items="items">
        <template slot="kategori" slot-scope="row">
          <span>
            {{ row.item.nama_kategori.nama }}
          </span>
        </template>
        <template slot="tahun" slot-scope="row">
          <span>
            {{ row.item.tahun }}
          </span>
        </template>
        <template slot="pertanyaan" slot-scope="row">
          <span>
            {{ row.item.pertanyaan }}
          </span>
        </template>
        <template slot="jenis_pertanyaan" slot-scope="row">
          <div>
            <span>
              {{ row.item.jenis_jawaban == 'text' ? 'Essay' : 'Pilihan Ganda' }}
            </span>
          </div>
        </template>
        <template slot="jawaban" slot-scope="row">
          <div>
            <span>
              {{ row.item.pilihan.toString() }}
            </span>
          </div>
        </template>
      </b-table>
    </b-card>
  </div>
</template>

<script>
import table from '../../mixins/table'
export default {
  mixins: [table],
  data() {
    return {
      loading: false,
      items: [],
      fields: [
        {
          key: 'kategori',
          label: 'Kategori',
          sortable: true,
        },
        {
          key: 'tahun',
          label: 'Tahun',
          sortable: true,
        },
        {
          key: 'pertanyaan',
          label: 'Pertanyaan',
          sortable: false,
        },
        {
          key: 'jenis_pertanyaan',
          label: 'Jenis Pertanyaan',
          sortable: true,
        },
        {
          key: 'jawaban',
          label: 'Pilihan Jawaban',
          sortable: true,
        },
      ],
    }
  },
  created() {
    this.fetchData()
  },
  methods: {
    async fetchData() {
      let vm = this
      vm.loading = true

      const url = this.$app.route(`admin.facility.detailPertanyaan`, {
        record: vm.$route.params.id,
      })

      const { data } = await vm.$http.get(url)
      vm.items = data.data

      vm.loading = false
    },
  },
}
</script>

<style>
</style>
