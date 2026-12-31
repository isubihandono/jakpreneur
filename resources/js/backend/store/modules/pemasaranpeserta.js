import Vue from "vue";
import axios from 'axios'

const state = {
  items: [],
  item: {}, //item data selected (for edit or delete)
  loading: false, //multipurpose loading status
  loadingSimpan: false, //loading saat simpan data
};

const getters = {
  getItems: (state) => (model) => {
    return state['items' + model]
  },
  getPagination: (state) => (model) => {
    return state['pagination' + model]
  },
  getPage: (state) => (model) => {
    return state['pagination' + model].page
  },
  getSortBy: (state) => (model) => {
    return state['pagination' + model].sortBy
  },
  getSortDirection: (state) => (model) => {
    return state['pagination' + model].sortDirection
  },
  getItemsPerPage: (state) => (model) => {
    return state['pagination' + model].perPage
  },
};

const actions = {
  // query daftar peserta event
  // args:{model: event slug_path, search, skpd_id}
  async queryItems({ commit, state, getters }, args) {
    commit('setLoading', true);
    if (_.isEmpty(state['pagination' + args.model])) {
      commit('newPagination', args.model);
    }
    const param = {
      column: state['pagination' + args.model].sortBy,
      direction: state['pagination' + args.model].sortDirection,
      page: state['pagination' + args.model].page,
      perPage: state['pagination' + args.model].perPage,
    }
    const params = { ...param, ...args };
    const url = route('admin.event-pemasaran.list_peserta', params);
    try {
      const { data } = await axios.get(url, param);
      commit('setLoading', false);
      if (params.page <= 0) {
        commit('setItems', { items: data.data, total: data.data.length, model: args.model });
      } else {
        commit('setItems', { items: data.data, total: data.meta.total, model: args.model });
      }
    } catch (error) {
      commit('setLoading', false);
    }
  },
  //input peserta event
  addPeserta({ commit, state, getters }, args) {
    commit('setLoadingSimpan', true);
    const url = route('admin.event-pemasaran.addPeserta', { model: args.slug_path });
    return axios.post(url, args).then(res => {
      commit('setLoadingSimpan', false);
      commit('setItem', { item: res.data.data, model: args.slug_path });
      return res.data;
    }).catch((error) => {
      commit('setLoadingSimpan', false);
      return error;
    })
  },
  //ubah status absensi peserta pendampingan
  indikatorPeserta({ commit, state, getters }, args) {
    commit('setLoadingSimpan', true);
    const url = route('admin.event-pemasaran.indikator_peserta', { model: args.slug_path });
    return axios.post(url, args).then(res => {
      commit('setLoadingSimpan', false);
      commit('setItem', { item: res.data.data, model: args.model });
      return res.data;
    }).catch((error) => {
      commit('setLoadingSimpan', false);
      return error;
    })
  },
  //hapus peserta event
  //args model: slug_path
  deletePeserta({ commit, state, getters }, args) {
    commit('setLoadingSimpan', true);
    const url = route('admin.event-pemasaran.delete_peserta', args);
    return axios.delete(url).then(res => {
      commit('setLoadingSimpan', false);
      commit('removeItem', { item: res.data.data, model: args.model });
      return res.data;
    }).catch((error) => {
      commit('setLoadingSimpan', false);
      return error;
    })
  },
};

const mutations = {
  newPagination(state, model) {
    Vue.set(state, 'items' + model, [])
    Vue.set(state, 'pagination' + model, {
      page: 1,
      perPage: 15,
      sortBy: 'created_at',
      sortDirection: 'ASC',
      total: 0,
    })
  },
  setLoading(state, payload) {
    state.loading = payload
  },
  setPage(state, { payload, model }) {
    state['pagination' + model].page = payload
  },
  setSortBy(state, { payload, model }) {
    state['pagination' + model].sortBy = payload
  },
  setSortDirection(state, { payload, model }) {
    state['pagination' + model].sortDirection = payload
  },
  setItemsPerPage(state, { payload, model }) {
    state['pagination' + model].perPage = payload
  },
  setLoadingSimpan(state, payload) {
    state.loadingSimpan = payload
  },
  setLoadingIndikator(state, { payload, model }) {
    Vue.set(state, 'loadingIndikator' + model, payload)
  },
  setItems(state, { items, total, model }) {
    state['items' + model] = items
    Vue.set(state['pagination' + model], 'total', total)
  },
  removeItem(state, { item, model }) {
    const index = _.findIndex(state['items' + model], { id: item.id });
    if (index >= 0) {
      vm.$delete(state['items' + model], index);
    }
  },
  setItem(state, { item, model }) {
    const index = _.findIndex(state['items' + model], { id: item.id });
    if (index > -1) {
      state['items' + model].splice(index, 1, item);
    } else {
      state['items' + model].push(item);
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
