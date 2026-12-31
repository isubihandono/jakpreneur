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
            name: 'Peserta Non DKI',
            url: '/peserta-non-dki',
            access: app.user.can('Manage Peserta')
          },
        ]
      },
      { divider: true, access: true },
      {
        name: 'User Manual',
        icon: 'fe fe-download',
        access: true,
        children: [
          {
            name: 'Pergub PKT',
            url: '/pedoman/pergub_102_2018.pdf',
            access: true
          },
          {
            name: 'Paparan Aplikasi PKT',
            url: '/pedoman/paparan_pkt.pdf',
            access: true
          }
        ]
      }
    ]
}
