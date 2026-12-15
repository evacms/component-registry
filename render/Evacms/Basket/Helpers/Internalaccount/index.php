<?php
if (!defined("EVA_READY_TO_FIRE")) die();
/** @var Component $this */
/** @var array $props */

$account = null;
if (evaLink::getUser()->IsAuthorized() && class_exists(\Eva\GeneratedModels\ShopInternalAccountBlender::class)) {
    try {
        $account = \Eva\GeneratedModels\ShopInternalAccountBlender::create()->getMyAccount();
    } catch (\Throwable $e) {
        $account = null;
    }
}

$calc = evaLink::$evaPool["_evacms_basket_calc"] ?? [];
$usedVal = (float)($calc["internal_accaunt_actual_used"]["value"] ?? 0);
$generalBtnClass = trim((string)($props["general_btn_class"] ?? "btnGeneral")) ?: "btnGeneral";
$balance = $account ? (float)$account->getValueValue() : 0.0;
$accCurrency = $account ? ((string)$account->getCurrencyValue() ?: "RUB") : "RUB";
?>
<div id="<?= $this->getId() ?>" class="Evacms_Basket__wallet">
    <?php if ($balance > 0): ?>
        <?php if ($usedVal <= 0): ?>
            <div class="Evacms_Basket__promoRow">
                <input type="text"
                       inputmode="decimal"
                       class="Evacms_Basket__input Evacms_Basket__promoInput js-eb-wallet-input"
                       placeholder="Сумма к списанию"
                       aria-label="Сумма к списанию с внутреннего счёта"
                       value="<?= htmlspecialchars((string)$balance, ENT_QUOTES, "UTF-8") ?>" />
                <button type="button" class="<?= htmlspecialchars($generalBtnClass, ENT_QUOTES, "UTF-8") ?> Evacms_Basket__promoBtn js-eb-wallet-apply">
                    <span>Списать</span>
                </button>
            </div>
            <div class="Evacms_Basket__hint">
                Доступно на счёте: <?= moneyFormatter($balance, $accCurrency) ?>
            </div>
        <?php else: ?>
            <div class="Evacms_Basket__hint">
                Останется на счёте: <?= moneyFormatter(max(0, $balance - $usedVal), $accCurrency) ?>
            </div>
        <?php endif; ?>
    <?php endif; ?>
</div>
