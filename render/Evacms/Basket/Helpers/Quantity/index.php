<?php
if (!defined("EVA_READY_TO_FIRE")) die();
/** @var Component $this */
/** @var array $props */

$uid = (string)($props["uid"] ?? "");
$quantity = (float)($props["quantity"] ?? 1);
$unit = trim((string)($props["unit"] ?? "шт")) ?: "шт";
$readonly = !empty($props["readonly"]);
$isChild = !empty($props["is_child"]);
$cantChangeChild = !empty(evaLink::$evaPool["shop"]["cfg"]["cant_change_child_quantity"]);
$locked = $readonly || ($isChild && $cantChangeChild) || $uid === "";

$displayQty = (floor($quantity) == $quantity) ? (string)(int)$quantity : (string)$quantity;
?>
<div id="<?= $this->getId() ?>" class="Evacms_Basket__qty<?= $locked ? " is-readonly" : "" ?>">
    <?php if ($locked): ?>
        <span class="Evacms_Basket__qtyText"><?= htmlspecialchars($displayQty . " " . $unit, ENT_QUOTES, "UTF-8") ?></span>
    <?php else: ?>
        <div class="Evacms_Basket__qtyControl">
            <button type="button" class="Evacms_Basket__qtyBtn js-eb-qty-minus" aria-label="Уменьшить количество">
                <span class="mdi mdi-minus" aria-hidden="true"></span>
            </button>
            <input type="text"
                   class="Evacms_Basket__qtyInput js-eb-qty-input"
                   value="<?= htmlspecialchars($displayQty . " " . $unit, ENT_QUOTES, "UTF-8") ?>"
                   readonly
                   aria-label="Количество" />
            <button type="button" class="Evacms_Basket__qtyBtn js-eb-qty-plus" aria-label="Увеличить количество">
                <span class="mdi mdi-plus" aria-hidden="true"></span>
            </button>
        </div>
    <?php endif; ?>
</div>
