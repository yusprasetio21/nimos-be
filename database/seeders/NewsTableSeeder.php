<?php

namespace Database\Seeders;

use App\Domains\Management\Models\News\News;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Seeder;

class NewsTableSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Seeding news tables');
        Model::unguard();

        $texts = [
            // Station
            [
                'title' => 'Metadata Standar',
                'news' => 'Sebagai program besar WMO WIGOS menyatukan global observasi kedalam satu wadah besar dimana setiap negara harus mempunyai satu metadata yang standar.',
            ],
            [
                'title' => 'Ujicoba Aplikasi NIOS di UPT',
                'news' => 'Sebagai implementasi pada lingkup Nasional, NIOS akan di ujicoba pada 3 UPT yaitu stamet Sampit, Stamet Binaka dan Stamet Sumbawa besar, ujicoba akan dilakukan pada 20-30 Nopember 2017.',
            ],
            [
                'title' => 'Guide to the Global Observing System',
                'news' => 'Panduan global observing system.',
            ],
        ];

        $collection = collect($texts);

        $collection->each(function ($items) {
            News::create([
                'title' => $items['title'],
                'news' => $items['news'],
                'is_active' => true,
                'created_by' => 2,
                'updated_by' => 2,
            ]);
        });
    }
}
