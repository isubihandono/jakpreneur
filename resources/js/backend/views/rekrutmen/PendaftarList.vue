<template>
  <div>
    <b-card>
      <template slot="header">
        <h3 class="card-title">
          Daftar Partisipan
          <span v-text="tahapan.seleksi.nama"></span>
        </h3>
        <div class="card-options" v-if="this.$app.user.can('Manage Rekrutmen Pendamping SKPD')">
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
      <b-card bg-variant="light">
        <b-row>
          <b-col md="3">
            SKPD
            <span class="float-right">:</span>
          </b-col>
          <b-col>
            <span v-text="tahapan.seleksi.nama_skpd"></span>
          </b-col>
        </b-row>
        <b-row>
          <b-col md="3">
            Tahapan
            <span class="float-right">:</span>
          </b-col>
          <b-col>
            <span v-text="tahapan.nama"></span>
          </b-col>
        </b-row>
        <b-row>
          <b-col md="3">
            Periode Tahapan
            <span class="float-right">:</span>
          </b-col>
          <b-col>
            <span>{{ tahapan.tgl_mulai | formatDate }}</span> s/d
            <span>{{ tahapan.tgl_selesai | formatDate }}</span>
          </b-col>
        </b-row>
        <b-row>
          <b-col md="3">
            Pengumuman Lulus Tahapan
            <span class="float-right">:</span>
          </b-col>
          <b-col>
            <span>{{ tahapan.tgl_pengumuman | formatDate }}</span>
          </b-col>
        </b-row>
        <b-row>
          <b-col md="3">
            Status
            <span class="float-right">:</span>
          </b-col>
          <b-col>
            <b-badge v-if="tahapan.aktif" variant="success">
              <!-- <i class="fe fe-check-square" style="font-size: 2em;"></i> -->
              Aktif
            </b-badge>
            <b-badge v-else variant="danger">
              <!-- <i class="fe fe-x-square" style="font-size: 2em;"></i> -->
              Tidak Aktif
            </b-badge>
          </b-col>
        </b-row>
      </b-card>
      <b-datatables
        ref="datasource"
        @context-changed="onContextChanged"
        search-route="admin.rekrutmen-pendaftar.search"
        delete-route
        action-route
        :args-route="{ record: id }"
        :actions="actions"
        :length-change="true"
        :paging="true"
        :infos="false"
        :search="true"
        :export-data="true"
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
          sort-by="rekrutmen_pendaftar.created_at"
          :sort-desc="false"
          v-model="showedItems"
        >
          <template slot="HEAD_checkbox" slot-scope="data">
            <b-form-checkbox :value="true" @click.native.stop @change="checkedAll($event)"></b-form-checkbox>
          </template>
          <template slot="checkbox" slot-scope="row">
            <b-form-checkbox class="selector" :value="row.item.id" v-model="selected"></b-form-checkbox>
          </template>
          <template slot="nomor" slot-scope="row">
            <span>{{ getRowNumber(row.index) }}</span>
          </template>
          <template slot="berkas" slot-scope="row">
            <b-list-group flush>
              <b-list-group-item
                v-for="item in row.item.berkas"
                :key="item.id"
                :href="item.file_url"
                target="_blank"
              >
                <div
                  class="d-flex"
                  :title="item.nama"
                >
                  <div class="truncate">
                    <i class="fe fe-file"></i>
                    {{ item.nama }}
                  </div>
                  <div>
                    ({{ item.file_size | formatSize }})
                  </div>
                </div>
              </b-list-group-item>
            </b-list-group>
          </template>
          <template slot="photo" slot-scope="row">
            <b-img fluid :src="row.item.partisipan.photo"></b-img>
          </template>
          <template slot="nama" slot-scope="row">
            <span v-text="row.item.partisipan.nama"></span>
          </template>
          <template slot="nik" slot-scope="row">
            <span v-text="row.item.partisipan.nik"></span>
          </template>
          <template slot="kecamatan" slot-scope="row">
            <span v-text="row.item.partisipan.kecamatan"></span>
          </template>
          <template slot="email" slot-scope="row">
            <span v-text="row.item.partisipan.email"></span>
          </template>
          <template slot="ponsel" slot-scope="row">
            <span v-text="row.item.partisipan.ponsel"></span>
          </template>
          <template slot="lulus" slot-scope="row">
            <!-- <c-switch
              :disabled="!bisaPenilaian"
              :checked="row.item.lulus == true"
              @change="onActiveToggle(row.item.slug_path)"
              class="p-0"
            ></c-switch>-->
            <b-form-radio-group
              :disabled="!bisaPenilaian"
              v-if="masihDibuka"
              :options="optPenilaian"
              v-model="penilaian[row.item.id]"
              @input="onPenilaian(row.item.slug_path, penilaian[row.item.id])"
              buttons
              button-variant="outline-primary"
              name="penilaian[]"
            ></b-form-radio-group>
            <div v-else>
              <b-badge class="p-2" pill v-if="penilaian[row.item.id] == null">BELUM DINILAI</b-badge>
              <b-badge
                class="p-2"
                pill
                variant="success"
                v-else-if="penilaian[row.item.id] == true"
              >LULUS</b-badge>
              <b-badge class="p-2" pill variant="danger" v-else>TIDAK LULUS</b-badge>
            </div>
          </template>
          <template slot="actions" slot-scope="row">
            <b-button
              v-if="row.item.can_edit"
              size="sm"
              variant="dark"
              :to="{
                name: 'seleksi_pendaftar_show',
                params: { id: row.item.slug_path }
              }"
              v-b-tooltip.hover
              title="Detail Info Partisipan"
              class="mr-1 text-light"
            >
              <i class="fe fe-eye"></i>
            </b-button>
            <!-- <b-button
              v-if="row.item.can_edit"
              size="sm"
              variant="primary"
              :to="{name: 'seleksi_pendaftar_edit', params: {id: row.item.slug_path}}"
              v-b-tooltip.hover
              title="Penilaian Partisipan"
              class="mr-1 text-light"
            >
              <i class="fe fe-check"></i>
            </b-button>-->
            <!-- <b-button
              v-if="row.item.can_delete"
              size="sm"
              variant="danger"
              v-b-tooltip.hover
              :title="$t('buttons.delete')"
              @click.stop="onDelete(row.item.slug_path)"
            >
              <i class="fe fe-trash"></i>
            </b-button>-->
          </template>
        </b-table>
      </b-datatables>
    </b-card>
  </div>
</template>

<script>
import table from '../../mixins/table'
import moment from 'moment'

export default {
  name: 'PendaftarList',
  mixins: [table],
  props: ['id'], // tahapan rekrutmen id
  data() {
    return {
      modelName: 'record',
      resourceRoute: 'rekrutmen-pendaftar',
      optPenilaian: [
        { text: 'Ya', value: true },
        { text: 'Tidak', value: false }
      ],
      penilaian: [],
      tahapan: {
        id: null,
        slug_path: null,
        nama: null,
        tgl_mulai: null,
        tgl_selesai: null,
        tgl_pengumuman: null,
        aktif: null,
        seleksi: {},
        has_upload: null
      },
      fields: [
        {
          key: 'actions',
          label: this.$t('labels.actions'),
          class: 'nowrap text-center'
        },
        // { key: 'checkbox' },
        { key: 'nomor', label: '#' },
        {
          key: 'berkas',
          label: 'Dokumen/Berkas',
          class: 'nowrap text-left',
          sortable: false
        },
        {
          key: 'lulus',
          label: 'Lulus',
          class: 'text-center',
          sortable: true
        },
        {
          key: 'photo',
          label: 'Foto Profil',
          class: 'text-center'
        },
        {
          key: 'nama',
          label: 'Nama Lengkap',
          sortable: true
        },
        {
          key: 'nik',
          label: 'NIK',
          class: 'text-center',
          sortable: true
        },
        {
          key: 'kecamatan',
          label: 'Kecamatan',
          class: 'text-left',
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
        }
      ],
      actions: null
      // actions: {
      //   // destroy: 'Delete selected Peserta',
      //   activate: 'Activate selected Peserta',
      //   deactivate: 'Deactivate selected Peserta'
      // }
    }
  },
  computed: {
    bisaPenilaian: function() {
      //penilaian lulus/tidak lulus bisa dilakukan jika sudah masuk tanggal mulai
      return moment().diff(moment(this.tahapan.tgl_mulai), 'minutes') >= 0
    },
    sudahDiumumkan: function() {
      return this.tahapan.has_upload
    },
    masihDibuka: function() {
      //penilaian masih dibuka jika belum diumumkan
      return !this.tahapan.has_upload
    }
  },
  watch: {
    showedItems: function(baru, lama) {
      let vm = this
      baru.forEach(item => {
        vm.penilaian[item.id] = item.lulus
      })
    }
  },
  async created() {
    await this.fetchData()
  },
  methods: {
    onPenilaian(id, lulus) {
      if (this.sudahDiumumkan) {
        this.$app.alert.info(
          'Status kelulusan tidak bisa diubah karena tahapan tersebut sudah diumumkan!'
        )
        return false
      }
      if (!this.masihDibuka) {
        this.$app.alert.info(
          'Status kelulusan tidak bisa diubah karena tahapan tersebut belum dimulai!'
        )
        return false
      }
      if (lulus) {
        this.$http
          .post(
            this.$app.route(`admin.${this.resourceRoute}.pass`, {
              [this.modelName]: id
            })
          )
          .catch(error => {
            this.$app.error(error)
          })
      } else {
        this.$http
          .post(
            this.$app.route(`admin.${this.resourceRoute}.fail`, {
              [this.modelName]: id
            })
          )
          .catch(error => {
            this.$app.error(error)
          })
      }
    },
    async fetchData() {
      this.pending = true
      try {
        let { data } = await this.$http.get(
          this.$app.route(`admin.rekrutmen-tahapan.show`, {
            [this.modelName]: this.id
          })
        )

        Object.keys(data).forEach(key => {
          if (key in this.tahapan) {
            this.tahapan[key] = data[key]
          }
        })
      } catch (error) {
        this.$app.error(error)
      }

      this.pending = false
    }
  }
}
</script>

<style lang="scss">
.truncate {
  width: 238px;
  padding-right: 1rem;
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
}
</style>
