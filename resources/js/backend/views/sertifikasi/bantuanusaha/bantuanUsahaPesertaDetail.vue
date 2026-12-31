<template>
  <div>
    <ve-loading
      :active="loading"
      :is-full-screen="false"
      spinner="spinner"
      color="#f46a46"
      size="65"
    ></ve-loading>
    <b-card>
      <template slot="header">
        <h3 class="card-title">Detail Peserta Bantuan Usaha</h3>

        <div class="card-options">
          <b-button
            size="sm"
            variant="success"
            class="btn-pill"
            v-b-tooltip.hover
            title="Refresh Data"
            @click.stop="onContextChanged"
          >
            <i class="fe fe-refresh-cw"></i>
          </b-button>
        </div>
      </template>
      <b-datatables
        ref="datasource"
        @context-changed="onContextChanged"
        search-route="admin.peserta-bantuan-usaha.detail-peserta-bantuan-usaha"
        delete-route="admin.barang.destroy"
        :args-route="{ slug_path: this.$router.app._route.params.id }"
        :length-change="true"
        :paging="true"
        :infos="true"
        :search="true"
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
          sort-by="ref_bantuan_usaha.created_at"
          :sort-desc="true"
          v-model="showedItems"
        >
          <template slot="nomor" slot-scope="row">
            <span>{{ getRowNumber(row.index) }}</span>
          </template>
          <template slot="nama_pelatihan" slot-scope="row">
            <strong>
              {{ row.item.nama_pelatihan }}
            </strong>
          </template>
          <template slot="jadwal" slot-scope="row">
            <div class="mb-2">
              <div class="font-weight-bold small mb-0 text-dark">Mulai</div>
              <small> {{ row.item.mulai | formatDateNoTime }}</small>
            </div>
            <div>
              <div class="font-weight-bold small mb-0 text-dark">Selesai</div>
              <small> {{ row.item.selesai | formatDateNoTime }}</small>
            </div>
          </template>
          <template slot="bantuan" slot-scope="row">
            <div>
              <span
              ><strong>Kode Bantuan</strong>:
                {{ row.item.kode_bantuan }} </span
                ><br />
              <span
              ><strong>Jenis Barang</strong>:
                {{ row.item.jenis_barang }} </span
              ><br />
              <span
              ><strong>Nama Barang</strong>: {{ row.item.nama_barang }} </span
              ><br />
              <span
              ><strong>Kode Barang</strong>: {{ row.item.kode_barang }} </span
              ><br />
            </div>
          </template>
          <template slot="tanggal_pemberian" slot-scope="row">
            <span>
              {{ row.item.tanggal_pemberian | formatDateNoTime }}
            </span>
          </template>
          <template slot="foto_dokumentasi" slot-scope="row">
            <b-img :src="row.item.thumbnail_image_path" fluid></b-img>
          </template>
          <template slot="peserta" slot-scope="row">
            <div class="lg">
              <span><strong>Nama Peserta</strong>: {{ row.item.nama }} </span
              ><br />
              <span><strong>NIK</strong>: {{ row.item.nik }} </span><br />
              <span><strong>KK</strong>: {{ row.item.kk }} </span><br />
              <span><strong>No Ponsel</strong>: {{ row.item.ponsel }} </span
              ><br />
            </div>
          </template>
          <template slot="usaha" slot-scope="row">
            <div>
              <span
              ><strong>Jenis Usaha</strong>: {{ row.item.jenis_usaha }} </span
              ><br />
              <span
              ><strong>Nama Usaha</strong>: {{ row.item.nama_usaha }} </span
              ><br />
            </div>
          </template>
          <template slot="actions" slot-scope="row">
            <b-button
              v-if="row.item.can_edit && !$app.user.is_super_admin"
              size="sm"
              variant="primary"
              :to="{
                name: 'sertifikasi_edit',
                params: { id: row.item.slug_path },
              }"
              v-b-tooltip.hover
              :title="$t('buttons.edit')"
              class="mr-1"
            >
              <i class="fe fe-edit"></i>
            </b-button>
            <b-button
              v-if="row.item.can_delete && !$app.user.is_super_admin"
              size="sm"
              variant="danger"
              v-b-tooltip.hover
              :title="$t('buttons.delete')"
            >
              <!-- @click.stop="onDelete(row.item.slug_path)" -->
              <i class="fe fe-trash"></i>
            </b-button>
            <b-button
              v-if="row.item.can_delete && !$app.user.is_super_admin"
              size="sm"
              variant="light"
              v-b-tooltip.hover
              title="Lihat Qr Code"
              @click="showQr(row.item)"
            >
              <!-- @click.stop="onDelete(row.item.slug_path)" -->
              <fa-icon icon="qrcode" transform="grow-8"> </fa-icon>
            </b-button>

            <b-modal v-model="modalQr" size="lg" hide-footer>
              <modal-qr-code
                :slug="row.item.slug_path"
                :bantuan="row.item.kode_bantuan"
                :barang="row.item.kode_barang"
                :peserta="selectedSlug"
              ></modal-qr-code>
            </b-modal>
          </template>
        </b-table>
      </b-datatables>
    </b-card>
  </div>
</template>

<script>
import table from '../../../mixins/table'
import ModalQrCode from '../../sertifikasi/bantuanusaha/_componets/_modalQrCode.vue'
// import EzQrCode from 'easyqrcodejs'

export default {
  name: 'DetailPesertaBantuanUsaha',
  components: {
    ModalQrCode,
  },
  mixins: [table],
  data() {
    return {
      modalQr: false,
      selectedSlug: null,
      loading: false,
      fields: [
        { key: 'actions', label: this.$t('labels.actions'), class: 'nowrap' },
        // { key: 'checkbox' },
        { key: 'nomor', label: '#' },
        {
          key: 'nama_pelatihan',
          label: 'Nama Pelatihan',
          sortable: true,
        },
        {
          key: 'tahun',
          label: 'Tahun',
          sortable: true,
        },
        {
          key: 'penyelenggara',
          label: 'Penyelenggara',
          sortable: true,
        },
        {
          key: 'lokasi',
          label: 'Lokasi Pelatihan',
          sortable: true,
        },
        {
          key: 'jadwal',
          label: 'Jadwal Pelatihan',
          sortable: true,
        },
        {
          key: 'bantuan',
          label: 'Data Bantuan',
          sortable: false,
        },
        {
          key: 'tanggal_pemberian',
          label: 'Tanggal Pemberian',
          sortable: true,
        },
        {
          key: 'foto_dokumentasi',
          label: 'Foto Dokumentasi',
          sortable: true,
        },
        {
          key: 'peserta',
          label: 'Biodata Peserta',
          sortable: false,
        },
        {
          key: 'usaha',
          label: 'Data Usaha Peserta',
          sortable: false,
          // thStyle: { width: '500%' },
        },
      ],
    }
  },

  methods: {
    showQr(data) {
      this.modalQr = true
      this.selectedSlug = data
    },
  },
}
</script>

<style>
</style>
