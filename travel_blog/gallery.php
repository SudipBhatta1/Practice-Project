<?php
require_once 'config.php';
require_once 'data.php';

$active = $_GET['filter'] ?? 'all';

$images = $active !== 'all'
    ? array_values(array_filter($GALLERY, fn($g) => $g['category'] === $active))
    : $GALLERY;

$cats = ['all','trekking','landscape','culture','wildlife','adventure','people'];

$page_title = 'Photo Gallery';
include 'container/header.php';
?>
<main class="main-content">
    <section class="page-hero">
        <div class="page-hero-inner">
            <span class="eyebrow">Visual Nepal</span>
            <h1>Photo Gallery</h1>
            <p>Mountains, culture, wildlife and adventure — captured across Nepal's most breathtaking landscapes.</p>
        </div>
    </section>

    <section class="gallery-section" style="padding:60px 40px 80px;">
        <div style="max-width:1280px;margin:0 auto;">
            <div class="filter-bar" style="margin-bottom:36px;">
                <?php foreach ($cats as $cat): ?>
                <a href="gallery.php<?php echo $cat!=='all'?'?filter='.$cat:''; ?>"
                   class="filter-btn <?php echo $active===$cat?'active':''; ?>">
                    <?php echo ucfirst($cat); ?>
                </a>
                <?php endforeach; ?>
            </div>

            <?php if (empty($images)): ?>
            <div style="text-align:center;padding:60px;color:var(--mid);">
                <p style="font-size:40px;">📷</p>
                <p>No photos in this category yet.</p>
            </div>
            <?php else: ?>
            <div class="gallery-grid">
                <?php foreach ($images as $img): ?>
                <div class="gallery-item">
                    <img src="<?php echo e($img['image_url']); ?>" alt="<?php echo e($img['caption']); ?>" loading="lazy">
                    <div class="gallery-caption">
                        <strong><?php echo e($img['caption']); ?></strong><br>
                        <?php echo e($img['location']); ?>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>
        </div>
    </section>
</main>
<?php include 'container/footer.php'; ?>
