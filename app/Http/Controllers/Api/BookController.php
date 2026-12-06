<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Book;
use App\Http\Requests\BookRequest;

class BookController extends Controller
{
    public function store(BookRequest $request){
        $book_Data=$request->validated();

        $book_Data['availabel_copies']=$book_Data['total_copies'];

        $book=Book::create($book_Data);

        return response()->json($book, 200);


        }
}
