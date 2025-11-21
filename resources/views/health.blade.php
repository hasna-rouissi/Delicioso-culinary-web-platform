<!-- resources/views/tips-and-tools.blade.php -->
<html>
    <head>
         <!-- Bootstrap CSS -->

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.4/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">
    <!-- font-awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <!-- Google fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@300;400;600;700;800&family=Poppins:wght@300;400;500;600;700;800;900&family=Raleway:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('cssfile/bootstrap.css')}}">
    <link rel="icon" href="{{ asset('img/icon.png')}}">
    <link rel="stylesheet" href="{{ asset('cssfile/carousel.css')}}">
    <link rel="stylesheet" href="{{ asset('cssfile/styles.css')}}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <link rel="stylesheet" href="{{ asset('cssfile/app.css')}}">
    <link rel="stylesheet" href="{{ asset('cssfile/tips-tools.css')}}">
    <link rel="stylesheet" href="{{ asset('cssfile/health.css')}}">
    <script src="js/script.js"></script>
    </head>

    <body>
<!-------------------------NAV BAR--------------------------------------------------->
<nav id="navigation" class="navbar navbar-expand-lg fixed-top">
    <div class="container align-items-stretch">
      <div class="logo">
          <a class="navbar-brand" href="#">Delicioso</a>
      </div>

<button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
<span class="navbar-toggler-icon"></span>
</button>
<div class="collapse navbar-collapse" id="navbarNav">
<ul class="navbar-nav ml-auto">
  <li class="nav-item ">
    <a class="nav-link" href="{{ url('/') }}">Home</a>
  </li>
  <li class="nav-item">
    <a class="nav-link" href="{{ url('/recipe') }}">recipes</a>
  </li>
  <li class="nav-item">
    <a class="nav-link" href="{{ route('tips-and-tools') }}">Tips&Tools</a>
  </li>
  <li class="nav-item">
    <a class="nav-link" href="{{ url('/health') }}">Health</a>
  </li>
  <li id="get-started" class="nav-item">
    <a class="nav-link" href="{{ url('login') }}">Log in </a>
  </li>
  <li id="get-started" class="nav-item">
    <a class="nav-link" href="{{ url('register') }}"style="margin-left: 5px;">Sign in </a>
  </li>
</ul>
</div>
</div>
</nav><!------------->




<!---------------------------END NAV BAR------------------------------------------->

<!---------------------------advices------------------------------------------->
<br>
<br>
<br>
<br>

    <section id="healthcard">

          <h1><B> HEALTHY HABITS</B>.
          </h1><br>
          <br>
          <br>

<div class="card-deck">
    <!-- Card 1 -->
    <div class="card">
        <img src="img/hydrated.jpg" class="card-img-top" alt="Image 1">
        <div class="card-body">
            <h5 class="card-title">Stay Hydrated:</h5>
            <p class="card-text">Adequate water intake varies depending on factors like age, sex, weight, and activity level. A general guideline is to aim for about 8 glasses (64 ounces) of water per day, but individual needs may differ.</p>
        </div>
    </div>

    <!-- Card 2 -->
    <div class="card">
        <img src="img/sugar-cubes.png" class="card-img-top" alt="Image 2">
        <div class="card-body">
            <h5 class="card-title">Reduce Added Sugars:
            </h5>
            <p class="card-text">Pay attention to the total grams of sugar per serving. Keep in mind that ingredients are listed in descending order by weight. If sugar is one of the first few ingredients, the product likely contains a significant amount of added sugars.</p>
        </div>
    </div>

    <!-- Card 3 -->
    <div class="card">
        <img src="img/healthy-cook.jpg" class="card-img-top" alt="Image 3">
        <div class="card-body">
            <h5 class="card-title">Healthy Cooking Methods:</h5>
            <p class="card-text">Opting for healthier cooking methods is a key step toward fostering a nutritious lifestyle. Consider incorporating methods such as grilling, baking, steaming, and sautéing into your culinary repertoire.</p>
        </div>
    </div>
</div>
<!-- Additional Cards -->
<div class="card-deck mt-3">

    <!-- Card 4 -->
    <div class="card">
        <img src="img/fruit.jpg" alt="Fruits">
        <div class="card-content">
            <h5 class="card-title">Fresh Fruits as Sweeteners</h5>
            <p class="card-text">Fresh fruits offer a delicious and nutritious alternative to refined sugars as sweeteners in your diet. Not only do they impart natural sweetness, but they also bring a host of health benefits. Fruits like berries, bananas, and apples.</p>
        </div>
    </div>

    <!-- Card 5 -->
    <div class="card">
        <img src="img/Healthy Snack.jpg" alt="Healthy Snacks">
        <div class="card-content">
            <h5 class="card-title">Smart Snacking Choices</h5>
            <p class="card-text">Opt for nutrient-packed snacks like fresh fruits, nuts, and yogurt. These snacks provide a quick energy boost and keep you satisfied between meals. Avoid sugary and processed snacks for a healthier lifestyle.</p>
        </div>
    </div>

    <!-- Card 6 -->
    <div class="card">
        <img src="img/Diet.jpg" alt="Balanced Diet">
        <div class="card-content">
            <h5 class="card-title">Balanced and Varied Diet</h5>
            <p class="card-text">Achieve a balanced diet by incorporating a mix of proteins, carbohydrates, fats, vitamins, and minerals. Vary your food choices to ensure a broad spectrum of nutrients, supporting overall health and well-being.</p>
        </div>
    </div>
</div>
</div>
    </section>
<!---------------------------advices------------------------------------------->

     <!-----------------------------------begin footer----------------------------->
<div class="col-12">
    <div class="row">

        <footer class="footer">
            <div class="row">

                <div class="col-12 col-lg-3">
                    <div class="row">
                        <h3 class="fw-bold mb-2">Delicioso</h3>
                        <p class="p1 ">They say it's the most important meal of the day, after all..</p>

                        <div class="col-12 mb-2">
                            <div class="row">
                                <div class="col-1 boxIcon ms-2">
                                    <img src="icon/5305153_fb_facebook_facebook logo_icon.png"
                                        class="iconimg" alt="">
                                </div>
                                <div class="col-1 boxIcon ms-2">
                                    <img src="icon/1161953_instagram_icon.png" class="iconimg" alt="">
                                </div>
                                <div class="col-1 boxIcon ms-2">
                                    <img src="icon/104501_twitter_bird_icon.png" class="iconimg">
                                </div>
                                <div class="col-1 boxIcon ms-2">
                                    <img src="icon/367593_linkedin_business_network_social_icon.png"
                                        class="iconimg" alt="">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-lg-2">
                    <div class="row">
                        <h3 class="fw-bold">Support</h3>
                        <a href="" class="fs-5 footerText mb-2">Account</a>
                        <a href="" class="fs-5 footerText mb-2">Support Clinet</a>
                        <a href="" class="fs-5 footerText mb-2">Feedback</a>
                        <a href="" class="fs-5 footerText mb-2">Accebility</a>
                    </div>
                </div>
                <div class="col-12 col-lg-2">
                    <div class="row">
                        <h3 class="fw-bold">Our Menu</h3>
                        <a href="" class="fs-5 footerText mb-2">recipes</a>
                        <a href="" class="fs-5 footerText mb-2">tips&tools</a>
                        <a href="" class="fs-5 footerText mb-2">health</a>
                    </div>
                </div>
                <div class="col-12 col-lg-2">
                    <div class="row">
                        <h3 class="fw-bold">Uceful Link</h3>
                        <a href="" class="fs-5 footerText mb-2">Payment & Tax</a>
                        <a href="" class="fs-5 footerText mb-2">Terms of Service</a>
                        <a href="" class="fs-5 footerText mb-2">About Us</a>
                    </div>
                </div>
                <div class="col-12 col-lg-3">
                    <div class="row">
                        <h3 class="fw-bold">Get in Touch</h3>
                        <p class="fs-5 footerText">Delicioso@gmail.com</p>
                    </div>
                </div>

            </div>
        </footer>

    </div>
</div>

</div>
</div>
<!-----------------------------------end footer----------------------------->
    </body>
</html>

