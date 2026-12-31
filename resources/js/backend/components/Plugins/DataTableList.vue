<template>
  <div class="data-table-list">
    <template slot="header">
      <h3 class="card-title">Data List</h3>
      <div class="card-options"></div>
    </template>
    <div v-if="searchRoute && search" class="search mb-3 with-icon">
      <div class="d-flex align-items-center no-gutters">
        <div :class="`search-group col-${filter ? '11' : '12'}`">
          <i class="icon fe fe-search"></i>
          <b-form-input
            placeholder="Search"
            v-model="searchQuery"
            @input="debounceInput"
          ></b-form-input>
        </div>
        <div v-if="filter" class="filter-icon col-1 pl-1">
          <b-button
            pill
            size="sm"
            variant="white"
            class="btn-filter"
            v-b-toggle="`collapse-filter`"
          >
            <i class="fe fe-filter"></i>
          </b-button>
        </div>
      </div>
    </div>

    <div v-if="filter" class="filter text-right mt-4">
      <b-collapse :id="`collapse-filter`" class="dropdown-filter mt-2">
        <slot name="filter"></slot>
      </b-collapse>
    </div>

    <h4 class="mt-5 mb-3 title-list">{{ title }}</h4>
    <div v-if="searchRoute && infos" class="small infos">
      {{ infoLabel }}
    </div>
    <template v-if="!isEmptyObject(itemsList)">
      <template>
        <div class="content-list mt-4">
          <template v-for="(item, key) in itemsList">
            <div
              :class="
                `item-list ${
                  (selectedRow ? selectedRow.id : null) == item.slug_path
                    ? 'selected'
                    : ''
                }`
              "
              :key="key"
            >
              <b-row no-gutters class="align-items-center">
                <div class="extras" v-if="hasRadioCheckbox">
                  <slot name="radioCheckBox" v-bind:item="item"></slot>
                </div>
                <b-col cols="2" class="extras" v-if="hasExtras">
                  <slot name="extras" v-bind:item="item"></slot>
                </b-col>
                <b-col :cols="`${hasExtras ? 8 : 10}`" class="title">
                  <slot name="title" v-bind:item="item"></slot>
                </b-col>
                <b-col
                  :cols="`${hasRadioCheckbox ? 1 : 2}`"
                  class="more text-right"
                >
                  <b-dropdown
                    v-if="hasAction"
                    right
                    size="md"
                    variant="link"
                    toggle-class="text-decoration-none"
                    no-caret
                  >
                    <template slot="button-content">
                      <i class="fe fe-more-horizontal"></i>
                    </template>
                    <slot name="action-edit" v-bind:item="item"></slot>
                    <slot name="action-delete" v-bind:item="item"></slot>
                  </b-dropdown>
                  <b-btn
                    class="btn-detail"
                    v-b-toggle="`collapse-${item.id ? item.id : key}`"
                  ><i class="fe fe-chevron-up"></i
                  ></b-btn>
                </b-col>
                <b-col cols="12" class="detail-desc small">
                  <b-collapse
                    :id="`collapse-${item.id ? item.id : key}`"
                    class="mt-2"
                  >
                    <slot name="detail" v-bind:item="item"></slot>
                  </b-collapse>
                </b-col>
              </b-row>
            </div>
          </template>
        </div>
      </template>
      <div v-if="searchRoute && (hasPage && !isRefresh)">
        <b-button class="loadmore-btn" block variant="light" pill @click="loadMore"
        >Load More</b-button>
      </div>
    </template>
    <template v-else>
      <div v-if="!loadingStatus" class="small text-center mt-6">
        <b-img
          class="mt-6 pt-6"
          width="150"
          rounded
          src="/assets/jakpreneur/illustration/no_data.svg"
        ></b-img>
        <h4 class="mt-5 font-weight-normal">No results available</h4>
      </div>
    </template>
    <div class="small text-center mt-5" v-if="loadingStatus">
      <template>
        <loading
          v-if="loadingStatus"
          :loading="loadingStatus"
          :counts="4"
          width="400"
          height="400"
          type="list"
        >
        </loading>
      </template>
    </div>
  </div>
</template>

<script>
import _ from 'lodash'
import Loading from '@/backend/components/Loading'

export default {
  name: 'DataTableList',
  components: { Loading },
  props: {
    title: {
      type: String,
      default: 'Data List'
    },
    filter: {
      type: Boolean,
      default: false
    },
    loading: {
      //loading status from parent component if search route null
      type: Boolean,
      default: false
    },
    paging: {
      type: Boolean,
      default: true
    },
    infos: {
      type: Boolean,
      default: true
    },
    search: {
      type: Boolean,
      default: true
    },
    searchRoute: {
      type: String,
      default: null
    },
    sortBy: {
      type: String,
      default: null
    },
    sortDesc: {
      type: Boolean,
      default: true
    },
    isLoadMore: {
      type: Boolean,
      default: true
    },
    deleteRoute: {
      type: String,
      default: null
    },
    actionRoute: {
      type: [String, Object],
      default: null
    },
    argsRoute: {
      type: Object,
      default: () => {}
    },
    pagination: {
      type: Object,
      default: () => {}
    },
    actions: {
      type: Object,
      default: () => {}
    },
    items: {
      type: [Array, Function],
      default: () => []
    },
  },
  data() {
    return {
      isRefresh: false,
      limit: 5,
      loadingData: false,
      showConfirmDelete: false,
      selectedRow: null,
      currentPage: 1,
      lastPage: 1,
      perPage: 10,
      totalRows: 0,
      pageOptions: [10, 100, 1000, 10000, 100000],
      searchQuery: null,
      action: null,
      itemsList: null
    }
  },
  computed: {
    allItems: {
      get: function() {
        return this.items
      },
      set: function(val) {
        this.itemsList = val
      }
    },
    hasPage() {
      if (this.items) return this.lastPage > this.currentPage
      return this.totalRows > this.perPage
    },
    hasExtras() {
      return !!this.$slots['extras'] || !!this.$scopedSlots['extras']
    },
    hasRadioCheckbox() {
      return (
        !!this.$slots['radioCheckBox'] || !!this.$scopedSlots['radioCheckBox']
      )
    },
    hasAction() {
      let action =
        (!!this.$slots['action-delete'] ||
          !!this.$scopedSlots['action-delete']) &&
        (!!this.$slots['action-edit'] || !!this.$scopedSlots['action-edit'])
      return action
    },
    infoLabel: function() {
      return this.totalRows + ' Data Ditemukan'
    },
    loadingStatus: function() {
      if (this.searchRoute) {
        return this.loadingData
      } else {
        return this.loading
      }
    }
  },
  created() {
    this.refresh()
  },
  methods: {
    loadMore() {
      this.loadingData = true
      this.currentPage = this.currentPage + 1
      if (this.currentPage <= this.lastPage) {
        this.loadData()
          .then(result => {
            this.itemsList.push(...result)
            this.loadingData = false
          })
          .catch(e => this.$app.error(e))
      }
      this.loadingData = false
    },
    refresh() {
      if (this.searchRoute) {
        this.itemsList = null
        this.loadingData = true
        this.isRefresh = true
        this.currentPage = 1
        this.loadData()
          .then(result => {
            this.itemsList = result
            this.loadingData = false
            this.isRefresh = false
          })
          .catch(e => this.$app.error(e))
      } else {
        // this.page =
        this.currentPage = this.pagination.page
        this.perPage = this.pagination.perPage
        this.sortBy = this.pagination.sortBy
        this.totalRows = this.pagination.total
        this.created_at = this.pagination.created_at
      }
    },
    debounceInput: _.debounce(function() {
      this.onContextChanged()
    }, 600),
    onContextChanged() {
      this.$emit('context-changed')
    },
    onLoadMore() {
      this.$emit('on-load-more')
    },
    async loadData() {
      try {
        this.loadingData = true
        let routing = _.isEmpty(this.argsRoute)
          ? this.$app.route(this.searchRoute)
          : this.$app.route(this.searchRoute, this.argsRoute)
        let { data } = await this.$http.get(routing, {
          params: {
            paging: this.paging,
            page: this.currentPage,
            perPage: this.perPage,
            column: this.sortBy,
            direction: this.sortDesc ? 'desc' : 'asc',
            search: this.searchQuery
          }
        })

        let meta = 'meta' in data ? data.meta : data

        this.totalRows = this.paging ? meta.total : data.length
        this.lastPage = meta.last_page
        this.loadingData = false

        //set if is empty
        if (_.isFunction(this.itemsList)) {
          this.itemsList = data.data
        }
        return data.data
      } catch (e) {
        this.$app.error(e)
        this.loadingData = false
        return []
      }
    },
    beforeDelete(params) {
      this.$refs.deleteConfirm.open()
      this.selectedRow = params
    },
    cancelDelete() {
      this.$refs.deleteConfirm.close()
      this.selectedRow = null
    },
    clearSelection() {
      this.selectedRow = null
    },
    async deleteRow(params) {
      try {
        let { data } = await this.$http.delete(
          this.$app.route(this.deleteRoute, params)
        )
        if (data.status == 'success') this.onContextChanged()
        this.$app.noty[data.status](data.message)
        this.showConfirmDelete = false
        this.selectedRow = null
      } catch (e) {
        this.$app.error(e)
        this.selectedRow = null
      }
    }
  }
}
</script>

<style lang="scss">
@import '@sass/backend/_variables.scss';
@import '@sass/backend/_breakpoint.scss';
@mixin btn-white {
  box-shadow: 0 1px 4px -1px rgba(150, 170, 180, 0.5);
  text-align: center;
  padding: 6px 0;
  font-size: 16px;
  line-height: 1.375;
  border-radius: 15px;
  color: #aaa;
}

.data-table-list {
  padding: 10px 0;
  min-height: 90vh;
  .search {
    &.with-icon {
      .icon {
        position: absolute;
        font-size: 1.1rem;
        z-index: 2;
        display: block;
        width: 2.37rem;
        height: 2.37rem;
        line-height: 2.37rem;
        text-align: center;
        pointer-events: none;
        color: #aaa;
      }
    }
    input {
      transition: all 0.3s ease-in;
      background-color: rgb(236, 238, 242);
      padding: 0.95rem 1rem 1rem 2rem;
      border: none;
      border-radius: 15px;

      &:focus {
        background-color: rgb(255, 255, 255);
      }
    }
  }
  .filter {
    .dropdown-filter {
      .dropdown-toggle {
        font-size: 13px;
        border-radius: 15px;
        padding: 0.275rem 0.6rem;
        box-shadow: 0 7px 30px -10px rgba(150, 170, 180, 0.5);
        border: 1px solid #aaa;
      }
    }
  }
  .filter-icon {
    .btn-filter {
      font-size: 15px;
      color: var(--secondary);

      &:focus {
        box-shadow: none;
        color: var(--blue);
      }
    }
  }
  .infos {
    color: var(--gray);
    text-align: right;
  }
  .content-list {
    .item-list {
      transition: all 0.3s ease-in;
      position: relative;
      padding: 1rem;
      min-height: 75px;
      margin-bottom: 1rem;
      // box-shadow: $box-shadow-sm;
      box-shadow: 0 7px 30px -10px rgba(150, 170, 180, 0.5);
      background-color: var(--white);
      border-radius: 30px;

      .action {
        transform: scale(0.95);
      }
      .title {
        padding-right: 10px;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
        line-height: 1.4;
        padding-top: 20px;
      }
      .detail {
        padding: 2px;
        border-radius: 10px;
        background-color: rgb(236, 238, 242);
        text-align: center;
        font-size: 0.75rem;

        &:hover {
          background-color: darken(rgb(236, 238, 242), 5%);
        }
      }

      .more {
        color: var(--secondary);
        .btn-detail {
          @include btn-white;
          width: 30px;
          height: 30px;
          background: var(--white);
          border: none;
          transition: all 0.25s ease 0s;
          transform: rotate(0deg);
          &.collapsed {
            transform: rotate(180deg);
          }
        }
        .dropdown {
          .btn {
            @include btn-white;
            width: 30px;
            height: 30px;

            &:after {
              display: none;
            }
          }
          .dropdown-menu {
            &.show {
              border: none;
              box-shadow: 0 7px 30px -10px rgba(150, 170, 180, 0.5);
              border-radius: 10px;
              overflow: hidden;

              li {
                font-size: 0.8rem;
                .dropdown-item {
                  padding: 8px 16px;
                }
              }
            }
          }
        }
      }
      .extras {
        img {
          border-radius: 0.35rem;
          width: 60px;
          height: 60px;
          object-position: top;
          object-fit: cover;
        }
      }

      &.selected {
        transform: scale(1.04);
      }
    }
  }
}
.delete-confirm {
  padding: 0 2rem 2rem 2rem;
}
.lightbox__image {
  img {
    width: 100% !important;
  }
}
</style>
