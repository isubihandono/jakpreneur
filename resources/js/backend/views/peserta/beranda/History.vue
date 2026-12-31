<template>
  <b-card>
    <template v-if="true" slot="header">
      <div class="card-options">
        <b-button
          size="sm"
          variant="light"
          class="btn-pill btn-rounded"
          @click.stop="onContextChanged"
        >
          <i class="fe fe-refresh-cw"></i> Refresh
        </b-button>
      </div>
    </template>
    <b-datatable
      ref="datasource"
      @context-changed="onContextChanged"
      search-route="admin.peserta.activity"
      :length-change="false"
      :paging="true"
      :infos="false"
      :search="false"
      :export-data="false"
      :selected.sync="selected"
    >
      <b-table
        ref="datatable"
        class="transaction"
        striped
        borderless
        show-empty
        responsive
        no-local-sorting
        :stacked="stacked"
        :empty-text="$t('labels.datatables.no_results')"
        :empty-filtered-text="$t('labels.datatables.no_matched_results')"
        :fields="fields"
        :items="dataLoadProvider"
        sort-by="created_at"
        :sort-desc="false"
        v-model="showedItems"
      >
        <template slot="options" slot-scope="row">
          <b-button variant="light">
            <i class="fe fe-more-horizontal"></i>
          </b-button>
        </template>
        <template slot="aktifitas" slot-scope="row">
          <b-row no-gutters class="align-items-center justify-content-center">
            <b-col lg="3">
              <div :class="`icon-activity-${row.item.aktifitas_id}`"></div>
            </b-col>
            <b-col lg="9">
              <h6 class="ml-4 mb-0 text-capitalize">{{ row.item.aktifitas | removeSpecialChar }}</h6>
            </b-col>
          </b-row>
        </template>
        <template slot="details" slot-scope="row">
          <b-button
            pill
            size="sm"
            variant="light"
            v-b-toggle="'collapse-'+row.index"
            class="m-1 text-info"
          >Detail Aktifitas</b-button>
          <b-collapse :id="`collapse-${row.index}`">
            <b-list-group>
              <template v-for="(detail, key) in row.item.details">
                <b-list-group-item :key="key">
                  <b-row>
                    <b-col lg="4" class="font-weight-bold text-dark text-capitalize">{{ key | removeSpecialChar }}</b-col>
                    <b-col lg="8" class="text-capitalize text-dark">
                      <template v-if="key != 'keterangan'">
                        {{ detail }}
                      </template>
                      <template v-else-if="key == 'keterangan' && detail != null">
                        <template v-if="isJson(detail)">
                          <div>
                            <small class="font-weight-bold">Aset Tetap</small>
                            <div>{{ JSON.parse(detail).aset_tetap }}</div>
                          </div>
                          <div>
                            <small class="font-weight-bold">Aset Tidak Tetap</small>
                            <div>{{ JSON.parse(detail).aset_tidak_tetap }}</div>
                          </div>
                        </template>
                        <template v-else>
                          {{ detail }}
                        </template>
                      </template>
                    </b-col>
                  </b-row>
                </b-list-group-item>
              </template>
            </b-list-group>
          </b-collapse>
        </template>
        <template slot="created_at" slot-scope="row">
          <small class="text-muted">{{ row.item.created_at | formatDate }}</small>
        </template>
      </b-table>
      <template slot="show-empty">
        Kosong
      </template>
    </b-datatable>
  </b-card>
</template>

<script>
import table from '../../../mixins/table'

export default {
  filters: {
    removeSpecialChar(text) {
      if(text) return text.split('_').join(' ')
    }
  },
  mixins: [table],
  data() {
    return {
      loadingData: false,
      showedItems: [],
      fields: [
        {
          key: 'aktifitas',
          sortable: true,
          class: 'width-275'
        },
        {
          key: 'details',
          label: 'Detail',
          sortable: false,
        },
        {
          key: 'created_at',
          label: 'Tanggal',
          sortable: true,
          class: 'width-200'
        }
      ],
    }
  },
  methods: {
    isJson(str) {
      try {
        JSON.parse(str);
      } catch (e) {
        return false;
      }
      return true;
    }
  }
}
</script>

<style lang="scss">
@import '@sass/backend/_variables.scss';

.transaction {
  tbody {
    tr {
      transition: all .4s ease-in;

      &:not(.b-table-empty-row) {
        &:hover {
          transform: scale(.98);
          border-radius: 1rem !important;
          box-shadow: $box-shadow-hover-sm;
          color:var(--dark);
          cursor: pointer;

          td {
            h5, small, .tanggal {
              transition: all .4s ease-in;
            }
          }
        }
      }

      td {
        transition: all .4s ease-in;
        margin-top: 5px;
        text-align: left;
        vertical-align: middle;
        border-top: none;
        padding: 20px;

        &:first-child {
          border-radius: 10px 0 0 10px;
        }
        &:last-child {
          border-radius: 0 10px 10px 0;
        }
      }
    }

    .b-table-empty-row {
      td {
        border-radius: $radius;
      }
    }
  }

  .list-group {
    border-radius: $radius;
    background-color: var(--white);
    margin: 10px 0;
    padding: 10px;
    box-shadow: $box-shadow-hover-md;
    .list-group-item {
      font-size: .8rem;
      padding: 7px;
      border: none;
    }
  }
}
.tahapan-all {
  padding: 10px;
  margin: 10px;
  border-radius: $radius;
  box-shadow: $box-shadow-hover-md;
  .card {
    .card-header {
      border-bottom: none;
      padding-top: 0;
      padding-bottom: 0;

      .card-options {
        .btn-rounded {
          background: rgba(233, 237, 242, 0.4);
          border: none;
          padding: 10px;

          &:hover {
            color: $brand-color;
            border: none;
            box-shadow: $box-shadow-hover-sm;
          }
          &:focus {
            box-shadow: none;
          }
        }
      }
    }
    .card-body {
      padding-top: 0;
      padding-bottom: 0;
    }
  }
}

$activities: (
  "1": var(--primary),
  "2": var(--info),
  "3": var(--success),
  "4": var(--teal),
  "5": var(--purple),
  "6": var(--green),
  "7": var(--orange),
  "8": var(--indigo)
);

@each $order, $color in $activities {
  .activity-#{$order} {
    background-color: $color;
    font-size: .88rem;
    padding: .5rem .9rem;
    opacity: .8;
  }
}

@each $order, $color in $activities {
  .icon-activity-#{$order} {
    background-image: url('/assets/jakpreneur/tahapan/#{$order}.svg');
    background-repeat: no-repeat;
    background-size: contain;
    width: 63px;
    height: 48px;
  }
}

.width-200 {
  width: 200px;
}
.width-275 {
  width: 275px;
}
</style>
