<template>
  <div class="p-4 text-center">
    <ve-loading :active="loading" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading>
    <div v-if="!isFinished">
      <h4 class="mt-3 font-weight-normal">
        Anda telah menyelesaikan tahapan <span class="font-weight-bold jakpreneur-color">{{ currentTahapan ? currentTahapan.nama : 'Loading...' }}</span>
        <br>
      </h4>
      <h4 class="font-weight-normal">
        Silakan pilih tahapan yang anda inginkan
      </h4>
      <div class="d-flex justify-content-center flex-wrap mt-3">
        <template v-for="(tahap, index) in tahapans">
          <div class="group-tahapan m-2" :key="index">
            <b-card
              @click="chooseTahapan(tahap, checkTahapan(tahap.urutan, tahap.active, tahap.selesai))"
              :class="checkTahapan(tahap.urutan, tahap.active, tahap.selesai)"
            >
              <div class="mb-3">
                <b-img class="illustration" :src="getIllustration(tahap.urutan)" width="105"></b-img>
              </div>
              <small>{{ tahap.nama }}</small>
              <!-- <div>
                <small>{{ checkStatus(tahap.active) }}</small>
              </div> -->
            </b-card>
          </div>
        </template>
      </div>
    </div>
    <div v-else class="w-75 mx-auto">
      <h4 class="mt-3 font-weight-600">Selamat, {{ $app.user.profil.nama }}</h4>
      <b-img :src="getFinishImage()" width="375"></b-img>
      <p class="h4 mt-3 font-weight-normal" style="line-height: 1.55">Anda telah menyelesaikan tahapan <span class="font-weight-bold jakpreneur-color">Jakpreneur</span> DKI Jakarta untuk kelompok sasaran <strong>{{ kelompokSasaran.kelompok_sasaran.nama }}</strong> Periode <strong>{{ kelompokSasaran.periode }}</strong>, Salam sukses selalu.</p>
    </div>
  </div>
</template>

<script>
export default {
  name: 'TahapanSelector',
  props: {
    kelompokSasaran: {
      type: Object
    },
    pesertaTahapan: {
      type: Array,
    },
    tahapanNow: {
      type: [Number, String],
      default: null
    }
  },
  data() {
    return {
      loading: false,
      tahapans: [],
      disableTahapan: false,
      isFinished: false,
    }
  },
  computed: {
    currentTahapan() {
      return _.filter(this.tahapans, ['urutan', this.tahapanNow]).pop()
    },
    isMobile() {
      if(this.$mq=='tablet' || this.$mq=='mobile') {
        return true;
      }
      return false;
    }
  },
  async created() {
    await this.mappingTahapan()
  },
  methods: {
    chooseTahapan(tahapan, status) {
      let pks = this.kelompokSasaran.slug_path;
      if(status !== 'disabled') {
        if(tahapan.urutan === 2) {
          this.$router.push({name: 'peserta_pelatihan_create', params: {pks: pks}})
        }
        else {
          this.setTahapan(tahapan, pks)
        }
      }
    },
    async setTahapan(t, pks) {
      if (t.urutan == 7) {
        //permodalan
        //cek apakah sudah input perizinan
        if (this.pksActive !== null) {
          let url = this.$app.route('admin.peserta-perizinan.list', {
            pks: pks
          })
          let izin = await this.$http.get(url)
          if (izin.data == null || izin.data.length == 0) {
            let result = await this.$app.swal({
              html:'Untuk dapat mengikuti tahapan <strong>PEMODALAN</strong> anda harus memiliki izin usaha terlebih dahulu. Input perizinan usaha melalui menu Tambah Data Perizinan.',
              imageUrl: '/assets/jakpreneur/report.svg',
              imageWidth: 245,
              showCancelButton: true,
              confirmButtonText: 'Tambah Perizinan',
              confirmButtonClass: 'btn-cancel-cust',
              cancelButtonText: 'Batal',
              cancelButtonClass: 'btn-confirm-cust',
              cancelButtonColor: '#fff',
              reverseButtons: true,
            })

            if(result.value) {
              this.$router.push({name: 'perizinan_usaha_list', params: {pks: pks}})
            }
            return false
          }
        }
      }

      let result = await this.$app.swal({
        html: '<span class="font-weight-600">Apakah benar anda akan mengikuti tahapan</span> <strong>' + t.nama + '</strong>?',
        imageUrl: '/assets/jakpreneur/question.svg',
        imageWidth: 245,
        showCancelButton: true,
        cancelButtonText: 'Batal',
        confirmButtonColor: '#39d2dd',
        confirmButtonText: 'Ya!'
      })

      if (result.value) {
        try {
          let { data } = await this.$http.post(
            this.$app.route('admin.realisasi-card.ikut_tahapan', {
              pks: pks,
              tahapan: t.slug_path
            })
          )
          this.$app.noty[data.status](data.message)
          if (data.status == 'success') {
            this.$emit('hide-modal', false)
            this.$emit('reload')
          }
        } catch (e) {
          this.$app.error(e)
        }
      }
    },
    checkTahapan(tahapan, active, selesai) {
      if(this.kelompokSasaran.kelompok_sasaran.id == 2) { //WUB
        if(this.currentTahapan.urutan == 1) {
          if(tahapan != 2) return 'disabled'
        }
      }
      if(active != null) return 'disabled'
    },
    checkStatus(active) {
      if(active === true) {
        return 'on-progress'
      }
      else if(active === false) {
        return 'finish'
      }
      else {
        return 'available'
      }
    },
    variantColor(tahapan) {
      if(tahapan == this.tahapanNow) return 'outline-secondary'
      return 'jakpreneur'
    },
    getFinishImage() {
      return `/assets/jakpreneur/winner.svg`
    },
    getIllustration(tahapan) {
      return `/assets/jakpreneur/tahapan/${tahapan}.svg`
    },
    mappingTahapan() {
      let mapTahapanPeserta = _.map(this.pesertaTahapan, function(f){
        return {
          id: f.id,
          nama: f.label,
          urutan: f.urutan,
          active: f.urutan != 2 ? f.active : null,
          selesai: f.selesai,
        }
      })
      let mapTahapanAll = _.map(this.$app.tahapan_pkt, function(hh){
        return {
          id: hh.id,
          nama: hh.nama,
          urutan: hh.urutan,
          active: null,
          selesai: null,
          slug_path: hh.slug_path,
        }
      })

      var merged = _.merge(_.keyBy(mapTahapanAll, 'id'), _.keyBy(mapTahapanPeserta, 'id'));
      this.tahapans = _.values(merged);

      let active = _.reject(this.tahapans, ['active', false])
      if(this.tahapans.length == 7 && active.length == 0 ) {
        this.isFinished = true
      }
    }
  },
}
</script>

<style lang="scss">
  $o-color: rgb(244, 106, 70);
  .group-tahapan {
    .card {
      margin-top: 1.2rem;
      margin-bottom: 0;
      box-shadow: 0 4px 25px 0 rgba(0,0,0,.1);
      transition: all .2s ease;
      transform: scale(.97, .97);
      color: $o-color;
      .card-body {
        padding: .8rem;
      }

      &:hover {
        cursor: pointer;
        transform: scale(1, 1);
        // box-shadow: 0 8px 25px -8px rgba(rgb(244, 106, 70),1)
        box-shadow: 0 8px 25px -8px rgba(0, 0, 0,.3)
      }

      &.disabled {
        cursor: not-allowed;
        filter: grayscale(1)
      }
    }

  }
  .btn-confirm-cust, .btn-cancel-cust {
    border-style: solid !important;
    border-width: 1px !important;
    border-top-color: rgb(70, 127, 207) !important;
    border-bottom-color: rgb(70, 127, 207) !important;
    border-left-color: rgb(70, 127, 207) !important;
    border-right-color: rgb(70, 127, 207) !important;
    font-size: 1rem !important;
    margin-bottom: 15px !important;
    transition: all .2s ease;
  }
  .btn-confirm-cust {
    transition: all .2s ease;
    color: #f46a46 !important;
    border-top-color: #f46a46 !important;
    border-bottom-color: #f46a46 !important;
    border-left-color: #f46a46 !important;
    border-right-color: #f46a46 !important;
  }
  .btn-confirm-cust:hover {
    background: #f46a46 !important;
    color: #ffffff !important
  }
</style>
