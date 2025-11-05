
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
                   <h2 class="title_deg">ADD BOOK</h2>
                    {{-- لاظهار الاشارة مع  زر الاغلاق --}}
                <div>
                    @if (session()->has('message'))
                <div class="alert alert-success">
                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">X</button>
                {{ session()->get('message') }}
                </div>
                @endif

            <form action="{{ url('store_book')}} " method="POST"  enctype="multipart/form-data">
                {{-- ,$data->id --}}

                @csrf
                <div class="div_pad">
         <label> title</label>
          <input type="text" name="title"  placeholder="title" >
            </div>

            <div class="div_pad">
         <label> auther_name</label>
          <input type="text" name="auther_name"  placeholder="auther_name" >
            </div>
                <div class="div_pad">

         <label> price</label>
          <input type="text" name="price"  placeholder="price" >
            </div>


                <div class="div_pad">

         <label> quantity</label>
          <input type="text" name="quantity"  placeholder="quantity" >
            </div>
                <div class="div_pad">

         <label> book_img</label>
          <input type="file" name="book_img"  placeholder="book_img" >
            </div>

         <label> auther_img</label>
          <input type="file" name="auther_img"  placeholder="auther_img" >

          <div class="div_pad">
         <label> description</label>
          {{-- <input type="text" name="description"  placeholder="description" > --}}
         <textarea name="description" id="description"></textarea>
            </div>

          <div class="div_pad">
         <label> Category</label>
         <select name="category_id" id="category_id" required>
       <option value="">Select Category</option>
       @foreach ( $data as $data )
              <option value="{{ $data->id }}">{{ $data->cat_title }}</option>
       @endforeach
         </select>
            </div>


          <input type="submit"  class="btn btn-warning"  value="Add BOOK" >
        </form>










</div>


             </div>
              </div>
            </div>


@include('admin.footer')



  </body>
</html>
