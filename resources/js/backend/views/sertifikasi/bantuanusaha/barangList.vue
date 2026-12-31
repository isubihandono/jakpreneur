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
        <h3 class="card-title">Daftar Barang Bantuan Usaha</h3>

        <div class="card-options">
          <b-button
            :to="{ name: 'barang_bantuan_usaha_create' }"
            variant="success"
            class="btn-pill mr-1"
            size="sm"
            v-b-tooltip.hover
            title="Tambah Pelatihan Wuib"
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
        search-route="admin.barang.index"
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
          <template slot="nomor" slot-scope="row">
            <span>{{ getRowNumber(row.index) }}</span>
          </template>
          <template slot="penyelenggara" slot-scope="row">
            <strong>{{ row.item.nama_penyelenggara }}</strong>
          </template>
          <template slot="jenis_barang" slot-scope="row">
            <span v-if="row.item.jenis_barang == 1"> Paket Barang </span>
            <span v-if="row.item.jenis_barang == 2"> Tidak Paket Barang </span>
          </template>

          <template slot="nama_barang" slot-scope="row">
            <div>
              <span>
                {{
                  row.item.nama_paket
                    ? row.item.nama_paket
                    : row.item.nama_barang
                }} </span
              ><br />
              <b-badge
                type="button"
                v-if="row.item.nama_paket != null"
                v-b-toggle="'collapse' + row.index"
                variant="secondary"
                >Lihat Barang
              </b-badge>
              <b-collapse :id="'collapse' + row.index" class="mt-2">
                <b-card>
                  <p class="card-text">
                    Nama : {{ row.item.nama_barang }} <br />
                    Merek : {{ row.item.type_barang }}
                  </p>
                </b-card>
              </b-collapse>
            </div>
          </template>

          <!-- <template slot="kecamatan" slot-scope="row">
            <h6
              v-b-toggle="'collapse-kecamatan-' + row.item.slug_path"
              style="cursor: pointer"
            >
              <b-badge variant="light">
                Lihat Kecamatan <i class="fe fe-chevron-down"></i>
              </b-badge>
            </h6>
            <b-collapse
              :id="`collapse-kecamatan-${row.item.slug_path}`"
              class="collapse-kecamatan mt-2"
            >
              <b-list-group>
                <template v-for="(kec, key) in row.item.kecamatan_name">
                  <b-list-group-item style="border: transparent" :key="key">
                    <h5 :key="key">
                      <span class="badge p-2 badge-success badge-pill">{{
                        kec.nama
                      }}</span>
                    </h5>
                  </b-list-group-item>
                </template>
              </b-list-group>
            </b-collapse>
          </template> -->
          <template slot="harga" slot-scope="row">
            {{ formatRupiah(row.item.harga) }}
          </template>
          <template slot="actions" slot-scope="row">
            <b-button
              v-if="row.item.can_edit && !$app.user.is_super_admin"
              size="sm"
              variant="primary"
              :to="{
                name: 'barang_bantuan_usaha_edit',
                params: { id: row.item.slug_path }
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
            </b-button>
          </template>
        </b-table>
      </b-datatables>
    </b-card>
  </div>
</template>

<script>
import table from '../../../mixins/table'

export default {
  name: 'BarangList',
  mixins: [table],
  data() {
    return {
      loading: false,
      modelName: 'barang',
      fields: [
        { key: 'actions', label: this.$t('labels.actions'), class: 'nowrap' },
        // { key: 'checkbox' },
        { key: 'nomor', label: '#' },
        {
          key: 'jenis_barang',
          label: 'Jenis Barang',
          sortable: true
        },
        {
          key: 'nama_barang',
          label: 'Nama Barang',
          sortable: true
        },
        {
          key: 'harga',
          label: 'Harga',
          sortable: false
        },
        {
          key: 'kondisi_barang',
          label: 'Kondisi Barang',
          sortable: true
        },
        {
          key: 'tahun',
          label: 'Tahun',
          sortable: false
        },
        {
          key: 'jumlah',
          label: 'Jumlah',
          sortable: true
        }
      ],
      actions: null
    }
  },
  methods: {
    formatRupiah(angka, prefix) {
      let number_string = angka.replace(/[^,\d]/g, '').toString(),
        split = number_string.split(','),
        sisa = split[0].length % 3,
        rupiah = split[0].substr(0, sisa),
        ribuan = split[0].substr(sisa).match(/\d{3}/gi),
        separator = sisa

      // tambahkan titik jika yang di input sudah menjadi angka ribuan
      if (ribuan) {
        separator = sisa ? '.' : ''
        rupiah += separator + ribuan.join('.')
      }

      rupiah = split[1] != undefined ? rupiah + ',' + split[1] : rupiah
      return prefix == undefined
        ? `Rp. ${rupiah}`
        : rupiah
        ? `Rp. ${rupiah}`
        : ``
    }
  }
}
</script>

<style scoped>
.card .card {
  box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
  -webkit-box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
  margin: 0;
}

.card .card .card-body {
  padding: 0.75rem 0.75rem;
}
.b-radius {
  border-radius: 1rem;
}
.btn,
.btn:hover {
  color: white !important;
}
.people-label {
  font-size: 0.7rem;
  font-weight: bold;
}
.skpd-small {
  font-size: 0.66rem;
}
</style>
