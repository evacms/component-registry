<?php
if (!defined("EVA_READY_TO_FIRE")) die();
/** @var Component $this */
/** @var array $props */

$calc = evaLink::$evaPool["_evacms_basket_calc"] ?? null;
if (!is_array($calc)) {
    $calc = \Eva\shop\Basket::create()->load()->calculateWithHandlers();
    evaLink::$evaPool["_evacms_basket_calc"] = $calc;
}

$mode = ($props["mode"] ?? "full") === "pre" ? "pre" : "full";
$checkoutUrl = trim((string)($props["checkout_url"] ?? ""));
$needAuth = !empty($props["need_auth"]);
$authAction = trim((string)($props["auth_action"] ?? "showUserPopup")) ?: "showUserPopup";
$showPromocode = !isset($props["show_promocode"]) || !empty($props["show_promocode"]);
$showInternalAccount = !isset($props["show_internal_account"]) || !empty($props["show_internal_account"]);
$showPolicy = !isset($props["show_policy"]) || !empty($props["show_policy"]);
$policyText = trim((string)($props["policy_text"] ?? ""));
$privacyUrl = trim((string)($props["privacy_url"] ?? "/privacy-policy/"));
$offerUrl = trim((string)($props["offer_url"] ?? "/offer/"));
$currency = trim((string)($props["currency"] ?? "")) ?: (string)($calc["currency"] ?? "RUB");
$submitBtnText = trim((string)($props["submit_btn_text"] ?? "Оформить заказ")) ?: "Оформить заказ";
$checkoutBtnText = trim((string)($props["checkout_btn_text"] ?? "Перейти к оформлению")) ?: "Перейти к оформлению";
$internalAccountTitle = trim((string)($props["internal_account_title"] ?? "Внутренний счёт")) ?: "Внутренний счёт";
$primaryBtnClass = trim((string)($props["primary_btn_class"] ?? "btnPrimary")) ?: "btnPrimary";
$secondaryBtnClass = trim((string)($props["secondary_btn_class"] ?? "btnSecondary")) ?: "btnSecondary";
$generalBtnClass = trim((string)($props["general_btn_class"] ?? "btnGeneral")) ?: "btnGeneral";
$supportPhone = trim((string)($props["support_phone"] ?? ""));
$supportText = trim((string)($props["support_text"] ?? ""));
$acceptPolicy = !empty($props["accept_policy"]);

$items = is_array($calc["items"] ?? null) ? $calc["items"] : [];
$itemsMainCount = 0;
$itemsPreSummary = 0.0;
foreach ($items as $it) {
    $type = $it["structure"]["type"] ?? "";
    if (in_array($type, ["catalog", "category", "not_in_catalog"], true)) {
        if (empty($it["structure"]["for_uid"])) {
            $itemsMainCount += (float)($it["quantity"] ?? 0);
        }
        $itemsPreSummary += (float)($it["summary"] ?? 0);
    }
}

$summary = ($mode === "pre") ? $itemsPreSummary : (float)($calc["summary"] ?? 0);
$summaryOriginal = (float)($calc["summary_original"] ?? $summary);
$productSummary = (float)($calc["product_summary"]["summary"] ?? $itemsPreSummary);

$haveDelivery = false;
if (!empty($calc["delivery"]["list"]) && is_array($calc["delivery"]["list"])) {
    foreach ($calc["delivery"]["list"] as $delItem) {
        if (!empty($delItem["available"])) {
            $haveDelivery = true;
            break;
        }
    }
}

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

$hasInternalAccount = false;
if ($showInternalAccount && evaLink::getUser()->IsAuthorized() && class_exists(\Eva\GeneratedModels\ShopInternalAccountBlender::class)) {
    try {
        $acc = \Eva\GeneratedModels\ShopInternalAccountBlender::create()->getMyAccount();
        $hasInternalAccount = !empty($acc) && (float)$acc->getValueValue() > 0;
    } catch (\Throwable $e) {
        $hasInternalAccount = false;
    }
}

$usedInternal = (float)($calc["internal_accaunt_actual_used"]["value"] ?? 0);
$usedInternalCurrency = (string)($calc["internal_accaunt_actual_used"]["currency"] ?? $currency);

$hideDeliveryRow = false;
if (!empty($calc["delivery"]["detail"])) {
    if (!empty($calc["delivery"]["detail"]["need_address"]) && empty($calc["address"]["post_town"])) {
        $hideDeliveryRow = true;
    }
    if (!empty($calc["delivery"]["detail"]["need_pickup"]) && empty($calc["courier"]["detail"])) {
        $hideDeliveryRow = true;
    }
}
$deliveryCost = (float)($calc["delivery"]["summary"] ?? 0) + (float)($calc["courier"]["summary"] ?? 0);
$policyInputId = $this->getId() . "_accept_policy";
?>
<div id="<?= $this->getId() ?>" class="Evacms_Basket__card Evacms_Basket__summary">
    <?php if ($mode === "full" && ($showPromocode || $hasInternalAccount)): ?>
        <div class="Evacms_Basket__summaryTools">
            <?php if ($showPromocode): ?>
                <details class="Evacms_Basket__accordion"<?= !empty($calc["promo_code"]) ? " open" : "" ?>>
                    <summary class="Evacms_Basket__accordionHead">
                        <span class="Evacms_Basket__accordionTitle">
                            <span class="mdi mdi-ticket-percent-outline" aria-hidden="true"></span>
                            <span>Промокод</span>
                        </span>
                        <span class="Evacms_Basket__accordionChevron mdi mdi-chevron-down" aria-hidden="true"></span>
                    </summary>
                    <div class="Evacms_Basket__accordionBody">
                        <?php Component::create("evacms-basket-helpers-promocode")->setProps([
                            "general_btn_class" => $generalBtnClass,
                        ])->render(); ?>
                    </div>
                </details>
            <?php endif; ?>

            <?php if ($hasInternalAccount): ?>
                <details class="Evacms_Basket__accordion"<?= $usedInternal > 0 ? " open" : "" ?>>
                    <summary class="Evacms_Basket__accordionHead">
                        <span class="Evacms_Basket__accordionTitle">
                            <span class="mdi mdi-wallet-outline" aria-hidden="true"></span>
                            <span><?= htmlspecialchars($internalAccountTitle, ENT_QUOTES, "UTF-8") ?></span>
                        </span>
                        <span class="Evacms_Basket__accordionChevron mdi mdi-chevron-down" aria-hidden="true"></span>
                    </summary>
                    <div class="Evacms_Basket__accordionBody">
                        <?php Component::create("evacms-basket-helpers-internalaccount")->setProps([
                            "general_btn_class" => $generalBtnClass,
                        ])->render(); ?>
                    </div>
                </details>
            <?php endif; ?>
        </div>
    <?php endif; ?>

    <div class="Evacms_Basket__summaryTitle">Ваш заказ</div>

    <div class="Evacms_Basket__summaryRows">
        <div class="Evacms_Basket__summaryRow">
            <span class="Evacms_Basket__summaryLabel"><?= (int)$itemsMainCount ?> <?= sklon((int)$itemsMainCount, "товар", "товаров", "товара") ?></span>
            <span class="Evacms_Basket__summaryVal"><?= moneyFormatter($productSummary, $currency) ?></span>
        </div>

        <?php if ($mode === "full" && !$hideDeliveryRow): ?>
            <?php if (!empty($calc["delivery"]["detail"])): ?>
                <div class="Evacms_Basket__summaryRow">
                    <span class="Evacms_Basket__summaryLabel"><?= htmlspecialchars((string)($calc["delivery"]["detail"]["name"] ?? "Доставка"), ENT_QUOTES, "UTF-8") ?></span>
                    <span class="Evacms_Basket__summaryVal">
                        <?= $deliveryCost > 0 ? moneyFormatter($deliveryCost, $currency) : "Бесплатно" ?>
                    </span>
                </div>
            <?php endif; ?>

            <?php if (!empty($calc["payment"]["detail"])): ?>
                <div class="Evacms_Basket__summaryRow">
                    <span class="Evacms_Basket__summaryLabel">Оплата</span>
                    <span class="Evacms_Basket__summaryVal"><?= htmlspecialchars((string)($calc["payment"]["detail"]["name"] ?? ""), ENT_QUOTES, "UTF-8") ?></span>
                </div>
            <?php endif; ?>
        <?php endif; ?>

        <?php if ($usedInternal > 0): ?>
            <div class="Evacms_Basket__summaryRow is-discount">
                <span class="Evacms_Basket__summaryLabel">
                    <?= htmlspecialchars($internalAccountTitle, ENT_QUOTES, "UTF-8") ?>
                    <button type="button" class="Evacms_Basket__inlineClear js-eb-clear-wallet">Отмена</button>
                </span>
                <span class="Evacms_Basket__summaryVal">-<?= moneyFormatter($usedInternal, $usedInternalCurrency) ?></span>
            </div>
        <?php endif; ?>

        <?php if ($promoOpt): ?>
            <div class="Evacms_Basket__summaryRow is-discount">
                <span class="Evacms_Basket__summaryLabel">
                    Промокод <?= htmlspecialchars((string)($calc["promo_code"] ?? ""), ENT_QUOTES, "UTF-8") ?>
                    <button type="button" class="Evacms_Basket__inlineClear js-eb-clear-promo">Удалить</button>
                </span>
                <span class="Evacms_Basket__summaryVal">-<?= moneyFormatter($promoDiscount, $currency) ?></span>
            </div>
        <?php endif; ?>
    </div>

    <?php if ($mode === "full" && !$haveDelivery && !empty($calc["delivery"]["list"])): ?>
        <div class="Evacms_Basket__alert is-warning" role="alert">
            К сожалению, выбранный адрес находится вне зоны действия службы доставки.
        </div>
    <?php endif; ?>

    <div class="Evacms_Basket__summaryTotal">
        <div class="Evacms_Basket__summaryTotalRow">
            <span class="Evacms_Basket__summaryTotalLabel">Итого</span>
            <span class="Evacms_Basket__summaryTotalVal"><?= moneyFormatter($summary, $currency) ?></span>
        </div>
        <?php if ($summaryOriginal > $summary): ?>
            <div class="Evacms_Basket__summarySaving">
                Ваша выгода: <?= moneyFormatter($summaryOriginal - $summary, $currency) ?>
            </div>
        <?php endif; ?>
    </div>

    <div class="Evacms_Basket__formErrors js-eb-order-errors" role="alert"></div>

    <div class="Evacms_Basket__summaryAction">
        <?php if ($checkoutUrl !== ""): ?>
            <?php if ($needAuth && !evaLink::getUser()->IsAuthorized()): ?>
                <button type="button"
                        class="<?= htmlspecialchars($primaryBtnClass, ENT_QUOTES, "UTF-8") ?> Evacms_Basket__submitBtn js-eb-auth-checkout"
                        data-checkout-url="<?= htmlspecialchars($checkoutUrl, ENT_QUOTES, "UTF-8") ?>"
                        data-auth-action="<?= htmlspecialchars($authAction, ENT_QUOTES, "UTF-8") ?>">
                    <span><?= htmlspecialchars($checkoutBtnText, ENT_QUOTES, "UTF-8") ?></span>
                </button>
            <?php else: ?>
                <a href="<?= htmlspecialchars($checkoutUrl, ENT_QUOTES, "UTF-8") ?>" class="<?= htmlspecialchars($primaryBtnClass, ENT_QUOTES, "UTF-8") ?> clear Evacms_Basket__submitBtn">
                    <span><?= htmlspecialchars($checkoutBtnText, ENT_QUOTES, "UTF-8") ?></span>
                </a>
            <?php endif; ?>
        <?php else: ?>
            <button type="button"
                    class="<?= htmlspecialchars($primaryBtnClass, ENT_QUOTES, "UTF-8") ?> Evacms_Basket__submitBtn js-eb-public-order<?= ($showPolicy && !$acceptPolicy) ? " is-disabled" : "" ?>"
                    <?= ($showPolicy && !$acceptPolicy) ? "disabled" : "" ?>>
                <span><?= htmlspecialchars($submitBtnText, ENT_QUOTES, "UTF-8") ?></span>
            </button>
        <?php endif; ?>
    </div>

    <?php if ($checkoutUrl === "" && $showPolicy): ?>
        <div class="Evacms_Basket__policy">
            <label class="Evacms_Basket__checkboxLabel" for="<?= htmlspecialchars($policyInputId, ENT_QUOTES, "UTF-8") ?>">
                <input type="checkbox"
                       id="<?= htmlspecialchars($policyInputId, ENT_QUOTES, "UTF-8") ?>"
                       class="js-eb-accept-policy"
                       value="1"
                       <?= $acceptPolicy ? "checked" : "" ?> />
                <span></span>
                <span class="Evacms_Basket__policyText">
                    <?php if ($policyText !== ""): ?>
                        <?= htmlspecialchars($policyText, ENT_QUOTES, "UTF-8") ?>
                    <?php else: ?>
                        Я согласен с обработкой персональных данных в соответствии с
                        <a target="_blank" rel="noopener noreferrer" href="<?= htmlspecialchars($privacyUrl, ENT_QUOTES, "UTF-8") ?>">Политикой конфиденциальности</a>
                        и принимаю условия
                        <a target="_blank" rel="noopener noreferrer" href="<?= htmlspecialchars($offerUrl, ENT_QUOTES, "UTF-8") ?>">Оферты</a>.
                    <?php endif; ?>
                </span>
            </label>
        </div>
    <?php endif; ?>

    <?php if ($supportPhone !== "" || $supportText !== ""): ?>
        <div class="Evacms_Basket__support">
            <?php if ($supportText !== ""): ?>
                <div class="Evacms_Basket__supportText"><?= htmlspecialchars($supportText, ENT_QUOTES, "UTF-8") ?></div>
            <?php endif; ?>
            <?php if ($supportPhone !== ""): ?>
                <a href="tel:<?= htmlspecialchars(preg_replace("/[^+0-9]/", "", $supportPhone), ENT_QUOTES, "UTF-8") ?>" class="Evacms_Basket__supportPhone clear">
                    <?= htmlspecialchars($supportPhone, ENT_QUOTES, "UTF-8") ?>
                </a>
            <?php endif; ?>
        </div>
    <?php endif; ?>
</div>
