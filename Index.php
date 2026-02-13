<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Home - BLC</title>
    <link href="Includes/styles.css" rel="stylesheet" />
    <link rel="icon" type="image/x-icon" href="Images/logo.png">
    <?php include 'Includes/head_links.php' ?>
</head>

<body>
    <?php include 'Includes/navbar.php' ?>

    <!-- Carousel Start -->
    <div id="carouselExampleAutoplaying" class="carousel slide" data-bs-ride="carousel">
        <div class="carousel-inner">
            <div class="carousel-item active">
                <img src="Images/1.png" class="d-block w-100" alt="Law College Slide 1">
            </div>
            <div class="carousel-item">
                <img src="Images/5.png" class="d-block w-100" alt="Law College Slide 2">
            </div>
            <div class="carousel-item">
                <img src="Images/3.png" class="d-block w-100" alt="Law College Slide 3">
            </div>
            <div class="carousel-item">
                <img src="Images/2.png" class="d-block w-100" alt="Law College Slide 3">
            </div>
            <div class="carousel-item">
                <img src="Images/4 yl.png" class="d-block w-100" alt="Law College Slide 3">
            </div>
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleAutoplaying" data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Previous</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleAutoplaying" data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Next</span>
        </button>
    </div>
    <!-- Carousel Ends -->

    <!-- About Buddha Law College Start -->
    <div class="container-fluid py-5">
    <div class="row align-items-center">
        <!-- Image First on Mobile -->
        <div class="col-md-4 sm-12 d-flex justify-content-center order-1 order-md-2" data-aos="fade-up" data-aos-delay="300">
            <img src="images/blc logo.png" class="img-fluid" alt="BLC Logo" style="max-height: 250px;">
        </div>

        <!-- Text Second on Mobile -->
        <div class="col-md-8 sm-12 order-2 order-md-1">
            <h3 class="fw-bold px-md-3" data-aos="fade-up" data-aos-delay="300">
                BLC : YOUR GATEWAY TO THE WORLD OF JUSTICE AND ADVOCACY
            </h3>
            <p style="text-align: justify;" class="py-3 px-md-3" data-aos="fade-up" data-aos-delay="400">
                Buddha Law College (BLC), affiliated to [University Name] and approved by the Bar Council of India, is committed to delivering excellence in legal education. Our programs are structured to cultivate critical thinking, strong ethical values, and professional competence among students, enabling them to become impactful legal professionals, judicial officers, and policy leaders.
                <br><br>
                The college hosts a vibrant academic environment with moot court halls, legal research cells, legal aid clinics, and seminars that encourage practical learning. BLC envisions contributing to the nation by preparing students not only for courtrooms but also for leadership roles in public policy, NGOs, corporate legal departments, and international legal forums.
            </p>
            <hr>
        </div>
    </div>
</div>


    <!-- About Ends -->


    <!-- News And Event Start -->
    <section class="card shadow border-0">
        <div class="row py-4">
            <!-- Left Tab Section (News and Events) -->
            <div class="col-md-6 col-12 px-md-4" data-aos="fade-up" data-aos-delay="300">
                <nav>
                    <div class="nav nav-tabs text-uppercase d-flex bd-highlight" id="nav-tab" role="tablist">
                        <button class="nav-link flex-fill col active" onclick="openTabLeft(event, 'news')"
                            id="defaultOpenLeft">News</button>
                        <button class="nav-link flex-fill col" onclick="openTabLeft(event, 'events')">Latest
                            Events</button>
                    </div>
                </nav>

                <!-- News Tab Content -->
                <div id="news" class="tabcontent-left"
                    style="background-color: #f3f3f3; height: 230px; overflow: hidden; border:1px solid #b4b4b4;">
                    <marquee behavior="sliding" direction="up" scrollamount="2" onmouseout="this.start();"
                        onmouseover="this.stop();">
                        <ul class="slid" style="list-style-type: none; padding: 0; margin: 0;">
                            <li
                                style="background: linear-gradient(to bottom, white, whitesmoke); padding: 10px; margin-bottom: 5px; border-radius: 5px;">
                                <h6>International Conference</h6>
                                <a class="text-decoration-none" href="events&news/22.pdf" class="text-decoration-none"
                                    target="_blank">
                                    <p>International Conference held on 21-22 April 2022</p>
                                </a>
                            </li>
                            <li
                                style="background: linear-gradient(to bottom, white, whitesmoke); padding: 10px; margin-bottom: 5px; border-radius: 5px;">
                                <h6>IITB-AICTE</h6>
                                <a class="text-decoration-none" href="events&news/IITB-AICTE_Mapathon_poster.pdf"
                                    download>
                                    <p>Invitation to participate in IITB-AICTE Mapathon</p>
                                </a>
                            </li>
                            <li
                                style="background: linear-gradient(to bottom, white, whitesmoke); padding: 10px; margin-bottom: 5px; border-radius: 5px;">
                                <h6>AICTE-PG Scholarship</h6>
                                <a class="text-decoration-none" href="events&news/Notification for PG schoalrsip.pdf"
                                    download>
                                    <p>Extension of last date of submission of PG Scholarship</p>
                                </a>
                            </li>
                            <li
                                style="background: linear-gradient(to bottom, white, whitesmoke); padding: 10px; margin-bottom: 5px; border-radius: 5px;">
                                <h6>IIT Kanpur</h6>
                                <a class="text-decoration-none" href="events&news/brochure.pdf" download>
                                    <p>Surge-2022 Internship Program</p>
                                </a>
                            </li>
                            <li
                                style="background: linear-gradient(to bottom, white, whitesmoke); padding: 10px; margin-bottom: 5px; border-radius: 5px;">
                                <h6>Mechlin Technologies</h6>
                                <a class="text-decoration-none" href="events&news/mechlin_hiring.pdf">
                                    <p>Hiring opportunity for B.Tech</p>
                                </a>
                            </li>
                        </ul>
                    </marquee>
                </div>

                <!-- Events Tab Content -->
                <div id="events" class="tabcontent-left"
                    style="display:none; background-color: #f3f3f3; height: 230px; overflow: hidden; border:1px solid #b4b4b4;">
                    <marquee behavior="sliding" direction="up" scrollamount="2" onmouseout="this.start();"
                        onmouseover="this.stop();">
                        <ul class="slid" style="list-style-type: none; padding: 0; margin: 0;">
                            <li
                                style="background: linear-gradient(to bottom, white, whitesmoke); padding: 10px; margin-bottom: 5px; border-radius: 5px;">
                                <h6>IIT Kanpur</h6>
                                <a href="events&news/brochure.pdf" download>
                                    <p>Surge-2022 Internship Program</p>
                                </a>
                            </li>
                            <!-- Additional items... -->
                        </ul>
                    </marquee>
                </div>
            </div>

            <script>
                function openTabLeft(evt, tabName) {
                    var i, tabcontent, tablinks;

                    // Hide all tab contents for the left section
                    tabcontent = document.getElementsByClassName("tabcontent-left");
                    for (i = 0; i < tabcontent.length; i++) {
                        tabcontent[i].style.display = "none";
                    }

                    // Remove active class from all tabs for the left section
                    tablinks = document.querySelectorAll("#nav-tab button");
                    tablinks.forEach(link => link.classList.remove("active"));

                    // Show the current tab and add "active" class to the clicked button
                    document.getElementById(tabName).style.display = "block";
                    evt.currentTarget.classList.add("active");
                }

                // Automatically open the "News" tab by default on the left
                document.getElementById("defaultOpenLeft").click();
            </script>
            <!-- Right Tab Section (Student, Admission, Other) -->
            <div class="col-md-6 col-12 mt-md-0 mt-4 px-md-4" data-aos="fade-up" data-aos-delay="400">
                <nav>
                    <div class="nav nav-tabs text-uppercase d-flex bd-highlight" id="nav-tab-right" role="tablist">
                        <button class="nav-link flex-fill col active" onclick="openTabRight(event, 'student')"
                            id="defaultOpenRight">Student</button>
                        <button class="nav-link flex-fill col"
                            onclick="openTabRight(event, 'admission')">Admission</button>
                        <button class="nav-link flex-fill col" onclick="openTabRight(event, 'other')">Other</button>
                    </div>
                </nav>

                <!-- Student Tab Content -->
                <div id="student" class="tabcontent-right"
                    style="background-color: #f3f3f3; height: 230px; padding: 15px; border: 1px solid #b4b4b4;">
                    <p>Student information goes here.</p>
                </div>

                <!-- Admission Tab Content -->
                <div id="admission" class="tabcontent-right"
                    style="display: none; background-color: #f3f3f3; height: 230px; padding: 15px; border: 1px solid #b4b4b4;">
                    <p>Admission details go here.</p>
                </div>

                <!-- Other Tab Content -->
                <div id="other" class="tabcontent-right"
                    style="display: none; background-color: #f3f3f3; height: 230px; padding: 15px; border: 1px solid #b4b4b4;">
                    <p>Other information goes here.</p>
                </div>
            </div>

            <script>
                function openTabRight(evt, tabName) {
                    var i, tabcontent, tablinks;

                    // Hide all tab contents for the right section
                    tabcontent = document.getElementsByClassName("tabcontent-right");
                    for (i = 0; i < tabcontent.length; i++) {
                        tabcontent[i].style.display = "none";
                    }

                    // Remove active class from all tabs for the right section
                    tablinks = document.querySelectorAll("#nav-tab-right button");
                    tablinks.forEach(link => link.classList.remove("active"));

                    // Show the selected tab and add "active" class to the clicked button
                    document.getElementById(tabName).style.display = "block";
                    evt.currentTarget.classList.add("active");
                }

                // Automatically open the "Student" tab by default on the right
                document.getElementById("defaultOpenRight").click();
            </script>
        </div>

    </section>
    <!-- News and event ends -->

    <!-- Social Engagement Start -->
    <section style="background-color: #fefefe;">
        <div class="container">
            <h1 class="text-center py-4 text-uppercase" data-aos="fade-up" data-aos-delay="300">Social Engagement</h1>
            <div class="row g-3 pb-4 mt-3">
                <!-- Facebook -->
                <div class="col-md-4 col-12 d-flex justify-content-center" data-aos="fade-up" data-aos-delay="300">
                    <a href="https://www.facebook.com/bihmgkp/" target="_blank" style="text-decoration: none; color: inherit; width: 100%;">
                        <div class="card shadow text-start" style="height: 300px;">
                            <div class="btn text-light py-2" style="background-color:#1877F2;">Facebook</div>
                            <div class="card-body d-flex align-items-center justify-content-center">
                                <p class="text-center">Follow us on Facebook for legal news and campus activities.</p>
                            </div>
                        </div>
                    </a>
                </div>
                <!-- YouTube -->
                <div class="col-md-4 col-12 d-flex justify-content-center" data-aos="fade-up" data-aos-delay="400">
                    <div class="card shadow text-start" style="height: 300px;">
                        <div class="btn text-light py-2" style="background-color:#FF0000;">YouTube</div>
                        <div class="card-body d-flex align-items-center justify-content-center">
                            <iframe width="100%" height="180" src="https://www.youtube.com/embed/S0SgWdR8kSs?autoplay=1&mute=1" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope;" allowfullscreen></iframe>
                        </div>
                    </div>
                </div>
                <!-- Instagram -->
                <div class="col-md-4 col-12 d-flex justify-content-center" data-aos="fade-up" data-aos-delay="500">
                    <a href="https://www.instagram.com/buddhalawcollege/" target="_blank" style="text-decoration: none; color: inherit; width: 100%;">
                        <div class="card shadow text-start" style="height: 300px;">
                            <div class="btn text-light py-2" style="background-color:#E4405F;">Instagram</div>
                            <div class="card-body d-flex align-items-center justify-content-center">
                                <p class="text-center">See behind-the-scenes life at BLC on Instagram.</p>
                            </div>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </section>
    <!-- Social Engagement Ends -->



    <?php include 'Includes/footer.php' ?>
    <?php include 'Includes/body_links.php' ?>


</body>

</html>