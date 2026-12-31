const ListTransaction = () => import ('../views/qris/ListTransaction')
const UploadTransaction = () => import ('../views/qris/UploadTransaction')

export default [
    {
        path: 'qris',
        component: {
            render(c) {
                return c('router-view')
            }
        },
        meta: {
            label: 'QRIS'
        },
        children: [
            {
                path: '/',
                name: 'qris',
                component: ListTransaction,
                meta: {
                    label: 'List Transaksi'
                }
            },
            {
                path: '/qris/upload-trx',
                name: 'qris_upload_trx',
                component: UploadTransaction,
                meta: {
                    label: 'Upload Transaksi'
                }
            }
        ]
    }
]