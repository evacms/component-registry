<?php
if (!defined("EVA_READY_TO_FIRE")) die();
/** @var Component $this */
/** @var array $props */

$item = is_array($props["item"] ?? null) ? $props["item"] : [];
$struct = is_array($item["structure"] ?? null) ? $item["structure"] : [];
$detail = is_array($item["detail"] ?? null) ? $item["detail"] : [];
$readonly = !empty($props["readonly"]);
$isChild = !empty($props["is_child"]);
$type = (string)($struct["type"] ?? "");
$uid = (string)($struct["uid"] ?? "");
$currency = trim((string)($item["currency"] ?? "")) ?: trim((string)($props["currency"] ?? "RUB"));

$deleted = ($type === "category" && empty($detail["id"]));

$name = "";
$detailUrl = "";
$imgUrl = "";
$maxQty = null;
$unitShort = (string)($detail["unit_short_name"] ?? "шт");

if (!$deleted) {
    if ($type === "category") {
        $catCode = (string)($struct["category_code"] ?? "");
        $model = null;
        if ($catCode !== "" && !empty($detail["system_raw"])) {
            try {
                $model = \Eva\CategoriesRegistry::getInstance()
                    ->getModelByCategoryCode($catCode, $detail["system_raw"]);
            } catch (\Throwable $e) {
                $model = null;
            }
        }
        if ($model) {
            if (method_exists($model, "getDefaultName") && $model->getDefaultName()) {
                $name = (string)$model->getDefaultName()->getValue();
            } elseif (method_exists($model, "getNameValue")) {
                $name = (string)$model->getNameValue();
            }
            if (method_exists($model, "getDetailUrl") && $model->getDetailUrl() && !$model->getDetailUrl()->isEmpty()) {
                $detailUrl = (string)$model->getDetailUrlValue();
            }
            if (method_exists($model, "getDefaultImg") && $model->getDefaultImg() && !$model->getDefaultImg()->isEmpty()) {
                try {
                    $imgUrl = (string)$model->getDefaultImg()->getStorage()->resize("160x160")->webp()->lazyPublicUrl();
                } catch (\Throwable $e) {
                    $imgUrl = "";
                }
            }
            if (method_exists($model, "getShopPropsModel") && $model->getShopPropsModel()) {
                $shopProps = $model->getShopPropsModel();
                if (method_exists($shopProps, "getItemsLeftValue")) {
                    $left = (float)$shopProps->getItemsLeftValue();
                    if ($left > 0 && !empty(evaLink::$evaPool["shop"]["cfg"]["check_quantity"])) {
                        $maxQty = $left;
                    }
                }
                if (method_exists($shopProps, "getUnitModel") && $shopProps->getUnitModel() && method_exists($shopProps->getUnitModel(), "getShortNameValue")) {
                    $u = trim((string)$shopProps->getUnitModel()->getShortNameValue());
                    if ($u !== "") {
                        $unitShort = $u;
                    }
                }
            }
        }
        if ($name === "") {
            $name = (string)($detail["name"] ?? ($struct["name"] ?? "Товар"));
        }
    } elseif ($type === "catalog") {
        $name = (string)($detail["name"] ?? ($struct["name"] ?? "Товар"));
        $detailUrl = (string)($detail["detail_url"] ?? "");
        if (!empty($detail["property_img"])) {
            try {
                $imgUrl = (string)storage($detail["property_img"])->resize("160x160")->webp()->lazyPublicUrl();
            } catch (\Throwable $e) {
                $imgUrl = "";
            }
        }
        if (!empty($detail["shop_items_left"]) && !empty(evaLink::$evaPool["shop"]["cfg"]["check_quantity"])) {
            $maxQty = (float)$detail["shop_items_left"];
        }
    } else {
        $name = (string)($struct["name"] ?? ($detail["name"] ?? "Позиция"));
    }
}

$quantity = (float)($item["quantity"] ?? 1);
$pricePerOne = (float)($item["price_per_one"] ?? 0);
$summary = (float)($item["summary"] ?? 0);
$summaryOriginal = (float)($item["summary_original"] ?? $summary);
$isLocked = $readonly || !empty($struct["locked"]);
?>
<div class="Evacms_Basket__item<?= $isChild ? " is-child" : "" ?><?= $deleted ? " is-deleted" : "" ?>">
    <?php if ($deleted): ?>
        <div class="Evacms_Basket__itemDeleted">
            <span class="mdi mdi-alert-circle-outline" aria-hidden="true"></span>
            <span>Товар больше недоступен</span>
        </div>
        <?php if (!$readonly && $uid !== ""): ?>
            <button type="button" class="Evacms_Basket__removeBtn js-eb-delete-item" data-uid="<?= htmlspecialchars($uid, ENT_QUOTES, "UTF-8") ?>" aria-label="Удалить товар">
                <span class="mdi mdi-trash-can-outline" aria-hidden="true"></span>
                <span>Удалить</span>
            </button>
        <?php endif; ?>
    <?php else: ?>
        <?php if (!$isChild): ?>
            <div class="Evacms_Basket__itemMedia">
                <?php if ($imgUrl !== ""): ?>
                    <?php if ($detailUrl !== ""): ?>
                        <a href="<?= htmlspecialchars($detailUrl, ENT_QUOTES, "UTF-8") ?>" class="Evacms_Basket__itemThumbLink clear">
                            <img src="<?= htmlspecialchars($imgUrl, ENT_QUOTES, "UTF-8") ?>" alt="<?= htmlspecialchars($name, ENT_QUOTES, "UTF-8") ?>" class="Evacms_Basket__itemThumb" loading="lazy" />
                        </a>
                    <?php else: ?>
                        <img src="<?= htmlspecialchars($imgUrl, ENT_QUOTES, "UTF-8") ?>" alt="<?= htmlspecialchars($name, ENT_QUOTES, "UTF-8") ?>" class="Evacms_Basket__itemThumb" loading="lazy" />
                    <?php endif; ?>
                <?php else: ?>
                    <div class="Evacms_Basket__itemPlaceholder" aria-hidden="true">
                        <span class="mdi mdi-package-variant-closed"></span>
                    </div>
                <?php endif; ?>
            </div>
        <?php endif; ?>

        <div class="Evacms_Basket__itemInfo">
            <?php if ($detailUrl !== ""): ?>
                <a href="<?= htmlspecialchars($detailUrl, ENT_QUOTES, "UTF-8") ?>" class="Evacms_Basket__itemName clear">
                    <?= htmlspecialchars($name, ENT_QUOTES, "UTF-8") ?>
                </a>
            <?php else: ?>
                <div class="Evacms_Basket__itemName">
                    <?= htmlspecialchars($name, ENT_QUOTES, "UTF-8") ?>
                </div>
            <?php endif; ?>

            <?php if ($pricePerOne > 0 && $quantity > 1): ?>
                <div class="Evacms_Basket__itemUnitPrice">
                    <?= moneyFormatter($pricePerOne, $currency) ?> / <?= htmlspecialchars($unitShort, ENT_QUOTES, "UTF-8") ?>
                </div>
            <?php endif; ?>
        </div>

        <div class="Evacms_Basket__itemQty">
            <?php Component::create("evacms-basket-helpers-quantity")->setProps([
                "uid"          => $uid,
                "quantity"     => $quantity,
                "multiplicity" => (float)($item["multiplicity"] ?? 1),
                "min_order"    => (float)($item["min_order"] ?? 1),
                "max"          => $maxQty,
                "unit"         => $unitShort,
                "readonly"     => $isLocked,
                "is_child"     => $isChild,
            ])->render(); ?>
        </div>

        <div class="Evacms_Basket__itemPricing">
            <div class="Evacms_Basket__itemPrice">
                <?= moneyFormatter($summary, $currency) ?>
            </div>
            <?php if ($summaryOriginal > $summary): ?>
                <div class="Evacms_Basket__itemOldPrice">
                    <?= moneyFormatter($summaryOriginal, $currency) ?>
                </div>
            <?php endif; ?>
            <?php if (!$readonly && $uid !== ""): ?>
                <button type="button" class="Evacms_Basket__removeBtn js-eb-delete-item" data-uid="<?= htmlspecialchars($uid, ENT_QUOTES, "UTF-8") ?>" aria-label="Удалить товар">
                    <span class="mdi mdi-trash-can-outline" aria-hidden="true"></span>
                    <span>Удалить</span>
                </button>
            <?php endif; ?>
        </div>
    <?php endif; ?>
</div>
