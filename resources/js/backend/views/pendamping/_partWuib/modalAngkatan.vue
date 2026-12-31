<template>
  <!-- 13 juli 2023 -->
  <div>
    <b-card overflow-auto>
      <template slot="header">
        <h3 class="card-title">Daftar Pelatihan Angkatan Wuib</h3>
        <div class="card-options">
          <b-button
            v-if="!this.$app.user.is_admin_skpd"
            @click="formAngkatan()"
            variant="success"
            class="btn-pill mr-1"
            size="sm"
            v-b-tooltip.hover
            title="List Angkatan"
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
        search-route="admin.pelatihan-wuib-pendamping.show-angkatan"
        delete-route="admin.pelatihan-wuib-pendamping.destroyAngkatan"
        action-route="admin.event.batch_action"
        :args-route="{ slug_path: slugPelatihan.slug_path }"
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
          :sort-desc="true"
          v-model="showedItems"
          sort-by="ref_pelatihan_wuib_angkatan.created_at"
        >
          <template slot="jadwal" slot-scope="row">
            <div class="mb-2">
              <div class="font-weight-bold small mb-0 text-dark">
                Jadwal Pemberkasan
              </div>
              <small>
                {{ row.item.tanggal_mulai_pemberkasan | formatDateNoTime }} s/d
                {{ row.item.tanggal_selesai_pemberkasan | formatDateNoTime }}
              </small>
            </div>
            <div class="mb-2">
              <div class="font-weight-bold small mb-0 text-dark">
                Jadwal Pelatihan
              </div>
              <small>
                {{ row.item.tanggal_mulai_pelatihan | formatDateNoTime }} s/d
                {{ row.item.tanggal_selesai_pelatihan | formatDateNoTime }}
              </small>
            </div>
          </template>
          <template slot="status" slot-scope="row">
            <div class="mb-2">
              <div class="font-weight-bold small mb-0 text-dark">
                Pemberkasan
              </div>
              <b-badge variant="info">
                {{ row.item.status_pemberkasan }}
              </b-badge>
            </div>
            <div class="mb-2">
              <div class="font-weight-bold small mb-0 text-dark">Pelatihan</div>
              <b-badge variant="success">
                {{ row.item.status_pelatihan }}
              </b-badge>
            </div>
          </template>
          <template slot="lokasi" slot-scope="row">
            <div class="mb-2">
              <div class="font-weight-bold small mb-0 text-dark">
                Pemberkasan
              </div>
              <span>
                {{ row.item.lokasi_pemberkasan }}
              </span>
            </div>
            <div class="mb-2">
              <div class="font-weight-bold small mb-0 text-dark">Pelatihan</div>
              <span>
                {{ row.item.lokasi_pelatihan }}
              </span>
            </div>
          </template>
          <template slot="actions" slot-scope="row">
            <b-button
              v-if="!$app.user.is_admin_skpd"
              size="sm"
              variant="success"
              v-b-tooltip.hover
              title="Tambah Peserta Angkatan Wuib"
              class="mr-1"
              @click="addPeserta(row.item.slug_path)"
              ><i class="fe fe-user-plus"></i
            ></b-button>
            <b-button
              size="sm"
              variant="info"
              v-b-tooltip.hover
              title="Lihat Peserta Angkatan Wuib"
              class="mr-1"
              @click="showPeserta(row.item.slug_path)"
              ><i class="fe fe-users"></i
            ></b-button>
            <b-button
              v-if="!$app.user.is_admin_skpd"
              size="sm"
              variant="danger"
              v-b-tooltip.hover
              :title="$t('buttons.delete')"
              :disabled="row.item.kuota_terpakai > 0"
              @click.stop="onDelete(row.item.slug_path)"
            >
              <i class="fe fe-trash"></i>
            </b-button>
          </template>
        </b-table>
      </b-datatables>
      <b-modal v-model="showAdd" size="xl" hide-footer hide-header centered>
        <modal-add-peserta :slug="slugAngkatan"></modal-add-peserta>
      </b-modal>
      <b-modal v-model="showList" size="lg" hide-footer centered>
        <modal-list-peserta :slug="slugAngkatan"></modal-list-peserta>
      </b-modal>
      <b-modal v-model="showForm" size="lg" hide-footer hide-header>
        <ve-loading
          :active="loading"
          :is-full-screen="false"
          spinner="spinner"
          color="#f46a46"
          size="65"
        ></ve-loading>

        <form
          @submit.prevent="onSubmit"
          enctype="multipart/form-data"
          :novalidate="true"
          class="angkatan-wuib-form"
        >
          <b-row>
            <b-col xl="12" class="mr-auto">
              <b-card>
                <template slot="header">
                  <h3 class="card-title">
                    {{ isNew ? 'Tambah Angkatan Wuib' : 'Edit Angkatan Wuib' }}
                  </h3>
                </template>
                <b-form-group
                  label="Nama Angkatan"
                  label-for="nama"
                  :label-cols="3"
                >
                  <b-form-input
                    id="nama"
                    name="nama"
                    v-model="model.nama"
                    v-validate="'required'"
                    data-vv-name="nama"
                    data-vv-as="Nama Pelatihan"
                    data-vv-delay="600"
                    required
                    :class="{ 'is-invalid': errors.has('nama') }"
                    autocomplete="off"
                  >
                  </b-form-input>
                  <invalid-feedback
                    :error="errors.first('nama')"
                  ></invalid-feedback>
                </b-form-group>
                <b-row no-gutters>
                  <b-col lg="3" md="3" sm="12">Jadwal</b-col>
                  <b-col lg="4" md="5" sm="12" class="mr-2 pr-2">
                    <b-form-group
                      label="Mulai Pelatihan"
                      label-for="tanggal_mulai_pemberkasan"
                    >
                      <template slot="label">
                        <small
                          ><i class="fe fe-chevrons-down font-weight-bold"></i>
                          Mulai Pemberkasan</small
                        >
                      </template>
                      <b-input-group>
                        <p-datetimepicker
                          id="tanggal_mulai_pemberkasan"
                          name="tanggal_mulai_pemberkasan"
                          :config="configDate"
                          v-model="model.tanggal_mulai_pemberkasan"
                          class="col-10"
                          v-validate="'required'"
                          data-vv-name="tanggal_mulai_pemberkasan"
                          data-vv-as="Mulai Pemberkasan"
                          data-vv-delay="600"
                          :class="{
                            'is-invalid': errors.has(
                              'tanggal_mulai_pemberkasan'
                            )
                          }"
                          required
                        ></p-datetimepicker>
                        <b-input-group-append>
                          <b-input-group-text data-toggle>
                            <i class="fe fe-calendar"></i>
                          </b-input-group-text>
                          <b-input-group-text data-clear>
                            <i class="fe fe-x-circle"></i>
                          </b-input-group-text>
                        </b-input-group-append>
                      </b-input-group>
                      <invalid-feedback
                        :error="errors.first('tanggal_mulai_pemberkasan')"
                      ></invalid-feedback>
                    </b-form-group>
                    <b-form-group
                      label="Selesai Pemberkasan"
                      label-for="tanggal_selesai_pemberkasan"
                    >
                      <template slot="label">
                        <small
                          ><i class="fe fe-chevrons-up font-weight-bold"></i>
                          Selesai Pemberkasan</small
                        >
                      </template>
                      <b-input-group>
                        <p-datetimepicker
                          id="tanggal_selesai_pemberkasan"
                          name="tanggal_selesai_pemberkasan"
                          :config="configDate"
                          v-model="model.tanggal_selesai_pemberkasan"
                          class="col-10"
                          v-validate="'required'"
                          data-vv-name="tanggal_selesai_pemberkasan"
                          data-vv-as="Selesai Pemberkasan"
                          data-vv-delay="600"
                          :class="{
                            'is-invalid': errors.has(
                              'tanggal_selesai_pemberkasan'
                            )
                          }"
                          required
                        ></p-datetimepicker>
                        <b-input-group-append>
                          <b-input-group-text data-toggle>
                            <i class="fe fe-calendar"></i>
                          </b-input-group-text>
                          <b-input-group-text data-clear>
                            <i class="fe fe-x-circle"></i>
                          </b-input-group-text>
                        </b-input-group-append>
                      </b-input-group>
                      <invalid-feedback
                        :error="errors.first('tanggal_selesai_pemberkasan')"
                      ></invalid-feedback>
                    </b-form-group>
                  </b-col>
                  <b-col lg="4" md="5" sm="12" class="ml-2 pl-2">
                    <b-form-group
                      label="Mulai Pelatihan"
                      label-for="tanggal_mulai_pelatihan"
                    >
                      <template slot="label">
                        <small
                          ><i class="fe fe-chevrons-down font-weight-bold"></i>
                          Mulai Pelatihan</small
                        >
                      </template>
                      <b-input-group>
                        <p-datetimepicker
                          id="tanggal_mulai_pelatihan"
                          name="tanggal_mulai_pelatihan"
                          :config="configDate"
                          v-model="model.tanggal_mulai_pelatihan"
                          class="col-10"
                          v-validate="'required'"
                          data-vv-name="tanggal_mulai_pelatihan"
                          data-vv-as="Mulai Pelatihan"
                          data-vv-delay="600"
                          :class="{
                            'is-invalid': errors.has('tanggal_mulai_pelatihan')
                          }"
                          required
                        ></p-datetimepicker>
                        <b-input-group-append>
                          <b-input-group-text data-toggle>
                            <i class="fe fe-calendar"></i>
                          </b-input-group-text>
                          <b-input-group-text data-clear>
                            <i class="fe fe-x-circle"></i>
                          </b-input-group-text>
                        </b-input-group-append>
                      </b-input-group>
                      <invalid-feedback
                        :error="errors.first('tanggal_mulai_pelatihan')"
                      ></invalid-feedback>
                    </b-form-group>
                    <b-form-group
                      label="Selesai Pelatihan"
                      label-for="tanggal_selesai_pelatihan"
                    >
                      <template slot="label">
                        <small
                          ><i class="fe fe-chevrons-up font-weight-bold"></i>
                          Selesai Pelatihan</small
                        >
                      </template>
                      <b-input-group>
                        <p-datetimepicker
                          id="tanggal_selesai_pelatihan"
                          name="tanggal_selesai_pelatihan"
                          :config="configDate"
                          v-model="model.tanggal_selesai_pelatihan"
                          class="col-10"
                          v-validate="'required'"
                          data-vv-name="tanggal_selesai_pelatihan"
                          data-vv-as="Selesai Pelatihan"
                          data-vv-delay="600"
                          :class="{
                            'is-invalid': errors.has(
                              'tanggal_selesai_pelatihan'
                            )
                          }"
                          required
                        ></p-datetimepicker>
                        <b-input-group-append>
                          <b-input-group-text data-toggle>
                            <i class="fe fe-calendar"></i>
                          </b-input-group-text>
                          <b-input-group-text data-clear>
                            <i class="fe fe-x-circle"></i>
                          </b-input-group-text>
                        </b-input-group-append>
                      </b-input-group>
                      <invalid-feedback
                        :error="errors.first('tanggal_selesai_pelatihan')"
                      ></invalid-feedback>
                    </b-form-group>
                  </b-col>
                </b-row>
                <b-form-group
                  label="Lokasi Pemberkasan"
                  label-for="lokasi_pemberkasan"
                  :label-cols="3"
                >
                  <b-form-input
                    id="lokasi_pemberkasan"
                    name="lokasi_pemberkasan"
                    v-model="model.lokasi_pemberkasan"
                    v-validate="'required'"
                    data-vv-name="lokasi_pemberkasan"
                    data-vv-as="Lokasi Pemberkasan"
                    data-vv-delay="600"
                    required
                    :class="{ 'is-invalid': errors.has('lokasi_pemberkasan') }"
                    autocomplete="off"
                  >
                  </b-form-input>
                  <invalid-feedback
                    :error="errors.first('lokasi_pemberkasan')"
                  ></invalid-feedback>
                </b-form-group>
                <b-form-group
                  label="Lokasi Pelatihan"
                  label-for="lokasi_pelatihan"
                  :label-cols="3"
                >
                  <b-form-input
                    id="lokasi_pelatihan"
                    name="lokasi_pelatihan"
                    v-model="model.lokasi_pelatihan"
                    v-validate="'required'"
                    data-vv-name="lokasi_pelatihan"
                    data-vv-as="Lokasi Pelatihan"
                    data-vv-delay="600"
                    required
                    :class="{ 'is-invalid': errors.has('lokasi_pelatihan') }"
                    autocomplete="off"
                  >
                  </b-form-input>
                  <invalid-feedback
                    :error="errors.first('lokasi_pelatihan')"
                  ></invalid-feedback>
                </b-form-group>
                <b-form-group
                  label="Kuota Peserta"
                  label-for="kuota"
                  :label-cols="3"
                >
                  <b-form-input
                    id="kuota"
                    name="kuota"
                    v-model="model.kuota"
                    v-validate="'required'"
                    data-vv-name="kuota"
                    data-vv-as="kuota"
                    data-vv-delay="600"
                    required
                    :class="{ 'is-invalid': errors.has('kuota') }"
                    autocomplete="off"
                  >
                  </b-form-input>
                  <invalid-feedback
                    :error="errors.first('kuota')"
                  ></invalid-feedback>
                </b-form-group>
              </b-card>
            </b-col>
          </b-row>
          <b-row slot="footer">
            <b-col md class="text-center">
              <b-button
                @click="closeModal()"
                exact
                variant="danger"
                class="mr-1"
                size="sm"
                >{{ $t('buttons.back') }}</b-button
              >
              <b-button
                type="submit"
                variant="success"
                size="sm"
                :disabled="loading"
                >{{ isNew ? 'Simpan' : 'Update' }}</b-button
              >
            </b-col>
          </b-row>
        </form>
      </b-modal>
    </b-card>
  </div>
</template>

<script>
import table from '../../../mixins/table'
import form from '../../../mixins/form'
let URL = window.URL || window.webkitURL

export default {
  name: 'ModalAngkatan',
  components: {
    modalAddPeserta: () =>
      import('@/backend/views/pendamping/_partWuib/modalAddPeserta.vue'),
    modalListPeserta: () =>
      import('@/backend/views/pendamping/_partWuib/modalListPeserta')
  },
  mixins: [table, form],

  props: {
    slugPelatihan: {
      type: Object,
      default: null
    }
  },
  data() {
    return {
      loading: false,
      showAdd: false,
      showList: false,
      showForm: false,
      slugAngkatan: null,
      namaModal: 'pelatihan_id',
      user: this.$app.user,
      fields: [
        { key: 'actions', label: this.$t('labels.actions'), class: 'nowrap' },
        {
          key: 'nama',
          label: 'Angkatan',
          sortable: true,
          thStyle: 'width: 20%'
        },
        {
          key: 'jadwal',
          label: 'jadwal',
          sortable: true,
          thStyle: 'width: 20%'
        },
        {
          key: 'lokasi',
          label: 'lokasi',
          sortable: true,
          thStyle: 'width: 20%'
        },
        {
          key: 'kuota',
          label: 'kuota',
          sortable: true
        },
        {
          key: 'kuota_terpakai',
          label: 'Kuota Terpakai',
          sortable: true
        },
        {
          key: 'status',
          label: 'status',
          sortable: true,
          thStyle: 'width: 20%'
        }
      ],
      model: {
        nama: null,
        tanggal_mulai_pemberkasan: null,
        tanggal_selesai_pemberkasan: null,
        tanggal_mulai_pelatihan: null,
        tanggal_selesai_pelatihan: null,
        tanggal_mulai_pemberkasan: null,
        kuota: null
      },
      configDate: {
        wrap: true,
        time_24hr: true,
        enableTime: true,
        onChange: function(selectedDates, dateStr, instance) {
          instance.close()
        }
      }
    }
  },
  methods: {
    addPeserta(data) {
      this.showAdd = true
      this.slugAngkatan = data
    },
    showPeserta(data) {
      this.showList = true
      this.slugAngkatan = data
    },
    formAngkatan() {
      this.showForm = true
    },
    closeModal() {
      this.showForm = false
    },
    async onSubmit() {
      let isSuccess = await this.$validator.validate()
      if (!isSuccess) return false

      this.loading = true
      // console.log(this.slugPelatihan.slug_path)

      let slugPelatihan = this.slugPelatihan.slug_path
      let router = this.$router
      let action = this.isNew
        ? this.$app.route('admin.pelatihan-wuib-pendamping.storeAngkatan', {
            slug_path: slugPelatihan
          })
        : this.$app.route('admin.pelatihan-wuib-pendamping.updateAgkatan', {
            [this.namaModal]: this.id
          })
      let formData = this.$app.objectToFormData(this.model)

      if (!this.isNew) {
        formData.append('_method', 'PATCH')
      }

      try {
        let { data } = await this.$http.post(action, formData)

        this.$app.noty[data.status](data.message)
        if (data.status == 'success') {
          // router.push({name: 'event_stakeholder', params: {id: data.data.slug_path}})
          router.go(-0)
        } else {
          router.go(-0)
        }
      } catch (e) {
        // Validation errors
        if (e.status === 400) {
          this.$app.error(e.message)
          this.loading = false
          return
        }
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
        this.$app.error(e)
      }
    }
  }
}
</script>

<style></style>
