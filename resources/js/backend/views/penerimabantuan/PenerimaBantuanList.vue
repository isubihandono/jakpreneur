<template>
  <div>
    <b-card>
      <template slot="header">
        <h3 class="card-title">Daftar Penerima Bantuan</h3>
        <div class="card-options" v-if="!$app.user.is_admin_skpd && !$app.user.is_pendamping">
          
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
        search-route="admin.penerimabantuan.search"
        delete-route="admin.penerimabantuan.destroy"
        action-route="admin.penerimabantuan.batch_action"
        :length-change="true"
        :paging="true"
        :infos="true"
        :search="true"
        :export-data="true"
        :selected.sync="selected"
      >
        <b-table
          ref="datatable"
          striped
          bordered
          show-empty
          responsive
          :stacked="stacked"
          no-local-sorting
          :empty-text="$t('labels.datatables.no_results')"
          :empty-filtered-text="$t('labels.datatables.no_matched_results')"
          :fields="fields"
          :items="dataLoadProvider"
          sort-by="created_at"
          :sort-desc="false"
        >
          <template slot="nomor" slot-scope="row">
            <span>{{ getRowNumber(row.index) }}</span>
          </template>
          <template slot="active" slot-scope="row">
            <c-switch
              v-if="row.item.can_edit"
              :checked="row.value"
              :disabled="$app.user.is_admin_umkm"
              @change="onActiveToggle(row.item.slug_path)"
            ></c-switch>
          </template>
          <template slot="photo" slot-scope="row">
            <b-img fluid :src="row.item.photo" :alt="row.item.nama"></b-img>
          </template>
          <template slot="tanggal" slot-scope="{item}">
            <div>
              <div class="fw-600 fs-nano">
                Tanggal Mulai :
              </div>
              {{ item.tanggal_mulai ? item.tanggal_mulai : '-' | formatDateNoTime }}
            </div>
            <div>
              <div class="fw-600 fs-nano">
                Tanggal Selesai :
              </div>
              {{ item.tanggal_selesai ? item.tanggal_selesai : '-' | formatDateNoTime }}
            </div>
          </template>
          <template slot="keterangan" slot-scope="row">
            <small>
              <read-more more-str="read more" :text="row.item.keterangan ? row.item.keterangan : '-'" link="#" less-str="read less" :max-chars="250"></read-more>
            </small>
          </template>
          <template slot="poster" slot-scope="row">
            <div class="text-center">
              <b-img :src="row.item.image" width="150"></b-img>
            </div>
          </template>
          <template slot="actions" slot-scope="row">
            <b-button
              v-if="row.item.can_edit"
              size="sm"
              variant="primary"
              :to="{name: 'penerimabantuan_edit', params: {id: row.item.slug_path}}"
              v-b-tooltip.hover
              :title="$t('buttons.edit')"
              class="mr-1"
            >
              <i class="fe fe-edit"></i>
            </b-button>
            <b-button
              v-if="row.item.can_delete"
              size="sm"
              variant="danger"
              v-b-tooltip.hover
              :title="$t('buttons.delete')"
              @click.stop="onDelete(row.item.slug_path)"
            >
              <i class="fe fe-trash"></i>
            </b-button>
          </template>
        </b-table>
      </b-datatables>
    </b-card>
  </div>
</template>

<script>
import table from '@/backend/mixins/table'
import moment from 'moment'

export default {
  name: 'PenerimaBantuanList',
  mixins: [table],
  data() {
    return {
      modelName: 'penerimabantuan',
      resourceRoute: 'penerimabantuan',
      pending: false,
      fields: [
        //{ key: 'actions', label: this.$t('labels.actions'), class: 'nowrap' },
        { key: 'nomor', label: '#' },
        // {
        //   key: 'active',
        //   label: 'Active',
        // },
        {
          key: 'photo',
          label: 'Foto Profil',
          class: 'text-center'
        },
        {
          key: 'nik',
          label: 'NIK',
          sortable: true
        },
        {
          key: 'nama',
          label: 'Nama Lengkap',
          sortable: true
        },
        {
          key: 'alamat',
          label: 'Alamat',
          sortable: true
        },
        {
          key: 'kecamatan',
          label: 'Kecamatan',
          class: 'text-center',
          sortable: true
        },
        {
          key: 'ponsel',
          label: 'Telepon',
          class: 'text-center',
          sortable: true
        },
        {
          key: 'nama_pelatihan',
          label: 'Nama Pelatihan',
          class: 'text-center',
          sortable: true
        },
        {
          key: 'tanggal',
          label: 'Tanggal Pelatihan',
          class: 'text-center'
        },
        {
          key: 'alat_yang_diterima',
          label: 'Alat Yang Diterima',
          class: 'text-center',
          sortable: true
        },
        {
          key: 'no_bast',
          label: 'NO. Bast',
          class: 'text-center',
          sortable: true
        },
        {
          key: 'tgl_bast',
          label: 'Tanggal Bast',
          class: 'text-center',
          sortable: true
        },
        {
          key: 'kota_kabupaten_administrasi',
          label: 'Kota Administrasi',
          class: 'text-center',
          sortable: true
        },
        {
          key: 'nominal',
          label: 'Nominal',
          class: 'text-center',
          sortable: true
        },
      ],
      actions: null
    }
  },
  methods: {}
}
</script>

<style lang="scss">
  #modal-banner {
    .modal-content {
      box-shadow: 0 5px 25px rgba(0,0,0,.1);
      border: none;
      border-radius: .5rem;

      .image-preview {
        border-radius: .35rem;
        margin: .7rem 0;
        width: 350px;
        height: auto;
        transition: ease-in-out 0.3s;
        img {
          border-radius: .35rem;
          width: 350px;
          height: auto;
          &.image-cover {
            object-fit: cover;
            object-position: right top;
          }
        }
      }
    }
  }
</style>