<?php
require_once 'config.php';
require_once 'data.php';

$active_cat = $_GET['category'] ?? 'all';
$search     = trim($_GET['q'] ?? '');
$page       = max(1, (int)($_GET['page'] ?? 1));
$per_page   = 9;
$offset     = ($page - 1) * $per_page;

// Build category slug => name/icon lookup
$cat_by_id = [];
foreach ($CATEGORIES as $c) { $cat_by_id[$c['id']] = $c; }

// Filter published posts
$filtered = array_values(array_filter($POSTS, function ($p) use ($active_cat, $search, $cat_by_id) {
    if ($p['status'] !== 'published') return false;
    if ($active_cat !== 'all') {
        $cslug = $cat_by_id[$p['category_id']]['slug'] ?? null;
        if ($cslug !== $active_cat) return false;
    }
    if ($search) {
        $needle = strtolower($search);
        if (strpos(strtolower($p['title']), $needle) === false
            && strpos(strtolower($p['excerpt']), $needle) === false) {
            return false;
        }
    }
    return true;
}));

usort($filtered, fn($a, $b) => strtotime($b['created_at']) <=> strtotime($a['created_at']));

$total_posts = count($filtered);
$posts = array_slice($filtered, $offset, $per_page);
foreach ($posts as &$p) {
    $p['cat_name'] = $cat_by_id[$p['category_id']]['name'] ?? null;
    $p['cat_slug'] = $cat_by_id[$p['category_id']]['slug'] ?? null;
}
unset($p);

// Categories with counts (all published posts, ignoring current filter, like the original query)
$categories = $CATEGORIES;
foreach ($categories as &$c) {
    $c['post_count'] = count(array_filter($POSTS, fn($p) => $p['category_id'] === $c['id'] && $p['status'] === 'published'));
}
unset($c);
usort($categories, fn($a, $b) => strcmp($a['name'], $b['name']));

$all_published_count = count(array_filter($POSTS, fn($p) => $p['status'] === 'published'));
$total_pages = ceil($total_posts / $per_page);

$page_title = 'Travel Blog';
include 'container/header.php';
?>

<main class="main-content">

    <section class="page-hero">
        <div class="page-hero-inner">
            <span class="eyebrow">The Nepal Journal</span>
            <h1>Travel Guides & Tips</h1>
            <p>Trekking routes, cultural insights, practical advice — everything you need for Nepal.</p>
        </div>
    </section>

    <section class="blog-section">
        <div class="blog-inner">

            <!-- Search + Filters -->
            <div style="display:flex;flex-wrap:wrap;gap:16px;align-items:center;margin-bottom:28px;">
                <form method="GET" style="display:flex;gap:0;flex:0 0 auto;">
                    <input type="text" name="q" value="<?php echo e($search); ?>"
                        placeholder="Search guides..."
                        style="border:1.5px solid var(--border);border-radius:8px 0 0 8px;padding:9px 14px;font-family:var(--font-body);font-size:14px;outline:none;color:var(--dark);background:var(--white);">
                    <?php if ($active_cat !== 'all'): ?>
                    <input type="hidden" name="category" value="<?php echo e($active_cat); ?>">
                    <?php endif; ?>
                    <button type="submit" style="background:var(--navy);border:none;border-radius:0 8px 8px 0;padding:9px 16px;color:#fff;cursor:pointer;font-size:14px;">🔍</button>
                </form>
                <?php if ($search): ?>
                <span style="font-size:13px;color:var(--mid);">Results for "<strong><?php echo e($search); ?></strong>" (<?php echo $total_posts; ?>)</span>
                <a href="blog.php" style="font-size:13px;color:var(--orange);">✕ Clear</a>
                <?php endif; ?>
            </div>

            <div class="filter-bar">
                <a href="blog.php<?php echo $search ? '?q='.urlencode($search) : ''; ?>" class="filter-btn <?php echo $active_cat === 'all' ? 'active' : ''; ?>">
                    All (<?php echo $all_published_count; ?>)
                </a>
                <?php foreach ($categories as $cat): ?>
                <a href="blog.php?category=<?php echo e($cat['slug']); ?><?php echo $search ? '&q='.urlencode($search) : ''; ?>"
                   class="filter-btn <?php echo $active_cat === $cat['slug'] ? 'active' : ''; ?>">
                    <?php echo e($cat['icon']); ?> <?php echo e($cat['name']); ?> (<?php echo $cat['post_count']; ?>)
                </a>
                <?php endforeach; ?>
            </div>

            <?php if (empty($posts)): ?>
            <div style="text-align:center;padding:80px 0;color:var(--mid);">
                <p style="font-size:48px;margin-bottom:16px;">🏔️</p>
                <h3 style="font-size:22px;color:var(--navy);margin-bottom:8px;">No guides found</h3>
                <p><a href="blog.php" style="color:var(--orange);">View all guides →</a></p>
            </div>
            <?php else: ?>
            <div class="posts-grid blog-grid">
                <?php foreach ($posts as $post): ?>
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

            <?php if ($total_pages > 1): ?>
            <div class="pagination">
                <?php if ($page > 1): ?>
                <a href="blog.php?<?php echo http_build_query(['category'=>$active_cat,'page'=>$page-1,'q'=>$search]); ?>" class="page-btn">← Prev</a>
                <?php endif; ?>
                <?php for ($i=1; $i<=$total_pages; $i++): ?>
                <a href="blog.php?<?php echo http_build_query(['category'=>$active_cat,'page'=>$i,'q'=>$search]); ?>" class="page-btn <?php echo $i===$page?'active':''; ?>"><?php echo $i; ?></a>
                <?php endfor; ?>
                <?php if ($page < $total_pages): ?>
                <a href="blog.php?<?php echo http_build_query(['category'=>$active_cat,'page'=>$page+1,'q'=>$search]); ?>" class="page-btn">Next →</a>
                <?php endif; ?>
            </div>
            <?php endif; ?>
            <?php endif; ?>

        </div>
    </section>

</main>

<?php include 'container/footer.php'; ?>
