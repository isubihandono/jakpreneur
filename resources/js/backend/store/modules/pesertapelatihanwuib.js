import Vue from "vue";
import axios from 'axios'

const state = {
  pelatihanWuibAkan: [],
  pelatihanWuibSudah: [],

  loading: false, //multipurpose loading status
  loadingMendaftar: false,
  loadingInput: false,
  loadingPelatihanWuibAkan: false,
  loadingPelatihanWuibSudah: false,

  paginationPelatihanWuibAkan: {
    page: 1,
    perPage: 15,
    sortBy: 'created_at',
    sortDirection: 'ASC',
    total: 0,
  },
  paginationPelatihanWuibSudah: {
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
  async queryPelatihanWuibAkan({ commit, state, getters }, args) {
    commit('setLoadingPelatihanWuibAkan', true);
    const param = {
      column: state.paginationPelatihanWuibAkan.sortBy,
      direction: state.paginationPelatihanWuibAkan.sortDirection,
      page: state.paginationPelatihanWuibAkan.page,
      perPage: state.paginationPelatihanWuibAkan.perPage,
    }
    const params = { ...param, ...args };
    const url = route('admin.pelatihan-wuib-peserta.pelatihan-list-akan', params);
    try {
      const { data } = await axios.get(url, param);
      commit('setLoadingPelatihanWuibAkan', false);
      if (params.page <= 0) {
        commit('setPaginationPemasaranAkan', { items: data, total: data.length });
      } else {
        commit('setPaginationPemasaranAkan', { items: data.data, total: data.meta.total });
      }
    } catch (error) {
      commit('setLoadingPelatihanWuibAkan', false);
    }
  },
  //args {peserta_id}
  async queryPelatihanWuibSudah({ commit, state, getters }, args) {
    commit('setLoadingPelatihanWuibSudah', true);
    const param = {
      column: state.paginationPelatihanWuibSudah.sortBy,
      direction: state.paginationPelatihanWuibSudah.sortDirection,
      page: state.paginationPelatihanWuibSudah.page,
      perPage: state.paginationPelatihanWuibSudah.perPage,
    }
    const params = { ...param, ...args };
    const url = route('admin.pelatihan-wuib-peserta.pelatihan-list-sudah', params);
    try {
      const { data } = await axios.get(url, param);
      commit('setLoadingPelatihanWuibSudah', false);
      if (params.page <= 0) {
        commit('setPaginationPemasaranSudah', { items: data, total: data.length });
      } else {
        commit('setPaginationPemasaranSudah', { items: data.data, total: data.meta.total });
      }
    } catch (error) {
      commit('setLoadingPelatihanWuibSudah', false);
    }
  },
  //mendaftarkan peserta ke jadwal pemasaran
  //args: {peserta_id,pemasaran_id}
  mendaftarPelatihanWuib({ commit, state, getters }, args) {
    commit('setLoadingMendaftar', true);
    const url = route('admin.pelatihan-wuib-peserta.mendaftar-pelatihan');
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
  setLoadingPelatihanWuibAkan(state, payload) {
    state.loadingPelatihanWuibAkan = payload
  },
  setPaginationPemasaranAkan(state, { items, total }) {
    state.pelatihanWuibAkan = items
    Vue.set(state.paginationPelatihanWuibAkan, 'total', total)
  },
  setPagePemasaranAkan(state, payload) {
    state.paginationPelatihanWuibAkan.page = payload
  },
  setSortByPemasaranAkan(state, payload) {
    state.paginationPelatihanWuibAkan.sortBy = payload
  },
  setSortDirectionPemasaranAkan(state, payload) {
    state.paginationPelatihanWuibAkan.sortDirection = payload
  },
  setItemsPerPagePemasaranAkan(state, payload) {
    state.paginationPelatihanWuibAkan.perPage = payload
  },
  setLoadingPelatihanWuibSudah(state, payload) {
    state.loadingPelatihanWuibSudah = payload
  },
  setPaginationPemasaranSudah(state, { items, total }) {
    state.pelatihanWuibSudah = items
    Vue.set(state.paginationPelatihanWuibSudah, 'total', total)
  },
  setPagePemasaranSudah(state, payload) {
    state.paginationPelatihanWuibSudah.page = payload
  },
  setSortByPemasaranSudah(state, payload) {
    state.paginationPelatihanWuibSudah.sortBy = payload
  },
  setSortDirectionPemasaranSudah(state, payload) {
    state.paginationPelatihanWuibSudah.sortDirection = payload
  },
  setItemsPerPagePemasaranSudah(state, payload) {
    state.paginationPelatihanWuibSudah.perPage = payload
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
