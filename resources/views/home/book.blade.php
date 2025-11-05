  <div class="currently-market">
    <div class="container">
      <div class="row">
        <div class="col-lg-6">
          <div class="section-heading">
            <div class="line-dec"></div>
            <h2><em>Items</em> Currently In The Market.</h2>
          </div>


        </div>
        </div>
        <div class="col-lg-6">
          <div class="filters">
            <ul>
              <li data-filter="*"  class="active">All Books</li>
              <li data-filter=".msc">Popular</li>
              <li data-filter=".dig">Latest</li>

            </ul>
          </div>
        </div>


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
