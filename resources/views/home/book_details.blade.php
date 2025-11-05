<!-- resources/views/home/book_details.blade.php -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $data->title }} - Book Details</title>
    <!-- تضمBab include أي ملفات CSS المطلوبة مثل Bootstrap أو ملفات الستايل الخاصة بك -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .book-details {
            margin-top: 100px;
        }
        .book-details .item {
            display: flex;
            gap: 20px;
            padding: 20px;
            background: #f8f9fa;
            border-radius: 20px;
        }
        .book-details img {
            border-radius: 20px;
            max-width: 100%;
        }
        .book-details .author img {
            max-width: 50px;
            border-radius: 50%;
        }
        .line-dec {
            width: 50px;
            height: 3px;
            background: #007bff;
            margin: 10px 0;
        }
    </style>
</head>
<body>
    <div class="container book-details">
        <div class="row">
            <div class="col-lg-8 offset-lg-2">
                <div class="section-heading">
                    <div class="line-dec"></div>
                    <h2><em>Book Details</em></h2>
                </div>
                <div class="item">
                    <div class="left-image">
                        <img src="{{ asset('bookimg/' . $data->book_img) }}" alt="{{ $data->title }}">
                    </div>
                    <div class="right-content">
                        <h4>{{ $data->title }}</h4>
                        <span class="author">
                            <img src="{{ asset('auther_bookimg/' . $data->auther_img) }}" alt="{{ $data->auther_name }}">
                            <h6>{{ $data->auther_name }}</h6>
                        </span>
                        <div class="line-dec"></div>
                        <span class="bid">
                            Current Available<br><strong>{{ $data->quantity }}</strong><br>
                        </span>
                        <div class="mt-3 text-button">
                            <a href="{{ url('borrow_books', $data->id) }}" class="btn btn-primary">Apply to Borrow</a>
                        </div>
                    </div>
                </div>
                <div class="mt-3 text-button">
                    <a href="{{ url('/') }}" class="btn btn-secondary">Back to Books</a>
                </div>
            </div>
        </div>
    </div>

    <!-- تضمين ملفات JavaScript المطلوبة مثل Bootstrap أو jQuery إذا لزم الأمر -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
