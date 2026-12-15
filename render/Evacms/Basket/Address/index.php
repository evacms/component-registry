<?php
if (!defined("EVA_READY_TO_FIRE")) die();
/** @var Component $this */
/** @var array $props */

$calc = evaLink::$evaPool["_evacms_basket_calc"] ?? null;
if (!is_array($calc)) {
    $calc = \Eva\shop\Basket::create()->load()->calculateWithHandlers();
    evaLink::$evaPool["_evacms_basket_calc"] = $calc;
}

$deliveryDetail = is_array($calc["delivery"]["detail"] ?? null) ? $calc["delivery"]["detail"] : [];
$address = is_array($calc["address"] ?? null) ? $calc["address"] : [];

$needPickup = !empty($deliveryDetail["need_pickup"]);
$needAddress = !empty($deliveryDetail["need_address"]);

$useSavedAddresses = !isset($props["use_saved_addresses"]) || !empty($props["use_saved_addresses"]);
$isExtendedAddress = \Eva\Config::bool("shop.cfg.extended_address") || \Eva\Config::bool("shop.cfg.combined_address");
$dadataConfigured = !empty(\Eva\Config::get("shop.cfg.dadata.api_key"));
$useDadata = $isExtendedAddress && (!isset($props["use_dadata"]) || !empty($props["use_dadata"])) && $dadataConfigured;
$primaryBtnClass = trim((string)($props["primary_btn_class"] ?? "btnPrimary")) ?: "btnPrimary";
$secondaryBtnClass = trim((string)($props["secondary_btn_class"] ?? "btnSecondary")) ?: "btnSecondary";
$generalBtnClass = trim((string)($props["general_btn_class"] ?? "btnGeneral")) ?: "btnGeneral";

$isAuth = evaLink::getUser()->IsAuthorized();
$savedCount = 0;
if ($isAuth && $isExtendedAddress && $useSavedAddresses && $needAddress && class_exists(\Eva\GeneratedModels\ShopClientAddressBlender::class)) {
    try {
        $savedList = \Eva\GeneratedModels\ShopClientAddressBlender::create()
            ->setSelect(["id"])
            ->addImprovedWhere([\Eva\Sql\Where::field("owner")->eq((int)evaLink::getUserModel()->getIdValue())])
            ->getModelList();
        $savedCount = $savedList->getLength();
    } catch (\Throwable $e) {
        $savedCount = 0;
    }
}

$this->appendProps(["saved_address_count" => $savedCount]);

$showManualFields = !$useDadata
    || ((!empty($address["post_street"]) || !empty($props["manual_address"])) && empty($props["use_dadata_mode"]));
$initialSig = json_encode([
    "delivery_id"  => (int)($deliveryDetail["id"] ?? 0),
    "need_address" => !empty($deliveryDetail["need_address"]) ? 1 : 0,
    "need_pickup"  => !empty($deliveryDetail["need_pickup"]) ? 1 : 0,
    "address_id"   => (int)($address["address_id"] ?? 0),
], JSON_UNESCAPED_UNICODE);
?>
<div id="<?= $this->getId() ?>" class="Evacms_Basket__addressWrap<?= (!$needPickup && !$needAddress) ? " is-empty" : "" ?>" data-initial-sig="<?= htmlspecialchars((string)$initialSig, ENT_QUOTES, "UTF-8") ?>">
    <?php if ($needPickup): ?>
        <section class="Evacms_Basket__card">
            <?php Component::create("evacms-basket-delivery-pickup")->setProps([
                "primary_btn_class"   => $primaryBtnClass,
                "secondary_btn_class" => $secondaryBtnClass,
            ])->render(); ?>
        </section>
    <?php endif; ?>

    <?php if ($needAddress): ?>
        <section class="Evacms_Basket__card Evacms_Basket__address">
            <div class="Evacms_Basket__cardHeader">
                <h3 class="Evacms_Basket__cardTitle">Адрес доставки</h3>
                <?php if ($isAuth && $useSavedAddresses && $savedCount === 0): ?>
                    <button type="button" class="Evacms_Basket__linkBtn js-eb-add-saved-address">Сохранить в адреса</button>
                <?php endif; ?>
            </div>

            <?php if ($isAuth && $useSavedAddresses && $savedCount > 0): ?>
                <?php if (!empty($address["address_id"])): ?>
                    <div class="Evacms_Basket__selectedCard">
                        <div class="Evacms_Basket__selectedIcon" aria-hidden="true">
                            <span class="mdi mdi-map-marker-outline"></span>
                        </div>
                        <div class="Evacms_Basket__selectedBody">
                            <?php if (!empty($address["formatted"]["short"])): ?>
                                <div class="Evacms_Basket__selectedTitle"><?= htmlspecialchars((string)$address["formatted"]["short"], ENT_QUOTES, "UTF-8") ?></div>
                            <?php endif; ?>
                            <?php if (!empty($address["formatted"]["full"])): ?>
                                <div class="Evacms_Basket__selectedDesc"><?= htmlspecialchars((string)$address["formatted"]["full"], ENT_QUOTES, "UTF-8") ?></div>
                            <?php endif; ?>
                        </div>
                        <button type="button" class="Evacms_Basket__linkBtn js-eb-show-address-selector">Изменить</button>
                    </div>
                <?php else: ?>
                    <button type="button" class="<?= htmlspecialchars($secondaryBtnClass, ENT_QUOTES, "UTF-8") ?> Evacms_Basket__chooseBtn js-eb-show-address-selector">
                        <span class="mdi mdi-map-marker-outline" aria-hidden="true"></span>
                        <span>Выбрать адрес доставки</span>
                    </button>
                <?php endif; ?>
            <?php elseif (!$isExtendedAddress): ?>
                <div class="Evacms_Basket__formGrid">
                    <div class="Evacms_Basket__field is-full">
                        <label class="Evacms_Basket__label">Адрес доставки</label>
                        <input type="text"
                               class="Evacms_Basket__input"
                               data-basket-field-name="address.address"
                               placeholder="Город, улица, дом, квартира"
                               value="<?= htmlspecialchars((string)($address["address"] ?? ($address["post_country"] ?? "")), ENT_QUOTES, "UTF-8") ?>" />
                    </div>
                </div>
            <?php else: ?>
                <?php if ($showManualFields): ?>
                    <div class="Evacms_Basket__formGrid">
                        <div class="Evacms_Basket__field is-short">
                            <label class="Evacms_Basket__label">Индекс</label>
                            <input type="text" class="Evacms_Basket__input" data-basket-field-name="address.post_index" value="<?= htmlspecialchars((string)($address["post_index"] ?? ""), ENT_QUOTES, "UTF-8") ?>" />
                        </div>
                        <div class="Evacms_Basket__field">
                            <label class="Evacms_Basket__label">Город</label>
                            <input type="text" class="Evacms_Basket__input" data-basket-field-name="address.post_town" value="<?= htmlspecialchars((string)($address["post_town"] ?? ""), ENT_QUOTES, "UTF-8") ?>" />
                        </div>
                        <div class="Evacms_Basket__field">
                            <label class="Evacms_Basket__label">Улица</label>
                            <input type="text" class="Evacms_Basket__input" data-basket-field-name="address.post_street" value="<?= htmlspecialchars((string)($address["post_street"] ?? ""), ENT_QUOTES, "UTF-8") ?>" />
                        </div>
                    </div>
                    <div class="Evacms_Basket__formGrid is-compact">
                        <div class="Evacms_Basket__field">
                            <label class="Evacms_Basket__label">Дом</label>
                            <input type="text" class="Evacms_Basket__input" data-basket-field-name="address.post_house" value="<?= htmlspecialchars((string)($address["post_house"] ?? ""), ENT_QUOTES, "UTF-8") ?>" />
                        </div>
                        <div class="Evacms_Basket__field">
                            <label class="Evacms_Basket__label">Корпус</label>
                            <input type="text" class="Evacms_Basket__input" data-basket-field-name="address.post_housing" value="<?= htmlspecialchars((string)($address["post_housing"] ?? ""), ENT_QUOTES, "UTF-8") ?>" />
                        </div>
                        <div class="Evacms_Basket__field">
                            <label class="Evacms_Basket__label">Строение</label>
                            <input type="text" class="Evacms_Basket__input" data-basket-field-name="address.post_building" value="<?= htmlspecialchars((string)($address["post_building"] ?? ""), ENT_QUOTES, "UTF-8") ?>" />
                        </div>
                        <div class="Evacms_Basket__field">
                            <label class="Evacms_Basket__label">Кв.</label>
                            <input type="text" class="Evacms_Basket__input" data-basket-field-name="address.post_flat" value="<?= htmlspecialchars((string)($address["post_flat"] ?? ""), ENT_QUOTES, "UTF-8") ?>" />
                        </div>
                        <div class="Evacms_Basket__field">
                            <label class="Evacms_Basket__label">Офис</label>
                            <input type="text" class="Evacms_Basket__input" data-basket-field-name="address.post_office" value="<?= htmlspecialchars((string)($address["post_office"] ?? ""), ENT_QUOTES, "UTF-8") ?>" />
                        </div>
                        <div class="Evacms_Basket__field">
                            <label class="Evacms_Basket__label">Подъезд</label>
                            <input type="text" class="Evacms_Basket__input" data-basket-field-name="address.post_entrance" value="<?= htmlspecialchars((string)($address["post_entrance"] ?? ""), ENT_QUOTES, "UTF-8") ?>" />
                        </div>
                        <div class="Evacms_Basket__field">
                            <label class="Evacms_Basket__label">Этаж</label>
                            <input type="text" class="Evacms_Basket__input" data-basket-field-name="address.post_floor" value="<?= htmlspecialchars((string)($address["post_floor"] ?? ""), ENT_QUOTES, "UTF-8") ?>" />
                        </div>
                    </div>
                    <?php if ($useDadata): ?>
                        <div class="Evacms_Basket__inlineAction">
                            <button type="button" class="Evacms_Basket__linkBtn js-eb-use-dadata">Найти другой адрес с автоподстановкой</button>
                        </div>
                    <?php endif; ?>
                <?php else: ?>
                    <?php Component::create("evacms-basket-delivery-dadata")->setProps([
                        "general_btn_class" => $generalBtnClass,
                    ])->render(); ?>
                <?php endif; ?>
            <?php endif; ?>

            <?php if ($isAuth && $useSavedAddresses): ?>
                <?php if (!empty($props["show_address_editor"])): ?>
                    <?php Component::create("evacms-basket-address-editor")->setProps([
                        "address_id"          => (int)($props["edit_address_id"] ?? 0),
                        "hide_autocomplete"   => (!empty($props["edit_address_id"]) || !$useDadata) ? 1 : 0,
                        "use_dadata"          => $useDadata,
                        "primary_btn_class"   => $primaryBtnClass,
                        "general_btn_class"   => $generalBtnClass,
                    ])->render(); ?>
                <?php elseif (!empty($props["show_address_selector"])): ?>
                    <?php Component::create("evacms-basket-address-selector")->setProps([
                        "selected_id"         => (int)($props["force_select_address"] ?: ($address["address_id"] ?? 0)),
                        "primary_btn_class"   => $primaryBtnClass,
                        "secondary_btn_class" => $secondaryBtnClass,
                    ])->render(); ?>
                <?php endif; ?>
            <?php endif; ?>
        </section>
    <?php endif; ?>
</div>
