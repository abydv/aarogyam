<?php $role = session()->get('role'); ?>
<aside class="side-menu">
  <?php if ($role === 'admin'): ?>
    <a href="<?= site_url('admin') ?>" class="<?= (trim(uri_string(),'/')==='admin') ? 'active' : '' ?>"><i class="fa-solid fa-gauge"></i> Dashboard</a>
  <?php endif; ?>

  <?php if (in_array($role,['admin','receptionist'],true)): ?>
    <a href="<?= site_url('admin/appointments') ?>" class="<?= str_contains(current_url(false),'/admin/appointments') ? 'active':'' ?>"><i class="fa-regular fa-calendar"></i> Appointments</a>
    <a href="<?= site_url('admin/bills') ?>" class="<?= str_contains(current_url(false),'/admin/bills') ? 'active':'' ?>"><i class="fa-solid fa-file-invoice"></i> Bills / Invoices</a>
    <a href="<?= site_url('admin/payments') ?>" class="<?= str_contains(current_url(false),'/admin/payments') ? 'active':'' ?>"><i class="fa-solid fa-money-bill-wave"></i> Payments</a>
    <a href="<?= site_url('admin/hours') ?>" class="<?= str_contains(current_url(false),'/admin/hours') ? 'active':'' ?>"><i class="fa-regular fa-clock"></i> Hours &amp; Holidays</a>
    <a href="<?= site_url('admin/contacts') ?>" class="<?= str_contains(current_url(false),'/admin/contacts') ? 'active':'' ?>"><i class="fa-regular fa-envelope"></i> Messages</a>
  <?php endif; ?>

  <?php if (in_array($role,['admin','editor'],true)): ?>
    <a href="<?= site_url('admin/blogs') ?>" class="<?= str_contains(current_url(false),'/admin/blogs') ? 'active':'' ?>"><i class="fa-solid fa-scroll"></i> Blogs</a>
  <?php endif; ?>

  <?php if ($role === 'admin'): ?>
    <a href="<?= site_url('admin/services') ?>" class="<?= str_contains(current_url(false),'/admin/services') ? 'active':'' ?>"><i class="fa-solid fa-leaf"></i> Services</a>
    <a href="<?= site_url('admin/doctors') ?>" class="<?= str_contains(current_url(false),'/admin/doctors') ? 'active':'' ?>"><i class="fa-solid fa-user-doctor"></i> Doctors</a>
    <a href="<?= site_url('admin/banners') ?>" class="<?= str_contains(current_url(false),'/admin/banners') ? 'active':'' ?>"><i class="fa-solid fa-image"></i> Banners</a>
    <a href="<?= site_url('admin/coupons') ?>" class="<?= str_contains(current_url(false),'/admin/coupons') ? 'active':'' ?>"><i class="fa-solid fa-tag"></i> Coupons</a>
    <a href="<?= site_url('admin/testimonials') ?>" class="<?= str_contains(current_url(false),'/admin/testimonials') ? 'active':'' ?>"><i class="fa-solid fa-quote-left"></i> Testimonials</a>
    <a href="<?= site_url('admin/reports') ?>" class="<?= str_contains(current_url(false),'/admin/reports') ? 'active':'' ?>"><i class="fa-solid fa-chart-line"></i> Reports</a>
    <a href="<?= site_url('admin/users') ?>" class="<?= str_contains(current_url(false),'/admin/users') ? 'active':'' ?>"><i class="fa-solid fa-users"></i> Users</a>
    <a href="<?= site_url('admin/staff') ?>" class="<?= str_contains(current_url(false),'/admin/staff') ? 'active':'' ?>"><i class="fa-solid fa-user-shield"></i> Staff &amp; Roles</a>
    <a href="<?= site_url('admin/settings') ?>" class="<?= str_contains(current_url(false),'/admin/settings') ? 'active':'' ?>"><i class="fa-solid fa-sliders"></i> Site Settings</a>
  <?php endif; ?>

  <a href="<?= site_url('/') ?>"><i class="fa-solid fa-globe"></i> View Site</a>
  <a href="<?= site_url('auth/logout') ?>"><i class="fa-solid fa-right-from-bracket"></i> Sign Out</a>
</aside>
