<?php
/**
 * Contact page. Frontend-only estimate form (no backend) + business details.
 */
require_once __DIR__ . '/includes/config.php';
$services = require __DIR__ . '/data/services.php';

$page_title = 'Contact ' . BUSINESS['short'] . ' | Free Estimate · Asheville, NC';
$page_desc  = 'Request a free exterior cleaning estimate in Asheville, NC. Call ' . BUSINESS['phone'] . ' or send a message — no upsell, no pressure.';
$active     = '/contact.php';
require __DIR__ . '/includes/header.php';
?>

<section>
  <div class="wrap grid grid-2" style="align-items:start;gap:44px">
    <div>
      <p class="eyebrow">Get in touch</p>
      <h1>Request a free estimate</h1>
      <p class="lead" style="color:var(--ink)">Quickest answer is a phone call — Mike usually picks up. Prefer to write it out? Send the form and we'll get right back to you.</p>
      <p>
        <strong>Phone:</strong> <a href="<?= e(tel_link()) ?>"><?= e(BUSINESS['phone']) ?></a><br>
        <strong>Email:</strong> <a href="mailto:<?= e(BUSINESS['email']) ?>"><?= e(BUSINESS['email']) ?></a><br>
        <strong>Hours:</strong> <?= e(BUSINESS['hours']) ?><br>
        <strong>Serving:</strong> <?= e(implode(', ', BUSINESS['areas'])) ?> (<?= e(BUSINESS['radius']) ?>)<br>
        <strong>Payments:</strong> <?= e(BUSINESS['payments']) ?>
      </p>
    </div>

    <div class="card"><div class="body">
      <form id="estimateForm" novalidate>
        <p><label for="name"><strong>Name</strong></label><br>
           <input id="name" name="name" type="text" required style="width:100%;padding:11px;border:1px solid var(--line);border-radius:8px"></p>
        <p><label for="phone"><strong>Phone</strong></label><br>
           <input id="phone" name="phone" type="tel" required style="width:100%;padding:11px;border:1px solid var(--line);border-radius:8px"></p>
        <p><label for="service"><strong>What needs cleaning?</strong></label><br>
           <select id="service" name="service" required style="width:100%;padding:11px;border:1px solid var(--line);border-radius:8px">
             <option value="">Choose a service…</option>
             <?php foreach ($services as $svc): ?>
               <option><?= e($svc['name']) ?></option>
             <?php endforeach; ?>
             <option>Not sure — help me figure it out</option>
           </select></p>
        <p><label for="details"><strong>Details</strong> <span class="muted">(optional)</span></label><br>
           <textarea id="details" name="details" rows="3" style="width:100%;padding:11px;border:1px solid var(--line);border-radius:8px"></textarea></p>
        <button class="btn btn-primary" type="submit" style="width:100%">Request my free estimate</button>
      </form>
      <div id="formSuccess" role="status" aria-live="polite" style="display:none;text-align:center;padding:18px">
        <div style="font-size:2rem">✅</div>
        <h3>Thanks — request received!</h3>
        <p class="muted">Mike will call you back shortly. Need it sooner? Call <a href="<?= e(tel_link()) ?>"><?= e(BUSINESS['phone']) ?></a>.</p>
      </div>
    </div></div>
  </div>
</section>

<script>
  // Frontend-only: validate required fields and show a success state. No backend.
  (function () {
    var form = document.getElementById('estimateForm');
    var ok = document.getElementById('formSuccess');
    form.addEventListener('submit', function (e) {
      e.preventDefault();
      var valid = true;
      form.querySelectorAll('[required]').forEach(function (el) {
        var bad = el.value.trim() === '';
        el.style.borderColor = bad ? '#c0392b' : '';
        if (bad) valid = false;
      });
      if (!valid) return;
      form.style.display = 'none';
      ok.style.display = 'block';
    });
  })();
</script>

<?php require __DIR__ . '/includes/footer.php'; ?>
