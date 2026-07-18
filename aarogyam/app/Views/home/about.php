<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<section class="page-banner">
  <div class="container">
    <h1><?= esc(lang('App.about.title')) ?></h1>
    <div class="divider"><span class="line"></span><span class="diamond"></span><span class="line"></span></div>
    <p class="crumbs"><a href="<?= site_url('/') ?>"><?= esc(lang('App.nav.home')) ?></a> · <?= esc(lang('App.nav.about')) ?></p>
  </div>
</section>
<section class="pad">
  <div class="narrow prose">
    <p style="font-family:'Tiro Devanagari Sanskrit',serif;font-size:1.4rem;text-align:center;color:var(--sepia)"><?= esc(lang('App.shloka')) ?></p>
    <p class="italic text-center"><?= esc(lang('App.shloka.meaning')) ?></p>
    <div class="divider"><span class="line"></span><span class="diamond"></span><span class="line"></span></div>
    <p><?= esc(lang('App.about.p1')) ?></p>
    <p><?= esc(lang('App.about.p2')) ?></p>
    <h3>Our Philosophy</h3>
    <p>At Kesav Aarogyam, we believe healing is not a transaction but a sacred dialogue between the healer, the patient, and nature. Every therapy is preceded by a Prakriti (constitutional) analysis and adjusted to the season, the doshas, and the individual's unique life circumstances.</p>
    <h3>What Makes Us Different</h3>
    <ul>
      <li>Classical Panchkarma sequences, unchanged since the Charaka Samhita.</li>
      <li>Freshly hand-prepared medicated oils and herbal decoctions.</li>
      <li>One-on-one Vaidya consultations — never a rushed clinic visit.</li>
      <li>Integrated yoga, pranayama, and satvic diet guidance.</li>
    </ul>
    <div class="text-center mt-4">
      <a href="<?= site_url('book-appointment') ?>" class="btn"><?= esc(lang('App.hero.cta')) ?></a>
    </div>
  </div>
</section>
<?= $this->endSection() ?>
