<aside class="side-menu">
  <a href="<?= site_url('admin') ?>" class="<?= (trim(uri_string(),'/')==='admin') ? 'active' : '' ?>"><i class="fa-solid fa-gauge"></i> Dashboard</a>
  <a href="<?= site_url('admin/appointments') ?>" class="<?= str_contains(current_url(false),'/admin/appointments') ? 'active':'' ?>"><i class="fa-regular fa-calendar"></i> Appointments</a>
  <a href="<?= site_url('admin/services') ?>" class="<?= str_contains(current_url(false),'/admin/services') ? 'active':'' ?>"><i class="fa-solid fa-leaf"></i> Services</a>
  <a href="<?= site_url('admin/doctors') ?>" class="<?= str_contains(current_url(false),'/admin/doctors') ? 'active':'' ?>"><i class="fa-solid fa-user-doctor"></i> Doctors</a>
  <a href="<?= site_url('admin/blogs') ?>" class="<?= str_contains(current_url(false),'/admin/blogs') ? 'active':'' ?>"><i class="fa-solid fa-scroll"></i> Blogs</a>
  <a href="<?= site_url('admin/testimonials') ?>" class="<?= str_contains(current_url(false),'/admin/testimonials') ? 'active':'' ?>"><i class="fa-solid fa-quote-left"></i> Testimonials</a>
  <a href="<?= site_url('admin/contacts') ?>" class="<?= str_contains(current_url(false),'/admin/contacts') ? 'active':'' ?>"><i class="fa-regular fa-envelope"></i> Contact Messages</a>
  <a href="<?= site_url('admin/users') ?>" class="<?= str_contains(current_url(false),'/admin/users') ? 'active':'' ?>"><i class="fa-solid fa-users"></i> Users</a>
  <a href="<?= site_url('/') ?>"><i class="fa-solid fa-globe"></i> View Site</a>
  <a href="<?= site_url('auth/logout') ?>"><i class="fa-solid fa-right-from-bracket"></i> Sign Out</a>
</aside>
