<template>
  <div>
    <ve-loading :active="loading" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading>
    <b-row>
      <b-col xl="12" class="mx-auto">
        <b-card :class="shadows+' mb-0 event-info'">
          <div>
            <b-row>
              <b-col lg="8">
                <h3 class="mb-2"><span v-b-tooltip.hover.right title="Nama Event">{{ model.nama_event | ifNull }}</span></h3>
                <h4><span v-b-tooltip.hover.right title="Penyelenggara">{{ model.nama_penyelenggara | ifNull }}</span></h4>
              </b-col>
              <b-col lg="4">
                <b-badge
                  v-if="model.is_validated === 1"
                  pill
                  variant="success"
                  class="float-right p-2">
                  <i class="fe fe-check"></i> Tervalidasi
                </b-badge>
                <b-badge
                  v-else-if="model.is_validated === 0"
                  pill
                  variant="danger"
                  class="float-right p-2">
                  <i class="fe fe-x"></i> Ditolak
                </b-badge>
                <!-- <div class="mt-6" v-if="model.is_validated !== null">
                  Catatan :
                  <div>{{ model.catatan_validasi }}</div>
                </div> -->
              </b-col>
            </b-row>
            <b-row>
              <b-col lg="6" md="6" sm="6">
                <div>
                  <span v-b-tooltip.hover.right title="Lokasi">
                    <i class="fe fe-map-pin mr-1"></i> {{ model.lokasi | ifNull }}
                  </span>
                </div>
                <div>
                  <span v-b-tooltip.hover.right title="Jadwal Pelaksanaan">
                    <i class="fe fe-calendar mr-1"></i> {{ model.jadwal_pelaksanaan_mulai | formatDateFull }} - {{ model.jadwal_pelaksanaan_selesai | formatDateFull }}
                  </span>
                </div>
              </b-col>
              <b-col lg="4" md="4" sm="4">
                <div v-if="detail">
                  <span v-b-tooltip.hover.right title="Penanggung Jawab">
                    <i class="fe fe-user-check mr-1"></i> {{ model.penanggung_jawab | ifNull }}
                  </span>
                </div>
                <div v-if="detail">
                  <span v-b-tooltip.hover.right title="No. HP Penanggung Jawab">
                    <i class="fe fe-phone mr-1"></i> {{ model.phone_penanggung_jawab | ifNull }}
                  </span>
                </div>
              </b-col>
              <b-col lg="2" md="2" sm="2">
                <div v-if="detail">
                  <span v-b-tooltip.hover.right title="Jumlah Tenan">
                    <i class="fe fe-users mr-1"></i> {{ model.jumlah_tenan | ifNull }}
                  </span>
                </div>
              </b-col>
            </b-row>
          </div>
          <div class="mt-4 line-divider"></div>
        </b-card>
        <b-card :class="shadows+ ' event-info-icon'" v-if="detail">
          <h3 class="card-title" slot="header" v-if="eventTitle">Event Indikator</h3>
          <b-row>
            <b-col :lg="total ? '6' : '12'">
              <b-media>
                <template v-slot:aside>
                  <b-img src="/assets/icons/tenant.svg" width="50" alt="Tenant"></b-img>
                </template>
                <h5 class="mt-0">Kuota Peserta</h5>
                <p>
                  {{ model.jumlah_tenan | ifNullInt }} Peserta
                </p>
              </b-media>
            </b-col>
            <b-col lg="6" v-if="total">
              <b-media>
                <template v-slot:aside>
                  <b-img src="/assets/icons/omset.svg" width="50" alt="Omset"></b-img>
                </template>
                <h5 class="mt-0">Omset</h5>
                <p>
                  {{ model.total_omset_tervalidasi | ifNullInt | numeral('$0,0') }}
                </p>
              </b-media>
            </b-col>
            <b-col lg="6" v-if="total">
              <b-media>
                <template v-slot:aside>
                  <b-img src="/assets/icons/transaction.svg" width="50" alt="Transaksi"></b-img>
                </template>
                <h5 class="mt-0">Peserta Hadir</h5>
                <p>
                  {{ model.jumlah_peserta_event | ifNullInt }} Peserta
                </p>
              </b-media>
            </b-col>

            <b-col lg="6" v-if="total">
              <b-media>
                <template v-slot:aside>
                  <b-img src="/assets/icons/transaction.svg" width="50" alt="Transaksi"></b-img>
                </template>
                <h5 class="mt-0">Transaksi</h5>
                <p>
                  {{ model.total_transaksi_tervalidasi | ifNullInt }} Transaksi
                </p>
              </b-media>
            </b-col>
            
            <!-- <b-col lg="4" v-if="total">
              <b-media>
                <template v-slot:aside>
                  <b-img src="/assets/icons/transaction.svg" width="64" alt="Pengunjung"></b-img>
                </template>
                <h5 class="mt-0">Jumlah Pengunjung</h5>
                <p>
                  {{ model.jumlah_pengunjung | ifNullInt }} pengunjung
                </p>
              </b-media>
            </b-col> -->
          </b-row>
          <div class="mt-2 line-divider"></div>
        </b-card>
      </b-col>
    </b-row>
  </div>
</template>

<script>
import { log } from 'util'
import moment from 'moment'

export default {
  name: 'EventInfo',
  filters: {
    ifNull: function(value){
      return value ? value : '-'
    },
    ifNullInt: function(value){
      return value ? value : 0
    },
  },
  props: {
    loading: {
      type: Boolean,
      default: false
    },
    eventTitle: {
      type: Boolean,
      default: true
    },
    shadows: {
      type: String,
      default: ''
    },
    total: {
      type: Boolean,
      default: false
    },
    detail: {
      type: Boolean,
      default: true
    },
    model: {
      type: Object,
      default: function() {
        return {
          nama_event: '',
          nama_penyelenggara: '',
          jadwal_pelaksanaan: '',
          lokasi: '',
          is_validated: '',
          jumlah_peserta_event: '',
        }
      }
    }
  },
  created() {
    // alert(this.model.jumlah_peserta_event)
    // console.log(this.$app.user.is_kasatpel);
  },
  methods: {
    checkUser() {
      // let current_user = this.$app.user.is_kasatpel
      // console.log(current_user);
    }
  }
}
</script>

<style>
  .b-radius {
    border-radius: 1rem;
  }
</style>

<style lang="scss">
.event-info {
  .card-body {
    padding: 0 .8rem;
  }
}
.event-info-icon {
  .card-body {
    padding: .8rem .8rem;
  }
}
</style>
