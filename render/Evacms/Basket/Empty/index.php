<?php
if (!defined("EVA_READY_TO_FIRE")) die();
/** @var Component $this */
/** @var array $props */

$emptyTitle = trim((string)($props["empty_title"] ?? "Корзина пуста")) ?: "Корзина пуста";
$emptyText = trim((string)($props["empty_text"] ?? "Добавьте товары в корзину, чтобы оформить заказ."));
$emptyBtnText = trim((string)($props["empty_btn_text"] ?? "Перейти в каталог"));
$catalogUrl = trim((string)($props["catalog_url"] ?? "/catalog/"));
$primaryBtnClass = trim((string)($props["primary_btn_class"] ?? "btnPrimary")) ?: "btnPrimary";
?>
<div id="<?= $this->getId() ?>" class="Evacms_Basket__card Evacms_Basket__emptyCard">
    <div class="Evacms_Basket__emptyIcon" aria-hidden="true">
        <span class="mdi mdi-cart-outline"></span>
    </div>
    <h2 class="Evacms_Basket__emptyTitle"><?= htmlspecialchars($emptyTitle, ENT_QUOTES, "UTF-8") ?></h2>
    <?php if ($emptyText !== ""): ?>
        <p class="Evacms_Basket__emptyText"><?= htmlspecialchars($emptyText, ENT_QUOTES, "UTF-8") ?></p>
    <?php endif; ?>
    <?php if ($catalogUrl !== "" && $emptyBtnText !== ""): ?>
        <a href="<?= htmlspecialchars($catalogUrl, ENT_QUOTES, "UTF-8") ?>" class="<?= htmlspecialchars($primaryBtnClass, ENT_QUOTES, "UTF-8") ?> clear Evacms_Basket__emptyBtn">
            <span><?= htmlspecialchars($emptyBtnText, ENT_QUOTES, "UTF-8") ?></span>
        </a>
    <?php endif; ?>
</div>
