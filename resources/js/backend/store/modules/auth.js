import axios from 'axios'

const state = {
  me: null,
  role: null,
  isAuthenticated: false
};

const getters = {
  getMe: state => state.me,
  getRole: state => state.role,
  isAuthenticated: state => state.isAuthenticated,
};

const actions = {
  /* Get User Profile , Roles and Permissions */
  async fetchMe({ commit }) {
    try {
      const payload = await axios.post(route("api.@me"));
      commit("setMe", payload.data.data);
    } catch ({ errors, message }) {
      if (errors) {
        // console.log(errors);
      }
      if (message) {
        // console.log(message);
      }
    }
  },
};

const mutations = {
  setMe: (state, payload) => {
    state.me = payload;
  },
  setRole: (state, payload) => {
    state.role = payload;
  },
  isAuthenticated: (state, payload) => {
    state.isAuthenticated = payload;
  }
};

export default {
  namespaced: true,
  state,
  getters,
  mutations,
  actions
};
