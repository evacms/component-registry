<?php
if (!defined("EVA_READY_TO_FIRE")) die();
/** @var Component $this */
/** @var array $props */

$generalBtnClass = trim((string)($props["general_btn_class"] ?? "btnGeneral")) ?: "btnGeneral";
$placeholder = trim((string)($props["placeholder"] ?? "Начните вводить город, улицу и дом...")) ?: "Начните вводить город, улицу и дом...";
?>
<div id="<?= $this->getId() ?>" class="Evacms_Basket__dadata js-eb-dadata">
    <div class="Evacms_Basket__dadataRow">
        <div class="Evacms_Basket__dadataInputWrap">
            <input type="text"
                   autocomplete="off"
                   class="Evacms_Basket__input Evacms_Basket__dadataInput js-eb-dadata-input"
                   placeholder="<?= htmlspecialchars($placeholder, ENT_QUOTES, "UTF-8") ?>"
                   aria-label="Поиск адреса" />
            <div class="Evacms_Basket__dadataDropdown js-eb-dadata-list is-hidden" role="listbox">
                <div class="Evacms_Basket__dadataHint">Начните вводить адрес в свободной форме</div>
            </div>
        </div>
        <button type="button" class="<?= htmlspecialchars($generalBtnClass, ENT_QUOTES, "UTF-8") ?> Evacms_Basket__dadataManualBtn js-eb-manual-address">
            <span>Ввести вручную</span>
        </button>
    </div>
</div>
