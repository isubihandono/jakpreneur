import axios from 'axios'

const state = {
  kelompokSasaran: [],  //kelompok sasaran yg diikuti
  profilUsaha: [],
  produkUsaha: [],
  klasifikasi: [],
  seriesOmset: [],
  seriesAset: [],
  seriesTenagaKerja: [],
  kelompokSasaranTerakhir: null, //kelompok sasaran saat ini yg sedang berlangsung
  profilPeserta: [],

  loadingSeriesOmset: false,
  loadingSeriesAset: false,
  loadingSeriesTenagaKerja: false,
  loadingProdukUsaha: false,
  loadingProfilUsaha: false,
  loadingKelompokSasaran: false,
  loadingKelompokSasaranTerakhir: false,
  loadingKlasifikasi: false,
  loadingProfilPeserta: false,
};

const getters = {
  // getTahun: state => state.tahun,
};

const actions = {
  async queryKelompokSasaran({commit, state, getters}) {
    commit('setLoadingKelompokSasaran',true);
    let url = route('admin.peserta-profil.kelompok_sasaran');
    try {
      let { data } = await axios.get(url);
      commit('setKelompokSasaran',data);
      commit('setLoadingKelompokSasaran',false);
    } catch (error) {
      commit('setLoadingKelompokSasaran',false);
    }
  },
  async queryKelompokSasaranTerakhir({commit, state, getters}) {
    commit('setLoadingKelompokSasaranTerakhir',true);
    let url = route('admin.peserta-profil.pks_latest');
    try {
      let { data } = await axios.get(url);
      commit('setKelompokSasaranTerakhir',data);
      commit('setLoadingKelompokSasaranTerakhir',false);
    } catch (error) {
      // console.log(error);
      commit('setLoadingKelompokSasaranTerakhir',false);
    }
  },
  async queryProfilUsaha({commit, state, getters},id) {
    commit('setLoadingProfilUsaha',true);
    let url = route('admin.peserta-profil-usaha.get-all-profil-usaha',{id: id});
    try {
      let { data } = await axios.get(url);
      commit('setProfilUsaha',data);
      commit('setLoadingProfilUsaha',false);
    } catch (error) {
      commit('setLoadingProfilUsaha',false);
    }
  },
  async queryProdukUsaha({commit, state, getters},args) {
    commit('setLoadingProdukUsaha',true);
    let url = route('admin.katalog-usaha.search_all',args);
    try {
      let { data } = await axios.get(url);
      let sorted = _.orderBy(data.items, ['updated_at'], ['desc']);
      commit('setProdukUsaha',sorted);
      commit('setLoadingProdukUsaha',false);
    } catch (error) {
      commit('setLoadingProdukUsaha',false);
    }
  },
  async querySeriesOmset({commit, state, getters}) {
    commit('setLoadingSeriesOmset',true);
    let url = route('admin.dashboard.statistik_omset');
    try {
      let { data } = await axios.get(url);
      commit('setSeriesOmset',data);
      commit('setLoadingSeriesOmset',false);
    } catch (error) {
      commit('setLoadingSeriesOmset',false);
    }
  },
  async querySeriesAset({commit, state, getters}) {
    commit('setLoadingSeriesAset',true);
    let url = route('admin.dashboard.statistik_aset');
    try {
      let { data } = await axios.get(url);
      commit('setSeriesAset',data);
      commit('setLoadingSeriesAset',false);
    } catch (error) {
      commit('setLoadingSeriesAset',false);
    }
  },
  async querySeriesTenagaKerja({commit, state, getters}) {
    commit('setLoadingSeriesTenagaKerja',true);
    let url = route('admin.dashboard.statistik_tenaga_kerja');
    try {
      let { data } = await axios.get(url);
      commit('setSeriesTenagaKerja',data);
      commit('setLoadingSeriesTenagaKerja',false);
    } catch (error) {
      commit('setLoadingSeriesTenagaKerja',false);
    }
  },
  async queryKlasifikasi({commit, state, getters}, id) {
    commit('setLoadingKlasifikasi',true);
    let url = route('admin.peserta-klasifikasi.klasifikasi', {peserta: id})
    try {
      let { data } = await axios.get(url);
      commit('setKlasifikasi',data);
      commit('setLoadingKlasifikasi',false);
    } catch (error) {
      commit('setLoadingKlasifikasi',false);
    }
  },
  async queryProfilPeserta({commit, state, getters}, id) {
    commit('setLoadingProfilPeserta',true);
    let url = route('admin.peserta.show-minimum-res', {peserta: id})
    try {
      let { data } = await axios.get(url);
      commit('setProfilPeserta',data.data);
      commit('setLoadingProfilPeserta',false);
    } catch (error) {
      commit('setLoadingProfilPeserta',false);
    }
  },
};

const mutations = {
  setLoadingKelompokSasaran (state, payload) {
    state.loadingKelompokSasaran = payload
  },
  setKelompokSasaran (state, payload) {
    state.kelompokSasaran = payload
  },
  setLoadingKelompokSasaranTerakhir (state, payload) {
    state.loadingKelompokSasaranTerakhir = payload
  },
  setKelompokSasaranTerakhir (state, payload) {
    state.kelompokSasaranTerakhir = payload
  },
  setLoadingProfilUsaha (state, payload) {
    state.loadingProfilUsaha = payload
  },
  setProfilUsaha (state, payload) {
    state.profilUsaha = payload
  },
  setLoadingProdukUsaha (state, payload) {
    state.loadingProdukUsaha = payload
  },
  setProdukUsaha (state, payload) {
    state.produkUsaha = payload
  },
  setLoadingSeriesOmset (state, payload) {
    state.loadingSeriesOmset = payload
  },
  setSeriesOmset (state, payload) {
    state.seriesOmset = payload
  },
  setLoadingSeriesAset (state, payload) {
    state.loadingSeriesAset = payload
  },
  setSeriesAset (state, payload) {
    state.seriesAset = payload
  },
  setLoadingSeriesTenagaKerja (state, payload) {
    state.loadingSeriesTenagaKerja = payload
  },
  setSeriesTenagaKerja (state, payload) {
    state.seriesTenagaKerja = payload
  },
  setLoadingKlasifikasi (state, payload) {
    state.loadingKlasifikasi = payload
  },
  setKlasifikasi (state, payload) {
    state.klasifikasi = payload
  },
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
