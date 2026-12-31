<?php

use Illuminate\Database\Seeder;

class JenisTanggalPelatihansTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        try {
            \DB::table('ref_jenis_tanggal_pelatihan')->insert(array(
                0 =>
                array(
                'id' => 1,
                'nama' => 'Tanggal Pemberkasan',
                'active' => 1,
                'created_at' => null,
                'updated_at' => null,
                ),
                1 =>
                array(
                'id' => 2,
                'nama' => 'Tanggal Verifikasi Berkas',
                'active' => 0,
                'created_at' => null,
                'updated_at' => null,
                ),
                2 =>
                array(
                'id' => 3,
                'nama' => 'Tanggal Verifikasi Pelatihan Pendamping',
                'active' => 0,
                'created_at' => null,
                'updated_at' => null,
                ),
                3 =>
                array(
                'id' => 4,
                'nama' => 'Tanggal Validasi Pelatihan Kasatpel',
                'active' => 0,
                'created_at' => null,
                'updated_at' => null,
                ),
                4 =>
                array(
                'id' => 5,
                'nama' => 'Tanggal Verifikasi Pendampingan Pendamping',
                'active' => 0,
                'created_at' => null,
                'updated_at' => null,
                ),
                5 =>
                array(
                'id' => 6,
                'nama' => 'Tanggal Validasi Pendampingan Kasatpel',
                'active' => 0,
                'created_at' => null,
                'updated_at' => null,
                ),
            ));
            } catch (\Exception $ex) {
        //;
            }

            $this->command->info('Jenis Tanggal Pelatihan data seeded');
    }
}
