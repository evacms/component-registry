<?php
if (!defined("EVA_READY_TO_FIRE")) die();
/** @var Component $this */
/** @var array $props */

$deliveryId = (int)($props["delivery_id"] ?? 0);
$selectedId = (int)($props["selected_id"] ?? 0);
$search = trim((string)($props["search"] ?? ""));

$items = [];
if (class_exists(\Eva\GeneratedModels\ShopCourierBlender::class)) {
    try {
        $blender = \Eva\GeneratedModels\ShopCourierBlender::create()
            ->addOrder("id", "desc")
            ->addImprovedWhere([
                \Eva\Sql\Where::field("pickup")->eq(1),
            ])
            ->setLimit(50);

        if ($deliveryId > 0) {
            $blender->addImprovedWhere([
                \Eva\Sql\Where::field("only_for_delivery_type")->eq($deliveryId),
            ]);
        }

        $list = $blender->getModelList();
        $searchLower = mb_strtolower($search, "UTF-8");

        foreach ($list as $model) {
            $name = (string)$model->getNameValue();
            $descr = strip_tags((string)$model->getDescriptionValue());
            $addrFull = "";
            if ($model->getAddressModel()) {
                $addrFull = (string)$model->getAddressModel()->getFullAddressValue();
                if ($addrFull === "") {
                    $addrFull = (string)$model->getAddressModel()->getShortAddressValue();
                }
            }
            if ($addrFull === "") {
                $addrFull = (string)$model->getAddressCustomValue();
            }

            if ($searchLower !== "") {
                $haystack = mb_strtolower($name . " " . $addrFull . " " . $descr, "UTF-8");
                if (mb_strpos($haystack, $searchLower, 0, "UTF-8") === false) {
                    continue;
                }
            }

            $items[] = [
                "id"          => (int)$model->getIdValue(),
                "name"        => $name,
                "address"     => $addrFull,
                "description" => $descr,
            ];
        }
    } catch (\Throwable $e) {
        $items = [];
    }
}
?>
<div id="<?= $this->getId() ?>" class="Evacms_Basket__pickupList">
    <?php if (empty($items)): ?>
        <div class="Evacms_Basket__emptyNote">Пункты самовывоза не найдены.</div>
    <?php else: ?>
        <?php foreach ($items as $pt):
            $isSel = ($pt["id"] === $selectedId);
            ?>
            <label class="Evacms_Basket__radioCard js-eb-pickup-item<?= $isSel ? " is-selected" : "" ?>" data-pickup-id="<?= $pt["id"] ?>">
                <span class="Evacms_Basket__radioControl">
                    <input type="radio"
                           class="js-eb-pickup-radio"
                           name="evacms_basket_pickup_point"
                           value="<?= $pt["id"] ?>"
                           <?= $isSel ? "checked" : "" ?> />
                    <span></span>
                </span>
                <span class="Evacms_Basket__radioBody">
                    <span class="Evacms_Basket__radioTitle"><?= htmlspecialchars($pt["name"], ENT_QUOTES, "UTF-8") ?></span>
                    <?php if ($pt["address"] !== ""): ?>
                        <span class="Evacms_Basket__radioDesc"><?= htmlspecialchars($pt["address"], ENT_QUOTES, "UTF-8") ?></span>
                    <?php endif; ?>
                    <?php if ($pt["description"] !== ""): ?>
                        <span class="Evacms_Basket__selectedMeta"><?= htmlspecialchars($pt["description"], ENT_QUOTES, "UTF-8") ?></span>
                    <?php endif; ?>
                </span>
            </label>
        <?php endforeach; ?>
    <?php endif; ?>
</div>
