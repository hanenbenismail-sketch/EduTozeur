
@extends('layouts.elearning')

@section('title', 'Home - eLEARNING')

@section('content')

<!-- Carousel Start -->
<div class="container-fluid p-0 mb-5">
    <div class="owl-carousel header-carousel position-relative">

        <div class="position-relative">
            <img class="img-fluid" src="{{ asset('img/carousel-1.jpg') }}" alt="Online Learning">
            <div class="position-absolute top-0 start-0 w-100 h-100 d-flex align-items-center"
                 style="background: rgba(24, 29, 56, .7);">
                <div class="container">
                    <div class="row justify-content-start">
                        <div class="col-sm-10 col-lg-8">
                            <h5 class="text-primary text-uppercase mb-3">Best Online Courses</h5>
                            <h1 class="display-3 text-white">The Best Online Learning Platform</h1>
                            <p class="fs-5 text-white mb-4">
                                Learn new skills and develop your knowledge with our online courses.
                            </p>
                            <a href="{{ route('about') }}" class="btn btn-primary py-md-3 px-md-5 me-3">
                                Read More
                            </a>
                            <a href="{{ route('courses') }}" class="btn btn-light py-md-3 px-md-5">
                                Join Now
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="position-relative">
            <img class="img-fluid" src="{{ asset('img/carousel-2.jpg') }}" alt="Online Courses">
            <div class="position-absolute top-0 start-0 w-100 h-100 d-flex align-items-center"
                 style="background: rgba(24, 29, 56, .7);">
                <div class="container">
                    <div class="row justify-content-start">
                        <div class="col-sm-10 col-lg-8">
                            <h5 class="text-primary text-uppercase mb-3">Welcome to eLEARNING</h5>
                            <h1 class="display-3 text-white">Get Educated Online From Your Home</h1>
                            <p class="fs-5 text-white mb-4">
                                Discover our training programs and start learning today.
                            </p>
                            <a href="{{ route('courses') }}" class="btn btn-primary py-md-3 px-md-5 me-3">
                                Our Courses
                            </a>
                            <a href="{{ route('contact') }}" class="btn btn-light py-md-3 px-md-5">
                                Contact Us
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>
<!-- Carousel End -->

<!-- Services Start -->
<div class="container-xxl py-5">
    <div class="container">
        <div class="row g-4">

            <div class="col-lg-3 col-sm-6">
                <div class="service-item text-center pt-3">
                    <div class="p-4">
                        <i class="fa fa-3x fa-graduation-cap text-primary mb-4"></i>
                        <h5 class="mb-3">Skilled Instructors</h5>
                        <p>Learn with qualified and experienced instructors.</p>
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-sm-6">
                <div class="service-item text-center pt-3">
                    <div class="p-4">
                        <i class="fa fa-3x fa-globe text-primary mb-4"></i>
                        <h5 class="mb-3">Online Classes</h5>
                        <p>Access learning resources wherever you are.</p>
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-sm-6">
                <div class="service-item text-center pt-3">
                    <div class="p-4">
                        <i class="fa fa-3x fa-home text-primary mb-4"></i>
                        <h5 class="mb-3">Home Projects</h5>
                        <p>Practice your skills through useful projects.</p>
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-sm-6">
                <div class="service-item text-center pt-3">
                    <div class="p-4">
                        <i class="fa fa-3x fa-book-open text-primary mb-4"></i>
                        <h5 class="mb-3">Book Library</h5>
                        <p>Explore resources to support your learning.</p>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>
<!-- Services End -->

<!-- About Start -->
<div class="container-xxl py-5">
    <div class="container">
        <div class="row g-5">

            <div class="col-lg-6">
                <div class="position-relative h-100">
                    <img class="img-fluid position-absolute w-100 h-100"
                         src="{{ asset('img/about.jpg') }}"
                         alt="About eLEARNING"
                         style="object-fit: cover;">
                </div>
            </div>

            <div class="col-lg-6">
                <h6 class="section-title bg-white text-start text-primary pe-3">About Us</h6>
                <h1 class="mb-4">Welcome to eLEARNING</h1>
                <p class="mb-4">
                    We provide learning opportunities to help students develop their knowledge
                    and professional skills.
                </p>
                <p class="mb-4">
                    Discover our training programs and learn with us.
                </p>

                <div class="row gy-2 gx-4 mb-4">
                    <div class="col-sm-6">
                        <p><i class="fa fa-arrow-right text-primary me-2"></i>Skilled Instructors</p>
                    </div>
                    <div class="col-sm-6">
                        <p><i class="fa fa-arrow-right text-primary me-2"></i>Online Classes</p>
                    </div>
                    <div class="col-sm-6">
                        <p><i class="fa fa-arrow-right text-primary me-2"></i>Quality Courses</p>
                    </div>
                    <div class="col-sm-6">
                        <p><i class="fa fa-arrow-right text-primary me-2"></i>Practical Learning</p>
                    </div>
                </div>

                <a href="{{ route('about') }}" class="btn btn-primary py-3 px-5">
                    Read More
                </a>
            </div>

        </div>
    </div>
</div>
<!-- About End -->

<!-- Categories Start -->
<div class="container-xxl py-5 category">
    <div class="container">

        <div class="text-center">
            <h6 class="section-title bg-white text-center text-primary px-3">Categories</h6>
            <h1 class="mb-5">Courses Categories</h1>
        </div>

        <div class="row g-3">

            <div class="col-lg-7 col-md-6">
                <div class="row g-3">
                    <div class="col-lg-12">
                        <a class="position-relative d-block overflow-hidden" href="{{ route('courses') }}">
                            <img class="img-fluid" src="{{ asset('img/cat-1.jpg') }}" alt="Web Design">
                            <div class="bg-white text-center position-absolute bottom-0 end-0 py-2 px-3 m-2">
                                <h5 class="m-0">Web Design</h5>
                                <small class="text-primary">Courses</small>
                            </div>
                        </a>
                    </div>
                    <div class="col-lg-6 col-md-12">
                        <a class="position-relative d-block overflow-hidden" href="{{ route('courses') }}">
                            <img class="img-fluid" src="{{ asset('img/cat-2.jpg') }}" alt="Graphic Design">
                            <div class="bg-white text-center position-absolute bottom-0 end-0 py-2 px-3 m-2">
                                <h5 class="m-0">Graphic Design</h5>
                                <small class="text-primary">Courses</small>
                            </div>
                        </a>
                    </div>
                    <div class="col-lg-6 col-md-12">
                        <a class="position-relative d-block overflow-hidden" href="{{ route('courses') }}">
                            <img class="img-fluid" src="{{ asset('img/cat-3.jpg') }}" alt="Video Editing">
                            <div class="bg-white text-center position-absolute bottom-0 end-0 py-2 px-3 m-2">
                                <h5 class="m-0">Video Editing</h5>
                                <small class="text-primary">Courses</small>
                            </div>
                        </a>
                    </div>
                </div>
            </div>

            <div class="col-lg-5 col-md-6">
                <a class="position-relative d-block h-100 overflow-hidden" href="{{ route('courses') }}">
                    <img class="img-fluid position-absolute w-100 h-100"
                         src="{{ asset('img/cat-4.jpg') }}"
                         alt="Online Marketing"
                         style="object-fit: cover;">
                    <div class="bg-white text-center position-absolute bottom-0 end-0 py-2 px-3 m-2">
                        <h5 class="m-0">Online Marketing</h5>
                        <small class="text-primary">Courses</small>
                    </div>
                </a>
            </div>

        </div>
    </div>
</div>
<!-- Categories End -->

<!-- Courses Start -->
<div class="container-xxl py-5">
    <div class="container">

        <div class="text-center">
            <h6 class="section-title bg-white text-center text-primary px-3">Courses</h6>
            <h1 class="mb-5">Popular Courses</h1>
        </div>

        <div class="row g-4 justify-content-center">

            @for ($i = 1; $i <= 3; $i++)
                <div class="col-lg-4 col-md-6">
                    <div class="course-item bg-light">
                        <div class="position-relative overflow-hidden">
                            <img class="img-fluid" src="{{ asset('img/course-' . $i . '.jpg') }}" alt="Course">
                            <div class="w-100 d-flex justify-content-center position-absolute bottom-0 start-0 mb-4">
                                <a href="{{ route('courses') }}" class="flex-shrink-0 btn btn-sm btn-primary px-3 border-end"
                                   style="border-radius: 30px 0 0 30px;">Read More</a>
                                <a href="{{ route('contact') }}" class="flex-shrink-0 btn btn-sm btn-primary px-3"
                                   style="border-radius: 0 30px 30px 0;">Join Now</a>
                            </div>
                        </div>
                        <div class="text-center p-4 pb-0">
                            <h3 class="mb-0">Our Training Course</h3>
                            <div class="mb-3">
                                <small class="fa fa-star text-primary"></small>
                                <small class="fa fa-star text-primary"></small>
                                <small class="fa fa-star text-primary"></small>
                                <small class="fa fa-star text-primary"></small>
                                <small class="fa fa-star text-primary"></small>
                            </div>
                            <h5 class="mb-4">Professional Training Program</h5>
                        </div>
                    </div>
                </div>
            @endfor

        </div>
    </div>
</div>
<!-- Courses End -->

<!-- Team Start -->
<div class="container-xxl py-5">
    <div class="container">

        <div class="text-center">
            <h6 class="section-title bg-white text-center text-primary px-3">Instructors</h6>
            <h1 class="mb-5">Expert Instructors</h1>
        </div>

        <div class="row g-4">

            @for ($i = 1; $i <= 4; $i++)
                <div class="col-lg-3 col-md-6">
                    <div class="team-item bg-light">
                        <div class="overflow-hidden">
                            <img class="img-fluid" src="{{ asset('img/team-' . $i . '.jpg') }}" alt="Instructor">
                        </div>
                        <div class="text-center p-4">
                            <h5 class="mb-0">Our Instructor</h5>
                            <small>Professional Trainer</small>
                        </div>
                    </div>
                </div>
            @endfor

        </div>
    </div>
</div>
<!-- Team End -->

<!-- Testimonial Start -->
<div class="container-xxl py-5">
    <div class="container">

        <div class="text-center">
            <h6 class="section-title bg-white text-center text-primary px-3">Testimonial</h6>
            <h1 class="mb-5">Our Students Say!</h1>
        </div>

        <div class="owl-carousel testimonial-carousel position-relative">

            @for ($i = 1; $i <= 4; $i++)
                <div class="testimonial-item text-center">
                    <img class="border rounded-circle p-2 mx-auto mb-3"
                         src="{{ asset('img/testimonial-' . $i . '.jpg') }}"
                         style="width: 80px; height: 80px; object-fit: cover;"
                         alt="Student">
                    <h5 class="mb-0">Our Student</h5>
                    <p>Student</p>
                    <div class="testimonial-text bg-light text-center p-4">
                        <p class="mb-0">
                            This training experience helped me improve my knowledge and skills.
                        </p>
                    </div>
                </div>
            @endfor

        </div>
    </div>
</div>
<!-- Testimonial End -->

@endsection
