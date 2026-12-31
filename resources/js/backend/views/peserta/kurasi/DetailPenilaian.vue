<template>
  <div class="penilaian-kurasi">
    <template v-if="selected">
      <div class="detail-kurasi">
        <div class="d-flex mb-2">
          <b-img :src="selected.produk.image" class="rounded" width="55px"></b-img>
          <div>
            <div class="produk-details px-3">
              <div class="fs-sm">{{ selected.produk.nama_produk }}</div>
              <div class="fw-600">Rp. {{ selected.produk.harga_asli | separator }}</div>
            </div>
          </div>
        </div>
        <div class="item-penilaian mb-2" v-if="selected.peserta">
          <div class="fs-nano fw-600">
            Peserta
          </div>
          {{ selected.peserta ? selected.peserta.nama : null | nullOrDash }}
        </div>
        <div class="item-penilaian mb-2">
          <div class="fs-nano fw-600">
            Kriteria
          </div>
          {{ selected.kriteria ? selected.kriteria.nama : null | nullOrDash }}
        </div>
        <div class="item-penilaian mb-2">
          <div class="fs-nano fw-600">
            Kurasi
          </div>
          {{ selected.kurasi ? selected.kurasi.nama_kurasi : null | nullOrDash }}
        </div>
        <b-row>
          <b-col lg="6">
            <div class="item-penilaian mb-2">
              <div class="fs-nano fw-600">
                Tanggal Kurasi
              </div>
              {{ selected.tgl_kurasi | formatDateFull }}
            </div>
          </b-col>
          <b-col lg="6">
            <div class="item-penilaian mb-2">
              <div class="fs-nano fw-600">
                Hasil Penilaian
              </div>
              <template v-if="selected.hasil_akhir">
                <div class="fs-lg fw-600"><b-badge variant="info" pill class="px-2 py-1">{{ selected.hasil_akhir }}</b-badge></div>
              </template>
              <template v-else>-</template>
            </div>
          </b-col>
        </b-row>
      </div>
      <hr class="my-1">
      <div class="fs-lg fw-600 my-2 blck"><i class="fe fe-book-open mr-2"></i>Penilaian Kurasi</div>
      <template v-for="(item, key) in selected.penilaian">
        <div class="item-penilaian mb-2" :key="key">
          <div class="fs-nano fw-600">
            {{ namePenilaian(key) }}
          </div>
          {{ item | nullOrDash }}
        </div>
      </template>
    </template>
  </div>
</template>

<script>
export default {
  name: 'DetailPenilaian',
  props: {
    selected: {
      type: Object,
      default: () => {}
    }
  },
  data() {
    return {
      loading: false,
      penilaians: []
    }
  },
  computed: {
    isFood() {
      return this.selected?.kriteria?.is_food
    }
  },
  created() {},
  methods: {
    namePenilaian(name) {
      return _.startCase(name)
    }
  }
}
</script>

<style>

</style>
