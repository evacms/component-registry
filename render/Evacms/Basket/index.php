<?php
if (!defined("EVA_READY_TO_FIRE")) die();
/** @var Component $this */
/** @var array $props */

\Eva\cssJsCompositor::getInstance()->addJs([
    "/eva2/modules/addModules/shop/js/basket.js",
]);

$mode = ($props["mode"] ?? "full") === "pre" ? "pre" : "full";
$title = trim((string)($props["title"] ?? "Корзина")) ?: "Корзина";
$catalogUrl = trim((string)($props["catalog_url"] ?? "/catalog/"));
$checkoutUrl = trim((string)($props["checkout_url"] ?? ""));
$orderUrlPrefix = trim((string)($props["order_url_prefix"] ?? "/order/")) ?: "/order/";
$redirectAfterOrder = !empty($props["redirect_after_order"]);
$needAuth = !empty($props["need_auth"]);
$authAction = trim((string)($props["auth_action"] ?? "showUserPopup")) ?: "showUserPopup";
$useSavedAddresses = !isset($props["use_saved_addresses"]) || !empty($props["use_saved_addresses"]);
$useDadata = !isset($props["use_dadata"]) || !empty($props["use_dadata"]);
$showPromocode = !isset($props["show_promocode"]) || !empty($props["show_promocode"]);
$showInternalAccount = !isset($props["show_internal_account"]) || !empty($props["show_internal_account"]);
$showHandlers = !isset($props["show_handlers"]) || !empty($props["show_handlers"]);
$showIntervals = !isset($props["show_intervals"]) || !empty($props["show_intervals"]);
$showRecipient = !isset($props["show_recipient"]) || !empty($props["show_recipient"]);
$showLegal = !isset($props["show_legal"]) || !empty($props["show_legal"]);
$showComments = !isset($props["show_comments"]) || !empty($props["show_comments"]);
$showPolicy = !isset($props["show_policy"]) || !empty($props["show_policy"]);
$policyText = (string)($props["policy_text"] ?? "");
$privacyUrl = trim((string)($props["privacy_url"] ?? "/privacy-policy/"));
$offerUrl = trim((string)($props["offer_url"] ?? "/offer/"));
$currency = trim((string)($props["currency"] ?? ""));
$emptyTitle = trim((string)($props["empty_title"] ?? "Корзина пуста")) ?: "Корзина пуста";
$emptyText = trim((string)($props["empty_text"] ?? "Добавьте товары в корзину, чтобы оформить заказ."));
$emptyBtnText = trim((string)($props["empty_btn_text"] ?? "Перейти в каталог"));
$submitBtnText = trim((string)($props["submit_btn_text"] ?? "Оформить заказ")) ?: "Оформить заказ";
$checkoutBtnText = trim((string)($props["checkout_btn_text"] ?? "Перейти к оформлению")) ?: "Перейти к оформлению";
$internalAccountTitle = trim((string)($props["internal_account_title"] ?? "Внутренний счёт")) ?: "Внутренний счёт";
$primaryBtnClass = trim((string)($props["primary_btn_class"] ?? "btnPrimary")) ?: "btnPrimary";
$secondaryBtnClass = trim((string)($props["secondary_btn_class"] ?? "btnSecondary")) ?: "btnSecondary";
$generalBtnClass = trim((string)($props["general_btn_class"] ?? "btnGeneral")) ?: "btnGeneral";
$supportPhone = trim((string)($props["support_phone"] ?? ""));
$supportText = trim((string)($props["support_text"] ?? ""));
$cashlessPdfUrl = trim((string)($props["cashless_pdf_url"] ?? ""));
$loadingText = trim((string)($props["loading_text"] ?? "Загружаем корзину...")) ?: "Загружаем корзину...";

if (!isset($_COOKIE["eva_basket_v2_id"])) {
    $_COOKIE["eva_basket_v2_id"] = "";
}

$basket = \Eva\shop\Basket::create()->load();
if (!$basket->getCurrency() && $basket->getItems()) {
    $basket->prepareCurrency();
    $basket->save();
}

$calc = $basket->calculateWithHandlers();
evaLink::$evaPool["_evacms_basket_calc"] = $calc;

$hasItems = !empty($calc["items"]);
$this->appendProps([
    "struct" => $basket->getStructure(),
]);
?>
<div id="<?= $this->getId() ?>" class="Evacms_Basket<?= $mode === "pre" ? " is-pre" : "" ?>" data-mode="<?= htmlspecialchars($mode, ENT_QUOTES, "UTF-8") ?>">
    <div class="Evacms_Basket__loading js-eb-loading is-hidden" aria-live="polite">
        <span class="Evacms_Basket__spinner" aria-hidden="true"></span>
        <span><?= htmlspecialchars($loadingText, ENT_QUOTES, "UTF-8") ?></span>
    </div>

    <div class="Evacms_Basket__full js-eb-full<?= $hasItems ? "" : " is-hidden" ?>">
        <div class="Evacms_Basket__layout">
            <div class="Evacms_Basket__main">
                <?php Component::create("evacms-basket-contents")->setProps([
                    "mode"     => $mode,
                    "title"    => $title,
                    "currency" => $currency,
                ])->render(); ?>

                <?php if ($mode === "full"): ?>
                    <?php if ($showHandlers): ?>
                        <?php Component::create("evacms-basket-handlers")->render(); ?>
                    <?php endif; ?>

                    <?php Component::create("evacms-basket-delivery")->setProps([
                        "currency" => $currency,
                    ])->render(); ?>

                    <?php Component::create("evacms-basket-buyer")->setProps([
                        "show_recipient"      => $showRecipient,
                        "show_legal"          => $showLegal,
                        "use_dadata"          => $useDadata,
                        "primary_btn_class"   => $primaryBtnClass,
                        "secondary_btn_class" => $secondaryBtnClass,
                        "general_btn_class"   => $generalBtnClass,
                    ])->render(); ?>

                    <?php Component::create("evacms-basket-address")->setProps([
                        "use_saved_addresses" => $useSavedAddresses,
                        "use_dadata"          => $useDadata,
                        "primary_btn_class"   => $primaryBtnClass,
                        "secondary_btn_class" => $secondaryBtnClass,
                        "general_btn_class"   => $generalBtnClass,
                    ])->render(); ?>

                    <?php if ($showIntervals): ?>
                        <?php Component::create("evacms-basket-intervals")->setProps([
                            "currency" => $currency,
                        ])->render(); ?>
                    <?php endif; ?>

                    <?php if ($showComments): ?>
                        <?php Component::create("evacms-basket-comments")->render(); ?>
                    <?php endif; ?>

                    <?php Component::create("evacms-basket-payment")->render(); ?>
                <?php endif; ?>
            </div>

            <aside class="Evacms_Basket__sidebar">
                <div class="Evacms_Basket__sticky">
                    <?php Component::create("evacms-basket-summary")->setProps([
                        "mode"                   => $mode,
                        "checkout_url"           => $checkoutUrl,
                        "need_auth"              => $needAuth,
                        "auth_action"            => $authAction,
                        "show_promocode"         => $showPromocode,
                        "show_internal_account"  => $showInternalAccount,
                        "show_policy"            => $showPolicy,
                        "policy_text"            => $policyText,
                        "privacy_url"            => $privacyUrl,
                        "offer_url"              => $offerUrl,
                        "currency"               => $currency,
                        "submit_btn_text"        => $submitBtnText,
                        "checkout_btn_text"      => $checkoutBtnText,
                        "internal_account_title" => $internalAccountTitle,
                        "primary_btn_class"      => $primaryBtnClass,
                        "secondary_btn_class"    => $secondaryBtnClass,
                        "general_btn_class"      => $generalBtnClass,
                        "support_phone"          => $supportPhone,
                        "support_text"           => $supportText,
                    ])->render(); ?>
                </div>
            </aside>
        </div>
    </div>

    <div class="Evacms_Basket__empty js-eb-empty<?= $hasItems ? " is-hidden" : "" ?>">
        <?php Component::create("evacms-basket-empty")->setProps([
            "empty_title"       => $emptyTitle,
            "empty_text"        => $emptyText,
            "empty_btn_text"    => $emptyBtnText,
            "catalog_url"       => $catalogUrl,
            "primary_btn_class" => $primaryBtnClass,
        ])->render(); ?>
    </div>

    <div class="Evacms_Basket__success js-eb-success is-hidden">
        <?php Component::create("evacms-basket-success")->setProps([
            "order_url_prefix"     => $orderUrlPrefix,
            "redirect_after_order" => $redirectAfterOrder,
            "currency"             => $currency,
            "primary_btn_class"    => $primaryBtnClass,
            "secondary_btn_class"  => $secondaryBtnClass,
            "general_btn_class"    => $generalBtnClass,
            "support_phone"        => $supportPhone,
            "support_text"         => $supportText,
            "cashless_pdf_url"     => $cashlessPdfUrl,
        ])->render(); ?>
    </div>
</div>
