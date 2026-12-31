import Vue from 'vue'
import axios from 'axios'

const state = {
  pelatihanApbdAkan: [],
  pelatihanApbdSudah: [],
  pelatihanKolaboratorAkan: [],
  pelatihanKolaboratorSudah: [],
  pelatihanWuib: [],

  loading: false, //multipurpose loading status
  loadingPelatihanApbdAkan: false,
  loadingPelatihanApbdSudah: false,
  loadingPelatihanKolaboratorAkan: false,
  loadingPelatihanKolaboratorSudah: false,
  loadingPelatihanWuib: false,

  paginationPelatihanApbdAkan: {
    page: 1,
    perPage: 15,
    sortBy: 'created_at',
    sortDirection: 'ASC',
    total: 0
  },
  paginationPelatihanApbdSudah: {
    page: 1,
    perPage: 15,
    sortBy: 'created_at',
    sortDirection: 'ASC',
    total: 0
  },
  paginationPelatihanKolaboratorAkan: {
    page: 1,
    perPage: 15,
    sortBy: 'created_at',
    sortDirection: 'ASC',
    total: 0
  },
  paginationPelatihanKolaboratorSudah: {
    page: 1,
    perPage: 15,
    sortBy: 'created_at',
    sortDirection: 'ASC',
    total: 0
  },
  paginationPelatihanWuib: {
    page: 1,
    perPage: 15,
    sortBy: 'created_at',
    sortDirection: 'ASC',
    total: 0
  }
}

const getters = {
  // getTahun: state => state.tahun,
}

const actions = {
  // args:{jenis,skpd: id skpd, search}
  async queryPelatihanApbdAkan({ commit, state, getters }, args) {
    commit('setLoadingPelatihanApbdAkan', true)
    const param = {
      column: state.paginationPelatihanApbdAkan.sortBy,
      direction: state.paginationPelatihanApbdAkan.sortDirection,
      page: state.paginationPelatihanApbdAkan.page,
      perPage: state.paginationPelatihanApbdAkan.perPage
    }
    const params = { ...param, ...args }
    const url = route('admin.peserta-pelatihan.get_pelatihan_aktif', params)
    try {
      const { data } = await axios.get(url, param)
      commit('setLoadingPelatihanApbdAkan', false)
      if (params.page <= 0) {
        commit('setPaginationPelatihanApbdAkan', {
          items: data.data,
          total: data.data.length
        })
      } else {
        commit('setPaginationPelatihanApbdAkan', {
          items: data.data,
          total: data.meta.total
        })
      }
    } catch (error) {
      commit('setLoadingPelatihanApbdAkan', false)
    }
  },
  //args {peserta_id}
  async queryPelatihanApbdSudah({ commit, state, getters }, args) {
    commit('setLoadingPelatihanApbdSudah', true)
    const param = {
      column: state.paginationPelatihanApbdSudah.sortBy,
      direction: state.paginationPelatihanApbdSudah.sortDirection,
      page: state.paginationPelatihanApbdSudah.page,
      perPage: state.paginationPelatihanApbdSudah.perPage
    }
    // console.log(args)
    const params = { ...param, ...args }
    const url = route('admin.peserta-pelatihan.get_pelatihan_sudah', params)
    try {
      const { data } = await axios.get(url, param)
      commit('setLoadingPelatihanApbdSudah', false)
      if (params.page <= 0) {
        commit('setPaginationPelatihanApbdSudah', {
          items: data.data,
          total: data.data.length
        })
      } else {
        commit('setPaginationPelatihanApbdSudah', {
          items: data.data,
          total: data.meta.total
        })
      }
    } catch (error) {
      commit('setLoadingPelatihanApbdSudah', false)
    }
  },
  //mendaftarkan peserta ke pelatihan apbd
  //args: {peserta_id,peserta_kelompok_sasaran_id,pelatihan_id,pelatihan_angkatan_id}
  mendaftarPelatihanApbd({ commit, state, getters }, args) {
    commit('setLoading', true)
    const url = route('admin.peserta-pelatihan.mendaftar_apbd')
    return axios
      .post(url, args)
      .then(response => {
        commit('setLoading', false)
        return response.data
      })
      .catch(error => {
        commit('setLoading', false)
        return error
      })
  },
  batalkanIkutPelatihanApbd({ commit, state, getters }, args) {
    commit('setLoading', true)
    const url = route('admin.peserta-pelatihan.cancel_pendaftaran', args)
    return axios
      .delete(url)
      .then(response => {
        commit('setLoading', false)
        return response.data
      })
      .catch(error => {
        commit('setLoading', false)
        return error
      })
  },
  async queryPelatihanWuib({ commit, state, getters }, args) {
    commit('setLoadingPelatihanWuib', true)
    const param = {
      column: state.paginationPelatihanWuib.sortBy,
      direction: state.paginationPelatihanWuib.sortDirection,
      page: state.paginationPelatihanWuib.page,
      perPage: state.paginationPelatihanWuib.perPage
    }
    const params = { ...param, ...args }
    const url = route('admin.pesertapltkolaborators.list_wuib', params)
    try {
      const { data } = await axios.get(url, param)
      commit('setLoadingPelatihanWuib', false)
      if (params.page <= 0) {
        commit('setPaginationPelatihanWuib', {
          items: data.data,
          total: data.data.length
        })
      } else {
        commit('setPaginationPelatihanWuib', {
          items: data.data,
          total: data.meta.total
        })
      }
    } catch (error) {
      commit('setLoadingPelatihanWuib', false)
    }
  }
  ,
  async queryPelatihanKolaboratorAkan({ commit, state, getters }, args) {
    commit('setLoadingPelatihanKolaboratorAkan', true)
    const param = {
      column: state.paginationPelatihanKolaboratorAkan.sortBy,
      direction: state.paginationPelatihanKolaboratorAkan.sortDirection,
      page: state.paginationPelatihanKolaboratorAkan.page,
      perPage: state.paginationPelatihanKolaboratorAkan.perPage
    }
    const params = { ...param, ...args }
    const url = route('admin.pesertapltkolaborators.list_akan', params)
    try {
      const { data } = await axios.get(url, param)
      commit('setLoadingPelatihanKolaboratorAkan', false)
      if (params.page <= 0) {
        commit('setPaginationPelatihanKolaboratorAkan', {
          items: data.data,
          total: data.data.length
        })
      } else {
        commit('setPaginationPelatihanKolaboratorAkan', {
          items: data.data,
          total: data.meta.total
        })
      }
    } catch (error) {
      commit('setLoadingPelatihanKolaboratorAkan', false)
    }
  },
  async queryPelatihanKolaboratorSudah({ commit, state, getters }, args) {
    commit('setLoadingPelatihanKolaboratorSudah', true)
    const param = {
      column: state.paginationPelatihanKolaboratorSudah.sortBy,
      direction: state.paginationPelatihanKolaboratorSudah.sortDirection,
      page: state.paginationPelatihanKolaboratorSudah.page,
      perPage: state.paginationPelatihanKolaboratorSudah.perPage
    }
    const params = { ...param, ...args }
    const url = route('admin.pesertapltkolaborators.list_sudah', params)
    try {
      const { data } = await axios.get(url, param)
      commit('setLoadingPelatihanKolaboratorSudah', false)
      if (params.page <= 0) {
        commit('setPaginationPelatihanKolaboratorSudah', {
          items: data.data,
          total: data.data.length
        })
      } else {
        commit('setPaginationPelatihanKolaboratorSudah', {
          items: data.data,
          total: data.meta.total
        })
      }
    } catch (error) {
      commit('setLoadingPelatihanKolaboratorSudah', false)
    }
  },
  async mendaftarPelatihanKolaborator({ commit, state, getters }, args) {
    commit('setLoading', true)
    const url = route('admin.pesertapltkolaborators.mendaftar_pelatihan')
    return axios
      .post(url, args)
      .then(response => {
        commit('setLoading', false)
        return response.data
      })
      .catch(error => {
        commit('setLoading', false)
        return error
      })
  },
  batalkanIkutPelatihanKolaborasi({ commit, state, getters }, args) {
    commit('setLoading', true)
    const url = route('admin.pesertapltkolaborators.cancel_pendaftaran', args)
    return axios
      .delete(url)
      .then(response => {
        commit('setLoading', false)
        return response.data
      })
      .catch(error => {
        commit('setLoading', false)
        return error
      })
  }
}

const mutations = {
  setLoading(state, payload) {
    state.loading = payload
  },
  setLoadingPelatihanApbdAkan(state, payload) {
    state.loadingPelatihanApbdAkan = payload
  },
  setPaginationPelatihanApbdAkan(state, { items, total }) {
    state.pelatihanApbdAkan = items
    Vue.set(state.paginationPelatihanApbdAkan, 'total', total)
  },
  setPagePelatihanApbdAkan(state, payload) {
    state.paginationPelatihanApbdAkan.page = payload
  },
  setItemsPerPagePelatihanApbdAkan(state, payload) {
    state.paginationPelatihanApbdAkan.perPage = payload
  },
  setLoadingPelatihanApbdSudah(state, payload) {
    state.loadingPelatihanApbdSudah = payload
  },
  setPaginationPelatihanApbdSudah(state, { items, total }) {
    state.pelatihanApbdSudah = items
    Vue.set(state.paginationPelatihanApbdSudah, 'total', total)
  },
  setPagePelatihanApbdSudah(state, payload) {
    state.paginationPelatihanApbdSudah.page = payload
  },
  setItemsPerPagePelatihanApbdSudah(state, payload) {
    state.paginationPelatihanApbdSudah.perPage = payload
  },
  setLoadingPelatihanKolaboratorAkan(state, payload) {
    state.loadingPelatihanKolaboratorAkan = payload
  },
  setPaginationPelatihanKolaboratorAkan(state, { items, total }) {
    state.pelatihanKolaboratorAkan = items
    Vue.set(state.paginationPelatihanKolaboratorAkan, 'total', total)
  },
  setPagePelatihanKolaboratorAkan(state, payload) {
    state.paginationPelatihanKolaboratorAkan.page = payload
  },
  setItemsPerPagePelatihanKolaboratorAkan(state, payload) {
    state.paginationPelatihanKolaboratorAkan.perPage = payload
  },
  setLoadingPelatihanKolaboratorSudah(state, payload) {
    state.loadingPelatihanKolaboratorSudah = payload
  },
  setPaginationPelatihanKolaboratorSudah(state, { items, total }) {
    state.pelatihanKolaboratorSudah = items
    Vue.set(state.paginationPelatihanKolaboratorSudah, 'total', total)
  },
  setPagePelatihanKolaboratorSudah(state, payload) {
    state.paginationPelatihanKolaboratorSudah.page = payload
  },
  setItemsPerPagePelatihanKolaboratorSudah(state, payload) {
    state.paginationPelatihanKolaboratorSudah.perPage = payload
  }
}

export default {
  namespaced: true,
  state,
  getters,
  mutations,
  actions
}
