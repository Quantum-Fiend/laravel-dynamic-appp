@extends('frontend.layouts.main')
@section('main-container')


    <!-- About Start -->
    <div class="py-5 container-fluid">
        <div class="container py-5">
            <div class="row">
                <div class="mb-5 col-lg-5 mb-lg-0" style="min-height: 500px;">
                    <div class="position-relative h-100">
                        <img class="position-absolute w-100 h-100" src="{{ url('frontend/img/about.jpg') }}" style="object-fit: cover;">
                    </div>
                </div>
                <div class="col-lg-7">
                    <div class="mb-4 section-title position-relative">
                        <h6 class="pb-2 d-inline-block position-relative text-secondary text-uppercase">About Us</h6>
                        <h1 class="display-4">First Choice For Online Education Anywhere</h1>
                    </div>
                    <p>Tempor erat elitr at rebum at at clita aliquyam consetetur. Diam dolor diam ipsum et, tempor voluptua sit consetetur sit. Aliquyam diam amet diam et eos sadipscing labore. Clita erat ipsum et lorem et sit, sed stet no labore lorem sit. Sanctus clita duo justo et tempor consetetur takimata eirmod, dolores takimata consetetur invidunt magna dolores aliquyam dolores dolore. Amet erat amet et magna</p>
                    <div class="pt-3 mx-0 row">
                        <div class="px-0 col-3">
                            <div class="p-4 text-center bg-success">
                                <h1 class="text-white" data-toggle="counter-up">123</h1>
                                <h6 class="text-white text-uppercase">Available<span class="d-block">Subjects</span></h6>
                            </div>
                        </div>
                        <div class="px-0 col-3">
                            <div class="p-4 text-center bg-primary">
                                <h1 class="text-white" data-toggle="counter-up">1234</h1>
                                <h6 class="text-white text-uppercase">Online<span class="d-block">Courses</span></h6>
                            </div>
                        </div>
                        <div class="px-0 col-3">
                            <div class="p-4 text-center bg-secondary">
                                <h1 class="text-white" data-toggle="counter-up">123</h1>
                                <h6 class="text-white text-uppercase">Skilled<span class="d-block">Instructors</span></h6>
                            </div>
                        </div>
                        <div class="px-0 col-3">
                            <div class="p-4 text-center bg-warning">
                                <h1 class="text-white" data-toggle="counter-up">1234</h1>
                                <h6 class="text-white text-uppercase">Happy<span class="d-block">Students</span></h6>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- About End -->


    <!-- Feature Start -->
    <div class="container-fluid bg-image" style="margin: 90px 0;">
        <div class="container">
            <div class="row">
                <div class="pt-5 my-5 col-lg-7 pb-lg-5">
                    <div class="mb-4 section-title position-relative">
                        <h6 class="pb-2 d-inline-block position-relative text-secondary text-uppercase">Why Choose Us?</h6>
                        <h1 class="display-4">Why You Should Start Learning with Us?</h1>
                    </div>
                    <p class="pb-2 mb-4">Aliquyam accusam clita nonumy ipsum sit sea clita ipsum clita, ipsum dolores amet voluptua duo dolores et sit ipsum rebum, sadipscing et erat eirmod diam kasd labore clita est. Diam sanctus gubergren sit rebum clita amet.</p>
                    <div class="mb-3 d-flex">
                        <div class="mr-4 btn-icon bg-primary">
                            <i class="text-white fa fa-2x fa-graduation-cap"></i>
                        </div>
                        <div class="mt-n1">
                            <h4>Skilled Instructors</h4>
                            <p>Labore rebum duo est Sit dolore eos sit tempor eos stet, vero vero clita magna kasd no nonumy et eos dolor magna ipsum.</p>
                        </div>
                    </div>
                    <div class="mb-3 d-flex">
                        <div class="mr-4 btn-icon bg-secondary">
                            <i class="text-white fa fa-2x fa-certificate"></i>
                        </div>
                        <div class="mt-n1">
                            <h4>International Certificate</h4>
                            <p>Labore rebum duo est Sit dolore eos sit tempor eos stet, vero vero clita magna kasd no nonumy et eos dolor magna ipsum.</p>
                        </div>
                    </div>
                    <div class="d-flex">
                        <div class="mr-4 btn-icon bg-warning">
                            <i class="text-white fa fa-2x fa-book-reader"></i>
                        </div>
                        <div class="mt-n1">
                            <h4>Online Classes</h4>
                            <p class="m-0">Labore rebum duo est Sit dolore eos sit tempor eos stet, vero vero clita magna kasd no nonumy et eos dolor magna ipsum.</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-5" style="min-height: 500px;">
                    <div class="position-relative h-100">
                        <img class="position-absolute w-100 h-100" src="{{ url('frontend/img/feature.jpg') }}" style="object-fit: cover;">
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Feature Start -->


    <!-- Courses Start -->
    <div class="px-0 py-5 container-fluid">
        <div class="pt-5 mx-0 row justify-content-center">
            <div class="col-lg-6">
                <div class="mb-4 text-center section-title position-relative">
                    <h6 class="pb-2 d-inline-block position-relative text-secondary text-uppercase">Our Courses</h6>
                    <h1 class="display-4">Checkout New Releases Of Our Courses</h1>
                </div>`
            </div>
        </div>
        <div class="owl-carousel courses-carousel">
            <div class="courses-item position-relative">
                <img class="img-fluid" src="{{ url('frontend/img/courses-1.jpg') }}" alt="">
                <div class="courses-text">
                    <h4 class="px-3 text-center text-white">Web design & development courses for beginners</h4>
                    <div class="mt-3 border-top w-100">
                        <div class="p-4 d-flex justify-content-between">
                            <span class="text-white"><i class="mr-2 fa fa-user"></i>Jhon Doe</span>
                            <span class="text-white"><i class="mr-2 fa fa-star"></i>4.5 <small>(250)</small></span>
                        </div>
                    </div>
                    <div class="p-4 text-center bg-white w-100" >
                        <a class="btn btn-primary" href="detail.html">Course Detail</a>
                    </div>
                </div>
            </div>
            <div class="courses-item position-relative">
                <img class="img-fluid" src="{{ url('frontend/img/courses-2.jpg') }}" alt="">
                <div class="courses-text">
                    <h4 class="px-3 text-center text-white">Web design & development courses for beginners</h4>
                    <div class="mt-3 border-top w-100">
                        <div class="p-4 d-flex justify-content-between">
                            <span class="text-white"><i class="mr-2 fa fa-user"></i>Jhon Doe</span>
                            <span class="text-white"><i class="mr-2 fa fa-star"></i>4.5 <small>(250)</small></span>
                        </div>
                    </div>
                    <div class="p-4 text-center bg-white w-100" >
                        <a class="btn btn-primary" href="detail.html">Course Detail</a>
                    </div>
                </div>
            </div>
            <div class="courses-item position-relative">
                <img class="img-fluid" src="{{ url('frontend/img/courses-3.jpg') }}" alt="">
                <div class="courses-text">
                    <h4 class="px-3 text-center text-white">Web design & development courses for beginners</h4>
                    <div class="mt-3 border-top w-100">
                        <div class="p-4 d-flex justify-content-between">
                            <span class="text-white"><i class="mr-2 fa fa-user"></i>Jhon Doe</span>
                            <span class="text-white"><i class="mr-2 fa fa-star"></i>4.5 <small>(250)</small></span>
                        </div>
                    </div>
                    <div class="p-4 text-center bg-white w-100" >
                        <a class="btn btn-primary" href="detail.html">Course Detail</a>
                    </div>
                </div>
            </div>
            <div class="courses-item position-relative">
                <img class="img-fluid" src="{{ url('frontend/img/courses-4.jpg') }}" alt="">
                <div class="courses-text">
                    <h4 class="px-3 text-center text-white">Web design & development courses for beginners</h4>
                    <div class="mt-3 border-top w-100">
                        <div class="p-4 d-flex justify-content-between">
                            <span class="text-white"><i class="mr-2 fa fa-user"></i>Jhon Doe</span>
                            <span class="text-white"><i class="mr-2 fa fa-star"></i>4.5 <small>(250)</small></span>
                        </div>
                    </div>
                    <div class="p-4 text-center bg-white w-100" >
                        <a class="btn btn-primary" href="detail.html">Course Detail</a>
                    </div>
                </div>
            </div>
            <div class="courses-item position-relative">
                <img class="img-fluid" src="{{ url('frontend/img/courses-5.jpg') }}" alt="">
                <div class="courses-text">
                    <h4 class="px-3 text-center text-white">Web design & development courses for beginners</h4>
                    <div class="mt-3 border-top w-100">
                        <div class="p-4 d-flex justify-content-between">
                            <span class="text-white"><i class="mr-2 fa fa-user"></i>Jhon Doe</span>
                            <span class="text-white"><i class="mr-2 fa fa-star"></i>4.5 <small>(250)</small></span>
                        </div>
                    </div>
                    <div class="p-4 text-center bg-white w-100" >
                        <a class="btn btn-primary" href="detail.html">Course Detail</a>
                    </div>
                </div>
            </div>
            <div class="courses-item position-relative">
                <img class="img-fluid" src="{{ url('frontend/img/courses-6.jpg') }}" alt="">
                <div class="courses-text">
                    <h4 class="px-3 text-center text-white">Web design & development courses for beginners</h4>
                    <div class="mt-3 border-top w-100">
                        <div class="p-4 d-flex justify-content-between">
                            <span class="text-white"><i class="mr-2 fa fa-user"></i>Jhon Doe</span>
                            <span class="text-white"><i class="mr-2 fa fa-star"></i>4.5 <small>(250)</small></span>
                        </div>
                    </div>
                    <div class="p-4 text-center bg-white w-100" >
                        <a class="btn btn-primary" href="detail.html">Course Detail</a>
                    </div>
                </div>
            </div>
        </div>
        <div class="mx-0 mb-5 row justify-content-center bg-image">
            <div class="py-5 col-lg-6">
                <div class="p-5 my-5 bg-white">
                    <h1 class="mb-4 text-center">30% Off For New Students</h1>
                    <form>
                        <div class="form-row">
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <input type="text" class="border-0 form-control bg-light" placeholder="Your Name" style="padding: 30px 20px;">
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <input type="email" class="border-0 form-control bg-light" placeholder="Your Email" style="padding: 30px 20px;">
                                </div>
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <select class="px-3 border-0 custom-select bg-light" style="height: 60px;">
                                        <option selected>Select A courses</option>
                                        <option value="1">courses 1</option>
                                        <option value="2">courses 1</option>
                                        <option value="3">courses 1</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <button class="btn btn-primary btn-block" type="submit" style="height: 60px;">Sign Up Now</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <!-- Courses End -->


    <!-- Team Start -->
    <div class="py-5 container-fluid">
        <div class="container py-5">
            <div class="mb-5 text-center section-title position-relative">
                <h6 class="pb-2 d-inline-block position-relative text-secondary text-uppercase">Instructors</h6>
                <h1 class="display-4">Meet Our Instructors</h1>
            </div>
            <div class="owl-carousel team-carousel position-relative" style="padding: 0 30px;">
                <div class="team-item">
                    <img class="img-fluid w-100" src="{{ url('frontend/img/team-1.jpg') }}" alt="">
                    <div class="p-4 text-center bg-light">
                        <h5 class="mb-3">Instructor Name</h5>
                        <p class="mb-2">Web Design & Development</p>
                        <div class="d-flex justify-content-center">
                            <a class="p-1 mx-1" href="#"><i class="fab fa-twitter"></i></a>
                            <a class="p-1 mx-1" href="#"><i class="fab fa-facebook-f"></i></a>
                            <a class="p-1 mx-1" href="#"><i class="fab fa-linkedin-in"></i></a>
                            <a class="p-1 mx-1" href="#"><i class="fab fa-instagram"></i></a>
                            <a class="p-1 mx-1" href="#"><i class="fab fa-youtube"></i></a>
                        </div>
                    </div>
                </div>
                <div class="team-item">
                    <img class="img-fluid w-100" src="{{ url('frontend/img/team-2.jpg') }}" alt="">
                    <div class="p-4 text-center bg-light">
                        <h5 class="mb-3">Instructor Name</h5>
                        <p class="mb-2">Web Design & Development</p>
                        <div class="d-flex justify-content-center">
                            <a class="p-1 mx-1" href="#"><i class="fab fa-twitter"></i></a>
                            <a class="p-1 mx-1" href="#"><i class="fab fa-facebook-f"></i></a>
                            <a class="p-1 mx-1" href="#"><i class="fab fa-linkedin-in"></i></a>
                            <a class="p-1 mx-1" href="#"><i class="fab fa-instagram"></i></a>
                            <a class="p-1 mx-1" href="#"><i class="fab fa-youtube"></i></a>
                        </div>
                    </div>
                </div>
                <div class="team-item">
                    <img class="img-fluid w-100" src="{{ url('frontend/img/team-3.jpg') }}" alt="">
                    <div class="p-4 text-center bg-light">
                        <h5 class="mb-3">Instructor Name</h5>
                        <p class="mb-2">Web Design & Development</p>
                        <div class="d-flex justify-content-center">
                            <a class="p-1 mx-1" href="#"><i class="fab fa-twitter"></i></a>
                            <a class="p-1 mx-1" href="#"><i class="fab fa-facebook-f"></i></a>
                            <a class="p-1 mx-1" href="#"><i class="fab fa-linkedin-in"></i></a>
                            <a class="p-1 mx-1" href="#"><i class="fab fa-instagram"></i></a>
                            <a class="p-1 mx-1" href="#"><i class="fab fa-youtube"></i></a>
                        </div>
                    </div>
                </div>
                <div class="team-item">
                    <img class="img-fluid w-100" src="{{ url('frontend/img/team-4.jpg') }}" alt="">
                    <div class="p-4 text-center bg-light">
                        <h5 class="mb-3">Instructor Name</h5>
                        <p class="mb-2">Web Design & Development</p>
                        <div class="d-flex justify-content-center">
                            <a class="p-1 mx-1" href="#"><i class="fab fa-twitter"></i></a>
                            <a class="p-1 mx-1" href="#"><i class="fab fa-facebook-f"></i></a>
                            <a class="p-1 mx-1" href="#"><i class="fab fa-linkedin-in"></i></a>
                            <a class="p-1 mx-1" href="#"><i class="fab fa-instagram"></i></a>
                            <a class="p-1 mx-1" href="#"><i class="fab fa-youtube"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Team End -->


    <!-- Testimonial Start -->
    <div class="py-5 container-fluid bg-image" style="margin: 90px 0;">
        <div class="container py-5">
            <div class="row align-items-center">
                <div class="mb-5 col-lg-5 mb-lg-0">
                    <div class="mb-4 section-title position-relative">
                        <h6 class="pb-2 d-inline-block position-relative text-secondary text-uppercase">Testimonial</h6>
                        <h1 class="display-4">What Say Our Students</h1>
                    </div>
                    <p class="m-0">Dolor est dolores et nonumy sit labore dolores est sed rebum amet, justo duo ipsum sanctus dolore magna rebum sit et. Diam lorem ea sea at. Nonumy et at at sed justo est nonumy tempor. Vero sea ea eirmod, elitr ea amet diam ipsum at amet. Erat sed stet eos ipsum diam</p>
                </div>
                <div class="col-lg-7">
                    <div class="owl-carousel testimonial-carousel">
                        <div class="p-5 bg-white">
                            <i class="mb-4 fa fa-3x fa-quote-left text-primary"></i>
                            <p>Sed et elitr ipsum labore dolor diam, ipsum duo vero sed sit est est ipsum eos clita est ipsum. Est nonumy tempor at kasd. Sed at dolor duo ut dolor, et justo erat dolor magna sed stet amet elitr duo lorem</p>
                            <div class="flex-shrink-0 mt-4 d-flex align-items-center">
                                <img class="mr-4 img-fluid" src="{{ url('frontend/img/testimonial-2.jpg') }}" alt="">
                                <div>
                                    <h5>Student Name</h5>
                                    <span>Web Design</span>
                                </div>
                            </div>
                        </div>
                        <div class="p-5 bg-white">
                            <i class="mb-4 fa fa-3x fa-quote-left text-primary"></i>
                            <p>Sed et elitr ipsum labore dolor diam, ipsum duo vero sed sit est est ipsum eos clita est ipsum. Est nonumy tempor at kasd. Sed at dolor duo ut dolor, et justo erat dolor magna sed stet amet elitr duo lorem</p>
                            <div class="flex-shrink-0 mt-4 d-flex align-items-center">
                                <img class="mr-4 img-fluid" src="{{ url('frontend/img/testimonial-1.jpg') }}" alt="">
                                <div>
                                    <h5>Student Name</h5>
                                    <span>Web Design</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Testimonial Start -->


    <!-- Contact Start -->
    <div class="py-5 container-fluid">
        <div class="container py-5">
            <div class="row align-items-center">
                <div class="mb-5 col-lg-5 mb-lg-0">
                    <div class="px-5 bg-light d-flex flex-column justify-content-center" style="height: 450px;">
                        <div class="mb-5 d-flex align-items-center">
                            <div class="mr-4 btn-icon bg-primary">
                                <i class="text-white fa fa-2x fa-map-marker-alt"></i>
                            </div>
                            <div class="mt-n1">
                                <h4>Our Location</h4>
                                <p class="m-0">123 Street, New York, USA</p>
                            </div>
                        </div>
                        <div class="mb-5 d-flex align-items-center">
                            <div class="mr-4 btn-icon bg-secondary">
                                <i class="text-white fa fa-2x fa-phone-alt"></i>
                            </div>
                            <div class="mt-n1">
                                <h4>Call Us</h4>
                                <p class="m-0">+012 345 6789</p>
                            </div>
                        </div>
                        <div class="d-flex align-items-center">
                            <div class="mr-4 btn-icon bg-warning">
                                <i class="text-white fa fa-2x fa-envelope"></i>
                            </div>
                            <div class="mt-n1">
                                <h4>Email Us</h4>
                                <p class="m-0">info@example.com</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-7">
                    <div class="mb-4 section-title position-relative">
                        <h6 class="pb-2 d-inline-block position-relative text-secondary text-uppercase">Need Help?</h6>
                        <h1 class="display-4">Send Us A Message</h1>
                    </div>
                    <div class="contact-form">
                        <form>
                            <div class="row">
                                <div class="col-6 form-group">
                                    <input type="text" class="p-0 form-control border-top-0 border-right-0 border-left-0" placeholder="Your Name" required="required">
                                </div>
                                <div class="col-6 form-group">
                                    <input type="email" class="p-0 form-control border-top-0 border-right-0 border-left-0" placeholder="Your Email" required="required">
                                </div>
                            </div>
                            <div class="form-group">
                                <input type="text" class="p-0 form-control border-top-0 border-right-0 border-left-0" placeholder="Subject" required="required">
                            </div>
                            <div class="form-group">
                                <textarea class="p-0 form-control border-top-0 border-right-0 border-left-0" rows="5" placeholder="Message" required="required"></textarea>
                            </div>
                            <div>
                                <button class="px-5 py-3 btn btn-primary" type="submit">Send Message</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Contact End -->

@endsection`
