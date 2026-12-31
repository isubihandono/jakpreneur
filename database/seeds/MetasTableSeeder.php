<?php

use App\Models\Meta;
use Illuminate\Database\Seeder;

class MetasTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @throws \InvalidArgumentException
     * @throws \Illuminate\Database\Eloquent\MassAssignmentException
     */
    public function run()
    {
        /** @var Meta $meta */
        $meta = factory(Meta::class)->make();
        $meta->route = 'index';
        $meta->save();

        $meta = factory(Meta::class)->make();
        $meta->route = 'berita';
        $meta->save();

        $meta = factory(Meta::class)->make();
        $meta->route = 'faq';
        $meta->save();

        $meta = factory(Meta::class)->make();
        $meta->route = 'login';
        $meta->save();
    }
}
