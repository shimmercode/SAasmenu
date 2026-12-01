<?php
/**
 * Dark Luxury — product detail dialog (native <dialog>).
 * Context: $menu.
 */
$orderingEnabled = !empty($menu['settings']['orderingEnabled']);
?>
<dialog class="dl-dialog" data-product-dialog aria-labelledby="dl-dialog-title">
  <button type="button" class="dl-dialog__close" data-dialog-close aria-label="بستن">
    <span data-icon="x" data-icon-size="18" aria-hidden="true"></span>
  </button>
  <figure class="dl-dialog__media">
    <img data-dialog-image alt="" hidden>
  </figure>
  <div class="dl-dialog__body">
    <h2 class="dl-dialog__name" id="dl-dialog-title" data-dialog-name></h2>
    <p class="dl-dialog__description" data-dialog-description></p>
    <div class="dl-dialog__footer">
      <span class="dl-dialog__price" data-dialog-price></span>
      <?php if ($orderingEnabled): ?>
      <div data-quantity>
        <button type="button" data-quantity-minus aria-label="کاهش تعداد">−</button>
        <span data-quantity-value data-dialog-quantity-value>۱</span>
        <button type="button" data-quantity-plus aria-label="افزایش تعداد">+</button>
      </div>
      <button type="button" class="dl-dish__add" data-dialog-add>افزودن به سبد</button>
      <?php endif; ?>
    </div>
  </div>
</dialog>
