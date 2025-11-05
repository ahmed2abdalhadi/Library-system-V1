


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
    width: 75%;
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
                <th>name </th>
                <th>email </th>
                <th>phone </th>
                <th>book_title</th>
                <th>book_status </th>
                <th>quantity </th>
                <th>book_img </th>


                <th>Action</th>
            </tr>

            @foreach ($data as $data )
            <tr>
                <td>{{ $data->user->name }}</td>
                <td>{{ $data->user->email }}</td>
                <td>{{ $data->user->phone }}</td>

                <td>{{ $data->book->title }}</td>
                <td>{{ $data->book->quantity }}</td>
                {{-- <td>{{ $data->status }}</td> --}}

                <td>

                    @if($data->status == 'approved')
                    <span style="color:skyblue;">{{ $data->status }}</span>
                        @endif
                        {{-- ------------------- --}}

                    @if($data->status == 'returned')
                    <span style="color:yellow;">{{ $data->status }}</span>
                        @endif


                     {{-- ------------------- --}}
                    @if($data->status == 'rejected')
                    <span style="color:red;">{{ $data->status }}</span>
                        @endif

                     {{-- ------------------- --}}
                    @if($data->status == 'Applied')
                    <span style="color:white;">{{ $data->status }}</span>
                        @endif
                </td>

                <td><img src="bookimg/{{ $data->book->book_img }}"  alt="" style="width: 150px; height:90px"></td>




                <td>



                    <a  href="{{ url('approved_book',$data->id) }}" class="btn btn-warning">Approved</a>
                    <a  href="{{ url('returned_book',$data->id) }}" class="btn btn-info">Returned</a>
                    <a  href="{{ url('rejected_book',$data->id) }}" class="btn btn-danger">Rejected</a>


                    {{-- <a  href="{{ url('edit_book',$data->id) }}" class="btn btn-info">Edit</a> --}}
                    {{-- <a onclick="confirmation(event)" href="{{ url('delete_book',$data->id) }}" class="btn btn-danger">Delete</a> --}}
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
