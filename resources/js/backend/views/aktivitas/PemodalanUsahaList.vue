<template>
  <div>
    <b-card>
      <template v-if="!isMobile">
        <template slot="header">
          <h3 class="card-title">Daftar Sumber Pemodalan Usaha</h3>
          <div class="card-options">
            <b-button
            :to="{
              name: 'pemodalan_usaha_create',
              params: { pks: pks }
            }"
            variant="secondary"
            class="text-uppercase mr-1 shadow"
            v-b-tooltip.hover
            title="Input Pemodalan"
            pill
            >
            <i class="fe fe-plus-circle"></i> Input Pemodalan
          </b-button>
          <!-- <b-button
            :to="{name: 'pengajuan_pemodalan_usaha_create', params: {pks: pks}}"
            class="text-uppercase mr-1 btn-youtube shadow"
            v-b-tooltip.hover
            title="Ajukan Pemodalan"
            size="sm"
            pill
            >
            <i class="fe fe-plus-circle"></i> Ajukan Pemodalan
          </b-button> -->
          <b-button
          class="btn-youtube"
          pill
          size="sm"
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
    search-route="admin.pemodalan-usaha.search"
    delete-route="admin.pemodalan-usaha.destroy"
    action-route="admin.pemodalan-usaha.batch_action"
    :args-route="{pks: pks}"
    :actions="actions"
    :length-change="true"
    :paging="true"
    :infos="false"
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
    <template slot="HEAD_checkbox" slot-scope="data">
      <b-form-checkbox :value="true" @click.native.stop @change="checkedAll($event)"></b-form-checkbox>
    </template>
    <template slot="checkbox" slot-scope="row">
      <b-form-checkbox class="selector" :value="row.item.id" v-model="selected"></b-form-checkbox>
    </template>
    <template slot="no" slot-scope="row">
      <span>{{ getRowNumber(row.index) }}</span>
    </template>
    <template slot="periode" slot-scope="row">
      <span>{{ row.item.bulan }}-{{ row.item.tahun }}</span>
    </template>
    <template slot="nilai_modal" slot-scope="row">
      <span>{{ row.value | currency }}</span>
    </template>
    <template slot="status" slot-scope="row">
      <b-badge
      pill
      :class="{
        'p-2': true,
        'btn-bitbucket': row.value == 'menunggu' ? true : false,
        'btn-green': row.value == 'tervalidasi' ? true : false,
        shadow: true
      }"
      >
      {{ row.item.status }}
    </b-badge>
  </template>
  <template slot="created_at" slot-scope="row">{{ row.item.created_at }}</template>
  <template slot="actions" slot-scope="row">
    <b-button
    v-if="row.item.can_edit"
    size="sm"
    :to="{name: 'pemodalan_usaha_edit', params: {id: row.item.slug_path}}"
    v-b-tooltip.hover
    :title="$t('buttons.edit')"
    class="text-uppercase mr-1 btn-orange shadow"
    >
    <i class="fe fe-edit"></i> Ubah
  </b-button>
  <b-button
  v-if="row.item.can_delete"
  size="sm"
  variant="danger"
  class="text-uppercase shadow"
  v-b-tooltip.hover
  :title="$t('buttons.delete')"
  @click.stop="onDelete(row.item.slug_path)"
  >
  <i class="fe fe-trash"></i> Hapus
</b-button>
</template>
</b-table>
</b-datatable>
</template>
<template v-if="isMobile">
  <div class="bg-white">
    <div class="text-right">
      <b-button
      :to="{
        name: 'pemodalan_usaha_create',
        params: { pks: pks }
      }"
      variant="secondary"
      class="text-uppercase mr-1 shadow"
      v-b-tooltip.hover
      title="Input Pemodalan"
      pill
      >
      <i class="fe fe-plus-circle"></i> Input Pemodalan
    </b-button>
    <!-- <b-button
      :to="{name: 'pengajuan_pemodalan_usaha_create', params: {pks: pks}}"
      class="mt-n4 mr-n2"
      variant="success"
      size="sm"
      pill
      style="transform:scale(.9)"
      >
      <i class="fe fe-plus-circle"></i> Ajukan Pemodalan
    </b-button> -->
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
<data-list-mobile
ref="datasourceMobile"
@context-mobile-changed="onContextMobileChanged"
search-route="admin.pemodalan-usaha.search"
:args-route="{pks: pks}"
title="Daftar Sumber Pemodalan Usaha"
:paging="true"
:filter="false"
:items="dataLoadProviderMobile"
:search="true"
sort-by="created_at"
:sort-desc="true"
:mobile-view="true"
:skpd="false"
:peserta-id="false"
>
<template slot="title" slot-scope="row">
  <div class="mb-0">
    <span>Pariode :</span>
    {{ row.item.bulan }}-{{ row.item.tahun }}
  </div>
</template>

<template slot="action-delete" slot-scope="row">
  <b-dropdown-item
  v-if="row.item.can_delete"
  class="text-uppercase shadow"
  v-b-tooltip.hover
  :title="$t('buttons.delete')"
  @click.stop="onDelete(row.item.slug_path)"
  >
  <i class="fe fe-trash"></i> Hapus
</b-dropdown-item>
</template>
<template slot="action-edit" slot-scope="row">
  <b-dropdown-item
  v-if="row.item.can_edit"
  :to="{name: 'pemodalan_usaha_edit', params: {id: row.item.slug_path}}"
  v-b-tooltip.hover
  :title="$t('buttons.edit')"
  class="text-uppercase mr-1 btn-orange shadow"
  >
  <i class="fe fe-edit"></i> Ubah
</b-dropdown-item>
</template>
<template slot="detail" slot-scope="row">
  <div class="small">
    <strong class="small d-block">Nilai Modal</strong>
    {{ row.value | currency }}
  </div>
  <div class="small">
    <strong class="small d-block">Tanggal Input</strong>
    {{ row.item.created_at }}
  </div>
  <div class="small">
    <strong class="small d-block">Status</strong>
    <b-badge
    pill
    :class="{
      'p-2': true,
      'btn-bitbucket': row.item.status == 'menunggu' ? true : false,
      'btn-green': row.item.status == 'tervalidasi' ? true : false,
      shadow: true
    }"
    >
    {{ row.item.status }}
  </b-badge>
</div>
</template>
</data-list-mobile>
</div>
</template>
</b-card>
</div>
</template>

<script>
import mobilelist from '../../mixins/mobilelist'
import table from '../../mixins/table'

export default {
  name: 'PemodalanUsahaList',
  mixins: [table, mobilelist],

  props: {
    pks: {
      //peserta kelompok sasaran id in format slug_path
      type: String,
      default: null
    }
  },
  data() {
    return {
      modelName: 'pemodalan_usaha',
      resourceRoute: 'pemodalan-usaha',
      fields: [
      { key: 'actions', label: this.$t('labels.actions'), class: 'nowrap' },
      // { key: 'checkbox' },
      { key: 'no', label: '#', class: 'text-right' },
      {
        key: 'periode',
        label: 'Periode',
        class: 'text-center',
        sortable: true
      },
      {
        key: 'asal_modal',
        label: 'Asal Modal',
        class: 'text-left',
        sortable: true
      },
      {
        key: 'nilai_modal',
        label: 'Nilai Modal',
        class: 'text-right',
        sortable: true
      },
      {
        key: 'status',
        label: 'Status Validasi',
        class: 'text-center',
        sortable: true
      },
      {
        key: 'created_at',
        label: 'Tanggal Input',
        class: 'text-center',
        sortable: true
      }
      ],
      actions: null
      // actions: {
        //   destroy: 'Hapus Data'
        // }
      }
    },
    computed: {
      isMobile() {
        if(this.$mq=='tablet' || this.$mq=='mobile') {
          return true;
        }
        return false;
      },

    },
    }
  </script>

  <style scoped>
  .card .card {
    /* box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
    -webkit-box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1); */
    margin: 0;
  }

  .card .card .card-body {
    padding: 0.75rem 0.75rem;
  }
</style>
