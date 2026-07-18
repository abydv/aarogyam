<footer class="site-footer">
  <div class="container">
    <div class="footer-grid">
      <div>
        <h4><?= esc(setting('site.name', lang('App.siteName'))) ?></h4>
        <p style="color:#c7b07d"><?= esc(setting('site.tagline', lang('App.siteTagline'))) ?><br><em><?= esc(setting_lang('footer.tagline', lang('App.footer.tag'))) ?></em></p>
        <p style="font-family:'Tiro Devanagari Sanskrit',serif;color:var(--gold-light)">॥ सर्वे भवन्तु सुखिनः ॥</p>
        <p style="margin-top:16px">
          <?php if (setting('social.facebook')): ?><a href="<?= esc(setting('social.facebook')) ?>" target="_blank" style="font-size:1.4rem;margin-right:10px"><i class="fa-brands fa-facebook"></i></a><?php endif; ?>
          <?php if (setting('social.instagram_url')): ?><a href="<?= esc(setting('social.instagram_url')) ?>" target="_blank" style="font-size:1.4rem;margin-right:10px"><i class="fa-brands fa-instagram"></i></a><?php endif; ?>
          <?php if (setting('social.youtube')): ?><a href="<?= esc(setting('social.youtube')) ?>" target="_blank" style="font-size:1.4rem;margin-right:10px"><i class="fa-brands fa-youtube"></i></a><?php endif; ?>
          <?php if (setting('social.twitter')): ?><a href="<?= esc(setting('social.twitter')) ?>" target="_blank" style="font-size:1.4rem"><i class="fa-brands fa-x-twitter"></i></a><?php endif; ?>
        </p>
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
        <p><i class="fa-solid fa-location-dot"></i> <?= esc(setting('contact.address')) ?></p>
        <p><i class="fa-solid fa-phone"></i> <?= esc(setting('contact.phone')) ?></p>
        <p><i class="fa-solid fa-envelope"></i> <?= esc(setting('contact.email')) ?></p>
        <p><i class="fa-brands fa-whatsapp"></i> <?= esc(setting('contact.whatsapp')) ?></p>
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
      &copy; <?= date('Y') ?> <?= esc(setting('footer.copyright', setting('site.name').'. All rights reserved.')) ?>
      &nbsp;·&nbsp; Crafted in the tradition of Ayurveda.
    </div>
  </div>
</footer>
