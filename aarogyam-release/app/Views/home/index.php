<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<section class="hero">
  <div class="container">
    <div class="hero-ornament">ॐ</div>
    <div class="shloka reveal"><?= esc(lang('App.shloka')) ?></div>
    <div class="shloka-mean reveal"><?= esc(lang('App.shloka.meaning')) ?></div>
    <h1 class="reveal"><?= esc(lang('App.hero.title')) ?></h1>
    <p class="lead reveal"><?= esc(lang('App.hero.subtitle')) ?></p>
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
            <img src="https://aarogyamnaturopathy.in/wp-content/uploads/2024/07/<?= esc(basename($s['image'])) ?>" alt="<?= esc(tr_field($s,'title')) ?>" onerror="this.src='<?= asset('img/placeholder.jpg') ?>'">
            <h3><?= esc(tr_field($s,'title')) ?></h3>
            <p class="meta"><?= esc(ucfirst($s['category'])) ?> · <?= (int) $s['duration_min'] ?> min</p>
            <p><?= esc(character_limiter(strip_tags(tr_field($s,'short')), 110)) ?></p>
            <div class="price">₹ <?= number_format((float)$s['price'], 0) ?></div>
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
        <h2><?= esc(lang('App.about.title')) ?></h2>
        <div class="divider" style="margin:12px 0"><span class="line"></span><span class="diamond"></span></div>
        <p><?= esc(lang('App.about.p1')) ?></p>
        <p><?= esc(lang('App.about.p2')) ?></p>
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
          <img src="https://ui-avatars.com/api/?background=c47616&color=fff&size=200&name=<?= urlencode($d['name']) ?>" class="avatar" alt="<?= esc($d['name']) ?>">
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
