<template>
    <div>
      <b-card>
        <template slot="header">
              </template>
              <b-datatables
                ref="datasource"
                @context-changed="onContextChanged"
                search-route="admin.peserta-kurasi.riwayat-pemasaran-peserta"
                :args-route="{ peserta_id: pesertaId }"
                :length-change="true"
                :paging="false"
                :infos="false"
                :search="false"
                :export-data="false"
                :selected.sync="selected"
              >
                
                <b-table
                  ref="datatable"
                  striped
                  bordered
                  show-empty
                  responsive
                  no-local-sorting
                  :empty-text="$t('labels.datatables.no_results')"
                  :empty-filtered-text="$t('labels.datatables.no_matched_results')"
                  :fields="fields"
                  :items="dataLoadProvider"
                  sort-by="peserta_kurasi.created_at"
                  :sort-desc="true"
                  v-model="showedItems"
                >
                <template slot="nomor" slot-scope="row">
            <span>{{ row.index + 1 }}</span>
          </template>
          <template slot="banner_event" slot-scope="row">
            <lightbox
              v-if="row.item.event.has_image_banner"
              :images="[row.item.event.original_image_banner]"
              :thumbnail="row.item.event.thumbnail_image_path"
              :ref="'lightbox' + row.item.id"
              :show-caption="false"
              :show-light-box="true"
            >
            </lightbox>
            <b-img
              v-else
              thumbnail
              fluid
              src="/images/placeholder-landscape.png"
              width="280"
            ></b-img>
          </template>
          <template slot="lokasi" slot-scope="row">
            <small>{{ row.item.event.lokasi }}</small>
          </template>
          <template slot="nama_event" slot-scope="row">
            <h6>
              {{ row.item.event.nama_event }}
            </h6>
            <b-button
              v-if="row.item.event.has_upload"
              size="sm"
              pill
              class="btn-blue"
              @click="tampilkanBrosur(row.item.event)"
            >
              Brosur/Undangan
            </b-button>
          </template>
          <template slot="jadwal" slot-scope="row">
            <div>
              <div class="font-weight-bold small mb-0">Pelaksanaan Event</div>
              <small>
                {{ row.item.event.mulai | formatDateNoTime }} s/d
                {{ row.item.event.selesai | formatDateNoTime }}
              </small>
            </div>
          </template>
          <template slot="nama_penyelenggara" slot-scope="row">
            <div class="font-weight-bold small mb-0">
              {{ !_.isEmpty(row.item.event.penyelenggara) ? _.get(row.item.event, 'penyelenggara.nama') : _.get(row.item.event, 'nama_penyelenggara') }}
            </div>
          </template>
          <template slot="penanggung_jawab" slot-scope="row">
            <div class="font-weight-bold small mb-0">{{ row.item.event.pj }}</div>
            <small><i class="fe fe-smartphone"></i>{{ row.item.event.phone_pj }}</small>
          </template>
          <template slot="indikator" slot-scope="row">
            <div class="mb-3">
              <div class="font-weight-bold small mb-0">Omset</div>
              <small> {{ _.get(row.item, 'indicator.omset') | numeral('$0,0') }} </small>
            </div>
            <div>
              <div class="font-weight-bold small mb-0">Jumlah Transaksi</div>
              <small> {{ _.get(row.item, 'indicator.jumlah_transaksi') | numeral('0,0') }} </small>
            </div>
          </template>
          <template slot="status" slot-scope="row">
            <b-badge
              v-if="_.get(row.item, 'indicator.is_validated') == null"
              variant="secondary"
              class="text-uppercase btn-bitbucket"
              pill
            >
              menunggu
            </b-badge>
            <b-badge
              v-if="_.get(row.item, 'indicator.is_validated') == 1"
              variant="success"
              class="text-uppercase btn-green"
              pill
            >
              tervalidasi
            </b-badge>
            <b-badge
              v-if="_.get(row.item, 'indicator.is_validated') == 0"
              variant="danger"
              class="text-uppercase btn-youtube"
              pill
            >
              ditolak
            </b-badge>
            <div
              v-if="_.get(row.item, 'indicator.catatan_validasi')"
              class="text-left mt-1"
            >
              <small>
                <strong>Catatan:</strong>
                {{ _.get(row.item, 'indicator.catatan_validasi') }}
              </small>
            </div>
          </template>
          <template slot="kurasi" slot-scope="row">
            <b-badge
              v-if="_.get(row.item, 'is_validated') == null"
              variant="secondary"
              class="text-uppercase btn-bitbucket"
              pill
            >
              menunggu
            </b-badge>
            <b-badge
              v-if="_.get(row.item, 'is_validated') == 1"
              variant="success"
              class="text-uppercase btn-green"
              pill
            >
              lolos
            </b-badge>
            <b-badge
              v-if="_.get(row.item, 'is_validated') == 0"
              variant="danger"
              class="text-uppercase btn-youtube"
              pill
            >
              tidak lolos
            </b-badge>
            <div
              v-if="_.get(row.item, 'catatan_validasi')"
              class="text-left mt-1"
            >
              <small>
                <strong>Catatan:</strong>
                {{ _.get(row.item, 'catatan_validasi') }}
              </small>
            </div>
          </template>
                </b-table>
              </b-datatables>
      </b-card>
    </div>
  </template>
  
  <script>
  import table from '@/backend/mixins/table'
  import _ from 'lodash'
  
  export default {
    name: 'RiwayatPembinaan',
    mixins: [table],
    props: {
        pesertaId: {
            type: [Number, String],
            default: null
    }
  },
    data() {
      return {
        loading: false,
        fields: [
        { key: 'nomor', label: '#' },
        {
          key: 'banner_event',
          label: 'Banner Event',
          class: 'text-center',
          sortable: true
        },
        {
          key: 'nama_event',
          label: 'Nama Event',
          class: 'text-left',
          sortable: true
        },
        {
          key: 'lokasi',
          label: 'Lokasi Event',
          class: 'text-left',
          sortable: true
        },
        {
          key: 'jadwal',
          label: 'Jadwal',
          class: 'text-center nowrap',
          sortable: true
        },
        {
          key: 'nama_penyelenggara',
          label: 'Penyelenggara',
          class: 'text-left',
          sortable: true
        },
        {
          key: 'penanggung_jawab',
          label: 'Penanggung Jawab',
          class: 'text-left',
          sortable: true
        },
        {
          key: 'indikator',
          label: 'Indikator',
          class: 'text-right nowrap',
          sortable: false
        },
        {
          key: 'kurasi',
          label: 'Verifikasi',
          class: 'text-left',
          sortable: false
        },
        {
          key: 'status',
          label: 'Status',
          class: 'text-left',
          sortable: false
        }
      ]
      }
    }
  }
  </script>
  
  <style scoped>
    .card .card {
      box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
      -webkit-box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
      margin: 0;
    }
  
    .card .card .card-body{
      padding: 0.75rem 0.75rem;
    }
    .b-radius {
      border-radius: 1rem;
    }
    .btn, .btn:hover {
      color: white !important;
    }
    .people-label {
      font-size: .7rem;
      font-weight: bold;
    }
    .skpd-small {
      font-size: .66rem;
    }
  </style>
  <style lang="scss">
    .collapse-pendamping {
      .list-group-item {
        padding: .4rem .5rem;
      }
    }
  </style>
  