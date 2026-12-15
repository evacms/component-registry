<?php
if (!defined("EVA_READY_TO_FIRE")) die();
/** @var Component $this */
/** @var array $props */

$calc = is_array($props["basket"] ?? null) ? $props["basket"] : [];
$currency = trim((string)($props["currency"] ?? "")) ?: (string)($calc["currency"] ?? "RUB");
$internalAccountTitle = trim((string)($props["internal_account_title"] ?? "Внутренний счёт")) ?: "Внутренний счёт";

$items = is_array($calc["items"] ?? null) ? $calc["items"] : [];
$itemsMainCount = 0;
$itemsSum = 0.0;
foreach ($items as $it) {
    if (empty($it["structure"]["for_uid"])) {
        $itemsMainCount += (float)($it["quantity"] ?? 0);
    }
    $itemsSum += (float)($it["summary"] ?? 0);
}

$productSummary = (float)($calc["product_summary"]["summary"] ?? $itemsSum);
$deliveryCost = (float)($calc["delivery"]["summary"] ?? 0) + (float)($calc["courier"]["summary"] ?? 0);
$summary = (float)($calc["summary"] ?? 0);
$summaryOriginal = (float)($calc["summary_original"] ?? $summary);

$usedInternal = (float)($calc["internal_accaunt_actual_used"]["value"] ?? 0);
$usedInternalCurrency = (string)($calc["internal_accaunt_actual_used"]["currency"] ?? $currency);

$promoOpt = null;
if (!empty($calc["options"]) && is_array($calc["options"])) {
    foreach ($calc["options"] as $opt) {
        if (($opt["code"] ?? "") === "promocode") {
            $promoOpt = $opt;
            break;
        }
    }
}
$promoDiscount = 0.0;
if ($promoOpt) {
    if (!empty($promoOpt["real_discount"])) {
        $promoDiscount = (float)$promoOpt["real_discount"];
    } elseif (!empty($promoOpt["fields"]["discount"])) {
        $promoDiscount = (float)$promoOpt["fields"]["discount"];
    }
}
?>
<div id="<?= $this->getId() ?>" class="Evacms_Orderdetail__summary">
    <div class="Evacms_Orderdetail__summaryTitle">Сводка заказа</div>

    <div class="Evacms_Orderdetail__summaryRows">
        <div class="Evacms_Orderdetail__summaryRow">
            <span class="Evacms_Orderdetail__summaryLabel"><?= (int)$itemsMainCount ?> <?= sklon((int)$itemsMainCount, "товар", "товаров", "товара") ?></span>
            <span class="Evacms_Orderdetail__summaryVal"><?= moneyFormatter($productSummary, $currency) ?></span>
        </div>

        <?php if (!empty($calc["delivery"]["detail"])): ?>
            <div class="Evacms_Orderdetail__summaryRow">
                <span class="Evacms_Orderdetail__summaryLabel"><?= htmlspecialchars((string)($calc["delivery"]["detail"]["name"] ?? "Доставка"), ENT_QUOTES, "UTF-8") ?></span>
                <span class="Evacms_Orderdetail__summaryVal">
                    <?= $deliveryCost > 0 ? moneyFormatter($deliveryCost, $currency) : "Бесплатно" ?>
                </span>
            </div>
        <?php endif; ?>

        <?php if (!empty($calc["payment"]["detail"])): ?>
            <div class="Evacms_Orderdetail__summaryRow">
                <span class="Evacms_Orderdetail__summaryLabel">Оплата</span>
                <span class="Evacms_Orderdetail__summaryVal"><?= htmlspecialchars((string)($calc["payment"]["detail"]["name"] ?? ""), ENT_QUOTES, "UTF-8") ?></span>
            </div>
        <?php endif; ?>

        <?php if ($usedInternal > 0): ?>
            <div class="Evacms_Orderdetail__summaryRow is-discount">
                <span class="Evacms_Orderdetail__summaryLabel"><?= htmlspecialchars($internalAccountTitle, ENT_QUOTES, "UTF-8") ?></span>
                <span class="Evacms_Orderdetail__summaryVal">-<?= moneyFormatter($usedInternal, $usedInternalCurrency) ?></span>
            </div>
        <?php endif; ?>

        <?php if ($promoOpt && !empty($calc["promo_code"])): ?>
            <div class="Evacms_Orderdetail__summaryRow is-discount">
                <span class="Evacms_Orderdetail__summaryLabel">Промокод <?= htmlspecialchars((string)$calc["promo_code"], ENT_QUOTES, "UTF-8") ?></span>
                <span class="Evacms_Orderdetail__summaryVal">-<?= moneyFormatter($promoDiscount, $currency) ?></span>
            </div>
        <?php endif; ?>
    </div>

    <div class="Evacms_Orderdetail__summaryTotal">
        <div class="Evacms_Orderdetail__summaryTotalRow">
            <span class="Evacms_Orderdetail__summaryTotalLabel">Итого</span>
            <span class="Evacms_Orderdetail__summaryTotalVal"><?= moneyFormatter($summary, $currency) ?></span>
        </div>
        <?php if ($summaryOriginal > $summary): ?>
            <div class="Evacms_Orderdetail__summarySaving">
                Общая скидка: <?= moneyFormatter($summaryOriginal - $summary, $currency) ?>
            </div>
        <?php endif; ?>
    </div>
</div>
