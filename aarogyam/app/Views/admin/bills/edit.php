<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<section class="page-banner"><div class="container"><h1>Edit Invoice <?= esc($bill['invoice_number']) ?></h1>
  <div class="divider"><span class="line"></span><span class="diamond"></span><span class="line"></span></div>
</div></section>
<section><div class="container app-wrap">
  <?= $this->include('admin/_sidebar') ?>
  <form method="post" action="<?= site_url('admin/bills/edit/'.$bill['id']) ?>" class="form-card" style="max-width:900px">

    <h3>Bill To</h3>
    <div class="form-row">
      <div class="form-group"><label>Name</label><input name="bill_to_name" class="form-control" value="<?= esc($bill['bill_to_name']) ?>" required></div>
      <div class="form-group"><label>Phone</label><input name="bill_to_phone" class="form-control" value="<?= esc($bill['bill_to_phone']) ?>"></div>
    </div>
    <div class="form-row">
      <div class="form-group"><label>Email</label><input name="bill_to_email" type="email" class="form-control" value="<?= esc($bill['bill_to_email']) ?>"></div>
      <div class="form-group"><label>GSTIN (optional)</label><input name="bill_to_gstin" class="form-control" value="<?= esc($bill['bill_to_gstin']) ?>"></div>
    </div>
    <div class="form-group"><label>Address</label><textarea name="bill_to_address" class="form-control"><?= esc($bill['bill_to_address']) ?></textarea></div>

    <h3 class="mt-3">Line Items</h3>
    <table class="classic" id="itemsTable">
      <thead><tr><th style="width:50%">Description</th><th>Qty</th><th>Price</th><th></th></tr></thead>
      <tbody>
        <?php foreach ($items as $i => $it): ?>
        <tr>
          <td><input name="item_name[]" class="form-control" value="<?= esc($it['name']) ?>" required></td>
          <td><input name="item_qty[]" type="number" min="1" step="1" class="form-control" value="<?= (int)($it['qty'] ?? 1) ?>"></td>
          <td><input name="item_price[]" type="number" step="0.01" class="form-control" value="<?= esc($it['price'] ?? 0) ?>"></td>
          <td><button type="button" class="btn btn-sm btn-danger" onclick="this.closest('tr').remove()">×</button></td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
    <button type="button" class="btn btn-sm btn-outline mt-2" onclick="addRow()">+ Add Line</button>

    <h3 class="mt-3">Totals</h3>
    <div class="form-row">
      <div class="form-group"><label>Discount (₹)</label><input name="discount" type="number" step="0.01" class="form-control" value="<?= esc($bill['discount']) ?>"></div>
      <div class="form-group"><label>Tax / GST %</label><input name="tax_percent" type="number" step="0.01" class="form-control" value="<?= esc($bill['tax_percent']) ?>"></div>
    </div>

    <div class="form-group"><label>Notes (shown on bill)</label><textarea name="notes" class="form-control"><?= esc($bill['notes']) ?></textarea></div>
    <div class="form-group"><label>Terms &amp; Conditions</label><textarea name="terms" class="form-control" rows="4"><?= esc($bill['terms']) ?></textarea></div>

    <button class="btn btn-block">Save Invoice</button>
  </form>
</div></section>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
function addRow(){
  const tb = document.querySelector('#itemsTable tbody');
  const tr = document.createElement('tr');
  tr.innerHTML = '<td><input name="item_name[]" class="form-control" required></td>'+
    '<td><input name="item_qty[]" type="number" min="1" step="1" value="1" class="form-control"></td>'+
    '<td><input name="item_price[]" type="number" step="0.01" value="0" class="form-control"></td>'+
    '<td><button type="button" class="btn btn-sm btn-danger" onclick="this.closest(\'tr\').remove()">×</button></td>';
  tb.appendChild(tr);
}
</script>
<?= $this->endSection() ?>
