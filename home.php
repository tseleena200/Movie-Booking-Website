<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Movie Website</title>
    <!-- custom css link -->
    <link rel="stylesheet" type="text/css" href="style.css">
    <!-- swiper link -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@9/swiper-bundle.min.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.1/css/all.min.css"
        integrity="sha512-MV7K8+y+gLIBoVD59lQIYicR65iaqukzvf/nwasF0nqhPay5w/9lJmVM2hMDcnK1OnMGCdVK+iQrJ7lzPJQd1w=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />

    <!-- boxicons link -->
    <link rel="stylesheet" href="https://unpkg.com/boxicons@latest/css/boxicons.min.css">

    <link href="https://cdn.jsdelivr.net/npm/remixicon@3.5.0/fonts/remixicon.css" rel="stylesheet">

    <!-- google fonts link -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">

</head>

<body>
    <!-- start of navbar -->
    <header>
        <nav class="navbar">
            <a href="home.php" class="logo">
                Cinema<span>plex</span>
            </a>
            <div class="nav-links">
                <a href="home.php" class="nav-link nav-active">
                    Home
                </a>
                <div class="nav-link dropdown">
                    <a href="movie.php" class="nav-link">Movies</a> 

                    <div class="dropdown-content">
                        <a href="#popular">Popular Movies</a>
                        <a href="#movies">Now Showing!</a>
                        <a href="#upcoming">Upcoming Movies</a>
                    </div>
                </div>
                <a href="foodbar.php" class="nav-link">
                    Food/Beverages
                </a>
                <a href="offer.php" class="nav-link">
                    Offers
                </a>
                <a href="experience.php" class="nav-link">
                    Experience
                </a>
            </div>
            <div class="nav-buttons">
               
            
                <?php if (isset($_SESSION['userID'])) { ?>
                    <a href="moviebooking.php" class="btn book-now">Book Now</a>
                    <a href="logout.php" class="btn btn-warning">Logout</a>
                    
 <?php } else { ?>
    <a href="login.php" class="btn login">Login</a>
    <?php } ?>
              
            </div>
        </nav>
    </header>
    <!-- end of navbar -->


    <div class="swiper mySwiper">
        <div class="swiper-wrapper">

              
            <!-- home page movie 1 -->
            <div class="swiper-slide">

                <div class="image">

                    <div class="black">

                        <h1>ELEMENTAL</h1>
                        <div class="star">
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star-half-stroke"></i>
                            <i class="fa-regular fa-star"></i>
                        </div>
                        <p>
                            In a city where fire, water, land, and air residents live together, a fiery young woman and
                            a go-with-the-flow guy discover something elemental: how much they actually have in common.
                        </p>
                        <div class="genre">

                            <a href="#" class="category">Comedy</a>
                            <a href="#" class="category">Animation</a>
                            <a href="#" class="category"><span>4K</span></a>

                        </div>
                        <div class="watch">
                            <a href="https://www.youtube.com/watch?v=hXzcyx9V0xw&ab_channel=Pixar" target="_blank">
                                <i class="fa-solid fa-play"></i>
                                <p>Watch the trailer</p>
                            </a>
                        </div>

                    </div>

                    <img src="image/home img1.jpeg">

                </div>

            </div>
            <!-- home page movie 2 -->

            <div class="swiper-slide">

                <div class="image">

                    <div class="black">

                        <h1>Barbie</h1>
                        <div class="star">
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                            <!-- <i class="fa-solid fa-star-half-stroke"></i> -->
                            <i class="fa-regular fa-star"></i>
                        </div>
                        <p>
                            Barbie and Ken are having the time of their lives in the colorful and
                            seemingly perfect world of Barbie Land. However, when they get a chance
                            to go to the real world, they soon discover the joys and perils of living
                            among humans.
                        </p>
                        <div class="genre">

                            <a href="#" class="category">Comedy</a>
                            <a href="#" class="category">Romance</a>
                            <a href="#" class="category"><span>4K</span></a>

                        </div>
                        <div class="watch">
                            <a href="https://www.youtube.com/watch?v=pBk4NYhWNMM&ab_channel=WarnerBros.Pictures"
                                target="_blank">
                                <i class="fa-solid fa-play"></i>
                                <p>watch the trailer</p>
                        </div>

                    </div>

                    <img src="image/home img22.jpg">

                </div>

            </div>

            <!-- home page movie 3 -->
            <div class="swiper-slide">

                <div class="image">

                    <div class="black">

                        <h1>Hereditary</h1>
                        <div class="star">
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-regular fa-star"></i>
                        </div>
                        <p>
                            After her mother passes away, Annie and the rest of the family
                            are grief-stricken. Soon, strange things start occurring and
                            the horrifying truth about Annie's ancestry begins to come to
                            light.
                        </p>
                        <div class="genre">

                            <a href="#" class="category">Horror</a>
                            <a href="#" class="category">Indie</a>
                            <a href="#" class="category"><span>4K</span></a>

                        </div>
                        <div class="watch">
                            <a href="https://www.youtube.com/watch?v=V6wWKNij_1M&ab_channel=A24" target="_blank">
                                <i class="fa-solid fa-play"></i>
                                <p>watch the trailer</p>
                        </div>

                    </div>

                    <img src="image/home img3.jpg">

                </div>

            </div>
            <!-- home page movie 4 -->

            <div class="swiper-slide">

                <div class="image">

                    <div class="black">

                        <h1>Meg 2: The Trench</h1>
                        <div class="star">
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star-half-stroke"></i>
                            <i class="fa-regular fa-star"></i>
                        </div>
                        <p>
                            Jonas Taylor leads a research team on an exploratory dive
                            into the deepest depths of the ocean. Their voyage spirals
                            into chaos when a malevolent mining operation threatens
                            their mission and forces them into a high-stakes battle
                            for survival.
                        </p>
                        <div class="genre">

                            <a href="#" class="category">Horror</a>
                            <a href="#" class="category">Adventure </a>
                            <a href="#" class="category"><span>4K</span></a>

                        </div>
                        <div class="watch">
                            <a href="https://www.youtube.com/watch?v=dG91B3hHyY4&ab_channel=WarnerBros.Pictures"
                                target="_blank">
                                <i class="fa-solid fa-play"></i>
                                <p>watch the trailer</p>
                        </div>


                    </div>

                    <img src="image/home img4.jpg">

                </div>

            </div>
            <!-- home page movie 5 -->

            <div class="swiper-slide">

                <div class="image">

                    <div class="black">

                        <h1>The Little Mermaid</h1>
                        <div class="star">
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star-half-stroke"></i>
                            <i class="fa-regular fa-star"></i>
                        </div>
                        <p>
                            The youngest of King Triton's daughters, Ariel is a beautiful
                            and spirited young mermaid with a thirst for adventure.
                            Longing to find out more about the world beyond the sea,
                            Ariel visits the surface and falls for the dashing Prince
                            Eric. Following her heart, she makes a deal with the evil
                            sea witch, Ursula, to experience life on land
                        </p>
                        <div class="genre">

                            <a href="#" class="category"> Musical</a>
                            <a href="#" class="category">Fantasy</a>
                            <a href="#" class="category"><span>4K</span></a>

                        </div>
                        <div class="watch">
                            <a href="https://www.youtube.com/watch?v=kpGo2_d3oYE&ab_channel=WaltDisneyStudios"
                                target="_blank">
                                <i class="fa-solid fa-play"></i>
                                <p>watch the trailer</p>
                        </div>

                    </div>

                    <img src="image/home img6.jpg">

                </div>

            </div>


        </div>
        <div class="swiper-button-next"></div>
        <div class="swiper-button-prev"></div>
        <div class="swiper-pagination"></div>
    </div>

    </section>







    <!-- js link -->
    <script src="script.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/swiper@9/swiper-bundle.min.js"></script>

    <!-- Initialize Swiper -->
    <script>
        var swiper = new Swiper(".mySwiper", {
            slidesPerView: 1,
            spaceBetween: 30,
            loop: true,
            pagination: {
                el: ".swiper-pagination",
                clickable: true,
            },
            navigation: {
                nextEl: ".swiper-button-next",
                prevEl: ".swiper-button-prev",
            },
        });
    </script>
</body>

</html>