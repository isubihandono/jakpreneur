<template>
  <div class="card p-6 content-riwayat-pembinaan">
    <h4 class="blck mb-0"><i class="fe fe-clock"></i> Riwayat Pembinaan</h4>
    <hr class="my-4">
    <b-row>
      <b-col lg="4">
        <div class="fs-nano fw-600">Nama Peserta</div>
        <div>
          {{ params.nama }}
        </div>
      </b-col>
      <b-col lg="4">
        <div class="fs-nano fw-600">NIK</div>
        <div>
          {{ params.nik }}
        </div>
      </b-col>
      <b-col lg="4">
        <div class="fs-nano fw-600">Ponsel</div>
        <div>
          {{ params.ponsel }}
        </div>
      </b-col>
    </b-row>
    <hr class="my-4">
    <div class="pelatihan mb-4">
      <div class="jakpreneur-color h4 mb-4">Pelatihan</div>
      <riwayat-pelatihan :peserta-id="params.peserta_id"></riwayat-pelatihan>
    </div>
    <div class="pendampingan mb-4">
      <div class="jakpreneur-color h4 mb-4">Pendampingan</div>
      <riwayat-pendampingan :peserta-slug="params.peserta_slug"></riwayat-pendampingan>
    </div>
    <div class="perizinan mb-4">
      <div class="jakpreneur-color h4 mb-4">Perizinan</div>
      <riwayat-perizinan :peserta-id="params.peserta_id"></riwayat-perizinan>
    </div>
    <div class="pemasaran mb-5">
      <div class="jakpreneur-color h4 mb-4">Pemasaran</div>
      <riwayat-pemasaran :peserta-id="params.peserta_id"></riwayat-pemasaran>
    </div>
    <div class="laporan-keuangan">
      <div class="jakpreneur-color h4 mb-4">Pelaporan Keuangan</div>
      <riwayat-laporan-keuangan :pks-slug="params.pks_slug"></riwayat-laporan-keuangan>
    </div>
    <div class="pemodalan">
      <div class="jakpreneur-color h4 mb-4">Pemodalan</div>
      <riwayat-pemodalan :peserta-id="params.peserta_id"></riwayat-pemodalan>
    </div>
  </div>
</template>

<script>
import enc from '@/backend/mixins/enc'

export default {
  name: 'HistoryPembinaan',
  components: {
    RiwayatPelatihan: () =>
      import(
        /* webpackChunkName: "backend-peserta" */ '@/backend/views/peserta/riwayat-pembinaan/RiwayatPelatihan'
      ),
    RiwayatPendampingan: () =>
      import(
        /* webpackChunkName: "backend-peserta" */ '@/backend/views/peserta/riwayat-pembinaan/RiwayatPendampingan'
      ),
    RiwayatPerizinan: () =>
      import(
        /* webpackChunkName: "backend-peserta" */ '@/backend/views/peserta/riwayat-pembinaan/RiwayatPerizinan'
      ),
    RiwayatPemasaran: () =>
      import(
        /* webpackChunkName: "backend-peserta" */ '@/backend/views/peserta/riwayat-pembinaan/RiwayatPemasaran'
      ),
    RiwayatLaporanKeuangan: () =>
      import(
        /* webpackChunkName: "backend-peserta" */ '@/backend/views/peserta/riwayat-pembinaan/RiwayatLaporanKeuangan'
      ),
    RiwayatPemodalan: () =>
      import(
        /* webpackChunkName: "backend-peserta" */ '@/backend/views/peserta/riwayat-pembinaan/RiwayatPemodalan'
      )
  },
  mixins: [enc],
  props: ['id'],
  data() {
    return {

    }
  },
  computed: {
    params() {
      return JSON.parse(this.decryptParams(this.id))
    },
  }
}
</script>

<style>

</style>
