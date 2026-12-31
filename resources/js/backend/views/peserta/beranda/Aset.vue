<template>
  <div>
    <div v-if="aset.length <= 0">
      <ErrorMessage
        message="Anda belum memiliki data Aset!"
        :font-size="20"
        image="/assets/jakpreneur/report.svg"
        :image-size="256"
      ></ErrorMessage>
    </div>
    <b-table v-else striped hover responsive bordered :items="aset" :fields="fields">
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
import { createNamespacedHelpers } from "vuex";
import ErrorMessage from "../../../../components/error/ErrorMessage";
const pesertaStore = createNamespacedHelpers("peserta");

export default {
  name: "AsetUsaha",
  components: {
    ErrorMessage,
  },
  data() {
    return {
      fields: [
        {
          key: "tahun",
          label: "Tahun",
          class: "text-left",
          sortable: false,
        },
        {
          key: "periode",
          label: "Periode",
          class: "text-left",
          sortable: false,
        },
        {
          key: "jumlah",
          label: "Jumlah",
          class: "text-right",
          sortable: false,
        },
        {
          key: "status",
          label: "Status",
          class: "text-center",
          sortable: false,
        }
      ],
    };
  },
  computed: {
    ...pesertaStore.mapState({
      aset: "seriesAset",
    }),
  },
  created() {
    if (_.isEmpty(this.aset)) this.getSeriesAset();
  },
  methods: {
    ...pesertaStore.mapActions({
      getSeriesAset: "querySeriesAset",
    }),
  },
};
</script>

<style lang="scss" scoped></style>
