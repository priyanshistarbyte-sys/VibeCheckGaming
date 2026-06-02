<?php include 'header.php'; ?>

<!-- HERO -->
<section class="hero-section">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="flex flex-col lg:flex-row items-center gap-12 lg:gap-16">

            <!-- Left -->
            <div class="flex-1 text-center lg:text-left">
                <div class="hero-badge">🎮 &nbsp;500+ Free Games Available</div>
                <h1 class="hero-title text-white">
                    Your Next<br>
                    <span class="grad-text">Favorite Game</span><br>
                    Starts Here
                </h1>
                <p class="hero-desc" style="margin-left:auto;margin-right:auto" class="lg:mx-0">
                    Discover hundreds of free browser games — no downloads, no sign-up. Just click and play instantly on any device.
                </p>
                <div style="display:flex;gap:14px;flex-wrap:wrap;justify-content:center" class="lg:justify-start">
                    <button class="btn-play" onclick="document.getElementById('categories').scrollIntoView({behavior:'smooth'})">Browse Games →</button>
                    <button class="btn-outline" onclick="document.getElementById('about').scrollIntoView({behavior:'smooth'})">Learn More</button>
                </div>
            </div>

            <!-- Right: Stats -->
            <div class="flex-shrink-0 w-full lg:w-auto">
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;max-width:340px;margin:0 auto">
                    <div class="stat-card">
                        <div class="stat-num">500+</div>
                        <div style="color:#94a3b8;font-size:0.82rem;font-weight:500;margin-top:4px">Free Games</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-num">24/7</div>
                        <div style="color:#94a3b8;font-size:0.82rem;font-weight:500;margin-top:4px">Online Access</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-num">0</div>
                        <div style="color:#94a3b8;font-size:0.82rem;font-weight:500;margin-top:4px">Downloads Needed</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-num">All</div>
                        <div style="color:#94a3b8;font-size:0.82rem;font-weight:500;margin-top:4px">Devices Supported</div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- GAMES -->
<section id="categories" style="padding:70px 0;background:#0f0f1a">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <div style="display:flex;flex-direction:column;align-items:center;text-align:center;margin-bottom:40px">
            <div class="section-label">🕹️ Game Library</div>
            <h2 class="section-title">Explore All Games</h2>
            <p style="color:#94a3b8;margin-top:10px;font-size:0.95rem">Filter by category and find your next obsession</p>
        </div>

        <!-- Category Pills -->
        <div style="display:flex;flex-wrap:wrap;gap:10px;justify-content:center;margin-bottom:40px">
            <button data-category="all" class="cat-pill active">🎮 All Games</button>
            <button data-category="popular" class="cat-pill">⭐ Popular</button>
            <button data-category="action" class="cat-pill">⚡ Action</button>
            <button data-category="arcade" class="cat-pill">🎯 Arcade</button>
            <button data-category="strategy" class="cat-pill">🧠 Strategy</button>
            <button data-category="adventure" class="cat-pill">🗺️ Adventure</button>
            <button data-category="puzzle" class="cat-pill">🧩 Puzzle</button>
            <button data-category="sports" class="cat-pill">⚽ Sports</button>
        </div>

        <!-- Games Grid -->
        <div id="games-grid" style="display:grid;grid-template-columns:repeat(auto-fill,minmax(220px,1fr));gap:20px">
            <!-- loaded by JS -->
        </div>

        <div style="text-align:center;margin-top:48px">
            <button id="load-more" class="btn-load">Load More Games</button>
        </div>
    </div>
</section>

<!-- FEATURES -->
<section id="about" style="padding:70px 0;background:#0c0c18">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div style="display:flex;flex-direction:column;align-items:center;text-align:center;margin-bottom:50px">
            <div class="section-label">✨ Why Us</div>
            <h2 class="section-title">Built for Gamers</h2>
            <p style="color:#94a3b8;margin-top:10px;font-size:0.95rem">Everything you need, nothing you don't</p>
        </div>
        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(260px,1fr));gap:24px">
            <div class="feature-card">
                <div class="feature-icon" style="background:rgba(124,58,237,0.15)">🎮</div>
                <h3 style="font-size:1.2rem;font-weight:700;color:#f1f5f9;margin-bottom:10px">500+ Games</h3>
                <p style="color:#94a3b8;font-size:0.9rem;line-height:1.6">Action, puzzle, sports, adventure and more — all genres covered, all free.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon" style="background:rgba(236,72,153,0.12)">⚡</div>
                <h3 style="font-size:1.2rem;font-weight:700;color:#f1f5f9;margin-bottom:10px">Instant Play</h3>
                <p style="color:#94a3b8;font-size:0.9rem;line-height:1.6">No installs, no sign-ups. Click any game and you're playing in seconds.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon" style="background:rgba(59,130,246,0.12)">📱</div>
                <h3 style="font-size:1.2rem;font-weight:700;color:#f1f5f9;margin-bottom:10px">Any Device</h3>
                <p style="color:#94a3b8;font-size:0.9rem;line-height:1.6">Fully responsive — play on desktop, tablet, or mobile without any issues.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon" style="background:rgba(16,185,129,0.12)">🔒</div>
                <h3 style="font-size:1.2rem;font-weight:700;color:#f1f5f9;margin-bottom:10px">Safe & Secure</h3>
                <p style="color:#94a3b8;font-size:0.9rem;line-height:1.6">No malware, no trackers. A clean, safe gaming environment for everyone.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon" style="background:rgba(251,191,36,0.1)">🏆</div>
                <h3 style="font-size:1.2rem;font-weight:700;color:#f1f5f9;margin-bottom:10px">Top Rated</h3>
                <p style="color:#94a3b8;font-size:0.9rem;line-height:1.6">Only the best games make it here — curated and rated by real players.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon" style="background:rgba(168,85,247,0.12)">🌍</div>
                <h3 style="font-size:1.2rem;font-weight:700;color:#f1f5f9;margin-bottom:10px">Global Access</h3>
                <p style="color:#94a3b8;font-size:0.9rem;line-height:1.6">Available worldwide, 24/7. No region locks, no restrictions.</p>
            </div>
        </div>
    </div>
</section>

<!-- CONTACT -->
<section id="contact" style="padding:70px 0;background:#0f0f1a">
    <div class="max-w-2xl mx-auto px-4 sm:px-6">
        <div style="display:flex;flex-direction:column;align-items:center;text-align:center;margin-bottom:40px">
            <div class="section-label">📬 Get In Touch</div>
            <h2 class="section-title">Contact Us</h2>
            <p style="color:#94a3b8;margin-top:10px;font-size:0.95rem">Have a question or suggestion? We'd love to hear from you.</p>
        </div>
        <div style="background:#16162a;border:1px solid #252540;border-radius:20px;padding:36px">
            <form style="display:flex;flex-direction:column;gap:16px">
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px">
                    <input type="text" placeholder="Your Name" class="contact-input">
                    <input type="email" placeholder="Email Address" class="contact-input">
                </div>
                <textarea placeholder="Your Message" rows="5" class="contact-input" style="resize:none"></textarea>
                <button type="submit" class="btn-play" style="border-radius:12px;padding:14px">Send Message →</button>
            </form>
        </div>
    </div>
</section>

<?php include 'footer.php'; ?>
