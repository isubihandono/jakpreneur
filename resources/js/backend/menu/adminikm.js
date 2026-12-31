import download from './download'

export default app => {
  return [
    {
        name: 'Verifikasi Sertifikasi',
        url: '/desain-makanan-verifikasi',
        icon: 'fe fe-box',
        access: true
    },
    { divider: true, access: true }
  ]
}
