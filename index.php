


<?php
include 'includes/db.php';


$query = "
    SELECT f.feedback, f.rating, f.submitted_at, c.name, c.photo
    FROM feedback f
    JOIN clients c ON f.client_id = c.id
    ORDER BY f.rating DESC, f.submitted_at DESC
    LIMIT 2
";
$result = $conn->query($query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Galol Pixels | Home & About</title>
    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
   <style>
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(-30px); }
        to { opacity: 1; transform: translateY(0); }
    }
    
    @keyframes slideUp {
        from { opacity: 0; transform: translateY(50px); }
        to { opacity: 1; transform: translateY(0); }
    }
    
    @keyframes colorShift {
        0% { background-position: 0% 50%; }
        100% { background-position: 100% 50%; }
    }
    
    .gradient-text {
        background: linear-gradient(45deg, #FF8000, #0055FF);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-size: 200% 200%;
        animation: colorShift 6s infinite linear;
    }
    
    .hero-bg {
        background: linear-gradient(135deg, #FF8000 0%, #0055FF 100%);
    }
    
    .nav-link {
        position: relative;
        color: inherit;
    }
    
    .nav-link::after {
        content: '';
        position: absolute;
        width: 0;
        height: 2px;
        bottom: -4px;
        left: 0;
        background-color: #FF8000; /* primary */
        transition: width 0.3s ease;
    }
    
    .nav-link:hover::after {
        width: 100%;
    }
    
    .floating-btn {
        background-color: #FF8000; /* primary */
        color: white;
        box-shadow: 0 4px 15px rgba(0, 85, 255, 0.3); /* complementary shadow */
        transition: all 0.3s ease;
    }
    
    .floating-btn:hover {
        background-color: #0055FF; /* hover with complementary */
        transform: translateY(-3px);
        box-shadow: 0 6px 20px rgba(0, 85, 255, 0.4);
    }
    
    .photo-frame {
        position: relative;
        overflow: hidden;
        border-radius: 8px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
    }
    
    .photo-frame::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: linear-gradient(to bottom, rgba(255, 128, 0, 0.1), rgba(0, 85, 255, 0.3));
        z-index: 1;
    }
    
    .animate-fade-in {
        animation: fadeIn 1.5s ease-in;
    }
    
    .animate-slide-up {
        animation: slideUp 1s ease;
    }
    
    .glass-card {
        background: rgba(255, 255, 255, 0.85);
        backdrop-filter: blur(10px);
        -webkit-backdrop-filter: blur(10px);
        border-radius: 12px;
        border: 1px solid rgba(255, 255, 255, 0.18);
    }
    
    .hover-scale {
        transition: transform 0.3s ease;
    }
    
    .hover-scale:hover {
        transform: scale(1.03);
    }
    
    .service-card {
        transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
    }
    
    .service-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 14px 28px rgba(0, 0, 0, 0.1), 0 10px 10px rgba(0, 0, 0, 0.08);
        border-left: 3px solid #FF8000; /* highlight on hover */
    }
    
    .section-title {
        position: relative;
        display: inline-block;
        color: #FF8000; /* primary title color */
    }
    
    .section-title::after {
        content: '';
        position: absolute;
        bottom: -8px;
        left: 50%;
        transform: translateX(-50%);
        width: 60px;
        height: 3px;
        background: linear-gradient(90deg, #FF8000, #0055FF);
        border-radius: 3px;
    }
    
    .floating {
        animation: floating 6s ease-in-out infinite;
    }
    
    @keyframes floating {
        0% { transform: translateY(0px); }
        50% { transform: translateY(-15px); }
        100% { transform: translateY(0px); }
    }
    
    .feature-icon {
        width: 70px;
        height: 70px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        background: linear-gradient(135deg, #FF8000, #0055FF);
        color: white;
        margin: 0 auto 20px;
        font-size: 30px;
        box-shadow: 0 4px 15px rgba(0, 85, 255, 0.3);
    }
    
    .logo-container {
        display: flex;
        align-items: center;
        gap: 10px;
        transition: all 0.3s ease;
    }
    
    .logo-circle {
        width: 50px;
        height: 50px;
        border-radius: 50%;
        background: linear-gradient(135deg, #FF8000, #0055FF);
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.15);
    }
    
    .logo-initials {
        font-size: 24px;
        font-weight: bold;
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        width: 100%;
        height: 100%;
        text-align: center;
        font-family: 'Georgia', serif;
    }
    
    @media (max-width: 768px) {
        header {
            flex-direction: column;
            align-items: flex-start;
        }
        
        .section-title::after {
            width: 40px;
            bottom: -5px;
        }
        
        .logo-circle {
            width: 45px;
            height: 45px;
        }
        
        .logo-text {
            font-size: 24px;
        }
    }
    
    @media (max-width: 480px) {
        .logo-circle {
            width: 40px;
            height: 40px;
        }
        
        .logo-initials {
            font-size: 20px;
        }
    }
    
    /* Enhanced logo animation */
    @keyframes logoPulse {
        0% { transform: scale(1); }
        50% { transform: scale(1.05); }
        100% { transform: scale(1); }
    }
    
    .logo-circle:hover {
        animation: logoPulse 1.5s ease-in-out infinite;
    }
</style>
   
</head>
<body class="bg-white text-[#22223B] min-h-screen flex flex-col font-sans">
      <!-- Header with Circular Logo -->
    <header class="bg-[#FF8000] text-white py-4 md:py-5 px-6 md:px-10 sticky top-0 z-50 shadow-lg">
        <div class="container mx-auto flex justify-between items-center flex-wrap">
            <a href="#home" class="logo-container group">
    <div class="logo-circle hover:rotate-3 transition-transform duration-300">
        <img src="images/logo black 2.png" alt="Galol Pixels Logo" class="w-full h-full object-cover" />
    </div>
    <span class="logo-text text-2xl md:text-3xl font-bold text-white group-hover:text-[#0055FF] transition-colors duration-300">
        Galol Pixels
    </span>
</a>
            <nav class="mt-4 md:mt-0 flex space-x-4 md:space-x-8">
                <a href="#home" class="nav-link hover:text-[#0055FF] transition-colors duration-300 text-sm md:text-base">Home</a>
                <a href="#about" class="nav-link hover:text-[#0055FF] transition-colors duration-300 text-sm md:text-base">About</a>
                <a href="#services" class="nav-link hover:text-[#0055FF] transition-colors duration-300 text-sm md:text-base">Services</a>
                <a href="Login.php" class="bg-[#0055FF] hover:bg-[#FF8000] text-white px-4 py-2 rounded-full text-sm md:text-base transition-colors duration-300">Login</a>
            </nav>
        </div>
    </header>
    
    <!-- Main Content -->
    <main class="flex-1">
        <!-- Hero Section -->
        <section id="home" class="hero-bg py-20 md:py-32 px-6 animate-fade-in relative overflow-hidden">
            <div class="absolute inset-0 opacity-10">
                <div class="absolute top-1/4 left-1/4 w-32 h-32 rounded-full bg-[#FF8000] mix-blend-multiply filter blur-xl opacity-70 animate-pulse"></div>
                <div class="absolute bottom-1/3 right-1/4 w-40 h-40 rounded-full bg-[#FF8000] mix-blend-multiply filter blur-xl opacity-70 animate-pulse"></div>
                <div class="absolute top-1/3 right-1/3 w-28 h-28 rounded-full bg-[#0055FF] mix-blend-multiply filter blur-xl opacity-70 animate-pulse"></div>
            </div>
            
            <div class="max-w-6xl mx-auto relative z-10">
                <div class="flex flex-col md:flex-row items-center gap-12">
                    <div class="md:w-1/2 text-center md:text-left">
                        <h1 class="text-4xl md:text-5xl lg:text-6xl font-bold mb-6 text-[#22223B] leading-tight">
                            Capture Your <span class="gradient-text">Special Moments</span>
                        </h1>
                        <p class="text-xl md:text-2xl mb-8 text-[#0055FF] max-w-lg mx-auto md:mx-0">
                            Professional photography studio specializing in portraits, events, and more.
                        </p>
                        <div class="flex flex-col sm:flex-row justify-center md:justify-start gap-4">
                            <a href="#about" class="bg-[#FF8000] hover:bg-[#0055FF] text-white px-6 py-3 rounded-full font-semibold transition-all duration-300 floating-btn hover-scale">
                                Learn More <i class="fas fa-chevron-down ml-2"></i>
                            </a>
                        </div>
                    </div>
                    <div class="hidden md:block md:w-1/2 mt-10 md:mt-0">
                        <div class="photo-frame relative group overflow-hidden rounded-2xl shadow-2xl hover-scale">
                            <img src="https://images.unsplash.com/photo-1493863641943-9b68992a8d07?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1158&q=80"
                                  alt="Photographer at work"
                                  class="w-full h-auto object-cover transition-transform duration-500 group-hover:scale-105">
                            <div class="absolute inset-0 bg-gradient-to-t from-[#FF8000] to-transparent opacity-80"></div>
                            <div class="absolute bottom-0 left-0 p-6 text-white">
                                <p class="text-sm opacity-80">Featured Work</p>
                                <h3 class="text-xl font-bold">Wedding Photography</h3>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        
        <!-- Stats Section -->
        <section class="py-12 bg-white">
            <div class="max-w-6xl mx-auto px-6">
                <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
                    <div class="text-center p-6 glass-card rounded-xl">
                        <div class="text-4xl font-bold text-[#FF8000] mb-2">500+</div>
                        <p class="text-[#0055FF]">Happy Clients</p>
                    </div>
                    <div class="text-center p-6 glass-card rounded-xl">
                        <div class="text-4xl font-bold text-[#FF8000] mb-2">15+</div>
                        <p class="text-[#0055FF]">Years Experience</p>
                    </div>
                    <div class="text-center p-6 glass-card rounded-xl">
                        <div class="text-4xl font-bold text-[#FF8000] mb-2">2000+</div>
                        <p class="text-[#0055FF]">Photos Taken</p>
                    </div>
                    <div class="text-center p-6 glass-card rounded-xl">
                        <div class="text-4xl font-bold text-[#FF8000] mb-2">50+</div>
                        <p class="text-[#0055FF]">Events Covered</p>
                    </div>
                </div>
            </div>
        </section>
        
        <!-- About Section -->
        <section id="about" class="py-20 px-6 bg-[#FFF8F0] animate-slide-up">
            <div class="max-w-6xl mx-auto">
                <div class="flex flex-col md:flex-row items-center gap-12">
                    <div class="md:w-1/2 relative">
                        <div class="photo-frame rounded-2xl overflow-hidden shadow-xl hover-scale">
                            <img src="https://images.unsplash.com/photo-1554080353-a576cf803bda?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=687&q=80"
                                  alt="About Galol Pixels"
                                  class="w-full h-auto object-cover">
                        </div>
                        <div class="absolute -bottom-6 -right-6 bg-[#FF8000] text-white p-6 rounded-xl shadow-lg hidden md:block">
                            <div class="text-3xl font-bold">5+</div>
                            <p class="text-sm">Years Experience</p>
                        </div>
                    </div>
                    <div class="md:w-1/2 mt-10 md:mt-0">
                        <h2 class="text-3xl md:text-4xl font-bold text-[#FF8000] mb-8 section-title">About Galol Pixels</h2>
                        <div class="space-y-6 text-[#333]">
                            <p class="text-lg leading-relaxed">
                                At <span class="font-bold text-[#FF8000]">Galol Pixels</span>, we specialize in capturing timeless moments through our lens. 
                                Whether it's a wedding, portrait session, birthday, or corporate event, our mission is to deliver stunning images that you'll treasure for a lifetime.
                            </p>
                            <p class="text-lg leading-relaxed">
                                Our experienced team combines passion, professionalism, and creativity to ensure every shoot is tailored to your needs. 
                                We believe that every photo tells a story — and we're here to help you tell yours beautifully.
                            </p>
                            <p class="text-lg leading-relaxed">
                                With state-of-the-art equipment, a fully-equipped studio, and a customer-first mindset, 
                                <span class="font-bold text-[#FF8000]">Galol Pixels</span> continues to be a trusted name for clients who value quality and care.
                            </p>
                        </div>
                        <div class="mt-8 flex flex-wrap gap-4">
                            <div class="flex items-center gap-2">
                                <div class="w-3 h-3 rounded-full bg-[#0055FF]"></div>
                                <span>Professional Equipment</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <div class="w-3 h-3 rounded-full bg-[#0055FF]"></div>
                                <span>Creative Direction</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <div class="w-3 h-3 rounded-full bg-[#0055FF]"></div>
                                <span>Custom Packages</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        
        <!-- Services Section -->
        <section id="services" class="py-20 px-6 bg-white">
            <div class="max-w-6xl mx-auto">
                <div class="text-center mb-16">
                    <h2 class="text-3xl md:text-4xl font-bold text-[#FF8000] mb-4 section-title">Our Services</h2>
                    <p class="text-lg text-[#0055FF] max-w-2xl mx-auto">
                        We offer a range of professional photography services tailored to your unique needs and vision.
                    </p>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    <div class="bg-white p-8 rounded-xl shadow-lg service-card">
                        <div class="feature-icon">
                            <i class="fas fa-camera-retro"></i>
                        </div>
                        <h3 class="text-xl font-bold mb-4 text-center text-[#22223B]">Portrait Photography</h3>
                        <p class="text-[#0055FF] text-center">
                            Professional portraits that capture your personality and style in our studio or on location.
                        </p>
                        <div class="mt-6 text-center">
                            <a href="#" class="text-[#FF8000] hover:text-[#0055FF] font-medium inline-flex items-center">
                                Learn more <i class="fas fa-arrow-right ml-2"></i>
                            </a>
                        </div>
                    </div>
                    
                    <div class="bg-white p-8 rounded-xl shadow-lg service-card">
                        <div class="feature-icon">
                            <i class="fas fa-ring"></i>
                        </div>
                        <h3 class="text-xl font-bold mb-4 text-center text-[#22223B]">Wedding Photography</h3>
                        <p class="text-[#0055FF] text-center">
                            Beautifully documenting your special day with artistic flair and attention to detail.
                        </p>
                        <div class="mt-6 text-center">
                            <a href="#" class="text-[#FF8000] hover:text-[#0055FF] font-medium inline-flex items-center">
                                Learn more <i class="fas fa-arrow-right ml-2"></i>
                            </a>
                        </div>
                    </div>
                    
                    <div class="bg-white p-8 rounded-xl shadow-lg service-card">
                        <div class="feature-icon">
                            <i class="fas fa-birthday-cake"></i>
                        </div>
                        <h3 class="text-xl font-bold mb-4 text-center text-[#22223B]">Event Photography</h3>
                        <p class="text-[#0055FF] text-center">
                            Capturing the energy and emotion of your important events, from birthdays to corporate gatherings.
                        </p>
                        <div class="mt-6 text-center">
                            <a href="#" class="text-[#FF8000] hover:text-[#0055FF] font-medium inline-flex items-center">
                                Learn more <i class="fas fa-arrow-right ml-2"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        
      <!-- Testimonials Section -->
<section class="py-20 px-6 bg-[#FFF4E8]">
    <div class="max-w-4xl mx-auto">
        <div class="text-center mb-16">
            <h2 class="text-3xl md:text-4xl font-bold text-[#FF8000] mb-4 section-title">Client Testimonials</h2>
            <p class="text-lg text-[#0055FF] max-w-2xl mx-auto">
                Don't just take our word for it - hear what our clients have to say
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <?php if ($result && $result->num_rows > 0): ?>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <div class="bg-white p-8 rounded-xl shadow-lg">
                        <div class="flex items-center mb-4">
                            <div class="text-yellow-400 mr-2">
                                <?php for ($i = 0; $i < $row['rating']; $i++): ?>
                                    <i class="fas fa-star"></i>
                                <?php endfor; ?>
                                <?php for ($i = $row['rating']; $i < 5; $i++): ?>
                                    <i class="far fa-star text-gray-300"></i>
                                <?php endfor; ?>
                            </div>
                        </div>
                        <p class="text-[#0055FF] mb-6 italic">
                            "<?php echo htmlspecialchars($row['feedback']); ?>"
                        </p>
                        <div class="flex items-center">
                            <div class="w-12 h-12 rounded-full bg-[#FF8000] overflow-hidden mr-4">
                                <img src="<?php echo $row['photo'] ? htmlspecialchars($row['photo']) : 'https://randomuser.me/api/portraits/lego/1.jpg'; ?>" alt="<?php echo htmlspecialchars($row['name']); ?>" class="w-full h-full object-cover">
                            </div>
                            <div>
                                <h4 class="font-bold text-[#22223B]"><?php echo htmlspecialchars($row['name']); ?></h4>
                                <p class="text-sm text-[#0055FF]">Client</p>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <p class="text-center text-[#0055FF]">No testimonials available yet. Be the first to leave feedback!</p>
            <?php endif; ?>
        </div>
    </div>
</section>
    </main>
    
    <!-- Footer -->
    <footer class="bg-[#FF8000] text-white pt-16 pb-8">
        <div class="max-w-6xl mx-auto px-6">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-12 mb-12">
                <div>
                    <div class="flex items-center mb-4">
                        <div class="logo-circle mr-3">
                            <div class="logo-initials">GP</div>
                        </div>
                        <div class="text-2xl font-bold text-[#0055FF]">Galol Pixels</div>
                    </div>
                    <p class="mb-4">Capturing moments, creating memories that last a lifetime.</p>
                    <div class="flex space-x-4">
                        <a href="https://www.facebook.com/GalolPhotoStudio/" class="w-10 h-10 rounded-full bg-[#0055FF] flex items-center justify-center hover:bg-[#FF8000] transition-colors duration-300">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                        <a href="https://www.instagram.com/galol_pixels/" class="w-10 h-10 rounded-full bg-[#0055FF] flex items-center justify-center hover:bg-[#FF8000] transition-colors duration-300">
                            <i class="fab fa-instagram"></i>
                        </a>
                        <a href="https://www.tiktok.com/@galolpixels1" class="w-10 h-10 rounded-full bg-[#0055FF] flex items-center justify-center hover:bg-[#FF8000] transition-colors duration-300">
                            <i class="fab fa-tiktok"></i>
                        </a>
                        <a href="https://wa.me/+252636056774" class="w-10 h-10 rounded-full bg-[#0055FF] flex items-center justify-center hover:bg-[#FF8000] transition-colors duration-300">
                            <i class="fab fa-whatsapp"></i>
                        </a>
                    </div>
                </div>
                
                <div>
                    <h3 class="text-lg font-bold mb-4 text-[#0055FF]">Quick Links</h3>
                    <ul class="space-y-2">
                        <li><a href="#home" class="hover:text-[#0055FF] transition-colors duration-300">Home</a></li>
                        <li><a href="#about" class="hover:text-[#0055FF] transition-colors duration-300">About</a></li>
                        <li><a href="#services" class="hover:text-[#0055FF] transition-colors duration-300">Services</a></li>
                        <li><a href="Login.php" class="hover:text-[#0055FF] transition-colors duration-300">Login</a></li>
                    </ul>
                </div>
                
                <div>
                    <h3 class="text-lg font-bold mb-4 text-[#0055FF]">Services</h3>
                    <ul class="space-y-2">
                        <li><a href="#" class="hover:text-[#0055FF] transition-colors duration-300">Portrait Photography</a></li>
                        <li><a href="#" class="hover:text-[#0055FF] transition-colors duration-300">Wedding Photography</a></li>
                        <li><a href="#" class="hover:text-[#0055FF] transition-colors duration-300">Event Photography</a></li>
                        <li><a href="#" class="hover:text-[#0055FF] transition-colors duration-300">Photo Editing</a></li>
                    </ul>
                </div>
                
                <div>
                    <h3 class="text-lg font-bold mb-4 text-[#0055FF]">Contact Us</h3>
                    <ul class="space-y-2">
                        <li class="flex items-start">
                            <i class="fas fa-map-marker-alt mr-3 mt-1 text-[#0055FF]"></i>
                            <span>Total,Hargeisa,Somaliland</span>
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-phone-alt mr-3 text-[#0055FF]"></i>
                            <span>+252 63 6056774</span>
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-envelope mr-3 text-[#0055FF]"></i>
                            <span>info@galolpixels.com</span>
                        </li>
                    </ul>
                </div>
            </div>
            
            <div class="pt-8 border-t border-[#0055FF] text-center">
                <p>&copy; 2026 Galol Pixels. All rights reserved.</p>
            </div>
        </div>
    </footer>
    
    <!-- Scroll to top button -->
    <button onclick="topFunction()" id="topBtn" title="Go to top" 
            class="hidden fixed bottom-8 right-8 z-40 bg-[#FF8000] hover:bg-[#0055FF] text-white w-12 h-12 rounded-full flex items-center justify-center shadow-lg transition-all duration-300 hover:scale-110">
        <i class="fas fa-arrow-up"></i>
    </button>
    
    <!-- Scripts -->
    <script>
        // Scroll-to-top
        const topBtn = document.getElementById("topBtn");
        window.onscroll = function() {
            topBtn.style.display = (document.body.scrollTop > 300 || document.documentElement.scrollTop > 300) 
                ? "flex" : "none";
        };
        
        function topFunction() {
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }
        
        // Smooth scrolling for anchor links
        document.addEventListener("DOMContentLoaded", () => {
            document.querySelectorAll('a[href^="#"]').forEach(anchor => {
                anchor.addEventListener('click', function (e) {
                    e.preventDefault();
                    
                    const targetId = this.getAttribute('href');
                    if (targetId === '#') return;
                    
                    const targetElement = document.querySelector(targetId);
                    if (targetElement) {
                        window.scrollTo({
                            top: targetElement.offsetTop - 80,
                            behavior: 'smooth'
                        });
                    }
                });
            });
        });
    </script>
</body>
</html>






































