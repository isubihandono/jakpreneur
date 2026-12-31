<template>
  <div>
    <!-- <b-table striped hover responsive bordered :items="tahapan" :fields="fields">
      <template slot="nomor" slot-scope="row">
        {{ row.item.urutan }}
      </template>
      <template slot="tahapan" slot-scope="row">
        {{ row.item.nama }}
      </template>
      <template slot="verified" slot-scope="row">
        <fa-icon v-if="isVerified(row.item)" icon="check"></fa-icon>
        <fa-icon v-else icon="times"></fa-icon>
      </template>
      <template slot="validated" slot-scope="row">
        <fa-icon v-if="isValidated(row.item)" icon="check"></fa-icon>
        <fa-icon v-else icon="times"></fa-icon>
      </template>
    </b-table> -->
    <b-list-group>
      <b-list-group-item
        v-for="item in tahapan"
        :key="item.id"
        class="d-flex justify-content-between align-items-center"
      >
        {{ item.nama }}
        <b-badge variant="light" pill>
          <fa-icon v-if="isValidated(item)" icon="check"></fa-icon>
          <fa-icon v-else icon="times"></fa-icon>
        </b-badge>
      </b-list-group-item>
    </b-list-group>
  </div>
</template>

<script>
export default {
  name: "PKSTahapan",
  props: {
    pesertaTahapan: {
      type: Array,
      default: () => [],
    },
    tahapan: {
      type: Array,
      default: () => [],
    },
  },
  data() {
    return {
      fields: [
        {
          key: "nomor",
          label: "#",
          class: "text-right",
          sortable: false,
        },
        {
          key: "nama",
          label: "Tahapan",
          class: "text-left",
          sortable: false,
        },
        {
          key: "verified",
          label: "Terverifikasi",
          class: "text-center",
          sortable: false,
        },
        {
          key: "validated",
          label: "Tervalidasi",
          class: "text-center",
          sortable: false,
        },
      ],
    };
  },
  methods: {
    isVerified(item) {
      if (_.isEmpty(this.pesertaTahapan)) return false;
      let pt = this.pesertaTahapan.find(
        (itm) => parseInt(itm.tahapan_id) == parseInt(item.id)
      );
      if (_.isEmpty(pt)) return false;
      if (pt.status_verifikasi == "verifikasi_diterima") return true;
      return false;
    },
    isValidated(item) {
      if (_.isEmpty(this.pesertaTahapan)) return false;
      let pt = this.pesertaTahapan.find((itm) => itm.tahapan_id == item.id);
      if (_.isEmpty(pt)) return false;
      if (pt.status_validasi == "validasi_diterima") return true;
      return false;
    },
  },
};
</script>

<style lang="scss" scoped></style>
