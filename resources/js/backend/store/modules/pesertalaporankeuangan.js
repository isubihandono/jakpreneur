import Vue from "vue";
import axios from 'axios'

const state = {
  items: [],
  item: {}, //item data selected (for edit or delete)
  loading: false, //multipurpose loading status
  loadingSimpan: false, //loading saat simpan data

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
  // query daftar data
  // args:{skpd_id, search}
  async queryItems({ commit, state, getters }, args) {
   // alert('Laporan keuangan');
    commit('setLoading', true);
    const param = {
      column: state.pagination.sortBy,
      direction: state.pagination.sortDirection,
      page: state.pagination.page,
      perPage: state.pagination.perPage,
    }
    const params = { ...param, ...args };
    
    const url = route('admin.laporan-keuangan.list', params);
   // alert(url);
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

  async queryItems({ commit, state, getters }, args) {
   // alert('Laporan keuangan');
    commit('setLoading', true);
    const param = {
      column: state.pagination.sortBy,
      direction: state.pagination.sortDirection,
      page: state.pagination.page,
      perPage: state.pagination.perPage,
    }
    const params = { ...param, ...args };
    
    const url = route('admin.laporan-keuangan.list', params);
   // alert(url);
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


  async queryItemsKeuangan({ commit, state, getters }, args) {
    // alert('Laporan keuangan');
     commit('setLoading', true);
     const param = {
       column: state.pagination.sortBy,
       direction: state.pagination.sortDirection,
       page: state.pagination.page,
       perPage: state.pagination.perPage,
     }
     const params = { ...param, ...args };
     
     const url = route('admin.laporan-keuangan.daftar', params);
    // alert(url);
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


  //input data
  add({ commit, state, getters }, args) {
    commit('setLoadingSimpan', true);
    const url = route('admin.laporan-keuangan.store');
    return axios.post(url, args).then(res => {
      commit('setLoadingSimpan', false);
      commit('setItem', res.data.data);
      return res.data;
    }).catch((error) => {
      commit('setLoadingSimpan', false);
      return error;
    })
  },
  //ubah data
  edit({ commit, state, getters }, args) {
    commit('setLoadingSimpan', true);
    const url = route('admin.laporan-keuangan.update',{laporan_keuangan: args.slug_path});
    return axios.post(url, {_method: 'PUT', ...args}).then(res => {
      commit('setLoadingSimpan', false);
      commit('setItem', res.data.data);
      return res.data;
    }).catch((error) => {
      commit('setLoadingSimpan', false);
      return error;
    })
  },
  //hapus data
  //args model: slug_path
  delete({ commit, state, getters }, args) {
    commit('setLoadingSimpan', true);
    const url = route('admin.laporan-keuangan.destroy', args);
    return axios.delete(url).then(res => {
      commit('setLoadingSimpan', false);
      commit('removeItem', res.data.data);
      return res.data;
    }).catch((error) => {
      commit('setLoadingSimpan', false);
      return error;
    })
  },
  //show data
  fetch({ commit, state, getters }, args) {
    commit('setLoading', true);
    const url = route('admin.laporan-keuangan.show', args);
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
