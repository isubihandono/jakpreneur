import Vue from 'vue'
import Vuex from 'vuex'

// import { createActions } from './actions'
// import mutations from './mutations'

import app from './modules/app'
import auth from './modules/auth'
import peserta from './modules/peserta'
import pesertaPelatihan from './modules/pesertapelatihan'
import account from './modules/account'
import pendampingan from './modules/pendampingan'
import pendampinganpeserta from './modules/pendampinganpeserta'
import pesertapendampingan from './modules/pesertapendampingan'
import pesertaperizinan from './modules/pesertaperizinan'
import pesertapemasaran from './modules/pesertapemasaran'
import pesertalaporankeuangan from './modules/pesertalaporankeuangan'
import laporankeuanganrekomendasi from './modules/laporankeuanganrekomendasi'
import pesertakurasi from './modules/pesertakurasi'
import laporankeuangan from './modules/laporankeuangan'
import pelatihanapbd from './modules/pelatihanapbd'
import pesertapelatihanapbd from './modules/pesertapelatihanapbd'
import pelatihankolaborasi from './modules/pelatihankolaborasi'
import pesertapelatihankolaborasi from './modules/pesertapelatihankolaborasi'
import pemasaran from './modules/pemasaran'
import pemasaranpeserta from './modules/pemasaranpeserta'
import pemodalan from './modules/pemodalan'
import pesertaselector from './modules/pesertaselector'
import pendampinganrequest from './modules/pendampinganrequest'
import pendampinganrekomendasi from './modules/pendampinganrekomendasi'
import pendampinganresponse from './modules/pendampinganresponse'
import pendampinganjenis from './modules/pendampinganjenis'
import dashboard from './modules/dashboard'
import pemodalanIntegrasi from './modules/pemodalanIntegrasi'
import pesertaqris from './modules/pesertaqris'
import pesertapelatihanwuib from './modules/pesertapelatihanwuib'

Vue.use(Vuex)

export function createStore(route) {
  // const actions = createActions(route)

  return new Vuex.Store({
    // state: {
    //   counters: {
    //     newPostsCount: 0,
    //     pendingPostsCount: 0,
    //     publishedPostsCount: 0,
    //     activeUsersCount: 0,
    //   },
    //   avatar: null
    // },
    // actions,
    // mutations,
    modules: {
      auth,
      app,
      peserta,
      pesertaPelatihan,
      account,
      pendampingan,
      pendampinganpeserta,
      pesertapendampingan,
      pesertaperizinan,
      pesertapemasaran,
      laporankeuangan,
      pesertalaporankeuangan,
      pelatihanapbd,
      pesertapelatihanapbd,
      pelatihankolaborasi,
      pesertapelatihankolaborasi,
      pemasaran,
      pemasaranpeserta,
      pemodalan,
      pesertaselector,
      pendampinganrequest,
      pendampinganrekomendasi,
      pendampinganresponse,
      pendampinganjenis,
      dashboard,
      pemodalanIntegrasi,
      pesertaqris,
      pesertakurasi,
      pesertapelatihanwuib
    }
  })
}
