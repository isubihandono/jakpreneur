export default (app) => {
  return [
    {
      name: 'Dashboard',
      url: '/welcome',
      icon: 'fe fe-trending-up',
      access: true
    },
    {
      name: 'Tracking Status',
      url: '/tracking-status',
      icon: 'fe fe-hash',
      access: true
    },
    { divider: true, access: true },
    {
      name: 'Pengaturan Pengguna',
      icon: 'fe fe-users',
      // access: app.user.can('Manage Peserta'),
      access: true,
      children: [
        {
          name: 'Peserta Belum Punya Izin',
          url: '/peserta-izin-ptsp',
          // access: app.user.can('Manage Peserta')
          access: true,
        },
      ]
    },
  ]
}
