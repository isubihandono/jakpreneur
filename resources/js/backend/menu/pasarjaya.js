export default (app) => {
  return [
    {
      name: 'Dashboard',
      url: '/welcome',
      icon: 'fe fe-trending-up',
      access: true
    },
    // {
    //   name: 'Tracking Status',
    //   url: '/tracking-status',
    //   icon: 'fe fe-hash',
    //   access: true
    // },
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
      ]
    },
  ]
}
