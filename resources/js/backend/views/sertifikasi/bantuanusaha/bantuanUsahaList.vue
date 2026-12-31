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
        <h3 class="card-title">Daftar Peserta Bantuan Usaha</h3>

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
        search-route="admin.peserta-bantuan-usaha.search"
        delete-route="admin.barang.destroy"
        :args-route="{ slug_path: this.$router.id }"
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
          <template slot="actions" slot-scope="row">
            <b-button
              v-if="!$app.user.is_super_admin"
              size="sm"
              variant="outline-primary"
              :to="{
                name: 'bantuan_usaha_peserta_add',
                params: { id: row.item.slug_path }
              }"
              v-b-tooltip.hover
              title="Tambah Peserta Bantuan Usaha"
              class="mr-1"
            >
              <i class="fe fe-book"></i>
            </b-button>
            <b-button
              v-if="!$app.user.is_super_admin"
              size="sm"
              variant="primary"
              :to="{
                name: 'bantuan_usaha_peserta_detail',
                params: { id: row.item.slug_path }
              }"
              v-b-tooltip.hover
              title="Detail Peserta Bantuan Usaha"
              class="mr-1"
            >
              <i class="fe fe-edit"></i>
            </b-button>
            <!-- <b-button
              v-if="row.item.can_edit && !$app.user.is_super_admin"
              size="sm"
              variant="primary"
              :to="{
                name: 'barang_bantuan_usaha_edit',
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
              @click.stop="onDelete(row.item.slug_path)"
            >
              <i class="fe fe-trash"></i>
            </b-button> -->
          </template>
          <template slot="nomor" slot-scope="row">
            <span>{{ getRowNumber(row.index) }}</span>
          </template>
          <template slot="nama_pelatihan" slot-scope="row">
            <strong> {{ row.item.nama_pelatihan }} </strong>
          </template>
          <template slot="jadwal" slot-scope="row">
            <div class="mb-2">
              <div class="font-weight-bold small mb-0 text-dark">Mulai</div>
              <small>
                {{ row.item.mulai | formatDateNoTime }}
              </small>
            </div>
            <div>
              <div class="font-weight-bold small mb-0 text-dark">Selesai</div>
              <small>
                {{ row.item.selesai | formatDateNoTime }}
              </small>
            </div>
          </template>
        </b-table>
      </b-datatables>
    </b-card>
  </div>
</template>

<script>
import table from '../../../mixins/table'

export default {
  name: 'BantuanUsahaList',
  mixins: [table],
  data() {
    return {
      loading: false,
      resourceName: 'slug-path',
      fields: [
        { key: 'actions', label: this.$t('labels.actions'), class: 'nowrap' },
        // { key: 'checkbox' },
        { key: 'nomor', class: 'text-center', label: '#' },
        {
          key: 'nama_pelatihan',
          label: 'Nama Pelatihan',
          // class: 'text-center',
          sortable: true
        },
        {
          key: 'tahun',
          label: 'Tahun',
          class: 'text-center',
          sortable: true
        },
        {
          key: 'nama_penyelenggara',
          label: 'Nama Penyelenggara',
          class: 'text-center',
          sortable: true
        },
        {
          key: 'lokasi_pelatihan',
          label: 'Lokasi Pelatihan',
          class: 'text-center',
          sortable: true
        },
        {
          key: 'jadwal',
          label: 'Jadwal Pelatihan',
          class: 'text-center',
          sortable: true
        },
        {
          key: 'kode_bantuan_usaha',
          label: 'Kode Bantuan',
          class: 'text-center',
          sortable: true
        },
        {
          key: 'nama_barang',
          label: 'Nama Barang',
          class: 'text-center',
          sortable: true
        }
      ]
    }
  }
}
</script>

<style></style>
