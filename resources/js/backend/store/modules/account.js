import axios from 'axios'

const state = {
  profilPeserta: null,
  loadingProfilPeserta: false,
};

const getters = {
  // getTahun: state => state.tahun,
};

const actions = {
  async queryProfilPeserta({commit, state, getters},id) {
    commit('setLoadingProfilPeserta',true);
    let url = route('admin.users.show',{user: id});
    try {
      let { data } = await axios.get(url);
      commit('setProfilPeserta',data);
      commit('setLoadingProfilPeserta',false);
    } catch (error) {
      commit('setLoadingProfilPeserta',false);
    }
  },
};

const mutations = {
  setLoadingProfilPeserta (state, payload) {
    state.loadingProfilPeserta = payload
  },
  setProfilPeserta (state, payload) {
    state.profilPeserta = payload
  },
};

export default {
  namespaced: true,
  state,
  getters,
  mutations,
  actions
};
