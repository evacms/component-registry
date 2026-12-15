<?php
if (!defined("EVA_READY_TO_FIRE")) die();
/** @var Component $this */
/** @var array $props */

$calc = evaLink::$evaPool["_evacms_basket_calc"] ?? null;
if (!is_array($calc)) {
    $calc = \Eva\shop\Basket::create()->load()->calculateWithHandlers();
    evaLink::$evaPool["_evacms_basket_calc"] = $calc;
}

$buyer = is_array($calc["buyer"] ?? null) ? $calc["buyer"] : [];
$recipient = is_array($calc["recipient"] ?? null) ? $calc["recipient"] : [];

$showRecipient = !isset($props["show_recipient"]) || !empty($props["show_recipient"]);
$showLegal = !isset($props["show_legal"]) || !empty($props["show_legal"]);
$useDadata = (!isset($props["use_dadata"]) || !empty($props["use_dadata"])) && !empty(\Eva\Config::get("shop.cfg.dadata.api_key"));
$primaryBtnClass = trim((string)($props["primary_btn_class"] ?? "btnPrimary")) ?: "btnPrimary";
$secondaryBtnClass = trim((string)($props["secondary_btn_class"] ?? "btnSecondary")) ?: "btnSecondary";
$generalBtnClass = trim((string)($props["general_btn_class"] ?? "btnGeneral")) ?: "btnGeneral";

$isAuth = evaLink::getUser()->IsAuthorized();
$userId = $isAuth ? (int)evaLink::getUserModel()->getIdValue() : 0;

$fname = "";
$tel = "";
$email = "";
$canShrink = false;
$buyerModel = null;
$haveLegal = false;
$recipientsCount = 0;

if ($isAuth) {
    $fname = trim((string)evaLink::getUserModel()->getFirstnameValue());
    $tel = trim((string)evaLink::getUserModel()->getTelValue());
    $email = trim((string)evaLink::getUserModel()->getEmailValue());

    if ($fname === "" && !empty($buyer["fio"])) {
        $fname = (string)$buyer["fio"];
    }
    if ($tel === "" && !empty($buyer["tel"])) {
        $tel = (string)$buyer["tel"];
    }
    if ($email === "" && !empty($buyer["email"])) {
        $email = (string)$buyer["email"];
    }
    if ($fname !== "" && $tel !== "" && $email !== "") {
        $canShrink = true;
    }

    if ($showLegal && class_exists(\Eva\GeneratedModels\ShopBuyerBlender::class)) {
        try {
            if (!empty($buyer["buyer_id"])) {
                $buyerModel = \Eva\GeneratedModels\ShopBuyerBlender::create()
                    ->addImprovedWhere([\Eva\Sql\Where::field("owner")->eq($userId)])
                    ->getModelById((int)$buyer["buyer_id"]);
            }
            $firstLegal = \Eva\GeneratedModels\ShopBuyerBlender::create()
                ->setSelect(["id"])
                ->addImprovedWhere([\Eva\Sql\Where::field("owner")->eq($userId)])
                ->getModelFirst();
            $haveLegal = !empty($firstLegal);
        } catch (\Throwable $e) {
            $buyerModel = null;
            $haveLegal = false;
        }
    }

    if ($showRecipient && class_exists(\Eva\GeneratedModels\ShopRecipientBlender::class)) {
        try {
            $recipientsCount = \Eva\GeneratedModels\ShopRecipientBlender::create()
                ->setSelect(["id"])
                ->addImprovedWhere([\Eva\Sql\Where::field("owner")->eq($userId)])
                ->getModelList()
                ->getLength();
        } catch (\Throwable $e) {
            $recipientsCount = 0;
        }
    }
}

$curFio = (string)($buyer["fio"] ?? $fname);
$curTel = (string)($buyer["tel"] ?? $tel);
$curEmail = (string)($buyer["email"] ?? $email);

$guestClientType = trim((string)($props["guest_client_type"] ?? ""));
if ($guestClientType === "") {
    $guestClientType = (($buyer["client_type"] ?? "") === "legal" || !empty($buyer["legal_inn"])) ? "legal" : "individual";
}
$recipientNotMe = !empty($recipient["recipient_not_me"]);
$buyerInitialSig = json_encode([
    "buyer_id"         => (int)($buyer["buyer_id"] ?? 0),
    "client_type"      => (string)($buyer["client_type"] ?? ""),
    "recipient_not_me" => $recipientNotMe ? 1 : 0,
    "recipient_id"     => (int)($recipient["recipient_id"] ?? 0),
], JSON_UNESCAPED_UNICODE);
?>
<section id="<?= $this->getId() ?>" class="Evacms_Basket__card Evacms_Basket__buyer" data-use-dadata="<?= $useDadata ? "1" : "0" ?>" data-initial-sig="<?= htmlspecialchars((string)$buyerInitialSig, ENT_QUOTES, "UTF-8") ?>">
    <div class="Evacms_Basket__cardHeader">
        <h3 class="Evacms_Basket__cardTitle">Покупатель</h3>
        <?php if ($isAuth && $showLegal && !$haveLegal && empty($props["force_form"])): ?>
            <button type="button" class="Evacms_Basket__linkBtn js-eb-add-legal">Оформить на юр. лицо</button>
        <?php endif; ?>
    </div>

    <?php if ($isAuth && $canShrink && empty($props["force_form"])): ?>
        <div class="Evacms_Basket__selectedCard">
            <div class="Evacms_Basket__selectedIcon" aria-hidden="true">
                <span class="mdi <?= $buyerModel ? "mdi-domain" : "mdi-account-outline" ?>"></span>
            </div>
            <div class="Evacms_Basket__selectedBody">
                <?php if ($buyerModel && $buyerModel->getLegalEntityModel()): ?>
                    <div class="Evacms_Basket__selectedTitle"><?= htmlspecialchars((string)$buyerModel->getLegalEntityModel()->getNameValue(), ENT_QUOTES, "UTF-8") ?></div>
                    <?php if ($buyerModel->getLegalEntityModel()->getInnValue()): ?>
                        <div class="Evacms_Basket__selectedDesc">ИНН: <?= htmlspecialchars((string)$buyerModel->getLegalEntityModel()->getInnValue(), ENT_QUOTES, "UTF-8") ?></div>
                    <?php endif; ?>
                    <?php if ($buyerModel->getLegalEntityModel()->getBankNameValue()): ?>
                        <div class="Evacms_Basket__selectedMeta"><?= htmlspecialchars((string)$buyerModel->getLegalEntityModel()->getBankNameValue(), ENT_QUOTES, "UTF-8") ?></div>
                    <?php endif; ?>
                    <div class="Evacms_Basket__selectedMeta">
                        <?= htmlspecialchars($curFio, ENT_QUOTES, "UTF-8") ?>
                        <?php if ($curEmail !== "" || $curTel !== ""): ?>
                            · <?= htmlspecialchars(trim($curEmail . ($curEmail && $curTel ? " / " : "") . $curTel), ENT_QUOTES, "UTF-8") ?>
                        <?php endif; ?>
                    </div>
                <?php else: ?>
                    <div class="Evacms_Basket__selectedTitle"><?= htmlspecialchars($curFio, ENT_QUOTES, "UTF-8") ?></div>
                    <?php if ($curEmail !== ""): ?>
                        <div class="Evacms_Basket__selectedDesc"><?= htmlspecialchars($curEmail, ENT_QUOTES, "UTF-8") ?></div>
                    <?php endif; ?>
                    <?php if ($curTel !== ""): ?>
                        <div class="Evacms_Basket__selectedMeta"><?= htmlspecialchars($curTel, ENT_QUOTES, "UTF-8") ?></div>
                    <?php endif; ?>
                <?php endif; ?>
            </div>
            <?php if ($showLegal && $haveLegal): ?>
                <button type="button" class="Evacms_Basket__linkBtn js-eb-show-legal-selector">Изменить</button>
            <?php else: ?>
                <button type="button" class="Evacms_Basket__linkBtn js-eb-show-buyer-form">Изменить</button>
            <?php endif; ?>
        </div>
    <?php else: ?>
        <?php if (!$isAuth && $showLegal): ?>
            <div class="Evacms_Basket__segmented" role="tablist" aria-label="Тип покупателя">
                <button type="button"
                        role="tab"
                        aria-selected="<?= $guestClientType !== "legal" ? "true" : "false" ?>"
                        class="Evacms_Basket__segmentedItem js-eb-client-type<?= $guestClientType !== "legal" ? " is-active" : "" ?>"
                        data-client-type="individual">
                    Физическое лицо
                </button>
                <button type="button"
                        role="tab"
                        aria-selected="<?= $guestClientType === "legal" ? "true" : "false" ?>"
                        class="Evacms_Basket__segmentedItem js-eb-client-type<?= $guestClientType === "legal" ? " is-active" : "" ?>"
                        data-client-type="legal">
                    Юридическое лицо
                </button>
            </div>
        <?php endif; ?>

        <div class="Evacms_Basket__formGrid">
            <div class="Evacms_Basket__field is-full">
                <label class="Evacms_Basket__label">ФИО покупателя <span class="Evacms_Basket__req">*</span></label>
                <input type="text"
                       class="Evacms_Basket__input"
                       data-basket-field-name="buyer.fio"
                       placeholder="Иванов Иван Иванович"
                       value="<?= htmlspecialchars($curFio, ENT_QUOTES, "UTF-8") ?>" />
            </div>
            <div class="Evacms_Basket__field">
                <label class="Evacms_Basket__label">Телефон <span class="Evacms_Basket__req">*</span></label>
                <input type="tel"
                       class="Evacms_Basket__input"
                       data-basket-field-name="buyer.tel"
                       placeholder="+7 (999) 000-00-00"
                       value="<?= htmlspecialchars($curTel, ENT_QUOTES, "UTF-8") ?>" />
            </div>
            <div class="Evacms_Basket__field">
                <label class="Evacms_Basket__label">E-mail <span class="Evacms_Basket__req">*</span></label>
                <input type="email"
                       class="Evacms_Basket__input"
                       data-basket-field-name="buyer.email"
                       placeholder="name@example.com"
                       value="<?= htmlspecialchars($curEmail, ENT_QUOTES, "UTF-8") ?>" />
            </div>
        </div>

        <?php if (!$isAuth && $showLegal && $guestClientType === "legal"): ?>
            <div class="Evacms_Basket__subSection">
                <div class="Evacms_Basket__subTitle">Реквизиты организации</div>
                <div class="Evacms_Basket__formGrid">
                    <div class="Evacms_Basket__field">
                        <label class="Evacms_Basket__label">ИНН <span class="Evacms_Basket__req">*</span></label>
                        <input type="text"
                               class="Evacms_Basket__input js-eb-guest-inn"
                               data-basket-field-name="buyer.legal_inn"
                               value="<?= htmlspecialchars((string)($buyer["legal_inn"] ?? ""), ENT_QUOTES, "UTF-8") ?>" />
                    </div>
                    <div class="Evacms_Basket__field">
                        <label class="Evacms_Basket__label">КПП</label>
                        <input type="text"
                               class="Evacms_Basket__input js-eb-guest-kpp"
                               data-basket-field-name="buyer.legal_kpp"
                               value="<?= htmlspecialchars((string)($buyer["legal_kpp"] ?? ""), ENT_QUOTES, "UTF-8") ?>" />
                    </div>
                    <div class="Evacms_Basket__field">
                        <label class="Evacms_Basket__label">ОГРН</label>
                        <input type="text"
                               class="Evacms_Basket__input js-eb-guest-ogrn"
                               data-basket-field-name="buyer.legal_ogrn"
                               value="<?= htmlspecialchars((string)($buyer["legal_ogrn"] ?? ""), ENT_QUOTES, "UTF-8") ?>" />
                    </div>
                    <div class="Evacms_Basket__field">
                        <label class="Evacms_Basket__label">Название организации</label>
                        <input type="text"
                               class="Evacms_Basket__input js-eb-guest-legal-name"
                               data-basket-field-name="buyer.legal_name"
                               value="<?= htmlspecialchars((string)($buyer["legal_name"] ?? ""), ENT_QUOTES, "UTF-8") ?>" />
                    </div>
                    <div class="Evacms_Basket__field is-full">
                        <label class="Evacms_Basket__label">Юридический адрес</label>
                        <input type="text"
                               class="Evacms_Basket__input"
                               data-basket-field-name="buyer.legal_address"
                               value="<?= htmlspecialchars((string)($buyer["legal_address"] ?? ""), ENT_QUOTES, "UTF-8") ?>" />
                    </div>
                    <div class="Evacms_Basket__field">
                        <label class="Evacms_Basket__label">Расчётный счёт <span class="Evacms_Basket__req">*</span></label>
                        <input type="text"
                               class="Evacms_Basket__input"
                               data-basket-field-name="buyer.legal_rs"
                               value="<?= htmlspecialchars((string)($buyer["legal_rs"] ?? ""), ENT_QUOTES, "UTF-8") ?>" />
                    </div>
                    <div class="Evacms_Basket__field">
                        <label class="Evacms_Basket__label">БИК <span class="Evacms_Basket__req">*</span></label>
                        <input type="text"
                               class="Evacms_Basket__input js-eb-guest-bik"
                               data-basket-field-name="buyer.legal_bank_bik"
                               value="<?= htmlspecialchars((string)($buyer["legal_bank_bik"] ?? ""), ENT_QUOTES, "UTF-8") ?>" />
                    </div>
                    <div class="Evacms_Basket__field">
                        <label class="Evacms_Basket__label">Корр. счёт</label>
                        <input type="text"
                               class="Evacms_Basket__input js-eb-guest-ks"
                               data-basket-field-name="buyer.legal_bank_ks"
                               value="<?= htmlspecialchars((string)($buyer["legal_bank_ks"] ?? ""), ENT_QUOTES, "UTF-8") ?>" />
                    </div>
                    <div class="Evacms_Basket__field">
                        <label class="Evacms_Basket__label">Название банка</label>
                        <input type="text"
                               class="Evacms_Basket__input js-eb-guest-bank-name"
                               data-basket-field-name="buyer.legal_bank_name"
                               value="<?= htmlspecialchars((string)($buyer["legal_bank_name"] ?? ""), ENT_QUOTES, "UTF-8") ?>" />
                    </div>
                </div>
            </div>
        <?php endif; ?>
    <?php endif; ?>

    <?php if ($showRecipient): ?>
        <div class="Evacms_Basket__checkboxRow">
            <label class="Evacms_Basket__checkboxLabel">
                <input type="checkbox"
                       data-basket-field-name="recipient.recipient_not_me"
                       <?= $recipientNotMe ? "checked" : "" ?> />
                <span></span>
                <span class="Evacms_Basket__checkboxText">Получатель — другой человек</span>
            </label>
        </div>

        <?php if ($recipientNotMe): ?>
            <div class="Evacms_Basket__subSection">
                <div class="Evacms_Basket__subTitle">Получатель заказа</div>
                <?php if ($isAuth && $recipientsCount > 0 && !empty($recipient["fio"])): ?>
                    <div class="Evacms_Basket__selectedCard">
                        <div class="Evacms_Basket__selectedIcon" aria-hidden="true">
                            <span class="mdi mdi-account-arrow-right-outline"></span>
                        </div>
                        <div class="Evacms_Basket__selectedBody">
                            <div class="Evacms_Basket__selectedTitle"><?= htmlspecialchars((string)$recipient["fio"], ENT_QUOTES, "UTF-8") ?></div>
                            <?php if (!empty($recipient["tel"])): ?>
                                <div class="Evacms_Basket__selectedDesc"><?= htmlspecialchars((string)$recipient["tel"], ENT_QUOTES, "UTF-8") ?></div>
                            <?php endif; ?>
                            <?php if (!empty($recipient["email"])): ?>
                                <div class="Evacms_Basket__selectedMeta"><?= htmlspecialchars((string)$recipient["email"], ENT_QUOTES, "UTF-8") ?></div>
                            <?php endif; ?>
                        </div>
                        <button type="button" class="Evacms_Basket__linkBtn js-eb-show-recipient-selector">Изменить</button>
                    </div>
                <?php elseif ($isAuth && $recipientsCount > 0): ?>
                    <button type="button" class="<?= htmlspecialchars($secondaryBtnClass, ENT_QUOTES, "UTF-8") ?> Evacms_Basket__chooseBtn js-eb-show-recipient-selector">
                        <span class="mdi mdi-account-plus-outline" aria-hidden="true"></span>
                        <span>Выбрать получателя</span>
                    </button>
                <?php else: ?>
                    <div class="Evacms_Basket__formGrid">
                        <div class="Evacms_Basket__field is-full">
                            <label class="Evacms_Basket__label">ФИО получателя <span class="Evacms_Basket__req">*</span></label>
                            <input type="text"
                                   class="Evacms_Basket__input"
                                   data-basket-field-name="recipient.fio"
                                   placeholder="Петров Пётр Петрович"
                                   value="<?= htmlspecialchars((string)($recipient["fio"] ?? ""), ENT_QUOTES, "UTF-8") ?>" />
                        </div>
                        <div class="Evacms_Basket__field">
                            <label class="Evacms_Basket__label">Телефон получателя <span class="Evacms_Basket__req">*</span></label>
                            <input type="tel"
                                   class="Evacms_Basket__input"
                                   data-basket-field-name="recipient.tel"
                                   placeholder="+7 (999) 000-00-00"
                                   value="<?= htmlspecialchars((string)($recipient["tel"] ?? ""), ENT_QUOTES, "UTF-8") ?>" />
                        </div>
                        <div class="Evacms_Basket__field">
                            <label class="Evacms_Basket__label">E-mail получателя</label>
                            <input type="email"
                                   class="Evacms_Basket__input"
                                   data-basket-field-name="recipient.email"
                                   placeholder="recipient@example.com"
                                   value="<?= htmlspecialchars((string)($recipient["email"] ?? ""), ENT_QUOTES, "UTF-8") ?>" />
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    <?php endif; ?>

    <?php if ($isAuth && $showRecipient): ?>
        <?php if (!empty($props["show_recipient_editor"])): ?>
            <?php Component::create("evacms-basket-buyer-recipienteditor")->setProps([
                "item_id"             => (int)($props["recipient_id"] ?? 0),
                "primary_btn_class"   => $primaryBtnClass,
                "secondary_btn_class" => $secondaryBtnClass,
            ])->render(); ?>
        <?php elseif (!empty($props["show_recipient_selector"])): ?>
            <?php Component::create("evacms-basket-buyer-recipientselector")->setProps([
                "selected_id"         => (int)($props["force_recipient_select"] ?: ($recipient["recipient_id"] ?? 0)),
                "primary_btn_class"   => $primaryBtnClass,
                "secondary_btn_class" => $secondaryBtnClass,
            ])->render(); ?>
        <?php endif; ?>
    <?php endif; ?>

    <?php if ($isAuth && $showLegal): ?>
        <?php if (!empty($props["show_legal_editor"])): ?>
            <?php Component::create("evacms-basket-buyer-legaleditor")->setProps([
                "item_id"             => (int)($props["legal_id"] ?? 0),
                "use_dadata"          => $useDadata,
                "primary_btn_class"   => $primaryBtnClass,
                "secondary_btn_class" => $secondaryBtnClass,
            ])->render(); ?>
        <?php elseif (!empty($props["show_legal_selector"])): ?>
            <?php Component::create("evacms-basket-buyer-legalselector")->setProps([
                "selected_id"         => (int)($props["force_legal_select"] ?: ($buyer["buyer_id"] ?? 0)),
                "buyer_fio"           => $curFio,
                "buyer_email"         => $curEmail,
                "buyer_tel"           => $curTel,
                "primary_btn_class"   => $primaryBtnClass,
                "secondary_btn_class" => $secondaryBtnClass,
            ])->render(); ?>
        <?php endif; ?>
    <?php endif; ?>
</section>
