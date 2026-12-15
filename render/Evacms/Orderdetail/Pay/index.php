<?php
if (!defined("EVA_READY_TO_FIRE")) die();
/** @var Component $this */
/** @var array $props */

\Eva\cssJsCompositor::getInstance()->addJs([
    "/eva2/modules/addModules/shop/js/InstantPay.js",
]);

$orderId = (int)($props["order_id"] ?? 0);
$paymentCode = trim((string)($props["payment_code"] ?? ""));
$allowPayment = !empty($props["allow_payment"]);
$cashlessPdfUrl = trim((string)($props["cashless_pdf_url"] ?? ""));
$primaryBtnClass = trim((string)($props["primary_btn_class"] ?? "btnPrimary")) ?: "btnPrimary";
$generalBtnClass = trim((string)($props["general_btn_class"] ?? "btnGeneral")) ?: "btnGeneral";

$automatic = false;
if ($paymentCode !== "" && class_exists("evaShopAdmin")) {
    $esa = new evaShopAdmin();
    $automatic = (bool)$esa->isPaymentMethodAutomatic($paymentCode);
}

$paymentReturn = !empty($_SESSION["payment"]) && is_array($_SESSION["payment"]) ? $_SESSION["payment"] : null;
if ($paymentReturn !== null) {
    unset($_SESSION["payment"]);
    $this->appendProps(["payment_return" => $paymentReturn]);
}

$yookassaSubMethods = [
    ["code" => "sbp",       "name" => "СБП",              "icon" => "mdi-qrcode-scan",        "desc" => "Через приложение вашего банка"],
    ["code" => "bank_card", "name" => "Банковская карта", "icon" => "mdi-credit-card-outline", "desc" => "Любая карта МИР, Visa, Mastercard"],
    ["code" => "sberbank",  "name" => "SberPay",          "icon" => "mdi-cellphone-check",    "desc" => "Приложение СберБанк Онлайн"],
];
?>
<div id="<?= $this->getId() ?>" class="Evacms_Orderdetail__pay">
    <?php if ($paymentReturn !== null): ?>
        <?php if (!empty($paymentReturn["success"])): ?>
            <div class="Evacms_Orderdetail__alert is-success" role="status">
                <span class="mdi mdi-check-circle-outline" aria-hidden="true"></span>
                <span>Заказ успешно оплачен</span>
            </div>
        <?php else: ?>
            <div class="Evacms_Orderdetail__alert is-error" role="alert">
                <span class="mdi mdi-alert-circle-outline" aria-hidden="true"></span>
                <span>Не удалось выполнить оплату. Попробуйте ещё раз.</span>
            </div>
        <?php endif; ?>
    <?php endif; ?>

    <?php if ($allowPayment && $orderId > 0): ?>
        <?php if ($paymentCode === "cashless" && $cashlessPdfUrl !== ""): ?>
            <button type="button"
                    class="<?= htmlspecialchars($primaryBtnClass, ENT_QUOTES, "UTF-8") ?> Evacms_Orderdetail__payBtn js-eod-cashless-pdf"
                    data-pdf-url="<?= htmlspecialchars(str_replace("{{id}}", (string)$orderId, $cashlessPdfUrl), ENT_QUOTES, "UTF-8") ?>">
                <span class="mdi mdi-file-pdf-box" aria-hidden="true"></span>
                <span>Скачать счёт на оплату</span>
            </button>
        <?php endif; ?>

        <?php if ($automatic): ?>
            <button type="button"
                    class="<?= htmlspecialchars($primaryBtnClass, ENT_QUOTES, "UTF-8") ?> Evacms_Orderdetail__payBtn js-eod-pay-trigger"
                    data-payment="<?= htmlspecialchars($paymentCode, ENT_QUOTES, "UTF-8") ?>">
                <span><?= $paymentCode === "yookassa:sber_loan" ? "Оформить кредит" : "Оплатить заказ" ?></span>
            </button>
            <div class="Evacms_Orderdetail__formErrors js-eod-pay-errors" role="alert"></div>
        <?php endif; ?>
    <?php endif; ?>

    <?php if (!empty($props["show_yookassa_methods"]) && $allowPayment && $orderId > 0): ?>
        <div class="Evacms_Orderdetail__modal" role="dialog" aria-modal="true" aria-label="Выберите способ оплаты">
            <div class="Evacms_Orderdetail__modalBackdrop js-eod-pay-modal-close"></div>
            <div class="Evacms_Orderdetail__modalDialog">
                <div class="Evacms_Orderdetail__modalHeader">
                    <h4 class="Evacms_Orderdetail__modalTitle">Выберите способ оплаты</h4>
                    <button type="button" class="Evacms_Orderdetail__modalClose js-eod-pay-modal-close" aria-label="Закрыть">
                        <span class="mdi mdi-close" aria-hidden="true"></span>
                    </button>
                </div>

                <div class="Evacms_Orderdetail__modalBody">
                    <div class="Evacms_Orderdetail__payMethodList">
                        <?php foreach ($yookassaSubMethods as $sm): ?>
                            <button type="button"
                                    class="Evacms_Orderdetail__payMethodBtn js-eod-pay-trigger"
                                    data-payment="<?= htmlspecialchars($paymentCode, ENT_QUOTES, "UTF-8") ?>"
                                    data-sub-method="<?= htmlspecialchars($sm["code"], ENT_QUOTES, "UTF-8") ?>">
                                <span class="Evacms_Orderdetail__payMethodIcon" aria-hidden="true">
                                    <span class="mdi <?= htmlspecialchars($sm["icon"], ENT_QUOTES, "UTF-8") ?>"></span>
                                </span>
                                <span class="Evacms_Orderdetail__payMethodBody">
                                    <span class="Evacms_Orderdetail__payMethodName"><?= htmlspecialchars($sm["name"], ENT_QUOTES, "UTF-8") ?></span>
                                    <span class="Evacms_Orderdetail__payMethodDesc"><?= htmlspecialchars($sm["desc"], ENT_QUOTES, "UTF-8") ?></span>
                                </span>
                                <span class="mdi mdi-chevron-right" aria-hidden="true"></span>
                            </button>
                        <?php endforeach; ?>
                    </div>
                    <div class="Evacms_Orderdetail__formErrors js-eod-pay-errors" role="alert"></div>
                </div>

                <div class="Evacms_Orderdetail__modalFooter">
                    <button type="button" class="<?= htmlspecialchars($generalBtnClass, ENT_QUOTES, "UTF-8") ?> Evacms_Orderdetail__modalBtn js-eod-pay-modal-close">
                        <span>Отмена</span>
                    </button>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>
