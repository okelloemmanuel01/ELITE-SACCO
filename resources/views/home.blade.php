<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Elite SACCO - Savings & Credit Cooperative</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .hero-gradient {
            background: linear-gradient(135deg, #1f2937 0%, #111827 100%);
        }
        .card-hover:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1);
        }
        .benefit-icon {
            width: 60px;
            height: 60px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 28px;
        }
    </style>
</head>
<body class="bg-gray-50">
    <!-- Navigation -->
    <nav class="bg-white shadow-sm sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-14 sm:h-16">
                <div class="flex items-center space-x-2">
                    <img src="{{ asset('images/elitesacco.jpeg') }}" alt="Elite SACCO Logo" class="w-12 h-12 rounded-full shadow-lg object-cover">
                    <span class="text-base sm:text-xl font-bold text-gray-900">Elite SACCO</span>
                </div>
                <div class="hidden sm:flex items-center space-x-4">
                    @auth
                        <a href="@if(auth()->user()->isAdmin()) {{ route('admin.dashboard') }} @else {{ route('member.membership.show') }} @endif" class="text-gray-700 hover:text-gray-900 font-medium text-sm">Dashboard</a>
                        <form method="POST" action="{{ route('logout') }}" class="inline">
                            @csrf
                            <button type="submit" class="text-gray-700 hover:text-gray-900 font-medium text-sm">Logout</button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="text-gray-700 hover:text-gray-900 font-medium text-sm">Login</a>
                        <a href="{{ route('register') }}" class="bg-gray-900 text-white px-4 py-2 rounded-lg hover:bg-gray-800 font-medium text-sm">Register</a>
                    @endauth
                </div>
                <div class="sm:hidden flex items-center space-x-2">
                    @auth
                        <a href="@if(auth()->user()->isAdmin()) {{ route('admin.dashboard') }} @else {{ route('member.membership.show') }} @endif" class="text-gray-700 hover:text-gray-900 text-xs px-2 py-1 rounded">Dashboard</a>
                        <form method="POST" action="{{ route('logout') }}" class="inline">
                            @csrf
                            <button type="submit" class="text-gray-700 hover:text-gray-900 text-xs px-2 py-1 rounded">Logout</button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="text-gray-700 hover:text-gray-900 text-xs px-2 py-1 rounded">Login</a>
                        <a href="{{ route('register') }}" class="bg-gray-900 text-white px-3 py-1 rounded text-xs hover:bg-gray-800">Register</a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <div class="hero-gradient text-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 sm:py-8 lg:py-12">
            <div class="grid md:grid-cols-2 gap-6 sm:gap-12 items-center">
                <div>
                    <h1 class="text-3xl sm:text-4xl md:text-5xl lg:text-6xl font-bold mb-4 sm:mb-6">
                        Welcome to Elite SACCO
                    </h1>
                    <p class="text-base sm:text-lg md:text-xl mb-6 sm:mb-8 opacity-90">
                        Join Uganda's leading Savings and Credit Cooperative Organization. Build wealth, access credit, and grow your financial future with our trusted community.
                    </p>
                    <div class="flex flex-col sm:flex-row gap-3 sm:gap-4">
                        @auth
                            <a href="@if(auth()->user()->isAdmin()) {{ route('admin.dashboard') }} @else {{ route('member.membership.show') }} @endif" class="bg-white text-gray-900 px-6 sm:px-8 py-2.5 sm:py-3 rounded-lg font-bold hover:bg-gray-100 transition text-center text-sm sm:text-base">
                                Go to Dashboard
                            </a>
                        @else
                            <a href="{{ route('register') }}" class="bg-white text-gray-900 px-6 sm:px-8 py-2.5 sm:py-3 rounded-lg font-bold hover:bg-gray-100 transition text-center text-sm sm:text-base">
                                Join Now
                            </a>
                            <a href="{{ route('login') }}" class="border-2 border-white text-white px-6 sm:px-8 py-2.5 sm:py-3 rounded-lg font-bold hover:bg-white hover:text-gray-900 transition text-center text-sm sm:text-base">
                                Sign In
                            </a>
                        @endauth
                    </div>
                </div>
                <div class="text-center">
                    <img src="https://images.unsplash.com/photo-1454165804606-c3d57bc86b40?w=500&h=500&fit=crop" alt="Financial Growth" class="rounded-2xl shadow-2xl max-w-full h-auto">
                </div>
            </div>
        </div>
    </div>

    <!-- Why Join Elite SACCO Section -->
    <div class="bg-white py-6 sm:py-8 lg:py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-6 sm:mb-8">
                <h2 class="text-xl sm:text-2xl lg:text-3xl font-bold text-gray-900 mb-2 sm:mb-3">Why Join Elite SACCO?</h2>
                <p class="text-sm sm:text-base md:text-lg text-gray-600 max-w-2xl mx-auto px-2">
                    Experience the power of collective savings and financial empowerment
                </p>
                <img src="{{ asset('images/elite2.jpeg') }}" alt="Financial Growth" class="rounded-2xl shadow-2xl max-w-full h-auto">
    
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-6 lg:gap-8">
                <!-- Benefit 1 -->
                <div class="card-hover bg-white p-4 sm:p-6 lg:p-8 rounded-xl border border-gray-200 transition-all">
                    <div class="benefit-icon bg-gray-100 text-gray-900 mb-3 sm:mb-4 mx-auto" style="width: 50px; height: 50px; font-size: 24px;">
                        <i class="fas fa-piggy-bank"></i>
                    </div>
                    <h3 class="text-lg sm:text-xl font-bold text-gray-900 mb-2 sm:mb-3 text-center">Save Consistently</h3>
                    <p class="text-gray-600 mb-3 sm:mb-4 text-sm sm:text-base">
                        Build your savings with our flexible weekly savings plans. Start small and watch your money grow.
                    </p>
                    <ul class="space-y-1.5 sm:space-y-2 text-xs sm:text-sm text-gray-600">
                        <li><i class="fas fa-check text-gray-900 mr-2"></i>Weekly savings options</li>
                        <li><i class="fas fa-check text-gray-900 mr-2"></i>No hidden charges</li>
                        <li><i class="fas fa-check text-gray-900 mr-2"></i>Easy tracking</li>
                    </ul>
                </div>

                <!-- Benefit 2 -->
                <div class="card-hover bg-white p-4 sm:p-6 lg:p-8 rounded-xl border border-gray-200 transition-all">
                    <div class="benefit-icon bg-gray-100 text-gray-900 mb-3 sm:mb-4 mx-auto" style="width: 50px; height: 50px; font-size: 24px;">
                        <i class="fas fa-percent"></i>
                    </div>
                    <h3 class="text-lg sm:text-xl font-bold text-gray-900 mb-2 sm:mb-3 text-center">Quick Access to Credit</h3>
                    <p class="text-gray-600 mb-3 sm:mb-4 text-sm sm:text-base">
                        Need funds? Get loans quickly with competitive rates and minimal approval time.
                    </p>
                    <ul class="space-y-1.5 sm:space-y-2 text-xs sm:text-sm text-gray-600">
                        <li><i class="fas fa-check text-gray-900 mr-2"></i>2-week loans (10% interest)</li>
                        <li><i class="fas fa-check text-gray-900 mr-2"></i>Monthly loans (15% interest)</li>
                        <li><i class="fas fa-check text-gray-900 mr-2"></i>Fast approval process</li>
                    </ul>
                </div>

                <!-- Benefit 3 -->
                <div class="card-hover bg-white p-4 sm:p-6 lg:p-8 rounded-xl border border-gray-200 transition-all">
                    <div class="benefit-icon bg-gray-100 text-gray-900 mb-3 sm:mb-4 mx-auto" style="width: 50px; height: 50px; font-size: 24px;">
                        <i class="fas fa-heart"></i>
                    </div>
                    <h3 class="text-lg sm:text-xl font-bold text-gray-900 mb-2 sm:mb-3 text-center">Community Support</h3>
                    <p class="text-gray-600 mb-3 sm:mb-4 text-sm sm:text-base">
                        Join a trusted community of savers who support each other's financial growth.
                    </p>
                    <ul class="space-y-1.5 sm:space-y-2 text-xs sm:text-sm text-gray-600">
                        <li><i class="fas fa-check text-gray-900 mr-2"></i>Member transparency</li>
                        <li><i class="fas fa-check text-gray-900 mr-2"></i>Fair approval process</li>
                        <li><i class="fas fa-check text-gray-900 mr-2"></i>Supportive environment</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <!-- Features Section -->
    <div class="bg-gray-900 text-white py-6 sm:py-8 lg:py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="text-xl sm:text-2xl lg:text-3xl font-bold text-center mb-6 sm:mb-8">Our Key Features</h2>

            <div class="grid grid-cols-2 sm:grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-6 lg:gap-8">
                <!-- Feature 1 -->
                <div class="text-center">
                    <div class="text-2xl sm:text-4xl mb-2 sm:mb-4">
                        <i class="fas fa-lock text-gray-300"></i>
                    </div>
                    <h3 class="text-sm sm:text-xl font-bold mb-1 sm:mb-2">Secure Platform</h3>
                    <p class="text-gray-400 text-xs sm:text-base hidden sm:block">
                        Your data is protected with industry-leading security standards
                    </p>
                </div>

                <!-- Feature 2 -->
                <div class="text-center">
                    <div class="text-2xl sm:text-4xl mb-2 sm:mb-4">
                        <i class="fas fa-mobile-alt text-gray-300"></i>
                    </div>
                    <h3 class="text-sm sm:text-xl font-bold mb-1 sm:mb-2">Easy Access</h3>
                    <p class="text-gray-400 text-xs sm:text-base hidden sm:block">
                        Manage your account anytime, anywhere with our user-friendly platform
                    </p>
                </div>

                <!-- Feature 3 -->
                <div class="text-center">
                    <div class="text-2xl sm:text-4xl mb-2 sm:mb-4">
                        <i class="fas fa-chart-line text-gray-300"></i>
                    </div>
                    <h3 class="text-sm sm:text-xl font-bold mb-1 sm:mb-2">Track Progress</h3>
                    <p class="text-gray-400 text-xs sm:text-base hidden sm:block">
                        Monitor your savings and loan performance with real-time analytics
                    </p>
                </div>

                <!-- Feature 4 -->
                <div class="text-center">
                    <div class="text-2xl sm:text-4xl mb-2 sm:mb-4">
                        <i class="fas fa-handshake text-gray-300"></i>
                    </div>
                    <h3 class="text-sm sm:text-xl font-bold mb-1 sm:mb-2">Fair Rates</h3>
                    <p class="text-gray-400 text-xs sm:text-base hidden sm:block">
                        Competitive interest rates that benefit all our members
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- How It Works Section -->
    <div class="bg-white py-6 sm:py-8 lg:py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="text-xl sm:text-2xl lg:text-3xl font-bold text-center mb-6 sm:mb-8">How It Works</h2>

            <div class="grid grid-cols-2 sm:grid-cols-2 lg:grid-cols-4 gap-2 sm:gap-4 lg:gap-6">
                <!-- Step 1 -->
                <div class="text-center">
                    <div class="w-10 h-10 sm:w-16 sm:h-16 bg-gray-900 text-white rounded-full flex items-center justify-center text-base sm:text-2xl font-bold mx-auto mb-2 sm:mb-4">
                        1
                    </div>
                    <h3 class="text-xs sm:text-lg font-bold text-gray-900 mb-1 sm:mb-2">Register</h3>
                    <p class="text-gray-600 text-xs sm:text-base hidden sm:block">
                        Create your Elite SACCO account in minutes with your basic details
                    </p>
                </div>

                <!-- Step 2 -->
                <div class="text-center">
                    <div class="w-10 h-10 sm:w-16 sm:h-16 bg-gray-900 text-white rounded-full flex items-center justify-center text-base sm:text-2xl font-bold mx-auto mb-2 sm:mb-4">
                        2
                    </div>
                    <h3 class="text-xs sm:text-lg font-bold text-gray-900 mb-1 sm:mb-2">Pay Fee</h3>
                    <p class="text-gray-600 text-xs sm:text-base hidden sm:block">
                        Submit your annual membership fee (UGX 20,000) with payment proof
                    </p>
                </div>

                <!-- Step 3 -->
                <div class="text-center">
                    <div class="w-10 h-10 sm:w-16 sm:h-16 bg-gray-900 text-white rounded-full flex items-center justify-center text-base sm:text-2xl font-bold mx-auto mb-2 sm:mb-4">
                        3
                    </div>
                    <h3 class="text-xs sm:text-lg font-bold text-gray-900 mb-1 sm:mb-2">Save</h3>
                    <p class="text-gray-600 text-xs sm:text-base hidden sm:block">
                        Begin your weekly savings journey and watch your wealth grow
                    </p>
                </div>

                <!-- Step 4 -->
                <div class="text-center">
                    <div class="w-10 h-10 sm:w-16 sm:h-16 bg-gray-900 text-white rounded-full flex items-center justify-center text-base sm:text-2xl font-bold mx-auto mb-2 sm:mb-4">
                        4
                    </div>
                    <h3 class="text-xs sm:text-lg font-bold text-gray-900 mb-1 sm:mb-2">Loans</h3>
                    <p class="text-gray-600 text-xs sm:text-base hidden sm:block">
                        Apply for loans and grow your business or personal goals
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Gallery Section -->
    <div class="bg-gray-100 py-6 sm:py-8 lg:py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="text-xl sm:text-2xl lg:text-3xl font-bold text-center mb-6 sm:mb-8 text-gray-900">Our Community in Action</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3 sm:gap-4 lg:gap-6">
                <div class="rounded-lg overflow-hidden shadow-md">
                    <img src="{{ asset('images/elite1.jpeg') }}" alt="Team collaboration" class="w-full h-48 sm:h-56 object-cover">
                </div>
                <div class="rounded-lg overflow-hidden shadow-md">
                    <img src="{{ asset('images/elite3.jpeg') }}" alt="Community meeting" class="w-full h-48 sm:h-56 object-cover">
                </div>
            </div>
        </div>
    </div>

    <!-- CEO Message Section -->
    <div class="bg-gradient-to-r from-gray-50 to-gray-100 py-6 sm:py-8 lg:py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="text-xl sm:text-2xl lg:text-3xl font-bold text-center mb-6 sm:mb-8 text-gray-900">Message from Our CEO</h2>
            
            <div class="grid md:grid-cols-2 gap-6 sm:gap-8 lg:gap-12 items-center">
                <div>
                    <img src="{{ asset('images/ceo.jpeg') }}" alt="CEO Portrait" class="rounded-lg shadow-lg w-full h-auto">
                </div>
                
                <div>
                    <p class="text-base sm:text-lg text-gray-700 mb-4 leading-relaxed">
                        "At Elite SACCO, our mission is to empower every member of our community through inclusive financial services. We believe that financial stability is the foundation for personal growth and family prosperity."
                    </p>
                    
                    <p class="text-base sm:text-lg text-gray-700 mb-6 leading-relaxed">
                        "Over the years, we have witnessed countless success stories from our members - entrepreneurs growing their businesses, families securing better homes, and individuals building lasting wealth. This is what drives us to continue innovating and serving you with excellence."
                    </p>
                    
                    <p class="text-base sm:text-lg text-gray-700 mb-6 leading-relaxed">
                        "We remain committed to maintaining the trust you have placed in us through transparent operations, competitive rates, and exceptional service. Together, we are building not just a cooperative, but a community of shared prosperity."
                    </p>
                    
                    <div class="border-t border-gray-300 pt-4">
                        <h3 class="text-lg sm:text-xl font-bold text-gray-900">Ogwal Stephen Obua</h3>
                        <h3 class="text-lg sm:text-xl font-bold text-gray-900">obuastephenogwal@gmail.com</h3>
                        <p class="text-gray-600">Chief Executive Officer, Elite SACCO</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Testimonials Section -->
    <div class="bg-white py-6 sm:py-8 lg:py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="text-xl sm:text-2xl lg:text-3xl font-bold text-center mb-6 sm:mb-8">Member Testimonials</h2>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3 sm:gap-4 lg:gap-6">
                <!-- Testimonial 1 -->
                <div class="bg-gray-50 p-3 sm:p-4 lg:p-6 rounded-lg">
                    <div class="flex items-center mb-3 sm:mb-4">
                        <i class="fas fa-star text-yellow-400 text-sm"></i>
                        <i class="fas fa-star text-yellow-400 text-sm"></i>
                        <i class="fas fa-star text-yellow-400 text-sm"></i>
                        <i class="fas fa-star text-yellow-400 text-sm"></i>
                        <i class="fas fa-star text-yellow-400 text-sm"></i>
                    </div>
                    <p class="text-gray-600 mb-3 sm:mb-4 text-sm sm:text-base">
                        "Elite SACCO has transformed my financial life. I've saved over UGX 2,500,000 and successfully took a loan to start my business!"
                    </p>
                    <p class="font-bold text-gray-900 text-sm sm:text-base">Sarah Kipchoge</p>
                    <p class="text-xs sm:text-sm text-gray-600">Entrepreneur, Kampala</p>
                </div>

                <!-- Testimonial 2 -->
                <div class="bg-gray-50 p-3 sm:p-4 lg:p-6 rounded-lg">
                    <div class="flex items-center mb-3 sm:mb-4">
                        <i class="fas fa-star text-yellow-400 text-sm"></i>
                        <i class="fas fa-star text-yellow-400 text-sm"></i>
                        <i class="fas fa-star text-yellow-400 text-sm"></i>
                        <i class="fas fa-star text-yellow-400 text-sm"></i>
                        <i class="fas fa-star text-yellow-400 text-sm"></i>
                    </div>
                    <p class="text-gray-600 mb-3 sm:mb-4 text-sm sm:text-base">
                        "The most trusted SACCO I've been part of. Transparent, fair, and truly focused on member welfare."
                    </p>
                    <p class="font-bold text-gray-900 text-sm sm:text-base">James Omondi</p>
                    <p class="text-xs sm:text-sm text-gray-600">Farmer, Jinja</p>
                </div>

                <!-- Testimonial 3 -->
                <div class="bg-gray-50 p-3 sm:p-4 lg:p-6 rounded-lg">
                    <div class="flex items-center mb-3 sm:mb-4">
                        <i class="fas fa-star text-yellow-400 text-sm"></i>
                        <i class="fas fa-star text-yellow-400 text-sm"></i>
                        <i class="fas fa-star text-yellow-400 text-sm"></i>
                        <i class="fas fa-star text-yellow-400 text-sm"></i>
                        <i class="fas fa-star text-yellow-400 text-sm"></i>
                    </div>
                    <p class="text-gray-600 mb-3 sm:mb-4 text-sm sm:text-base">
                        "I love how easy it is to manage my account. The platform is user-friendly and the support team is always helpful."
                    </p>
                    <p class="font-bold text-gray-900 text-sm sm:text-base">Margaret Mutua</p>
                    <p class="text-xs sm:text-sm text-gray-600">Teacher, Kampala</p>
                </div>
            </div>
        </div>
    </div>


    <!-- Floating WhatsApp Icon for Authenticated Users -->
    @auth
        <a href="https://chat.whatsapp.com/CRKS3icnA2G6rUmvR4KzEg" 
           target="_blank" 
           rel="noopener noreferrer"
           class="fixed bottom-6 right-6 bg-green-500 hover:bg-green-600 text-white rounded-full p-4 shadow-lg transition-all duration-300 hover:scale-110 z-40"
           title="Join our WhatsApp community">
            <i class="fab fa-whatsapp text-2xl"></i>
        </a>
    @endauth
</body>
</html>
</html>