<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<section class="page-banner"><div class="container"><h1>Blog Posts</h1>
  <div class="divider"><span class="line"></span><span class="diamond"></span><span class="line"></span></div>
</div></section>
<section><div class="container app-wrap">
  <?= $this->include('admin/_sidebar') ?>
  <div>
    <div class="mb-3" style="text-align:right"><a href="<?= site_url('admin/blogs/new') ?>" class="btn btn-sm">+ New Post</a></div>
    <table class="classic">
      <thead><tr><th>#</th><th>Title</th><th>Author</th><th>Published</th><th>Created</th><th></th></tr></thead>
      <tbody>
      <?php foreach($items as $b): ?>
        <tr>
          <td><?= $b['id'] ?></td><td><?= esc($b['title_en']) ?></td><td><?= esc($b['author']) ?></td>
          <td><?= $b['published']?'Yes':'No' ?></td><td><?= esc($b['created_at']) ?></td>
          <td>
            <a href="<?= site_url('admin/blogs/edit/'.$b['id']) ?>" class="btn btn-sm btn-outline">Edit</a>
            <a href="<?= site_url('admin/blogs/delete/'.$b['id']) ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete?')">Del</a>
          </td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div></section>
<?= $this->endSection() ?>
