import Vue from "vue";
import axios from 'axios'

const state = {
  items: [],
  item: {}, //item data selected (for edit or delete)
  loading: false, //multipurpose loading status

  pagination: {
    page: 1,
    perPage: 15,
    sortBy: 'created_at',
    sortDirection: 'ASC',
    total: 0,
  },

};

const getters = {
  // get
};

const actions = {
  // query daftar perizinan usaha peserta
  // args:{skpd_id, search, ktp_dki: 1(dki), 0(non dki)}
  async queryItems({ commit, state, getters }, args) {
    commit('setLoading', true);
    const param = {
      column: state.pagination.sortBy,
      direction: state.pagination.sortDirection,
      page: state.pagination.page,
      perPage: state.pagination.perPage,
    }
    const params = { ...param, ...args };
    const url = route('admin.selector-peserta.list', params);
    try {
      const { data } = await axios.get(url, param);
      commit('setLoading', false);
      if (params.page <= 0) {
        commit('setItems', { items: data.data, total: data.data.length });
      } else {
        commit('setItems', { items: data.data, total: data.meta.total });
      }
    } catch (error) {
      commit('setLoading', false);
    }
  },
};

const mutations = {
  setLoading(state, payload) {
    state.loading = payload
  },
  setPage(state, payload) {
    state.pagination.page = payload
  },
  setSortBy(state, payload) {
    state.pagination.sortBy = payload
  },
  setSortDirection(state, payload) {
    state.pagination.sortDirection = payload
  },
  setItemsPerPage(state, payload) {
    state.pagination.perPage = payload
  },
  setItems(state, { items, total }) {
    state.items = items
    Vue.set(state.pagination, 'total', total)
  },
  removeItem(state, item) {
    const index = _.findIndex(state.items, { id: item.id });
    if (index >= 0) {
      vm.$delete(state.items, index);
    }
  },
  setItem(state, item) {
    const index = _.findIndex(state.items, { id: item.id });
    if (index > -1) {
      state.items.splice(index, 1, item);
    } else {
      state.items.push(item);
    }
    state.item = item;
  },
};

export default {
  namespaced: true,
  state,
  getters,
  mutations,
  actions
};
