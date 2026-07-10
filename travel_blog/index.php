<?php
require_once 'config.php';
require_once 'data.php';

// Featured post (most views)
$featured = null;
$maxViews = -1;
foreach ($POSTS as $p) {
    if ($p['status'] === 'published' && $p['views'] > $maxViews) {
        $maxViews = $p['views'];
        $featured = $p;
    }
}
if ($featured) {
    $cat = array_values(array_filter($CATEGORIES, fn($c) => $c['id'] === $featured['category_id']));
    $featured['cat_name'] = $cat[0]['name'] ?? null;
    $featured['cat_slug'] = $cat[0]['slug'] ?? null;
}

// Latest 6 posts
$published = array_values(array_filter($POSTS, fn($p) => $p['status'] === 'published'));
usort($published, fn($a, $b) => strtotime($b['created_at']) <=> strtotime($a['created_at']));
$latest = array_slice($published, 0, 6);
foreach ($latest as &$p) {
    $cat = array_values(array_filter($CATEGORIES, fn($c) => $c['id'] === $p['category_id']));
    $p['cat_name'] = $cat[0]['name'] ?? null;
}
unset($p);

// Categories with counts
$cats = $CATEGORIES;
foreach ($cats as &$c) {
    $c['post_count'] = count(array_filter($POSTS, fn($p) => $p['category_id'] === $c['id'] && $p['status'] === 'published'));
}
unset($c);
usort($cats, fn($a, $b) => $b['post_count'] <=> $a['post_count']);
$cats = array_slice($cats, 0, 6);

// Stats
$total_posts = count($published);
$total_cats  = count($CATEGORIES);

include 'container/header.php';
?>

<main class="main-content">

    <!-- ═══ HERO ═══ -->
    <section class="hero-section">
        <div class="hero-bg" style="background-image:url('https://images.unsplash.com/photo-1544735716-392fe2489ffa?auto=format&fit=crop&w=1600&q=80')"></div>
        <div class="hero-overlay">
            <div class="hero-badge">✦ Discover Nepal, Experience Peace</div>
            <h1 class="hero-title">"Explore Nepal's Wonders<br>with <em>Sudip Adventure.</em>"</h1>
            <p class="hero-sub">Trekking, mountaineering, cultural tours and wildlife safaris — guided by locals, designed for explorers.</p>
            <div class="hero-search">
                <input type="text" id="heroSearch" placeholder="Choose your favourite destination" onkeydown="if(event.key==='Enter') window.location='/sudip/blog.php?q='+encodeURIComponent(this.value)">
                <button onclick="window.location='/sudip/blog.php?q='+document.getElementById('heroSearch').value">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                </button>
            </div>
            <div class="hero-actions">
                <a href="destinations.php" class="btn-primary">Explore Destinations</a>
                <a href="about.php" class="btn-ghost">Our Story</a>
            </div>
        </div>
        <div class="hero-scroll-hint"><span>Scroll</span><div class="scroll-line"></div></div>
    </section>

    <!-- ═══ STATS ═══ -->
    <section class="stats-bar">
        <div class="stats-inner">
            <div class="stat-item">
                <span class="stat-number">15+</span>
                <span class="stat-label">Years Experience</span>
            </div>
            <div class="stat-divider"></div>
            <div class="stat-item">
                <span class="stat-number"><?php echo $total_posts; ?>+</span>
                <span class="stat-label">Travel Guides</span>
            </div>
            <div class="stat-divider"></div>
            <div class="stat-item">
                <span class="stat-number">5000+</span>
                <span class="stat-label">Happy Trekkers</span>
            </div>
            <div class="stat-divider"></div>
            <div class="stat-item">
                <span class="stat-number"><?php echo $total_cats; ?>+</span>
                <span class="stat-label">Trip Categories</span>
            </div>
        </div>
    </section>

    <!-- ═══ FEATURED POST ═══ -->
    <?php if ($featured): ?>
    <section class="featured-section">
        <div class="featured-inner">
            <div class="featured-image-wrap">
                <img src="<?php echo e($featured['image_url']); ?>" alt="<?php echo e($featured['title']); ?>">
                <div class="featured-tag">⭐ Featured Guide</div>
            </div>
            <div class="featured-content">
                <span class="eyebrow">Editor's Pick · <?php echo e($featured['cat_name'] ?? 'Nepal'); ?></span>
                <h2><?php echo e($featured['title']); ?></h2>
                <p><?php echo e(truncate($featured['excerpt'], 180)); ?></p>
                <ul class="feature-list">
                    <li><span class="feat-icon">⏱</span> <?php echo $featured['read_time']; ?> min read</li>
                    <li><span class="feat-icon">📅</span> <?php echo formatDate($featured['created_at']); ?></li>
                    <li><span class="feat-icon">👁</span> <?php echo number_format($featured['views']); ?> views</li>
                </ul>
                <a href="post.php?slug=<?php echo e($featured['slug']); ?>" class="btn-primary">Read Full Guide</a>
            </div>
        </div>
    </section>
    <?php endif; ?>

    <!-- ═══ LATEST GUIDES ═══ -->
    <section class="posts-section" id="guides">
        <div class="section-header">
            <div>
                <span class="eyebrow">Fresh From the Himalayas</span>
                <h2 class="section-title">Latest Travel Guides</h2>
            </div>
            <a href="blog.php" class="view-all-link">View All →</a>
        </div>
        <div class="posts-grid">
            <?php foreach ($latest as $post): ?>
            <article class="post-card">
                <div class="post-image-wrap">
                    <img src="<?php echo e($post['image_url']); ?>" alt="<?php echo e($post['title']); ?>" class="post-image" loading="lazy">
                    <span class="card-cat-badge"><?php echo e($post['cat_name'] ?? 'Nepal'); ?></span>
                </div>
                <div class="post-content">
                    <div class="post-meta">
                        <span class="post-date"><?php echo formatDate($post['created_at']); ?></span>
                        <span class="post-read"><?php echo $post['read_time']; ?> min read</span>
                    </div>
                    <h3><?php echo e($post['title']); ?></h3>
                    <p><?php echo e(truncate($post['excerpt'], 100)); ?></p>
                    <a href="post.php?slug=<?php echo e($post['slug']); ?>" class="read-more">Read Guide <span>→</span></a>
                </div>
            </article>
            <?php endforeach; ?>
        </div>
    </section>

    <!-- ═══ WHY CHOOSE US ═══ -->
    <section class="why-section">
        <div class="section-header" style="justify-content:center;text-align:center;flex-direction:column;align-items:center;">
            <span class="eyebrow">Why sudip Adventure</span>
            <h2 class="section-title">Nepal's Most Trusted Trekking Company</h2>
        </div>
        <div class="why-grid">
            <div class="why-card">
                <div class="why-icon">🏔️</div>
                <h3>Licensed & Certified</h3>
                <p>Registered with Nepal Tourism Board and TAAN. All our guides are certified by the Nepal Mountaineering Association.</p>
            </div>
            <div class="why-card">
                <div class="why-icon">🛡️</div>
                <h3>Safety First</h3>
                <p>Experienced guides trained in wilderness first aid, altitude sickness management, and emergency evacuation protocols.</p>
            </div>
            <div class="why-card">
                <div class="why-icon">🌍</div>
                <h3>Responsible Tourism</h3>
                <p>We partner with local teahouses, hire local guides, and contribute to trail maintenance funds on every trek.</p>
            </div>
            <div class="why-card">
                <div class="why-icon">✡️</div>
                <h3>Kosher Friendly</h3>
                <p>Specialists in Jewish and Israeli travelers. We know the best kosher restaurants, Chabad houses, and Shabbat-friendly itineraries.</p>
            </div>
        </div>
    </section>

    <!-- ═══ CATEGORIES ═══ -->
    <section class="categories-section">
        <div class="section-header">
            <div>
                <span class="eyebrow">Browse by Type</span>
                <h2 class="section-title">Explore Our Adventures</h2>
            </div>
        </div>
        <div class="categories-grid">
            <?php
            $cat_images = [
                'trekking'       => 'https://images.unsplash.com/photo-1464822759023-fed622ff2c3b?auto=format&fit=crop&w=500&q=80',
                'mountaineering' => 'https://images.unsplash.com/photo-1486870591958-9b9d0d1dda99?auto=format&fit=crop&w=500&q=80',
                'cultural-tours' => 'https://images.unsplash.com/photo-1544735716-392fe2489ffa?auto=format&fit=crop&w=500&q=80',
                'wildlife'       => 'https://images.unsplash.com/photo-1575550959106-5a7defe28b56?auto=format&fit=crop&w=500&q=80',
                'adventure'      => 'https://images.unsplash.com/photo-1506905925346-21bda4d32df4?auto=format&fit=crop&w=500&q=80',
                'day-trips'      => 'https://images.unsplash.com/photo-1551632811-561732d1e306?auto=format&fit=crop&w=500&q=80',
            ];
            foreach ($cats as $cat):
                $img = $cat_images[$cat['slug']] ?? 'https://images.unsplash.com/photo-1464822759023-fed622ff2c3b?auto=format&fit=crop&w=500&q=80';
            ?>
            <a href="blog.php?category=<?php echo e($cat['slug']); ?>" class="cat-card">
                <img src="<?php echo $img; ?>" alt="<?php echo e($cat['name']); ?>">
                <div class="cat-overlay">
                    <span class="cat-icon"><?php echo e($cat['icon']); ?></span>
                    <span class="cat-name"><?php echo e($cat['name']); ?></span>
                    <span class="cat-count"><?php echo $cat['post_count']; ?> Guides</span>
                </div>
            </a>
            <?php endforeach; ?>
        </div>
    </section>

    <!-- ═══ NEWSLETTER ═══ -->
    <section class="newsletter-section">
        <div class="newsletter-inner">
            <span class="eyebrow" style="color:#e67e22;">Stay Inspired</span>
            <h2>Never Miss a Nepal Adventure</h2>
            <p>Join thousands of trekkers who get our weekly Nepal travel stories, seasonal tips, and exclusive guides every Sunday morning.</p>

            <form class="newsletter-form-large" method="POST">
                <input type="email" name="email" placeholder="Enter your email address..." required>
                <button type="submit" name="subscribe">Subscribe Free</button>
            </form>
            <p class="newsletter-note">No spam. Unsubscribe anytime. We respect your privacy.</p>
        </div>
    </section>

</main>

<?php include 'container/footer.php'; ?>
