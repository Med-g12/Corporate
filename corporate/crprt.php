<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta http-equiv="X-UA-Compatible" content="IE=edge" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <script src="https://cdn.tailwindcss.com"></script>
  <title>Converse Showcase</title>
  <style>
    .link-underline::after {
      content: '';
      position: absolute;
      left: 0;
      bottom: 0;
      height: 2px;
      width: 0%;
      background-color: white;
      transition: width 0.3s ease-in-out;
    }
    .link-underline:hover::after {
      width: 100%;
    }
  </style>
</head>
<body class="bg-white pt-16 font-sans">

    <nav class="bg-white text-black w-full fixed top-0 left-0 right-0 z-50">
        <div class="flex items-center justify-between h-16 w-full px-6">
        <a href="#" class="flex items-center space-x-3">
            <img src="converse_logo.png" alt="Converse Logo" class="h-10 w-auto" />
            <span class="text-lg font-bold tracking-wide hidden sm:inline">Converse</span>
        </a>
        <div class="hidden md:flex space-x-10 font-medium items-center">
            <a href="#home" class="hover:text-gray-300 px-2 py-2">Home</a>
            <a href="#our-legacy" class="hover:text-gray-300 px-2 py-2">About</a>
            <a href="#products" class="hover:text-gray-300 px-2 py-2">Products</a>
            <a href="#" class="hover:text-gray-300 px-2 py-2">Contact</a>
        </div>
        <div class="md:hidden ml-4">
            <button id="menu-btn" class="text-black text-2xl focus:outline-none">☰</button>
        </div>
        </div>
    </nav>

    <div class="relative h-[600px] md:h-[700px]" id="home">
        <img src="lpp.jpg" alt="Chuck 70" class="w-full h-full object-cover filter" />
        <div class="absolute z-0 pointer-events-none"></div>
        <div class="absolute top-0 text-white left-0 w-full flex flex-wrap justify-center space-x-8 py-4 text-black font-light font-[1000] z-20">
        <a href="#" class="relative link-underline">Men</a>
        <a href="#" class="relative link-underline">Women</a>
        <a href="#" class="relative link-underline">Kids</a>
        <a href="#" class="relative link-underline">Limited Edition</a>
        </div>
        <div class="absolute inset-0 flex flex-col items-center justify-center text-center px-4 z-10">
        <h1 class="text-black text-3xl sm:text-4xl md:text-6xl font-extrabold drop-shadow-lg">Step Into Iconic Style</h1>
        <p class="text-black text-base sm:text-lg md:text-xl mt-2 drop-shadow-md">Converse Chuck 70 — Where heritage meets street.</p>
        </div>
    </div>

    <div class="flex justify-center px-4">
        <button class="bg-black px-6 py-2 mt-6 text-sm font-bold text-white rounded shadow hover:scale-105 hover:shadow-xl">
        View Products
        </button>
    </div>

    <hr class="my-8 border-t-2 border-gray-700 max-w-[850px] mx-auto" />

    <section id="our-legacy" class="px-6 py-12 text-black flex flex-col md:flex-row items-center ml-6 md:items-start md:space-x-32 mx-auto">
        <div class="flex-1 mt-12">
        <h2 class="text-3xl font-bold mb-6">Our Legacy</h2>
        <p class="text-lg leading-relaxed mb-6">
            Founded in 1908, Converse began as a rubber shoe company specializing in galoshes before evolving into one of the most iconic sneaker brands in the world. Our journey is rooted in innovation, individuality, and a deep connection with culture.
        </p>
        <p class="text-lg leading-relaxed mb-6">
            In 1917, we introduced the Converse All Star, a shoe that would forever change athletic footwear. When basketball player Chuck Taylor endorsed the shoe in the 1920s, it became more than a performance product — it became a symbol of excellence and style on and off the court.
        </p>
        <p class="text-lg leading-relaxed mb-6">
            Throughout the decades, Converse became a canvas for counterculture. From rock bands in the 70s to skaters in the 90s and designers in the 2000s, our sneakers have been worn as badges of authenticity, rebellion, and self-expression.
        </p>
        <p class="text-lg leading-relaxed mb-6">
            Today, Converse continues to push boundaries — not just in design, but in impact. We are committed to sustainability through responsible manufacturing, championing diversity through community partnerships, and empowering youth to express themselves without limits.
        </p>
        <p class="text-lg leading-relaxed">
            More than a century later, our legacy is still being written by creators, thinkers, and movers across the globe. Because at Converse, we believe every step forward should honor the steps that came before.
        </p>
        </div>
        <div class="flex-1 mt-6 md:mt-0 ml-auto">
        <img src="histo.jpg" alt="Historical image representing Converse's legacy" class="ml-64 object-cover rounded shadow-lg max-h-xl" />
        </div>
    </section>

    <section id="services" class="bg-gray-50 py-16 w-full">
        <div class="w-full px-6 text-center">
        <h2 class="text-4xl font-bold mb-10 text-black">What We Offer</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-12 w-full">
            <div class="bg-white p-8 rounded shadow hover:shadow-lg transition">
            <h3 class="text-xl font-semibold mb-3 text-gray-900">Product Innovation</h3>
            <p class="text-gray-700"> Cutting-edge designs and materials to bring the latest trends to life while maintaining heritage craftsmanship. </p>
            </div>
            <div class="bg-white p-8 rounded shadow hover:shadow-lg transition">
            <h3 class="text-xl font-semibold mb-3 text-gray-900">Sustainability</h3>
            <p class="text-gray-700"> Commitment to environmentally responsible manufacturing processes and materials that reduce our carbon footprint. </p>
            </div>
            <div class="bg-white p-8 rounded shadow hover:shadow-lg transition">
            <h3 class="text-xl font-semibold mb-3 text-gray-900">Community Engagement</h3>
            <p class="text-gray-700"> Partnerships and initiatives that empower and inspire diverse communities around the world. </p>
            </div>
        </div>
        </div>
    </section>

    <section id="team" class="py-16 px-6 w-full text-black">
        <h2 class="text-4xl font-bold mb-12 text-center">Meet Our Leadership</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-8">
        <div class="text-center">
            <img src="alexj.jpg" alt="CEO" class="w-48 h-48 rounded-full mx-auto object-cover mb-4 shadow-lg" />
            <h3 class="text-xl font-semibold">Wally B</h3>
            <p class="text-gray-700 italic">Chief Executive Officer</p>
        </div>
        <div class="text-center">
            <img src="boyy.jpg" alt="CTO" class="w-48 h-48 rounded-full mx-auto object-cover mb-4 shadow-lg" />
            <h3 class="text-xl font-semibold">Boy A</h3>
            <p class="text-gray-700 italic">Chief Technology Officer</p>
        </div>
        <div class="text-center">
            <img src="kikom.png" alt="CMO" class="w-48 h-48 rounded-full mx-auto object-cover mb-4 shadow-lg" />
            <h3 class="text-xl font-semibold">Kiko M</h3>
            <p class="text-gray-700 italic">Chief Marketing Officer</p>
        </div>
        <div class="text-center">
            <img src="vind.jpg" alt="COO" class="w-48 h-48 rounded-full mx-auto object-cover mb-4 shadow-lg" />
            <h3 class="text-xl font-semibold">Vin D</h3>
            <p class="text-gray-700 italic">Chief Operating Officer</p>
        </div>
        </div>
    </section>

    <h2 id="products" class="text-3xl font-bold mb-6 text-black text-center">Products</h2>

    <?php
    $sneakers = [
    ['img' => 'chuch70.png', 'alt' => 'Chuck 70', 'title' => 'CHUCK 70', 'description' => 'Brown high-top sneaker with white laces and a classic white sole.'],
    ['img' => 'classicChuck.png', 'alt' => 'Classic Chuck', 'title' => 'CLASSIC CHUCK', 'description' => 'Blue high-top sneaker with timeless design and white sole.'],
    ['img' => 'elevate.png', 'alt' => 'Elevation', 'title' => 'ELEVATION', 'description' => 'Black high-top sneaker with a thicker sole for added height and style.'],
    ['img' => 'kid.png', 'alt' => 'Kids', 'title' => 'KIDS', 'description' => 'Colorful high-top sneaker with playful patterns designed for children.'],
    ];
    ?>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 p-6 w-full">
    <?php foreach ($sneakers as $sneaker): ?>
        <div class="border-2 border-black shadow-md overflow-hidden transform transition duration-300 hover:scale-105 hover:shadow-xl">
        <img src="<?= htmlspecialchars($sneaker['img']) ?>" alt="<?= htmlspecialchars($sneaker['alt']) ?>" class="w-full h-80 sm:h-96 object-cover object-center" />
        <div class="p-4">
            <h3 class="text-lg text-black font-semibold"><?= htmlspecialchars($sneaker['title']) ?></h3>
            <p class="text-black text-sm"><?= htmlspecialchars($sneaker['description']) ?></p>
        </div>
        </div>
    <?php endforeach; ?>
    </div>  

    <section id="testimonials" class="bg-gray-100 py-16 px-6 w-full text-black">
        <h2 class="text-4xl font-bold mb-12 text-center">What Our Clients Say</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-12 w-full">
        <div class="bg-white p-8 rounded shadow">
            <p class="italic mb-4">"Converse consistently delivers outstanding quality and style. Their commitment to sustainability is inspiring."</p>
            <p class="font-semibold">– Jane Doe, Retail Partner</p>
        </div>
        <div class="bg-white p-8 rounded shadow">
            <p class="italic mb-4">"Working with Converse has elevated our brand’s appeal. Their innovative designs are unmatched."</p>
            <p class="font-semibold">– Michael Smith, Fashion Buyer</p>
        </div>
        <div class="bg-white p-8 rounded shadow">
            <p class="italic mb-4">"The community initiatives by Converse demonstrate true leadership in corporate responsibility."</p>
            <p class="font-semibold">– Emily Johnson, Nonprofit Leader</p>
        </div>
        </div>
    </section>

    <section id="newsletter" class="bg-black py-12 px-6 text-white text-center w-full">
        <h2 class="text-3xl font-bold mb-4">Stay Updated</h2>
        <p class="mb-6 max-w-xl mx-auto">Subscribe to our newsletter for the latest news, products, and corporate updates.</p>
        <form class="max-w-xl mx-auto flex flex-col sm:flex-row justify-center space-y-4 sm:space-y-0 sm:space-x-4">
            <input type="email" placeholder="Your email address" required class="rounded px-4 py-3 text-black flex-grow focus:outline-none" />
            <button type="submit" class="bg-white text-black px-6 py-3 rounded font-semibold hover:bg-gray-200 transition"> Subscribe </button>
        </form>
    </section>

    <footer class="bg-white text-black py-12 border-t border-gray-300 w-full">
        <div class="w-full px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8 text-sm">
                <div>
                    <h4 class="font-semibold mb-2">Customer Service</h4>
                    <ul>
                        <li><a href="#" class="hover:underline">Contact Us</a></li>
                        <li><a href="#" class="hover:underline">Returns</a></li>
                        <li><a href="#" class="hover:underline">Order Status</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="font-semibold mb-2">Company</h4>
                    <ul>
                        <li><a href="#" class="hover:underline">About Converse</a></li>
                        <li><a href="#" class="hover:underline">Careers</a></li>
                        <li><a href="#" class="hover:underline">Press</a></li>
                        <li><a href="#" class="hover:underline">Investor Relations</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="font-semibold mb-2">Legal</h4>
                    <ul>
                        <li><a href="#" class="hover:underline">Privacy Policy</a></li>
                        <li><a href="#" class="hover:underline">Terms of Use</a></li>
                        <li><a href="#" class="hover:underline">Accessibility</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="font-semibold mb-2">Follow Us</h4>
                    <ul class="flex space-x-4">
                        <li><a href="#" class="hover:underline">Instagram</a></li>
                        <li><a href="#" class="hover:underline">Facebook</a></li>
                        <li><a href="#" class="hover:underline">Twitter</a></li>
                        <li><a href="#" class="hover:underline">LinkedIn</a></li>
                    </ul>
                </div>
            </div>
            <div class="mt-8 text-center text-xs text-gray-700">
                &copy; 2025 Converse. All rights reserved.
            </div>
        </div>
    </footer>
</body>
</html>
