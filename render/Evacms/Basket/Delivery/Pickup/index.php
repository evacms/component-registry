<?php
if (!defined("EVA_READY_TO_FIRE")) die();
/** @var Component $this */
/** @var array $props */

$calc = evaLink::$evaPool["_evacms_basket_calc"] ?? null;
if (!is_array($calc)) {
    $calc = \Eva\shop\Basket::create()->load()->calculateWithHandlers();
    evaLink::$evaPool["_evacms_basket_calc"] = $calc;
}

$deliveryId = (int)($calc["delivery"]["detail"]["id"] ?? 0);
$courierDetail = is_array($calc["courier"]["detail"] ?? null) ? $calc["courier"]["detail"] : [];
$primaryBtnClass = trim((string)($props["primary_btn_class"] ?? "btnPrimary")) ?: "btnPrimary";
$secondaryBtnClass = trim((string)($props["secondary_btn_class"] ?? "btnSecondary")) ?: "btnSecondary";

$onlyOneId = 0;
if ($deliveryId > 0 && empty($courierDetail) && class_exists(\Eva\GeneratedModels\ShopCourierBlender::class)) {
    try {
        $points = \Eva\GeneratedModels\ShopCourierBlender::create()
            ->addImprovedWhere([
                \Eva\Sql\Where::field("only_for_delivery_type")->eq($deliveryId),
                \Eva\Sql\Where::field("pickup")->eq(1),
            ])
            ->setLimit(2)
            ->getModelList();
        if ($points->getLength() === 1) {
            foreach ($points as $pt) {
                $onlyOneId = (int)$pt->getIdValue();
                break;
            }
        }
    } catch (\Throwable $e) {
        $onlyOneId = 0;
    }
}

if ($onlyOneId > 0) {
    $this->appendProps(["auto_set_pickpoint" => $onlyOneId]);
}
?>
<div id="<?= $this->getId() ?>" class="Evacms_Basket__pickup">
    <div class="Evacms_Basket__cardHeader">
        <h3 class="Evacms_Basket__cardTitle">Пункт самовывоза</h3>
    </div>

    <?php if (!empty($courierDetail)): ?>
        <div class="Evacms_Basket__selectedCard">
            <div class="Evacms_Basket__selectedIcon" aria-hidden="true">
                <span class="mdi mdi-store-outline"></span>
            </div>
            <div class="Evacms_Basket__selectedBody">
                <div class="Evacms_Basket__selectedTitle"><?= htmlspecialchars((string)($courierDetail["name"] ?? ""), ENT_QUOTES, "UTF-8") ?></div>
                <?php if (!empty($courierDetail["formatted"]["full"])): ?>
                    <div class="Evacms_Basket__selectedDesc"><?= htmlspecialchars((string)$courierDetail["formatted"]["full"], ENT_QUOTES, "UTF-8") ?></div>
                <?php endif; ?>
                <?php if (!empty($courierDetail["description"])): ?>
                    <div class="Evacms_Basket__selectedMeta"><?= htmlspecialchars(strip_tags((string)$courierDetail["description"]), ENT_QUOTES, "UTF-8") ?></div>
                <?php endif; ?>
            </div>
            <button type="button" class="Evacms_Basket__linkBtn js-eb-choose-pickup">Изменить</button>
        </div>
    <?php else: ?>
        <button type="button" class="<?= htmlspecialchars($secondaryBtnClass, ENT_QUOTES, "UTF-8") ?> Evacms_Basket__chooseBtn js-eb-choose-pickup">
            <span class="mdi mdi-map-marker-outline" aria-hidden="true"></span>
            <span>Выбрать пункт самовывоза</span>
        </button>
    <?php endif; ?>

    <?php if (!empty($props["show_pickup_selector"])): ?>
        <?php Component::create("evacms-basket-delivery-pickup-selector")->setProps([
            "delivery_id"       => $deliveryId,
            "selected_id"       => (int)($courierDetail["id"] ?? 0),
            "primary_btn_class" => $primaryBtnClass,
        ])->render(); ?>
    <?php endif; ?>
</div>
