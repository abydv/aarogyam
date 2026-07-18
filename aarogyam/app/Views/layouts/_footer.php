<footer class="site-footer">
  <div class="container">
    <div class="footer-grid">
      <div>
        <h4><?= esc(lang('App.siteName')) ?></h4>
        <p style="color:#c7b07d"><?= esc(lang('App.siteTagline')) ?><br><em><?= esc(lang('App.footer.tag')) ?></em></p>
        <p style="font-family:'Tiro Devanagari Sanskrit',serif;color:var(--gold-light)">॥ सर्वे भवन्तु सुखिनः ॥</p>
      </div>
      <div>
        <h4><?= esc(lang('App.footer.quickLinks')) ?></h4>
        <p><a href="<?= site_url('about') ?>"><?= esc(lang('App.nav.about')) ?></a></p>
        <p><a href="<?= site_url('services') ?>"><?= esc(lang('App.nav.services')) ?></a></p>
        <p><a href="<?= site_url('doctors') ?>"><?= esc(lang('App.nav.doctors')) ?></a></p>
        <p><a href="<?= site_url('blog') ?>"><?= esc(lang('App.nav.blog')) ?></a></p>
        <p><a href="<?= site_url('book-appointment') ?>"><?= esc(lang('App.nav.book')) ?></a></p>
      </div>
      <div>
        <h4><?= esc(lang('App.footer.contact')) ?></h4>
        <p><i class="fa-solid fa-location-dot"></i> <?= esc(env('contact.address','Haridwar, India')) ?></p>
        <p><i class="fa-solid fa-phone"></i> <?= esc(env('contact.phone','+91-9876543210')) ?></p>
        <p><i class="fa-solid fa-envelope"></i> <?= esc(env('contact.email','info@aarogyamnaturopathy.in')) ?></p>
        <p><i class="fa-brands fa-whatsapp"></i> <?= esc(env('contact.whatsapp','+91-9876543210')) ?></p>
      </div>
      <div>
        <h4><?= esc(lang('App.footer.newsletter')) ?></h4>
        <p style="color:#c7b07d">Subscribe for wellness wisdom and seasonal offers.</p>
        <form onsubmit="event.preventDefault(); this.querySelector('button').innerText='Subscribed ✓'">
          <input type="email" required placeholder="Your email" class="form-control" style="background:#3a2415;color:#f6ecd4;border-color:var(--gold);margin-bottom:8px">
          <button class="btn btn-block"><?= esc(lang('App.footer.subscribe')) ?></button>
        </form>
      </div>
    </div>
    <div class="footer-bot">
      &copy; <?= date('Y') ?> <?= esc(lang('App.siteName')) ?>. <?= esc(lang('App.footer.rights')) ?>
      &nbsp;·&nbsp; Crafted with <i class="fa-solid fa-heart" style="color:#c47616"></i> in the tradition of Ayurveda.
    </div>
  </div>
</footer>
