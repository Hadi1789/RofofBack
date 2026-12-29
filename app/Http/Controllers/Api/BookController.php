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
            $book=Book::where('title', '=', $request->query("title"))->get();
            $category=Category::with('books')->where('name', '=', $request->query("name"))->get();
            $result=[
                'books'=>$book,
                'categories'=>$category
                ];

            return response()->json($result, 200);
        }

        public function showInfo(Request $request,$id){
            $info=Book::with('category')->findOrFail($id);

            return response()->json($info, 200);
        }
}
