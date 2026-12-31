import Vue from "vue";
import axios from 'axios'

const state = {
  items: [],
  item: {}, //item data selected (for edit or delete)
  periode: new Date().getFullYear(),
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
  // query daftar jadwal pendampingan
  // args:{peserta:slug_path, search, jenis, tahun}
  async queryItems({ commit, state, getters }, args) {
   // alert('rekomendasi');
    commit('setLoading', true);
    const param = {
      column: state.pagination.sortBy,
      direction: state.pagination.sortDirection,
      page: state.pagination.page,
      perPage: state.pagination.perPage,
    }
    const params = { ...param, ...args };
   // alert(args);
    const url = route('admin.pendampingan-request.listRekomendasi', params);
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

  async queryItemsRek({ commit, state, getters }, args) {
    
    commit('setLoading', true);
    const param = {
      column: state.pagination.sortBy,
      direction: state.pagination.sortDirection,
      page: state.pagination.page,
      perPage: state.pagination.perPage,
    }
    const params = { ...param, ...args };
  //  alert(args);
    const url = route('admin.pendampingan-request.listRekomendasi', params);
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
  
  //input permintaan pendampingan
  add({ commit, state, getters }, args) {
    commit('setLoadingSimpan', true);
    const url = route('admin.pendampingan-request.store');
    return axios.post(url, args).then(res => {
      commit('setLoadingSimpan', false);
      commit('setItem', res.data.data);
      return res.data;
    }).catch((error) => {
      commit('setLoadingSimpan', false);
      return error;
    })
  },
  //ubah permintaan pendampingan
  //args {slug_path, data model}
  edit({ commit, state, getters }, args) {
    commit('setLoadingSimpan', true);
    const url = route('admin.pendampingan-request.update',{model: args.slug_path});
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
  //args {model: slug_path}
  delete({ commit, state, getters }, args) {
    commit('setLoading', true);
    const url = route('admin.pendampingan-request.destroy', args);
    return axios.delete(url).then(res => {
      commit('setLoading', false);
      commit('removeItem', res.data.data);
      return res.data;
    }).catch((error) => {
      commit('setLoading', false);
      return error;
    })
  },
  //ubah permintaan pendampingan sudah selesai
  selesai({ commit, state, getters }, args) {
    commit('setLoadingSimpan', true);
    const url = route('admin.pendampingan-request.selesai',{model: args.slug_path});
    return axios.post(url, { ...args, _method: 'put' }).then(res => {
      commit('setLoadingSimpan', false);
      commit('setItem', res.data.data);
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
    const url = route('admin.pendampingan-request.show', args);
    return axios.get(url, args).then(res => {
      commit('setLoading', false);
      commit('setItem', res.data.data);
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
