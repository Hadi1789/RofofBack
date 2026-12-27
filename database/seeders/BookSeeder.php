<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Http\File;
use Illuminate\Support\Facades\Storage;
use App\Models\Book;
use App\Models\Category;

class BookSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        $book1 = database_path('seeders/images/book-1.png');
        $book2 = database_path('seeders/images/book-2.png');
        $book3 = database_path('seeders/images/book-3.png');
        $book4 = database_path('seeders/images/book-4.png');
        $book5 = database_path('seeders/images/book-5.png');


        $books=[
            [
                "title"=>"برمجة 1",
                "author"=>"عبد الله حمزة",
                "price"=>200,
                "total_copies"=>10,
                "availabel_copies"=>10,
                "description"=>"كتاب يتحدث عن أساسيات البرمجة بلغة بايثون",
                "image_path"=>Storage::disk('public')->putFile('images', new File($book1)),
                "category_id"=>Category::firstOrCreate(['name'=>"تقنية"])->id,
            ],
            [
                "title"=>"برمجة كائنية",
                "author"=>"عبد الله حمزة",
                "price"=>250,
                "total_copies"=>12,
                "availabel_copies"=>15,
                "description"=>"كتاب يتحدث عن أساسيات البرمجة كانية التوجه بلغة بايثون",
                "image_path"=>Storage::disk('public')->putFile('images', new File($book2)),
                "category_id"=>Category::firstOrCreate(['name'=>"تقنية"])->id,
            ],
            [
                "title"=>"المقدمة",
                "author"=>"ابن خلدون",
                "price"=>400,
                "total_copies"=>3,
                "availabel_copies"=>3,
                "description"=>"",
                "image_path"=>Storage::disk('public')->putFile('images', new File($book3)),
                "category_id"=>Category::firstOrCreate(['name'=>"تاريخ"])->id,
            ],
            [
                "title"=>"البؤساء",
                "author"=>"فيكتور هوغو",
                "price"=>500,
                "total_copies"=>7,
                "availabel_copies"=>7,
                "description"=>"كتاب يتحدث عن أساسيات البرمجة بلغة بايثون",
                "image_path"=>Storage::disk('public')->putFile('images', new File($book4)),
                "category_id"=>Category::firstOrCreate(['name'=>"رواية"])->id,
            ],
            [
                "title"=>"معجم البلدان",
                "author"=>"ياقوت الحموي",
                "price"=>200,
                "total_copies"=>10,
                "availabel_copies"=>10,
                "description"=>"كتاب يتحدث عن أساسيات البرمجة بلغة بايثون",
                "image_path"=>Storage::disk('public')->putFile('images', new File($book5)),
                "category_id"=>Category::firstOrCreate(['name'=>"تقنية"])->id,
            ]
        ];

        Book::insert($books);
    }
}
