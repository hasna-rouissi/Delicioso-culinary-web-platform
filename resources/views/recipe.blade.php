<!DOCTYPE html>
<html lang="en">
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
    <script src="js/script.js"></script>
    <!-- Include any necessary CSS or other assets here -->
</head>
<body>
    <header>
        <!-- Include your header content here -->
    </header>


       <!------------------------------NAV BAR------------------------------------>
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




<!---------------------------------------------------------------------->


    <main>

        <!-- -----------------------------------Recipes -------------------------------------------------------- -->

  <div class="container text-center mt-5 " id="avg">
    <div class="line" style="background: #A2B5BB; height: 0.5px; width: 60%;margin-bottom: 100px;margin-left: 20%;"></div>

    <h1> <span class="theme-text">OUR RECIPES</h1><br><bR>
     <BR><BR>
  </div>
  <div class="container1">


    <div class="products">
            <div class="product">
                <div class="image">
                  <img src="img/9.png" alt="">
                </div>
                <div class="namePrice">
                  <span>Bravas Potato Salad</span>
                </div>
                <div class="namePrice">

                </div>
                <p><span>We've turned authentic patatas bravas into a salad completed with chorizo, prawn and a creamy paprika mayonnaise dressing.</span></p>
        <br><br>
                <div class="bay">
            <button>
                <a href="{{ url('details') }}" style="text-decoration: none; color: #fff;">
                    GET RECIPE
                </a>
            </button>
        </div>
      </div>
<!------------------------------------->
      <div class="product">
        <div class="image1">
          <img style="width:95%"src="img/salmon.png" alt="">
        </div>
        <div class="namePrice">
          <span style="bottom: 280px;">Stuffed Salmon</span>
        </div>
        <div class="namePrice">
        </div>
        <p><span>This salmon is a flavor explosion, with the creamy richness of the cheese and the earthy goodness of the spinach perfectly complementing the tender.</span></p>
        <br><div class="bay">
            <button ><a href="{{ url('details1') }}" style="text-decoration: none; color: #fff;">
                GET RECIPE
            </a></button>
          </div>
      </div>
      <!-- ___________________________________________________________________________________________________ -->

      <!-- ___________________________________________________________________________________________________ -->
      <div class="product">
        <div class="image">
          <img style="width:95%" src="img/2 11.png" alt="">
        </div>
        <div class="namePrice">
          <span style="bottom: 250px;">Super Leek with Potato Soup</span>
        </div>
        <div class="namePrice">
        </div>
        <p><span>Potato leek soup,is a French classic.It’s an essential base soup in French cuisine. Potato leek soup is simple to make and can be served a side dish alongside a sandwich or salad.</span></p>
<br>
        <div class="bay">
            <button ><a href="{{ url('details2') }}" style="text-decoration: none; color: #fff;">
                GET RECIPE
            </a></button>
        </div>
      </div>
      <!-- ___________________________________________________________________________________________________ -->
      <div class="product">
        <div class="image">
          <img style="width:95%" src="img/pancakes.jpg" alt="">
        </div>
        <div class="namePrice">
          <span style="bottom: 280px;">Banana Pancakes</span>
        </div>
        <div class="namePrice">
        </div>
        <p><span>Wake up on the right side of the bed with a stack of sweet, cozy, and simple banana pancakes. This top-rated banana pancake recipe is easy to make and it comes together in just 15 minutes</span></p>
<br>
        <div class="bay">
            <button ><a href="{{ url('details3') }}" style="text-decoration: none; color: #fff;">
                GET RECIPE
            </a></button>
        </div>
      </div>
      <!-- ___________________________________________________________________________________________________ -->

    </main>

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

    <!-- Include any necessary JavaScript or other scripts here -->


    <script src='https://ajax.googleapis.com/ajax/libs/webfont/1.6.26/webfont.js'></script>

</body>
</html>
