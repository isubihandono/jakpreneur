
<template>
  <div>

    <b-card>

      <template slot="header">
        <h3 class="card-title">Pelatihan Digital List</h3>
        <div class="card-options" v-if="this.$app.user.can('Manage User')">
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
    search-route="admin.peserta-pelatihan.pelatihan-digital-akan"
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
    <template slot="nomor" slot-scope="row">
      <span>{{ getRowNumber(row.index) }}</span>
    </template>
    <!-- <template slot="banner_digital" slot-scope="row">
      <b-img thumbnail fluid :src="row.item.thumbnail_image_path"></b-img>
    </template> -->
    <!-- <template slot="pelatihan_link" slot-scope="row">
      <b-link
      :href="row.item.pelatihan_link"
      :target="_blank"
      >
      {{ row.item.pelatihan_link }}
    </b-link>
  </template> -->
  <template slot="tanggal_mulai_pendaftaran" slot-scope="row">
    <div class="mb-2" v-if="row.item.tanggal_mulai_pendaftaran">
      <div class="font-weight-bold small mb-0 text-dark">
        Jadwal Pendaftaran
      </div>
      <small>
        {{ row.item.tanggal_mulai_pendaftaran | formatDateNoTime }} s/d
        {{ row.item.tanggal_selesai_pendaftaran | formatDateNoTime }}
      </small>
    </div>
  </template>
  <template slot="actions" slot-scope="row">
    <b-button
    role="link"
    size="sm"
    variant="danger"
    v-b-tooltip.hover
    title="Ikuti Pelatihan Digital"
    @click.stop="cekPelatihan(row.item)"
    >
    <i class="fe fe-check-circle"></i> Pilih
  </b-button>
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

  name: 'PelatihanDigitalAkan',
  components: {
    Stat: () => import('@/backend/components/dashboard/parts/Stat.vue'),
    Loading: () => import('@/backend/components/Loading.vue'),
  },
  mixins: [table],
  data() {
    return {
      modelName: 'pelatihan_digital_akan',
      resourceRoute: 'pelatihan-digital-akan',
      getExistPelatihan : [],
      fields: [
      { key: 'actions', label: 'Aksi' },
      // {
        //   key: 'banner_digital',
        //   label: 'Banner',
        //   class: 'text-center'
        // },
        // {
        //   key: 'pelatihan_link',
        //   label: 'URL',
        //   class: 'text-center'
        // },
        {
          key: 'nama_pelatihan',
          label: 'Pelatihan',
          class: 'text-center'
        },
        {
          key: 'nama_pelatihan',
          label: 'Pelatihan',
          class: 'text-center'
        },
        {
          key: 'tanggal_mulai_pendaftaran',
          label: 'Jadwal Daftar',
          sortable: true
        },
        {
          key: 'penanggung_jawab',
          label: 'Penanggung Jawab',
          sortable: true
        },
        // {
          //   key: 'kecamatan',
          //   label: 'Lokasi Kecamatan',
          //   sortable: true
          // },
          ],
          args: {}
        }
      },
      methods: {
        async cekPelatihan (datas_row){
          try {
            let { data } = await this.$http.get(
            this.$app.route('admin.peserta-pelatihan.pelatihan-digital-exist'),
            {
              params:
              {
                user_id: this.$app.user.profil.id,
                pelatihan_id : datas_row.id
              }
            }
            )
            this.getExistPelatihan = data
            if (this.getExistPelatihan.length > 0) {
              let result = await this.$app.swal({
                title: 'Anda Sudah Mendaftar Sebelumnya?',
                type: 'warning',
                showCancelButton: false,
                cancelButtonText: 'Batal',
                confirmButtonColor: '#cd201f',
                confirmButtonText: 'Ya, Kembali'
              })
            }else{
              this.mendaftarPelatihanDigital(datas_row)
            }
          } catch (error) {
            this.$app.error(error)
          }
        },

        async mendaftarPelatihanDigital(data){

          this.loading = true
          let router = this.$router
          let action = this.$app.route('admin.peserta-pelatihan.pelatihan-digital-mendaftar', {
            user_id: this.$app.user.profil.id,
          })
          let formData = this.$app.objectToFormData(data)
          formData.append('_method', 'POST')

          try {
            let { data } = await this.$http.post(action, formData)
            this.loading = true

            this.$app.noty[data.status](data.message)
            window.open(data.url, '_blank', 'noreferrer');
          } catch (e) {
            this.loading = false
            this.$app.error(e)
          }

        },

      }
    }
  </script>
