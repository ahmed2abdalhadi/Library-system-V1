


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


 <h2 class="cat_label">Show Book</h2>

     <div class="table">
        <table class="center">
            <tr>
                <th>title </th>
                <th>auther_name </th>
                <th> price</th>
                <th>description </th>
                <th>quantity </th>
                <th>book_img </th>
                <th>auther_img </th>
                <th>category_id </th>


                <th>Action</th>
            </tr>

            @foreach ($data as $data )
            <tr>
                <td>{{ $data->title }}</td>
                <td>{{ $data->auther_name }}</td>
                <td>{{ $data->price }}</td>
                <td>{{ $data->description }}</td>
                <td>{{ $data->quantity }} </td>
                <td><img src="bookimg/{{ $data->book_img }}" width="150" alt=""></td>

                {{-- <td>{{ $data->book_img }}</td> --}}
                <td><img src="auther_bookimg/{{ $data->auther_img }}" width="150" alt=""></td>

                {{-- <td>{{ $data->auther_img }}</td> --}}

                {{-- <td>{{ $data->category_id }}</td> --}}
                <td>{{ $data->category->cat_title }}</td>




                <td>
                    <a  href="{{ url('edit_book',$data->id) }}" class="btn btn-info">Edit</a>
                    <a onclick="confirmation(event)" href="{{ url('delete_book',$data->id) }}" class="btn btn-danger">Delete</a>
                </td>

            </tr>
            @endforeach



        </table>



     </div>

</div>










             </div>
              </div>
            </div>


@include('admin.footer')
  </body>
</html>
