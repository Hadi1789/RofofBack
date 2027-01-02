<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Book;
use App\Models\Category;
use App\Http\Requests\BookRequest;
use App\Models\OrderItem;

class BookController extends Controller
{
    public function index(Request $request){
    $books=Book::query()->when($request->query('title'),function($query,$title){
        $query->where('title', 'like', "%{$title}%");
    })->when($request->query('category'),function($query,$category_id){
        $query->where('category_id', $category_id);
    })->with('category')->get();

    $categories=Category::all();
        return view('Books',["books"=>$books,"categories"=>$categories]);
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

    public function edit_copies($id){
        $book=Book::findOrFail($id);
        if($book==null){
            abort(404);
        }
        return view('EditBookCopies',['book'=>$book]);
    }

    public function update_copies(Request $request,$id){
        $new_number=$request->validate([
            "new_copies"=>"required|integer|min:1"
        ]);
         $book=Book::findOrFail($id);
        if($book==null){
            abort(404);
        }
        $book->update(['total_copies'=>($new_number['new_copies']+$book['total_copies']),"availabel_copies"=>($new_number['new_copies']+$book['availabel_copies'])]);
        return redirect('/dashboard/books/'.$id);
    }

    //التقرير لعدد الكتب المستعارة 
    public function reportNumBook(){
        $borrowedBookNum=OrderItem::WhereHas('order',function($query){
            $query->whereIn('order_status',['تم الإرسال','تم الاستلام']);
        })->count();

        return view('BooksReport',['borrowedBookNum'=>$borrowedBookNum]);
    }
}
