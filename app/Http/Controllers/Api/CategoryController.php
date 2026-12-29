<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    //return array of categories contain book
    public function showAvailabelBookCategory(){
        $categories=Category::whereHas('books', function($query){
            $query->where('availabel_copies' , '>' , 0);
        })->with('books', function($query){
            $query->where('availabel_copies' , '>' , 0);
        })->get();
        return response()->json($categories ,200);
    }

    
    //return book contain categories
    /*
    public function showAvailabelBookCategory(){
        $books = Book::with('category')->where('availabel_copies', '>', 0)->get();
        return response()->json($books ,200);
    }
    */


    //return categories only
    /*
    public function showAvailabelBookCategory(){
        $categories_data=[];
        $book=Book::where('availabel_copies' , '>' , 0)->get();
        for($i=0; $i<$book->count(); $i++){
            $categories_data[]=$book[$i]->category->name;
        }
        $categories=array_values(array_unique($categories_data));
        return response()->json($categories ,200);
    }
    */
}
