<?php
if (!defined("EVA_READY_TO_FIRE")) die();
/** @var Component $this */
/** @var array $props */

$addressId = (int)($props["address_id"] ?? 0);
$userId = evaLink::getUser()->IsAuthorized() ? (int)evaLink::getUserModel()->getIdValue() : 0;
$useDadata = !empty($props["use_dadata"]);
$hideAutocomplete = !empty($props["hide_autocomplete"]) || !$useDadata;
$primaryBtnClass = trim((string)($props["primary_btn_class"] ?? "btnPrimary")) ?: "btnPrimary";
$generalBtnClass = trim((string)($props["general_btn_class"] ?? "btnGeneral")) ?: "btnGeneral";

$addrModel = null;
if ($addressId > 0 && $userId > 0 && class_exists(\Eva\GeneratedModels\ShopClientAddressBlender::class)) {
    try {
        $addrModel = \Eva\GeneratedModels\ShopClientAddressBlender::create()
            ->addImprovedWhere([\Eva\Sql\Where::field("owner")->eq($userId)])
            ->getModelById($addressId);
    } catch (\Throwable $e) {
        $addrModel = null;
    }
}

$am = $addrModel ? $addrModel->getAddressModel() : null;
$curData = is_array($props["cur_data"] ?? null) ? $props["cur_data"] : [];
$val = function (string $key, string $fallback = "") use ($curData): string {
    if (array_key_exists($key, $curData)) {
        return (string)$curData[$key];
    }
    return $fallback;
};

$fields = [
    "post_index"    => $val("post_index", $am ? (string)$am->getIndexValue() : ""),
    "post_town"     => $val("post_town", $am ? (string)$am->getTownValue() : ""),
    "post_street"   => $val("post_street", $am ? (string)$am->getStreetValue() : ""),
    "post_house"    => $val("post_house", $am ? (string)$am->getHouseValue() : ""),
    "post_housing"  => $val("post_housing", $am ? (string)$am->getHousingValue() : ""),
    "post_building" => $val("post_building", $am ? (string)$am->getBuildingValue() : ""),
    "post_flat"     => $val("post_flat", $am ? (string)$am->getFlatValue() : ""),
    "post_office"   => $val("post_office", $am ? (string)$am->getOfficeValue() : ""),
    "post_entrance" => $val("post_entrance", $am ? (string)$am->getEntranceValue() : ""),
    "post_floor"    => $val("post_floor", $am ? (string)$am->getFloorValue() : ""),
    "post_map_lat"  => $val("post_map_lat", ($am && $am->getMap()) ? (string)$am->getMap()->getLat() : ""),
    "post_map_lng"  => $val("post_map_lng", ($am && $am->getMap()) ? (string)$am->getMap()->getLng() : ""),
    "comments"      => $val("comments", $addrModel ? (string)$addrModel->getCommentValue() : ""),
];

$this->appendProps([
    "cur_data" => $fields,
    "user_id"  => $userId,
]);
?>
<div id="<?= $this->getId() ?>" class="Evacms_Basket__modal" role="dialog" aria-modal="true" aria-label="<?= $addressId ? "Редактирование адреса" : "Новый адрес" ?>">
    <div class="Evacms_Basket__modalBackdrop js-eb-ae-cancel"></div>
    <div class="Evacms_Basket__modalDialog is-wide">
        <div class="Evacms_Basket__modalHeader">
            <h4 class="Evacms_Basket__modalTitle"><?= $addressId ? "Редактировать адрес" : "Новый адрес" ?></h4>
            <button type="button" class="Evacms_Basket__modalClose js-eb-ae-cancel" aria-label="Закрыть">
                <span class="mdi mdi-close" aria-hidden="true"></span>
            </button>
        </div>

        <div class="Evacms_Basket__modalBody">
            <?php if (!$hideAutocomplete): ?>
                <div class="Evacms_Basket__dadataModalBox">
                    <label class="Evacms_Basket__label">Адрес <span class="Evacms_Basket__req">*</span></label>
                    <?php Component::create("evacms-basket-delivery-dadata")->setProps([
                        "general_btn_class" => $generalBtnClass,
                    ])->render(); ?>
                </div>
            <?php else: ?>
                <div class="Evacms_Basket__formGrid">
                    <div class="Evacms_Basket__field is-short">
                        <label class="Evacms_Basket__label">Индекс <span class="Evacms_Basket__req">*</span></label>
                        <input type="text" class="Evacms_Basket__input js-eb-ae-field" data-key="post_index" value="<?= htmlspecialchars($fields["post_index"], ENT_QUOTES, "UTF-8") ?>" />
                    </div>
                    <div class="Evacms_Basket__field">
                        <label class="Evacms_Basket__label">Город <span class="Evacms_Basket__req">*</span></label>
                        <input type="text" class="Evacms_Basket__input js-eb-ae-field" data-key="post_town" value="<?= htmlspecialchars($fields["post_town"], ENT_QUOTES, "UTF-8") ?>" />
                    </div>
                    <div class="Evacms_Basket__field">
                        <label class="Evacms_Basket__label">Улица <span class="Evacms_Basket__req">*</span></label>
                        <input type="text" class="Evacms_Basket__input js-eb-ae-field" data-key="post_street" value="<?= htmlspecialchars($fields["post_street"], ENT_QUOTES, "UTF-8") ?>" />
                    </div>
                </div>
                <div class="Evacms_Basket__formGrid is-compact">
                    <div class="Evacms_Basket__field">
                        <label class="Evacms_Basket__label">Дом <span class="Evacms_Basket__req">*</span></label>
                        <input type="text" class="Evacms_Basket__input js-eb-ae-field" data-key="post_house" value="<?= htmlspecialchars($fields["post_house"], ENT_QUOTES, "UTF-8") ?>" />
                    </div>
                    <div class="Evacms_Basket__field">
                        <label class="Evacms_Basket__label">Корпус</label>
                        <input type="text" class="Evacms_Basket__input js-eb-ae-field" data-key="post_housing" value="<?= htmlspecialchars($fields["post_housing"], ENT_QUOTES, "UTF-8") ?>" />
                    </div>
                    <div class="Evacms_Basket__field">
                        <label class="Evacms_Basket__label">Стр.</label>
                        <input type="text" class="Evacms_Basket__input js-eb-ae-field" data-key="post_building" value="<?= htmlspecialchars($fields["post_building"], ENT_QUOTES, "UTF-8") ?>" />
                    </div>
                    <div class="Evacms_Basket__field">
                        <label class="Evacms_Basket__label">Кв.</label>
                        <input type="text" class="Evacms_Basket__input js-eb-ae-field" data-key="post_flat" value="<?= htmlspecialchars($fields["post_flat"], ENT_QUOTES, "UTF-8") ?>" />
                    </div>
                    <div class="Evacms_Basket__field">
                        <label class="Evacms_Basket__label">Офис</label>
                        <input type="text" class="Evacms_Basket__input js-eb-ae-field" data-key="post_office" value="<?= htmlspecialchars($fields["post_office"], ENT_QUOTES, "UTF-8") ?>" />
                    </div>
                    <div class="Evacms_Basket__field">
                        <label class="Evacms_Basket__label">Подъезд</label>
                        <input type="text" class="Evacms_Basket__input js-eb-ae-field" data-key="post_entrance" value="<?= htmlspecialchars($fields["post_entrance"], ENT_QUOTES, "UTF-8") ?>" />
                    </div>
                    <div class="Evacms_Basket__field">
                        <label class="Evacms_Basket__label">Этаж</label>
                        <input type="text" class="Evacms_Basket__input js-eb-ae-field" data-key="post_floor" value="<?= htmlspecialchars($fields["post_floor"], ENT_QUOTES, "UTF-8") ?>" />
                    </div>
                    <div class="Evacms_Basket__field is-full">
                        <label class="Evacms_Basket__label">Комментарий для курьера</label>
                        <textarea class="Evacms_Basket__textarea js-eb-ae-field" data-key="comments" rows="2"><?= htmlspecialchars($fields["comments"], ENT_QUOTES, "UTF-8") ?></textarea>
                    </div>
                </div>
                <?php if ($useDadata): ?>
                    <div class="Evacms_Basket__inlineAction">
                        <button type="button" class="Evacms_Basket__linkBtn js-eb-ae-other">Найти другой адрес с автоподстановкой</button>
                    </div>
                <?php endif; ?>
            <?php endif; ?>
            <div class="Evacms_Basket__formErrors js-eb-ae-errors" role="alert"></div>
        </div>

        <div class="Evacms_Basket__modalFooter">
            <?php if ($addressId > 0): ?>
                <button type="button" class="Evacms_Basket__dangerLink js-eb-ae-delete" data-id="<?= $addressId ?>">Удалить адрес</button>
            <?php endif; ?>
            <div class="Evacms_Basket__modalFooterRight">
                <button type="button" class="Evacms_Basket__linkBtn js-eb-ae-cancel">Отмена</button>
                <?php if ($hideAutocomplete): ?>
                    <button type="button" class="<?= htmlspecialchars($primaryBtnClass, ENT_QUOTES, "UTF-8") ?> js-eb-ae-save">
                        <span>Сохранить</span>
                    </button>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
