<?php
require_once 'config.php';
$page_title = 'About Us';
include 'container/header.php';
?>
<main class="main-content">
    <section class="page-hero">
        <div class="page-hero-inner">
            <span class="eyebrow">Who We Are</span>
            <h1>About Sudip Adventure</h1>
            <p>15+ years guiding adventurers through Nepal's mountains, jungles, and ancient temples.</p>
        </div>
    </section>

    <section class="about-section">
        <div class="about-inner">
            <div class="about-grid">
                <div class="about-images">
                    <div class="about-img-wrap">
                        <img src="https://images.unsplash.com/photo-1464822759023-fed622ff2c3b?auto=format&fit=crop&w=700&q=80" alt="Trekking in Nepal">
                    </div>
                    <div class="about-img-small">
                        <img src="https://images.unsplash.com/photo-1544735716-392fe2489ffa?auto=format&fit=crop&w=700&q=80" alt="Kathmandu">
                    </div>
                </div>
                <div class="about-text-col">
                    <span class="eyebrow">Our Story</span>
                    <h2>Born in Kathmandu, Built for Adventurers</h2>
                    <p>Sudip Adventure Holidays was founded in Thamel, Kathmandu, with one simple mission: to share Nepal's extraordinary beauty with the world — responsibly, authentically, and safely.</p>
                    <p>Over 15 years and more than 5,000 trekkers later, we remain a small, family-run company with deep roots in Nepal's trekking community. Every guide we employ comes from the mountains they lead you through. Every teahouse we recommend is locally owned.</p>
                    <p>We have a particular passion for serving Jewish and Israeli travelers — from Chabad-friendly itineraries to kosher meal planning in the Himalayas. Nepal and Israel share more than you might think: both are ancient lands of pilgrimage, both offer a spiritual depth that goes beyond the tourist trail.</p>

                    <div class="about-values">
                        <div class="value-item">
                            <span class="value-icon">🏔️</span>
                            <div>
                                <h4>Local Expertise</h4>
                                <p>All our guides are NMA-certified, born and raised in the regions they lead — their knowledge goes far beyond any guidebook.</p>
                            </div>
                        </div>
                        <div class="value-item">
                            <span class="value-icon">🌱</span>
                            <div>
                                <h4>Sustainable Travel</h4>
                                <p>We contribute to trail maintenance funds, use minimum-plastic teahouses, and offset our vehicle emissions for every group transfer.</p>
                            </div>
                        </div>
                        <div class="value-item">
                            <span class="value-icon">🛡️</span>
                            <div>
                                <h4>Safety Above All</h4>
                                <p>Every guide carries a pulse oximeter, first-aid kit, and satellite communicator. All itineraries include built-in acclimatization days.</p>
                            </div>
                        </div>
                        <div class="value-item">
                            <span class="value-icon">✡️</span>
                            <div>
                                <h4>Kosher & Jewish Friendly</h4>
                                <p>Specialists in Jewish traveler needs — Shabbat-friendly scheduling, Chabad connections in Kathmandu and Pokhara, kosher food sourcing.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Stats -->
            <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:24px;margin-bottom:60px;">
                <?php
                $stats = [
                    ['15+','Years of Experience','🏆'],
                    ['5,000+','Happy Trekkers','😊'],
                    ['30+','Certified Guides','👷'],
                    ['100%','Safety Record','🛡️'],
                    ['8','Trek Categories','🗺️'],
                    ['4.9★','Google Rating','⭐'],
                ];
                foreach ($stats as $s): ?>
                <div style="background:var(--light);border-radius:var(--radius-lg);padding:28px 20px;text-align:center;">
                    <div style="font-size:28px;margin-bottom:8px;"><?php echo $s[2]; ?></div>
                    <div style="font-family:var(--font-display);font-size:26px;font-weight:700;color:var(--navy);"><?php echo $s[0]; ?></div>
                    <div style="font-size:12px;color:var(--mid);font-weight:600;text-transform:uppercase;letter-spacing:1px;margin-top:4px;"><?php echo $s[1]; ?></div>
                </div>
                <?php endforeach; ?>
            </div>

            <!-- Team -->
            <div class="team-section">
                <span class="eyebrow" style="display:block;text-align:center;">The People Behind Your Adventure</span>
                <h2>Meet Our Team</h2>
                <p>Every member of the Sudip Adventure family is passionate about Nepal and committed to making your journey unforgettable.</p>
                <div class="team-grid">
                    <?php
                    $team = [
                        ['sudipadv','Founder & CEO','https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&w=200&h=200&q=80','Born in Kathmandu. Mountaineer, guide and explorer with 20+ years in the Himalayas.'],
                        ['Pemba Sherpa','Head Trekking Guide','https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?auto=format&fit=crop&w=200&h=200&q=80','Khumbu-born Sherpa with EBC summits and NMA certification. Your safety is his religion.'],
                        ['Sunita Gurung','Travel Coordinator','https://images.unsplash.com/photo-1494790108377-be9c29b29330?auto=format&fit=crop&w=200&h=200&q=80','Logistics wizard. She handles permits, teahouse bookings, and emergency protocols flawlessly.'],
                        ['Amos Levi','Israeli Liaison','https://images.unsplash.com/photo-1500648767791-00dcc994a43e?auto=format&fit=crop&w=200&h=200&q=80','Israeli-born, Nepal-adopted. Specialises in Jewish traveler itineraries and kosher logistics.'],
                    ];
                    foreach ($team as $m): ?>
                    <div class="team-card">
                        <img src="<?php echo $m[2]; ?>" alt="<?php echo e($m[0]); ?>" class="team-avatar">
                        <h4><?php echo e($m[0]); ?></h4>
                        <div class="role"><?php echo e($m[1]); ?></div>
                        <p><?php echo e($m[3]); ?></p>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </section>
</main>
<?php include 'container/footer.php'; ?>
