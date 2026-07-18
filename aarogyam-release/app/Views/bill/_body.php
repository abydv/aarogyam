<?php
/**
 * Reusable invoice/bill body — used by both patient view and print
 * Requires: $bill (array), $items (array)
 */
$sym = setting('site.currency_symbol','₹');
$m = fn($x) => $sym . ' ' . number_format((float)$x, 2);
?>
<div class="invoice">
  <div class="invoice-head">
    <div class="co">
      <?= esc(setting('invoice.company_name', setting('site.name','Kesav Aarogyam'))) ?>
      <small><?= nl2br(esc(setting('invoice.company_address'))) ?><br>
      <?= esc(setting('invoice.company_phone')) ?> · <?= esc(setting('invoice.company_email')) ?><br>
      <?php if (setting('invoice.company_gstin')): ?>GSTIN: <?= esc(setting('invoice.company_gstin')) ?><?php endif; ?>
      </small>
    </div>
    <div class="invoice-meta">
      <div class="invoice-title">Invoice</div>
      <div style="font-family:monospace;color:var(--saffron-dark);font-size:1.1rem;margin-top:6px"><?= esc($bill['invoice_number']) ?></div>
      <div style="font-size:.9rem;color:var(--sepia);margin-top:4px">Date: <?= esc($bill['issued_date']) ?></div>
      <div class="mt-2">
        <?php if ($bill['status']==='paid'): ?>
          <span class="stamp paid">PAID</span>
        <?php elseif ($bill['status']==='cancelled'): ?>
          <span class="stamp unpaid">CANCELLED</span>
        <?php else: ?>
          <span class="stamp unpaid">UNPAID</span>
        <?php endif; ?>
      </div>
    </div>
  </div>

  <div class="invoice-parties">
    <div>
      <h4>Bill To</h4>
      <div><strong><?= esc($bill['bill_to_name']) ?></strong></div>
      <?php if ($bill['bill_to_email']): ?><div><?= esc($bill['bill_to_email']) ?></div><?php endif; ?>
      <?php if ($bill['bill_to_phone']): ?><div><?= esc($bill['bill_to_phone']) ?></div><?php endif; ?>
      <?php if ($bill['bill_to_address']): ?><div><?= nl2br(esc($bill['bill_to_address'])) ?></div><?php endif; ?>
      <?php if ($bill['bill_to_gstin']): ?><div>GSTIN: <?= esc($bill['bill_to_gstin']) ?></div><?php endif; ?>
    </div>
    <div style="text-align:right">
      <h4>Booking Reference</h4>
      <div>Appointment #<?= (int)$bill['appointment_id'] ?></div>
      <?php if ($bill['payment_method']): ?><div>Paid via: <strong><?= esc(strtoupper($bill['payment_method'])) ?></strong></div><?php endif; ?>
      <?php if ($bill['payment_ref']): ?><div style="font-size:.8rem;color:var(--sepia)">Ref: <?= esc($bill['payment_ref']) ?></div><?php endif; ?>
    </div>
  </div>

  <table class="invoice-items">
    <thead><tr><th>#</th><th>Description</th><th class="num">Qty</th><th class="num">Rate</th><th class="num">Amount</th></tr></thead>
    <tbody>
      <?php foreach ($items as $i => $it): ?>
        <tr>
          <td><?= $i+1 ?></td>
          <td><?= esc($it['name']) ?></td>
          <td class="num"><?= (int)($it['qty'] ?? 1) ?></td>
          <td class="num"><?= $m($it['price'] ?? 0) ?></td>
          <td class="num"><?= $m($it['amount'] ?? 0) ?></td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>

  <div class="invoice-summary">
    <div class="r"><span>Subtotal</span><span><?= $m($bill['subtotal']) ?></span></div>
    <?php if ($bill['discount'] > 0): ?>
      <div class="r" style="color:var(--forest-dark)"><span>Discount<?= $bill['coupon_code']?' ('.esc($bill['coupon_code']).')':'' ?></span><span>- <?= $m($bill['discount']) ?></span></div>
    <?php endif; ?>
    <?php if ($bill['tax_percent'] > 0): ?>
      <div class="r"><span>GST (<?= $bill['tax_percent'] ?>%)</span><span><?= $m($bill['tax_amount']) ?></span></div>
    <?php endif; ?>
    <div class="r total"><span>Total</span><span><?= $m($bill['total']) ?></span></div>
  </div>

  <?php if ($bill['notes']): ?>
    <div style="margin-top:20px;padding:12px;background:rgba(255,255,255,.4);border-left:3px solid var(--gold)">
      <strong>Notes:</strong> <?= nl2br(esc($bill['notes'])) ?>
    </div>
  <?php endif; ?>

  <?php if ($bill['terms']): ?>
    <div class="invoice-terms">
      <strong>Terms &amp; Conditions:</strong><br>
      <?= nl2br(esc($bill['terms'])) ?>
    </div>
  <?php endif; ?>

  <div class="print-only" style="margin-top:30px;text-align:center;font-size:.85rem;color:#666">
    This is a computer-generated invoice. No signature required.
  </div>
</div>
