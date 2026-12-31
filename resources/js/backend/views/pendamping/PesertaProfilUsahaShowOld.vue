<template>
  <div>
    <template v-if="!isMobile">
      <b-card v-if="$app.user.is_pendamping">
        <ve-loading
          :active="loading"
          :is-full-screen="false"
          spinner="spinner"
          color="#f46a46"
          size="65"
        ></ve-loading>
        <PesertaInfo
          v-if="$app.user.is_pendamping"
          :model="profil"
          v-cloak
        ></PesertaInfo>
      </b-card>
      <b-card>
        <template slot="header">
          <h3 class="card-title">Profil Usaha</h3>
          <div class="card-options">
            <a :href="urlDownload" target="_blank" class="btn btn-primary mr-2">Cetak PDF</a>
            <b-button
              :to="{
                name: `${
                  $app.user.is_pendamping
                    ? 'peserta_profil_usaha_form'
                    : 'profil_usaha_form'
                }`,
                params: { peserta: pesertaId }
              }"
              variant="success"
              class="btn-pill mr-1"
              size="sm"
              v-b-tooltip.hover
              title="Tambah Profil Usaha"
            >
              <i class="fe fe-plus-circle"></i>
            </b-button>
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
          search-route="admin.peserta-profil-usaha.search"
          delete-route="admin.katalog-usaha.destroy"
          :actions="actions"
          :args-route="{ peserta: id }"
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
            :stacked="stacked"
            :empty-text="$t('labels.datatables.no_results')"
            :empty-filtered-text="$t('labels.datatables.no_matched_results')"
            :fields="fields"
            :items="dataLoadProvider"
            sort-by="created_at"
            :sort-desc="true"
            v-model="showedItems"
          >
            <template slot="checkbox" slot-scope="row">
              <b-form-checkbox
                class="selector"
                :value="row.item.id"
                v-model="selected"
              ></b-form-checkbox>
            </template>
            <template slot="nomor" slot-scope="row">
              <span>{{ getRowNumber(row.index) }}</span>
            </template>
            <template slot="photo" slot-scope="row">
              <b-img fluid :src="row.item.photo" :alt="row.item.nama"></b-img>
            </template>
            <template slot="jenis_usaha" slot-scope="row">
              <span v-text="row.value"></span>
            </template>
            <template slot="website" slot-scope="row">
              <span v-text="row.item.website"></span>
            </template>
            <template slot="active" slot-scope="row">
              <c-switch
                :checked="row.value"
                @change="onActiveToggle(row.item.slug_path)"
              ></c-switch>
            </template>
            <template slot="operasional_usaha" slot-scope="row">
              <b-badge
                :variant="
                  `${row.item.operasional_usaha ? 'success' : 'secondary'}`
                "
                v-if="row.item.operasional_usaha !== null"
              >
                {{
                  row.item.operasional_usaha == 1
                    ? 'Beroperasi'
                    : 'Tidak Beroperasi'
                }}
              </b-badge>
            </template>
            <template slot="verifikasi" slot-scope="row">
              <div v-html="statusVerif(row.item.verifikasi)"></div>
            </template>
            <template slot="actions" slot-scope="row">
              <b-button
                v-if="true"
                size="sm"
                variant="info"
                :to="{
                  name: 'detail_profil_usaha',
                  params: {
                    id: row.item.id,
                    detail: row.item.user_id
                  }
                }"
                v-b-tooltip.hover
                title="Detail"
                class="mr-1"
                style="color: white !important;"
              >
                <i class="fe fe-eye"></i>
              </b-button>
              <b-button
                v-if="true"
                size="sm"
                variant="primary"
                :to="{ name: 'profil_usaha_edit', params: { id: row.item.id } }"
                v-b-tooltip.hover
                :title="$t('buttons.edit')"
                class="mr-1"
                style="color: white !important;"
              >
                <i class="fe fe-edit"></i>
              </b-button>
              <b-button
                v-if="row.item.verifikasi != 1"
                size="sm"
                variant="danger"
                v-b-tooltip.hover
                :title="$t('buttons.delete')"
                @click.stop="onDelete(row.item.id)"
              >
                <i class="fe fe-trash"></i>
              </b-button>
            </template>
          </b-table>
        </b-datatables>
      </b-card>
    </template>
    <template v-if="isMobile">
      <div class="p-6 bg-white">
        <div class="text-right">
          <a :href="urlDownload" target="_blank" class="btn btn-sm btn-primary mr-2" style="margin-top: -14px;">Cetak PDF</a>
          <b-button
            :to="{
              name: 'peserta_profil_usaha_form',
              params: { peserta: pesertaId }
            }"
            variant="success"
            class="btn-pill mt-n4"
            size="sm"
            style="transform:scale(.9)"
          >
            <i class="fe fe-plus-circle"></i>
          </b-button>
          <b-button
            size="sm"
            variant="success"
            class="btn-pill mt-n4"
            @click.stop="onContextMobileChanged"
            style="transform:scale(.9)"
          >
            <i class="fe fe-refresh-cw"></i>
          </b-button>
        </div>

        <!-- mobile -->

        <data-list-mobile
          ref="datasource"
          @context-mobile-changed="onContextMobileChanged"
          search-route="admin.peserta-profil-usaha.search"
          delete-route="admin.katalog-usaha.destroy"
          :actions="actions"
          :args-route="{ peserta: id }"
          title="Profil Usaha"
          :paging="true"
          :filter="false"
          :items="dataLoadProviderMobile"
          :search="true"
          sort-by="created_at"
          :sort-desc="true"
        >
          <template slot="extras" slot-scope="row">
            <b-button
              pill
              size="sm"
              variant="primary"
              class="shadow"
              :to="{
                name: `${
                  $app.user.is_pendamping
                    ? 'katalog_produk_list'
                    : 'katalog_produk'
                }`,
                params: { id: row.item.slug_path }
              }"
            >
              <i class="fe fe-package"></i>
            </b-button>
            
          </template>
          <template slot="action-delete" slot-scope="row">
            <b-dropdown-item
              class="text-danger"
              v-if="row.item.verifikasi != 1"
              v-b-tooltip.hover
              :title="$t('buttons.delete')"
              @click.stop="onDelete(row.item.id)">
              Hapus
            </b-dropdown-item>
          </template>
          <template slot="action-edit" slot-scope="row">
            <b-dropdown-item
              v-if="$app.user.is_peserta"
              :to="{
                name: 'detail_profil_usaha',
                params: {
                    id: row.item.id,
                    detail: row.item.user_id
                  }
              }">Lihat</b-dropdown-item>
            <b-dropdown-item
              v-if="$app.user.is_pendamping"
              :to="{
                name: 'peserta_profil_usaha_edit',
                params: {
                  id: row.item.slug_path,
                  peserta: row.item.slug_peserta
                }
              }">Edit ku</b-dropdown-item>
            <b-dropdown-item
              v-if="$app.user.is_peserta"
              :to="{
                name: 'profil_usaha_edit',
                params: { id: row.item.id }
              }">Edit</b-dropdown-item>
          </template>
          <template slot="title" slot-scope="row">
            <div class="mb-0">
              {{ row.item.nama_usaha }}
            </div>
            <div class="text-muted small mb-0">
              {{ row.item.alamat_usaha }}
            </div>
          </template>
          <template slot="detail" slot-scope="row">
            <b-row no-gutters>
              <b-col cols="8">
                <div class="small">
                  <strong class="small d-block">Email</strong>
                  {{ row.item.email }}
                </div>
                <div class="small">
                  <strong class="small d-block">Ponsel</strong>
                  {{ row.item.ponsel }}
                </div>
                <div class="small">
                  <strong class="small d-block">Mulai beroperasi</strong>
                  {{ row.item.mulai_beroperasi }}
                </div>
              </b-col>
              <b-col cols="4">
                <div class="small">
                  <strong class="small d-block">Jenis Usaha</strong>
                  {{ row.item.jenis_usaha }}
                </div>
                <div class="small">
                  <strong class="small d-block">Kecamatan</strong>
                  {{ row.item.kecamatan }}
                </div>
                <div class="small">
                  <strong class="small d-block">Kabupaten</strong>
                  {{ row.item.kabupaten }}
                </div>
              </b-col>
            </b-row>
          </template>
        </data-list-mobile>
      </div>
    </template>
  </div>
</template>

<script>
import mobilelist from '../../mixins/mobilelist'
import table from '../../mixins/table'
import PesertaInfo from '../parts/PesertaInfo'

export default {
  name: 'PesertaProfilUsahaList',
  components: {
    PesertaInfo
  },
  mixins: [table, mobilelist],
  props: {
    id: {
      type: String,
      default: ''
    }
  },
  data() {
    return {
      modelName: 'katalog_usaha',
      resourceRoute: 'katalog-usaha',
      fields: [
        { key: 'actions', label: this.$t('labels.actions'), class: 'nowrap' },
        { key: 'nomor', label: '#' },
        {
          key: 'nama_usaha',
          label: 'Nama Usaha',
          class: 'text-center'
        },
        {
          key: 'jenis_usaha',
          label: 'Jenis Usaha',
          sortable: true
        },
        {
          key: 'alamat_usaha',
          label: 'Alamat Usaha',
          sortable: true
        },
        {
          key: 'alamat_usaha',
          label: 'Alamat Usaha',
          sortable: true
        },
        {
          key: 'mulai_beroperasi',
          label: 'Mulai Beroperasi',
          class: 'text-center',
          sortable: true
        },
        {
          key: 'email',
          label: 'Email',
          class: 'text-center',
          sortable: false
        },
        {
          key: 'ponsel',
          label: 'Telepon',
          class: 'text-center',
          sortable: false
        },
        {
          key: 'modal_usaha',
          label: 'Modal',
          class: 'text-left',
          sortable: true,
          formatter: value => {
            return this.currencyIndo(value)
          }
        },
        {
          key: 'operasional_usaha',
          label: 'Status Operasional',
          class: 'text-center',
          sortable: false
        },
        {
          key: 'verifikasi',
          label: 'Status Verifikasi',
          class: 'text-center',
          sortable: false
        }
      ],
      actions: null,
      profil: {}
    }
  },
  computed: {
    pesertaId() {
      if (this.$app.user.is_peserta) {
        return this.$app.user.profil.slug_path
      }
      return this.id
    },
    isMobile() {
      if (this.$mq == 'tablet' || this.$mq == 'mobile') {
        return true
      }
      return false
    },
    urlDownload() {
      return `${this.$app.frontend}/download/profil-usaha/${this.$app.user.id}`
    }
  },
  created() {
    if (this.$app.user.is_pendamping) {
      this.fetchPeserta()
    }
  },
  methods: {
    async fetchPeserta() {
      this.loading = true
      let { data } = await this.$http.get(
        this.$app.route('admin.peserta.show', { peserta: this.pesertaId })
      )
      this.profil = data
      this.loading = false
    },
    underDevelop() {
      this.$app.swal({
        title: 'Mohon maaf',
        text: 'Fitur masih dalam tahap development',
        showCloseButton: false,
        showCancelButton: false,
        width: 650,
        imageUrl: '/assets/jakpreneur/on_program.svg',
        imageWidth: 325,
        confirmButtonClass: 'btn-confirm-cust',
        confirmButtonColor: '#ffffff',
        reverseButtons: true
      })
    },
    statusVerif(status) {
      switch (status) {
        case '1':
          return `<span class="badge badge-success">
                Diterima
                </span>`
          break
        case '-1':
          return `<span class="badge badge-danger">
                Ditolak
              </span>`
          break
        case '2':
          return `<span class="badge badge-danger">
                Ditolak
              </span>`
          break

        default:
          return `<span class="badge badge-secondary">
              Menunggu Verifikasi
            </span>`
          break
      }
    },
    currencyIndo(value) {
      var val = (value / 1).toFixed(0).replace('.', ',')
      return 'Rp. ' + val.toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.')
    }
  }
}
</script>
<style>
.btn-confirm-cust,
.btn-cancel-cust {
  border-style: solid !important;
  border-width: 2px !important;
  border-top-color: rgb(70, 127, 207) !important;
  border-bottom-color: rgb(70, 127, 207) !important;
  border-left-color: rgb(70, 127, 207) !important;
  border-right-color: rgb(70, 127, 207) !important;
  font-size: 1.6rem !important;
  margin-bottom: 15px !important;
}
.btn-confirm-cust {
  color: #f46a46 !important;
  border-top-color: #f46a46 !important;
  border-bottom-color: #f46a46 !important;
  border-left-color: #f46a46 !important;
  border-right-color: #f46a46 !important;
}
.btn-confirm-cust:hover {
  background: #f46a46 !important;
  color: #ffffff !important;
}
</style>
