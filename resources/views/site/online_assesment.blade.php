@extends('site.layout')
@section('content')
    <!-- header-end -->
    <!-- breadcumb-area-start -->
    <div class="breadcumb-area bg-with-black">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="breadcumb">
                        <h2 class="name">Cases</h2>
                        <ul class="links">
                            <li><a href="index.html">Home</a></li>
                            <li><a href="07_case-study.html">Cases</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- breadcumb-area-end -->
    <!-- page-case-study-area-start -->
    <div class="page-case-study-area">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 offset-lg-2 col-md-10 offset-md-1 col-sm-12 col-12">
                    <div class="section-title">
                        <h6>Our Work</h6>
                        <h2>Case Studios</h2>
                        <p>There are many variations of passages of Lorem Ipsum available but the majority have suffered alteration in some form by injected humour or randomised words which even slightly believable.</p>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-12">
                    <div class="case-menu">
                        <button class="button checked" data-filter="*">All Cases</button>
                        <button class="button" data-filter=".business">Business</button>
                        <button class="button" data-filter=".strategy">Strategy</button>
                        <button class="button" data-filter=".marketing">Marketing</button>
                        <button class="button" data-filter=".technology">Technology</button>
                    </div>
                </div>
            </div>
            <div class="row grid_container" id="container">
                <div class="col-lg-4 col-md-6 col-sm-6 col-12 grid strategy strategy technology" data-category="post-transition">
                    <div class="single-page-case-study signle-bdcs">
                        <div class="img">
                            <img src="img/case-study/case-1.jpg" alt="Business">
                        </div>
                        <div class="content">
                            <p class="bdcss-title">Your Business Transforming Digital Strategy Set up.</p>
                            <p class="bdcss-title-2">There are many variations of passages of Lorem the Ipsum available but the majority have suffered and alteration in by injected humour.</p>
                            <a class="bdcss-link" href="08_case-details.html">Learn More</a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 col-sm-6 col-12 grid business marketing" data-category="post-transition">
                    <div class="single-page-case-study signle-bdcs">
                        <div class="img">
                            <img src="img/case-study/case-2.jpg" alt="Global Business">
                        </div>
                        <div class="content">
                            <p class="bdcss-title">Global Business Transformation For Your Business.</p>
                            <p class="bdcss-title-2">There are many variations of passages of Lorem the Ipsum available but the majority have suffered and alteration in by injected humour.</p>
                            <a class="bdcss-link" href="08_case-details.html">Learn More</a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 col-sm-6 col-12 grid strategy strategy" data-category="post-transition">
                    <div class="single-page-case-study signle-bdcs">
                        <div class="img">
                            <img src="img/case-study/case-3.jpg" alt="Building Competitive">
                        </div>
                        <div class="content">
                            <p class="bdcss-title">Your Business Building Competitive a Advantage</p>
                            <p class="bdcss-title-2">There are many variations of passages of Lorem the Ipsum available but the majority have suffered and alteration in by injected humour.</p>
                            <a class="bdcss-link" href="08_case-details.html">Learn More</a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 col-sm-6 col-12 grid business marketing technology" data-category="post-transition">
                    <div class="single-page-case-study signle-bdcs">
                        <div class="img">
                            <img src="img/case-study/case-4.jpg" alt="Smooth Transition">
                        </div>
                        <div class="content">
                            <p class="bdcss-title">Smooth Transition and Better Plan For Your Business</p>
                            <p class="bdcss-title-2">There are many variations of passages of Lorem the Ipsum available but the majority have suffered and alteration in by injected humour.</p>
                            <a class="bdcss-link" href="08_case-details.html">Learn More</a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 col-sm-6 col-12 grid business strategy" data-category="post-transition">
                    <div class="single-page-case-study signle-bdcs">
                        <div class="img">
                            <img src="img/case-study/case-5.jpg" alt="Our Team">
                        </div>
                        <div class="content">
                            <p class="bdcss-title">Our Team on Meeting Customer Traceability</p>
                            <p class="bdcss-title-2">There are many variations of passages of Lorem the Ipsum available but the majority have suffered and alteration in by injected humour.</p>
                            <a class="bdcss-link" href="08_case-details.html">Learn More</a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 col-sm-6 col-12 grid strategy strategy technology" data-category="post-transition">
                    <div class="single-page-case-study signle-bdcs">
                        <div class="img">
                            <img src="img/case-study/case-6.jpg" alt="Predictive Trade Promotion Planning">
                        </div>
                        <div class="content">
                            <p class="bdcss-title">Business Groth Predictive Trade Promotion Planning</p>
                            <p class="bdcss-title-2">There are many variations of passages of Lorem the Ipsum available but the majority have suffered and alteration in by injected humour.</p>
                            <a class="bdcss-link" href="08_case-details.html">Learn More</a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 col-sm-6 col-12 grid business marketing technology" data-category="post-transition">
                    <div class="single-page-case-study signle-bdcs">
                        <div class="img">
                            <img src="img/case-study/case-7.jpg" alt="Sales and Product Marketing">
                        </div>
                        <div class="content">
                            <p class="bdcss-title">Business Aligning Sales and Product Marketing</p>
                            <p class="bdcss-title-2">There are many variations of passages of Lorem the Ipsum available but the majority have suffered and alteration in by injected humour.</p>
                            <a class="bdcss-link" href="08_case-details.html">Learn More</a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 col-sm-6 col-12 grid strategy strategy technology" data-category="post-transition">
                    <div class="single-page-case-study signle-bdcs">
                        <div class="img">
                            <img src="img/case-study/case-8.jpg" alt="Competitive">
                        </div>
                        <div class="content">
                            <p class="bdcss-title">Building the Competitive Advantage Your Business</p>
                            <p class="bdcss-title-2">There are many variations of passages of Lorem the Ipsum available but the majority have suffered and alteration in by injected humour.</p>
                            <a class="bdcss-link" href="08_case-details.html">Learn More</a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 col-sm-6 col-12 grid strategy marketing" data-category="post-transition">
                    <div class="single-page-case-study signle-bdcs">
                        <div class="img">
                            <img src="img/case-study/case-9.jpg" alt="Business Improving">
                        </div>
                        <div class="content">
                            <p class="bdcss-title">Business Improving The Call Center Experience</p>
                            <p class="bdcss-title-2">There are many variations of passages of Lorem the Ipsum available but the majority have suffered and alteration in by injected humour.</p>
                            <a class="bdcss-link" href="08_case-details.html">Learn More</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- page-case-study-area-end -->
@endsection