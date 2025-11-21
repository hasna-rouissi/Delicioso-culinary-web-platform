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




<!---------------------------------------------------------------------->
        <!-------------------section 3----------------->

<br>
<br>
<br>
<br>

    <section id="assurance-pno">
      <div class="row mb-5">
        <div class="col-lg-12">
          <h1><B> TIPS & TOOLS</B>.
          </h1><br>
          <br>
          <br>
        </div>

      </div>

      <div class="row justify-content-center">
        <div class="col-lg-4 col-md-4 col-sm-6 mb-4">
          <div class="card" style="border-style: inset; border-width: 5px;border-radius: 5px;">
            <img class="img-photo mx-auto " src="img/tips1.jpg" style="width: 80%" alt="Card Image">
            <div class="card-body">
              <h5 class="card-title " style="color:#ce6a19"><B> Differences Between Sweet Potatoes And Yams</B>

              </h5>
              <div class="card-text"><p style=" font-size:15px;">Beyond the visual differences, yams and sweet potatoes have distinctive flavor profiles.You'll notice that sweet potatoes will have a softer texture that can feel mushy, whereas yams are drier and starchy like russets.Scientifically, sweet potatoes and yams have a lot of differences also. "They are not related or even in the same plant family.Sweet potatoes are considered  are grown from plant vine cuttings called slips.</p></div>
            </div>
          </div>
        </div>


        <div class="col-lg-4 col-md-4 col-sm-6 mb-4">
            <div class="card" style="border-style: inset; border-width: 5px;border-radius: 5px;">
                <img class="img-photo mx-auto " src="img/tips2.jpg" style="width: 80%" alt="Card Image">
            <div class="card-body">
              <h5 class="card-title " style="color:#ce6a19;"><B>How To Reheat Mashed Potatoes</B>
              </h5>
              <div class="card-text"><p style=" font-size:15px;">If you don't have a microwave or you're dealing with a large amount of mashed potatoes, reheating your spuds on the stove is a great technique. But if you're not careful, the natural starches can stick to the bottom and scorch, leaving you with an unpleasant bitter flavor. When it comes to warming up mashed potatoes, slow and steady wins the race.</p></div>
            </div>
          </div>
        </div>



        <div class="col-lg-4 col-md-4 col-sm-6 mb-4">
          <div class="card" style="border-style: inset; border-width: 5px;border-radius: 5px;">
            <img class="img-photo mx-auto " src="img/tips3.jpg" style="width: 60%" alt="Card Image">
            <div class="card-body">
              <h5 class="card-title " style="color:#ce6a19"><B>Yes, You Can Freeze Pumpkin Pie</B>

              </h5>
              <div class="card-text"><p style=" font-size:15px;">Yup! You can freeze a pumpkin pie before or after baking it. If you’ve just finished making it or just dumped the filling into the pie crust, let it cool to room temperature before throwing it into the freezer. This helps to cut down on crystals that could form and make your pumpkin pie less tasty.</p></div>
            </div>
          </div>
        </div>



        <div class="col-lg-4 col-md-4 col-sm-6 mb-4">
            <div class="card" style="border-style: inset; border-width: 5px;border-radius: 5px;">
            <img class="img-photo mx-auto " src="img/tips4.jpg" style="width: 80%" alt="Card Image">
            <div class="card-body">
              <h5 class="card-title " style="color:#ce6a19"><B>Here's The Best Way To Freeze Soup</B>

              </h5>
              <div class="card-text"><p style=" font-size:15px;">No matter what kind of soup you’re storing, you want to make sure it’s completely cool. Hot soup releases steam, and when that steam is trapped in a Tupperware container, the water condenses and lingers on the surface of your soup. This condensation could lead to the dreaded freezer burn.

                Instead, you can let it sit at room temperature for up to two hours or pop it in the fridge to cool down. Then you can finally transfer it to your freezer-safe containers.<p></div>
            </div>
          </div>
        </div>


        <div class="col-lg-4 col-md-4 col-sm-6 mb-4">
            <div class="card" style="border-style: inset; border-width: 5px;border-radius: 5px;">
            <img class="img-photo mx-auto " src="img/tips55.jpg" style="width: 80%" alt="Card Image">

            <div class="card-body">
              <h5 class="card-title " style="color:#ce6a19"><B> The best Frozen French Fries</B>
              </h5>
              <div class="card-text"><p style=" font-size:15px;">If French fries can be considered a perfect food, one could argue that frozen French fries are the polar opposite. In theory, having crispy and golden potatoes without going to a restaurant or drive-thru should be amazing. But, too often, the convenience doesn't justify the results; even the brands promising the crispiest, crunchiest fries end up limp, soggy, and sad.But as inconsistent as frozen fries may be, it's hard to live without them.</p></div>
            </div>
          </div>

        </div>
    </section>

  </div>
  <!--------------------------- end section 3------------------------------>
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

