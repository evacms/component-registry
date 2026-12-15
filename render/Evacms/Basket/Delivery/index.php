<?php
if (!defined("EVA_READY_TO_FIRE")) die();
/** @var Component $this */
/** @var array $props */

$calc = evaLink::$evaPool["_evacms_basket_calc"] ?? null;
if (!is_array($calc)) {
    $calc = \Eva\shop\Basket::create()->load()->calculateWithHandlers();
    evaLink::$evaPool["_evacms_basket_calc"] = $calc;
}

$currency = trim((string)($props["currency"] ?? "")) ?: (string)($calc["currency"] ?? "RUB");
$selectedId = (int)($calc["delivery"]["structure"]["id"] ?? 0);
$hasAddressSelected = !empty($calc["address"]["address_id"]) || !empty($calc["address"]["post_town"]);

$filteredList = [];
if (!empty($calc["delivery"]["list"]) && is_array($calc["delivery"]["list"])) {
    foreach ($calc["delivery"]["list"] as $item) {
        if (!empty($item["available"]) || !empty($item["need_address"])) {
            $filteredList[] = $item;
        }
    }
}
?>
<section id="<?= $this->getId() ?>" class="Evacms_Basket__card Evacms_Basket__delivery">
    <div class="Evacms_Basket__cardHeader">
        <h3 class="Evacms_Basket__cardTitle">Способ доставки</h3>
    </div>

    <?php if (empty($filteredList)): ?>
        <div class="Evacms_Basket__emptyNote">
            Нет доступных способов доставки.
        </div>
    <?php else: ?>
        <div class="Evacms_Basket__radioList">
            <?php foreach ($filteredList as $val):
                $id = (int)($val["id"] ?? 0);
                $isSelected = ($id === $selectedId && $selectedId > 0);
                $isUnavailable = empty($val["available"]) && $hasAddressSelected;
                ?>
                <label class="Evacms_Basket__radioCard<?= $isSelected ? " is-selected" : "" ?><?= $isUnavailable ? " is-warning" : "" ?>">
                    <span class="Evacms_Basket__radioControl">
                        <input type="radio"
                               data-basket-field-name="delivery.id"
                               name="evacms_basket_delivery_type"
                               value="<?= $id ?>"
                               <?= $isSelected ? "checked" : "" ?> />
                        <span></span>
                    </span>
                    <span class="Evacms_Basket__radioBody">
                        <span class="Evacms_Basket__radioTitle"><?= htmlspecialchars((string)($val["name"] ?? ""), ENT_QUOTES, "UTF-8") ?></span>
                        <?php if (!empty($val["description"])): ?>
                            <span class="Evacms_Basket__radioDesc"><?= htmlspecialchars(strip_tags((string)$val["description"]), ENT_QUOTES, "UTF-8") ?></span>
                        <?php endif; ?>
                        <?php if ($isUnavailable): ?>
                            <span class="Evacms_Basket__fieldError">Данный способ доставки недоступен для выбранного адреса</span>
                        <?php endif; ?>
                    </span>
                </label>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>
