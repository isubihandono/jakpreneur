export default (app) => {
  return [
    {
      name: 'Dashboard',
      url: '/welcome',
      icon: 'fe fe-trending-up',
      access: true
    },
    
    

    

    { divider: true, access: true },
    {
      name: 'Pengaturan Pengguna',
      icon: 'fe fe-users',
      access: app.user.can('Manage Peserta'),
      children: [
        {
          name: 'Peserta',
          url: '/peserta',
          access: app.user.can('Manage Peserta')
        },
         
    {
      name: 'Dashboard Pusdiklat',
      url: '/peserta-pusdiklat',
      icon: 'fe fe-hash',
      access: app.user.can('Manage Peserta')
    },
      ]
    },
  ]
}
