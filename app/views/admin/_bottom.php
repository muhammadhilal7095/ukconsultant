  </div>
</div>
<div class="ad-scrim" data-scrim></div>
<div class="ad-toasts" aria-live="polite" data-toasts><?php if ($msg !== ''): $bad = (bool) preg_match('/fail|expired|not correct|don\'t match|already exists|should look|please|can\'t|valid|least/i', $msg); ?><div class="ad-toast<?= $bad ? ' ad-toast--error' : '' ?>" role="status"><span class="ad-toast__icon"><?= $bad ? '!' : '✓' ?></span><span><?= e($msg) ?></span><button type="button" aria-label="Dismiss">×</button></div><?php endif; ?></div>
<?php if (!empty($editor)): ?><script src="https://cdn.jsdelivr.net/npm/quill@1.3.7/dist/quill.min.js"></script><?php endif; ?>
<script src="/admin-assets/admin.js?v=<?= e($assetVersion) ?>"></script>
</body>
</html>
