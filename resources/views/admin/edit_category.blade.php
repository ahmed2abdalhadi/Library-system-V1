
<!DOCTYPE html>
<html>
  <head>
    @include('admin.css')
    <style>


.div_center{
    text-align: center;
    margin: auto;
}

.cat_label{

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

th{
    background-color:skyblue;
    padding: 10px;

}
tr{
    border: 1px solid white;
    padding: 10px;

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

      {{-- لاظهار الاشارة مع  زر الاغلاق --}}
<div>
    @if (session()->has('message'))
<div class="alert alert-success">
  <button type="button" class="close" data-dismiss="alert" aria-hidden="true">X</button>
  {{ session()->get('message') }}
</div>
@endif
</div>


 <h2 class="cat_label">Edit Category</h2>

            <form action="{{ url('update_category',$data->id)}} " method="POST"  enctype="multipart/form-data">
                {{-- ,$data->id --}}
                @csrf
                <span style="padding-right : 15px">
         <label> Category Name</label>
          <input type="text" name="category" value="{{ $data->cat_title }}" placeholder="category" required>
          </span>
          <input type="submit"  class="btn btn-primary"  value="Update Category" >
        </form>
























</div>










             </div>
              </div>
            </div>


@include('admin.footer')
  </body>
</html>
