import axios from 'axios'

const state = {
  stackedView: false,
};

const getters = {
  getStackedView: state =>{
    let winsize = window.innerWidth
    if (winsize < 430) {
      state.stackedView = true
    }
    return state.stackedView
  }
};

const actions = {
  
};

const mutations = {
  
};

export default {
  namespaced: true,
  state,
  getters,
  mutations,
  actions
};
