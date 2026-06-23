<?php
/**
 * Closes <main> + site footer + </body>. Footer lives here only.
 */
$agg = reviews()['aggregate'];
?>
</main>
<footer class="site">
  <div class="wrap">
    <div class="cols">
      <div style="max-width:34ch">
        <strong style="color:#fff;font-size:1.05rem"><?= e(BUSINESS['name']) ?></strong>
        <p style="margin-top:6px"><?= e(BUSINESS['tagline']) ?></p>
        <p class="muted" style="color:#8aa6b6">Insured · <?= e($agg['rating']) ?>★ from <?= e($agg['count']) ?> reviews · <?= e(BUSINESS['years']) ?> years · Free estimates</p>
      </div>
      <div>
        <strong style="color:#fff">Services</strong>
        <p style="margin-top:6px">
          <?php foreach (services() as $slug => $svc): ?>
            <a href="<?= e(url_service($slug)) ?>"><?= e($svc['name']) ?></a><br>
          <?php endforeach; ?>
        </p>
      </div>
      <div>
        <strong style="color:#fff">Areas served</strong>
        <p style="margin-top:6px">
          <?php foreach (areas() as $slug => $a): ?>
            <a href="<?= e(url_service_area('house-soft-washing', $slug)) ?>"><?= e($a['name']) ?></a><br>
          <?php endforeach; ?>
        </p>
      </div>
      <div>
        <strong style="color:#fff">Contact</strong>
        <p style="margin-top:6px">
          <a href="<?= e(tel_link()) ?>"><?= e(BUSINESS['phone']) ?></a><br>
          <a href="mailto:<?= e(BUSINESS['email']) ?>"><?= e(BUSINESS['email']) ?></a><br>
          <?= e(BUSINESS['hours']) ?>
        </p>
      </div>
    </div>
    <div class="credit">
      © <?= date('Y') ?> <?= e(BUSINESS['name']) ?> · <?= e(BUSINESS['radius']) ?> · <?= e(BUSINESS['counties']) ?>
      &nbsp;·&nbsp; Site built by <strong>Tech Dad Media</strong>
    </div>
  </div>
</footer>
</body>
</html>
