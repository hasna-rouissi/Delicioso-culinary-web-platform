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
        display: block;
    flex-wrap: wrap;
    justify-content: space-between;
    border-radius: 10px;
}

.card {
    background-color: rgb(234, 226, 210);
    width: 100%;
    margin-bottom: 10px;
    font-size: 18px;
    box-shadow: 0 5px 10px rgba(0, 0, 0, .2);
        border-radius: 10px;
    transition: .3s;


}

.card-body {
    text-align: left;
}


.card:hover {
    
        background-color: rgb(231, 191, 117);
        cursor: pointer;
        box-shadow: 0 5px 10px rgba(0, 0, 0, .2);
        border-radius: 10px;
        transition: .3s;

    }

    .card-title{
        font-size: 2.3rem;
       color: rgb(224, 130, 7);
    }
    .card-title:hover{
        color: #f2f2f2;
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
            <h1><a href="{{ route('home1') }}" style=" color: rgb(238, 135, 31);"><i class="fas fa-question-circle" style=" color: rgb(238, 135, 31);"></i>About </a></h1>
        </div>
        </header>
        <div class="container">
            <div class="about-page">

                <!-- About Us Card -->
                <div class="card">
                    <div class="card-body">
                        <h1 class="card-title">About Us</h1>
                        <p class="card-text">Welcome to our amazing application. Here at Delicioso, we are passionate about providing you with a diverse collection of recipes to explore and enjoy. Our mission is to make cooking a delightful and accessible experience for everyone. From beginners to seasoned chefs, we've got something for every taste bud.</p>
                    </div>
                </div>

                <!-- Our Mission Card -->
                <div class="card">
                    <div class="card-body">
                        <h1 class="card-title">Our Mission</h1>
                        <p class="card-text">At Delicioso, our mission is to foster a community of food enthusiasts, where sharing and discovering recipes is a joyous experience. We believe in the power of good food to bring people together, create lasting memories, and celebrate diverse culinary traditions. Join us on this culinary journey, and let's make cooking an exciting adventure.</p>
                    </div>
                </div>

                <!-- Meet the Team Card
                <div class="card">
                    <div class="card-body">
                        <h1 class="card-title">Meet the Team</h1>
                        <p class="card-text">Behind the scenes, Delicioso is powered by a talented and dedicated team. From our skilled chefs who curate mouthwatering recipes to our innovative developers and creative designers, each member plays a crucial role in bringing RecipeHub to life. Get to know the faces and stories of our team, and discover the passion that drives us to deliver the best culinary experience for you.</p>
                    </div>
                </div>-->

                <!-- Contact Us Card -->
                <div class="card">
                    <div class="card-body">
                        <h1 class="card-title">Contact Us</h1>
                        <p class="card-text">We value your feedback and suggestions. If you have any questions, ideas, or just want to say hello, don't hesitate to reach out to us. Our dedicated support team is here to assist you. You can contact us via email at support@delicioso.com. Your input helps us improve and create a better cooking experience for our Delicioso community.</p>
                    </div>
                </div>

            </div>
        </div>
</body>
</html>



