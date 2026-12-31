import Vue from "vue";
import axios from 'axios'

const state = {
  pendampinganAkan: [],
  pendampinganSudah: [],

  loading: false, //multipurpose loading status
  loadingPendampinganAkan: false,
  loadingPendampinganSudah: false,

  paginationPendampinganAkan: {
    page: 1,
    perPage: 15,
    sortBy: 'created_at',
    sortDirection: 'ASC',
    total: 0,
  },
  paginationPendampinganSudah: {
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
  async queryPendampinganAkan({ commit, state, getters }, args) {
    commit('setLoadingPendampinganAkan', true);
    const param = {
      column: state.paginationPendampinganAkan.sortBy,
      direction: state.paginationPendampinganAkan.sortDirection,
      page: state.paginationPendampinganAkan.page,
      perPage: state.paginationPendampinganAkan.perPage,
    }
    const params = { ...param, ...args };
    const url = route('admin.peserta-pendampingan.list_akan', params);
    try {
      const { data } = await axios.get(url, param);
      commit('setLoadingPendampinganAkan', false);
      if (params.page <= 0) {
        commit('setPaginationPendampinganAkan', { items: data, total: data.length });
      } else {
        commit('setPaginationPendampinganAkan', { items: data.data, total: data.meta.total });
      }
    } catch (error) {
      commit('setLoadingPendampinganAkan', false);
    }
  },
  //args {peserta_id}
  async queryPendampinganSudah({ commit, state, getters }, args) {
    commit('setLoadingPendampinganSudah', true);
    const param = {
      column: state.paginationPendampinganSudah.sortBy,
      direction: state.paginationPendampinganSudah.sortDirection,
      page: state.paginationPendampinganSudah.page,
      perPage: state.paginationPendampinganSudah.perPage,
    }
    const params = { ...param, ...args };
    const url = route('admin.peserta-pendampingan.list_sudah', params);
    try {
      const { data } = await axios.get(url, param);
      commit('setLoadingPendampinganSudah', false);
      if (params.page <= 0) {
        commit('setPaginationPendampinganSudah', { items: data, total: data.length });
      } else {
        commit('setPaginationPendampinganSudah', { items: data.data, total: data.meta.total });
      }
    } catch (error) {
      commit('setLoadingPendampinganSudah', false);
    }
  },
  //mendaftarkan peserta ke jadwal pendampingan
  //args: {peserta_id,pendampingan_id}
  mendaftarPendampingan({ commit, state, getters }, args) {
    commit('setLoading', true);
    const url = route('admin.peserta-pendampingan.mendaftar');
    return axios.post(url, args).then(response => {
      commit('setLoading', false);
      return response.data;
    }).catch((error) => {
      commit('setLoading', false);
      return error;
    })
  },
  //hapus pendaftaran pendampingan
  //args model: slug_path
  delete({ commit, state, getters }, args) {
    commit('setLoading', true);
    const url = route('admin.peserta-pendampingan.destroy', args);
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
  setLoadingPendampinganAkan(state, payload) {
    state.loadingPendampinganAkan = payload
  },
  setPaginationPendampinganAkan(state, { items, total }) {
    state.pendampinganAkan = items
    Vue.set(state.paginationPendampinganAkan, 'total', total)
  },
  setPagePendampinganAkan(state, payload) {
    state.paginationPendampinganAkan.page = payload
  },
  setSortByPendampinganAkan(state, payload) {
    state.paginationPendampinganAkan.sortBy = payload
  },
  setSortDirectionPendampinganAkan(state, payload) {
    state.paginationPendampinganAkan.sortDirection = payload
  },
  setItemsPerPagePendampinganAkan(state, payload) {
    state.paginationPendampinganAkan.perPage = payload
  },
  setLoadingPendampinganSudah(state, payload) {
    state.loadingPendampinganSudah = payload
  },
  setPaginationPendampinganSudah(state, { items, total }) {
    state.pendampinganSudah = items
    Vue.set(state.paginationPendampinganSudah, 'total', total)
  },
  setPagePendampinganSudah(state, payload) {
    state.paginationPendampinganSudah.page = payload
  },
  setSortByPendampinganSudah(state, payload) {
    state.paginationPendampinganSudah.sortBy = payload
  },
  setSortDirectionPendampinganSudah(state, payload) {
    state.paginationPendampinganSudah.sortDirection = payload
  },
  setItemsPerPagePendampinganSudah(state, payload) {
    state.paginationPendampinganSudah.perPage = payload
  },
  removePendaftaran(state, item) {
    const index = _.findIndex(state.pendampinganSudah, { id: item.id });
    if (index >= 0) {
      vm.$delete(state.pendampinganSudah, index);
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
