import Vue from "vue";
import axios from 'axios'

const state = {
  kurasiAkan: [],
  kurasiVerifikasi: [],

  loading: false, //multipurpose loading status
  loadingMendaftar: false,
  loadingInput: false,
  loadingKurasiAkan: false,
  loadingKurasiVerifikasi: false,

  paginationKurasiAkan: {
    page: 1,
    perPage: 15,
    sortBy: 'created_at',
    sortDirection: 'ASC',
    total: 0,
  },
  paginationKurasiVerifikasi: {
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
  async queryKurasiAkan({ commit, state, getters }, args) {
    commit('setLoadingKurasiAkan', true);
    const param = {
      column: state.paginationKurasiAkan.sortBy,
      direction: state.paginationKurasiAkan.sortDirection,
      page: state.paginationKurasiAkan.page,
      perPage: state.paginationKurasiAkan.perPage,
    }
    const params = { ...param, ...args };
    const url = route('admin.peserta-kurasi.list-akan', params);
    try {
      const { data } = await axios.get(url, param);
      commit('setLoadingKurasiAkan', false);
      if (params.page <= 0) {
        commit('setPaginationKurasiAkan', { items: data, total: data.length });
      } else {
        commit('setPaginationKurasiAkan', { items: data.data, total: data.meta.total });
      }
    } catch (error) {
      commit('setLoadingKurasiAkan', false);
    }
  },
  //args {peserta_id}
  async queryKurasiVerifikasi({ commit, state, getters }, args) {
    commit('setLoadingKurasiVerifikasi', true);
    const param = {
      column: state.paginationKurasiVerifikasi.sortBy,
      direction: state.paginationKurasiVerifikasi.sortDirection,
      page: state.paginationKurasiVerifikasi.page,
      perPage: state.paginationKurasiVerifikasi.perPage,
    }
    const params = { ...param, ...args };
    const url = route('admin.peserta-kurasi.list-verifikasi-ikutserta', params);
    try {
      const { data } = await axios.get(url, param);
      commit('setLoadingKurasiVerifikasi', false);
      if (params.page <= 0) {
        commit('setPaginationKurasiVerifikasi', { items: data, total: data.length });
      } else {
        commit('setPaginationKurasiVerifikasi', { items: data.data, total: data.meta.total });
      }
    } catch (error) {
      commit('setLoadingKurasiVerifikasi', false);
    }
  },
  //mendaftarkan peserta ke jadwal pemasaran
  //args: {peserta_id,pemasaran_id}
  mendaftarKurasi({ commit, state, getters }, args) {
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
  setLoadingKurasiAkan(state, payload) {
    state.loadingKurasiAkan = payload
  },
  setPaginationKurasiAkan(state, { items, total }) {
    state.kurasiAkan = items
    Vue.set(state.paginationKurasiAkan, 'total', total)
  },
  setPageKurasiAkan(state, payload) {
    state.paginationKurasiAkan.page = payload
  },
  setSortByKurasiAkan(state, payload) {
    state.paginationKurasiAkan.sortBy = payload
  },
  setSortDirectionKurasiAkan(state, payload) {
    state.paginationKurasiAkan.sortDirection = payload
  },
  setItemsPerPageKurasiAkan(state, payload) {
    state.paginationKurasiAkan.perPage = payload
  },
  setLoadingKurasiVerifikasi(state, payload) {
    state.loadingKurasiVerifikasi = payload
  },
  setPaginationKurasiVerifikasi(state, { items, total }) {
    state.kurasiVerifikasi = items
    Vue.set(state.paginationKurasiVerifikasi, 'total', total)
  },
  setPageKurasiSudah(state, payload) {
    state.paginationKurasiVerifikasi.page = payload
  },
  setSortByKurasiSudah(state, payload) {
    state.paginationKurasiVerifikasi.sortBy = payload
  },
  setSortDirectionKurasiSudah(state, payload) {
    state.paginationKurasiVerifikasi.sortDirection = payload
  },
  setItemsPerPageKurasiSudah(state, payload) {
    state.paginationKurasiVerifikasi.perPage = payload
  },
  removePendaftaran(state, item) {
    kurasiex = _.findIndex(state.pemasaranVerifikasi, { id: item.id });
    if (index >= 0) {
      kurasie(state.pemasaranVerifikasi, index);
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
