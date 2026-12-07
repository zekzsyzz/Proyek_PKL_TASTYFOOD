<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\News;

class NewsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data = [
            [
                'judul' => 'Apa saja makanan khas nusantara', 
                'deskripsi' => 'Lorem ipsum dolor sit amet consectetur adipisicing elit. Unde placeat molestiae, nobis repudiandae quos facere ut sunt tempore dignissimos, voluptatem, quaerat minus alias quam harum voluptates natus fugit voluptatum numquam.',
                'gambar' => 'asset/eiliv-aceron-ZuIDLSz3XLg-unsplash.jpg',
                'slug' => 'apa-saja-makanan-khas-nusantara',
            ],
            [
                'judul' => 'LOREM IPSUM', 
                'deskripsi' => 'Lorem ipsum dolor sit amet consectetur adipisicing elit. Unde placeat molestiae, nobis repudiandae quos facere ut sunt tempore dignissimos, voluptatem, quaerat minus alias quam harum voluptates natus fugit voluptatum numquam.',
                'gambar' => 'asset/sanket-shah-SVA7TyHxojY-unsplash.jpg',
                'slug' => 'lorem-ipsum',
            ],
            [
                'judul' => 'LOREM IPSUM', 
                'deskripsi' => 'Lorem ipsum dolor sit amet consectetur adipisicing elit. Unde placeat molestiae, nobis repudiandae quos facere ut sunt tempore dignissimos, voluptatem, quaerat minus alias quam harum voluptates natus fugit voluptatum numquam.',
                'gambar' => 'asset/sebastian-coman-photography-eBmyH7oO5wY-unsplash.jpg',
                'slug' => 'lorem-ipsum',
            ],
            [
                'judul' => 'LOREM IPSUM', 
                'deskripsi' => 'Lorem ipsum dolor sit amet consectetur adipisicing elit. Unde placeat molestiae, nobis repudiandae quos facere ut sunt tempore dignissimos, voluptatem, quaerat minus alias quam harum voluptates natus fugit voluptatum numquam.',
                'gambar' => 'asset/jimmy-dean-Jvw3pxgeiZw-unsplash.jpg',
                'slug' => 'lorem-ipsum',
            ],
            [
                'judul' => 'LOREM IPSUM', 
                'deskripsi' => 'Lorem ipsum dolor sit amet consectetur adipisicing elit. Unde placeat molestiae, nobis repudiandae quos facere ut sunt tempore dignissimos, voluptatem, quaerat minus alias quam harum voluptates natus fugit voluptatum numquam.',
                'gambar' => 'asset/luisa-brimble-HvXEbkcXjSk-unsplash.jpg',
                'slug' => 'lorem-ipsum',
            ],
            [
                'judul' => 'LOREM IPSUM', 
                'deskripsi' => 'Lorem ipsum dolor sit amet consectetur adipisicing elit. Unde placeat molestiae, nobis repudiandae quos facere ut sunt tempore dignissimos, voluptatem, quaerat minus alias quam harum voluptates natus fugit voluptatum numquam.',
                'gambar' => 'asset/sanket-shah-SVA7TyHxojY-unsplash.jpg',
                'slug' => 'lorem-ipsum',
            ],
            [
                'judul' => 'LOREM IPSUM', 
                'deskripsi' => 'Lorem ipsum dolor sit amet consectetur adipisicing elit. Unde placeat molestiae, nobis repudiandae quos facere ut sunt tempore dignissimos, voluptatem, quaerat minus alias quam harum voluptates natus fugit voluptatum numquam.',
                'gambar' => 'asset/sebastian-coman-photography-eBmyH7oO5wY-unsplash.jpg',
                'slug' => 'lorem-ipsum',
            ],
            [
                'judul' => 'LOREM IPSUM', 
                'deskripsi' => 'Lorem ipsum dolor sit amet consectetur adipisicing elit. Unde placeat molestiae, nobis repudiandae quos facere ut sunt tempore dignissimos, voluptatem, quaerat minus alias quam harum voluptates natus fugit voluptatum numquam.',
                'gambar' => 'asset/jimmy-dean-Jvw3pxgeiZw-unsplash.jpg',
                'slug' => 'lorem-ipsum',
            ],
            [
                'judul' => 'LOREM IPSUM', 
                'deskripsi' => 'Lorem ipsum dolor sit amet consectetur adipisicing elit. Unde placeat molestiae, nobis repudiandae quos facere ut sunt tempore dignissimos, voluptatem, quaerat minus alias quam harum voluptates natus fugit voluptatum numquam.',
                'gambar' => 'asset/luisa-brimble-HvXEbkcXjSk-unsplash.jpg',
                'slug' => 'lorem-ipsum',
            ],
        ];

        foreach ($data as $item) {
            News::create($item);
        }
    }
}
