@extends('layouts.app')

@section('content')

<div id="pageLoader" class="page-loader">
    <div class="loader-box">
        <div class="loader-ring"></div>
        <h5 class="text-white mt-3 mb-0">Loading Estate...</h5>
    </div>
</div>

<div id="pageWrap" class="page-wrap hidden-page">

<section id="home" class="hero-section py-5">
    <div class="container py-4">
        <div class="row align-items-center g-4">
            <div class="col-lg-7 hero-copy">
                <span class="badge bg-info text-dark mb-3">Real Estate Platform</span>
                <h1 class="display-5 fw-bold text-white mb-3">
                    Find your next home with a premium 3D listing experience
                </h1>
                <p class="lead text-light mb-4">
                    Explore apartments, villas, houses, and land with a modern layout, smart navigation, and instant enquiry support.
                </p>
                <div class="d-flex gap-3 flex-wrap">
                    <a href="#properties" class="btn btn-primary btn-lg">Browse Properties</a>
                    <a href="#contact" class="btn btn-outline-light btn-lg">Enquiry Now</a>
                </div>
            </div>

            <div class="col-lg-5">
                <div class="hero-glow-card tilt-card layered-image-card">
                    <img src="{{ asset('images/homepage/homepage.jpg') }}" class="hero-image" alt="Featured property">
                </div>
            </div>
        </div>
    </div>
</section>

<section id="services" class="section-pad">
    <div class="container">
        <div class="section-title text-center mb-5">
            <span class="badge bg-info text-dark mb-2">Services</span>
            <h2 class="fw-bold text-white">What We Offer</h2>
        </div>
        <div class="row g-4">
            @php
                $services = [
                    ['icon' => '🏠', 'title' => 'Buy Property', 'text' => 'Find verified homes and plots in premium locations.'],
                    ['icon' => '🔎', 'title' => 'Smart Search', 'text' => 'Quickly shortlist properties by type, city, and budget.'],
                    ['icon' => '📞', 'title' => 'Instant Enquiry', 'text' => 'Send enquiries directly from the property page.'],
                    ['icon' => '🧠', 'title' => 'AI Suggestions', 'text' => 'Get intelligent recommendations based on your preferences.'],
                ];
            @endphp
            @foreach($services as $service)
            <div class="col-md-6 col-lg-3">
                <div class="info-card big-service-card tilt-card h-100 text-center">
                    <div class="service-icon">{{ $service['icon'] }}</div>
                    <h4 class="mt-3 text-white">{{ $service['title'] }}</h4>
                    <p class="text-light mb-0">{{ $service['text'] }}</p>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

<section id="properties" class="section-pad">
    <div class="container">
        <div class="section-title text-center mb-5">
            <span class="badge bg-info text-dark mb-2">Properties</span>
            <h2 class="fw-bold text-white">Featured Listings</h2>
        </div>

        <div class="row g-4">
            @foreach($properties as $property)
<div class="col-12 col-sm-6 col-lg-3">
    <a href="{{ route('property.show', $property) }}" class="property-link">
        <div class="property-card hover-property tilt-card h-100">
            <div class="card-image-wrap">
                <img src="{{ asset('storage/' . $property->featured_image) }}" alt="{{ $property->title }}" class="card-image">
                <div class="property-hover">
                    <span class="badge bg-info text-dark mb-2">{{ $property->propertyType->name ?? '-' }}</span>
                    <h5 class="text-white mb-2">{{ $property->title }}</h5>
                    <p class="mb-1"><strong>Sq.ft:</strong> {{ $property->sq_ft ?? '-' }}</p>
                    <p class="mb-1"><strong>Location:</strong> {{ $property->city }}</p>
                    <p class="mb-1"><strong>Rooms:</strong> {{ $property->rooms ?? '-' }}</p>
                    <p class="mb-1"><strong>Bathrooms:</strong> {{ $property->bathrooms ?? '-' }}</p>
                    <h4 class="price-tag mt-2 mb-0">₹{{ number_format($property->price) }}</h4>
                </div>
            </div>
        </div>
    </a>
</div>
@endforeach
        </div>
    </div>
</section>

<section id="about" class="section-pad">
    <div class="container">
        <div class="row g-4 align-items-center">
            <div class="col-lg-6">
                <div class="stacked-media">
                    <div class="about-img layered-image-card layer-one tilt-card">
                        <img src="{{ asset('images/properties/property_2.png') }}" alt="About image 1">
                    </div>
                    <div class="about-img layered-image-card layer-two tilt-card">
                        <img src="{{ asset('images/properties/property_3.png') }}" alt="About image 2">
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <span class="badge bg-info text-dark mb-2">About Us</span>
                <h2 class="fw-bold text-white mb-3">We build confidence in every property decision</h2>
                <p class="text-light mb-4">
                    EstateAI is a modern real-estate platform designed to help buyers discover the right property faster.
                    We combine clean design, clear property information, and a smooth enquiry experience to make browsing simple and elegant.
                </p>
                <div class="row g-3">
                    <div class="col-6">
                        <div class="counter-card tilt-card">
                            <h3 class="counter" data-count="250">0+</h3>
                            <p>Projects Complete</p>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="counter-card tilt-card">
                            <h3 class="counter" data-count="180">0+</h3>
                            <p>Happy Clients</p>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="counter-card tilt-card">
                            <h3 class="counter" data-count="96">0+</h3>
                            <p>Project Value</p>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="counter-card tilt-card">
                            <h3 class="counter" data-count="12">0+</h3>
                            <p>Years of Trust</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section-pad">
    <div class="container">
        <div class="row g-4">
            <div class="col-md-6">
                <div class="vision-card large-vision tilt-card h-100">
                    <div class="mini-icon">👁️</div>
                    <h2 class="text-white">Our Vision</h2>
                    <p class="text-light mb-0">
                        To become the most trusted digital destination for real-estate discovery, combining technology, design,
                        and transparency for every buyer, seller, and investor.
                    </p>
                </div>
            </div>
            <div class="col-md-6">
                <div class="vision-card large-vision tilt-card h-100">
                    <div class="mini-icon">🎯</div>
                    <h2 class="text-white">Our Mission</h2>
                    <p class="text-light mb-0">
                        To simplify property searching with intelligent experiences, beautiful presentation, and fast communication
                        between buyers and agents through a premium online journey.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<section id="contact" class="section-pad">
    <div class="container">
        <div class="section-title text-center mb-5">
            <span class="badge bg-info text-dark mb-2">Enquiry</span>
            <h2 class="fw-bold text-white">Send Your Message</h2>
        </div>
        <div class="row g-4 align-items-stretch">
            <div class="col-lg-6">
                <div class="contact-panel h-100">
                    <div id="formAlert"></div>
                    <form id="enquiryForm" class="contact-form">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">Name</label>
                            <input type="text" class="form-control" name="name">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Mobile Number</label>
                            <input type="text" class="form-control" name="mobile">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" class="form-control" name="email">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Message</label>
                            <textarea class="form-control" name="message" rows="4"></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary w-100 btn-lg">Submit Enquiry</button>
                    </form>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="contact-images h-100 stacked-cards-wrap">
                    <div class="contact-img card-stack one tilt-card">
                        <img src="{{ asset('images/contacts/contact_1.png') }}" alt="Contact image 1">
                    </div>
                    <div class="contact-img card-stack two tilt-card">
                        <img src="{{ asset('images/contacts/contact_2.png') }}" alt="Contact image 2">
                    </div>
                    <div class="contact-img card-stack three tilt-card">
                        <img src="{{ asset('images/contacts/contact_3.png') }}" alt="Contact image 3">
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section id="agents" class="section-pad">
    <div class="container">
        <div class="section-title text-center mb-5">
            <span class="badge bg-info text-dark mb-2">Agents</span>
            <h2 class="fw-bold text-white">Meet Our Agents</h2>
        </div>

        <div class="agents-marquee">
            <div class="agents-track">
                <div class="agent-card tilt-card text-center h-100">
                    <div class="agent-image-wrap">
                        <img src="{{ asset('images/agents/agent_1.png') }}" class="agent-photo" alt="Ananya Rao">
                        <div class="agent-hover">
                            <h5 class="text-white mb-1">Ananya Rao</h5>
                            <p class="text-light mb-0">Senior Property Consultant</p>
                        </div>
                    </div>
                    <h5 class="text-white mt-3 mb-1">Ananya Rao</h5>
                    <p class="text-light mb-0">Senior Property Consultant</p>
                </div>

                <div class="agent-card tilt-card text-center">
                    <img src="{{ asset('images/agents/agent_2.png') }}" class="agent-photo" alt="Rahul Sharma">
                    <h5 class="text-white mt-3 mb-1">Rahul Sharma</h5>
                    <p class="text-light mb-0">Luxury Homes Specialist</p>
                </div>

                <div class="agent-card tilt-card text-center">
                    <img src="{{ asset('images/agents/agent_3.png') }}" class="agent-photo" alt="Meera Iyer">
                    <h5 class="text-white mt-3 mb-1">Meera Iyer</h5>
                    <p class="text-light mb-0">Commercial Property Expert</p>
                </div>

                <div class="agent-card tilt-card text-center">
                    <img src="{{ asset('images/agents/agent_4.png') }}" class="agent-photo" alt="Arjun Menon">
                    <h5 class="text-white mt-3 mb-1">Arjun Menon</h5>
                    <p class="text-light mb-0">Investment Advisor</p>
                </div>

                <div class="agent-card tilt-card text-center">
                    <img src="{{ asset('images/agents/agent_5.png') }}" class="agent-photo" alt="Sana Khan">
                    <h5 class="text-white mt-3 mb-1">Sana Khan</h5>
                    <p class="text-light mb-0">Residential Property Expert</p>
                </div>

                <div class="agent-card tilt-card text-center">
                    <img src="{{ asset('images/agents/agent_6.png') }}" class="agent-photo" alt="Vikram Shetty">
                    <h5 class="text-white mt-3 mb-1">Vikram Shetty</h5>
                    <p class="text-light mb-0">Property Sales Lead</p>
                </div>

                {{-- <div class="agent-card tilt-card text-center">
                    <img src="{{ asset('images/property2.jpg') }}" class="agent-photo" alt="Ananya Rao">
                    <h5 class="text-white mt-3 mb-1">Ananya Rao</h5>
                    <p class="text-light mb-0">Senior Property Consultant</p>
                </div>

                <div class="agent-card tilt-card text-center">
                    <img src="{{ asset('images/property3.jpg') }}" class="agent-photo" alt="Rahul Sharma">
                    <h5 class="text-white mt-3 mb-1">Rahul Sharma</h5>
                    <p class="text-light mb-0">Luxury Homes Specialist</p>
                </div> --}}
            </div>
        </div>
    </div>
</section>

<section id="reviews" class="section-pad">
    <div class="container">
        <div class="section-title text-center mb-5">
            <span class="badge bg-info text-dark mb-2">Reviews</span>
            <h2 class="fw-bold text-white">What Clients Say</h2>
        </div>

        <div class="row g-4 align-items-start">
            <div class="col-lg-5">
                <div class="review-content review-header-side">
                    <h3 class="text-white">Trusted by buyers and sellers</h3>
                    <p class="text-light">
                        We focus on clarity, speed, and a premium browsing experience that helps users make confident property decisions.
                    </p>
                </div>
            </div>

            <div class="col-lg-7">
                <div class="review-marquee">
                    <div class="review-track">
                        <div class="review-card tilt-card mb-3">
                            <div class="review-stars mb-3">
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                            </div>
                            <p class="text-light mb-3">
                                “The UI is very impressive. The 3D cards, smooth scrolling, and enquiry flow make the platform feel premium and modern.”
                            </p>
                            <h6 class="text-white mb-0">- Priya N.</h6>
                        </div>

                        <div class="review-card tilt-card mb-3">
                            <div class="review-stars mb-3">
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                            </div>
                            <p class="text-light mb-3">
                                “This is the kind of frontend that gets attention in interviews. Clean sections, strong visuals, and a professional layout.”
                            </p>
                            <h6 class="text-white mb-0">- Imran K.</h6>
                        </div>

                        <div class="review-card tilt-card mb-3">
                            <div class="review-stars mb-3">
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                            </div>
                            <p class="text-light mb-3">
                                “Great presentation, strong animations, and a really polished feel for a real-estate showcase.”
                            </p>
                            <h6 class="text-white mb-0">- Sneha M.</h6>
                        </div>

                        <div class="review-card tilt-card mb-3">
                            <div class="review-stars mb-3">
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                            </div>
                            <p class="text-light mb-3">
                                “Very clean and interactive design. It looks like a premium product website.”
                            </p>
                            <h6 class="text-white mb-0">- Arvind P.</h6>
                        </div>

                        <div class="review-card tilt-card mb-3">
                            <div class="review-stars mb-3">
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                            </div>
                            <p class="text-light mb-3">
                                “The scrolling testimonial effect is smooth and gives the page a high-end feel.”
                            </p>
                            <h6 class="text-white mb-0">- Nisha R.</h6>
                        </div>

                        <div class="review-card tilt-card mb-3">
                            <div class="review-stars mb-3">
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                            </div>
                            <p class="text-light mb-3">
                                “The design looks modern and professional, exactly what an assignment should showcase.”
                            </p>
                            <h6 class="text-white mb-0">- Karthik S.</h6>
                        </div>

                        <div class="review-card tilt-card mb-3">
                            <div class="review-stars mb-3">
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                            </div>
                            <p class="text-light mb-3">
                                “Nice animation, good spacing, and the overall layout feels like a real product.”
                            </p>
                            <h6 class="text-white mb-0">- Farah A.</h6>
                        </div>

                        <div class="review-card tilt-card mb-3">
                            <div class="review-stars mb-3">
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                            </div>
                            <p class="text-light mb-3">
                                “The site feels premium and well thought out for a property listing brand.”
                            </p>
                            <h6 class="text-white mb-0">- Deepak M.</h6>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<footer class="footer-section">
    <div class="container">
        <div class="row g-4 align-items-center">
            <div class="col-md-6">
                <h4 class="text-white mb-2">Estate</h4>
                <p class="text-light mb-0">Modern real-estate listing experience with premium design and instant enquiry support.</p>
            </div>
            <div class="col-md-6 text-md-end">
                <p class="text-light mb-0">© 2026 EstateAI. All rights reserved.</p>
            </div>
        </div>
    </div>
</footer>

</div>
@endsection