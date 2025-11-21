
<html>
    <head>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.4/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@300;400;600;700;800&family=Poppins:wght@300;400;500;600;700;800;900&family=Raleway:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('cssfile/bootstrap.css')}}">
    <link rel="icon" href="{{ asset('img/icon.png')}}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <link rel="stylesheet" href="{{ asset('cssfile/app.css')}}">
    <link rel="stylesheet" href="{{ asset('cssfile/details.css')}}">
    <link rel="stylesheet" href="{{ asset('cssfile/app1.css')}}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free/css/all.min.css">
        <style>
                .card-deck {
    display: flex;
    flex-wrap: wrap;
    justify-content: space-between;
    border-radius: 10px;
}

.card {
    background-color: rgb(231, 191, 117);
    width: 350px;
    margin-bottom: 10px;
}

.card-body {
    text-align: left;
}

.card-title {
    font-size: 1.8rem;
}

.card:hover {

    background-color: rgb(228, 223, 215);
    cursor: pointer;
    box-shadow: 0 5px 10px rgba(0, 0, 0, .2);
    border-radius: 10px;
    transition: .3s;

}

    .card-title{
       color: rgb(224, 130, 7);
    }

    .card-text {
        color: #333;
    }
header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 9px;
            background-color: #f2f2f2;
            margin-bottom: 6%;
        }

        .button-container {
            order: 1;
            padding-right: 0%/* This property sets the order of the button to make it appear on the right */
        }

        button {
            padding: 10px;
        }

        h1 {
            margin: 0;
            order: 0; /* This property sets the order of the h1 to make it appear on the left */
        }
            </style>

    </head>

<body>
    <header>
        <div class="d-flex justify-content-between align-items-center">
            <h1><a href="{{ route('home1') }}" style=" color: rgb(238, 135, 31);"><i class="fas fa-calendar-week" style=" color: rgb(238, 135, 31);"></i>Events </a></h1>
        </div>
        </header>
        <div class="container">
            <div class="card-deck">
                @foreach($events as $event)
                    <div class="card mb-3">
                        <div class="card-body">
                            <h5 class="card-title"><strong>{{ $event->title }}</strong></h5>
                            <p class="card-text">{{ $event->description }}</p>
                            <p class="card-text"><strong style="color: rgb(238, 135, 31)">Start Date:</strong> {{ $event->start_date }}</p>
                            <p class="card-text"><strong style="color: rgb(238, 135, 31)">End Date:</strong> {{ $event->end_date }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
</body>
</html>


