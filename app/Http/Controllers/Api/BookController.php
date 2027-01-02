<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Book;
use App\Models\Category;
use App\Http\Requests\BookRequest;

class BookController extends Controller
{
    public function store(BookRequest $request){
        $book_Data=$request->validated();

        $book_Data['availabel_copies']=$book_Data['total_copies'];

        $book_Data["category_id"]=Category::firstOrCreate(['name'=>$book_Data['category']])->id;
        $book=Book::create($book_Data);

        return response()->json($book, 200);


        }

        public function search(Request $request){
            
            $books=Book::query()->when($request->query('title'),function($query,$title){
                $query->where('title', 'like', "%{$title}%");
            })->when($request->query('category'),function($query,$category_id){
                $query->where('category_id', $category_id);
            })->with('category')->get();

            $categories=Category::all();

            $result=[
                'books'=>$books,
                'categories'=>$categories
                ];

            return response()->json($result, 200);
        }

        public function showInfo($id){
            $info=Book::with('category')->findOrFail($id);

            return response()->json($info, 200);
        }
}
