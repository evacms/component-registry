<?php
if (!defined("EVA_READY_TO_FIRE")) die();
/** @var Component $this */
/** @var array $props */

$calc = evaLink::$evaPool["_evacms_basket_calc"] ?? [];
$promoCode = trim((string)($calc["promo_code"] ?? ""));
$found = false;
if (!empty($calc["options"]) && is_array($calc["options"])) {
    foreach ($calc["options"] as $opt) {
        if (($opt["code"] ?? "") === "promocode") {
            $found = true;
            break;
        }
    }
}

$errors = [];
if (!empty($calc["errors"]) && is_array($calc["errors"])) {
    foreach ($calc["errors"] as $err) {
        if (($err["code"] ?? "") === "promocode" && !empty($err["str"])) {
            $errors[] = (string)$err["str"];
        }
    }
}

$generalBtnClass = trim((string)($props["general_btn_class"] ?? "btnGeneral")) ?: "btnGeneral";
?>
<div id="<?= $this->getId() ?>" class="Evacms_Basket__promo">
    <div class="Evacms_Basket__promoRow">
        <input type="text"
               class="Evacms_Basket__input Evacms_Basket__promoInput js-eb-promo-input"
               placeholder="Введите промокод"
               aria-label="Промокод"
               value="<?= htmlspecialchars($found ? "" : $promoCode, ENT_QUOTES, "UTF-8") ?>" />
        <button type="button" class="<?= htmlspecialchars($generalBtnClass, ENT_QUOTES, "UTF-8") ?> Evacms_Basket__promoBtn js-eb-promo-apply">
            <span>Применить</span>
        </button>
    </div>

    <?php if (!$found && $promoCode !== ""): ?>
        <div class="Evacms_Basket__fieldError" role="alert">
            <?php if (!empty($errors)): ?>
                <?php foreach ($errors as $err): ?>
                    <div><?= htmlspecialchars($err, ENT_QUOTES, "UTF-8") ?></div>
                <?php endforeach; ?>
            <?php else: ?>
                Промокод не найден или не действует
            <?php endif; ?>
        </div>
    <?php endif; ?>
</div>
