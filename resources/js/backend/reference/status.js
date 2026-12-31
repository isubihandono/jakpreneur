export function getStatusVariant(state) {
  //status kelompok sasaran
  if (state == 'ongoing') return 'success'
  if (state == 'suspended') return 'danger'
  if (state == 'canceled') return 'danger'
  if (state == 'done') return 'primary'

  //status peserta tahapan
  if (state == 'persiapan') return 'warning'
  if (state == 'terverifikasi') return 'info'
  if (state == 'tervalidasi') return 'success'

  if (state == 'verifikasi_diterima') return 'success'
  if (state == 'verifikasi_ditolak') return 'danger'

  if (state == 'validasi_diterima') return 'success'
  if (state == 'validasi_ditolak') return 'danger'

  //status ganti kelompok sasaran
  if (state == 'diajukan') return 'info'
  if (state == 'disetujui') return 'success'
  if (state == 'ditolak') return 'danger'

  return 'secondary'
}

export function getStatusLabel(state) {
  //status kelompok sasaran
  if (state == 'ongoing') return 'Sedang Berlangsung'
  if (state == 'suspended') return 'Ditunda'
  if (state == 'canceled') return 'Dibatalkan'
  if (state == 'done') return 'Selesai'

  //status peserta tahapan
  if (state == 'persiapan') return 'Dalam Proses'
  if (state == 'terverifikasi') return 'Sudah Diverifikasi Pendamping'
  if (state == 'tervalidasi') return 'Sudah Divalidasi Kasatpel'

  //status verifikasi
  if (state == 'belum') return 'Belum Ada'
  if (state == 'verifikasi_diterima') return 'Sudah OK'
  if (state == 'verifikasi_ditolak') return 'Belum OK'

  if (state == 'validasi_diterima') return 'Disetujui'
  if (state == 'validasi_ditolak') return 'Ditolak'

  //status ganti kelompok sasaran
  if (state == 'diajukan') return 'Pengajuan'
  if (state == 'disetujui') return 'Disetujui'
  if (state == 'ditolak') return 'Ditolak'

  return 'Dalam Proses'
}
