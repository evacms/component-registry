<?php
if (!defined("EVA_READY_TO_FIRE")) die();
/** @var Component $this */

$calc = evaLink::$evaPool["_evacms_basket_calc"] ?? null;
if (!is_array($calc)) {
    $calc = \Eva\shop\Basket::create()->load()->calculateWithHandlers();
    evaLink::$evaPool["_evacms_basket_calc"] = $calc;
}

$selectedId = (int)($calc["payment"]["structure"]["id"] ?? 0);
$list = !empty($calc["payment"]["list"]) && is_array($calc["payment"]["list"])
    ? $calc["payment"]["list"]
    : [];
?>
<section id="<?= $this->getId() ?>" class="Evacms_Basket__card Evacms_Basket__payment">
    <div class="Evacms_Basket__cardHeader">
        <h3 class="Evacms_Basket__cardTitle">Способ оплаты</h3>
    </div>

    <?php if (empty($list)): ?>
        <div class="Evacms_Basket__emptyNote">
            Нет доступных способов оплаты.
        </div>
    <?php else: ?>
        <div class="Evacms_Basket__radioGrid">
            <?php foreach ($list as $val):
                $id = (int)($val["id"] ?? 0);
                $isSelected = ($id === $selectedId && $selectedId > 0);
                ?>
                <label class="Evacms_Basket__radioCard<?= $isSelected ? " is-selected" : "" ?>">
                    <span class="Evacms_Basket__radioControl">
                        <input type="radio"
                               data-basket-field-name="payment.id"
                               name="evacms_basket_payment_method"
                               value="<?= $id ?>"
                               <?= $isSelected ? "checked" : "" ?> />
                        <span></span>
                    </span>
                    <span class="Evacms_Basket__radioBody">
                        <span class="Evacms_Basket__radioTitle"><?= htmlspecialchars((string)($val["name"] ?? ""), ENT_QUOTES, "UTF-8") ?></span>
                        <?php if (!empty($val["description"])): ?>
                            <span class="Evacms_Basket__radioDesc"><?= htmlspecialchars(strip_tags((string)$val["description"]), ENT_QUOTES, "UTF-8") ?></span>
                        <?php endif; ?>
                    </span>
                </label>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>
