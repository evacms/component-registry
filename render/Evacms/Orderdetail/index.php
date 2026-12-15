<?php
if (!defined("EVA_READY_TO_FIRE")) die();
/** @var Component $this */
/** @var array $props */

$orderId = (int)($props["order_id"] ?? 0);
$orderHash = trim((string)($props["order_hash"] ?? ""));
$accessToken = trim((string)($props["access_token"] ?? ""));
$autoFromUrl = !isset($props["auto_from_url"]) || !empty($props["auto_from_url"]);
$checkAccess = !isset($props["check_access"]) || !empty($props["check_access"]);
$throw403 = !empty($props["throw_403"]);
$setPageTitle = !empty($props["set_page_title"]);

$showPay = !isset($props["show_pay"]) || !empty($props["show_pay"]);
$showTracking = !isset($props["show_tracking"]) || !empty($props["show_tracking"]);
$showBuyer = !isset($props["show_buyer"]) || !empty($props["show_buyer"]);
$showDelivery = !isset($props["show_delivery"]) || !empty($props["show_delivery"]);
$showComments = !isset($props["show_comments"]) || !empty($props["show_comments"]);
$showBackLink = !empty($props["show_back_link"]);
$backUrl = trim((string)($props["back_url"] ?? "/lk/orders/"));
$backText = trim((string)($props["back_text"] ?? "К списку заказов")) ?: "К списку заказов";
$redirectAfterPay = trim((string)($props["redirect_after_pay"] ?? ""));
$currencyProp = trim((string)($props["currency"] ?? ""));
$internalAccountTitle = trim((string)($props["internal_account_title"] ?? "Внутренний счёт")) ?: "Внутренний счёт";
$primaryBtnClass = trim((string)($props["primary_btn_class"] ?? "btnPrimary")) ?: "btnPrimary";
$secondaryBtnClass = trim((string)($props["secondary_btn_class"] ?? "btnSecondary")) ?: "btnSecondary";
$generalBtnClass = trim((string)($props["general_btn_class"] ?? "btnGeneral")) ?: "btnGeneral";
$supportPhone = trim((string)($props["support_phone"] ?? ""));
$supportText = trim((string)($props["support_text"] ?? ""));
$cashlessPdfUrl = trim((string)($props["cashless_pdf_url"] ?? ""));

if ($autoFromUrl) {
    $urlComps = $this->getUrlComponents();
    $vars = is_array($urlComps["vars"] ?? null) ? $urlComps["vars"] : [];
    $segs = is_array($urlComps["path_components_filtered"] ?? null) ? $urlComps["path_components_filtered"] : [];

    if ($orderId <= 0 && !empty($vars["order_id"])) {
        $orderId = (int)$vars["order_id"];
    }
    if ($orderId <= 0 && !empty($segs)) {
        // Ищем числовой сегмент заказа в конце пути: /order/123 или /order/123/hash
        $cnt = count($segs);
        if ($cnt >= 1 && ctype_digit((string)$segs[$cnt - 1])) {
            $orderId = (int)$segs[$cnt - 1];
        } elseif ($cnt >= 2 && ctype_digit((string)$segs[$cnt - 2])) {
            $orderId = (int)$segs[$cnt - 2];
            if ($orderHash === "") {
                $orderHash = (string)$segs[$cnt - 1];
            }
        }
    }
    if ($orderHash === "" && !empty($vars["hash"])) {
        $orderHash = trim((string)$vars["hash"]);
    }
    if ($accessToken === "" && !empty($vars["token"])) {
        $accessToken = trim((string)$vars["token"]);
    }
}

$state = "ok"; // ok | not_found | forbidden
$orderModel = null;
$calc = null;
$statusName = "";
$statusColor = "";
$allowPayment = false;
$isPaid = false;
$createdAt = "";

if ($orderId <= 0) {
    $state = "not_found";
} else {
    try {
        $orderModel = \Eva\GeneratedModels\ShopOrderBlender::create()->getModelById($orderId);
        if (!$orderModel) {
            $state = "not_found";
        } else {
            $basket = \Eva\shop\Order::create()->getBasketFromOrder($orderId);
            $calc = $basket->calculate();

            if ($checkAccess) {
                $allowed = false;
                if (evaLink::getUser()->isAdmin()) {
                    $allowed = true;
                } elseif ($accessToken !== "") {
                    $tokenData = evaLink::getUser()->decryptToken($accessToken);
                    if (is_array($tokenData) && (int)($tokenData["order_id"] ?? 0) === $orderId) {
                        $allowed = true;
                    }
                } else {
                    $ownerId = (int)($calc["owner"] ?? $orderModel->getUserIdValue());
                    $curUserId = evaLink::getUser()->IsAuthorized() ? (int)evaLink::getUser()->getID() : 0;
                    $realHash = (string)($calc["order"]["hash"] ?? $orderModel->getHashValue());
                    if ($ownerId > 0 && $ownerId === $curUserId) {
                        $allowed = true;
                    } elseif ($ownerId === 0 && $realHash !== "" && hash_equals($realHash, $orderHash)) {
                        $allowed = true;
                    }
                }

                if (!$allowed) {
                    $state = "forbidden";
                    if ($throw403) {
                        evaLink::throw403();
                        return;
                    }
                }
            }

            if ($state === "ok") {
                $statusId = (int)($calc["order"]["status"] ?? $orderModel->getStatusValue());
                if ($statusId > 0) {
                    $statusModel = \Eva\GeneratedModels\ShopOrderStatusBlender::create()->getModelById($statusId);
                    if ($statusModel) {
                        $statusName = (string)$statusModel->getNameValue();
                        $statusColor = (string)$statusModel->getColorValue();
                        $allowPayment = !empty($statusModel->getAllowPaymentValue());
                    }
                }
                $isPaid = !empty($orderModel->getPaidValue());
                $rawTime = $orderModel->getTimeValue();
                if ($rawTime instanceof \DateTimeInterface) {
                    $createdAt = $rawTime->format("d.m.Y H:i");
                } elseif (!empty($rawTime)) {
                    $ts = is_numeric($rawTime) ? (int)$rawTime : strtotime((string)$rawTime);
                    if ($ts > 0) {
                        $createdAt = date("d.m.Y H:i", $ts);
                    }
                }

                if ($setPageTitle) {
                    evaLink::getEva()->setTitle("Заказ №{$orderId}");
                    evaLink::getEva()->noIndexHeader();
                }
            }
        }
    } catch (\Throwable $e) {
        $state = "not_found";
        $calc = null;
    }
}

$currency = $currencyProp !== "" ? $currencyProp : (string)($calc["currency"] ?? "RUB");
$paymentCode = (string)($calc["payment"]["detail"]["code"] ?? "");
$trackingList = is_array($calc["tracking"] ?? null) ? $calc["tracking"] : [];
?>
<div id="<?= $this->getId() ?>" class="Evacms_Orderdetail">
    <?php if ($state === "not_found"): ?>
        <div class="Evacms_Orderdetail__card Evacms_Orderdetail__stateCard">
            <div class="Evacms_Orderdetail__stateIcon" aria-hidden="true">
                <span class="mdi mdi-file-search-outline"></span>
            </div>
            <h2 class="Evacms_Orderdetail__stateTitle">Заказ не найден</h2>
            <p class="Evacms_Orderdetail__stateText">Проверьте номер заказа или ссылку, по которой вы перешли.</p>
            <?php if ($showBackLink && $backUrl !== ""): ?>
                <a href="<?= htmlspecialchars($backUrl, ENT_QUOTES, "UTF-8") ?>" class="<?= htmlspecialchars($secondaryBtnClass, ENT_QUOTES, "UTF-8") ?> clear">
                    <span><?= htmlspecialchars($backText, ENT_QUOTES, "UTF-8") ?></span>
                </a>
            <?php endif; ?>
        </div>
    <?php elseif ($state === "forbidden"): ?>
        <div class="Evacms_Orderdetail__card Evacms_Orderdetail__stateCard">
            <div class="Evacms_Orderdetail__stateIcon" aria-hidden="true">
                <span class="mdi mdi-lock-outline"></span>
            </div>
            <h2 class="Evacms_Orderdetail__stateTitle">Нет доступа к заказу</h2>
            <p class="Evacms_Orderdetail__stateText">Войдите в учётную запись, с которой был оформлен заказ, или используйте персональную ссылку из письма.</p>
            <?php if ($showBackLink && $backUrl !== ""): ?>
                <a href="<?= htmlspecialchars($backUrl, ENT_QUOTES, "UTF-8") ?>" class="<?= htmlspecialchars($secondaryBtnClass, ENT_QUOTES, "UTF-8") ?> clear">
                    <span><?= htmlspecialchars($backText, ENT_QUOTES, "UTF-8") ?></span>
                </a>
            <?php endif; ?>
        </div>
    <?php else: ?>
        <div class="Evacms_Orderdetail__header">
            <?php if ($showBackLink && $backUrl !== ""): ?>
                <a href="<?= htmlspecialchars($backUrl, ENT_QUOTES, "UTF-8") ?>" class="Evacms_Orderdetail__backLink clear">
                    <span class="mdi mdi-arrow-left" aria-hidden="true"></span>
                    <span><?= htmlspecialchars($backText, ENT_QUOTES, "UTF-8") ?></span>
                </a>
            <?php endif; ?>

            <div class="Evacms_Orderdetail__titleRow">
                <h1 class="Evacms_Orderdetail__title">Заказ №<?= $orderId ?></h1>
                <div class="Evacms_Orderdetail__badges">
                    <?php if ($statusName !== ""): ?>
                        <span class="Evacms_Orderdetail__statusBadge">
                            <span class="Evacms_Orderdetail__statusDot"<?= $statusColor !== "" ? ' style="background-color: ' . htmlspecialchars($statusColor, ENT_QUOTES, "UTF-8") . ';"' : "" ?>></span>
                            <span><?= htmlspecialchars($statusName, ENT_QUOTES, "UTF-8") ?></span>
                        </span>
                    <?php endif; ?>
                    <?php if ($isPaid): ?>
                        <span class="Evacms_Orderdetail__paidBadge">
                            <span class="mdi mdi-check-circle-outline" aria-hidden="true"></span>
                            <span>Оплачен</span>
                        </span>
                    <?php endif; ?>
                </div>
            </div>

            <?php if ($createdAt !== ""): ?>
                <div class="Evacms_Orderdetail__date">Оформлен <?= htmlspecialchars($createdAt, ENT_QUOTES, "UTF-8") ?></div>
            <?php endif; ?>
        </div>

        <div class="Evacms_Orderdetail__layout">
            <div class="Evacms_Orderdetail__main">
                <?php Component::create("evacms-orderdetail-contents")->setProps([
                    "items"    => is_array($calc["items"] ?? null) ? $calc["items"] : [],
                    "currency" => $currency,
                ])->render(); ?>

                <?php if ($showTracking && !empty($trackingList)): ?>
                    <?php Component::create("evacms-orderdetail-tracking")->setProps([
                        "tracking" => $trackingList,
                    ])->render(); ?>
                <?php endif; ?>

                <div class="Evacms_Orderdetail__infoGrid">
                    <?php if ($showBuyer): ?>
                        <?php Component::create("evacms-orderdetail-buyer")->setProps([
                            "buyer"     => is_array($calc["buyer"] ?? null) ? $calc["buyer"] : [],
                            "recipient" => is_array($calc["recipient"] ?? null) ? $calc["recipient"] : [],
                            "address"   => is_array($calc["address"] ?? null) ? $calc["address"] : [],
                        ])->render(); ?>
                    <?php endif; ?>

                    <?php if ($showDelivery): ?>
                        <?php Component::create("evacms-orderdetail-delivery")->setProps([
                            "delivery"      => is_array($calc["delivery"] ?? null) ? $calc["delivery"] : [],
                            "courier"       => is_array($calc["courier"] ?? null) ? $calc["courier"] : [],
                            "address"       => is_array($calc["address"] ?? null) ? $calc["address"] : [],
                            "show_comments" => $showComments,
                        ])->render(); ?>
                    <?php endif; ?>
                </div>
            </div>

            <aside class="Evacms_Orderdetail__sidebar">
                <div class="Evacms_Orderdetail__sticky">
                    <div class="Evacms_Orderdetail__card Evacms_Orderdetail__summaryCard">
                        <?php Component::create("evacms-orderdetail-summary")->setProps([
                            "basket"                 => $calc,
                            "currency"               => $currency,
                            "internal_account_title" => $internalAccountTitle,
                        ])->render(); ?>

                        <?php if ($showPay && !$isPaid): ?>
                            <?php Component::create("evacms-orderdetail-pay")->setProps([
                                "order_id"          => $orderId,
                                "payment_code"      => $paymentCode,
                                "allow_payment"     => $allowPayment,
                                "redirect_to"       => $redirectAfterPay,
                                "cashless_pdf_url"  => $cashlessPdfUrl,
                                "primary_btn_class" => $primaryBtnClass,
                                "general_btn_class" => $generalBtnClass,
                            ])->render(); ?>
                        <?php endif; ?>

                        <?php if ($supportPhone !== "" || $supportText !== ""): ?>
                            <div class="Evacms_Orderdetail__support">
                                <?php if ($supportText !== ""): ?>
                                    <div class="Evacms_Orderdetail__supportText"><?= htmlspecialchars($supportText, ENT_QUOTES, "UTF-8") ?></div>
                                <?php endif; ?>
                                <?php if ($supportPhone !== ""): ?>
                                    <a href="tel:<?= htmlspecialchars(preg_replace("/[^+0-9]/", "", $supportPhone), ENT_QUOTES, "UTF-8") ?>" class="Evacms_Orderdetail__supportPhone clear">
                                        <?= htmlspecialchars($supportPhone, ENT_QUOTES, "UTF-8") ?>
                                    </a>
                                <?php endif; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </aside>
        </div>
    <?php endif; ?>
</div>
