import Vue from 'vue'
import Vuex from 'vuex'

Vue.use(Vuex)

export function createStore(route) {
  const actions = {
    isLoading: ctx => {
      ctx.commit('getLoadingStatus')
    },
    loadingStatus: (ctx, status) => {
      ctx.commit('updateLoadingStatus', status)
    }
  }

  const mutations = {
    updateLoadingStatus: (state, status) => {
      state.loading = status
    }
  }
  const getters = {
    getLoadingStatus: state => {
      state.loading
    }
  }

  return new Vuex.Store({
    state: {
      loading: true
    },
    actions,
    mutations,
    getters
  })
}
