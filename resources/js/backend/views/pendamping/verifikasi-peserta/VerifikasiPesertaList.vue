<template>
  <div>
    <b-card v-if="$app.user.can('Verifikasi Peserta')">
      <template slot="header">
        <h3 class="card-title">Daftar Peserta</h3>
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
        search-route="admin.lihat-peserta.search-have-usaha"
        :args-route="{filter: filterStatus}"
        :length-change="true"
        :paging="true"
        :infos="true"
        :search="true"
        :export-data="false"
        :selected.sync="selected"
      >
        <template slot="filterDate">
          <b-row>
            <b-col sm="3">
              <b-form-group label="Filter" label-for="filter">
                <b-form-select
                  v-model="filterStatus"
                  :options="$app.user.is_kasatpel ? filtersOptStatusKasatpel : filtersOptStatus"
                  value-field="status"
                  text-field="text"
                ></b-form-select>
              </b-form-group>
            </b-col>
          </b-row>
        </template>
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
          <template slot="nomor" slot-scope="row">
            <span>{{ getRowNumber(row.index) }}</span>
          </template>
          <template slot="active" slot-scope="row">
            <c-switch :disabled="true" :checked="row.value"></c-switch>
          </template>
          <template slot="status" slot-scope="row">
            <b-badge variant="info" v-if="row.item.is_verified == 1" class="p-1 pl-2 pr-2" pill>
              <i class="fe fe-clock"></i> Ajukan
            </b-badge>
            <b-badge variant="danger" v-if="row.item.is_verified == 0" class="p-1 pl-2 pr-2" pill>
              <i class="fe fe-x-circle"></i> Tertolak
            </b-badge>
            <b-badge variant="success" v-if="row.item.is_verified == 2" class="p-1 pl-2 pr-2" pill>
              <i class="fe fe-check-circle"></i> Terverifikasi
            </b-badge>
            <b-badge variant="secondary" v-if="row.item.is_verified === null" class="p-1 pl-2 pr-2" pill>
              <i class="fe fe-circle"></i> Belum Diverifikasi
            </b-badge>
          </template>
          <template slot="actions" slot-scope="row">
            <b-button
              v-if="!$app.user.is_kasatpel"
              size="sm"
              variant="info"
              :to="{name: 'verifikasi_peserta', params: {id: row.item.slug_path}}"
              v-b-tooltip.hover
              title="Lihat Peserta"
              class="mr-1"
            >
              <i class="fe fe-eye"></i>
            </b-button>
            <b-button
              v-if="$app.user.is_kasatpel"
              size="sm"
              variant="success"
              :to="{name: 'validasi_peserta', params:{id: row.item.slug_path}}"
              v-b-tooltip.hover
              title="Validasi Peserta"
              class="mr-1"
            >
              <i class="fe fe-check"></i>
            </b-button>
          </template>
        </b-table>
      </b-datatables>
    </b-card>

    <!-- modal validasi -->
    <b-modal size="md" id="form-validasi" hide-footer centered v-model="modal">
      <template slot="modal-title">Validasi Peserta</template>
      <ve-loading :active="loadingValidasi" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading>
      <b-card class="shadow-none">
        <b-form @submit.prevent="onSubmit">
          <div>
            <b-form-group label="Status">
              <b-form-radio-group
                id="status_validasi"
                v-model="model.status_validasi"
                :options="optionsValidate"
                name="status_validasi"
                required
              ></b-form-radio-group>
            </b-form-group>
            <b-button
              type="submit"
              variant="success"
              size="md"
              :disabled="loadingValidasi"
              class="mt-2 float-right"
            >Validasi</b-button>
          </div>
        </b-form>
      </b-card>
    </b-modal>
  </div>
</template>

<script>
import table from '../../../mixins/table'

export default {
  name: 'VerifikasiPesertaList',
  mixins: [table],
  data() {
    return {
      modelName: 'lihat_peserta',
      resourceRoute: 'peserta-verifikasi',
      loading: false,
      loadingValidasi: false,
      loadingData: false,
      modal: false,
      optionsKategori: [],
      fields: [
        { key: 'actions', label: this.$t('labels.actions'), class: 'nowrap' },
        { key: 'nomor', label: '#' },
        {
          key: 'nama',
          label: 'Nama Lengkap',
          sortable: true
        },
        {
          key: 'nik',
          label: 'NIK',
          sortable: true
        },
        {
          key: 'email',
          label: 'Email',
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
          key: 'status',
          label: 'Status',
          class: 'text-center',
        }
      ],
      model: {
        status_validasi: '2',
      },
      optionsValidate: [
        { text: 'Terima', value: '2' },
        { text: 'Tolak', value: '0' },
      ],
      slug: '',
      filterStatus : 'all',
      filtersOptStatus: [
        { status: "all", text: "Semua" },
        { status: "verif", text: "Terverifikasi" },
        { status: "ajukan", text: "Ajukan" },
        { status: "tolak", text: "Tertolak" },
        { status: "belum", text: "Belum Terverifikasi" },
      ],
      filtersOptStatusKasatpel: [
        { status: "all", text: "Semua" },
        { status: "verif", text: "Terverifikasi" },
        { status: "ajukan", text: "Ajukan" },
        { status: "tolak", text: "Tertolak" },
      ]
    }
  },
  watch:{
    filterStatus: {
      handler(data){
        this.onFilter(data);
      }
    },
  },
  async created(){
  },
  methods: {
    validatePeserta(params) {
      this.modal = true
      this.slug=params;
    },
    async onSubmit() {
      this.loadingValidasi = true
      let action = this.$app.route('admin.lihat-peserta.validasi-peserta')

      try {
        let { data } = await this.$http.post(action, {
          status: this.model.status_validasi,
          slug: this.slug,
        })

        this.$app.noty[data.status](data.message)
        if(data.status == 'success') {
          this.$refs.datatable.refresh()
          this.model.status_validasi = '2'
        }
      } catch (e) {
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

        this.$app.error(e)
      }
      this.loadingValidasi = false
      this.modal = false
    },
    onFilter(data){
      this.filterStatus = data
      this.onContextChanged()
    }
  }
}
</script>

<style lang="scss">
.confirmation-data {
  .header {
    font-size: 1.1rem;
    font-weight: bold;
    .close-btn {
      cursor: pointer;
      &:hover {
        font-weight: bolder;
      }
    }
  }
  padding: .8rem 1.1rem;
  .pp, .ppu {
    margin-bottom: 1.2rem;
    color: #81868a;
  }
  .pp, .ppu {
    .pp-data, .ppu-data {
      line-height: 1.85rem;
    }
  }
  .ppu {
    margin-top: 1rem;
    .ppu-data {
      .row {
        position: relative;
        // .number {
        //   font-size: 3.5rem;
        //   font-weight: 600;
        //   color:rgba($color: #92989C, $alpha: .3);
        //   position: absolute;
        //   top: 15%;
        //   left: 85%;
        //   transform: translate(-50%, -50%);
        //   font-family: 'Poppins';
        // }
      }
    }
  }
  input, button, .btn {
    border-radius: .5rem;
  }
  .custom-select {
    border-radius: .5rem !important;
  }
  .footer-confirmation-data {
    text-align: center;
    margin: auto;
    justify-content: center;
  }
  mark {
    margin: 0 -0.4em;
    padding: 0.2em 0.7em;
    border-radius: 0.8em 0.3em;
    background: transparent;
    background-image: linear-gradient(
      to right,
      rgba(255, 225, 0, 0.1),
      rgba(255, 225, 0, 0.7) 4%,
      rgba(255, 225, 0, 0.3)
    );
    -webkit-box-decoration-break: clone;
    box-decoration-break: clone;

    &.red {
      background-image: linear-gradient(
        to right,
        rgba(255, 47, 0, 0.1),
        rgba(255, 47, 0, 0.7) 4%,
        rgba(255, 47, 0, 0.3)
      );
    }
  }
  .note-same-number {
    font-size: .7rem;
    padding: 0 1.2rem;
  }
  .alamat-rumah {
    .label-small {
      font-size: .7rem;
      font-weight: 300;
      margin-top: 5px;
      line-height: .8rem;
    }
  }
}
</style>
