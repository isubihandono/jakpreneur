import download from './download'

export default (app) => {
    return [{
            name: 'Dashboard',
            url: '/dashboard',
            icon: 'fe fe-trending-up',
            access: true
        },
        {
            name: 'My Profile',
            url: '/my-profile',
            icon: 'fe fe-user',
            access: true
        },
        // { divider: true, access: true },
        // {
        //   name: 'Pengaturan Pengguna',
        //   icon: 'fe fe-users',
        //   access: app.user.can('Manage User'),
        //   children: [
        //     {
        //       name: 'User',
        //       url: '/users',
        //       // icon: 'fe fe-users',
        //       access: app.user.can('Manage User')
        //     },
        //     {
        //       name: 'Role',
        //       url: '/roles',
        //       // icon: 'fe fe-shield',
        //       access: app.user.can('Manage User')
        //     }
        //   ]
        // },
        // { divider: true, access: true },
        // ...download
    ]
}