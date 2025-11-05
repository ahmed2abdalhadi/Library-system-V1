
<!DOCTYPE html>
<html>
  <head>
    @include('admin.css')
    <style>


.div_center{
    text-align: center;
    margin: auto;
}

.title_deg{

    font-size: 30px;
    padding: 30px;
    font-weight: bold;
    color: white;

}


.center{
    margin:auto;
    width: 50%;
    text-align: center;
    margin-top: 50px;
    border: 1px solid white;

}
  label{
    display: inline-block;
    width: 200px;
  }
.div_pad{
    padding:1px;
}



    </style>
  </head>
  <body>
 @include('admin.header')

<div class="d-flex align-items-stretch">
      <!-- Sidebar Navigation-->
@include('admin.sidebar')
<!-- Sidebar Navigation end-->

    <div class="page-content">
        <div class="page-header">
          <div class="container-fluid">
            <div class="div_center">
                 </div class="center">
                   <h2 class="title_deg">EDIT BOOK</h2>
                    {{-- لاظهار الاشارة مع  زر الاغلاق --}}
                <div>
                    @if (session()->has('message'))
                <div class="alert alert-success">
                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">X</button>
                {{ session()->get('message') }}
                </div>
                @endif

            <form action="{{ url('update_book',$data->id)}} " method="POST"  enctype="multipart/form-data">
                {{-- ,$data->id --}}

                @csrf
                <div class="div_pad">
         <label> title</label>
          <input type="text" name="title" value="{{ $data->title }}"  placeholder="title" >
            </div>

            <div class="div_pad">
         <label> auther_name</label>
          <input type="text" name="auther_name" value="{{ $data->auther_name }}"  placeholder="auther_name" >
            </div>
                <div class="div_pad">

         <label> price</label>
          <input type="text" name="price"  value="{{ $data->price }}" placeholder="price" >
            </div>


                <div class="div_pad">

         <label> quantity</label>
          <input type="text" name="quantity" value="{{ $data->quantity }}"  placeholder="quantity" >
            </div>











                <div class="div_pad">
         <label> Current book_img</label>
       <img src="{{ asset('bookimg/'.$data->book_img) }}" style="width:80px; margin: auto;" alt="">

         {{-- <img src="bookimg/{{ $data->book_img }}"  style="width:80px; margin: auto;" alt=""> --}}
            </div>

              <div class="div_pad">
         <label> Change book_img</label>
          <input type="file" name="book_img" >
            </div>

{{-- ----------------- --}}

             <div class="div_pad">
         <label> Current auther_img</label>
         {{-- <img src="auther_bookimg/{{ $data->auther_img }}" width="150" alt=""> --}}
         <img src="{{ asset('auther_bookimg/'.$data->auther_img) }}" width="150" alt="">
 </div>


              <div class="div_pad">
         <label> Change auther_img</label>
          <input type="file" name="auther_img"  >
 </div>






          <div class="div_pad">
         <label> description</label>
          {{-- <input type="text" name="description"  placeholder="description" > --}}
         <textarea name="description" id="description">{{ $data->description }}</textarea>
            </div>



          <div class="div_pad">
         <label> Category</label>

         <select name="category_id" id="category_id" required>

       <option value="{{$data->category_id}}">{{ $data->category->cat_title }}</option>
           @foreach ($categories as $category)

              <option value="{{ $category->id }}">{{ $category->cat_title }}</option>
           @endforeach
           </select>
            </div>











          <input type="submit"  class="btn btn-warning"  value="update BOOK" >
        </form>










</div>


             </div>
              </div>
            </div>


@include('admin.footer')



  </body>
</html>
