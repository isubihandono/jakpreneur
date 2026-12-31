<template>
  <div>
    <div v-if="omset.length <= 0">
      <ErrorMessage
        message="Anda belum memiliki data Omset!"
        :font-size="20"
        image="/assets/jakpreneur/report.svg"
        :image-size="256"
      ></ErrorMessage>
    </div>
    <b-table
      v-else
      striped
      hover
      responsive
      bordered
      :items="omset"
      :fields="fields"
    >
      <template slot="bulan" slot-scope="row">
        {{ row.item.bulan }}
      </template>
      <template slot="jumlah" slot-scope="row">
        {{ row.item.jumlah | currency }}
      </template>
      <template slot="status" slot-scope="row">
        <b-badge pill v-if="row.item.status == 'Belum Divalidasi'" variant="danger" class="p-2">{{ row.item.status }}</b-badge>
        <b-badge pill v-else variant="success" class="p-2">{{ row.item.status }}</b-badge>
      </template>
    </b-table>
  </div>
</template>

<script>
import { createNamespacedHelpers } from 'vuex'
import ErrorMessage from "../../../../components/error/ErrorMessage";
const pesertaStore = createNamespacedHelpers('peserta')

export default {
  name: 'OmsetUsaha',
  components: {
    ErrorMessage,
  },
  data() {
    return {
      fields: [
        {
          key: 'bulan',
          label: 'Bulan',
          class: 'text-left',
          sortable: false
        },
        {
          key: 'jumlah',
          label: 'Jumlah',
          class: 'text-right',
          sortable: false
        },
        {
          key: "status",
          label: "Status",
          class: "text-center",
          sortable: false,
        }
      ]
    }
  },
  computed: {
    ...pesertaStore.mapState({
      omset: 'seriesOmset'
    })
  },
  created() {
    if (_.isEmpty(this.omset)) this.getSeriesOmset()
  },
  methods: {
    ...pesertaStore.mapActions({
      getSeriesOmset: 'querySeriesOmset'
    })
  }
}
</script>

<style lang="scss" scoped></style>
