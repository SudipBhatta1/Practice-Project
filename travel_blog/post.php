<?php
require_once 'config.php';
require_once 'data.php';

$slug = trim($_GET['slug'] ?? '');
if (!$slug) { header('Location: blog.php'); exit; }

$cat_by_id = [];
foreach ($CATEGORIES as $c) { $cat_by_id[$c['id']] = $c; }

$post = null;
foreach ($POSTS as $p) {
    if ($p['slug'] === $slug && $p['status'] === 'published') { $post = $p; break; }
}
if (!$post) { header('Location: blog.php'); exit; }

$post['cat_name'] = $cat_by_id[$post['category_id']]['name'] ?? null;
$post['cat_slug'] = $cat_by_id[$post['category_id']]['slug'] ?? null;

// View count is display-only in this static version (not persisted).

// Related posts (same category, excluding current)
$related = array_values(array_filter($POSTS, fn($p) => $p['category_id'] === $post['category_id'] && $p['id'] !== $post['id'] && $p['status'] === 'published'));
shuffle($related);
$related = array_slice($related, 0, 3);
foreach ($related as &$r) {
    $r['cat_name'] = $cat_by_id[$r['category_id']]['name'] ?? null;
}
unset($r);

$page_title = $post['title'];
$page_desc  = $post['excerpt'];
include 'container/header.php';
?>

<main class="main-content">

    <!-- Post Hero -->
    <section class="post-hero" style="position:relative;min-height:420px;display:flex;align-items:flex-end;overflow:hidden;">
        <div style="position:absolute;inset:0;background:url('<?php echo e($post['image_url']); ?>')center/cover no-repeat;"></div>
        <div style="position:absolute;inset:0;background:linear-gradient(to top,rgba(10,25,45,0.92) 0%,rgba(10,25,45,0.4) 60%,transparent 100%);"></div>
        <div style="position:relative;z-index:1;width:100%;max-width:860px;margin:0 auto;padding:48px 40px;">
            <a href="blog.php?category=<?php echo e($post['cat_slug'] ?? ''); ?>"
               style="display:inline-block;background:var(--orange);color:#fff;font-size:11px;font-weight:700;letter-spacing:1.5px;text-transform:uppercase;padding:5px 14px;border-radius:20px;text-decoration:none;margin-bottom:16px;">
                <?php echo e($post['cat_name'] ?? 'Nepal'); ?>
            </a>
            <h1 style="font-family:var(--font-display);font-size:clamp(26px,4vw,48px);color:#fff;margin:0 0 16px;line-height:1.15;font-weight:700;"><?php echo e($post['title']); ?></h1>
            <p style="color:rgba(255,255,255,0.8);font-size:16px;line-height:1.7;margin-bottom:20px;"><?php echo e($post['excerpt']); ?></p>
            <div style="display:flex;flex-wrap:wrap;gap:20px;color:rgba(255,255,255,0.6);font-size:13px;">
                <span>📅 <?php echo formatDate($post['created_at']); ?></span>
                <span>⏱ <?php echo $post['read_time']; ?> min read</span>
                <span>👁 <?php echo number_format($post['views']); ?> views</span>
            </div>
        </div>
    </section>

    <!-- Post Body -->
    <section style="padding:60px 40px 80px;background:var(--white);">
        <div style="max-width:760px;margin:0 auto;">
            <div class="post-body">
                <?php echo $post['body']; ?>
            </div>
            <div style="margin-top:48px;padding-top:28px;border-top:1px solid var(--border);display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:16px;">
                <a href="blog.php?category=<?php echo e($post['cat_slug'] ?? ''); ?>"
                   style="background:var(--light);border:1.5px solid var(--border);border-radius:20px;padding:6px 18px;font-size:12px;font-weight:700;color:var(--navy);text-decoration:none;">
                    <?php echo e($post['cat_name'] ?? 'Nepal'); ?>
                </a>
                <a href="blog.php" class="read-more">← Back to all guides</a>
            </div>
        </div>
    </section>

    <!-- Related Posts -->
    <?php if (!empty($related)): ?>
    <section style="padding:0 40px 80px;background:var(--off-white);">
        <div style="max-width:1280px;margin:0 auto;">
            <div class="section-header" style="padding-top:60px;">
                <div>
                    <span class="eyebrow">Keep Reading</span>
                    <h2 class="section-title">Related Guides</h2>
                </div>
            </div>
            <div class="posts-grid">
                <?php foreach ($related as $r): ?>
                <article class="post-card">
                    <div class="post-image-wrap">
                        <img src="<?php echo e($r['image_url']); ?>" alt="<?php echo e($r['title']); ?>" class="post-image" loading="lazy">
                        <span class="card-cat-badge"><?php echo e($r['cat_name'] ?? 'Nepal'); ?></span>
                    </div>
                    <div class="post-content">
                        <div class="post-meta">
                            <span class="post-date"><?php echo formatDate($r['created_at']); ?></span>
                            <span class="post-read"><?php echo $r['read_time']; ?> min read</span>
                        </div>
                        <h3><?php echo e($r['title']); ?></h3>
                        <a href="post.php?slug=<?php echo e($r['slug']); ?>" class="read-more">Read Guide <span>→</span></a>
                    </div>
                </article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
    <?php endif; ?>

</main>

<?php include 'container/footer.php'; ?>
