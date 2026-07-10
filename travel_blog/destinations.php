<?php
require_once 'config.php';

$destinations = [
    ['name'=>'Everest Base Camp','region'=>'Khumbu','image'=>'https://images.unsplash.com/photo-1486870591958-9b9d0d1dda99?auto=format&fit=crop&w=700&q=80','difficulty'=>'Challenging','duration'=>'12–14 days','altitude'=>'5,364 m','best_season'=>'Oct–Nov, Mar–Apr','desc'=>'The world\'s most iconic trek — walk through Sherpa villages to the foot of the highest mountain on earth.','category'=>'trekking'],
    ['name'=>'Annapurna Circuit','region'=>'Annapurna','image'=>'https://images.unsplash.com/photo-1464822759023-fed622ff2c3b?auto=format&fit=crop&w=700&q=80','difficulty'=>'Challenging','duration'=>'18–21 days','altitude'=>'5,416 m','best_season'=>'Oct–Nov, Apr','desc'=>'Cross the legendary Thorong La pass and circle the entire Annapurna massif through stunning diversity of terrain and culture.','category'=>'trekking'],
    ['name'=>'Poon Hill & Ghorepani','region'=>'Annapurna Foothills','image'=>'https://images.unsplash.com/photo-1551632811-561732d1e306?auto=format&fit=crop&w=700&q=80','difficulty'=>'Moderate','duration'=>'4–5 days','altitude'=>'3,210 m','best_season'=>'Mar–Apr, Oct–Nov','desc'=>'The perfect beginner trek — rhododendron forests, Gurung villages, and the most celebrated sunrise view in Nepal.','category'=>'trekking'],
    ['name'=>'Langtang Valley','region'=>'Langtang','image'=>'https://images.unsplash.com/photo-1495562569060-2eec283d3391?auto=format&fit=crop&w=700&q=80','difficulty'=>'Moderate','duration'=>'7–10 days','altitude'=>'3,870 m','best_season'=>'Oct–Nov, Mar–May','desc'=>'Just 3 hours from Kathmandu — dramatic glacial valleys, yak cheese dairies, and authentic Tamang culture without the crowds.','category'=>'trekking'],
    ['name'=>'Chitwan National Park','region'=>'Terai','image'=>'https://images.unsplash.com/photo-1575550959106-5a7defe28b56?auto=format&fit=crop&w=700&q=80','difficulty'=>'Easy','duration'=>'2–3 days','altitude'=>'150 m','best_season'=>'Oct–Mar','desc'=>'UNESCO Heritage jungle safari — rhinos, bengal tigers, gharial crocodiles, and over 500 bird species.','category'=>'wildlife'],
    ['name'=>'Kathmandu Valley','region'=>'Kathmandu','image'=>'https://images.unsplash.com/photo-1544735716-392fe2489ffa?auto=format&fit=crop&w=700&q=80','difficulty'=>'Easy','duration'=>'2–4 days','altitude'=>'1,400 m','best_season'=>'Year-round','desc'=>'UNESCO temples, medieval squares, spinning prayer wheels, and the world\'s most chaotic but magnetic city — all in one valley.','category'=>'cultural-tours'],
    ['name'=>'Pokhara & Phewa Lake','region'=>'Gandaki','image'=>'https://images.unsplash.com/photo-1506905925346-21bda4d32df4?auto=format&fit=crop&w=700&q=80','difficulty'=>'Easy','duration'=>'2–3 days','altitude'=>'827 m','best_season'=>'Year-round','desc'=>'Nepal\'s leisure capital — lakeside cafes, paragliding over the Himalayas, and the most photographed reflection in Asia.','category'=>'adventure'],
    ['name'=>'Upper Mustang','region'=>'Mustang','image'=>'https://images.unsplash.com/photo-1585938389612-a552a28d6914?auto=format&fit=crop&w=700&q=80','difficulty'=>'Challenging','duration'=>'10–12 days','altitude'=>'3,840 m','best_season'=>'Jun–Sep (monsoon-shadow)','desc'=>'The forbidden kingdom — restricted area permit, ancient cave monasteries, and a Tibetan plateau landscape unlike anywhere else.','category'=>'trekking'],
];

$difficulty_colors = ['Easy'=>'#27ae60','Moderate'=>'#e67e22','Challenging'=>'#c0392b'];

$page_title = 'Destinations';
include 'container/header.php';
?>
<main class="main-content">
    <section class="page-hero">
        <div class="page-hero-inner">
            <span class="eyebrow">Where to Go</span>
            <h1>Nepal Destinations</h1>
            <p>From jungle safaris to 5,400 m mountain passes — find the adventure that matches your spirit.</p>
        </div>
    </section>

    <section class="destinations-section">
        <div class="destinations-inner">
            <div class="filter-bar" style="margin-bottom:36px;">
                <a href="destinations.php" class="filter-btn active">All Destinations</a>
                <a href="blog.php?category=trekking" class="filter-btn">🥾 Trekking</a>
                <a href="blog.php?category=wildlife" class="filter-btn">🐘 Wildlife</a>
                <a href="blog.php?category=cultural-tours" class="filter-btn">🛕 Culture</a>
                <a href="blog.php?category=adventure" class="filter-btn">🪂 Adventure</a>
            </div>

            <div class="destinations-grid">
                <?php foreach ($destinations as $d):
                    $diff_color = $difficulty_colors[$d['difficulty']] ?? '#888';
                ?>
                <div class="dest-card">
                    <div class="dest-image">
                        <img src="<?php echo e($d['image']); ?>" alt="<?php echo e($d['name']); ?>" loading="lazy">
                    </div>
                    <div class="dest-body">
                        <div class="dest-meta">
                            <span class="dest-tag" style="background:<?php echo $diff_color; ?>20;color:<?php echo $diff_color; ?>;">
                                <?php echo e($d['difficulty']); ?>
                            </span>
                            <span class="dest-tag"><?php echo e($d['region']); ?></span>
                        </div>
                        <h3><?php echo e($d['name']); ?></h3>
                        <p><?php echo e($d['desc']); ?></p>
                        <div class="dest-stats">
                            <div class="dest-stat"><span>🗓</span><span><?php echo e($d['duration']); ?></span></div>
                            <div class="dest-stat"><span>⛰</span><span><?php echo e($d['altitude']); ?></span></div>
                            <div class="dest-stat"><span>☀️</span><span><?php echo e($d['best_season']); ?></span></div>
                        </div>
                        <div style="margin-top:16px;">
                            <a href="blog.php?category=<?php echo e($d['category']); ?>" class="btn-primary" style="font-size:13px;padding:10px 20px;">View Guides →</a>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
</main>
<?php include 'container/footer.php'; ?>
