<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Book;
use App\Models\Category;
use App\Http\Requests\BookRequest;

class BookController extends Controller
{
    public function index(){
        $books=Book::with('Category')->get();
        return view('Books',["books"=>$books]);
    }

    public function create(){
        return view('createBook');
    }

    public function store(BookRequest $request){
        $book_data=$request->validated();

        $image_path=$request->file('image')->store('images','public');
        unset($book_data['image']);
        $book_data['image_path']=$image_path;
        $book_data['availabel_copies']=$book_data['total_copies'];

        $book_data["category_id"]=Category::firstOrCreate(['name'=>$book_data['category']])->id;
         unset($book_data['category']);
        Book::create($book_data);
        return redirect('/dashboard/books');

    }

    public function show($id){

        $book =Book::find($id);

        return view('Book',['book'=>$book]);
    }
}
