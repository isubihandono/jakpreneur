<template>
  <div>
    <b-card>
      <template slot="header">
        <h3 class="card-title">Daftar Pelatihan Kolaborasi</h3>
        <div
          class="card-options"
          v-if="this.$app.user.can('Manage Referensi SKPD')"
        >
          <b-button
            v-if="!this.$app.user.is_super_admin && !this.$app.user.is_admin_umkm"
            size="sm"
            variant="success"
            class="btn-pill mr-1"
            v-b-tooltip.hover
            title="Tambah Data"
            :to="{name: 'pelatihan_kolaborator_create'}"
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
      <b-datatable
        ref="datasource"
        @context-changed="onContextChanged"
        search-route="admin.pltkolaborator.search"
        delete-route="admin.pltkolaborator.destroy"
        action-route="admin.pltkolaborator.batch_action"
        filter-route="admin.pendamping.filter"
        :length-change="true"
        :paging="true"
        :infos="true"
        :search="true"
        :export-data="true"
        :selected.sync="selected"
        :filters="true"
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
          sort-by="ref_pelatihan_kolaborator.created_at"
          :sort-desc="true"
          v-model="showedItems"
        >
          <template
            slot="nomor"
            slot-scope="row"
          >
            <span> {{ getRowNumber(row.index) }} </span>
          </template>
          <template slot="nama_pelatihan" slot-scope="row">
            <h5>
              {{ row.item.nama_pelatihan }}
            </h5>
            <h5>
              <template v-for="penyelenggara in row.item.penyelenggara_detail">
                <div :key="penyelenggara.id">
                  <b-badge pill variant="success" class="mt-1 p-2">{{ penyelenggara.nama_penyelenggara }}</b-badge>
                </div>
              </template>
            </h5>
          </template>
          <template
            slot="tanggal_pelatihan"
            slot-scope="row"
          >
            <span> {{ row.item.tanggal_pelatihan | formatDateNoTime }} </span>
          </template>
          <template
            slot="jumlah_kuota"
            slot-scope="row"
          >
            <span> {{ row.item.jumlah_kuota }} Orang</span>
          </template>

          <template slot="jumlah_peserta" slot-scope="row">
            <b-btn variant="light" v-b-toggle="'pelatihan'+row.index" class="m-1 text-dark">
              {{ row.item.jumlah_peserta_hadir }} Orang
              <i class="fe fe-chevrons-down"></i>
            </b-btn>
            <b-collapse :id="'pelatihan'+row.index">
              <b-card no-body class="bg-light shadow">
                <div class="p-2 lext-left">
                  <b-badge pill variant="success" class="mt-1 p-2">{{ row.item.jumlah_peserta_hadir }} Orang Hadir</b-badge>
                  <!-- <b-badge pill variant="warning" class="mt-1 p-2">{{ row.item.verifikasi_jumlah_peserta_pendamping }} Orang Terverifikasi Pendamping</b-badge> -->
                  <b-badge pill variant="secondary" class="mt-1 p-2">{{ row.item.jumlah_peserta_menunggu }} Orang Menunggu</b-badge>
                  <b-badge pill variant="danger" class="mt-1 p-2">{{ row.item.jumlah_peserta_absen }} Orang Absen</b-badge>
                </div>
              </b-card>
            </b-collapse>
          </template>

          <template slot="poster_image" slot-scope="row">
            <lightbox
              :images="[row.item.original_image]"
              :thumbnail="row.item.thumbnail_image_path"
              :ref="'lightbox'+row.item.id"
              :show-caption="false"
              :show-light-box="true"
            >
            </lightbox>
          </template>
          <template
            slot="phone"
            slot-scope="row"
          >
            <span> {{ row.item.pelatihan_kolaborator_details ? row.item.pelatihan_kolaborator_details.phone : null }} </span>
          </template>
          <template
            slot="penanggung_jawab"
            slot-scope="row"
          >
            <span> {{ row.item.pelatihan_kolaborator_details ? row.item.pelatihan_kolaborator_details.nama_penanggung_jawab : null }} </span>
          </template>
          <template
            slot="link_pendaftaran"
            slot-scope="row"
          >
            <span> {{ row.item.pelatihan_kolaborator_details ? row.item.pelatihan_kolaborator_details.url_address : null }} </span>
          </template>

          <template
            slot="actions"
            slot-scope="row"
          >
            <b-button
              size="sm"
              variant="info"
              :to="{name: 'pelatihan_kolaborator_peserta', params: {id: row.item.slug_path}}"
              v-b-tooltip.hover
              title="Peserta Kolaborator"
              class="mr-1"
            >
              <i class="fe fe-users"></i>
            </b-button>
            <b-button
              v-if="row.item.can_edit && !$app.user.is_super_admin"
              size="sm"
              variant="primary"
              :to="{name: 'pelatihan_kolaborator_edit', params: {id: row.item.slug_path}}"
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
              @click.stop="onDelete(row.item.slug_path)"
            >
              <i class="fe fe-trash"></i>
            </b-button>
          </template>
        </b-table>
      </b-datatable>
    </b-card>
  </div>
</template>

<script>
import table from '../mixins/table'

export default {
  name: 'PelatihanKolaboratorList',
  mixins: [table],
    data() {
      return{
        modelName: 'pltkolaborator',
        resourceRoute: 'pltkolaborator',
        model: {},
        fields: [
          {
            key: 'actions', label: this.$t('labels.actions'),
            class: 'nowrap'
          },
          {
            key: 'nomor', label: '#'
          },
          {
            key: 'nama_pelatihan', label: 'Nama Pelatihan', sortable: true
          },
          {
            key: 'tanggal_pelatihan', label: 'Tanggal Pelatihan', sortable: false
          },
          {
            key: 'lokasi_pelatihan', label: 'Lokasi Pelatihan', sortable: false
          },
          {
            key: 'jumlah_peserta', label: 'Jumlah Peserta', sortable: false
          },
          {
            key: 'penanggung_jawab', label: 'Nama Penanggung Jawab', sortable: false
          },
          {
            key: 'phone', label: 'CP Penanggung Jawab', sortable: false
          },
          {
            key: 'link_pendaftaran', label: 'Link Pendaftaran', sortable: false
          },
          {
            key: 'poster_image',
            label: 'Poster Image',
            sortable: false
          },
        ],
        actions: null
      }
    },
    methods: {
      getGambarSlide(poster_image){
        return poster_image.map(img => {
          return img.file_url
        })
      },
      openGallery(id, idx){
        this.$refs['lightbox' + id].showImage(idx)
      }
    }
}
</script>

<style>
.lightbox,
.lightbox__thumbnail {
  width: 100%;
  height: 100%;
  z-index: 9999 !important;
}
.lightbox__thumbnail > img {
  max-width: 120px !important;
  /* height: auto; */
}

.hide-me {
  position: absolute;
  width: calc(100% - 1px);
  height: calc(100% - 1px);
  border: none;
  border-radius: 5px;
  background: none;
  left: 0%;
  bottom: 0;
  z-index: -1;
  opacity: 0;
}
.vue-lb-container {
  z-index: 9999 !important;
}
</style>
