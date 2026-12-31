import Vue from "vue";
import axios from 'axios'

const state = {
  pemasaranAkan: [],
  pemasaranSudah: [],

  loading: false, //multipurpose loading status
  loadingMendaftar: false,
  loadingInput: false,
  loadingPemasaranAkan: false,
  loadingPemasaranSudah: false,

  paginationPemasaranAkan: {
    page: 1,
    perPage: 15,
    sortBy: 'created_at',
    sortDirection: 'ASC',
    total: 0,
  },
  paginationPemasaranSudah: {
    page: 1,
    perPage: 15,
    sortBy: 'created_at',
    sortDirection: 'ASC',
    total: 0,
  },
};

const getters = {
  // getTahun: state => state.tahun,
};

const actions = {
  // args:{jenis,skpd: id skpd, search}
  async queryPemasaranAkan({ commit, state, getters }, args) {
    commit('setLoadingPemasaranAkan', true);
    const param = {
      column: state.paginationPemasaranAkan.sortBy,
      direction: state.paginationPemasaranAkan.sortDirection,
      page: state.paginationPemasaranAkan.page,
      perPage: state.paginationPemasaranAkan.perPage,
    }
    const params = { ...param, ...args };
    const url = route('admin.event-peserta.list_akan', params);
    try {
      const { data } = await axios.get(url, param);
      commit('setLoadingPemasaranAkan', false);
      if (params.page <= 0) {
        commit('setPaginationPemasaranAkan', { items: data, total: data.length });
      } else {
        commit('setPaginationPemasaranAkan', { items: data.data, total: data.meta.total });
      }
    } catch (error) {
      commit('setLoadingPemasaranAkan', false);
    }
  },
  //args {peserta_id}
  async queryPemasaranSudah({ commit, state, getters }, args) {
    commit('setLoadingPemasaranSudah', true);
    const param = {
      column: state.paginationPemasaranSudah.sortBy,
      direction: state.paginationPemasaranSudah.sortDirection,
      page: state.paginationPemasaranSudah.page,
      perPage: state.paginationPemasaranSudah.perPage,
    }
    const params = { ...param, ...args };
   
    const url = route('admin.event-peserta.list_sudah', params);
    try {
      const { data } = await axios.get(url, param);
      commit('setLoadingPemasaranSudah', false);
      if (params.page <= 0) {
        commit('setPaginationPemasaranSudah', { items: data, total: data.length });
      } else {
        commit('setPaginationPemasaranSudah', { items: data.data, total: data.meta.total });
      }
    } catch (error) {
      commit('setLoadingPemasaranSudah', false);
    }
  },

  async queryPemasaranSetelah({ commit, state, getters }, args) {
    commit('setLoadingPemasaranSudah', true);
    const param = {
      column: state.paginationPemasaranSudah.sortBy,
      direction: state.paginationPemasaranSudah.sortDirection,
      page: state.paginationPemasaranSudah.page,
      perPage: state.paginationPemasaranSudah.perPage,
    }
    const params = { ...param, ...args };
   
    const url = route('admin.event-peserta.list_setelah', params);
    try {
      const { data } = await axios.get(url, param);
      commit('setLoadingPemasaranSudah', false);
      if (params.page <= 0) {
        commit('setPaginationPemasaranSudah', { items: data, total: data.length });
      } else {
        commit('setPaginationPemasaranSudah', { items: data.data, total: data.meta.total });
      }
    } catch (error) {
      commit('setLoadingPemasaranSudah', false);
    }
  },


  //mendaftarkan peserta ke jadwal pemasaran
  //args: {peserta_id,pemasaran_id}
  mendaftarPemasaran({ commit, state, getters }, args) {
    commit('setLoadingMendaftar', true);
    const url = route('admin.event-peserta.mendaftar');
    return axios.post(url, args).then(response => {
      commit('setLoadingMendaftar', false);
      return response.data;
    }).catch((error) => {
      commit('setLoadingMendaftar', false);
      return error;
    })
  },
  //input event peserta indikator
  //args: {peserta_id, pemasaran_id}
  inputIndikator({ commit, state, getters }, args) {
    commit('setLoadingInput', true);
    const url = route('admin.event-indikator.input');
    return axios.post(url, args).then(response => {
      commit('setLoadingInput', false);
      return response.data;
    }).catch((error) => {
      commit('setLoadingInput', false);
      return error;
    })
  },
  //hapus pendaftaran pemasaran
  //args model: slug_path
  delete({ commit, state, getters }, args) {
    commit('setLoading', true);
    const url = route('admin.event-peserta.destroy_pendaftaran', args);
    return axios.delete(url).then(res => {
      commit('setLoading', false);
      commit('removePendaftaran', res.data.data);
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
  setLoadingMendaftar(state, payload) {
    state.loadingMendaftar = payload
  },
  setLoadingInput(state, payload) {
    state.loadingInput = payload
  },
  setLoadingPemasaranAkan(state, payload) {
    state.loadingPemasaranAkan = payload
  },
  setPaginationPemasaranAkan(state, { items, total }) {
    state.pemasaranAkan = items
    Vue.set(state.paginationPemasaranAkan, 'total', total)
  },
  setPagePemasaranAkan(state, payload) {
    state.paginationPemasaranAkan.page = payload
  },
  setSortByPemasaranAkan(state, payload) {
    state.paginationPemasaranAkan.sortBy = payload
  },
  setSortDirectionPemasaranAkan(state, payload) {
    state.paginationPemasaranAkan.sortDirection = payload
  },
  setItemsPerPagePemasaranAkan(state, payload) {
    state.paginationPemasaranAkan.perPage = payload
  },
  setLoadingPemasaranSudah(state, payload) {
    state.loadingPemasaranSudah = payload
  },
  setPaginationPemasaranSudah(state, { items, total }) {
    state.pemasaranSudah = items
    Vue.set(state.paginationPemasaranSudah, 'total', total)
  },
  setPagePemasaranSudah(state, payload) {
    state.paginationPemasaranSudah.page = payload
  },
  setSortByPemasaranSudah(state, payload) {
    state.paginationPemasaranSudah.sortBy = payload
  },
  setSortDirectionPemasaranSudah(state, payload) {
    state.paginationPemasaranSudah.sortDirection = payload
  },
  setItemsPerPagePemasaranSudah(state, payload) {
    state.paginationPemasaranSudah.perPage = payload
  },
  removePendaftaran(state, item) {
    const index = _.findIndex(state.pemasaranSudah, { id: item.id });
    if (index >= 0) {
      vm.$delete(state.pemasaranSudah, index);
    }
  },
};

export default {
  namespaced: true,
  state,
  getters,
  mutations,
  actions
};
