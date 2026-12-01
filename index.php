
<?php require_once __DIR__ . '/config.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="description" content="Discover Blue Horizon Beach Resort & Villas. Explore rooms, villas, resort experiences and reservations.">
<title><?= htmlspecialchars(SITE_NAME) ?> | Luxury by the Sea</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@400;500;600;700&display=swap" rel="stylesheet">
<style>
:root {
  --navy:#102b35;
  --deep:#071d25;
  --teal:#b8dcd3;
  --gold:#d4b27b;
  --cream:#f7f5ef;
  --white:#fff;
  --muted:#65757a;
}
*{box-sizing:border-box;margin:0;padding:0}
html{scroll-behavior:smooth;scroll-padding-top:85px}
body{font-family:"DM Sans",sans-serif;color:var(--navy);background:var(--cream)}
button,input,select,textarea{font:inherit}
button,a{ -webkit-tap-highlight-color:transparent}
a{text-decoration:none;color:inherit}
button{cursor:pointer}
img{display:block;width:100%;object-fit:cover}
.topbar{background:var(--deep);color:#e9e5db;text-align:center;padding:9px 15px;font-size:11px;letter-spacing:2px}
header{position:sticky;top:0;z-index:50;background:rgba(255,255,255,.96);backdrop-filter:blur(14px);border-bottom:1px solid #e9e6de}
.nav{max-width:1250px;margin:auto;min-height:78px;padding:14px 25px;display:flex;align-items:center;justify-content:space-between;gap:20px}
.brand{font-family:"Playfair Display",serif;font-size:21px;letter-spacing:1px;line-height:1.15}
.brand small{display:block;font-family:"DM Sans",sans-serif;font-size:9px;letter-spacing:4px;margin-top:6px;color:#73858a}
.navlinks{display:flex;align-items:center;gap:26px;font-size:12px}
.navlinks a:hover{color:#a78047}
.btn{border:0;background:var(--navy);color:white;padding:14px 22px;display:inline-flex;align-items:center;justify-content:center;gap:9px;font-size:11px;letter-spacing:1.2px;text-transform:uppercase;transition:.25s}
.btn:hover{background:#244c57;transform:translateY(-1px)}
.btn.gold{background:var(--gold);color:#172d32}
.btn.outline{border:1px solid rgba(255,255,255,.7);background:transparent;color:white}
.menu-btn{display:none;border:0;background:transparent;font-size:25px}
.hero{min-height:660px;height:min(83vh,850px);position:relative;background:#163b45;overflow:hidden;color:white;display:flex;align-items:center}
.hero-media,.hero-media video,.hero-media img{position:absolute;inset:0;width:100%;height:100%;object-fit:cover}
.hero-media video{display:block}
.hero:after{content:"";position:absolute;inset:0;background:linear-gradient(90deg,rgba(4,25,32,.72),rgba(4,25,32,.25) 65%,rgba(4,25,32,.12)),linear-gradient(0deg,rgba(4,25,32,.4),transparent 55%)}
.hero-content{position:relative;z-index:2;max-width:1200px;width:100%;padding:70px 35px;margin:auto}
.eyebrow{font-size:10px;letter-spacing:4px;text-transform:uppercase;color:var(--gold);margin-bottom:23px}
.hero h1{font-family:"Playfair Display",serif;font-weight:400;font-size:clamp(46px,7vw,88px);line-height:1.06;max-width:800px}
.hero h1 em{font-weight:400;color:#d8e8e2}
.hero p{max-width:500px;line-height:1.9;color:#e6eeeb;margin:25px 0 30px;font-size:14px}
.hero-actions{display:flex;gap:12px;flex-wrap:wrap}
.hero-bottom{position:absolute;z-index:3;bottom:25px;left:35px;right:35px;display:flex;justify-content:space-between;font-size:10px;letter-spacing:2px;text-transform:uppercase;color:#f1f2ed}
.booking-strip{position:relative;z-index:4;max-width:1100px;margin:-35px auto 0;padding:24px;background:white;box-shadow:0 12px 45px #17333a15;display:grid;grid-template-columns:repeat(4,1fr) auto;gap:16px;align-items:end}
.field label{display:block;font-size:9px;letter-spacing:1.5px;text-transform:uppercase;color:#6d7d80;margin-bottom:9px}
.field input,.field select,.field textarea{width:100%;padding:12px;border:1px solid #dfe5e2;background:#fff;color:var(--navy);min-width:0;outline-color:#8ebbb0}
.section{padding:100px 25px}
.section-inner{max-width:1160px;margin:auto}
.section-head{max-width:700px;margin:0 auto 45px;text-align:center}
.kicker{font-size:10px;text-transform:uppercase;letter-spacing:3px;color:#a78047;margin-bottom:15px}
.section h2{font-family:"Playfair Display",serif;font-size:clamp(34px,4.5vw,54px);font-weight:400;line-height:1.15}
.section-head p{color:var(--muted);font-size:13px;line-height:1.9;margin-top:17px}
.intro-grid{display:grid;grid-template-columns:1fr 1fr;gap:70px;align-items:center}
.intro-photo{position:relative;padding:0 30px 30px 0}
.intro-photo img{height:510px}
.intro-photo:after{content:"";position:absolute;right:0;bottom:0;width:65%;height:65%;border:1px solid var(--gold);z-index:-1}
.intro-copy p{color:var(--muted);font-size:14px;line-height:2;margin:22px 0}
.signature{font-family:"Playfair Display",serif;font-style:italic;font-size:22px;color:#9b7b4d;margin-top:26px}
.rooms{background:#fff}
.room-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:22px}
.room-card{background:var(--cream);min-width:0}
.room-img{position:relative;overflow:hidden}
.room-img img{height:270px;transition:transform .6s}
.room-card:hover .room-img img{transform:scale(1.05)}
.room-label{position:absolute;left:15px;top:15px;background:#fff;padding:8px 11px;font-size:9px;letter-spacing:1.5px;text-transform:uppercase}
.room-info{padding:24px}
.room-info h3{font-family:"Playfair Display",serif;font-weight:400;font-size:26px}
.room-info p{color:var(--muted);font-size:12px;line-height:1.8;margin:12px 0 19px;min-height:43px}
.room-meta{display:flex;justify-content:space-between;gap:10px;border-top:1px solid #e3e3dc;padding-top:15px;font-size:10px;color:#62767b;letter-spacing:.6px}
.room-actions{display:flex;gap:8px;margin-top:18px}
.room-actions button{flex:1;padding:12px 8px;font-size:9px}
.gallery-section{background:#102b35;color:white}
.gallery-section .section-head p{color:#c4d1ce}
.gallery-wrap{position:relative;overflow:hidden}
.gallery-track{display:flex;gap:15px;overflow-x:auto;scroll-snap-type:x mandatory;scrollbar-width:none;scroll-behavior:smooth;padding-bottom:12px}
.gallery-track::-webkit-scrollbar{display:none}
.gallery-item{flex:0 0 32%;min-width:245px;scroll-snap-align:start;position:relative;overflow:hidden}
.gallery-item img{height:340px;transition:transform .5s}
.gallery-item:hover img{transform:scale(1.04)}
.gallery-item span{position:absolute;left:20px;bottom:20px;font-family:"Playfair Display",serif;font-size:22px}
.carousel-controls{display:flex;justify-content:center;gap:10px;margin-top:25px}
.circle-btn{width:43px;height:43px;border:1px solid #b5c9c3;background:transparent;color:inherit;border-radius:50%;font-size:18px}
.circle-btn:hover{background:#d4b27b;color:#102b35}
.experience-grid{display:grid;grid-template-columns:1fr 1fr;gap:25px}
.experience-card{position:relative;min-height:420px;overflow:hidden;color:white}
.experience-card img{position:absolute;inset:0;height:100%;transition:transform .6s}
.experience-card:hover img{transform:scale(1.04)}
.experience-card:after{content:"";position:absolute;inset:0;background:linear-gradient(0deg,#071d25d9,transparent 75%)}
.experience-copy{position:absolute;z-index:1;bottom:28px;left:28px;right:28px}
.experience-copy h3{font-family:"Playfair Display",serif;font-size:32px;font-weight:400}
.experience-copy p{font-size:12px;line-height:1.8;color:#e2e8e5;margin:9px 0 18px}
.tour{background:#e9eee9}
.tour-box{display:grid;grid-template-columns:1.2fr .8fr;background:white;min-height:440px}
.tour-visual{position:relative;overflow:hidden;background:#183943}
.tour-visual img{height:100%;min-height:440px;transition:transform .15s;cursor:grab}
.tour-badge{position:absolute;left:18px;top:18px;padding:10px 13px;background:#102b35dc;color:white;font-size:10px;letter-spacing:1px}
.tour-info{padding:45px}
.tour-info h3{font-family:"Playfair Display",serif;font-size:35px;font-weight:400}
.tour-info p{font-size:13px;color:var(--muted);line-height:1.9;margin:18px 0}
.tour-stops{display:grid;grid-template-columns:1fr 1fr;gap:10px;margin:20px 0}
.tour-stop{border:1px solid #dce3df;background:white;text-align:left;padding:12px;font-size:11px}
.tour-stop.active,.tour-stop:hover{background:var(--navy);color:white}
.testimonial{background:#dce9e3;text-align:center}
.quote{max-width:760px;margin:auto;font-family:"Playfair Display",serif;font-size:clamp(25px,4vw,40px);line-height:1.5}
.quote-by{margin-top:25px;font-size:10px;letter-spacing:2px;text-transform:uppercase}
.booking-section{background:white}
.booking-layout{display:grid;grid-template-columns:.8fr 1.2fr;gap:55px}
.booking-aside{background:var(--navy);color:white;padding:40px}
.booking-aside h3{font-family:"Playfair Display",serif;font-weight:400;font-size:34px}
.booking-aside p{color:#d1dcd8;font-size:13px;line-height:1.9;margin:20px 0}
.contact-line{padding:14px 0;border-top:1px solid #ffffff28;font-size:12px}
.booking-form{display:grid;grid-template-columns:1fr 1fr;gap:17px}
.booking-form .full{grid-column:1/-1}
.booking-form textarea{min-height:100px;resize:vertical}
.notice{font-size:12px;line-height:1.7;margin-top:12px;color:#63767a}
footer{background:#071d25;color:white;padding:55px 25px 25px}
.footer-main{max-width:1160px;margin:auto;display:flex;justify-content:space-between;gap:40px;flex-wrap:wrap}
footer p{color:#bdcbc7;font-size:12px;line-height:1.9;margin-top:14px;max-width:400px}
.footer-links{display:flex;gap:20px;flex-wrap:wrap;font-size:11px}
.copyright{max-width:1160px;margin:40px auto 0;padding-top:20px;border-top:1px solid #ffffff25;color:#a9bbb6;font-size:10px;display:flex;justify-content:space-between;gap:15px;flex-wrap:wrap}
.whatsapp{position:fixed;z-index:80;right:22px;bottom:22px;width:58px;height:58px;border-radius:50%;background:#20bd68;color:white;display:flex;align-items:center;justify-content:center;font-size:25px;box-shadow:0 5px 25px #071d2540}
.modal{display:none;position:fixed;inset:0;z-index:100;background:#061a20c9;align-items:center;justify-content:center;padding:18px}
.modal.show{display:flex}
.modal-card{width:min(100%,490px);max-height:90vh;overflow:auto;background:#fff;padding:30px;position:relative}
.modal-card h3{font-family:"Playfair Display",serif;font-size:30px;font-weight:400;margin-bottom:10px}
.modal-card p{font-size:12px;line-height:1.8;color:var(--muted);margin-bottom:20px}
.close-modal{position:absolute;right:15px;top:12px;border:0;background:none;font-size:26px}
.modal-form{display:grid;gap:13px}
.modal-form input{width:100%;padding:13px;border:1px solid #d8e1dc}
.status{font-size:12px;margin-top:12px;line-height:1.7}
.status.error{color:#b42318}.status.success{color:#187443}
@media(max-width:900px){
 .navlinks{display:none;position:absolute;top:100%;left:0;right:0;background:white;padding:25px;flex-direction:column;align-items:stretch;border-top:1px solid #eee}
 .navlinks.open{display:flex}.menu-btn{display:block}
 .booking-strip{margin:0;grid-template-columns:1fr 1fr;padding:20px}
 .booking-strip .btn{grid-column:1/-1}
 .intro-grid,.tour-box,.booking-layout{grid-template-columns:1fr;gap:35px}
 .intro-photo img{height:390px}
 .room-grid{grid-template-columns:1fr 1fr}
 .tour-visual img{height:400px;min-height:0}
 .tour-info{padding:30px}
}
@media(max-width:600px){
 .topbar{font-size:9px;letter-spacing:1px}
 .nav{padding:12px 17px;min-height:68px}
 .brand{font-size:17px}
 .hero{min-height:590px;height:75vh}
 .hero-content{padding:45px 22px}
 .hero-bottom{left:22px;right:22px;font-size:8px}
 .section{padding:70px 18px}
 .booking-strip{grid-template-columns:1fr 1fr;gap:12px}
 .room-grid,.experience-grid{grid-template-columns:1fr}
 .room-img img{height:250px}
 .gallery-item{flex-basis:83%;min-width:0}
 .gallery-item img{height:300px}
 .experience-card{min-height:360px}
 .booking-form{grid-template-columns:1fr}
 .booking-form .full{grid-column:auto}
 .booking-aside{padding:28px}
 .copyright{font-size:9px}
}
</style>
</head>
<body>
<div class="topbar">A PRIVATE COASTAL ESCAPE · OPEN FOR RESERVATIONS</div>

<header>
 <nav class="nav">
  <a href="#home" class="brand">BLUE HORIZON<small>RESORT & VILLAS</small></a>
  <div class="navlinks" id="navlinks">
   <a href="#about">THE RESORT</a>
   <a href="#rooms">STAY WITH US</a>
   <a href="#experiences">EXPERIENCES</a>
   <a href="#tour">360° TOUR</a>
   <a href="#gallery">GALLERY</a>
   <button class="btn" onclick="goBooking()">BOOK YOUR STAY</button>
   <button class="btn gold" onclick="openLogin()">GUEST LOGIN</button>
  </div>
  <button class="menu-btn" aria-label="Open menu" onclick="document.getElementById('navlinks').classList.toggle('open')">☰</button>
 </nav>
</header>

<main>
<section class="hero" id="home">
 <div class="hero-media">
  <img src="https://images.unsplash.com/photo-1571896349842-33c89424de2d?auto=format&fit=crop&w=2200&q=90" alt="Luxury tropical resort">
  <video autoplay muted loop playsinline poster="https://images.unsplash.com/photo-1571896349842-33c89424de2d?auto=format&fit=crop&w=1800&q=85">
   <source src="assets/resort-drone.mp4" type="video/mp4">
  </video>
 </div>
 <div class="hero-content">
  <div class="eyebrow">A world away from the everyday</div>
  <h1>Find your own<br><em>blue horizon.</em></h1>
  <p>Slow mornings, beautiful spaces, thoughtful hospitality and unforgettable stays. Discover your private escape at Blue Horizon Resort & Villas.</p>
  <div class="hero-actions">
   <a href="#rooms" class="btn gold">EXPLORE OUR STAYS ↗</a>
   <a href="#tour" class="btn outline">TAKE THE 360° TOUR</a>
  </div>
 </div>
 <div class="hero-bottom"><span>Blue Horizon Resort & Villas</span><span>Stay · Explore · Unwind</span></div>
</section>

<form class="booking-strip" onsubmit="return quickBooking(event)">
 <div class="field"><label for="quickCheckin">Check in</label><input id="quickCheckin" type="date" required></div>
 <div class="field"><label for="quickCheckout">Check out</label><input id="quickCheckout" type="date" required></div>
 <div class="field"><label for="quickGuests">Guests</label><select id="quickGuests"><option>2 Guests</option><option>1 Guest</option><option>3 Guests</option><option>4 Guests</option><option>5+ Guests</option></select></div>
 <div class="field"><label for="quickRoom">Accommodation</label><select id="quickRoom"><option>Any accommodation</option><option>Deluxe Room</option><option>Ocean View Suite</option><option>Private Pool Villa</option></select></div>
 <button class="btn" type="submit">CHECK AVAILABILITY ↗</button>
</form>

<section class="section" id="about">
 <div class="section-inner intro-grid">
  <div class="intro-photo">
   <img src="https://images.unsplash.com/photo-1566073771259-6a8506099945?auto=format&fit=crop&w=1000&q=85" alt="Resort swimming pool and hotel">
  </div>
  <div class="intro-copy">
   <div class="kicker">Welcome to Blue Horizon</div>
   <h2>Where every stay<br>feels like a discovery.</h2>
   <p>Escape the everyday in thoughtfully designed rooms, spacious villas and welcoming shared spaces. From peaceful mornings to memorable evenings, make your stay your own.</p>
   <p>Explore our accommodation, discover the resort and send us your preferred dates. Our team can help you choose the right stay for your visit.</p>
   <a href="#experiences" class="btn">DISCOVER THE RESORT ↗</a>
   <div class="signature">Your next escape awaits.</div>
  </div>
 </div>
</section>

<section class="section rooms" id="rooms">
 <div class="section-inner">
  <div class="section-head">
   <div class="kicker">Stay your way</div>
   <h2>Rooms made for unwinding.</h2>
   <p>Find your perfect space, from elegant rooms to a private villa retreat. Select a stay to explore its photo collection or enquire about a reservation.</p>
  </div>
  <div class="room-grid">
   <article class="room-card">
    <div class="room-img"><img src="https://images.unsplash.com/photo-1611892440504-42a792e24d32?auto=format&fit=crop&w=900&q=85" alt="Deluxe resort bedroom"><span class="room-label">Relax & recharge</span></div>
    <div class="room-info"><h3>Deluxe Room</h3><p>A warm, comfortable retreat with carefully considered details and a peaceful atmosphere.</p>
     <div class="room-meta"><span>2 GUESTS</span><span>ROOM ENQUIRY</span></div>
     <div class="room-actions"><button class="btn" onclick="showRoom('Deluxe Room')">VIEW PHOTOS</button><button class="btn gold" onclick="chooseRoom('Deluxe Room')">ENQUIRE</button></div>
    </div>
   </article>
   <article class="room-card">
    <div class="room-img"><img src="https://images.unsplash.com/photo-1590490360182-c33d57733427?auto=format&fit=crop&w=900&q=85" alt="Luxury suite bedroom"><span class="room-label">A little more luxury</span></div>
    <div class="room-info"><h3>Ocean View Suite</h3><p>An elevated suite experience with a generous layout and room to slow down.</p>
     <div class="room-meta"><span>2–3 GUESTS</span><span>SUITE ENQUIRY</span></div>
     <div class="room-actions"><button class="btn" onclick="showRoom('Ocean View Suite')">VIEW PHOTOS</button><button class="btn gold" onclick="chooseRoom('Ocean View Suite')">ENQUIRE</button></div>
    </div>
   </article>
   <article class="room-card">
    <div class="room-img"><img src="https://images.unsplash.com/photo-1600607687939-ce8a6c25118c?auto=format&fit=crop&w=900&q=85" alt="Luxury private villa"><span class="room-label">Your private escape</span></div>
    <div class="room-info"><h3>Private Pool Villa</h3><p>More privacy, more space and an exclusive setting for a special getaway.</p>
     <div class="room-meta"><span>2–5 GUESTS</span><span>VILLA ENQUIRY</span></div>
     <div class="room-actions"><button class="btn" onclick="showRoom('Private Pool Villa')">VIEW PHOTOS</button><button class="btn gold" onclick="chooseRoom('Private Pool Villa')">ENQUIRE</button></div>
    </div>
   </article>
  </div>
 </div>
</section>

<section class="section gallery-section" id="gallery">
 <div class="section-inner">
  <div class="section-head">
   <div class="kicker">A glimpse of your stay</div>
   <h2>See yourself here.</h2>
   <p>Explore sample resort, suite, dining and villa imagery. Replace these sample photographs with the property's real images before publishing.</p>
  </div>
  <div class="gallery-wrap">
   <div class="gallery-track" id="galleryTrack">
    <div class="gallery-item"><img src="https://images.unsplash.com/photo-1571896349842-33c89424de2d?auto=format&fit=crop&w=900&q=85" alt="Resort pool"><span>Resort life</span></div>
    <div class="gallery-item"><img src="https://images.unsplash.com/photo-1611892440504-42a792e24d32?auto=format&fit=crop&w=900&q=85" alt="Guest bedroom"><span>Restful rooms</span></div>
    <div class="gallery-item"><img src="https://images.unsplash.com/photo-1600607687939-ce8a6c25118c?auto=format&fit=crop&w=900&q=85" alt="Modern villa"><span>Private villas</span></div>
    <div class="gallery-item"><img src="https://images.unsplash.com/photo-1414235077428-338989a2e8c0?auto=format&fit=crop&w=900&q=85" alt="Fine dining table"><span>Dining moments</span></div>
    <div class="gallery-item"><img src="https://images.unsplash.com/photo-1575429198097-0414ec08e8cd?auto=format&fit=crop&w=900&q=85" alt="Swimming pool"><span>Poolside calm</span></div>
    <div class="gallery-item"><img src="https://images.unsplash.com/photo-1540541338287-41700207dee6?auto=format&fit=crop&w=900&q=85" alt="Resort leisure"><span>Time to unwind</span></div>
   </div>
  </div>
  <div class="carousel-controls"><button class="circle-btn" onclick="slideGallery(-1)" aria-label="Previous photos">←</button><button class="circle-btn" onclick="slideGallery(1)" aria-label="Next photos">→</button><button class="circle-btn" id="autoGallery" onclick="toggleAutoGallery()" aria-label="Pause or play carousel">Ⅱ</button></div>
 </div>
</section>

<section class="section" id="experiences">
 <div class="section-inner">
  <div class="section-head"><div class="kicker">Make the most of your stay</div><h2>Little moments. Lasting memories.</h2><p>Use these sections to showcase the real amenities and experiences available at your property.</p></div>
  <div class="experience-grid">
   <article class="experience-card"><img src="https://images.unsplash.com/photo-1575429198097-0414ec08e8cd?auto=format&fit=crop&w=1000&q=85" alt="Swimming pool"><div class="experience-copy"><h3>Poolside living</h3><p>Make space for a slower pace and a relaxing break.</p><button class="btn gold" onclick="askWhatsApp('I would like to know about pool facilities.')">ASK ABOUT FACILITIES ↗</button></div></article>
   <article class="experience-card"><img src="https://images.unsplash.com/photo-1414235077428-338989a2e8c0?auto=format&fit=crop&w=1000&q=85" alt="Restaurant dining"><div class="experience-copy"><h3>Dining experiences</h3><p>Ask our team about dining options and arrangements.</p><button class="btn gold" onclick="askWhatsApp('I would like to know about dining options.')">ASK ABOUT DINING ↗</button></div></article>
  </div>
 </div>
</section>

<section class="section tour" id="tour">
 <div class="section-inner">
  <div class="section-head"><div class="kicker">Explore before you arrive</div><h2>Take a virtual look around.</h2><p>Select a room or villa scene to explore the sample tour. For a true 360° walkthrough, replace these sample images with your own 360° panoramic photographs.</p></div>
  <div class="tour-box">
   <div class="tour-visual" id="tourVisual">
    <img id="tourImage" src="https://images.unsplash.com/photo-1611892440504-42a792e24d32?auto=format&fit=crop&w=1400&q=90" alt="Virtual tour room view">
    <span class="tour-badge" id="tourBadge">01 / DELUXE ROOM</span>
   </div>
   <div class="tour-info">
    <div class="kicker">Virtual resort tour</div><h3 id="tourTitle">The Deluxe Room</h3>
    <p id="tourDescription">Explore a comfortable guest room and picture your next relaxing stay.</p>
    <div class="tour-stops">
     <button class="tour-stop active" onclick="setTour(0)">01 · Deluxe Room</button>
     <button class="tour-stop" onclick="setTour(1)">02 · Ocean Suite</button>
     <button class="tour-stop" onclick="setTour(2)">03 · Private Villa</button>
     <button class="tour-stop" onclick="setTour(3)">04 · Pool Area</button>
    </div>
    <p class="notice">This is an image-based preview, not a real stitched 360° panorama. Actual panoramic photos can be added for an immersive tour.</p>
    <button class="btn" onclick="askWhatsApp('Please send me the full resort virtual tour and room details.')">REQUEST FULL TOUR ↗</button>
   </div>
  </div>
 </div>
</section>

<section class="section testimonial">
 <div class="section-inner"><div class="kicker">Your getaway starts here</div><div class="quote">“A place to slow down, reconnect and make time for what matters.”</div><div class="quote-by">Blue Horizon · Resort & Villas</div></div>
</section>

<section class="section booking-section" id="booking">
 <div class="section-inner">
  <div class="section-head"><div class="kicker">Plan your escape</div><h2>Let's make it a stay to remember.</h2><p>Send a booking request and our team can follow up to confirm availability and rates.</p></div>
  <div class="booking-layout">
   <aside class="booking-aside"><div class="kicker">Blue Horizon Resort & Villas</div><h3>Your next stay starts with a message.</h3><p>Share your preferred dates and accommodation. This form sends a reservation enquiry; it does not confirm availability or take payment.</p><div class="contact-line">✦ Personalised stay enquiries</div><div class="contact-line">✦ Room and villa information</div><div class="contact-line">✦ Direct WhatsApp follow-up</div><button class="btn gold" style="margin-top:25px" onclick="askWhatsApp('Hello! I would like to enquire about staying at Blue Horizon Resort & Villas.')">CHAT ON WHATSAPP ↗</button></aside>
   <form class="booking-form" id="bookingForm">
    <div class="field"><label for="guestName">Full name</label><input id="guestName" name="name" required maxlength="100" placeholder="Your full name"></div>
    <div class="field"><label for="guestPhone">Mobile number</label><input id="guestPhone" name="phone" required inputmode="tel" pattern="[0-9+ ()-]{8,20}" placeholder="+91 98765 43210"></div>
    <div class="field"><label for="checkin">Check-in date</label><input id="checkin" name="checkin" type="date" required></div>
    <div class="field"><label for="checkout">Check-out date</label><input id="checkout" name="checkout" type="date" required></div>
    <div class="field"><label for="guests">Number of guests</label><select id="guests" name="guests"><option value="1">1 guest</option><option value="2" selected>2 guests</option><option value="3">3 guests</option><option value="4">4 guests</option><option value="5">5 guests</option><option value="6+">6+ guests</option></select></div>
    <div class="field"><label for="roomType">Accommodation</label><select id="roomType" name="room" required><option value="Deluxe Room">Deluxe Room</option><option value="Ocean View Suite">Ocean View Suite</option><option value="Private Pool Villa">Private Pool Villa</option></select></div>
    <div class="field full"><label for="guestMessage">Special requests</label><textarea id="guestMessage" name="message" maxlength="1500" placeholder="Tell us about your preferences (optional)"></textarea></div>
    <div class="full"><button type="submit" class="btn" style="width:100%">SEND BOOKING ENQUIRY ↗</button><div id="bookingStatus" class="status" role="status"></div><p class="notice">Your details are used to respond to this enquiry. Please do not enter payment card details here.</p></div>
   </form>
  </div>
 </div>
</section>
</main>

<footer>
 <div class="footer-main">
  <div><a href="#home" class="brand">BLUE HORIZON<small style="color:#b8dcd3">RESORT & VILLAS</small></a><p>A thoughtful resort website concept for showcasing accommodation, guest experiences and direct enquiries.</p></div>
  <div class="footer-links"><a href="#about">About</a><a href="#rooms">Rooms & Villas</a><a href="#gallery">Gallery</a><a href="#tour">Virtual Tour</a><a href="#booking">Reservations</a></div>
 </div>
 <div class="copyright"><span>© <span id="year"></span> Blue Horizon Resort & Villas</span><span>Website concept · Replace demo assets and details before launch</span></div>
</footer>

<a class="whatsapp" href="#" onclick="askWhatsApp('Hello! I would like to know more about Blue Horizon Resort & Villas.');return false" aria-label="Contact the resort on WhatsApp" title="Chat on WhatsApp">✆</a>

<!-- Login and OTP modal -->
<div class="modal" id="loginModal" role="dialog" aria-modal="true" aria-labelledby="loginTitle">
 <div class="modal-card">
  <button class="close-modal" onclick="closeLogin()" aria-label="Close login">×</button>
  <div class="kicker">Guest access</div><h3 id="loginTitle">Sign in with your phone</h3>
  <p>Enter your mobile number to request a one-time verification code.</p>
  <form id="sendOtpForm" class="modal-form">
   <input id="otpPhone" name="phone" inputmode="tel" placeholder="Mobile number with country code" required pattern="[0-9+ ()-]{8,20}">
   <button class="btn" type="submit">SEND VERIFICATION CODE</button>
  </form>
  <form id="verifyOtpForm" class="modal-form" style="display:none;margin-top:15px">
   <input id="otpCode" name="otp" inputmode="numeric" autocomplete="one-time-code" placeholder="6-digit OTP" required pattern="[0-9]{6}" maxlength="6">
   <button class="btn gold" type="submit">VERIFY & SIGN IN</button>
  </form>
  <div class="status" id="otpStatus" role="status"></div>
 </div>
</div>

<!-- Room photo gallery modal -->
<div class="modal" id="roomModal" role="dialog" aria-modal="true" aria-label="Room photographs">
 <div class="modal-card" style="width:min(100%,900px)">
  <button class="close-modal" onclick="closeRoom()" aria-label="Close gallery">×</button>
  <div class="kicker">Accommodation gallery</div><h3 id="roomModalTitle">Room photos</h3>
  <div id="roomPhotoGrid" style="display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:10px"></div>
  <div style="display:flex;justify-content:space-between;gap:12px;flex-wrap:wrap;margin-top:20px"><button class="btn" onclick="closeRoom()">CLOSE GALLERY</button><button class="btn gold" onclick="chooseRoom(document.getElementById('roomModalTitle').textContent)">ENQUIRE ABOUT THIS ROOM</button></div>
 </div>
</div>

<script>
const OWNER_WHATSAPP = <?= json_encode(OWNER_WHATSAPP) ?>;
const today = new Date();
const todayISO = new Date(today.getTime()-today.getTimezoneOffset()*60000).toISOString().slice(0,10);
document.getElementById('year').textContent = new Date().getFullYear();

['quickCheckin','checkin'].forEach(id => document.getElementById(id).min = todayISO);
['quickCheckout','checkout'].forEach(id => document.getElementById(id).min = todayISO);

function setCheckoutMin(inId,outId){
 const a=document.getElementById(inId),b=document.getElementById(outId);
 a.addEventListener('change',()=>{b.min=a.value;b.value=b.value && b.value>a.value ? b.value : '';});
}
setCheckoutMin('quickCheckin','quickCheckout');
setCheckoutMin('checkin','checkout');

function waURL(message){
 return 'https://wa.me/'+OWNER_WHATSAPP+'?text='+encodeURIComponent(message);
}
function askWhatsApp(message){
 window.open(waURL(message),'_blank','noopener,noreferrer');
}
function goBooking(){document.getElementById('booking').scrollIntoView({behavior:'smooth'});}
function chooseRoom(room){
 document.getElementById('roomType').value=room;
 closeRoom();
 goBooking();
}
function quickBooking(e){
 e.preventDefault();
 const ci=document.getElementById('quickCheckin').value;
 const co=document.getElementById('quickCheckout').value;
 if(!ci||!co||co<=ci){alert('Please select a valid check-in and check-out date.');return false;}
 document.getElementById('checkin').value=ci;
 document.getElementById('checkout').value=co;
 document.getElementById('guests').value=document.getElementById('quickGuests').value.split(' ')[0]==='5+'?'5':document.getElementById('quickGuests').value.split(' ')[0];
 const room=document.getElementById('quickRoom').value;
 if(room!=='Any accommodation')document.getElementById('roomType').value=room;
 goBooking();
 return false;
}

const roomPhotos={
 'Deluxe Room':[
  'photo-1611892440504-42a792e24d32','photo-1590490360182-c33d57733427',
  'photo-1611892440504-5a6e7f6a7b28','photo-1566665797739-1674de7a421a',
  'photo-1631049307264-da0ec9d70304'
 ],
 'Ocean View Suite':[
  'photo-1590490360182-c33d57733427','photo-1611892440504-42a792e24d32',
  'photo-1618221195710-dd6b41faaea6','photo-1566665797739-1674de7a421a',
  'photo-1616486338812-3dadae4b4ace'
 ],
 'Private Pool Villa':[
  'photo-1600607687939-ce8a6c25118c','photo-1600607687920-4e2a09cf159d',
  'photo-1600566753086-00f18fb6b3ea','photo-1600607687644-c7171b42498f',
  'photo-1600607688969-a5bfcd646154'
 ]
};
function photoURL(id){return 'https://images.unsplash.com/'+id+'?auto=format&fit=crop&w=900&q=85';}
function showRoom(room){
 document.getElementById('roomModalTitle').textContent=room;
 const grid=document.getElementById('roomPhotoGrid');
 grid.innerHTML='';
 (roomPhotos[room]||roomPhotos['Deluxe Room']).forEach((id,i)=>{
  const img=document.createElement('img');
  img.src=photoURL(id);img.alt=room+' sample photo '+(i+1);
  img.loading='lazy';img.style.height='190px';
  grid.appendChild(img);
 });
 document.getElementById('roomModal').classList.add('show');
}
function closeRoom(){document.getElementById('roomModal').classList.remove('show');}
function openLogin(){document.getElementById('loginModal').classList.add('show');}
function closeLogin(){document.getElementById('loginModal').classList.remove('show');}
document.querySelectorAll('.modal').forEach(m=>m.addEventListener('click',e=>{if(e.target===m)m.classList.remove('show');}));

let autoGallery=true;
const galleryTrack=document.getElementById('galleryTrack');
function slideGallery(dir){galleryTrack.scrollBy({left:dir*(galleryTrack.clientWidth*.75),behavior:'smooth'});}
document.getElementById('autoGallery').textContent='Ⅱ';
function toggleAutoGallery(){
 autoGallery=!autoGallery;
 document.getElementById('autoGallery').textContent=autoGallery?'Ⅱ':'▶';
}
setInterval(()=>{
 if(autoGallery && !document.hidden){
  const end=galleryTrack.scrollWidth-galleryTrack.clientWidth;
  if(galleryTrack.scrollLeft>=end-5)galleryTrack.scrollTo({left:0,behavior:'smooth'});
  else slideGallery(1);
 }
},4500);

const tourScenes=[
 {title:'The Deluxe Room',badge:'01 / DELUXE ROOM',desc:'Explore a comfortable guest room and picture your next relaxing stay.',img:'photo-1611892440504-42a792e24d32'},
 {title:'The Ocean View Suite',badge:'02 / OCEAN VIEW SUITE',desc:'Discover a spacious suite layout with a calm, refined atmosphere.',img:'photo-1590490360182-c33d57733427'},
 {title:'The Private Villa',badge:'03 / PRIVATE VILLA',desc:'Preview a private villa-inspired space with contemporary design.',img:'photo-1600607687939-ce8a6c25118c'},
 {title:'The Pool Area',badge:'04 / POOL AREA',desc:'Take a look at a relaxing poolside setting for your getaway.',img:'photo-1575429198097-0414ec08e8cd'}
];
function setTour(i){
 const s=tourScenes[i];
 document.getElementById('tourImage').src=photoURL(s.img);
 document.getElementById('tourTitle').textContent=s.title;
 document.getElementById('tourBadge').textContent=s.badge;
 document.getElementById('tourDescription').textContent=s.desc;
 document.querySelectorAll('.tour-stop').forEach((b,j)=>b.classList.toggle('active',j===i));
}
let dragX=null,dragStart=0;
const tourImage=document.getElementById('tourImage');
tourImage.addEventListener('pointerdown',e=>{dragX=e.clientX;dragStart=parseFloat(tourImage.dataset.pan||'0');tourImage.setPointerCapture(e.pointerId);});
tourImage.addEventListener('pointermove',e=>{if(dragX===null)return;const delta=e.clientX-dragX;const pan=Math.max(-25,Math.min(25,dragStart+delta*.025));tourImage.dataset.pan=pan;tourImage.style.transform='scale(1.12) translateX('+pan+'px)';});
tourImage.addEventListener('pointerup',()=>{dragX=null;});
tourImage.addEventListener('pointercancel',()=>{dragX=null;});

document.getElementById('bookingForm').addEventListener('submit',async e=>{
 e.preventDefault();
 const form=e.currentTarget,status=document.getElementById('bookingStatus');
 const data=Object.fromEntries(new FormData(form).entries());
 if(data.checkout<=data.checkin){status.className='status error';status.textContent='Check-out must be after check-in.';return;}
 status.className='status';status.textContent='Sending your enquiry…';
 try{
  const res=await fetch('book.php',{method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify(data)});
  const result=await res.json();
  if(!res.ok)throw new Error(result.message||'Could not submit your enquiry.');
  status.className='status success';
  status.textContent='Your enquiry has been received. Reference: '+result.reference+'. You can also send the details through WhatsApp.';
  const msg='BLUE HORIZON BOOKING ENQUIRY\nReference: '+result.reference+'\nName: '+data.name+'\nPhone: '+data.phone+'\nCheck-in: '+data.checkin+'\nCheck-out: '+data.checkout+'\nGuests: '+data.guests+'\nAccommodation: '+data.room+'\nSpecial requests: '+(data.message||'None');
  const wa=document.createElement('button');wa.type='button';wa.className='btn gold';wa.style.marginTop='12px';wa.textContent='SEND DETAILS ON WHATSAPP';
  wa.onclick=()=>askWhatsApp(msg);status.appendChild(document.createElement('br'));status.appendChild(wa);
 }catch(err){status.className='status error';status.textContent=err.message+' You can still contact the resort on WhatsApp.';}
});

document.getElementById('sendOtpForm').addEventListener('submit',async e=>{
 e.preventDefault();
 const status=document.getElementById('otpStatus');
 status.className='status';status.textContent='Requesting OTP…';
 try{
  const res=await fetch('send_otp.php',{method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify({phone:document.getElementById('otpPhone').value})});
  const data=await res.json();
  if(!res.ok)throw new Error(data.message||'OTP request failed.');
  document.getElementById('verifyOtpForm').style.display='grid';
  status.className='status success';status.textContent=data.message;
 }catch(err){status.className='status error';status.textContent=err.message;}
});
document.getElementById('verifyOtpForm').addEventListener('submit',async e=>{
 e.preventDefault();
 const status=document.getElementById('otpStatus');
 status.className='status';status.textContent='Verifying code…';
 try{
  const res=await fetch('verify_otp.php',{method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify({phone:document.getElementById('otpPhone').value,otp:document.getElementById('otpCode').value})});
  const data=await res.json();
  if(!res.ok)throw new Error(data.message||'Verification failed.');
  status.className='status success';status.textContent='Phone verified. You are signed in.';
  // Only verified phone details are offered for WhatsApp; OTP is never sent to the owner.
  const waBtn=document.createElement('button');waBtn.type='button';waBtn.className='btn gold';waBtn.style.marginTop='12px';waBtn.textContent='SEND SIGN-IN NOTICE TO OWNER';
  waBtn.onclick=()=>askWhatsApp('GUEST PHONE VERIFIED\nPhone: '+data.phone+'\nTime: '+new Date().toLocaleString());
  status.appendChild(document.createElement('br'));status.appendChild(waBtn);
 }catch(err){status.className='status error';status.textContent=err.message;}
});
</script>
</body>
</html>
