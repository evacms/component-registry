<?php
if (!defined("EVA_READY_TO_FIRE")) die();
/** @var Component $this */

$calc = evaLink::$evaPool["_evacms_basket_calc"] ?? null;
if (!is_array($calc)) {
    $calc = \Eva\shop\Basket::create()->load()->calculateWithHandlers();
    evaLink::$evaPool["_evacms_basket_calc"] = $calc;
}

$comments = (string)($calc["address"]["comments"] ?? "");
?>
<section id="<?= $this->getId() ?>" class="Evacms_Basket__card Evacms_Basket__comments">
    <div class="Evacms_Basket__cardHeader">
        <h3 class="Evacms_Basket__cardTitle">Комментарий к заказу</h3>
    </div>
    <textarea class="Evacms_Basket__textarea"
              data-basket-field-name="address.comments"
              rows="3"
              placeholder="Пожелания по доставке или уточнения к заказу..."
              aria-label="Комментарий к заказу"><?= htmlspecialchars($comments, ENT_QUOTES, "UTF-8") ?></textarea>
</section>
