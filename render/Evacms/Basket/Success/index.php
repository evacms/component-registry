<?php
if (!defined("EVA_READY_TO_FIRE")) die();
/** @var Component $this */
/** @var array $props */

$orderId = (int)($props["order_id"] ?? 0);
$rawOrderUrlPrefix = trim((string)($props["order_url_prefix"] ?? "/order/")) ?: "/order/";
$isQueryPrefix = strpos($rawOrderUrlPrefix, "?") !== false;
$orderUrlPrefix = $isQueryPrefix ? $rawOrderUrlPrefix : (rtrim($rawOrderUrlPrefix, "/") . "/");
$redirectAfterOrder = !empty($props["redirect_after_order"]);
$currencyProp = trim((string)($props["currency"] ?? ""));
$primaryBtnClass = trim((string)($props["primary_btn_class"] ?? "btnPrimary")) ?: "btnPrimary";
$secondaryBtnClass = trim((string)($props["secondary_btn_class"] ?? "btnSecondary")) ?: "btnSecondary";
$generalBtnClass = trim((string)($props["general_btn_class"] ?? "btnGeneral")) ?: "btnGeneral";
$supportPhone = trim((string)($props["support_phone"] ?? ""));
$supportText = trim((string)($props["support_text"] ?? ""));
$cashlessPdfUrl = trim((string)($props["cashless_pdf_url"] ?? ""));

$orderModel = null;
$calc = null;
$statusName = "";
$statusColor = "";
$allowPayment = false;
$automatic = false;
$paymentCode = "";
$orderUrl = "";

if ($orderId > 0) {
    try {
        $orderModel = \Eva\GeneratedModels\ShopOrderBlender::create()->getModelById($orderId);
        if ($orderModel) {
            $ownerId = (int)$orderModel->getUserIdValue();
            $curUserId = evaLink::getUser()->IsAuthorized() ? (int)evaLink::getUser()->getID() : 0;
            $isAllowed = evaLink::getUser()->isAdmin()
                || ($ownerId > 0 && $ownerId === $curUserId)
                || ($ownerId === 0);

            if ($isAllowed) {
                $calc = \Eva\shop\Order::create()->getBasketFromOrder($orderId)->calculate();
                $statusId = (int)($calc["order"]["status"] ?? $orderModel->getStatusValue());
                if ($statusId > 0) {
                    $statusModel = \Eva\GeneratedModels\ShopOrderStatusBlender::create()->getModelById($statusId);
                    if ($statusModel) {
                        $statusName = (string)$statusModel->getNameValue();
                        $statusColor = (string)$statusModel->getColorValue();
                        $allowPayment = !empty($statusModel->getAllowPaymentValue());
                    }
                }
                $paymentCode = (string)($calc["payment"]["detail"]["code"] ?? "");
                if ($paymentCode !== "" && class_exists("evaShopAdmin")) {
                    $esa = new evaShopAdmin();
                    $automatic = (bool)$esa->isPaymentMethodAutomatic($paymentCode);
                }
                $hash = (string)$orderModel->getHashValue();
                if ($isQueryPrefix) {
                    $orderUrl = $orderUrlPrefix . $orderId . (($ownerId === 0 && $hash !== "") ? ("&hash=" . rawurlencode($hash)) : "");
                } else {
                    $orderUrl = ($ownerId === 0 && $hash !== "")
                        ? ($orderUrlPrefix . $orderId . "/" . $hash)
                        : ($orderUrlPrefix . $orderId);
                }

                if ($redirectAfterOrder && $orderUrl !== "") {
                    $this->appendProps(["redirect_url" => $orderUrl]);
                }
            }
        }
    } catch (\Throwable $e) {
        $calc = null;
    }
}

$currency = $currencyProp !== "" ? $currencyProp : (string)($calc["currency"] ?? "RUB");
$buyerTel = (string)($calc["buyer"]["tel"] ?? ($calc["address"]["tel"] ?? ""));
$canPayNow = $allowPayment && ($automatic || ($paymentCode === "cashless" && $cashlessPdfUrl !== ""));
?>
<div id="<?= $this->getId() ?>" class="Evacms_Basket__successCard">
    <?php if ($calc && $orderModel): ?>
        <div class="Evacms_Basket__layout">
            <div class="Evacms_Basket__main">
                <section class="Evacms_Basket__card">
                    <div class="Evacms_Basket__successHero">
                        <span class="Evacms_Basket__successIcon mdi mdi-check-circle-outline" aria-hidden="true"></span>
                        <div>
                            <h2 class="Evacms_Basket__successTitle">Заказ №<?= $orderId ?> оформлен</h2>
                            <?php if ($statusName !== ""): ?>
                                <div class="Evacms_Basket__statusBadge">
                                    <span class="Evacms_Basket__statusDot"<?= $statusColor !== "" ? ' style="background-color: ' . htmlspecialchars($statusColor, ENT_QUOTES, "UTF-8") . ';"' : "" ?>></span>
                                    <span><?= htmlspecialchars($statusName, ENT_QUOTES, "UTF-8") ?></span>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <?php if ($canPayNow): ?>
                        <div class="Evacms_Basket__successNote">
                            <span class="mdi mdi-credit-card-check-outline" aria-hidden="true"></span>
                            <span>Вы можете оплатить заказ прямо сейчас.</span>
                        </div>
                    <?php endif; ?>

                    <div class="Evacms_Basket__successText">
                        <?php if ($buyerTel !== ""): ?>
                            <p>Менеджер свяжется с вами для подтверждения деталей по номеру <strong><?= htmlspecialchars($buyerTel, ENT_QUOTES, "UTF-8") ?></strong>.</p>
                        <?php endif; ?>
                        <?php if ($orderUrl !== ""): ?>
                            <p>Следить за статусом заказа вы можете на <a href="<?= htmlspecialchars($orderUrl, ENT_QUOTES, "UTF-8") ?>">странице заказа</a>.</p>
                        <?php endif; ?>
                        <p>Спасибо за заказ!</p>
                    </div>

                    <?php if ($orderUrl !== ""): ?>
                        <div class="Evacms_Basket__successActions">
                            <a href="<?= htmlspecialchars($orderUrl, ENT_QUOTES, "UTF-8") ?>" class="<?= htmlspecialchars($secondaryBtnClass, ENT_QUOTES, "UTF-8") ?> clear">
                                <span>Перейти к заказу</span>
                            </a>
                        </div>
                    <?php endif; ?>
                </section>
            </div>

            <aside class="Evacms_Basket__sidebar">
                <div class="Evacms_Basket__card Evacms_Basket__summary">
                    <div class="Evacms_Basket__summaryTotal is-top">
                        <div class="Evacms_Basket__summaryTotalRow">
                            <span class="Evacms_Basket__summaryTotalLabel">Итого к оплате</span>
                            <span class="Evacms_Basket__summaryTotalVal"><?= moneyFormatter((float)($calc["summary"] ?? 0), $currency) ?></span>
                        </div>
                    </div>

                    <?php if ($canPayNow): ?>
                        <?php Component::create("evacms-basket-pay")->setProps([
                            "order_id"          => $orderId,
                            "payment_code"      => $paymentCode,
                            "allow_payment"     => $allowPayment,
                            "redirect_to"       => $orderUrl,
                            "cashless_pdf_url"  => $cashlessPdfUrl,
                            "primary_btn_class" => $primaryBtnClass,
                            "general_btn_class" => $generalBtnClass,
                        ])->render(); ?>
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
            </aside>
        </div>
    <?php endif; ?>
</div>
