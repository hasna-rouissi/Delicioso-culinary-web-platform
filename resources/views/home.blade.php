<!DOCTYPE html>
<html lang="en">
<head>

    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content=" ">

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
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <link rel="stylesheet" href="{{ asset('cssfile/styles.css')}}">

    <title>Delicioso - Home</title>

</head>
<body>
<!----------------------------------NAV BAR---------------------------------------------------------------------->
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
                        <a class="nav-link" href="#">Home</a>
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
<div class="col-12 ">
    <div class="row">

        <div class="col-12 header">
            <div class="row">


                <div class="col-12 headerBox">
                    <div class="row">
                        <div class="col-lg-6 col-12 ">
                            <span class="headerTitle">BE THE EASY <br> COOKING <br> RECIPE</span>
                            <p class="p">we believe that healthy eating shouldn't have to mean sacrificing
                                flavor
                                and enjoyment.
                                That's why we've curated a collection of mostly healthy recipes that are not
                                only
                                nutritious, but also incredibly delicious.</p>
                            <div class="inputDiv shadow">
                                <input type="text" class="input" placeholder="Any recipe search here">
                                <button class="searchButton">Search</button>
                            </div>
                            <div class="btnBox">
                                <button class="moreButton"><a href="{{ url('/recipe') }}" style="text-decoration: none; color: #fff;">More Details </a><img src="img/next 2.png"
                                        alt=""></button>
                            </div>
                        </div>
                        <div class="col-12 col-lg-6 d-lg-block d-none">
                            <img src="img/Facebook post recipe.png" alt="" class="mainImg">
                        </div>
                    </div>
                </div>

<!---------------------------------------------------------------------->
<div class="col-12 bodyDiv">
    <div class="row">

        <div class="col-12 col-lg-4 text-center ">
            <div class="row">
                <div class="col-12 circle">
                    <div class="row">
                        <div class="mainCircle">
                            <img src="img/note.png" alt="">
                        </div>
                    </div>
                </div>

                <h5 class="fw-bold">Effortless Recipe Search</h5>
                <p class="p1">Easy-to-use search functionality allowing users to quickly find specific recipes based on ingredients, cuisine type, or dietary preferences, enhancing user convenience and satisfaction. </p>
            </div>
        </div>
<!---------------------------------------------------------------------->
<div class="col-12 col-lg-4 text-center">
    <div class="row">
        <div class="col-12 circle">
            <div class="row">
                <div class="mainCircle">
                    <img src="img/delivery.png" alt="">
                </div>
            </div>
        </div>
        <h5 class="fw-bold">Real-Time Culinary Updates</h5>
        <p class="p1">Instant access to the latest food trends, culinary news, and innovative cooking techniques, ensuring users stay informed and inspired by the dynamic world of gastronomy. </p>
    </div>
</div>




<!---------------------------------------------------------------------->
<div class="col-12 col-lg-4 text-center">
    <div class="row">
        <div class="col-12 circle">
            <div class="row">
                <div class="mainCircle">
                    <img src="img/best-badge.png" alt="">
                </div>
            </div>
        </div>
        <h5 class="fw-bold">Tested and Refined Recipes</h5>
        <p class="p1">Highlight that all recipes have been meticulously tested, refined, and perfected to guarantee exceptional taste, texture, and visual appeal, reflecting a commitment to culinary excellence.</p>
    </div>
</div>

</div>
</div>



<!--------------------------begin special dishes-------------------------------------------->
<div class="col-12 bodyDiv ">
    <div class="row">
        <div class="col-12 bodyBox">
            <div class="row">
                <h4 class="headerText">Our special dishes</h4><br><br><br>
                <p class="pText">We've handpicked the most scrumptious, crowd-pleasing
                    dishes that
                    <br>
                    showcase the best of healthy
                    and delectable cuisine. Dive right in
                </p><br>
                <br><br><br><br><br>
            </div>
        </div>




<!---------------------------------------------------------------------->
    <div class="col-12 d-lg-block d-none">
    <div class="row">
        <div class="container">
            <aside class="carousel">
                <div class="carousel__wrapper">
                    <div class="item " id="slide-0">
                        <div class="col-12 ">
                            <div class="row">
                                <div class="col-lg-4 m-1">
                                    <i
                                        class="bi bi-heart fw-bold fs-5 heartBox"></i>
                                    <i
                                        class="bi bi-star-fill fs-5 fw-bold text-warning"></i>
                                    <span class="fs-5">4.5</span>
                                </div>
                                <div class="col-lg-7 deshiBox">
                                    <img src="img/9.png" alt="" class="deshiImg">
                                </div>
                                </div>
                                </div>
                                <h4>Bravas Potato Salad</h4>
                                <li class="">Potato</li>
                                <button class="readButton">
                                    <a href="{{ url('details') }}" style="text-decoration: none; color: #fff;">
                                    Read More
                                </a></button>
                                </div>
<!----------------------------------------------------------------------------->
<div class="item" id="slide-1">
    <div class="col-12 ">
        <div class="row">
            <div class="col-lg-4 m-1">

                <i
                    class="bi bi-heart fw-bold fs-5 heartBox"></i>
                <i
                    class="bi bi-star-fill fs-5 fw-bold text-warning"></i>
                <span class="fs-5">4.5</span>
            </div>

            <div class="col-lg-7 deshiBox">
                <img src="img/salmon.png" alt="" class="deshiImg">
            </div>
        </div>
    </div>
    <h4>Stuffed Salmon</h4>
    <li>salmon</li>
<button class="readButton">
    <a href="{{ url('details1') }}" style="text-decoration: none; color: #fff;">
        Read More
    </a></button>
</div>


<!----------------------------------------------------------------------
<div class="item" id="slide-1">
    <div class="col-12 ">
        <div class="row">
            <div class="col-lg-4 m-1">

                <i
                    class="bi bi-heart fw-bold fs-5 heartBox"></i>
                <i
                    class="bi bi-star-fill fs-5 fw-bold text-warning"></i>
                <span class="fs-5">4.5</span>
            </div>

            <div class="col-lg-7 deshiBox">
                <img src="img/2 9.png" alt="" class="deshiImg">
            </div>
        </div>
    </div>
    <h4>Kung Pao
        Chicken</h4>
    <li>Cabbage</li>
    <li>Ramen</li>
    <button class="readButton" onclick="ok();">Read
        More</button>
</div>
-->
<!---------------------------------------------------------------------->
<div class="item" id="slide-2">
    <div class="col-12 ">
        <div class="row">
            <div class="col-lg-4 m-1">

                <i
                    class="bi bi-heart fw-bold fs-5 heartBox"></i>
                <i
                    class="bi bi-star-fill fs-5 fw-bold text-warning"></i>
                <span class="fs-5">4.5</span>
            </div>

            <div class="col-lg-7 deshiBox">
                <img src="img/2 11.png" alt="" class="deshiImg">
            </div>
        </div>
    </div>
    <h4>Super Leek &
        Potato Soup</h4>
    <li>Soup</li>
    <button class="readButton"> <a href="{{ url('details2') }}" style="text-decoration: none; color: #fff;">
        Read More
    </a></button>
</div>
<!---------------------------------------------------------------------->
<div class="item" id="slide-3">
    <div class="col-12 ">
        <div class="row">
            <div class="col-lg-4 m-1">

                <i
                    class="bi bi-heart fw-bold fs-5 heartBox"></i>
                <i
                    class="bi bi-star-fill fs-5 fw-bold text-warning"></i>
                <span class="fs-5">4.5</span>
            </div>

            <div class="col-lg-7 deshiBox">
                <img src="img/pancakes.jpg" alt="" class="deshiImg">
            </div>
        </div>
    </div>
    <h4>Pancakes</h4>
    <li>flour</li>
    <li>honney</li>
    <button class="readButton"><a href="{{ url('details3') }}" style="text-decoration: none; color: #fff;">
        Read More
    </a></button>
</div>

<!---------------------------------------------------------------------->
<!---------------------------------------------------------------------->
<div class="item" id="slide-3">
    <div class="col-12 ">
        <div class="row">
            <div class="col-lg-4 m-1">

                <i
                    class="bi bi-heart fw-bold fs-5 heartBox"></i>
                <i
                    class="bi bi-star-fill fs-5 fw-bold text-warning"></i>
                <span class="fs-5">4.5</span>
            </div>

            <div class="col-lg-7 deshiBox">
                <img src="img/peanut-butter-banana-smoothie.jpg" alt="" class="deshiImg">
            </div>
        </div>
    </div>
    <h4>Peanut Butter Banana Smoothie</h4>
    <li>peanut butter</li>
    <li>banana</li>
    <button class="readButton">Read More</button>
</div>

<!---------------------------------------------------------------------->
<div class="item" id="slide-4">
    <div class="col-12 ">
        <div class="row">
            <div class="col-lg-4 m-1">

                <i
                    class="bi bi-heart fw-bold fs-5 heartBox"></i>
                <i
                    class="bi bi-star-fill fs-5 fw-bold text-warning"></i>
                <span class="fs-5">4.5</span>
            </div>

            <div class="col-lg-7 deshiBox">
                <img src="img/weeknight-stuffing-crumb-pasta_RECIPE.png" alt="" class="deshiImg">
            </div>
        </div>
    </div>
    <h4>Pasta With Stuffing Crumbs</h4>
    <li>Pasta</li>
    <button class="readButton">Read More</button>
</div>

<!---------------------------------------------------------------------->
<div class="item" id="slide-6">
    <div class="col-12 ">
        <div class="row">
            <div class="col-lg-4 m-1">

                <i
                    class="bi bi-heart fw-bold fs-5 heartBox"></i>
                <i
                    class="bi bi-star-fill fs-5 fw-bold text-warning"></i>
                <span class="fs-5">4.5</span>
            </div>

            <div class="col-lg-7 deshiBox">
                <img src="img/1 8.png" alt="" class="deshiImg">
            </div>
        </div>
    </div>
    <h4>Ginger Chicken</h4>
    <li>Chicken</li>
    <button class="readButton">Read More</button>
</div>
</div>
</aside>


</div>
</div>
</div>
</div>
</div>

<!----------------------------end special dishes------------------------------------------>
<!----------------------------begin health food------------------------------------------------------------>
<div class="col-12 mt-0 mt-lg-5">
    <div class="row">

        <div class="col-12 mt-0 mt-lg-5">
            <div class="row">

                <div class="col-12 mt-0 mt-lg-5">
                    <div class="row">
                        <div class="col-12  mt-0 mt-lg-5">
                            <div class="row">
                                <div class="col-12 col-lg-6">
                                    <div class="row">
                                        <img src="img/Image20230901224356 1.png" alt="">
                                    </div>
                                </div>
                                <div class="col-12 col-lg-6 p-4 p-lg-5 mt-0 mt-lg-5">
                                    <div class="row">
                                        <label class="mainText">Health Food To Live A
                                            Healthier Life in The Future</label>

                                        <p class="p">We're all about helping you create
                                            flavourful
                                            dishes that nourish
                                            the body and delight the senses. Dive into our
                                            culinary
                                            world,
                                            and discover how enjoyable and satisfying
                                            healthy eating
                                            can
                                            truly be. Happy cooking! A time.</p>

                                        <div class="btnBox">
                                            <button class="moreButton"><a href="{{ url('health') }}" style="text-decoration: none; color: #fff;">
                                                Explore More
                                            </a><img
                                                    src="img/next 2.png" alt=""></button>
                                        </div>

                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>



            </div>
        </div>



    </div>
</div>

</div>
</div>


</div>
</div>

<!-----------------------------------end health food----------------------------------------------------------->

<!-----------------------------------begin point of vue customer----------------------------->
<div class="col-12 header ">
    <div class="row">

        <div class="col-12 headerBody ">
            <div class="row">
                <div class="col-12 col-lg-6">
                    <div class="row">
                        <img src="img/woman-going-work-morning-removebg-preview.png">
                    </div>
                </div>
                <div class="col-12 col-lg-6 p-4 p-lg-5 mt-0 mt-lg-5">
                    <div class="row">
                        <label class="mainText">Our Lovly Customer loves Our Food</label>

                        <p class="p">"This website has become my go-to for quick and delicious meal ideas, saving me time and effort in meal planning."</p>

                        <div class="col-12">
                            <div class="row">
                                <div class="col-12">
                                    <i class="bi bi-star-fill fs-5 fw-bold text-warning "></i>
                                    <i class="bi bi-star-fill fs-5 fw-bold text-warning m-3"></i>
                                    <i class="bi bi-star-fill fs-5 fw-bold text-warning "></i>
                                    <i class="bi bi-star fs-5 fw-bold m-3 text-secondary"></i>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 mt-3">
                            <div class="row">
                                <h5>Emaily Willes</h5>
                                <span class="text-secondary mt-2">Unity States</span>
                            </div>
                        </div>

                        <div class="col-lg-6 mt-3">
                            <div class="row">
                                <div class="col-2 col-lg-3">
                                    <button class="nextButton shadow"><i
                                            class="bi bi-arrow-left fw-bold fs-4"></i></button>
                                </div>
                                <div class="col-2 col-lg-3">
                                    <button class="nextButton shadow"><i
                                            class="bi bi-arrow-right fw-bold fs-4"></i></button>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>

    </div>
</div>
<!-----------------------------------end point of vue customer----------------------------->
<!-----------------------------------begin registration form----------------------------->
<div class="col-12">
    <div class="row">

        <div class="imgbox">
            <img src="img/grilled-meat-skewers-chicken-shish-kebab-with-zucchini-tomatoes-red-onions.jpg"
                alt="" class="img">
            <p class="textBox text-white fs-1 fw-bold ">Join Our Member<br>
            <p class="text-center textBox1 fs-1 fw-bold text-white"></p>
            </p>
            <div class="searchDiv ">
                <input type="text" class="searchInput" placeholder="Enter your Email">
                <button class="signinButton"><a style="text-decoration: none; color: #fff;" href="{{ route('register') }}">Sign In</a></button>
            </div>

        </div>

    </div>
</div>
<!-----------------------------------end registration form----------------------------->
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
<script src='https://ajax.googleapis.com/ajax/libs/webfont/1.6.26/webfont.js'></script>
    <script src="js/script.js"></script>
<!---------------------------------------------------------------------->












<!---------------------------------------------------------------------->











<!---------------------------------------------------------------------->












    <!-- Bootstrap JS CDN link -->
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js"></script>
</body>
</html>
