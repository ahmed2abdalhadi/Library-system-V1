<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\User;
use App\Models\Borrow;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    //
    public function index(){


  if(Auth::id()){

    $user_type = Auth()->user()->usertype;

    if($user_type =='admin'){


    $user =User::all()->count();
    $book =Book::all()->count();
    $borrow = Borrow::where('status','approved')->count();
    $returned = Borrow::where('status','returned')->count();


        return view ('admin.index',compact('user','book','borrow','returned'));

    }

    else if($user_type =='user'){
           $data = Book::all();

        return view ('home.index',compact('data'));
    }

}

else{
    return redirect()->back();
}






    }


    public function category_page(){

// عشان اعبي الجدول
$data = Category::all();
   return view('admin.category',compact('data'));




    }



                //    category
    public function add_category(Request $request){
   $data =new Category;
   $data->cat_title =$request->category;
   $data->save();
    return redirect()->back()->with('message','Category Added Successfully');
    }


    public function cat_delete( $id){
    // public function cat_delete(Request $request){

//
// عشان اعبي الجدول
       $data = Category::find($id);
        $data->delete();
    return redirect()->back()->with('message','Category Deleted Successfully');



    }



        public function edit_category($id){
        $data =Category::find($id);

       return view('admin.edit_category',compact('data')) ;

    }



    public function update_category(Request $request, $id){
 $data =Category::find($id);
   $data->cat_title =$request->category;
   $data->save();
    return redirect('category_page')->with('message','Category Updated Successfully');



}



//    BOOK




     public function add_book(){
     $data = Category::all();

   return view('admin.add_book',compact('data'));
}


    public function store_book(Request $request){
   $data =new Book;
   $data->title =$request->title;
   $data->auther_name =$request->auther_name;
   $data->price =$request->price;
   $data->description =$request->description;
   $data->quantity =$request->quantity;

   $book_img =$request->book_img;
   $auther_img =$request->auther_img;
   $data->category_id =$request->category_id;

if($book_img){
  $book_image_name = time().'.'.$book_img->getClientOriginalExtension();
  $request->book_img->move('bookimg',$book_image_name);
  $data->book_img =$book_image_name;

}

if($auther_img){
  $book_image_name = time().'.'.$book_img->getClientOriginalExtension();
  $request->auther_img->move('auther_bookimg',$book_image_name);
  $data->auther_img =$book_image_name;

}

   $data->save();
    return redirect()->back()->with('message','book Added Successfully');
    }


     public function show_book(){
     $data = Book::all();

   return view('admin.show_book',compact('data'));
}










    public function delete_book( $id){
       $data = Book::find($id);
        $data->delete();
    return redirect()->back()->with('message','BOOK Deleted Successfully');



    }



        public function edit_book($id){
        // $data =Book::find($id);
     $data = Book::with('category')->find($id);
    $categories = Category::all();

       return view('admin.edit_book',compact('data','categories')) ;

    }



    public function update_book(Request $request, $id){
 $data =Book::find($id);
    $data->title =$request->title;
   $data->auther_name =$request->auther_name;
   $data->price =$request->price;
   $data->description =$request->description;
   $data->quantity =$request->quantity;

   $book_img =$request->book_img;
   $auther_img =$request->auther_img;
   $data->category_id =$request->category_id;

if($book_img){
  $book_image_name = time().'.'.$book_img->getClientOriginalExtension();
  $request->book_img->move('bookimg',$book_image_name);
  $data->book_img =$book_image_name;

}

if($auther_img){
  $book_image_name = time().'.'.$book_img->getClientOriginalExtension();
  $request->auther_img->move('auther_bookimg',$book_image_name);
  $data->auther_img =$book_image_name;

}


   $data->save();
    return redirect('show_book')->with('message','BOOK Updated Successfully');



}


// -----------------------------------------------
//   --------------Borrow -----------------





public function borrow_request(){
    $data = Borrow::all();

    return view('admin.borrow_request',compact('data')) ;

}


        // Action Book

//  الموافقة على طلب استعارة كتاب وتحديث حالة الطلب، وتقليل عدد النسخ المتوفرة من الكتاب بمقدار نسخة واحدة.


        public function approved_book($id){
            $data =Borrow::find($id);
            $status =$data->status;
            if($status == 'approved'){

                return redirect()->back();
            }

            else{

            $data->status ='approved';
            // $status =$data->status;
            $data->save();

            $bookid = $data ->book_id;

            $book =Book::find($bookid);
            $book_qty = $book->quantity - '1';
            $book->quantity =$book_qty;
            $book->save();
            return redirect()->back();




            }

    }







        public function returned_book($id){
           $data =Borrow::find($id);
            $status =$data->status;
            if($status == 'returned'){

                return redirect()->back();
            }

            else{

            $data->status ='returned';
            // $status =$data->status;
            $data->save();

            $bookid = $data ->book_id;

            $book =Book::find($bookid);
            $book_qty = $book->quantity + '1';
            $book->quantity =$book_qty;
            $book->save();
            return redirect()->back();




            }
    }
        public function rejected_book($id){
            $data =Borrow::find($id);
            $data->status ='rejected';
             $data->save();
             return redirect()->back();




            }















}