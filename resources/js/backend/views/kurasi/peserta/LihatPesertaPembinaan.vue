<template>
    <div class="p-4">
        <div class="header-of-peserta-kurasi">
            <div class="detail-info mt-3">
                <div class="content-riwayat-pembinaan">
                    <div class="pelatihan mb-n3">
                        <riwayat-pelatihan :pesertaId="id"></riwayat-pelatihan>
                    </div>
                    <div class="pendampingan mb-n3">
                        <div class="jakpreneur-color h4 mb-4">Pendampingan</div>
                        <riwayat-pendampingan :pesertaId="id"></riwayat-pendampingan>
                    </div>
                    <div class="perizinan mb-n3">
                        <div class="jakpreneur-color h4 mb-4">Perizinan</div>
                        <riwayat-perizinan :pesertaId="id"></riwayat-perizinan>
                    </div>
                    <div class="pemasaran mb-5">
                        <div class="jakpreneur-color h4 mb-4">Pemasaran</div>
                        <riwayat-pemasaran :pesertaId="id"></riwayat-pemasaran>
                    </div>
                    <div class="laporan-keuangan">
                        <div class="jakpreneur-color h4 mb-4">Pelaporan Keuangan</div>
                    <riwayat-laporan-keuangan :pesertaId="id"></riwayat-laporan-keuangan>
                    </div>
                    <div class="pemodalan">
                        <div class="jakpreneur-color h4 mb-4">Pemodalan</div>
                        <riwayat-pemodalan :pesertaId="id"></riwayat-pemodalan>
                  </div>
                </div>
            </div>
        </div>
    </div>
</template>
<script>
import VuePerfectScrollbar from 'vue-perfect-scrollbar'
import moment from 'moment'

export default {
  name: 'LihatPeserta',
  props: {
        id: {
            type: [Number, String],
            default: null
    }
  },
  components: {
    VuePerfectScrollbar,
    RiwayatPelatihan: () =>
      import(
        /* webpackChunkName: "backend-peserta" */ '@/backend/views/peserta/riwayat-pembinaan/RiwayatPelatihan'
      ),
    RiwayatPendampingan: () =>
      import(
        /* webpackChunkName: "backend-peserta" */ '@/backend/views/kurasi/peserta/RiwayatPendampingan'
      ),
    RiwayatPerizinan: () =>
      import(
        /* webpackChunkName: "backend-peserta" */ '@/backend/views/kurasi/peserta/RiwayatPerizinan'
      ),
    RiwayatPemasaran: () =>
      import(
        /* webpackChunkName: "backend-peserta" */ '@/backend/views/kurasi/peserta/RiwayatPemasaran'
      ),
    RiwayatLaporanKeuangan: () =>
      import(
        /* webpackChunkName: "backend-peserta" */ '@/backend/views/kurasi/peserta/RiwayatLaporanKeuangan'
      ),
    RiwayatPemodalan: () =>
      import(
        /* webpackChunkName: "backend-peserta" */ '@/backend/views/kurasi/peserta/RiwayatPemodalan'
      )
  },
  data() {
    let vm = this
    return {
    }
  },
  created() {
  },
}
</script>

<style lang="scss">
  .scroll-area {
    position: relative;
    height: calc(66vh - 55px);
    margin: auto;
  }
  .body-of-peserta-kurasi {
    .produk-items {
      padding: .8rem;
      .items {
        font-size: .7rem;
        border-radius: .6rem;
        transition: all ease-in .3s;
        box-shadow: rgba(0, 0, 0, 0.06) 0px 1px 8px 1px;

        &--image {
          aspect-ratio: 3 / 2;
          border-radius: .6rem .6rem 0 0;
          opacity: .8;
          overflow: hidden;

          img {
            object-fit: cover;
            object-position: top;
            aspect-ratio: 3 / 2;
          }
        }

        .status-produk {
          padding: .3rem;
          font-size: .5rem;
          position: absolute;
          color: #000;
          border-radius: .4rem;
          background: #fff;
          top: 20px;
          right: 20px;
          z-index: 9;

          &.color-0 {
            background: #F9F54B;
          }
          &.color-1 {
            background: #2DEA8F;
          }
          &.color-2 {
            color: #fff;
            background: #E64848;
          }
          &.color-3 {
            background: #28C7FA;
          }
          &.color-4 {
            background: #C21010;
            color: #fff;
          }
          &.color-5 {
            background: #2DEA8F;
          }
        }

        .grade-produk {
          padding: .2rem .3rem;
          font-size: .65rem;
          position: absolute;
          color: #fff;
          border-radius: .4rem;
          background: #fbbc05;
          top: 20px;
          left: 20px;
          z-index: 9;
        }

        &--label {
          font-size: .7rem;
        }

        &:hover, &.selected {
          cursor: pointer;
          background: #f46a46;
          color: #fff;

          .items--image {
            opacity: 1;
          }
        }
      }
    }
  }
</style>