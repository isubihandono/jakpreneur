import userLoggedIn from '../../libs/general-helper.js'

const canAccessPedoman = () => {
  if (userLoggedIn.is_super_admin) return true
  if (userLoggedIn.is_admin_skpd) return true
  if (userLoggedIn.is_pimpinan) return true
  if (userLoggedIn.is_pendamping) return true
  if (userLoggedIn.is_kasatpel) return true
  if (userLoggedIn.is_admin_umkm) return true
  if (userLoggedIn.is_admin_ptsp) return true
  if (userLoggedIn.is_admin_bank_dki) return true
  return false
}
const canAccessDocRecruitment = () => {
  if (userLoggedIn.is_super_admin) return true
  if (userLoggedIn.is_admin_skpd) return true
  if (userLoggedIn.is_pendamping) return true
  if (userLoggedIn.is_peserta) return true
  return false
}

export default [
  {
    path: '/pedoman/pergub_THN_2020.pdf',
    meta: {
      access: true
    },
    beforeEnter(to, from, next) {
      // location.href = '/pedoman/pergub_THN_2020.pdf'
      window.open(
        '/pedoman/pergub_THN_2020.pdf',
        '_blank' // <- This is what makes it open in a new window.
      )
    }
  },
  {
    path: '/pedoman/kasatpel.pdf',
    meta: {
      access: userLoggedIn.is_kasatpel
    },
    beforeEnter(to, from, next) {
      // location.href = '/pedoman/kasatpel.pdf'
      window.open(
        '/pedoman/kasatpel.pdf',
        '_blank' // <- This is what makes it open in a new window.
      )
    }
  },
  {
    path: '/pedoman/pendamping.pdf',
    meta: {
      access: userLoggedIn.is_pendamping
    },
    beforeEnter(to, from, next) {
      // location.href = '/pedoman/pendamping.pdf'
      window.open(
        '/pedoman/pendamping.pdf',
        '_blank' // <- This is what makes it open in a new window.
      )
    }
  },
  {
    path: '/pedoman/peserta.pdf',
    meta: {
      access: userLoggedIn.is_peserta
    },
    beforeEnter(to, from, next) {
      // location.href = '/pedoman/peserta.pdf'
      window.open(
        '/pedoman/peserta.pdf',
        '_blank' // <- This is what makes it open in a new window.
      )
    }
  },
  {
    path: '/pedoman/superadmin.pdf',
    meta: {
      access: userLoggedIn.is_super_admin
    },
    beforeEnter(to, from, next) {
      // location.href = '/pedoman/superadmin.pdf'
      window.open(
        '/pedoman/superadmin.pdf',
        '_blank' // <- This is what makes it open in a new window.
      )
    }
  },
  {
    path: '/pedoman/Buku_Manual_ePKT.pdf',
    beforeEnter(to, from, next) {
      // location.href = '/pedoman/admin_skpd.pdf'
      window.open(
        '/pedoman/Buku_Manual_ePKT.pdf',
        '_blank' // <- This is what makes it open in a new window.
      )
    }
  },
  {
    path: '/pedoman/paparan_pkt.pdf',
    meta: {
      access: canAccessPedoman()
    },
    beforeEnter(to, from, next) {
      // location.href = '/pedoman/paparan_aplikasi_pkt.pdf'
      window.open(
        '/pedoman/paparan_pkt.pdf',
        '_blank' // <- This is what makes it open in a new window.
      )
    }
  },
  {
    path: '/pedoman/indikatorkeberhasilan.pdf',
    meta: {
      access: canAccessPedoman()
    },
    beforeEnter(to, from, next) {
      // location.href = '/pedoman/paparan_aplikasi_pkt.pdf'
      window.open(
        '/pedoman/indikatorkeberhasilan.pdf',
        '_blank' // <- This is what makes it open in a new window.
      )
    }
  },
  {
    path: '/pedoman/rekrutmen/rekrutmen.pdf',
    meta: {
      access: canAccessPedoman()
    },
    beforeEnter(to, from, next) {
      // location.href = '/pedoman/paparan_aplikasi_pkt.pdf'
      window.open(
        '/pedoman/rekrutmen/rekrutmen.pdf',
        '_blank' // <- This is what makes it open in a new window.
      )
    }
  },
  {
    path: '/pedoman/rekrutmen/format_surat_lamaran_rekrutmen.docx',
    meta: {
      access: canAccessDocRecruitment()
    },
    beforeEnter(to, from, next) {
      // location.href = '/pedoman/paparan_aplikasi_pkt.pdf'
      window.open(
        '/pedoman/rekrutmen/format_surat_lamaran_rekrutmen.docx',
        '_blank' // <- This is what makes it open in a new window.
      )
    }
  },
  {
    path: '/pedoman/rekrutmen/surat-keterangan-pengalaman-kewirausahaan.doc',
    meta: {
      access: canAccessDocRecruitment()
    },
    beforeEnter(to, from, next) {
      // location.href = '/pedoman/paparan_aplikasi_pkt.pdf'
      window.open(
          '/pedoman/rekrutmen/surat-keterangan-pengalaman-kewirausahaan.doc',
          '_blank' // <- This is what makes it open in a new window.
      )
    }
  },
  {
    path: '/pedoman/rekrutmen/format_daftar_riwayat_hidup.docx',
    meta: {
      access: canAccessDocRecruitment()
    },
    beforeEnter(to, from, next) {
      // location.href = '/pedoman/paparan_aplikasi_pkt.pdf'
      window.open(
          '/pedoman/rekrutmen/format_daftar_riwayat_hidup.docx',
          '_blank' // <- This is what makes it open in a new window.
      )
    }
  },
  {
    path: '/pedoman/rekrutmen/qna_rekrutmen_pendamping.pdf',
    meta: {
      access: userLoggedIn.is_pendamping
    },
    beforeEnter(to, from, next) {
      // location.href = '/pedoman/paparan_aplikasi_pkt.pdf'
      window.open(
          '/pedoman/rekrutmen/qna_rekrutmen_pendamping.pdf',
          '_blank' // <- This is what makes it open in a new window.
      )
    }
  },
  {
    path: '/pedoman/buku_manual_modul_event.pdf',
    meta: {
      access: canAccessPedoman()
    },
    beforeEnter(to, from, next) {
      window.open(
        '/pedoman/buku_manual_modul_event.pdf',
        '_blank' // <- This is what makes it open in a new window.
      )
    }
  }
]
