<?php
declare(strict_types=1);
require __DIR__ . '/inc/bootstrap.php';
require __DIR__ . '/inc/layout.php';

page_start('Contact us', 'Contact WidePrep — email ' . BUSINESS['email'] . ', call or WhatsApp us.');
?>
<section class="page-head contact-head"><div class="wrap"><span class="eyebrow">Contact</span><h1>Get in touch</h1>
  <p class="lead">Questions about a course or a payment? Call, WhatsApp or email us and we’ll reply within one working day.</p></div></section>
<section class="contact-body">
  <div class="wrap">
    <div class="contact-grid">
<?php if (BUSINESS['whatsapp'] !== ''): ?>
      <div class="card contact-tile">
        <span class="contact-icon"><img src="/assets/icons/phone.svg" alt="" width="26" height="26"></span>
        <h3>Call or WhatsApp</h3>
        <p><a href="tel:+<?= e(BUSINESS['whatsapp']) ?>">+91 <?= e(substr(BUSINESS['whatsapp'], 2, 5) . ' ' . substr(BUSINESS['whatsapp'], 7)) ?></a></p>
        <a class="btn btn-small" href="https://wa.me/<?= e(BUSINESS['whatsapp']) ?>" target="_blank" rel="noopener"><span class="long">Chat on WhatsApp</span><span class="short">Chat</span></a>
      </div>
<?php endif; ?>
      <div class="card contact-tile">
        <span class="contact-icon"><img src="/assets/icons/mail.svg" alt="" width="26" height="26"></span>
        <h3>Email</h3>
        <p><a href="mailto:<?= e(BUSINESS['email']) ?>"><?= e(BUSINESS['email']) ?></a></p>
        <a class="btn btn-small btn-ghost" href="mailto:<?= e(BUSINESS['email']) ?>"><span class="long">Send an email</span><span class="short">Write</span></a>
      </div>
      <div class="card contact-tile">
        <span class="contact-icon"><img src="/assets/icons/map-pin.svg" alt="" width="26" height="26"></span>
        <h3>Address</h3>
        <p><?= e(BUSINESS['brand']) ?><br><?= e(BUSINESS['address']) ?></p>
        <a class="btn btn-small btn-ghost" href="https://www.google.com/maps/search/?api=1&amp;query=<?= rawurlencode(BUSINESS['address']) ?>" target="_blank" rel="noopener"><span class="long">Get directions</span><span class="short">Map</span></a>
      </div>
    </div>
<?php $social = array_filter(['Instagram' => BUSINESS['instagram'], 'Facebook' => BUSINESS['facebook'], 'YouTube' => BUSINESS['youtube']]); ?>
    <div class="contact-strip">
<?php if (BUSINESS['hours'] !== ''): ?>
      <div>
        <h3>Support hours</h3>
        <p><?= e(BUSINESS['hours']) ?></p>
      </div>
<?php endif; ?>
<?php if ($social): ?>
      <div>
        <h3>Follow us</h3>
        <p class="social"><?php foreach ($social as $label => $url): ?><a href="<?= e($url) ?>" target="_blank" rel="noopener" title="<?= e($label) ?>"><img src="/assets/social/<?= e(strtolower($label)) ?>.svg" alt="<?= e($label) ?>" width="32" height="32"></a><?php endforeach; ?></p>
      </div>
<?php endif; ?>
    </div>
  </div>
</section>
<?php page_end(); ?>
