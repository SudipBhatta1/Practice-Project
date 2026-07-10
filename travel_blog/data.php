<?php
// ============================================================
// Static placeholder content (frontend-only version).
// Mirrors the original database seed data so the site looks
// and behaves the same without a database connection.
// ============================================================

$CATEGORIES = [
    ['id'=>1, 'name'=>'Trekking',       'slug'=>'trekking',       'icon'=>'🥾', 'description'=>'Classic Himalayan trekking routes from easy to challenging'],
    ['id'=>2, 'name'=>'Mountaineering', 'slug'=>'mountaineering', 'icon'=>'⛰️', 'description'=>'Peak climbing and high-altitude expeditions'],
    ['id'=>3, 'name'=>'Cultural Tours', 'slug'=>'cultural-tours', 'icon'=>'🛕', 'description'=>'Heritage sites, temples, and local village experiences'],
    ['id'=>4, 'name'=>'Wildlife',       'slug'=>'wildlife',       'icon'=>'🐘', 'description'=>'Jungle safaris and national park adventures'],
    ['id'=>5, 'name'=>'Adventure',      'slug'=>'adventure',      'icon'=>'🪂', 'description'=>'Paragliding, rafting, bungee jumping and more'],
    ['id'=>6, 'name'=>'Day Trips',      'slug'=>'day-trips',      'icon'=>'🌄', 'description'=>'Short excursions from Kathmandu and Pokhara'],
];

$POSTS = [
    [
        'id'=>1,
        'title'=>"Paragliding in Pokhara 2026 – Everything You Need to Know Before You Fly",
        'slug'=>'paragliding-pokhara-2026',
        'excerpt'=>'Soar above Phewa Lake with the Annapurna range as your backdrop. Here is everything you need to know about paragliding in Pokhara — the best season, which company to book, and what to expect.',
        'body'=>'<p>Pokhara is one of the best paragliding destinations in the world — and once you are gliding above the mirror-still Phewa Lake with Machhapuchhre (Fishtail Mountain) filling your entire field of vision, you will understand why.</p><h2>When to Go</h2><p>The best months are October–November and March–April. Clear skies, strong thermals, and jaw-dropping Himalayan views make these the peak seasons. Monsoon months (June–September) are generally unsuitable due to cloud cover and rain.</p><h2>Where to Launch</h2><p>Most flights launch from Sarangkot Hill, about 1,300 metres above Pokhara. The drive up takes 30–40 minutes from Lakeside. Many operators also offer launches from Phewa Hill for a different angle.</p><h2>What to Expect</h2><p>A standard tandem flight lasts 25–30 minutes. You sit in a harness in front of your pilot, who handles everything. No experience needed. The landing zone is a flat field beside Phewa Lake — prepare for a crowd of cheering onlookers.</p><h2>Cost in 2026</h2><p>Expect to pay NPR 7,000–9,000 (approx USD 55–70) for a standard flight with video package. Always book through licensed operators registered with the Civil Aviation Authority of Nepal.</p>',
        'image_url'=>'https://images.unsplash.com/photo-1506905925346-21bda4d32df4?auto=format&fit=crop&w=900&q=80',
        'category_id'=>5, 'read_time'=>7, 'status'=>'published', 'views'=>1840,
        'created_at'=>'2026-01-15',
    ],
    [
        'id'=>2,
        'title'=>"Ultimate Beginner's Guide to Trekking in Nepal: First-Time Mistakes to Avoid (2026)",
        'slug'=>'beginners-guide-trekking-nepal-2026',
        'excerpt'=>"First trek in Nepal? Avoid the mistakes most first-timers make. From choosing the right route to altitude sickness prevention, this guide covers everything.",
        'body'=>"<p>Nepal is the world's trekking capital — and it welcomes over a million hikers a year to its trails. But first-timers often make avoidable mistakes that turn a dream trek into a miserable experience.</p><h2>Choosing the Right Route</h2><p>Not every trek is beginner-friendly. The Everest Base Camp trek involves 12+ days and reaches 5,364m. A better starting point: the Ghorepani Poon Hill trek (4–5 days, max 3,210m) or the Langtang Valley trek (7 days, 3,430m).</p><h2>Altitude Sickness</h2><p>Acute Mountain Sickness (AMS) is the biggest risk. The golden rule: ascend slowly, acclimatize properly, and never ignore symptoms like persistent headache, nausea, or confusion. Always carry Diamox if prescribed by your doctor.</p><h2>Trekking Permits</h2><p>Most routes require a TIMS card and a national park/conservation area permit. These are obtained in Kathmandu at the Nepal Tourism Board office, or in Pokhara for Annapurna-area treks. Budget NPR 4,000–6,000 per person.</p><h2>What to Pack</h2><p>Layers are everything. Even in October you will face +25°C at low altitude and -10°C at high camp in the same day. Merino wool base layer, fleece mid-layer, and a down jacket are essentials. Good broken-in boots are non-negotiable.</p>",
        'image_url'=>'https://images.unsplash.com/photo-1464822759023-fed622ff2c3b?auto=format&fit=crop&w=900&q=80',
        'category_id'=>1, 'read_time'=>10, 'status'=>'published', 'views'=>2310,
        'created_at'=>'2026-01-20',
    ],
    [
        'id'=>3,
        'title'=>'Best Nepal Trekking Guide: Top Routes & Tips',
        'slug'=>'best-nepal-trekking-routes-tips',
        'excerpt'=>"From the classic Everest Base Camp to the hidden Mustang trail — a complete breakdown of Nepal's best trekking routes, graded by difficulty and best season.",
        'body'=>"<p>Nepal has thousands of kilometres of trekking trails cutting through jungle, high-altitude desert, rhododendron forest and alpine meadow. Here are the routes we recommend most.</p><h2>Annapurna Circuit (18–21 days)</h2><p>The classic. Crosses the Thorong La pass at 5,416m, passes through dozens of ethnic villages, and gives you views of eight of the world's ten highest peaks. Best in October or April.</p><h2>Everest Base Camp (12–14 days)</h2><p>The most famous. Walk in the footsteps of Hillary and Tenzing through the Khumbu region to 5,364m. Fly into Lukla, spend two nights in Namche Bazaar for acclimatization, and push to Kala Patthar for the classic sunrise view.</p><h2>Langtang Valley (7–10 days)</h2><p>Often overlooked. Just three hours from Kathmandu, the Langtang Valley offers dramatic mountain scenery, Tamang culture, and yak cheese dairies without the crowds of Annapurna or Everest.</p><h2>Upper Mustang (10–12 days, restricted area)</h2><p>The forbidden kingdom. A restricted area permit (USD 500 for 10 days) keeps the crowds out, and what you get in return is a lunar landscape of eroded cliffs, ancient monasteries, and walled medieval towns.</p>",
        'image_url'=>'https://images.unsplash.com/photo-1486870591958-9b9d0d1dda99?auto=format&fit=crop&w=900&q=80',
        'category_id'=>1, 'read_time'=>9, 'status'=>'published', 'views'=>1650,
        'created_at'=>'2026-02-02',
    ],
    [
        'id'=>4,
        'title'=>"A Kosher Trekker's Guide to Nepal: How to Maintain Dietary Needs in the Himalayas",
        'slug'=>'kosher-trekking-nepal',
        'excerpt'=>'Trekking Nepal while keeping kosher is more achievable than you might think. Practical tips from teahouse menus to Kathmandu restaurants.',
        'body'=>"<p>Nepal attracts many Jewish and Israeli trekkers — in fact, Thamel in Kathmandu has several Israeli restaurants and even a Chabad house. But once you head into the hills, things get more nuanced.</p><h2>Kathmandu & Pokhara</h2><p>Both cities have kosher or near-kosher options. Chabad Kathmandu (near Thamel) offers Shabbat dinners and can advise on kosher certification. Several Israeli-run restaurants in Thamel serve falafel, shakshuka, and hummus.</p><h2>On the Trail</h2><p>Teahouse menus are limited but adaptable. Dal bhat (lentil soup and rice) is naturally vegan and filling — you can eat it twice a day. Most teahouses can make plain rice, boiled eggs, and fresh vegetable dishes on request.</p><h2>What to Pack</h2><p>Sealed snacks from home or from Kathmandu's supermarkets are your safety net: tuna pouches, energy bars, dried fruit, nuts. Bamba and Bisli are available in some Thamel stores that cater to Israeli tourists.</p>",
        'image_url'=>'https://images.unsplash.com/photo-1585938389612-a552a28d6914?auto=format&fit=crop&w=900&q=80',
        'category_id'=>3, 'read_time'=>8, 'status'=>'published', 'views'=>780,
        'created_at'=>'2026-02-10',
    ],
    [
        'id'=>5,
        'title'=>'Top Things to Do in Chitwan National Park – Your Ultimate Adventure & Wildlife Guide',
        'slug'=>'things-to-do-chitwan-national-park',
        'excerpt'=>"Jungle safaris, elephant encounters, canoe rides and cultural shows — Chitwan is Nepal's most accessible wildlife destination. Here's how to make the most of it.",
        'body'=>"<p>Chitwan National Park is Nepal's first UNESCO World Heritage Site — a 952 sq km buffer of dense jungle, grassland and river that protects one of Asia's last populations of one-horned rhinoceros.</p><h2>Jeep Safari</h2><p>The most popular activity. Morning and evening drives through the park in an open 4WD. You have a good chance of spotting rhinos, deer, crocodiles and if you're lucky, a Royal Bengal tiger. Half-day safaris from NPR 2,500 per person.</p><h2>Elephant Encounter (Ethical)</h2><p>sudip Adventure only works with rescue elephant sanctuaries where animals are not ridden. You can observe, feed and bathe elephants in a responsible setting from around NPR 3,000.</p><h2>Canoe Ride</h2><p>A slow drift down the Rapti River in a dugout canoe, guided by a local naturalist. Perfect for birdwatching — over 500 species recorded in the park. Keep your eyes on the banks for mugger crocodiles basking in the sun.</p><h2>Tharu Cultural Show</h2><p>An evening of traditional Tharu stick dance, peacock dance and fire show performed by the indigenous Tharu people. Included in most resort packages. Best experienced at a community-run cultural programme rather than a resort stage show.</p>",
        'image_url'=>'https://images.unsplash.com/photo-1575550959106-5a7defe28b56?auto=format&fit=crop&w=900&q=80',
        'category_id'=>4, 'read_time'=>9, 'status'=>'published', 'views'=>1320,
        'created_at'=>'2026-02-18',
    ],
    [
        'id'=>6,
        'title'=>"Kathmandu to Pokhara: The Ultimate Scenic Journey Between Nepal's Two Beautiful Cities",
        'slug'=>'kathmandu-to-pokhara-scenic-journey',
        'excerpt'=>'Drive, fly, or take the tourist bus? A complete breakdown of every way to travel between Kathmandu and Pokhara — with honest advice on which one to choose.',
        'body'=>"<p>Kathmandu and Pokhara are Nepal's two biggest tourist hubs, separated by 200 km of winding Himalayan highway. Getting between them is one of the most common travel decisions visitors make.</p><h2>By Flight (25 minutes)</h2><p>Buddha Air and Yeti Airlines run hourly morning flights. Cost: USD 100–120 one way. The early morning windows give you clear Himalayan views from the left side of the aircraft. Weather delays are common in monsoon season.</p><h2>By Tourist Bus (7–8 hours)</h2><p>The most popular budget option. Air-conditioned coaches depart Kathmandu's Thamel area at 7am. Tickets: NPR 700–1,200. Expect one meal stop and several toilet breaks. Road conditions vary — the Prithvi Highway is mostly good, with some slow mountain sections.</p><h2>By Private Car (5–6 hours)</h2><p>The most comfortable option. A private car with driver costs USD 80–120 and lets you stop at scenic viewpoints and roadside towns like Bandipur. Recommended for families or groups of 3–4.</p><h2>By Local Bus (Not Recommended)</h2><p>Cheap (NPR 300–400) but uncomfortable, overcrowded and significantly slower. Not recommended for tourists unless you are on a tight budget and have experience with South Asian local transport.</p>",
        'image_url'=>'https://images.unsplash.com/photo-1544735716-392fe2489ffa?auto=format&fit=crop&w=900&q=80',
        'category_id'=>6, 'read_time'=>7, 'status'=>'published', 'views'=>1105,
        'created_at'=>'2026-02-25',
    ],
    [
        'id'=>7,
        'title'=>'Holiday Adventure in Nepal: The Ultimate Journey Through the Himalayas',
        'slug'=>'holiday-adventure-nepal-himalayas',
        'excerpt'=>'Two weeks in Nepal — from Kathmandu temples to Everest viewpoints to jungle safaris. The perfect itinerary for first-time visitors who want to see it all.',
        'body'=>"<p>Nepal packs an extraordinary range of experiences into a small geography — ancient cities, the world's highest mountains, dense jungle, and one of the most hospitable cultures on earth. Here is our recommended two-week itinerary.</p><h2>Days 1–3: Kathmandu</h2><p>Arrive in Kathmandu. Spend the first day recovering from travel and exploring Thamel. Days 2 and 3: Pashupatinath temple (sacred Hindu cremation site on the Bagmati River), Boudhanath stupa (the largest in the world), Swayambhunath (the Monkey Temple), and the medieval streets of Patan Durbar Square.</p><h2>Days 4–5: Pokhara</h2><p>Take a morning flight to Pokhara. Afternoon: rowboat on Phewa Lake to Barahi Temple. Day 5: sunrise at Sarangkot, then a full day exploring the lakeside, Davis Falls, Gupteshwar Mahadev Cave, and the International Mountain Museum.</p><h2>Days 6–11: Poon Hill Trek</h2><p>The perfect introduction to Himalayan trekking. Fly from Pokhara to Jomsom or take a jeep to Nayapul trailhead. Trek through the Ghorepani village, past rhododendron forests, to Poon Hill for a legendary sunrise over Dhaulagiri and Annapurna South.</p><h2>Days 12–14: Chitwan National Park</h2><p>Take an express bus or private transfer to Chitwan. Two full days of jungle activities — morning jeep safari, afternoon canoe ride, evening Tharu cultural show. Return to Kathmandu on day 14 for departure.</p>",
        'image_url'=>'https://images.unsplash.com/photo-1495562569060-2eec283d3391?auto=format&fit=crop&w=900&q=80',
        'category_id'=>1, 'read_time'=>12, 'status'=>'published', 'views'=>2080,
        'created_at'=>'2026-03-01',
    ],
    [
        'id'=>8,
        'title'=>'Best Time to Trek in Nepal – Season-by-Season Guide',
        'slug'=>'best-time-trek-nepal',
        'excerpt'=>"Spring or autumn? Monsoon or winter? Every season in Nepal offers something different. Here's an honest breakdown of what to expect month by month.",
        'body'=>"<p>There is no single \"best\" time to trek in Nepal — it depends on which route you're doing, how you handle cold, and whether you prefer empty trails or a social teahouse atmosphere. Here's the honest breakdown.</p><h2>Autumn (October – November) ⭐ Best Overall</h2><p>The most popular season for good reason. The monsoon has washed the sky clean, visibility is spectacular, temperatures are comfortable at all altitudes, and the teahouses are well-stocked. The downside: it's busy. Book accommodation in advance for popular routes.</p><h2>Spring (March – May) ⭐ Best for Flowers</h2><p>The rhododendrons bloom across the hills in March and April — an extraordinary sight on routes like Ghorepani. Temperatures are warming, days are long, and visibility is generally good (though afternoon haze builds by May). Annapurna and Langtang are at their most beautiful.</p><h2>Winter (December – February) 🥶 Cold but Quiet</h2><p>High-altitude routes (above 4,000m) become serious cold-weather expeditions. But lower routes — Ghorepani, Langtang, Helambu — are very manageable. You will have the trails nearly to yourself. Nights are cold; pack appropriately.</p><h2>Monsoon (June – September) 🌧️ Not Recommended (Usually)</h2><p>Heavy rain, leeches, and low visibility make most routes unpleasant. The exception: rain-shadow areas like Upper Mustang and Dolpo, which lie behind the Himalayas and stay dry. These are actually at their best during monsoon.</p>",
        'image_url'=>'https://images.unsplash.com/photo-1551632811-561732d1e306?auto=format&fit=crop&w=900&q=80',
        'category_id'=>1, 'read_time'=>8, 'status'=>'published', 'views'=>1490,
        'created_at'=>'2026-03-08',
    ],
];

$GALLERY = [
    ['id'=>1, 'image_url'=>'https://images.unsplash.com/photo-1486870591958-9b9d0d1dda99?auto=format&fit=crop&w=600&q=80', 'caption'=>'Everest Base Camp Trail', 'location'=>'Khumbu, Nepal', 'category'=>'trekking'],
    ['id'=>2, 'image_url'=>'https://images.unsplash.com/photo-1506905925346-21bda4d32df4?auto=format&fit=crop&w=600&q=80', 'caption'=>'Annapurna Range at Sunrise', 'location'=>'Pokhara, Nepal', 'category'=>'landscape'],
    ['id'=>3, 'image_url'=>'https://images.unsplash.com/photo-1544735716-392fe2489ffa?auto=format&fit=crop&w=600&q=80', 'caption'=>'Boudhanath Stupa', 'location'=>'Kathmandu, Nepal', 'category'=>'culture'],
    ['id'=>4, 'image_url'=>'https://images.unsplash.com/photo-1575550959106-5a7defe28b56?auto=format&fit=crop&w=600&q=80', 'caption'=>'Rhino in Chitwan', 'location'=>'Chitwan, Nepal', 'category'=>'wildlife'],
    ['id'=>5, 'image_url'=>'https://images.unsplash.com/photo-1464822759023-fed622ff2c3b?auto=format&fit=crop&w=600&q=80', 'caption'=>'Poon Hill Sunrise Trek', 'location'=>'Ghorepani, Nepal', 'category'=>'trekking'],
    ['id'=>6, 'image_url'=>'https://images.unsplash.com/photo-1551632811-561732d1e306?auto=format&fit=crop&w=600&q=80', 'caption'=>'Himalayan Ridge Walk', 'location'=>'Langtang, Nepal', 'category'=>'trekking'],
    ['id'=>7, 'image_url'=>'https://images.unsplash.com/photo-1585938389612-a552a28d6914?auto=format&fit=crop&w=600&q=80', 'caption'=>'Pashupatinath Temple', 'location'=>'Kathmandu, Nepal', 'category'=>'culture'],
    ['id'=>8, 'image_url'=>'https://images.unsplash.com/photo-1495562569060-2eec283d3391?auto=format&fit=crop&w=600&q=80', 'caption'=>'Mountain Village Life', 'location'=>'Mustang, Nepal', 'category'=>'people'],
];
