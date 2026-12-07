<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Gallery;

class GallerySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data = [
            [
                'gambar' => 'asset/ella-olsson-mmnKI8kMxpc-unsplash.jpg'
            ],
            [
                'gambar' => 'asset/anh-nguyen-kcA-c3f_3FE-unsplash.jpg'
            ],
            [
                'gambar' => 'asset/anna-pelzer-IGfIGP5ONV0-unsplash.jpg'
            ],
            [
                'gambar' => 'asset/brooke-lark-1Rm9GLHV0UA-unsplash.jpg'
            ],
            [
                'gambar' => 'asset/brooke-lark-nBtmglfY0HU-unsplash.jpg'
            ],
            [
                'gambar' => 'asset/brooke-lark-oaz0raysASk-unsplash.jpg'
            ],
            [
                'gambar' => 'asset/eiliv-aceron-ZuIDLSz3XLg-unsplash.jpg'
            ],
            [
                'gambar' => 'asset/fathul-abrar-T-qI_MI2EMA-unsplash.jpg'
            ],
            [
                'gambar' => 'asset/jimmy-dean-Jvw3pxgeiZw-unsplash.jpg'
            ],
            [
                'gambar' => 'asset/luisa-brimble-HvXEbkcXjSk-unsplash.jpg'
            ],
            [
                'gambar' => 'asset/sebastian-coman-photography-eBmyH7oO5wY-unsplash.jpg'
            ],
            [
                'gambar' => 'asset/sanket-shah-SVA7TyHxojY-unsplash.jpg'
            ],
            [
                'gambar' => 'asset/monika-grabkowska-P1aohbiT-EY-unsplash.jpg'
            ],
        ];

        foreach ($data as $item) {
            Gallery::create($item);
        }
    }
}
