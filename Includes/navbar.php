<style>
    body {
        margin: 0;
        padding: 0;
        overflow-x: hidden;
        width: 100%;
        min-height: 100vh;
        background: #eee;
    }

    #header {
        background: linear-gradient(120deg,
                rgba(28, 28, 28, 1) 0%,
                rgba(28, 28, 28, 1) 13%,
                rgba(183, 0, 0, 1) 13%,
                rgba(183, 0, 0, 1) 100%);
        z-index: 999;
        transition: all 0.5s;
    }

    #header.fixed-top {
        position: fixed;
        top: 0;
        width: 100%;
        background: linear-gradient(120deg,
                rgba(28, 28, 28, 0.95) 0%,
                rgba(28, 28, 28, 0.95) 13%,
                rgba(183, 0, 0, 0.95) 13%,
                rgba(183, 0, 0, 0.95) 100%);
        box-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.37);
    }

    .navbar {
        padding: 0;
    }

    .navbar ul {
        margin: 0;
        padding: 0;
        list-style: none;
        display: flex;
        flex-wrap: wrap;
        text-transform: uppercase;
    }

    .navbar a {
        display: flex;
        align-items: center;
        padding: 15px 10px;
        font-size: 14px;
        color: #fff;
        text-decoration: none;
        transition: 0.3s;
    }

    .navbar a:hover,
    .navbar .active {
        background: #cc1616;
        color: #fff;
    }

    .navbar .dropdown ul {
        display: block;
        position: absolute;
        top: calc(100% + 30px);
        left: 0;
        padding: 10px 0;
        background: #fff;
        opacity: 0;
        visibility: hidden;
        transition: 0.3s;
        box-shadow: 0 0 30px rgba(127, 137, 161, 0.25);
        z-index: 999;
    }

    .navbar .dropdown:hover>ul {
        opacity: 1;
        top: 100%;
        visibility: visible;
    }

    .navbar .dropdown ul li {
        position: relative;
        min-width: 200px;
    }

    .navbar .dropdown ul a {
        color: #191919;
        padding: 8px 16px;
    }

    .navbar .dropdown ul a:hover {
        background: #cc1616;
        color: #fff;
    }

    .navbar .dropdown ul .dropdown ul {
        top: 0;
        left: 100%;
        margin-left: 0;
    }

    /* For right-aligned submenus (when there's not enough space on the right) */
    .dropdown-menu-left {
        left: auto !important;
        right: 100% !important;
    }

    @media (max-width: 991px) {
        .navbar .dropdown ul .dropdown ul {
            position: static;
            left: 0;
            top: 0;
            box-shadow: none;
            margin-left: 15px;
        }
    }

    .navbar .dropdown ul .dropdown:hover>ul {
        display: block;
        opacity: 1;
        visibility: visible;
    }

    .mobile-nav-toggle {
        position: absolute;
        right: 20px;
        top: 50%;
        /* Centered by default */
        transform: translateY(-50%);
        z-index: 10001;
        font-size: 2rem;
        background: transparent;
        border: none;
        color: #fff;
    }

    @media (max-width: 991px) {
        .mobile-nav-toggle {
            display: block;
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 10001;
            background: transparent;
            border: none;
        }

        .mobile-nav-toggle.bi-x {
            margin-top: 30px !important;
            color: red;
        }

        .navbar ul {
            display: none;
        }

        .navbar-mobile {
            position: fixed;
            background: rgba(0, 0, 0, 0.9);
            top: 0;
            right: 0;
            left: 0;
            bottom: 0;
            z-index: 9999;
            display: flex;
            flex-direction: column;
            justify-content: flex-start;
            align-items: center;
            padding: 20px 0;
            width: 100%;
        }

        .navbar-mobile ul {
            display: block;
            background: #fff;
            padding: 10px 20px;
            overflow-y: auto;
            width: 100%;
            text-align: center;
        }

        .navbar-mobile a {
            color: #191919;
            padding: 10px 20px;
            width: 100%;
            text-align: center;
            display: block;
        }

        .navbar-mobile .dropdown ul {
            position: static;
            display: none;
            background: #fff;
            box-shadow: none;
            margin-left: 10px;
            width: 100%;
        }

        .navbar-mobile .dropdown .dropdown-active {
            display: block;
            opacity: 1;
            visibility: visible;
            position: relative;
            top: 0;
            left: 0;
            background: #fff;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.2);
        }

        .navbar-mobile .dropdown ul {
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.2);
        }
    }


    /* Ensure all nav links use flex in all screen sizes */
    .navbar a {
        display: flex !important;
        justify-content: space-between !important;
        align-items: center;
    }

    .navbar a i {
        margin-left: 8px;
    }

    @media (max-width: 991px) {
        .navbar ul li a {
            display: flex !important;
            justify-content: space-between !important;
            align-items: center;
        }

        .navbar ul li a i {
            margin-left: auto;
        }
    }
</style>
<!-- Topbar Start -->
<div class="topbar d-none d-md-block" style="
        background: linear-gradient(
          120deg,
          rgba(28, 28, 28, 1) 0%,
          rgba(28, 28, 28, 1) 27%,
          rgba(183, 0, 0, 1) 27%,
          rgba(183, 0, 0, 1) 100%
        );
      ">
    <nav class="navbar navbar-expand-lg py-1">
        <div class="container-fluid">
            <div class="logo">
                <a href="#" target="_blank"
                    class="fs-5 fw-bolder px-0 text-white bg-transparent text-decoration-none text-uppercase">Buddha
                    Group of Institution</a>
            </div>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
                aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav" style="padding-left: 120px">
                <ul>
                    <li class="dropdown dropdown-lg" data-for="0">
                        <a href="#"><span>Student Welfare</span> </a>
                        <ul></ul>
                    </li>
                    <li class="dropdown dropdown-lg" data-for="1">
                        <a href="#"><span>Human Resources</span> </a>
                        <ul></ul>
                    </li>
                    <li class="dropdown dropdown-lg" data-for="2">
                        <a href="#"><span>IIC</span> </a>
                        <ul></ul>
                    </li>
                    <li class="dropdown dropdown-lg" data-for="3">
                        <a href="#"><span>COE</span> </a>
                        <ul></ul>
                    </li>
                    <li class="dropdown dropdown-lg" data-for="4">
                        <a href="IQAC-meeting.php" target="_blank"><span>IQAC</span>
                        </a>
                        <ul></ul>
                    </li>
                    <li class="dropdown dropdown-lg" data-for="5">
                        <a href="https://events.bit.ac.in/incubator" target="_blank"><span>Startup & Entrepreneurship</span> </a>
                        <ul></ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
</div>

<!-- Topbar Ends -->
<!-- Middle Section Start -->
<!-- Desktop and Tablet View -->
<section class="middle" style="background-color: #ffffff">
    <div class="container py-4 d-none d-md-block">
        <div class="row">
            <div class="col-md-1 d-flex align-items-center justify-content-center">
                <a href="index.php">
                    <img src="Images/logo.png" style="height: 130px; width: auto;" />
                </a>
            </div>
            <div class="col-md-10 text-center w-head fw-bolder">
                <h2 class="w-tsh text-danger fw-bold">
                    Buddha Law College, GIDA, Gorakhpur
                </h2>
                <h2 class="w-tsh text-danger fw-bold">
                    बुद्धा लॉ कॉलेज, गीडा, गोरखपुर
                </h2>
                <h6 class="text-dark">
                    Approved by AICTE, New Delhi & Affiliated to Dr. A.P.J. Abdul
                    Kalam Technical University, Lucknow, Uttar Pradesh
                    <span class="bg-warning px-2 text-dark">College Code - 869
                    </span>
                </h6>
            </div>
            <div class="col-md-1 d-flex align-items-center justify-content-center">

                <a href="https://aktu.ac.in/" target="_blank">
                    <img src="Images/aktu.png" style="height: 130px; width: auto;" />
                </a>
            </div>
        </div>
    </div>

    <!-- Mobile View -->
    <div class="container py-2 d-block d-md-none text-center" style="background-color: #ffffff">
        <div class="row align-items-center">
            <div class="col-3">
                <a href="index.php">
                    <img src="Images/logo.png" class="img-fluid w-logo" style="max-width: 50px" />
                </a>
            </div>
            <div class="col-9 text-start">
                <h6 class="text-danger fw-bold m-0 text-center">
                    Buddha Law College, GIDA, Gorakhpur
                    <span class="bg-warning text-dark">&nbsp;Code-869&nbsp; </span>
                </h6>
            </div>
        </div>
    </div>
</section>
<!-- Middle Section Ends -->
<!-- Header -->
<header id="header" class="d-flex align-items-center py-2">
    <div class="container-fluid d-flex align-items-center justify-content-between">
        <div class="logo">
            <a href="https://www.bim.ac.in/index.php" target="_blank" data-bs-toggle="tooltip" data-bs-placement="top"
                class="text-decoration-none text-light fs-3 fw-bold" title="Buddha Group of Institutions">BGI</a>
        </div>
        <i class="bi bi-list mobile-nav-toggle d-lg-none"></i>
        <nav id="navbar" class="navbar">
            <ul>
                <li><a class="nav-link scrollto" href="Index.php">Home</a></li>

                <!-- ABOUT US -->
                <li class="dropdown">
                    <a href="#"><span>About Us</span> <i class="bi bi-chevron-down"></i></a>
                    <ul>
                        <li><a href="Affiliation.php">Affiliation</a></li>

                        <li><a href="vision-mission.php">Vision & Mission</a></li>
                        <li><a href="message.php">Message</a></li>
                       
                        <li><a href="MoU.php">MoU</a></li>
                        <li><a href="logo.php" target="_blank">BLC Logo</a></li>
                        <li><a href="gallery.php">Gallery</a></li>

                    </ul>
                </li>

                <!-- Admission -->
                <li class="dropdown">
                    <a href="#"><span>Admission</span><i class="bi bi-chevron-down"></i></a>
                    <ul>
                        <li><a href="courses.php">Courses</a></li>
                        <li><a href="fee.php" target="_blank">Fee Structure</a></li>
                        <li><a href="contact.php">Contact Us</a></li>
                    </ul>
                </li>


                <!-- HR -->
                <li class="dropdown">
                    <a href="#"><span>HR</span><i class="bi bi-chevron-down"></i></a>
                    <ul>
                        <li><a href="director.php" target="_blank">Director</a></li>
                        <li><a href="BOG.php" target="_blank">Board Of Governers</a></li>
                        <li><a href="college-committee.php">College Committee</a></li>
                        <li><a href="IQAC-meeting.php">IQAC Meeting</a></li>
                    </ul>
                </li>


                <!-- Academics -->
                <li class="dropdown">
                    <a href="#"><span>Academics</span><i class="bi bi-chevron-down"></i></a>
                    <ul>
                        <li><a href="College-Academic-calander-14-10-24.php" target="_blank">College Calendar</a></li>
                        <li><a href="University-Academic-Calander-2024-25.php" target="_blank">University Calendar</a></li>
                        <li><a href="LLB.php">LLB</a></li>
                        <li><a href="BALLB.php">BA LLB</a></li>
                    </ul>
                </li>


                <!-- PLACEMENT -->
                <li class="dropdown">
                    <a href="#"><span>Placement</span><i class="bi bi-chevron-down"></i></a>
                    <ul>
                        <li><a href="placement-cell.php">Overview</a></li>
                        <li><a href="Placement-policy.php" target="_blank">Placement Policy</a></li>
                    </ul>
                </li>

                <!-- EXAMINATION -->
                <li class="dropdown">
                    <a href="#"><span>Examination</span><i class="bi bi-chevron-down"></i></a>
                    <ul>
                        <li><a href="index.php" target="_blank">Examination Manual</a></li>
                        <li><a href="index.php">Examination Notices</a></li>
                        <li><a href="https://nad.digitallocker.gov.in/students" target="_blank">DigiLocker NAD</a></li>
                        <li><a href="https://erp.aktu.ac.in/" target="_blank">Degree/Migration</a></li>
                    </ul>
                </li>

                <!-- CAREERS -->
                <li class="dropdown">
                    <a href="#"><span>Careers</span><i class="bi bi-chevron-down"></i></a>
                    <ul>
                        <li><a href="index.php">Faculty Positions</a></li>
                        <li><a href="index.php">Non-Teaching Positions</a></li>
                    </ul>
                </li>




                <li><a class="nav-link scrollto" href="Contact.php"><i class="bx bxs-phone-call fs-3"></i></a></li>
            </ul>
            </li>
            </ul>
        </nav>
    </div>
</header>

<div class=" container-fluid bg-dark pt-2">
    <marquee id="m5" behavior="ALTERNATE" scrollamount="3" scrolldelay="0" scrollspeed="300" onmouseout="this.start();"
        onmouseover="this.stop();" style="border-width: 0px; border-style: solid; width: 100%;" class="p-0 m-0">
        <a id="Repeater_scroll_HyperLink1_0" class="w-txt-14 text-white me-5 text-decoration-none" href="Index.php">
            <img src="Images/new.gif" style="width: 22px" />
            2nd IEEE INTERNATIONAL CONFERENCE ON IoT, COMMUNICATION AND AUTOMATION TECHNOLOGY (ICICAT 2024)</a>



        &nbsp;
        <a id="Repeater_scroll_HyperLink1_0" class="w-txt-14 text-white me-5 text-decoration-none" href="#"
            target="_blank">SOCIETY RESOLUTION</a>


        &nbsp;
        <a id="Repeater_scroll_HyperLink1_1" class="w-txt-14 text-white me-5 text-decoration-none"
            href="https://forms.gle/RdxEuGGvtMzMszVk6" target="_blank">LOA AND EOA</a>

        <img id="Repeater_scroll_Image1_2" src="Images/new.gif" style="height:7px;width:22px;" />
        &nbsp;
        <a id="Repeater_scroll_HyperLink1_2" class="w-txt-14 text-white me-5 text-decoration-none"
            href="NewsContent/BIM_120624052153.pdf" target="_blank">WALK IN INTERVIEW FOR FACULTY POSITIONS</a>

    </marquee>

</div>
<!-- Scripts -->
<script>
    (function() {
        "use strict";

        const select = (el, all = false) =>
            all ? [...document.querySelectorAll(el)] : document.querySelector(el);

        const on = (type, el, listener, all = false) => {
            let selectEl = select(el, all);
            if (selectEl) {
                if (all)
                    selectEl.forEach((e) => e.addEventListener(type, listener));
                else selectEl.addEventListener(type, listener);
            }
        };

        const onscroll = (el, listener) =>
            el.addEventListener("scroll", listener);

        let header = select("#header");
        let headerOffset = header.offsetTop;

        const headerFixed = () => {
            if (window.scrollY >= headerOffset) header.classList.add("fixed-top");
            else header.classList.remove("fixed-top");
        };

        window.addEventListener("load", headerFixed);
        onscroll(document, headerFixed);

        on("click", ".mobile-nav-toggle", function() {
            select("#navbar").classList.toggle("navbar-mobile");
            this.classList.toggle("bi-list");
            this.classList.toggle("bi-x");
        });

        // Modified event listener to toggle the dropdown on mobile
        on(
            "click",
            ".navbar .dropdown > a, .navbar .dropdown .dropdown > a",
            function(e) {
                if (select("#navbar").classList.contains("navbar-mobile")) {
                    e.preventDefault();
                    const submenu = this.nextElementSibling;
                    const parentLi = this.parentElement;

                    // If the submenu is already open, close it
                    if (submenu && submenu.classList.contains("dropdown-active")) {
                        submenu.classList.remove("dropdown-active");
                    } else {
                        // Close all other submenus first
                        const siblings =
                            parentLi.parentElement.querySelectorAll(".dropdown-active");
                        siblings.forEach((el) => {
                            el.classList.remove("dropdown-active");
                        });

                        // Open the clicked submenu
                        if (submenu) {
                            submenu.classList.add("dropdown-active");

                            // Detect space and flip if needed
                            const submenuRect = submenu.getBoundingClientRect();
                            const windowWidth = window.innerWidth;

                            // Check if the submenu goes beyond the right edge of the window
                            if (submenuRect.right > windowWidth) {
                                submenu.classList.add("dropdown-menu-left");
                            } else {
                                submenu.classList.remove("dropdown-menu-left");
                            }
                        }
                    }
                }
            },
            true
        );

        // Optional: Handle hover on desktop to adjust submenu positioning
        on(
            "mouseenter",
            ".navbar .dropdown",
            function() {
                const submenu = this.querySelector("ul");
                if (submenu) {
                    const rect = submenu.getBoundingClientRect();
                    const windowWidth = window.innerWidth;

                    // Ensure submenu opens to the left if there's no space on the right
                    if (rect.right > windowWidth) {
                        submenu.classList.add("dropdown-menu-left");
                    } else {
                        submenu.classList.remove("dropdown-menu-left");
                    }
                }
            },
            true
        );
        window.addEventListener("scroll", function() {
            var mobileNavToggle = document.querySelector(".mobile-nav-toggle");

            if (window.scrollY > 0) {
                mobileNavToggle.style.marginTop = "8px"; // Change margin-top when scrolling
            } else {
                mobileNavToggle.style.marginTop = "70px"; // Default margin when at the top
            }
        });

    })();
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<script src="Includes/script.js"></script>
<!-- End Header -->