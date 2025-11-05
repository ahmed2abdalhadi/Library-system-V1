<!DOCTYPE html>
<html>
  <head>3

    <base href="/public">
    @include('home.css')
  </head>
  <body>
    @include('home.header')

<br>
<br>
  <div class="currently-market">
    <div class="container">
      <div class="row">

        {{-- <div class="col-lg-6">
          <div class="section-heading">
            <div class="line-dec"></div>
            <h2><em>Items</em> Currently In The Market.</h2>
          </div>
        </div>
        </div> --}}

        <div class="col-lg-10" style="margin-top:35px; ">
          <div class="filters">
            <ul>
                <li data-filter="*" class="active">
                <a href="{{ url('explore') }}">All Books</a>
                </li>

                    @foreach ($category as $category)
                 <li>
                <a href="{{ url('cat_search',$category->id) }}">{{ $category->cat_title }}</a>
                </li>

                    @endforeach

            </ul>
          </div>
        </div>


        {{-- ---------------------------------------------- --}}

   {{-- عملية البحث  عن  --}}
    <form action="{{ url('search') }}" method="get">
              @csrf
        <div class="row" style="margin:30px; ">


                <div class="col-md-8">
                    <input type="search" name="search" class="form-control" placeholder="Search for book title , auther name  ">
                </div>
                 <div class="col-md-4">
                <input  class="btn btn-primary" type="submit" value="Search">
                 </div>



        </div>

  </form>













        {{-- ---------------------------------------------- --}}

        <div class="col-lg-12">
          <div class="grid row">
                    @foreach ($data as $data )

            <div class="col-lg-6 currently-market-item all msc">
              <div class="item">
                <div class="left-image">
                      <img src="{{ asset('bookimg/' . $data->book_img) }}" alt="" style="border-radius: 20px; min-width: 195px;">
                </div>
                <div class="right-content">
                  <h4>{{ $data->title }}</h4>
                  <span class="author">
                    <img src="{{ asset('auther_bookimg/' . $data->auther_img) }}" alt="" style="max-width: 50px; border-radius: 50%;">
                    {{-- <img src="public/auther_bookimg/{{ $data->auther_img }}" alt="" style="max-width: 50px; border-radius: 50%;"> --}}
                    <h6>{{ $data->auther_name }}</h6>
                  </span>
                  <div class="line-dec"></div>
                  <span class="bid">
                    Current Available<br><strong>{{ $data->quantity }} </strong><br>
                  </span>
                  {{-- <span class="ends">
                    Total<br><strong>20</strong><br>
                  </span> --}}
                  <div class="text-button">
                    <a href="{{ url('book_details',$data->id) }}">View Book Details</a>
                  </div>

              <br>
                     <div class="text-button">
                       <a href="{{ url('borrow_books',$data->id) }}" class="bg-white btn btn-primary" > Apply to Borrow </a>
                       </div>


                </div>
              </div>
            </div>
        @endforeach




          </div>
        </div>
      </div>
    </div>
  </div>














    @include('home.footer')
  </body>
</html>
