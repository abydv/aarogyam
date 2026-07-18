<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<?php if (!empty($banners)): ?>
<section class="slider" aria-label="Featured banners">
  <div class="slider-track" id="sliderTrack">
    <?php foreach ($banners as $i => $b): ?>
      <div class="slide">
        <?php if (str_ends_with($b['image'], '.svg')): ?>
          <object type="image/svg+xml" data="<?= esc(asset_url($b['image'])) ?>" aria-hidden="true"></object>
        <?php else: ?>
          <img src="<?= esc(asset_url($b['image'])) ?>" alt="<?= esc(tr_field($b,'title')) ?>" loading="<?= $i===0?'eager':'lazy' ?>">
        <?php endif; ?>
        <div class="slide-inner">
          <h2><?= esc(tr_field($b,'title')) ?></h2>
          <p><?= esc(tr_field($b,'subtitle')) ?></p>
          <?php if (!empty($b['cta_link'])): ?>
            <a href="<?= esc($b['cta_link']) ?>" class="btn"><?= esc(tr_field($b,'cta_text') ?: lang('App.hero.cta')) ?></a>
          <?php endif; ?>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
  <?php if (count($banners) > 1): ?>
  <button class="slider-nav prev" aria-label="Previous"><i class="fa-solid fa-chevron-left"></i></button>
  <button class="slider-nav next" aria-label="Next"><i class="fa-solid fa-chevron-right"></i></button>
  <div class="slider-dots">
    <?php foreach ($banners as $i => $b): ?><span data-idx="<?= $i ?>" class="<?= $i===0?'active':'' ?>"></span><?php endforeach; ?>
  </div>
  <?php endif; ?>
</section>
<?php endif; ?>

<section class="hero" style="padding-top:40px">
  <div class="container">
    <div class="hero-ornament">ॐ</div>
    <div class="shloka reveal"><?= esc(setting('hero.shloka', lang('App.shloka'))) ?></div>
    <div class="shloka-mean reveal"><?= esc(setting('hero.shloka_meaning', lang('App.shloka.meaning'))) ?></div>
    <h1 class="reveal"><?= esc(setting_lang('hero.title', lang('App.hero.title'))) ?></h1>
    <p class="lead reveal"><?= esc(setting_lang('hero.subtitle', lang('App.hero.subtitle'))) ?></p>
    <div class="reveal">
      <a href="<?= site_url('book-appointment') ?>" class="btn"><i class="fa-regular fa-calendar-check"></i> <?= esc(lang('App.hero.cta')) ?></a>
      &nbsp;
      <a href="<?= site_url('services') ?>" class="btn btn-forest"><i class="fa-solid fa-leaf"></i> <?= esc(lang('App.nav.services')) ?></a>
    </div>
    <div class="divider mt-4"><span class="line"></span><span class="diamond"></span><span class="om">卐</span><span class="diamond"></span><span class="line"></span></div>
  </div>
</section>

<section class="pad" style="background:linear-gradient(180deg,transparent,rgba(255,255,255,.15))">
  <div class="container">
    <h2 class="section-title reveal"><?= esc(lang('App.section.services')) ?></h2>
    <p class="section-sub reveal"><?= esc(lang('App.section.services.sub')) ?></p>
    <div class="grid g4">
      <?php foreach ($services as $s): ?>
        <a href="<?= site_url('services/'.$s['slug']) ?>" style="border:none;color:inherit" class="reveal">
          <div class="card">
            <span class="card-corner c-tl"></span><span class="card-corner c-tr"></span>
            <span class="card-corner c-bl"></span><span class="card-corner c-br"></span>
            <img src="https://aarogyamnaturopathy.in/wp-content/uploads/2024/07/<?= esc(basename($s['image'])) ?>" alt="<?= esc(tr_field($s,'title')) ?>" loading="lazy">
            <h3><?= esc(tr_field($s,'title')) ?></h3>
            <p class="meta"><?= esc(ucfirst($s['category'])) ?> · <?= (int) $s['duration_min'] ?> min</p>
            <p><?= esc(character_limiter(strip_tags(tr_field($s,'short')), 110)) ?></p>
            <div class="price"><?= money($s['price']) ?></div>
          </div>
        </a>
      <?php endforeach; ?>
    </div>
    <div class="text-center mt-4">
      <a href="<?= site_url('services') ?>" class="btn btn-outline"><?= esc(lang('App.btn.viewAll')) ?></a>
    </div>
  </div>
</section>

<section class="pad">
  <div class="container">
    <div class="about-row">
      <div class="reveal">
        <h2><?= esc(setting_lang('about.title', lang('App.about.title'))) ?></h2>
        <div class="divider" style="margin:12px 0"><span class="line"></span><span class="diamond"></span></div>
        <?= nl2p(setting_lang('about.body', lang('App.about.p1'))) ?>
        <a href="<?= site_url('about') ?>" class="btn btn-outline mt-2"><?= esc(lang('App.btn.readMore')) ?></a>
      </div>
      <div class="reveal">
        <div class="card" style="padding:0">
          <span class="card-corner c-tl"></span><span class="card-corner c-tr"></span>
          <span class="card-corner c-bl"></span><span class="card-corner c-br"></span>
          <img src="https://aarogyamnaturopathy.in/wp-content/uploads/2024/07/shirodhara_orig-1.jpg.webp" style="height:420px" alt="Ayurveda">
        </div>
      </div>
    </div>
  </div>
</section>

<section class="pad" style="background:rgba(255,255,255,.2)">
  <div class="container">
    <h2 class="section-title reveal"><?= esc(lang('App.section.doctors')) ?></h2>
    <div class="divider"><span class="line"></span><span class="diamond"></span><span class="om">卐</span><span class="diamond"></span><span class="line"></span></div>
    <div class="grid g3">
      <?php foreach ($doctors as $d): ?>
        <div class="card doctor-card reveal">
          <span class="card-corner c-tl"></span><span class="card-corner c-tr"></span>
          <span class="card-corner c-bl"></span><span class="card-corner c-br"></span>
          <img src="<?= $d['photo'] ? asset_url($d['photo']) : 'https://ui-avatars.com/api/?background=c47616&color=fff&size=200&name='.urlencode($d['name']) ?>" class="avatar" alt="<?= esc($d['name']) ?>" onerror="this.src='https://ui-avatars.com/api/?background=c47616&color=fff&size=200&name=<?= urlencode($d['name']) ?>'">
          <h3><?= esc($d['name']) ?></h3>
          <div class="title"><?= esc($d['title']) ?></div>
          <div class="exp"><?= (int)$d['experience'] ?>+ Years · <?= esc($d['specialty']) ?></div>
          <p class="mt-2"><?= esc(character_limiter(strip_tags(tr_field($d,'bio')), 160)) ?></p>
          <a href="<?= site_url('doctors/'.$d['slug']) ?>" class="btn btn-sm btn-outline mt-2"><?= esc(lang('App.btn.readMore')) ?></a>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="pad">
  <div class="container">
    <h2 class="section-title reveal"><?= esc(lang('App.section.testimonials')) ?></h2>
    <div class="divider"><span class="line"></span><span class="diamond"></span><span class="line"></span></div>
    <div class="grid g3">
      <?php foreach ($testimonials as $t): ?>
        <div class="quote-card reveal">
          <div class="stars"><?= str_repeat('★', (int)$t['rating']) ?></div>
          <p><?= esc(tr_field($t,'message')) ?></p>
          <div class="who">— <?= esc($t['name']) ?>, <?= esc($t['city']) ?></div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<?php if (setting('social.lightwidget_id') || setting('social.instagram')): ?>
<section class="pad" style="background:rgba(255,255,255,.2)">
  <div class="container">
    <h2 class="section-title reveal"><i class="fa-brands fa-instagram"></i> @<?= esc(setting('social.instagram','aarogyamnaturopathy')) ?></h2>
    <p class="section-sub reveal">Latest from our Instagram — <a href="<?= esc(setting('social.instagram_url','#')) ?>" target="_blank">follow us</a></p>
    <?php if (setting('social.lightwidget_id')): ?>
      <div class="social-feed reveal">
        <iframe src="https://cdn.lightwidget.com/widgets/<?= esc(setting('social.lightwidget_id')) ?>.html" scrolling="no" allowtransparency="true" style="width:100%;border:0;overflow:hidden" height="380"></iframe>
      </div>
    <?php else: ?>
      <p class="text-center italic reveal">
        Configure your <a href="https://lightwidget.com" target="_blank">LightWidget</a> ID in Admin → Settings to auto-display Instagram posts here.
      </p>
    <?php endif; ?>
  </div>
</section>
<?php endif; ?>

<section class="pad" style="background:rgba(255,255,255,.2)">
  <div class="container">
    <h2 class="section-title reveal"><?= esc(lang('App.section.blog')) ?></h2>
    <div class="divider"><span class="line"></span><span class="diamond"></span><span class="line"></span></div>
    <div class="grid g3">
      <?php foreach ($blogs as $b): ?>
        <a href="<?= site_url('blog/'.$b['slug']) ?>" style="border:none;color:inherit" class="reveal">
          <div class="card">
            <span class="card-corner c-tl"></span><span class="card-corner c-tr"></span>
            <span class="card-corner c-bl"></span><span class="card-corner c-br"></span>
            <div style="height:180px;background:linear-gradient(135deg,#c47616,#7a4a1e);color:#fff;display:grid;place-items:center;margin-bottom:14px"><i class="fa-solid fa-scroll" style="font-size:3rem;opacity:.7"></i></div>
            <h3><?= esc(tr_field($b,'title')) ?></h3>
            <p class="meta">By <?= esc($b['author']) ?> · <?= date('d M Y', strtotime($b['created_at'])) ?></p>
            <p><?= esc(character_limiter(strip_tags(tr_field($b,'excerpt')), 140)) ?></p>
          </div>
        </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
(function(){
  const track = document.getElementById('sliderTrack');
  if (!track) return;
  const slides = track.children;
  const dots = document.querySelectorAll('.slider-dots span');
  let i = 0, n = slides.length, timer;
  function go(x){ i = (x+n)%n; track.style.transform = 'translateX(-'+(i*100)+'%)'; dots.forEach((d,k)=>d.classList.toggle('active', k===i)); }
  document.querySelector('.slider-nav.prev')?.addEventListener('click', ()=>{ clearInterval(timer); go(i-1); autoplay(); });
  document.querySelector('.slider-nav.next')?.addEventListener('click', ()=>{ clearInterval(timer); go(i+1); autoplay(); });
  dots.forEach(d=>d.addEventListener('click', ()=>{ clearInterval(timer); go(+d.dataset.idx); autoplay(); }));
  function autoplay(){ if (n<2) return; timer = setInterval(()=>go(i+1), 5500); }
  autoplay();
})();
</script>
<?= $this->endSection() ?>
