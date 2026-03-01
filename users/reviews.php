<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Reviews</title>
        <link
            rel="icon"
            type="image/x-icon"
            href="../images/sipsnip-logo.png" />
        <link
            href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css"
            rel="stylesheet" />
        <link
            href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css"
            rel="stylesheet" />
        <link rel="stylesheet" href="../css/style.css" />
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link
            href="https://fonts.googleapis.com/css2?family=League+Spartan:wght@100..900&display=swap"
            rel="stylesheet">
        <link rel="stylesheet"
            href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css">
        <link rel="stylesheet"
            href="reviews.css">
        <link
            href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css"
            rel="stylesheet">
    </head>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Playfair:ital,opsz,wght@0,5..1200,300..900;1,5..1200,300..900&display=swap');
@import url('https://fonts.googleapis.com/css2?family=Merriweather:ital,wght@0,300;0,400;0,700;0,900;1,300;1,400;1,700;1,900&family=Playfair:opsz,wght@5..1200,300..900&display=swap');


@font-face {
  font-family: reviewsfont;
  src: url(../fonts/TAN-NIMBUS.otf);
}

* {
  scroll-behavior: smooth;
}

body {
  background-color: #fef3e7;
  margin: 0;
  padding: 0;
  min-height: 100vh;
  font-family: sans-serif;
  font-family: "Merriweather", serif;
}

.navbar {
  background-color: #37220f;
}

.hero-section {
  min-height: 100vh;
}

.logo-img img {
  width: 80%;
  height: 90%;
}


.fs-1 {
  font-size: 20rem;
}

hr {
  padding: 2px;
  background-color: #37220f;
  margin: 0;
  box-shadow: 0px 0px 10px 1px #37220f;
  border: none;
}

/*HERO*/

.hero-section h1{
  font-family: reviewsfont;
  color: white;
  font-size: 70px;
  position: absolute;
  top: 40%;
  left: 6%;
  text-shadow: 1px 7px 5px black;
}

.reviews-container {
  display: flex;
  flex-wrap: wrap;
  gap: 1.5rem;
}

.review-card {
  flex: 1 1 calc(33.333% - 1rem);
  background-color: #37220f;
  color: #f5efe6;
  border: 1px solid #ddd;
  border-radius: 0.5rem;
  padding: 1rem;
  text-align: center;
}

.review-card img {
  width: 100px;
  height: 100px;
  border-radius: 50%;
  margin-bottom: 1rem;
}


    </style>
    <body>

        <!-- HERO SECTION -->
        <div class="hero-section">
            <img
                src="../images/reviews-bg.jpg"
                alt="logo-sip&snip" style="width: 100%; min-height: 80vh;">
            <h1>Reviews &<br> Feedback</h1>
        </div>
        <hr>
        <!-- REVIEWS SECTION -->
        <div class="container py-5">
            <div class="row g-4">
                <!-- Review Card 1 -->
                <div class="col-6 col-sm-6 col-md-4">
                    <div class="review-card text-center p-3 shadow-sm">
                        <img src="../images/user-logo.png"
                            alt="User profile"
                            class="img-fluid rounded-circle mb-3"
                            style="width: 100px; height: 100px;">
                        <p class="username fw-bold">marielle93</p>
                        <p class="rating text-warning">★★★★★</p>
                        <p class="comment">The sodas were very refreshing,
                            perfect for the hot weather, sobrang mura pa!</p>
                    </div>
                </div>
                <!-- Review Card 2 -->
                <div class="col-6 col-sm-6 col-md-4">
                    <div class="review-card text-center p-3 shadow-sm">
                        <img src="../images/user-logo.png"
                            alt="User profile"
                            class="img-fluid rounded-circle mb-3"
                            style="width: 100px; height: 100px;">
                        <p class="username fw-bold">Hev Abi</p>
                        <p class="rating text-warning">★★★★★</p>
                        <p class="comment">Katulad na katulad sa reference
                            picture yung gupit na gusto ko, mabilis lang din ang
                            gupit.</p>
                    </div>
                </div>
                <!-- Review Card 3 -->
                <div class="col-6 col-sm-6 col-md-4">
                    <div class="review-card text-center p-3 shadow-sm">
                        <img src="../images/user-logo.png"
                            alt="User profile"
                            class="img-fluid rounded-circle mb-3"
                            style="width: 100px; height: 100px;">
                        <p class="username fw-bold">Sky</p>
                        <p class="rating text-warning">★★★★★</p>
                        <p class="comment">Their Passion Fruit is a must-try!
                            I’d
                            also
                            add on a Popping Boba! So refreshing!!</p>
                    </div>
                </div>
                <!-- Review Card 4 -->
                <div class="col-6 col-sm-6 col-md-4">
                    <div class="review-card text-center p-3 w-100 h-100 shadow-sm">
                        <img src="../images/user-logo.png"
                            alt="User profile"
                            class="img-fluid rounded-circle mb-3"
                            style="width: 100px; height: 100px;">
                        <p class="username fw-bold">claris4</p>
                        <p class="rating text-warning">★★★★★</p>
                        <p class="comment">Love the concept! The atmosphere is
                            vibrant,
                            and the staff is friendly.</p>
                    </div>
                </div>
                <!-- Review Card 5 -->
                <div class="col-6 col-sm-6 col-md-4">
                    <div class="review-card text-center p-3 w-100 h-100 shadow-sm">
                        <img src="../images/user-logo.png"
                            alt="User profile"
                            class="img-fluid rounded-circle mb-3"
                            style="width: 100px; height: 100px;">
                        <p class="username fw-bold">Ralph</p>
                        <p class="rating text-warning">★★★★★</p>
                        <p class="comment">Sip and Snip is my new favorite spot! I
                            loved
                            sipping on a delicious latte while getting my hair done.
                            The
                            staff was friendly, and the atmosphere was so relaxing.
                            I
                            walked out feeling fabulous!</p>
                    </div>
                </div>
                <!-- Review Card 6 -->
                <div class="col-6 col-sm-6 col-md-4">
                    <div class="review-card text-center p-3 w-100 h-100 shadow-sm">
                        <img src="../images/user-logo.png"
                            alt="User profile"
                            class="img-fluid rounded-circle mb-3"
                            style="width: 100px; height: 100px;">
                        <p class="username fw-bold">Jc</p>
                        <p class="rating text-warning">★★★★★</p>
                        <p class="comment">Sip and Snip offers a fantastic
                            experience:
                            great haircuts paired with a relaxing atmosphere where
                            you
                            can enjoy a drink while you get styled. The staff is
                            friendly, professional, and always delivers exactly what
                            you
                            want!</p>
                    </div>
                </div>
                <!-- Review Card 7 -->
                <div class="col-6 col-sm-6 col-md-4">
                    <div class="review-card text-center p-3 w-100 h-100 shadow-sm">
                        <img src="../images/user-logo.png"
                            alt="User profile"
                            class="img-fluid rounded-circle mb-3"
                            style="width: 100px; height: 100px;">
                        <p class="username fw-bold">Glenn</p>
                        <p class="rating text-warning">★★★★★</p>
                        <p class="comment">Masarap sya!! Super affordable pa
                            favorite ko dito yung Spanish Latte nila, Thank You so
                            much sip and snip!!</p>
                    </div>
                </div>
                <!-- Review Card 8 -->
                <div class="col-6 col-sm-6 col-md-4">
                    <div class="review-card text-center p-3 w-100 h-100 shadow-sm">
                        <img src="../images/user-logo.png"
                            alt="User profile"
                            class="img-fluid rounded-circle mb-3"
                            style="width: 100px; height: 100px;">
                        <p class="username fw-bold">Brandon</p>
                        <p class="rating text-warning">★★★★★</p>
                        <p class="comment">Nasunod gusto kong gupit, napaka pulido
                            at pantay,mabait pa yung nag gugupit, Thank you!</p>
                    </div>
                </div>
                <!-- Review Card 9 -->
                <div class="col-6 col-sm-6 col-md-4">
                    <div class="review-card text-center p-3 w-100 h-100 shadow-sm">
                        <img src="../images/user-logo.png"
                            alt="User profile"
                            class="img-fluid rounded-circle mb-3"
                            style="width: 100px; height: 100px;">
                        <p class="username fw-bold">Eunel</p>
                        <p class="rating text-warning">★★★★★</p>
                        <p class="comment">Comfy ako habang ginugupitan, nakaka
                            relax may free masahe pa, Salamat Sip and Snip!!</p>
                    </div>
                </div>

            </div>
        </div>


            <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js"></script>

    </body>
</html>