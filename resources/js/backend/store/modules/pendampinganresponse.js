import Vue from "vue";
import axios from 'axios'

const state = {
  items: [],
  itemsBelum: [],
  item: {}, //item data selected (for edit or delete)
  periode: new Date().getFullYear(),
  periodeBelum: new Date().getFullYear(),
  loading: false, //multipurpose loading status
  loadingBelum: false, //loading status sudah ditindaklanjuti
  loadingSimpan: false, //loading saat simpan data

  pagination: {
    page: 1,
    perPage: 15,
    sortBy: 'created_at',
    sortDirection: 'ASC',
    total: 0,
  },

  paginationBelum: {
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
  // query daftar pengajuan pendampingan
  // args:{search, jenis, tahun, [skpd_id], status}
  async queryItems({ commit, state, getters }, args) {
    commit('setLoadingBelum', true);
    const param = {
      column: state.paginationBelum.sortBy,
      direction: state.paginationBelum.sortDirection,
      page: state.paginationBelum.page,
      perPage: state.paginationBelum.perPage,
    }
    const params = { ...param, ...args };
    const url = route('admin.pendampingan-response.list', params);
    try {
      const { data } = await axios.get(url, param);
      commit('setLoadingBelum', false);
      if (params.page <= 0) {
        commit('setItemsBelum', { items: data.data, total: data.data.length });
      } else {
        commit('setItemsBelum', { items: data.data, total: data.meta.total });
      }
    } catch (error) {
      commit('setLoading', false);
    }
  },
  // query daftar pengajuan pendampingan sudah ditindaklanjuti
  // args:{search, jenis, tahun, [skpd_id], status, pendamping}
  async querySudahItems({ commit, state, getters }, args) {
    commit('setLoading', true);
    const param = {
      column: state.pagination.sortBy,
      direction: state.pagination.sortDirection,
      page: state.pagination.page,
      perPage: state.pagination.perPage,
    }
    const params = { ...param, ...args };
    const url = route('admin.pendampingan-response.list_sudah', params);
    try {
      const { data } = await axios.get(url, param);
      commit('setLoading', false);
      if (params.page <= 0) {
        commit('setItems', { items: data.data, total: data.data.length });
      } else {
        commit('setItems', { items: data.data, total: data.meta.total });
      }
    } catch (error) {
      commit('setLoadingSudah', false);
    }
  },
  //input permintaan pendampingan
  add({ commit, state, getters }, args) {
    commit('setLoadingSimpan', true);
    const url = route('admin.pendampingan-response.store');
    return axios.post(url, args).then(res => {
      commit('setLoadingSimpan', false);
      commit('setItem', res.data.data);
      commit('removeItemBelum', res.data.data.pendampingan);      return res.data;
    }).catch((error) => {
      commit('setLoadingSimpan', false);
      return error;
    })
  },
  //ubah permintaan pendampingan
  edit({ commit, state, getters }, args) {
    commit('setLoadingSimpan', true);
    const url = route('admin.pendampingan-response.update',{model: args.slug_path});
    return axios.post(url, { ...args, _method: 'put' }).then(res => {
      commit('setLoadingSimpan', false);
      commit('setItem', res.data.data);
      return res.data;
    }).catch((error) => {
      commit('setLoadingSimpan', false);
      return error;
    })
  },
  //hapus permintaan pendampingan
  //args model: slug_path
  delete({ commit, state, getters }, args) {
    commit('setLoadingSimpan', true);
    const url = route('admin.pendampingan-response.destroy', args);
    return axios.delete(url).then(res => {
      commit('setLoadingSimpan', false);
      commit('setItemBelum', res.data.data);
      commit('removeItem', res.data.deleted);
      return res.data;
    }).catch((error) => {
      commit('setLoadingSimpan', false);
      return error;
    })
  },
  //show permintaan pendampingan
  //args model: slug_path
  fetch({ commit, state, getters }, args) {
    commit('setLoading', true);
    const url = route('admin.pendampingan-response.show', args);
    return axios.get(url, args).then(res => {
      commit('setLoading', false);
      commit('setItem', res.data);
      return res.data;
    }).catch((error) => {
      commit('setLoading', false);
      return error;
    })
  },
};

const mutations = {
  setLoading(state, payload) {
    state.loading = payload
  },
  setLoadingBelum(state, payload) {
    state.loadingBelum = payload
  },
  setPeriode(state, payload) {
    state.periode = payload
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
  setLoadingSimpan(state, payload) {
    state.loadingSimpan = payload
  },
  setItems(state, { items, total }) {
    state.items = items
    Vue.set(state.pagination, 'total', total)
  },
  setPeriodeBelum(state, payload) {
    state.periodeBelum = payload
  },
  setPageBelum(state, payload) {
    state.paginationBelum.page = payload
  },
  setSortByBelum(state, payload) {
    state.paginationBelum.sortBy = payload
  },
  setSortDirectionBelum(state, payload) {
    state.paginationBelum.sortDirection = payload
  },
  setItemsPerPageBelum(state, payload) {
    state.paginationBelum.perPage = payload
  },
  setItemsBelum(state, { items, total }) {
    state.itemsBelum = items
    Vue.set(state.paginationBelum, 'total', total)
  },
  removeItemBelum(state, item) {
    const index = _.findIndex(state.itemsBelum, { id: item.id });
    if (index >= 0) {
      vm.$delete(state.itemsBelum, index);
    }
  },
  setItemBelum(state, item) {
    const index = _.findIndex(state.itemsBelum, { id: item.id });
    if (index > -1) {
      state.itemsBelum.splice(index, 1, item);
    } else {
      state.itemsBelum.push(item);
    }
    state.item = item;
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
