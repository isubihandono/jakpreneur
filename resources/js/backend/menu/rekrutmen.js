// import download from './download'

export default (app) => {
  return [
    { divider: true, access: true },
    {
      name: 'Pengumuman Seleksi',
      url: '/rekrutmen-seleksi/list-buka',
      icon: 'fe fe-mic',
      access: true
    },
    {
      name: 'Seleksi Saya Ikuti',
      url: '/rekrutmen-seleksi/list-saya',
      icon: 'fe fe-user-check',
      access: true
    },
    {
      name: 'Dokumen Saya',
      url: '/peserta-dokumen',
      icon: 'fe fe-folder',
      access: app.user.is_peserta && app.user.can('Upload Dokumen Sendiri')
    },
    {
      name: 'Dokumen Saya',
      url: '/pendamping-dokumen',
      icon: 'fe fe-folder',
      access: app.user.is_pendamping && app.user.can('Upload Dokumen Sendiri')
    },
   { divider: true, access: true },
    {
      name: 'Format Surat',
      icon: 'fe fe-download',
      access: true,
      children: [
        {
          name: 'Surat Lamaran',
          url: '/pedoman/rekrutmen/format_surat_lamaran_rekrutmen.docx',
          // icon: 'fe fe-download',
          access: true
        },
        {
          name: 'Surat Keterangan',
          url: '/pedoman/rekrutmen/surat-keterangan-pengalaman-kewirausahaan.doc',
          // icon: 'fe fe-download',
          access: true
        },
        {
          name: 'Daftar Riwayat Hidup',
          url: '/pedoman/rekrutmen/format_daftar_riwayat_hidup.docx',
          // icon: 'fe fe-download',
          access: true
        },
      ]
    },
  ]
}
