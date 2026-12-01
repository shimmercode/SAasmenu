<?php
/**
 * Contemporary Minimal — product detail dialog. Context: $menu.
 */
$orderingEnabled = !empty($menu['settings']['orderingEnabled']);
?>
<dialog class="cm-dialog" data-product-dialog aria-labelledby="cm-dialog-title">
  <button type="button" class="cm-dialog__close" data-dialog-close aria-label="بستن">
    <span data-icon="x" data-icon-size="18" aria-hidden="true"></span>
  </button>
  <figure class="cm-dialog__media">
    <img data-dialog-image alt="" hidden>
  </figure>
  <div class="cm-dialog__body">
    <h2 class="cm-dialog__name" id="cm-dialog-title" data-dialog-name></h2>
    <p class="cm-dialog__description" data-dialog-description></p>
    <div class="cm-dialog__footer">
      <span class="cm-dialog__price" data-dialog-price></span>
      <?php if ($orderingEnabled): ?>
      <div data-quantity>
        <button type="button" data-quantity-minus aria-label="کاهش تعداد">−</button>
        <span data-quantity-value data-dialog-quantity-value>۱</span>
        <button type="button" data-quantity-plus aria-label="افزایش تعداد">+</button>
      </div>
      <button type="button" class="cm-item__add" data-dialog-add>افزودن به سبد</button>
      <?php endif; ?>
    </div>
  </div>
</dialog>
