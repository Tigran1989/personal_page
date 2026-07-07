@php
    $content ??= \App\Support\SiteContent::get();
    $copy = fn (string $key, mixed $default = '') => data_get($content, $key, $default);
    $image = fn (string $key, string $default) => asset(data_get($content, "images.$key", $default));
    $list = fn (string $key, array $default = []) => data_get($content, $key, $default);
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $copy('site.title', 'Tigran Vardanyan') }}</title>
    <link rel="icon" type="image/x-icon" href="{{ asset('assets/images/svg/favicon.svg') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/swap.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/swiper.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/media-query.css') }}">
</head>

<body>
    <!-- ====================================== Preloader ===================================== -->
    <div class="preloader page-loader overflow-hidden">
        <div id="box">
            <div>{{ $copy('site.preloader', 'Tigran Vardanyan') }}</div>
        </div>
    </div>
    <!-- ====================================== Side Bar Menu ===================================== -->
    <div class="hamburger-main">
        <div class="hamburger">
            <span></span>
            <span></span>
            <span></span>
        </div>
    </div>
    <div class="menu-overlay"></div>
    <div class="sidebar-menu-main">
        <div class="menu-head">
            <div class="profile-img-main">
                <img src="{{ $image('profile_sidebar', 'assets/images/home/profile-img.jpg') }}" alt="profile-img" class="profile-img-1">
            </div>
            <p class="profile-name fade_up">{{ $copy('site.name', 'Tigran Vardanyan') }}</p>
            <p class="disignation fade_up">{{ $copy('site.designation', 'WEB & UI DESIGNER') }}</p>
            <ul class="menu-list-ul">
                <li>
                    <a href="#home">
                        <span>{{ $copy('menu.home', 'HOME') }}</span>
                        <img src="{{ asset('assets/images/svg/home.svg') }}" alt="home">
                    </a>
                </li>
                <li>
                    <a href="#about">
                        <span>{{ $copy('menu.about', 'ABOUT ME') }}</span>
                        <img src="{{ asset('assets/images/svg/about.svg') }}" alt="about">
                    </a>
                </li>
                <li>
                    <a href="#services">
                        <span>{{ $copy('menu.services', 'SERVICES') }}</span>
                        <img src="{{ asset('assets/images/svg/services.svg') }}" alt="services">
                    </a>
                </li>
                <li>
                    <a href="#portfolio">
                        <span>{{ $copy('menu.portfolio', 'PORTFOLIO') }}</span>
                        <img src="{{ asset('assets/images/svg/porfolio.svg') }}" alt="porfolio">
                    </a>
                </li>
                <li>
                    <a href="#testimonial">
                        <span>{{ $copy('menu.testimonial', 'TESTIMONIAL') }}</span>
                        <img src="{{ asset('assets/images/svg/testimonial.svg') }}" alt="testimonial">
                    </a>
                </li>
                <li>
                    <a href="#resume">
                        <span>{{ $copy('menu.resume', 'RESUME') }}</span>
                        <img src="{{ asset('assets/images/svg/resume.svg') }}" alt="resume">
                    </a>
                </li>
                <li>
                    <a href="#pricingplan">
                        <span>{{ $copy('menu.pricing', 'PRICING PLAN') }}</span>
                        <img src="{{ asset('assets/images/svg/pricing.svg') }}" alt="pricing">
                    </a>
                </li>
                <li>
                    <a href="#blog">
                        <span>{{ $copy('menu.blog', 'BLOG') }}</span>
                        <img src="{{ asset('assets/images/svg/blog.svg') }}" alt="blog">
                    </a>
                </li>
                <li>
                    <a href="#contact" class="border-bottom-0">
                        <span>{{ $copy('menu.contact', 'CONTACT') }}</span>
                        <img src="{{ asset('assets/images/svg/contact.svg') }}" alt="contact">
                    </a>
                </li>
            </ul>
        </div>
        <div>
            <div class="social-media">
                <a href="{{ $copy('social.facebook', 'https://www.facebook.com/') }}"><img src="{{ asset('assets/images/svg/fb.svg') }}" alt="fb"></a>
                <a href="{{ $copy('social.instagram', 'https://www.instagram.com/') }}"><img src="{{ asset('assets/images/svg/insta.svg') }}" alt="insta"></a>
                <a href="{{ $copy('social.x', 'https://x.com/') }}"><img src="{{ asset('assets/images/svg/twitter.svg') }}" alt="twitter"></a>
                <a href="{{ $copy('social.behance', 'https://www.behance.net/') }}"><img src="{{ asset('assets/images/svg/behance.svg') }}" alt="behance"></a>
                <a href="{{ $copy('social.dribbble', 'https://dribbble.com/') }}"><img src="{{ asset('assets/images/svg/dribbale.svg') }}" alt="dribbale"></a>
                <a href="{{ $copy('social.linkedin', 'https://linkedin.com/') }}"><img src="{{ asset('assets/images/svg/linekdin.svg') }}" alt="linekdin"></a>
            </div>
            <p class="copyrights">© {{ $copy('site.copyright_name', 'Tigran Vardanyan') }} by <a href="{{ $copy('site.credit_url', 'https://1.envato.market/website-portfolio') }}">{{ $copy('site.credit_name', 'The_Krishna') }}</a></p>
        </div>
    </div>
    <!-- ======================================  Dark Light Mode  ===================================== -->
    <button class="theme-toggle" onclick="myFunction()" aria-label="Toggle theme">
        <img id="sunIcon" class="icon" src="{{ asset('assets/images/svg/sun.svg') }}" alt="sun">
        <img id="moonIcon" class="icon hidden" src="{{ asset('assets/images/svg/moon.svg') }}" alt="moon">
    </button>

    <div class="horizontal-wrapper" id="horizontalWrapper">
        <!-- ====================================== Section One ===================================== -->
        <section class="section-one panel intro-slide" id="home">
            <div class="profile-img2-main">
                <img src="{{ $image('profile_hero', 'assets/images/home/profile-img2.jpg') }}" alt="profile-img2">
            </div>
            <div class="sec-one-containe">
                <p class="title-small fade_up">{{ $copy('hero.eyebrow', "HELLO, I'M") }}</p>
                <h1 class="head-text ned-text fade_up">{{ $copy('hero.headline', 'Tigran Vardanyan') }}</h1>
                <div class="desgin-name">
                    <h2 class="web-sub-text ityped">{{ data_get($list('hero.typing'), 0, 'WEB DEVELOPER AND UI DESIGNER') }}</h2>
                </div>
                <p class="sub-etx preci">{{ $copy('hero.description', 'We appreciate your trust greatly our clients choose us & our products because they know we are the best.') }}</p>
                <div class="sec-one-btns">
                    <a class="main-button" href="{{ $copy('hero.cv_url', '#') }}">
                        <svg width="0" height="0">
                            <filter>
                                <feGaussianBlur in="SourceGraphic" stdDeviation="5" result="blur"></feGaussianBlur>
                                <feColorMatrix in="blur" values="1 0 0 0 0  0 1 0 0 0  0 0 1 0 0  0 0 0 30 -10">
                                </feColorMatrix>
                                <feComposite in="SourceGraphic" in2="buttonShapes" operator="atop">
                                </feComposite>
                                <feBlend in="SourceGraphic" in2="buttonShapes"></feBlend>
                            </filter>
                        </svg>
                        <span class="tp-btn-black-filter d-inline-flex align-items-center">
                            <span class="main-btn-text">{{ $copy('hero.cv_button', 'Download CV') }}</span>
                            <span class="circle-arrow-btn">
                                <img class="downarrow" src="{{ asset('assets/images/svg/button-arrow.svg') }}" alt="button-arrow">
                            </span>
                        </span>
                    </a>
                    <a href="{{ $copy('hero.connect_url', '#') }}" class="connect-btn">
                        <svg viewBox="0 0 230 60" class="btn-svg">
                            <path class="btn-outline"
                                d="M30 1H152C159.9 1 167.086 4.05365 172.444 9.04476C174.393 10.8606 177.607 10.8606 179.556 9.04476C184.914 4.05365 192.1 1 200 1C216.569 1 229 13.4315 229 30C229 46.5685 216.569 59 200 59C192.1 59 184.914 55.946 179.556 50.9546C177.607 49.1386 174.393 49.1386 172.444 50.9546C167.086 55.946 159.9 59 152 59H30C13.4315 59 1 46.5685 1 30C1 13.4315 13.4315 1 30 1Z" />
                        </svg>
                        <span class="btn-text">{{ $copy('hero.connect_button', "Let's Connect") }}</span>
                        <img class="btn-arrow" src="{{ asset('assets/images/svg/button-arrow.svg') }}" alt="button-arrow">
                    </a>
                </div>
            </div>
        </section>
        <!-- ====================================== About Section ===================================== -->
        <section class="panel full-slide" id="about">
            <div class="left-img about-bg">
                <h2 class="zoom_in">{{ $copy('about.panel_title', 'About ME') }}</h2>
            </div>
            <div class="right-content">
                <h3 class="sub-text-sec fade_up">{!! $copy('about.headline_html') !!}</h3>
                <p class="helpstext usiness fade_up">{{ $copy('about.body') }}</p>
                <div class="round-main zoom_in">
                    @foreach ($list('about.stats') as $index => $stat)
                        <div class="round {{ $index === 0 ? 'round1' : ($index === 1 ? 'z-1' : 'round2') }}">
                            <h2>{{ data_get($stat, 'value') }}</h2>
                            <p>{{ data_get($stat, 'label') }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
        <!-- ====================================== Services Section ===================================== -->
        <section class="panel full-slide" id="services">
            <div class="left-img services-bg">
                <h2 class="zoom_in">{{ $copy('services.panel_title', 'Our Service') }}</h2>
            </div>
            <div class="right-content">
                <h3 class="sub-text-sec fade_up">{!! $copy('services.heading_html') !!}</h3>
                @php
                    $serviceImages = [
                        'assets/images/services/services-img1.png',
                        'assets/images/services/services-img2.png',
                        'assets/images/services/services-img3.png',
                        'assets/images/services/services-img4.png',
                        'assets/images/services/services-img5.png',
                    ];
                @endphp
                @foreach ($list('services.items') as $index => $service)
                    <div class="services-grid-main {{ $index === 0 ? 'mt-4' : '' }} {{ $loop->last ? 'pb-0' : '' }} fade_up">
                        <img src="{{ asset($serviceImages[$index] ?? $serviceImages[0]) }}" alt="services-img{{ $index + 1 }}">
                        <h3>{{ data_get($service, 'title') }}</h3>
                        <ul class="service-list">
                            @foreach (data_get($service, 'bullets', []) as $bullet)
                                <li>{{ $bullet }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endforeach
            </div>
        </section>
        <!-- ====================================== Portfolio Section ===================================== -->
        <section class="panel full-slide" id="portfolio">
            <div class="left-img portfolio-bg">
                <h2 class="zoom_in">{{ $copy('portfolio.panel_title', 'Our Work') }}</h2>
            </div>
            <div class="right-content">
                <h3 class="sub-text-sec fade_up">{!! $copy('portfolio.heading_html') !!}</h3>
                @php
                    $portfolioImages = [
                        'assets/images/portfolio/projectimg1.png',
                        'assets/images/portfolio/projectimg2.png',
                        'assets/images/portfolio/projectimg3.png',
                        'assets/images/portfolio/projectimg4.png',
                        'assets/images/portfolio/projectimg5.png',
                        'assets/images/portfolio/projectimg6.png',
                    ];
                    $portfolioIcons = [
                        'assets/images/svg/content-svg.svg',
                        'assets/images/svg/gallery-svg.svg',
                        'assets/images/svg/youtube-svg.svg',
                        'assets/images/svg/htmlvideo-svg.svg',
                        'assets/images/svg/sound-cloud.svg',
                        'assets/images/svg/slider-svg.svg',
                    ];
                @endphp
                <div class="project-card-row">
                    @foreach ($list('portfolio.items') as $index => $project)
                        <div class="project-card zoom_in" data-bs-toggle="modal" data-bs-target="#projectPopup">
                            <img class="project-img" src="{{ asset($portfolioImages[$index] ?? $portfolioImages[0]) }}" alt="projectimg{{ $index + 1 }}">
                            <div class="card-contain">
                                <img src="{{ asset($portfolioIcons[$index] ?? $portfolioIcons[0]) }}" alt="project-icon" class="card-containe-img">
                                <p>{{ data_get($project, 'category') }}</p>
                                <h3>{{ data_get($project, 'title') }}</h3>
                            </div>
                        </div>
                    @endforeach
                </div>
                <div class="load-more-btn-main">
                    <a class="main-button" href="#">
                        <svg width="0" height="0">
                            <filter>
                                <feGaussianBlur in="SourceGraphic" stdDeviation="5" result="blur"></feGaussianBlur>
                                <feColorMatrix in="blur" values="1 0 0 0 0  0 1 0 0 0  0 0 1 0 0  0 0 0 30 -10"></feColorMatrix>
                                <feComposite in="SourceGraphic" in2="buttonShapes" operator="atop"></feComposite>
                                <feBlend in="SourceGraphic" in2="buttonShapes"></feBlend>
                            </filter>
                        </svg>
                        <span class="tp-btn-black-filter d-inline-flex align-items-center">
                            <span class="main-btn-text">{{ $copy('portfolio.load_more', 'Load More') }}</span>
                            <span class="circle-arrow-btn">
                                <img class="downarrow" src="{{ asset('assets/images/svg/button-arrow.svg') }}" alt="button-arrow">
                            </span>
                        </span>
                    </a>
                </div>
            </div>
        </section>
        <!-- ====================================== Testimonials Section ===================================== -->
        <section class="panel full-slide" id="testimonial">
            <div class="left-img testimonial-bg">
                <h2 class="zoom_in">{{ $copy('testimonials.panel_title', 'Happy Reviews') }}</h2>
            </div>
            <div class="right-content">
                <div class="testimonial-header-main">
                    <h3 class="sub-text-sec zoom_in">{!! $copy('testimonials.heading_html') !!}</h3>
                    <div class="rating-main zoom_in">
                        <h3 class="rating-diti">{{ $copy('testimonials.rating', '4.8') }}</h3>
                        <div>
                            <img src="{{ asset('assets/images/svg/ratingStar.svg') }}" alt="ratingStar">
                            <p>{{ $copy('testimonials.rating_label', '650+ Clients Rating') }}</p>
                        </div>
                    </div>
                </div>
                @php
                    $testimonialImages = [
                        'assets/images/testimonial/feedbackimg1.png',
                        'assets/images/testimonial/feedbackimg2.png',
                        'assets/images/testimonial/feedbackimg3.png',
                        'assets/images/testimonial/feedbackimg4.png',
                        'assets/images/testimonial/feedbackimg5.png',
                        'assets/images/testimonial/feedbackimg6.png',
                    ];
                @endphp
                <div class="testimonial-swiper-main zoom_in">
                    <div class="swiper testimonials-slider">
                        <div class="swiper-wrapper">
                            @foreach ($list('testimonials.items') as $index => $testimonial)
                                <div class="swiper-slide">
                                    <div class="cott-main">
                                        <img src="{{ asset('assets/images/svg/cottSvg.svg') }}" alt="cottSvg">
                                        <p class="gretwork">{{ data_get($testimonial, 'headline') }}</p>
                                    </div>
                                    <h3 class="testimonial-text">{{ data_get($testimonial, 'body') }}</h3>
                                    <svg class="slider-line" xmlns="http://www.w3.org/2000/svg" height="33" viewBox="0 0 630 33" fill="none">
                                        <path d="M630 1H100L70 31V1H0" stroke="#909090" stroke-width="2"></path>
                                    </svg>
                                    <div class="img-client-name">
                                        <img class="feedbackPersonImg" src="{{ asset($testimonialImages[$index] ?? $testimonialImages[0]) }}" alt="feedbackimg{{ $index + 1 }}">
                                        <div>
                                            <h3 class="client-name">{{ data_get($testimonial, 'name') }}</h3>
                                            <p class="studio">{{ data_get($testimonial, 'studio') }}</p>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                    <div class="asdas">
                        <div class="swiper-button-next testimonial-next">
                            <img src="{{ asset('assets/images/svg/button-arrow2.svg') }}" alt="button-arrow2">
                        </div>
                        <div class="swiper-button-prev testimonial-prev">
                            <img src="{{ asset('assets/images/svg/button-arrow.svg') }}" alt="button-arrow">
                        </div>
                    </div>
                    <div class="client-images-gp">
                        @foreach ($list('testimonials.items') as $index => $testimonial)
                            <img src="{{ asset($testimonialImages[$index] ?? $testimonialImages[0]) }}" alt="feedbackimg{{ $index + 1 }}">
                        @endforeach
                    </div>
                </div>
            </div>
        </section>
        <!-- ====================================== Resume Section ===================================== -->
        <section class="panel full-slide" id="resume">
            <div class="left-img resume-bg">
                <h2 class="zoom_in">{{ $copy('resume.panel_title', 'My RESUME') }}</h2>
            </div>
            <div class="right-content">
                <h3 class="sub-text-sec fade_up">{!! $copy('resume.heading_html') !!}</h3>
                <div class="group-split-main">
                    <div>
                        <div class="elop-main fade_up">
                            <h2 class="adewd">Education</h2>
                            <h2 class="sionate ealitiesBy">{{ $copy('resume.education_intro') }}</h2>
                        </div>
                        @foreach ($list('resume.education') as $education)
                            <div class="educ-box zoom_in">
                                <div class="cambgde-uni">
                                    <h3>{{ data_get($education, 'period') }}</h3>
                                    <p>{{ data_get($education, 'place') }}</p>
                                </div>
                                <p class="mashja">{{ data_get($education, 'title') }}</p>
                                <p class="matti">{{ data_get($education, 'description') }}</p>
                            </div>
                        @endforeach
                    </div>
                    <div class="expe-main">
                        <div class="elop-main fade_up">
                            <h2 class="adewd">Experience</h2>
                            <h2 class="sionate ealitiesBy rispu">{{ $copy('resume.experience_intro') }}</h2>
                        </div>
                        @foreach ($list('resume.experience') as $experience)
                            <div class="educ-box zoom_in">
                                <div class="cambgde-uni exper-env">
                                    <p>{{ data_get($experience, 'company') }}</p>
                                    <h3>{{ data_get($experience, 'period') }}</h3>
                                </div>
                                <p class="mashja">{{ data_get($experience, 'title') }}</p>
                                <p class="matti">{{ data_get($experience, 'description') }}</p>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="elop-main skilsss">
                    <h2 class="adewd">Design Skills</h2>
                    <h2 class="sionate ealitiesBy">{{ $copy('skills.design_intro') }}</h2>
                </div>
                <div class="skill-bars zoom_in" id="skills">
                    @foreach ($list('skills.design') as $index => $skill)
                        <div class="progresbar-counter position-relative {{ $loop->last ? 'mb-0' : '' }}" data-percent="{{ data_get($skill, 'value') }}">
                            <h3 class="progress-title">{{ data_get($skill, 'name') }}</h3>
                            <div class="progress-value"><span class="count c-counter">{{ data_get($skill, 'value') }}</span>%</div>
                            <div class="skil-progressbar" id="skil-progressbar{{ $index + 1 }}"><span></span></div>
                        </div>
                    @endforeach
                </div>

                <div class="elop-main">
                    <h2 class="adewd">Coding Skills</h2>
                    <h2 class="sionate ealitiesBy">{{ $copy('skills.coding_intro') }}</h2>
                </div>
                <div class="educ-box educ-box-slills zoom_in">
                    @foreach (array_chunk($list('skills.coding'), 3) as $chunk)
                        <div class="skills-section">
                            @foreach ($chunk as $skill)
                                <div class="skill {{ $loop->parent->last && $loop->last ? 'mb-0' : '' }}" data-percent="{{ data_get($skill, 'value') }}">
                                    <div class="skill-header">
                                        <span class="label">{{ data_get($skill, 'name') }}</span>
                                        <span class="count">0%</span>
                                    </div>
                                    <div class="dots"></div>
                                </div>
                            @endforeach
                        </div>
                    @endforeach
                </div>

                <div>
                    <div class="elop-main">
                        <h2 class="adewd">Languages Skills</h2>
                        <h2 class="sionate ealitiesBy">{{ $copy('skills.languages_intro') }}</h2>
                    </div>
                    <div class="educ-box educ-box-slills zoom_in">
                        @foreach (array_chunk($list('skills.languages'), 3) as $chunk)
                            <div class="skills-section">
                                @foreach ($chunk as $skill)
                                    <div class="skill {{ $loop->parent->last && $loop->last ? 'mb-0' : '' }}" data-percent="{{ data_get($skill, 'value') }}">
                                        <div class="skill-header">
                                            <span class="label">{{ data_get($skill, 'name') }}</span>
                                            <span class="count">0%</span>
                                        </div>
                                        <div class="dots"></div>
                                    </div>
                                @endforeach
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="coding-skill-section">
                    <div class="elop-main">
                        <h2 class="adewd">Software Expertise</h2>
                        <h2 class="sionate ealitiesBy">{{ $copy('skills.software_intro') }}</h2>
                    </div>
                    <div id="progress">
                        @foreach ($list('skills.software') as $software)
                            <div class="progress-item fade_down" data-skill="{{ data_get($software, 'name') }}" data-value="{{ data_get($software, 'value') }}"></div>
                        @endforeach
                    </div>
                </div>

                <div class="elop-main">
                    <h2 class="adewd">My Interests</h2>
                    <h2 class="sionate ealitiesBy">{{ $copy('skills.interests_intro') }}</h2>
                </div>
                <div class="interests-box-main">
                    @foreach ($list('skills.interests') as $interest)
                        <div class="interests-box zoom_in">
                            <h2>{{ data_get($interest, 'title') }}</h2>
                            <p>{{ data_get($interest, 'description') }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
        <!-- ====================================== Pricing Plan Section ===================================== -->
        <section class="panel full-slide" id="pricingplan">
            <div class="left-img pricing-bg">
                <h2 class="zoom_in">{{ $copy('pricing.panel_title', 'Pricing plan') }}</h2>
            </div>
            <div class="right-content">
                <h3 class="sub-text-sec fade_up">{!! $copy('pricing.heading_html') !!}</h3>
                <p class="helpstext unifi fade_up">{{ $copy('pricing.description') }}</p>
                @php
                    $planIcons = [
                        'assets/images/svg/basic-plan.svg',
                        'assets/images/svg/gold-plan.svg',
                        'assets/images/svg/strand-plan.svg',
                    ];
                    $plans = $list('pricing.plans');
                @endphp
                <div class="plan-boxes-miannn">
                    <div class="plan-boxes-miannn-subb">
                        @foreach (array_slice($plans, 0, 2) as $index => $plan)
                            <div class="plan-box {{ $index === 1 ? 'plan-box2' : '' }} zoom_in">
                                <div class="plan-header">
                                    <div class="basic-plan-main">
                                        <img class="basic-plan" src="{{ asset($planIcons[$index] ?? $planIcons[0]) }}" alt="plan-icon">
                                        <h3>{{ data_get($plan, 'name') }}</h3>
                                    </div>
                                    <h3 class="month-plan">{{ data_get($plan, 'price') }}<sub>{{ data_get($plan, 'period') }}</sub></h3>
                                </div>
                                <div class="plan-body">
                                    <ul>
                                        @foreach (data_get($plan, 'features', []) as $feature)
                                            <li class="{{ data_get($feature, 'included') ? 'plan-Offercheck' : 'plan-NotOffercheck' }} {{ $loop->last ? 'pb-0' : '' }}">{{ data_get($feature, 'label') }}</li>
                                        @endforeach
                                    </ul>
                                    <div class="load-more-btn-main choose-plan-btn">
                                        <a class="main-button" href="#">
                                            <span class="tp-btn-black-filter d-inline-flex align-items-center">
                                                <span class="main-btn-text">{{ $copy('pricing.button', 'Choose Plan') }}</span>
                                                <span class="circle-arrow-btn"><img class="downarrow" src="{{ asset('assets/images/svg/button-arrow.svg') }}" alt="button-arrow"></span>
                                            </span>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                    @foreach (array_slice($plans, 2) as $offset => $plan)
                        @php $index = $offset + 2; @endphp
                        <div class="plan-box zoom_in">
                            <div class="plan-header">
                                <div class="basic-plan-main">
                                    <img class="basic-plan" src="{{ asset($planIcons[$index] ?? $planIcons[0]) }}" alt="plan-icon">
                                    <h3>{{ data_get($plan, 'name') }}</h3>
                                </div>
                                <h3 class="month-plan">{{ data_get($plan, 'price') }}<sub>{{ data_get($plan, 'period') }}</sub></h3>
                            </div>
                            <div class="plan-body">
                                <ul>
                                    @foreach (data_get($plan, 'features', []) as $feature)
                                        <li class="{{ data_get($feature, 'included') ? 'plan-Offercheck' : 'plan-NotOffercheck' }} {{ $loop->last ? 'pb-0' : '' }}">{{ data_get($feature, 'label') }}</li>
                                    @endforeach
                                </ul>
                                <div class="load-more-btn-main choose-plan-btn">
                                    <a class="main-button" href="#">
                                        <span class="tp-btn-black-filter d-inline-flex align-items-center">
                                            <span class="main-btn-text">{{ $copy('pricing.button', 'Choose Plan') }}</span>
                                            <span class="circle-arrow-btn"><img class="downarrow" src="{{ asset('assets/images/svg/button-arrow.svg') }}" alt="button-arrow"></span>
                                        </span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
        <!-- ====================================== Blog Section ===================================== -->
        <section class="panel full-slide" id="blog">
            <div class="left-img blog-bg">
                <h2 class="zoom_in">{{ $copy('blog.panel_title', 'Latest News') }}</h2>
            </div>
            <div class="right-content">
                <h3 class="sub-text-sec fade_up">{!! $copy('blog.heading_html') !!}</h3>
                <p class="helpstext unifi fade_up">{{ $copy('blog.description') }}</p>
                @php
                    $blogImages = [
                        'assets/images/blog/blogImg1.png',
                        'assets/images/blog/blogImg3.png',
                        'assets/images/blog/blogImg5.png',
                        'assets/images/blog/blogImg2.png',
                        'assets/images/blog/blogImg4.png',
                        'assets/images/blog/blogImg6.png',
                    ];
                @endphp
                <div class="masonry-grid">
                    @foreach ($list('blog.posts') as $index => $post)
                        <a href="#" class="blog-card-main zoom_in" data-bs-toggle="modal" data-bs-target="#blogPopup">
                            <img class="blog-card-img" src="{{ asset($blogImages[$index] ?? $blogImages[0]) }}" alt="blogImg{{ $index + 1 }}">
                            <p class="blog-date">{{ data_get($post, 'date') }}</p>
                            <h3 class="blog-title">{{ data_get($post, 'title') }}</h3>
                            <div class="read-more-main">
                                <p>{{ $copy('blog.read_more', 'READ MORE') }}</p>
                                <img src="{{ asset('assets/images/svg/button-arrow.svg') }}" alt="button-arrow">
                            </div>
                        </a>
                    @endforeach
                </div>
                <div class="load-more-btn-main mt-0">
                    <a class="main-button" href="#">
                        <span class="tp-btn-black-filter d-inline-flex align-items-center">
                            <span class="main-btn-text">{{ $copy('blog.load_more', 'Load More') }}</span>
                            <span class="circle-arrow-btn"><img class="downarrow" src="{{ asset('assets/images/svg/button-arrow.svg') }}" alt="button-arrow"></span>
                        </span>
                    </a>
                </div>
            </div>
        </section>
        <!-- ====================================== Contact Section ===================================== -->
        <section class="panel full-slide" id="contact">
            <div class="left-img contact-bg">
                <h2 class="zoom_in">{{ $copy('contact.panel_title', 'Contact me') }}</h2>
            </div>
            <div class="right-content">
                <h3 class="sub-text-sec fade_up">{!! $copy('contact.heading_html') !!}</h3>
                <p class="helpstext unifi fade_up">{{ $copy('contact.description') }}</p>
                <div class="main-box-contact">
                    <div class="contact-box-main zoom_in">
                        <div class="mobile-icon-main"><img src="{{ asset('assets/images/svg/email.svg') }}" alt="email"></div>
                        <div>
                            <p class="contact-email-text">{{ $copy('contact.email_label', 'EMAIL') }}</p>
                            <p class="contact-email"><a href="mailto:{{ $copy('contact.email') }}">{{ $copy('contact.email') }}</a></p>
                        </div>
                    </div>
                    <div class="contact-box-main zoom_in">
                        <div class="mobile-icon-main"><img src="{{ asset('assets/images/svg/phone.svg') }}" alt="phone"></div>
                        <div>
                            <p class="contact-email-text">{{ $copy('contact.phone_label', 'PHONE') }}</p>
                            <p class="contact-email"><a href="tel:{{ preg_replace('/[^0-9+]/', '', $copy('contact.phone')) }}">{{ $copy('contact.phone') }}</a></p>
                        </div>
                    </div>
                </div>
                <iframe class="map-iframe" src="{{ $copy('contact.map_embed_url') }}" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                <div class="contact-form-box">
                    <h3 class="sub-text-sec">{!! $copy('contact.form_heading_html') !!}</h3>
                    <p class="helpstext unifi pb-0">{{ $copy('contact.form_description') }}</p>
                    <form id="contactForm">
                        <div class="form-row">
                            <input type="text" placeholder="{{ $copy('contact.name_placeholder') }}" name="name" id="name" autocomplete="off" required>
                            <input type="email" placeholder="{{ $copy('contact.email_placeholder') }}" name="email" id="email" autocomplete="off" required>
                        </div>
                        <label class="interest" for="interest">{{ $copy('contact.interest_label') }}</label>
                        <select required class="custom-select" id="interest" name="interest">
                            <option value="">Select your interested project</option>
                            @foreach ($list('contact.interest_options') as $option)
                                <option value="{{ data_get($option, 'value') }}">{{ data_get($option, 'label') }}</option>
                            @endforeach
                        </select>
                        <label class="interest" for="budget">{{ $copy('contact.budget_label') }}</label>
                        <select required class="custom-select" id="budget" name="budget">
                            <option value="">Select your project budget</option>
                            @foreach ($list('contact.budget_options') as $option)
                                <option value="{{ data_get($option, 'value') }}">{{ data_get($option, 'label') }}</option>
                            @endforeach
                        </select>
                        <label class="interest" for="request">{{ $copy('contact.request_label') }}</label>
                        <textarea placeholder="{{ $copy('contact.request_placeholder') }}" rows="4" name="message" id="request" required></textarea>
                        <a class="main-button" href="#">
                            <span class="tp-btn-black-filter d-inline-flex align-items-center">
                                <span class="main-btn-text">{{ $copy('contact.submit_button', 'Submit Now') }}</span>
                                <span class="circle-arrow-btn"><img class="downarrow" src="{{ asset('assets/images/svg/button-arrow.svg') }}" alt="button-arrow"></span>
                            </span>
                        </a>
                    </form>
                </div>
            </div>
        </section>
    </div>
    <!-- PopUP Design  -->
    <div class="modal fade" id="projectPopup" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable content-modal">
            <div class="modal-content">
                <div class="modal-body contain-body">
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    <img class="content-popUpimg" src="{{ asset('assets/images/portfolio/content-popUpimg.png') }}"
                        alt="content-popUpimg">
                    <h2 class="project-heding">Unique Product Design</h2>
                    <p class="uild">I help you build brand for your business at an affordable price. Thousands of
                        clients have procured exceptional results while working with our dedicated team. when an unknown
                        printer took a galley of type and scrambled it to make a type specimen book.</p>
                    <div class="project-deatil-box">
                        <h2 class="project-deatil">Project details</h2>
                        <div class="project-deatil-box-sub">
                            <div>
                                <p>Software</p>
                                <h3>Flutter, Figma</h3>
                            </div>
                            <div>
                                <p>Client</p>
                                <h3>Eunice Mills</h3>
                            </div>
                            <div>
                                <p class="proejt-date">Date</p>
                                <h3>25 Apr, 2026</h3>
                            </div>
                        </div>
                    </div>
                    <h2 class="overview-text">overview</h2>
                    <p class="mattis">Ullamcorper nunc mattis volutpat volutpat sed natoque eget fermentum. Tortor
                        rhoncus nisl purus cras pharetra sit adipiscing. Amet vel blandit dolor neque malesuada
                        venenatis morbi tincidunt lorem. Lorem vulputate id in risus adipiscing lectus enim. Semper et
                        velit risus arcu in dapibus turpis scelerisque. Et nunc id tristique a pharetra accumsan magna.
                    </p>
                    <div class="ullamcorper-nunc">
                        <ul class="ullamcorper-volutpat">
                            <li>Ullamcorper nunc mattis volutpat volutpat sed natoque eget fermentum.</li>
                            <li>Tortor rhoncus nisl purus cras pharetra sit adipiscing.</li>
                            <li>Amet vel blandit dolor neque malesuada venenatis morbi tincidunt lorem.</li>
                            <li>Lorem vulputate id in risus adipiscing lectus enim.</li>
                            <li>Semper et velit risus arcu in dapibus turpis scelerisque.</li>
                            <li>Et nunc id tristique a pharetra accumsan magna.</li>
                        </ul>
                    </div>
                    <div class="content-popUpimg-mian">
                        <img src="{{ asset('assets/images/portfolio/content-popUpimg2.png') }}" alt="content-popUpimg2">
                        <img src="{{ asset('assets/images/portfolio/content-popUpimg3.png') }}" alt="content-popUpimg3">
                    </div>
                    <p class="mattis pt-0">Ullamcorper nunc mattis volutpat volutpat sed natoque eget fermentum. Tortor
                        rhoncus nisl purus cras pharetra sit adipiscing. Amet vel blandit dolor neque malesuada
                        venenatis morbi tincidunt lorem.
                    </p>
                    <h2 class="overview-text conclusion">Conclusion</h2>
                    <p class="mattis">Lorem ipsum dolor sit amet consectetur. Risus dictum vitae eget ornare amet amet.
                        Enim magna at elit velit semper at tortor quis ipsum. Malesuada gravida vulputate velit cursus
                        diam volutpat cras pharetra. Vitae malesuada mauris ultricies nulla eget mauris. Posuere sem
                        dolor id ullamcorper quam at enim porta ultricies. Tincidunt ornare pulvinar at mattis facilisi
                        eu.
                    </p>
                    <div class="prv-next-main">
                        <h3 class="overview-text">previous</h3>
                        <h3 class="overview-text">next</h3>
                    </div>
                    <div class="content-blog">
                        <div class="project-card">
                            <img class="project-img" src="{{ asset('assets/images/portfolio/projectimg5.png') }}" alt="projectimg5">
                            <div class="card-contain">
                                <img src="{{ asset('assets/images/svg/sound-cloud.svg') }}" alt="sound-cloud"
                                    class="card-containe-img">
                                <p>SOUND CLOUD</p>
                                <h3>Next Generation</h3>
                            </div>
                        </div>
                        <div class="project-card">
                            <img class="project-img" src="{{ asset('assets/images/portfolio/projectimg6.png') }}" alt="projectimg6">
                            <div class="card-contain">
                                <img src="{{ asset('assets/images/svg/slider-svg.svg') }}" alt="slider-svg" class="card-containe-img">
                                <p>SLIDER</p>
                                <h3>Avtar Yoga Space</h3>
                            </div>
                        </div>
                    </div>
                    <button class="portfolio_close d-flex justify-content-center align-items-center"
                        data-bs-dismiss="modal">
                        <span class="close_txt">CLOSE</span>
                    </button>
                </div>
            </div>
        </div>
    </div>
    <!-- Blog PopUp Design  -->
    <div class="modal fade" id="blogPopup" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable content-modal">
            <div class="modal-content">
                <div class="modal-body contain-body">
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    <h2 class="single-blog-date">Development | Date: January 31, 2026</h2>
                    <h2 class="project-heding boes">Boes my website need a blog?</h2>
                    <p class="uild angin">Our pieces, ranging from sophisticated office chairs to versatile home
                        furniture, embody a unique blend of style, functionality, and ergonomic excellence. Venture into
                        the Aevoe universe and experience how our furniture transforms your daily living and working
                        spaces into realms of elegance and comfort.</p>
                    <img class="content-popUpimg blogPopUpimg" src="{{ asset('assets/images/blog/blogPopUpimg.png') }}"
                        alt="blogPopUpimg">
                    <p class="uild">Scelerisque enim id neque erat nibh at a viverra. Vivamus turpis placerat
                        donec dignissim interdum. Enim mi est aliquet at arcu. Vestibulum enim faucibus duis netus.
                        Blandit felis egestas vel consectetur. Euismod tortor bibendum amet massa dignissim ut vulputate
                        tortor enim. Cursus eget fermentum blandit orci venenatis vitae sit tellus. Viverra nibh lorem
                        et pretium neque eget. Commodo vel quis sit enim eget sollicitudin morbi. Suspendisse
                        suspendisse diam euismod elementum in.</p>
                    <p class="uild pt-3">Faucibus iaculis sit ut ultricies risus urna nulla viverra. Dolor sapien
                        varius ac libero ipsum pharetra. Tempor lectus justo nisi odio sit sit fusce. Accumsan nulla
                        eleifend massa dignissim mi arcu eleifend auctor. Morbi adipiscing elementum porttitor imperdiet
                        faucibus. Imperdiet lorem at et eu sit odio est augue. Dictumst eleifend ornare varius tristique
                        accumsan ac.</p>
                    <div class="content-popUpimg-mian">
                        <img src="{{ asset('assets/images/blog/blogPopUpimg2.png') }}" alt="blogPopUpimg2">
                        <img src="{{ asset('assets/images/blog/blogPopUpimg3.png') }}" alt="blogPopUpimg3">
                    </div>
                    <div class="project-deatil-box ualitret">
                        <p class="">For me, the design — it is the quality of life. Good design has little to do with
                            trends. Tired of listening to how he try to give the status of a frivolous fashion
                            phenomenon. In my opinion, the designer should strive to do more than separate things.</p>
                        <h2 class="tonio">Antonio Citterio</h2>
                    </div>
                    <h2 class="overview-text">Why Design Themes Matter</h2>
                    <p class="mattis">Design themes are more than just templates—they establish the tone for your
                        website and influence how users interact with it. A thoughtfully crafted theme provides the
                        tools to build a visually appealing, highly functional website while saving you time and effort.
                    </p>
                    <div class="ullamcorper-nunc">
                        <ul class="ullamcorper-volutpat">
                            <li>Design — is not how the object looks, but how it works.</li>
                            <li>Good design — is innovative.</li>
                            <li>A good design — is as little design as possible.</li>
                            <li>Good design — aesthetic.</li>
                        </ul>
                    </div>
                    <p class="mattis pt-0">Think about the content that you want to invest in a created object, and only
                        then will form. The thing is your spirit. A spirit unlike forms hard copy.
                    </p>
                    <h2 class="overview-text conclusion">Simple gallery</h2>
                    <p class="mattis">I want to create beautiful things, even if it’s not necessary for anyone, as a
                        fight against ugly things. This is my intention.
                    </p>
                    <div class="blogPopUpimg-container">
                        <img class="blogPopUpimg4" src="{{ asset('assets/images/blog/blogPopUpimg4.png') }}" alt="blogPopUpimg4">
                        <img class="blogPopUpimg5" src="{{ asset('assets/images/blog/blogPopUpimg5.png') }}" alt="blogPopUpimg5">
                    </div>
                    <p class="mattis pt-0">Many online stores struggle with outdated designs, unclear navigation, and
                        sluggish performance. These issues often lead to high bounce rates, abandoned carts, and lost
                        revenue. The goal of any redesign is to address these problems while ensuring the site remains
                        aligned with the brand’s identity.
                    </p>
                    <div class="tag-list-medi-list-main">
                        <div class="content-more-box tgs-box mt-0 mb-0">
                            <h2 class="tags">Tags:</h2>
                            <ul class="tag-list-main">
                                <li><a href="#">Design</a></li>
                                <li><a href="#">WordPress</a></li>
                                <li><a href="#">Developer</a></li>
                            </ul>
                        </div>
                        <div class="content-more-box tgs-box mt-0 mb-0">
                            <h2 class="tags">Share:</h2>
                            <ul class="tag-list-main tag-box-media">
                                <li>
                                    <a href="#">
                                        <svg width="20" height="20" viewBox="0 0 20 20" fill="none">
                                            <path
                                                d="M11.6668 11.2501H13.7502L14.5835 7.91675H11.6668V6.25008C11.6668 5.39226 11.6668 4.58341 13.3335 4.58341H14.5835V1.7835C14.3121 1.74746 13.286 1.66675 12.2026 1.66675C9.9405 1.66675 8.3335 3.04746 8.3335 5.58317V7.91675H5.8335V11.2501H8.3335V18.3334H11.6668V11.2501Z">
                                            </path>
                                        </svg>
                                    </a>
                                </li>
                                <li>
                                    <a href="#">
                                        <svg width="20" height="20" viewBox="0 0 20 20" fill="none">
                                            <path
                                                d="M14.7397 2.552L10.5757 7.31179L6.97554 2.552H1.76123L7.99151 10.6988L2.08665 17.4478H4.61512L9.1725 12.2404L13.1554 17.4478H18.2406L11.746 8.86175L17.2667 2.552H14.7397ZM13.8528 15.9353L4.71213 3.98506H6.21471L15.253 15.9353H13.8528Z">
                                            </path>
                                        </svg>
                                    </a>
                                </li>
                                <li>
                                    <a href="#">
                                        <svg width="20" height="20" viewBox="0 0 20 20" fill="none">
                                            <path
                                                d="M10.0008 1.66675C14.6032 1.66675 18.3342 5.39771 18.3342 10.0001C18.3342 14.6024 14.6032 18.3334 10.0008 18.3334C8.47258 18.3334 7.04042 17.9221 5.80905 17.204L1.67096 18.3334L2.7976 14.193C2.07911 12.9614 1.66748 11.5288 1.66748 10.0001C1.66748 5.39771 5.39844 1.66675 10.0008 1.66675ZM6.9936 6.09036C6.88577 6.09793 6.78006 6.12426 6.68381 6.17351C6.6116 6.21045 6.54456 6.26384 6.43924 6.3633C6.33978 6.45721 6.28214 6.53922 6.22141 6.6183C5.91332 7.01941 5.74774 7.51179 5.75081 8.01756C5.75249 8.42641 5.85869 8.82375 6.02641 9.19475C6.36651 9.94708 6.9274 10.7424 7.66828 11.48C7.84625 11.6572 8.02061 11.8362 8.20861 12.0017C9.12816 12.8114 10.224 13.3952 11.4089 13.7069C11.4089 13.7069 11.8756 13.7786 11.8824 13.779C12.037 13.7873 12.1913 13.7762 12.3461 13.7682C12.5888 13.7557 12.8258 13.6901 13.0403 13.5758C13.1782 13.5024 13.2435 13.4659 13.3592 13.3929C13.3592 13.3929 13.3947 13.3689 13.4632 13.3179C13.5757 13.2341 13.6452 13.1751 13.7388 13.0779C13.8078 13.0062 13.8672 12.9216 13.913 12.8262C13.9782 12.6902 14.0437 12.4306 14.0698 12.215C14.0897 12.0503 14.0837 11.9603 14.0816 11.9046C14.078 11.8149 14.0039 11.7227 13.9227 11.6835L13.4382 11.4657C13.4382 11.4657 12.7136 11.1503 12.2704 10.9482C12.2242 10.9271 12.1737 10.9173 12.123 10.9142C12.0118 10.9074 11.8872 10.9364 11.808 11.0199C11.8038 11.0182 11.7487 11.0659 11.1457 11.7963C11.1125 11.8361 11.0346 11.9225 10.8998 11.9144C10.8795 11.913 10.8592 11.9101 10.8395 11.9049C10.7849 11.8905 10.7317 11.8715 10.6797 11.8495C10.5767 11.8057 10.5405 11.7892 10.4701 11.7588C9.989 11.5487 9.5475 11.2675 9.15725 10.9234C9.05258 10.8312 8.95525 10.732 8.85491 10.6347C8.50475 10.2953 8.21807 9.93433 8.00481 9.57825C7.99316 9.55883 7.97522 9.53075 7.9559 9.49933C7.92101 9.44258 7.88252 9.37508 7.87046 9.32875C7.83948 9.20616 7.92166 9.10766 7.92166 9.10766C7.92166 9.10766 8.12449 8.88591 8.21873 8.76533C8.3094 8.64925 8.38766 8.53575 8.4375 8.45483C8.53566 8.29702 8.56675 8.13393 8.51516 8.00811C8.28136 7.43812 8.04015 6.87121 7.79155 6.30753C7.74248 6.19629 7.59654 6.11546 7.46382 6.10014C7.41887 6.09495 7.37396 6.08973 7.32882 6.08676C7.21711 6.08131 7.10516 6.08251 6.9936 6.09036Z">
                                            </path>
                                        </svg>
                                    </a>
                                </li>
                                <li>
                                    <a href="#">
                                        <svg width="20" height="20" viewBox="0 0 20 20" fill="none">
                                            <path
                                                d="M5.78357 4.16669C5.78326 4.84528 5.37157 5.45593 4.74262 5.71069C4.11367 5.96546 3.39306 5.81346 2.92059 5.32637C2.44811 4.83928 2.31813 4.11437 2.59192 3.49347C2.86572 2.87257 3.48862 2.47966 4.1669 2.50002C5.0678 2.52706 5.78398 3.26539 5.78357 4.16669ZM5.83357 7.06669H2.50024V17.5H5.83357V7.06669ZM11.1003 7.06669H7.78357V17.5H11.0669V12.025C11.0669 8.975 15.0419 8.69166 15.0419 12.025V17.5H18.3336V10.8917C18.3336 5.75002 12.4503 5.94169 11.0669 8.46666L11.1003 7.06669Z">
                                            </path>
                                        </svg>
                                    </a>
                                </li>
                                <li>
                                    <a href="#">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20"
                                            viewBox="0 0 20 20" fill="none">
                                            <path
                                                d="M1.78977 9.84167C6.16258 7.93654 9.0785 6.68053 10.5374 6.07369C14.7031 4.34105 15.5687 4.04008 16.1328 4.03014C16.2569 4.02795 16.5344 4.0587 16.7141 4.20454C16.8658 4.32767 16.9076 4.49401 16.9276 4.61075C16.9476 4.7275 16.9724 4.99345 16.9527 5.20125C16.7269 7.57311 15.7502 13.329 15.2532 15.9855C15.043 17.1096 14.629 17.4864 14.2282 17.5233C13.3571 17.6035 12.6956 16.9477 11.8519 16.3947C10.5317 15.5293 9.78591 14.9905 8.50441 14.146C7.02345 13.1701 7.9835 12.6337 8.8275 11.7571C9.04841 11.5277 12.8864 8.03673 12.9607 7.72004C12.9699 7.68044 12.9786 7.5328 12.8908 7.45484C12.8032 7.37688 12.6737 7.40354 12.5803 7.42475C12.4479 7.4548 10.3388 8.84875 6.2532 11.6068C5.65456 12.0178 5.11234 12.2181 4.62652 12.2076C4.09094 12.196 3.0607 11.9048 2.29483 11.6558C1.35545 11.3504 0.608856 11.189 0.673868 10.6704C0.70773 10.4003 1.0797 10.1241 1.78977 9.84167Z">
                                            </path>
                                        </svg>
                                    </a>
                                </li>
                                <li>
                                    <a href="#">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20"
                                            viewBox="0 0 20 20" fill="none">
                                            <path
                                                d="M10.8838 6.75902L12.0623 7.93753C14.3404 10.2156 14.3404 13.909 12.0623 16.1871L11.7677 16.4817C9.48963 18.7598 5.79617 18.7598 3.51811 16.4817C1.24006 14.2037 1.24006 10.5102 3.51811 8.23216L4.69663 9.41072C3.06945 11.0379 3.06945 13.676 4.69663 15.3032C6.32381 16.9304 8.96196 16.9304 10.5892 15.3032L10.8838 15.0086C12.511 13.3814 12.511 10.7432 10.8838 9.11605L9.7053 7.93753L10.8838 6.75902ZM16.4817 11.7677L15.3032 10.5892C16.9304 8.96196 16.9304 6.32381 15.3032 4.69663C13.676 3.06945 11.0379 3.06945 9.41072 4.69663L9.11605 4.99126C7.48886 6.61844 7.48886 9.25663 9.11605 10.8838L10.2945 12.0623L9.11605 13.2408L7.93753 12.0623C5.65947 9.7843 5.65947 6.09081 7.93753 3.81275L8.23216 3.51811C10.5102 1.24006 14.2037 1.24006 16.4817 3.51811C18.7598 5.79617 18.7598 9.48963 16.4817 11.7677Z">
                                            </path>
                                        </svg>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <div class="prv-next-main">
                        <h3 class="overview-text">previous</h3>
                        <h3 class="overview-text">next</h3>
                    </div>
                    <div class="content-blog">
                        <a href="#" class="blog-card-main mb-0" data-bs-toggle="modal" data-bs-target="#blogPopup">
                            <img class="blog-card-img" src="{{ asset('assets/images/blog/blogImg6.png') }}" alt="blogImg6">
                            <p class="blog-date">APRIL 10, 2026 - DESIGN</p>
                            <h3 class="blog-title">8 Effective Inbound Marketing Examples</h3>
                            <div class="read-more-main">
                                <p>READ MORE</p>
                                <img src="{{ asset('assets/images/svg/button-arrow.svg') }}" alt="button-arrow">
                            </div>
                        </a>
                        <a href="#" class="blog-card-main mb-0" data-bs-toggle="modal" data-bs-target="#blogPopup">
                            <img class="blog-card-img" src="{{ asset('assets/images/blog/blogImg2.png') }}" alt="blogImg2">
                            <p class="blog-date">APRIL 22, 2026 - DEVELOPMENT</p>
                            <h3 class="blog-title">Best 10 App for Digital Transformation</h3>
                            <div class="read-more-main">
                                <p>READ MORE</p>
                                <img src="{{ asset('assets/images/svg/button-arrow.svg') }}" alt="button-arrow">
                            </div>
                        </a>
                    </div>
                    <button class="portfolio_close d-flex justify-content-center align-items-center"
                        data-bs-dismiss="modal">
                        <span class="close_txt">CLOSE</span>
                    </button>
                </div>
            </div>
        </div>
    </div>
    <script src="{{ asset('assets/javascript/jquery.js') }}"></script>
    <script src="{{ asset('assets/javascript/swiper.min.js') }}"></script>
    <script src="{{ asset('assets/javascript/bootstrap.min.js') }}"></script>
    <script src="{{ asset('assets/javascript/gsap.js') }}"></script>
    <script src="{{ asset('assets/javascript/typing.js') }}"></script>
    <script>
        window.siteTypingStrings = @json($list('hero.typing'));
    </script>
    <script src="{{ asset('assets/javascript/smooth-scroll.js') }}"></script>
    <script src="{{ asset('assets/javascript/script.js') }}"></script>
</body>
</html>
