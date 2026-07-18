<aside class="side-menu">
  <a href="<?= site_url('dashboard') ?>" class="<?= active_if('/dashboard')==='active' && !str_contains(current_url(false),'/appointments') && !str_contains(current_url(false),'/history') && !str_contains(current_url(false),'/profile') ? 'active' : '' ?>"><i class="fa-solid fa-house"></i> <?= esc(lang('App.dashboard.title')) ?></a>
  <a href="<?= site_url('dashboard/appointments') ?>" class="<?= str_contains(current_url(false),'/dashboard/appointments') ? 'active' : '' ?>"><i class="fa-regular fa-calendar"></i> <?= esc(lang('App.dashboard.upcoming')) ?></a>
  <a href="<?= site_url('dashboard/history') ?>" class="<?= str_contains(current_url(false),'/history') ? 'active' : '' ?>"><i class="fa-solid fa-scroll"></i> <?= esc(lang('App.dashboard.history')) ?></a>
  <a href="<?= site_url('dashboard/bills') ?>" class="<?= str_contains(current_url(false),'/dashboard/bills') ? 'active' : '' ?>"><i class="fa-solid fa-file-invoice"></i> Invoices</a>
  <a href="<?= site_url('dashboard/profile') ?>" class="<?= str_contains(current_url(false),'/profile') ? 'active' : '' ?>"><i class="fa-solid fa-user"></i> <?= esc(lang('App.dashboard.profile')) ?></a>
  <a href="<?= site_url('book-appointment') ?>"><i class="fa-solid fa-plus"></i> New Booking</a>
  <a href="<?= site_url('auth/logout') ?>"><i class="fa-solid fa-right-from-bracket"></i> <?= esc(lang('App.nav.logout')) ?></a>
</aside>
