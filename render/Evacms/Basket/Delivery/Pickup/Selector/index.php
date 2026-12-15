<?php
if (!defined("EVA_READY_TO_FIRE")) die();
/** @var Component $this */
/** @var array $props */

$deliveryId = (int)($props["delivery_id"] ?? 0);
$selectedId = (int)($props["selected_id"] ?? 0);
$primaryBtnClass = trim((string)($props["primary_btn_class"] ?? "btnPrimary")) ?: "btnPrimary";
?>
<div id="<?= $this->getId() ?>" class="Evacms_Basket__modal" role="dialog" aria-modal="true" aria-label="Выбор пункта самовывоза">
    <div class="Evacms_Basket__modalBackdrop js-eb-pickup-cancel"></div>
    <div class="Evacms_Basket__modalDialog">
        <div class="Evacms_Basket__modalHeader">
            <h4 class="Evacms_Basket__modalTitle">Выберите пункт самовывоза</h4>
            <button type="button" class="Evacms_Basket__modalClose js-eb-pickup-cancel" aria-label="Закрыть">
                <span class="mdi mdi-close" aria-hidden="true"></span>
            </button>
        </div>

        <div class="Evacms_Basket__modalSearch">
            <input type="text"
                   class="Evacms_Basket__input js-eb-pickup-search"
                   placeholder="Поиск по названию или адресу..."
                   aria-label="Поиск пункта самовывоза" />
        </div>

        <div class="Evacms_Basket__modalBody">
            <?php Component::create("evacms-basket-delivery-pickup-list")->setProps([
                "delivery_id" => $deliveryId,
                "selected_id" => $selectedId,
            ])->render(); ?>
        </div>

        <div class="Evacms_Basket__modalFooter">
            <button type="button" class="<?= htmlspecialchars($primaryBtnClass, ENT_QUOTES, "UTF-8") ?> Evacms_Basket__modalSubmit js-eb-pickup-confirm">
                <span>Выбрать</span>
            </button>
        </div>
    </div>
</div>
