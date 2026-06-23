<?php
/**
 * Shared footer — closes <main> and the page. The footer lives here only.
 */
?>
</main>
<footer class="site">
  <div class="wrap">
    <div class="cols">
      <div style="max-width:34ch">
        <strong style="color:#fff;font-size:1.05rem"><?= e(BUSINESS['name']) ?></strong>
        <p style="margin-top:6px"><?= e(BUSINESS['tagline']) ?></p>
        <p class="muted" style="color:#8aa6b6">Insured · <?= e(BUSINESS['rating']) ?>★ from <?= e(BUSINESS['reviews']) ?> reviews · <?= e(BUSINESS['years']) ?> years · Free estimates</p>
      </div>
      <div>
        <strong style="color:#fff">Contact</strong>
        <p style="margin-top:6px">
          <a href="<?= e(tel_link()) ?>"><?= e(BUSINESS['phone']) ?></a><br>
          <a href="mailto:<?= e(BUSINESS['email']) ?>"><?= e(BUSINESS['email']) ?></a><br>
          <?= e(BUSINESS['hours']) ?><br>
          Payments: <?= e(BUSINESS['payments']) ?>
        </p>
      </div>
      <div>
        <strong style="color:#fff">Service area</strong>
        <p style="margin-top:6px"><?= e(implode(' · ', BUSINESS['areas'])) ?><br><?= e(BUSINESS['radius']) ?></p>
      </div>
    </div>
    <div class="credit">
      © <?= date('Y') ?> <?= e(BUSINESS['name']) ?> · Insured · Free estimates &nbsp;·&nbsp;
      Demo site built by <strong>Tech Dad Media</strong>
    </div>
  </div>
</footer>
</body>
</html>
