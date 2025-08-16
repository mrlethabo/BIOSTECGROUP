<!DOCTYPE html>
<html lang="en">

    <head>
        <meta charset="utf-8">
        <title>BiostecGroup - WeFix, WeBuy</title>
        <meta content="width=device-width, initial-scale=1.0" name="viewport">
        <meta content="" name="keywords">
        <meta content="" name="description">
        <link href="img/LOGO2.png" rel="icon">
        <link href="img/LOGO2.png" rel="apple-touch-icon">

        <!-- Google Web Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Lato:ital,wght@0,400;0,700;0,900;1,400;1,700;1,900&family=Montserrat:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet"> 

        <!-- Icon Font Stylesheet -->
        <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.15.4/css/all.css"/>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

        <!-- Libraries Stylesheet -->
        <link href="lib/animate/animate.min.css" rel="stylesheet">
        <link href="lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">


        <!-- Customized Bootstrap Stylesheet -->
        <link href="css/bootstrap.min.css" rel="stylesheet">

        <!-- Template Stylesheet -->
        <link href="css/style.css" rel="stylesheet">
    </head>

    <body>

        <!-- Spinner Start -->
        <div id="spinner" class="show bg-white position-fixed translate-middle w-100 vh-100 top-50 start-50 d-flex align-items-center justify-content-center">
            <div class="spinner-border text-primary" style="width: 3rem; height: 3rem;" role="status">
                <span class="sr-only">Loading...</span>
            </div>
        </div>
        <!-- Spinner End -->

        <!-- Topbar Start -->
        <div class="container-fluid topbar bg-secondary d-none d-xl-block w-100">
            <div class="container">
                <div class="row gx-0 align-items-center" style="height: 45px;">
                    <div class="col-lg-6 text-center text-lg-start mb-lg-0">
                        <div class="d-flex flex-wrap">
                            <a href="https://maps.app.goo.gl/qhRXkEynM2DjiLdr9" class="text-muted me-4"><i class="fas fa-map-marker-alt text-primary me-2"></i>Find A Location</a>
                            <a href="tel:+27612636912" class="text-muted me-4"><i class="fas fa-phone-alt text-primary me-2"></i>+27 61 263 6912</a>
                            <a href="mailto:info@biosetcgroup.co.za" class="text-muted me-0"><i class="fas fa-envelope text-primary me-2"></i>info@biostecgroup.co.za</a>
                        </div>
                    </div>
                    <div class="col-lg-6 text-center text-lg-end">
                        <div class="d-flex align-items-center justify-content-end">
                            <a href="https://www.facebook.com/@BiostecGroup201" class="btn btn-light btn-sm-square rounded-circle me-3"><i class="fab fa-facebook-f"></i></a>
                            <a href="#" class="btn btn-light btn-sm-square rounded-circle me-3"><i class="fab fa-twitter"></i></a>
                            <a href="https://www.instagram.com/biostecgroup.rsa/" class="btn btn-light btn-sm-square rounded-circle me-3"><i class="fab fa-instagram"></i></a>
                            <a href="https://www.linkedin.com/in/mahlatse-mashigo-3ab097164/" class="btn btn-light btn-sm-square rounded-circle me-0"><i class="fab fa-linkedin-in"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Topbar End -->

        <!-- Navbar & Hero Start -->
        <div class="container-fluid nav-bar sticky-top px-0 px-lg-4 py-1 py-lg-0">
            <div class="container">
                <nav class="navbar navbar-expand-lg navbar-light">
                    
                        <h1><img src="img/Biostec_logo.png" alt="Logo" style="height: 100px; width: auto;"></h1>                          
                        <!-- <img src="img/logo.png" alt="Logo"> -->
               
                    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
                        <span class="fa fa-bars"></span>
                    </button>
                    <div class="collapse navbar-collapse" id="navbarCollapse">
                        <div class="navbar-nav mx-auto py-0">
                            <a href="index.php" class="nav-item nav-link active">Home</a>
                            <a href="about.php" class="nav-item nav-link">About</a>
                            <a href="service.php" class="nav-item nav-link">Service</a>
                            <a href="contact.php" class="nav-item nav-link">Contact</a>
                        </div>
                        <a href="marketing.php" class="btn btn-primary rounded-pill py-2 px-4">Digital Marketing</a>
                    </div>
                </nav>
            </div>
        </div>
        <!-- Navbar & Hero End -->

   <!-- Carousel Start -->
<div class="header-carousel">
    <div id="carouselId" class="carousel slide" data-bs-ride="carousel" data-bs-interval="false">
        <ol class="carousel-indicators">
            <li data-bs-target="#carouselId" data-bs-slide-to="0" class="active" aria-current="true" aria-label="First slide"></li>
            <li data-bs-target="#carouselId" data-bs-slide-to="1" aria-label="Second slide"></li>
        </ol>
        <div class="carousel-inner" role="listbox">
            <div class="carousel-item active">
                <img src="img/laptop1.webp" class="img-fluid w-100" alt="First slide" />
                <div class="carousel-caption">
                    <div class="container py-4">
                        <div class="row g-5">
                            <div class="col-lg-6 fadeInLeft animated" data-animation="fadeInLeft" data-delay="1s" style="animation-delay: 1s;">
                                <div class="bg-secondary rounded p-5">
                                    <h4 class="text-white mb-4">Book Your Laptop Repair Appointment</h4>
                                    <form action="includes/reservations.php" method="post">
                                        <div class="row g-3">
                                            <!-- Name Field -->
                                            <div class="col-12">
                                                <label for="name" class="form-label text-white">Full Name</label>
                                                <input type="text" class="form-control" id="name" name="name" placeholder="Enter your name" required>
                                            </div>

                                            <!-- Email Field -->
                                            <div class="col-12">
                                                <label for="email" class="form-label text-white">Email Address</label>
                                                <input type="email" class="form-control" id="email" name="email" placeholder="Enter your email" required>
                                            </div>

                                            <!-- Phone Number Field -->
                                            <div class="col-12">
                                                <label for="phone" class="form-label text-white">Phone Number</label>
                                                <input type="text" class="form-control" id="phone" name="phone" placeholder="Enter your phone number" required>
                                            </div>

                                            <!-- Laptop Brand Selection -->
<div class="col-12">
    <label for="laptopBrand" class="form-label text-white">Select Laptop Brand</label>
    <select class="form-select" id="laptopBrand" name="laptopBrand" aria-label="Laptop brand selection" required>
        <option selected disabled>Choose your laptop brand</option>
        <option value="apple">Apple</option>
        <option value="dell">Dell</option>
        <option value="hp">HP</option>
        <option value="lenovo">Lenovo</option>
        <option value="acer">Acer</option>
        <option value="asus">Asus</option>
        <option value="msi">MSI</option>
        <option value="toshiba">Toshiba</option>
        <option value="razer">Razer</option>
        <option value="samsung">Samsung</option>
        <!-- Additional brands can be added here -->
    </select>
</div>


                                            <!-- Pickup Date and Time -->
                                            <div class="col-12">
                                                <label for="pickupDate" class="form-label text-white">Drop-Off Date & Time</label>
                                                <div class="input-group">
                                                    <span class="input-group-text bg-light text-body"><i class="fas fa-calendar-alt"></i></span>
                                                    <input class="form-control" type="date" id="pickupDate" name="pickupDate" required>
                                                    <select class="form-select ms-3" id="pickupTime" name="pickupTime" aria-label="Pick-up time selection" required>
                                                        <option selected>9:00AM</option>
                                                        <option value="1">10:00AM</option>
                                                        <option value="1">11:00AM</option>
                                                        <option value="1">12:00PM</option>
                                                        <option value="1">13:00PM</option>
                                                        <option value="1">14:00PM</option>
                                                        <option value="1">15:00PM</option>
                                                        <option value="1">16:00PM</option>
                                                        <!-- Additional time slots... -->
                                                    </select>
                                                </div>
                                            </div>

                                            <!-- Submit Button -->
                                            <div class="col-12">
                                                <button type="submit" class="btn btn-light w-100 py-2">Reserve Repair Appointment</button>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>

                            <!-- Promotional Section -->
                            <div class="col-lg-6 d-none d-lg-flex fadeInRight animated" data-animation="fadeInRight" data-delay="1s" style="animation-delay: 1s;">
                                <div class="text-start">
                                    <h1 class="display-5 text-white">Refer a Friend and Get 10% Off!</h1>
                                    <p>Get quality service for your laptop repairs with BiostecGroup. Contact us today!</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Additional slides can go here -->
        </div>
    </div>
</div>
<!-- Carousel End -->



        <!-- Features Start -->
<div class="container-fluid feature py-5">
    <div class="container py-5">
        <div class="text-center mx-auto pb-5 wow fadeInUp" data-wow-delay="0.1s" style="max-width: 800px;">
            <h1 class="display-5 text-capitalize mb-3">Key <span class="text-primary">Features</span> of Biostec Group</h1>
            <p class="mb-0">At Biostec Group, we specialize in providing top-quality second-hand laptops at affordable prices and expert repair services, ensuring exceptional value and reliability for our customers.</p>
        </div>
        <div class="row g-4 align-items-center">
            <div class="col-xl-4">
                <div class="row gy-4 gx-0">
                    <div class="col-12 wow fadeInUp" data-wow-delay="0.1s">
                        <div class="feature-item">
                            <div class="feature-icon">
                                <span class="fa fa-laptop fa-2x"></span>
                            </div>
                            <div class="ms-4">
                                <h5 class="mb-3">Quality Second-Hand Laptops</h5>
                                <p class="mb-0">Our laptops are meticulously selected and tested to ensure high quality and performance, providing you with premium options at reasonable prices.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 wow fadeInUp" data-wow-delay="0.3s">
                        <div class="feature-item">
                            <div class="feature-icon">
                                <span class="fa fa-wrench fa-2x"></span>
                            </div>
                            <div class="ms-4">
                                <h5 class="mb-3">Specialized Repair Services</h5>
                                <p class="mb-0">Our skilled technicians offer expert repair services for laptops, handling everything from hardware upgrades to software troubleshooting.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-12 col-xl-4 wow fadeInUp" data-wow-delay="0.2s">
                <img src="img/laptops.png" class="img-fluid w-100" style="object-fit: cover;" alt="Feature Image">
            </div>
            <div class="col-xl-4">
                <div class="row gy-4 gx-0">
                    <div class="col-12 wow fadeInUp" data-wow-delay="0.1s">
                        <div class="feature-item justify-content-end">
                            <div class="text-end me-4">
                                <h5 class="mb-3">Affordable Solutions</h5>
                                <p class="mb-0">We believe in quality at an affordable price, giving our customers great value without compromising on performance and durability.</p>
                            </div>
                            <div class="feature-icon">
                                <span class="fa fa-tag fa-2x"></span>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 wow fadeInUp" data-wow-delay="0.3s">
                        <div class="feature-item justify-content-end">
                            <div class="text-end me-4">
                                <h5 class="mb-3">Convenient Service</h5>
                                <p class="mb-0">With our pick-up and drop-off options, we make it easy for you to access our quality repair services and get your device back on track quickly.</p>
                            </div>
                            <div class="feature-icon">
                                <span class="fa fa-truck fa-2x"></span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Features End -->


       <!-- About Start -->
<div class="container-fluid overflow-hidden about py-5">
    <div class="container py-5">
        <div class="row g-5">
            <div class="col-xl-6 wow fadeInLeft" data-wow-delay="0.2s">
                <div class="about-item">
                    <div class="pb-5">
                        <h1 class="display-5 text-capitalize">About <span class="text-primary">Biostec Group</span></h1>
                        <p class="mb-0">Biostec Group is dedicated to providing quality, affordable second-hand laptops that meet a variety of needs, along with expert repair services. Our commitment to excellence and customer satisfaction drives everything we do.</p>
                    </div>
                    <div class="row g-4">
                        <div class="col-lg-6">
                            <div class="about-item-inner border p-4">
                                <div class="about-icon mb-4">
                                    <img src="img/about-icon-1.png" class="img-fluid w-50 h-50" alt="Icon">
                                </div>
                                <h5 class="mb-3">Our Vision</h5>
                                <p class="mb-0">To be the go-to provider of reliable, affordable, and high-quality refurbished laptops, with customer service that stands out.</p>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="about-item-inner border p-4">
                                <div class="about-icon mb-4">
                                    <img src="img/about-icon-2.png" class="img-fluid h-50 w-50" alt="Icon">
                                </div>
                                <h5 class="mb-3">Our Mission</h5>
                                <p class="mb-0">Empowering individuals and businesses by delivering quality refurbished laptops and specialized repair services they can trust.</p>
                            </div>
                        </div>
                    </div>
                    <p class="text-item my-4">With years of experience in the tech industry, Biostec Group understands the importance of accessible technology. We aim to make it easy and affordable for everyone to own a reliable laptop.</p>
                    <div class="row g-4">
                        <div class="col-lg-6">
                            <div class="text-center rounded bg-secondary p-4">
                                <h1 class="display-6 text-white">9</h1>
                                <h5 class="text-light mb-0">Years of Experience</h5>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="rounded">
                                <p class="mb-2"><i class="fa fa-check-circle text-primary me-1"></i> Quality Refurbished Laptops</p>
                                <p class="mb-2"><i class="fa fa-check-circle text-primary me-1"></i> Expert Repair Services</p>
                                <p class="mb-2"><i class="fa fa-check-circle text-primary me-1"></i> Competitive Pricing</p>
                                <p class="mb-0"><i class="fa fa-check-circle text-primary me-1"></i> Customer Satisfaction Focused</p>
                            </div>
                        </div>
                        <div class="col-lg-5 d-flex align-items-center">
                            <a href="#" class="btn btn-primary rounded py-3 px-5">More About Us</a>
                        </div>
                        <div class="col-lg-7">
                            <div class="d-flex align-items-center">
                                <img src="img/founder.jpeg" class="img-fluid rounded-circle border border-4 border-secondary" style="width: 150px; height: 150px;" alt="Image">
                                <div class="ms-4">
                                    <h4>Mahlatse Seroba</h4>
                                    <p class="mb-0">Biostec Group Founder</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-6 wow fadeInRight" data-wow-delay="0.2s">
                <div class="about-img">
                    <div class="img-1">
                        <img src="img/repair1.png" class="img-fluid rounded h-100 w-100" alt="">
                    </div>
                    <div class="img-2">
                        <img src="img/repair2.jpg" class="img-fluid rounded w-100" alt="">
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- About End -->

<!-- Fact Counter -->
<div class="container-fluid counter bg-secondary py-5">
    <div class="container py-5">
        <div class="row g-5">
            <div class="col-md-6 col-lg-6 col-xl-3 wow fadeInUp" data-wow-delay="0.1s">
                <div class="counter-item text-center">
                    <div class="counter-item-icon mx-auto">
                        <i class="fas fa-thumbs-up fa-2x"></i>
                    </div>
                    <div class="counter-counting my-3">
                        <span class="text-white fs-2 fw-bold" data-toggle="counter-up">829</span>
                        <span class="h1 fw-bold text-white">+</span>
                    </div>
                    <h4 class="text-white mb-0">Happy Clients</h4>
                </div>
            </div>
            <div class="col-md-6 col-lg-6 col-xl-3 wow fadeInUp" data-wow-delay="0.3s">
                <div class="counter-item text-center">
                    <div class="counter-item-icon mx-auto">
                        <i class="fas fa-laptop fa-2x"></i>
                    </div>
                    <div class="counter-counting my-3">
                        <span class="text-white fs-2 fw-bold" data-toggle="counter-up">1500</span>
                        <span class="h1 fw-bold text-white">+</span>
                    </div>
                    <h4 class="text-white mb-0">Laptops Repaired</h4>
                </div>
            </div>
            <div class="col-md-6 col-lg-6 col-xl-3 wow fadeInUp" data-wow-delay="0.5s">
                <div class="counter-item text-center">
                    <div class="counter-item-icon mx-auto">
                        <i class="fas fa-star fa-2x"></i>
                    </div>
                    <div class="counter-counting my-3">
                        <span class="text-white fs-2 fw-bold" data-toggle="counter-up">127</span>
                        <span class="h1 fw-bold text-white">+</span>
                    </div>
                    <h4 class="text-white mb-0">Trusted Partners</h4>
                </div>
            </div>
            <div class="col-md-6 col-lg-6 col-xl-3 wow fadeInUp" data-wow-delay="0.7s">
                <div class="counter-item text-center">
                    <div class="counter-item-icon mx-auto">
                        <i class="fas fa-cog fa-2x"></i>
                    </div>
                    <div class="counter-counting my-3">
                        <span class="text-white fs-2 fw-bold" data-toggle="counter-up">5000</span>
                        <span class="h1 fw-bold text-white">+</span>
                    </div>
                    <h4 class="text-white mb-0">Parts Replaced</h4>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Fact Counter -->

<!-- Services Start -->
<div class="container-fluid service py-5">
    <div class="container py-5">
        <div class="text-center mx-auto pb-5 wow fadeInUp" data-wow-delay="0.1s" style="max-width: 800px;">
            <h1 class="display-5 text-capitalize mb-3">Our <span class="text-primary">Services</span></h1>
            <p class="mb-0">At Biostec Group, we offer a wide range of services that ensure you have access to high-quality laptops and excellent support for all your tech needs.</p>
        </div>
        <div class="row g-4">
            <div class="col-md-6 col-lg-4 wow fadeInUp" data-wow-delay="0.1s">
                <div class="service-item p-4">
                    <div class="service-icon mb-4">
                        <i class="fa fa-laptop fa-2x"></i>
                    </div>
                    <h5 class="mb-3">Second-Hand Laptops</h5>
                    <p class="mb-0">Affordable, high-quality, and tested laptops suitable for work, study, and leisure.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4 wow fadeInUp" data-wow-delay="0.3s">
                <div class="service-item p-4">
                    <div class="service-icon mb-4">
                        <i class="fa fa-tools fa-2x"></i>
                    </div>
                    <h5 class="mb-3">Laptop Repairs</h5>
                    <p class="mb-0">Expert repair services to get your laptop back to peak performance.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4 wow fadeInUp" data-wow-delay="0.5s">
                <div class="service-item p-4">
                    <div class="service-icon mb-4">
                        <i class="fa fa-exchange-alt fa-2x"></i>
                    </div>
                    <h5 class="mb-3">Parts Replacement</h5>
                    <p class="mb-0">Quality parts to replace worn-out or damaged laptop components.</p>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Services End -->

        <!-- Laptop Categories Start -->
<div class="container-fluid categories pb-5">
    <div class="container pb-5">
        <div class="text-center mx-auto pb-5 wow fadeInUp" data-wow-delay="0.1s" style="max-width: 800px;">
            <h1 class="display-5 text-capitalize mb-3">Laptop <span class="text-primary">Categories</span></h1>
            <p class="mb-0">Explore our range of quality second-hand laptops, ideal for all your business, gaming, and personal needs. Discover top models and specifications to meet every demand.</p>
        </div>
        <div class="categories-carousel owl-carousel wow fadeInUp" data-wow-delay="0.1s">

            <!-- Business Laptop -->
            <div class="categories-item p-4">
                <div class="categories-item-inner">
                    <div class="categories-img rounded-top">
                        <img src="img/laptop-1.png" class="img-fluid w-100 rounded-top" alt="Dell Latitude 7400">
                    </div>
                    <div class="categories-content rounded-bottom p-4">
                        <h4>Dell Latitude 7400</h4>
                        <div class="categories-review mb-4">
                            <div class="me-3">4.6 Review</div>
                            <div class="d-flex justify-content-center text-secondary">
                                <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star-half-alt text-body"></i>
                            </div>
                        </div>
                        <p class="mb-4"><strong>Specs:</strong> 8GB RAM, Intel Core i5, 256GB SSD, 14” Full HD, Windows 10 Pro</p>
                        <a href="#" class="btn btn-primary rounded-pill d-flex justify-content-center py-3">View Details</a>
                    </div>
                </div>
            </div>

            <!-- Gaming Laptop -->
            <div class="categories-item p-4">
                <div class="categories-item-inner">
                    <div class="categories-img rounded-top">
                        <img src="img/laptop-2.jpg" class="img-fluid w-100 rounded-top" alt="Asus ROG Zephyrus G15">
                    </div>
                    <div class="categories-content rounded-bottom p-4">
                        <h4>Asus ROG Zephyrus G15</h4>
                        <div class="categories-review mb-4">
                            <div class="me-3">4.8 Review</div>
                            <div class="d-flex justify-content-center text-secondary">
                                <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                            </div>
                        </div>
                        <p class="mb-4"><strong>Specs:</strong> 16GB RAM, AMD Ryzen 7, 1TB SSD, NVIDIA GeForce GTX 1660Ti, 15.6” Full HD</p>
                        <a href="#" class="btn btn-primary rounded-pill d-flex justify-content-center py-3">View Details</a>
                    </div>
                </div>
            </div>

            <!-- General-Purpose Laptop -->
            <div class="categories-item p-4">
                <div class="categories-item-inner">
                    <div class="categories-img rounded-top">
                        <img src="img/laptop-3.jpeg" class="img-fluid w-100 rounded-top" alt="HP Spectre x360">
                    </div>
                    <div class="categories-content rounded-bottom p-4">
                        <h4>HP Spectre x360</h4>
                        <div class="categories-review mb-4">
                            <div class="me-3">4.7 Review</div>
                            <div class="d-flex justify-content-center text-secondary">
                                <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star-half-alt text-body"></i>
                            </div>
                        </div>
                        <p class="mb-4"><strong>Specs:</strong> 8GB RAM, Intel Core i7, 512GB SSD, 13.3” 4K Touchscreen, Windows 10</p>
                        <a href="#" class="btn btn-primary rounded-pill d-flex justify-content-center py-3">View Details</a>
                    </div>
                </div>
            </div>

            <!-- Ultrabook -->
            <div class="categories-item p-4">
                <div class="categories-item-inner">
                    <div class="categories-img rounded-top">
                        <img src="img/laptop-4.png" class="img-fluid w-100 rounded-top" alt="Lenovo ThinkPad X1 Carbon">
                    </div>
                    <div class="categories-content rounded-bottom p-4">
                        <h4>Lenovo ThinkPad X1 Carbon</h4>
                        <div class="categories-review mb-4">
                            <div class="me-3">4.9 Review</div>
                            <div class="d-flex justify-content-center text-secondary">
                                <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                            </div>
                        </div>
                        <p class="mb-4"><strong>Specs:</strong> 16GB RAM, Intel Core i7, 512GB SSD, 14” Full HD, Windows 10 Pro</p>
                        <a href="#" class="btn btn-primary rounded-pill d-flex justify-content-center py-3">View Details</a>
                    </div>
                </div>
            </div>

            <!-- Budget Laptop -->
            <div class="categories-item p-4">
                <div class="categories-item-inner">
                    <div class="categories-img rounded-top">
                        <img src="img/laptop-5.png" class="img-fluid w-100 rounded-top" alt="Acer Aspire 5">
                    </div>
                    <div class="categories-content rounded-bottom p-4">
                        <h4>Acer Aspire 5</h4>
                        <div class="categories-review mb-4">
                            <div class="me-3">4.3 Review</div>
                            <div class="d-flex justify-content-center text-secondary">
                                <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star text-body"></i>
                            </div>
                        </div>
                        <p class="mb-4"><strong>Specs:</strong> 8GB RAM, Intel Core i5, 256GB SSD, 15.6” Full HD, Windows 10</p>
                        <a href="#" class="btn btn-primary rounded-pill d-flex justify-content-center py-3">View Details</a>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>
<!-- Laptop Categories End -->


       <!-- Laptop Purchase Steps Start -->
<div class="container-fluid steps py-5">
    <div class="container py-5">
        <div class="text-center mx-auto pb-5 wow fadeInUp" data-wow-delay="0.1s" style="max-width: 800px;">
            <h1 class="display-5 text-capitalize text-white mb-3">Laptop <span class="text-primary">Purchase Process</span></h1>
            <p class="mb-0 text-white">At Biostec, we provide a seamless experience for purchasing high-quality second-hand laptops. Follow these simple steps to get started!</p>
        </div>
        <div class="row g-4">
            <div class="col-lg-4 wow fadeInUp" data-wow-delay="0.1s">
                <div class="steps-item p-4 mb-4">
                    <h4>Contact Us</h4>
                    <p class="mb-0">Reach out to our team for inquiries about available laptops or specific requirements. We're here to assist you!</p>
                    <div class="steps-number">01.</div>
                </div>
            </div>
            <div class="col-lg-4 wow fadeInUp" data-wow-delay="0.3s">
                <div class="steps-item p-4 mb-4">
                    <h4>Choose Your Laptop</h4>
                    <p class="mb-0">Browse our extensive collection of quality second-hand laptops. Select the model that fits your needs and budget.</p>
                    <div class="steps-number">02.</div>
                </div>
            </div>
            <div class="col-lg-4 wow fadeInUp" data-wow-delay="0.5s">
                <div class="steps-item p-4 mb-4">
                    <h4>Complete Your Purchase</h4>
                    <p class="mb-0">Finalize your order and make your payment securely. Enjoy your new laptop with peace of mind!</p>
                    <div class="steps-number">03.</div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Laptop Purchase Steps End -->

        <!-- Team Start -->
        <div class="container-fluid team pb-5">
            <div class="container pb-5">
                <div class="text-center mx-auto pb-5 wow fadeInUp" data-wow-delay="0.1s" style="max-width: 800px;">
                    <h1 class="display-5 text-capitalize mb-3">Customer <span class="text-primary">Support</span> Center</h1>
                    <p class="mb-0">Welcome to Biostec's Customer Support Center! We are dedicated to providing exceptional service and assistance. If you have any questions or need help with your purchase, our team is here to ensure a smooth experience.</p>
                </div>                
                <div class="row g-4">
                    <div class="col-md-6 col-lg-6 col-xl-3 wow fadeInUp" data-wow-delay="0.1s">
                        <div class="team-item p-4 pt-0">
                            <div class="team-img">
                                <img src="img/founder.jpeg" class="img-fluid rounded w-100" alt="Image">
                            </div>
                            <div class="team-content pt-4">
                                <h4>MAHLATSE</h4>
                                <p>Founder</p>
                                <div class="team-icon d-flex justify-content-center">
                                    <a class="btn btn-square btn-light rounded-circle mx-1" href=""><i class="fab fa-facebook-f"></i></a>
                                    <a class="btn btn-square btn-light rounded-circle mx-1" href=""><i class="fab fa-twitter"></i></a>
                                    <a class="btn btn-square btn-light rounded-circle mx-1" href=""><i class="fab fa-instagram"></i></a>
                                    <a class="btn btn-square btn-light rounded-circle mx-1" href=""><i class="fab fa-linkedin-in"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-6 col-xl-3 wow fadeInUp" data-wow-delay="0.3s">
                        <div class="team-item p-4 pt-0">
                            <div class="team-img">
                                <img src="img/lethabo.jpg" class="img-fluid rounded w-100" alt="Image">
                            </div>
                            <div class="team-content pt-4">
                                <h4>LETHABO</h4>
                                <p>Software Expert</p>
                                <div class="team-icon d-flex justify-content-center">
                                    <a class="btn btn-square btn-light rounded-circle mx-1" href=""><i class="fab fa-facebook-f"></i></a>
                                    <a class="btn btn-square btn-light rounded-circle mx-1" href=""><i class="fab fa-twitter"></i></a>
                                    <a class="btn btn-square btn-light rounded-circle mx-1" href=""><i class="fab fa-instagram"></i></a>
                                    <a class="btn btn-square btn-light rounded-circle mx-1" href=""><i class="fab fa-linkedin-in"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Team End -->

    

      <!-- Footer Start -->
<div class="container-fluid footer py-5 wow fadeIn" data-wow-delay="0.2s">
    <div class="container py-5">
        <div class="row g-5">
            <div class="col-md-6 col-lg-6 col-xl-3">
                <div class="footer-item d-flex flex-column">
                    <h4 class="text-white mb-4">About Us</h4>
                    <p class="mb-3">At Biostec, we specialize in providing high-quality second-hand laptops. Our commitment is to ensure customer satisfaction by offering reliable products and exceptional service.</p>
                    <div class="position-relative">
                        <input class="form-control rounded-pill w-100 py-3 ps-4 pe-5" type="text" placeholder="Enter your email">
                        <button type="button" class="btn btn-secondary rounded-pill position-absolute top-0 end-0 py-2 mt-2 me-2">Subscribe</button>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-6 col-xl-3">
                <div class="footer-item d-flex flex-column">
                    <h4 class="text-white mb-4">Quick Links</h4>
                    <a href="#"><i class="fas fa-angle-right me-2"></i> About</a>
                    <a href="#"><i class="fas fa-angle-right me-2"></i> Products</a>
                    <a href="#"><i class="fas fa-angle-right me-2"></i> Services</a>
                    <a href="#"><i class="fas fa-angle-right me-2"></i> Support</a>
                    <a href="#"><i class="fas fa-angle-right me-2"></i> Contact Us</a>
                    <a href="#"><i class="fas fa-angle-right me-2"></i> Terms & Conditions</a>
                </div>
            </div>
            <div class="col-md-6 col-lg-6 col-xl-3">
                <div class="footer-item d-flex flex-column">
                    <h4 class="text-white mb-4">Business Hours</h4>
                    <div class="mb-3">
                        <h6 class="text-muted mb-0">Mon - Fri:</h6>
                        <p class="text-white mb-0">09:00 am to 07:00 pm</p>
                    </div>
                    <div class="mb-3">
                        <h6 class="text-muted mb-0">Saturday:</h6>
                        <p class="text-white mb-0">10:00 am to 05:00 pm</p>
                    </div>
                    <div class="mb-3">
                        <h6 class="text-muted mb-0">Sunday:</h6>
                        <p class="text-white mb-0">Closed</p>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-6 col-xl-3">
                <div class="footer-item d-flex flex-column">
                    <h4 class="text-white mb-4">Contact Info</h4>
                    <a href="#"><i class="fa fa-map-marker-alt me-2"></i>  Management House Braamfontein, Johannesburg, 2017</a>
                    <a href="info@biostecgroup.co.za"><i class="fas fa-envelope me-2"></i>info@biostecgroup.co.za</a>
                    <a href="tel:+27612636912"><i class="fas fa-phone me-2"></i> +27612636912</a>
                    <a href="tel:+27694764300" class="mb-3"><i class="fas fa-print me-2"></i> +27694764300</a>
                    <div class="d-flex">
                        <a class="btn btn-secondary btn-md-square rounded-circle me-3" href=""><i class="fab fa-facebook-f text-white"></i></a>
                        <a class="btn btn-secondary btn-md-square rounded-circle me-3" href=""><i class="fab fa-twitter text-white"></i></a>
                        <a class="btn btn-secondary btn-md-square rounded-circle me-3" href=""><i class="fab fa-instagram text-white"></i></a>
                        <a class="btn btn-secondary btn-md-square rounded-circle me-0" href=""><i class="fab fa-linkedin-in text-white"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Footer End -->

        
        <!-- Copyright Start -->
        <div class="container-fluid copyright py-4">
            <div class="container">
                <div class="row g-4 align-items-center">
                    <div class="col-md-6 text-center text-md-start mb-md-0">
                        <span class="text-body"><a href="#" class="border-bottom text-white"><i class="fas fa-copyright text-light me-2"></i>Biostec Group</a>, All right reserved.</span>
                    </div>
                    <div class="col-md-6 text-center text-md-end text-body">
                       
                        Designed By <a class="border-bottom text-white">BiostecGroup </a>
                    </div>
                </div>
            </div>
        </div>
        <!-- Copyright End -->


        <!-- Back to Top -->
        <a href="#" class="btn btn-secondary btn-lg-square rounded-circle back-to-top"><i class="fa fa-arrow-up"></i></a>   

        
    <!-- JavaScript Libraries -->
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.4/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="lib/wow/wow.min.js"></script>
    <script src="lib/easing/easing.min.js"></script>
    <script src="lib/waypoints/waypoints.min.js"></script>
    <script src="lib/counterup/counterup.min.js"></script>
    <script src="lib/owlcarousel/owl.carousel.min.js"></script>
    

    <!-- Template Javascript -->
    <script src="js/main.js"></script>
    </body>

</html>
