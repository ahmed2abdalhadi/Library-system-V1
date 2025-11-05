<!DOCTYPE html>
<html>
  <head>
    @include('home.css')
    <style>
      body {
        margin: 0;
        padding: 0;
        background-color: #121212; /* خلفية سوداء أنيقة */
        color: white;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;

        display: flex;
        justify-content: center;
        align-items: center;
        min-height: 100vh;
      }

      .content-wrapper {
        /* padding-top: 150px; */
        width: 90%;
        max-width: 900px; /* لا يشغل كامل الصفحة */
        text-align: center;
      }

      .cat_label {
        font-size: 28px;
        margin-bottom: 25px;
        font-weight: bold;
        color: #ffffff;
      }

      .table_deg {
        width: 100%;
        border-collapse: collapse;
        box-shadow: 0 0 15px rgba(255, 255, 255, 0.1);
        border: 1px solid #333;
        border-radius: 8px;
        overflow: hidden;
      }

      .table_deg th,
      .table_deg td {
        border: 1px solid #444;
        padding: 12px;
        text-align: center;
      }

      .table_deg th {
        background-color: #1e88e5;
        color: white;
        font-size: 18px;
      }

      .table_deg td {
        background-color: #1c1c1c;
        font-size: 16px;
      }

      .book_img {
        height: 100px;
        width: auto;
        display: block;
        margin: auto;
        border-radius: 4px;
      }

      .alert {
        background-color: #2e7d32;
        color: white;
        padding: 10px;
        border-radius: 5px;
        margin-bottom: 20px;
      }

      .close {
        color: white;
        font-weight: bold;
        float: right;
        cursor: pointer;
      }
    </style>
  </head>
  <body>
    @include('home.header')

    <div class="content-wrapper">
<br>
<br>
<br>
<br>
<br>
<br>

      <h2 class="cat_label">📚 Book History</h2>

      <table class="table_deg">
        <tr>
          <th>Book Name</th>
          <th>Author</th>
          <th>Status</th>
          <th>Image</th>
          <th>Action</th>
        </tr>

        @foreach ($data as $data)
        <tr>
          <td>{{ $data->book->title }}</td>
          <td>{{ $data->book->auther_name }}</td>
          <td>{{ $data->status }}</td>
          <td>
            <img src="bookimg/{{ $data->book->book_img }}" alt="Book Image" class="book_img" />
          </td>
          <td>

            @if($data->status == 'Applied')

            <a href="{{ url('cancel_req', $data->id) }}" class="btn btn-warning">Cancel</a>

     @else
     <p style="color:wheat;font-weight: bold;">NOT ALLOWED</p>


   @endif



          </td>
        </tr>
        @endforeach
      </table>
    </div>

    @include('home.footer')
  </body>
</html>
