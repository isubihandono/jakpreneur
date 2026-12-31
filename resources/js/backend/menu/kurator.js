export default (app) => {
  return [
    {
      name: 'Dashboard Kurasi',
      url: '/dashboard-profil-kurasi',
      icon: 'fe fe-arrow-up-circle',
      access: app.user.can('Dashboard Kurasi')
    },
    {
      name: 'Data Kurasi (Pra Sistem)',
        url: '/datakurasi/',
        icon: 'fe fe-bar-chart',
        access: true
    },
   
    {
      name: 'Kurasi Produk',
      url: '/kurasi',
      icon: 'fe fe-pocket',
      access: app.user.can('Kurasi Peserta')
    },
    {
      name: 'History Kurasi Produk',
      url: '/history-kurasi',
      icon: 'fe fe-pocket',
      access: app.user.can('Kurasi Peserta')
    },
    // {
    //   name: 'Kurasi Peserta Non Jakpre',
    //   url: '/pesertakurasinonjakpre', 
    //   icon: 'fe fe-pocket',
    //   access: true
    // },
    {
      divider: true,
      access: true
    },
    {
      name: 'Pengaturan Pengguna',
      icon: 'fe fe-users',
      access: app.user.can('Manage Peserta'),
      children: [{
        name: 'Peserta',
        url: '/peserta',
        access: app.user.can('Manage Peserta')
      }, 
    ]
    },
  ]
}
