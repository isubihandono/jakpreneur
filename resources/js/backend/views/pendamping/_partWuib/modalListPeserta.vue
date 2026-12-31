<template>
  <!-- 13 juli 2023 -->
  <div>
    <ve-loading
      :active="loading"
      :is-full-screen="false"
      spinner="spinner"
      color="#f46a46"
      size="65"
    ></ve-loading>
    <b-card overflow-auto>
      <b-tabs content-class="border-0" active-tab-class="p-0 mt-4">
        <b-tab title="peserta">
          <b-card>
            <template slot="header">
              <h3 class="card-title">List Peserta Angkatan</h3>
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
              search-route="admin.pelatihan-wuib-pendamping.list-peserta"
              delete-route="admin.pelatihan-wuib-pendamping.destroyPesertaAngkatan"
              action-route="admin.event.batch_action"
              :args-route="{ slug_path: slug }"
              :length-change="true"
              :paging="true"
              :infos="false"
              :search="true"
              :export-data="false"
              :selected.sync="selected.peserta_id"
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
                :empty-filtered-text="
                  $t('labels.datatables.no_matched_results')
                "
                :fields="fields"
                :items="dataLoadProvider"
                sort-by="peserta_pelatihan_wuib.created_at"
                :sort-desc="true"
                v-model="showedItems"
              >
                <template slot="status" slot-scope="row">
                  <b-badge v-if="row.item.status == 'ikut'" variant="info">
                    <span>Ikut</span>
                  </b-badge>
                  <b-badge
                    v-if="row.item.status == 'tidak_ikut'"
                    variant="danger"
                  >
                    <span>Tidak Ikut</span>
                  </b-badge>
                </template>
                <template slot="actions" slot-scope="row">
                  <!-- {{ row.item }} -->
                  <b-button
                    v-if="!$app.user.is_admin_skpd"
                    type="button"
                    size="sm"
                    @click.prevent="changePeserta(row.item.id)"
                    variant="warning"
                    v-b-tooltip.hover
                    title="Ganti Peserta"
                    class="mr-1"
                  >
                    <i class="fe fe-edit"></i>
                  </b-button>
                  <b-button
                    v-if="!$app.user.is_admin_skpd"
                    size="sm"
                    variant="danger"
                    v-b-tooltip.hover
                    :title="$t('buttons.delete')"
                    :disabled="row.item.is_kasatpel == 1"
                    @click.stop="onDelete(row.item.slug_path)"
                  >
                    <i class="fe fe-trash"></i>
                  </b-button>
                </template>
              </b-table>
            </b-datatables>
          </b-card>
        </b-tab>
        <b-tab title="Waiting List">
          <waiting-list-peserta></waiting-list-peserta>
        </b-tab>
      </b-tabs>
    </b-card>
    <b-modal v-model="modalChange" centered hide-footer size="lg">
      <b-card>
        <form @submit.prevent="changePesertaWuib">
          <b-datatables
            ref="datasource"
            @context-changed="onContextChanged"
            search-route="admin.pelatihan-wuib-pendamping.waiting-list-peserta"
            delete-route="admin.facility.destroyPengumuman"
            action-route="admin.event.batch_action"
            :length-change="true"
            :paging="true"
            :infos="false"
            :search="true"
            :export-data="false"
            :selected.sync="selected.peserta_id"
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
              :fields="fields1"
              :items="dataLoadProvider"
              sort-by="peserta_pelatihan_wuib.created_at"
              :sort-desc="true"
              v-model="showedItems"
            >
              <template slot="checkbox" slot-scope="row">
                <!-- {{ row.item }} -->
                <b-form-checkbox
                  id="kolom"
                  name="kolom"
                  :value="row.item.id"
                  data-vv-as="Kolom data"
                  data-vv-delay="600"
                  class="selector"
                  v-model="selected.peserta_id"
                ></b-form-checkbox>
              </template>

              <template slot="status" slot-scope="row">
                <b-badge
                  v-if="row.item.status == 'belum_validasi'"
                  variant="info"
                >
                  <span>Belum Validasi</span>
                </b-badge>
                <b-badge v-if="row.item.status == 'ikut'" variant="info">
                  <span>Ikut</span>
                </b-badge>
                <b-badge
                  v-if="row.item.status == 'tidak_ikut'"
                  variant="danger"
                >
                  <span>Tidak Ikut</span>
                </b-badge>
              </template>
              <template slot="actions" slot-scope="row">
                <!-- {{ row.item }} -->
                <b-button
                  type="button"
                  size="sm"
                  :href="row.item.original_file"
                  variant="primary"
                  v-b-tooltip.hover
                  title="Surat Pernyataan"
                  class="mr-1"
                  download
                >
                  <i class="fe fe-download"></i>
                </b-button>
              </template>
            </b-table>
          </b-datatables>
          <b-row slot="footer">
            <b-col>
              <b-button
                @click.stop="closeModal()"
                exact
                class="float-right"
                variant="danger"
                size="sm"
                >Batal</b-button
              >
            </b-col>
            <b-col>
              <b-button
                type="submit"
                variant="success"
                size="sm"
                class="float-left"
                >Validasi</b-button
              >
            </b-col>
          </b-row>
        </form>
      </b-card>
    </b-modal>
  </div>
</template>

<script>
import table from '../../../mixins/table'
import form from '../../../mixins/form'
export default {
  name: 'ModalListPeserta',
  components: {
    WaitingListPeserta: () =>
      import(
        /* webpackChunkName: "admin-ref" */ '@/backend/views/pendamping/_partWuib/WaitingListPeserta'
      )
  },
  mixins: [table, form],
  props: {
    slug: {
      type: String,
      default: null
    }
  },

  data() {
    return {
      loading: false,
      modalChange: false,
      idPeserta: null,
      selected: {
        peserta_id: []
      },
      fields: [
        { key: 'actions', label: this.$t('labels.actions'), class: 'nowrap' },
        // { key: 'checkbox' },
        {
          key: 'nama',
          label: 'Nama',
          sortable: true
        },
        {
          key: 'nik',
          label: 'NIK',
          sortable: true
        },
        {
          key: 'kk',
          label: 'KK',
          sortable: true
        },
        {
          key: 'nama_usaha',
          label: 'Nama Usaha',
          sortable: true
        },
        {
          key: 'status',
          label: 'status',
          sortable: true
        },
        {
          key: 'jenis_usaha',
          label: 'Jenis Usaha',
          sortable: true
        }
      ],
      fields1: [
        { key: 'actions', label: this.$t('labels.actions'), class: 'nowrap' },
        { key: 'checkbox', label: '' },
        {
          key: 'nama',
          label: 'Nama',
          sortable: true
        },
        {
          key: 'nik',
          label: 'NIK',
          sortable: true
        },
        {
          key: 'kk',
          label: 'KK',
          sortable: true
        },
        {
          key: 'nama_usaha',
          label: 'Nama Usaha',
          sortable: true
        },
        {
          key: 'status',
          label: 'status',
          sortable: true
        },
        {
          key: 'jenis_usaha',
          label: 'Jenis Usaha',
          sortable: true
        }
      ]
    }
  },
  methods: {
    changePeserta(data) {
      this.modalChange = true
      this.idPeserta = data
    },
    closeModal() {
      this.modalChange = false
    },
    async changePesertaWuib() {
      let vm = this
      let verif = await vm.$app.swal({
        title:
          'Anda akan mengganti peserta sebelumnya dan memverifikasi data peserta yang baru dan Akan mengundang peserta ke tahap berikut nya. Anda yakin?',
        type: 'warning',
        showCancelButton: true,
        cancelButtonText: 'Batal',
        confirmButtonColor: '#e55400',
        confirmButtonText: 'Ya! Setuju.'
      })
      if (verif.value) {
        let id = vm.idPeserta
        let action = vm.$app.route(
          'admin.pelatihan-wuib-pendamping.change-peserta',
          {
            id: id
          }
        )
        this.loading = true

        let frm = new FormData()
        // frm.append('_method', 'POST')
        let peserta = this.selected

        let formData = this.$app.objectToFormData(peserta, frm)
        try {
          let { data } = await this.$http.post(action, formData)
          this.loading = false

          this.$app.noty[data.status](data.message)
          // this.resetForm()
          if (data.status == 'success') {
            this.$router.go(-0)
          }
        } catch (e) {
          this.loading = false

          if (!e.response) {
            this.$app.error(e)
            return
          }

          // Validation errors
          if (e.response.status === 422) {
            this.validation = e.response.data
            return
          }

          // session expire errors
          if (e.response.status === 419) {
            this.$app.error('auth session has expire, refreshing the page...')
            window.location.href = '/login'
            return
          }

          let { data } = e.response
          if (typeof data.message !== 'undefined') {
            this.$app.error(data.message)
          }
        }
      }
    }
  }
}
</script>

<style></style>
