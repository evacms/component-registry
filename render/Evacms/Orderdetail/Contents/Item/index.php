<?php
if (!defined("EVA_READY_TO_FIRE")) die();
/** @var Component $this */
/** @var array $props */

$item = is_array($props["item"] ?? null) ? $props["item"] : [];
$struct = is_array($item["structure"] ?? null) ? $item["structure"] : [];
$detail = is_array($item["detail"] ?? null) ? $item["detail"] : [];
$isChild = !empty($props["is_child"]);
$type = (string)($struct["type"] ?? "");
$currency = trim((string)($item["currency"] ?? "")) ?: trim((string)($props["currency"] ?? "RUB"));

$name = "";
$detailUrl = "";
$imgUrl = "";
$unitShort = (string)($detail["unit_short_name"] ?? "шт");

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
        if (method_exists($model, "getShopPropsModel") && $model->getShopPropsModel()
            && method_exists($model->getShopPropsModel(), "getUnitModel") && $model->getShopPropsModel()->getUnitModel()
            && method_exists($model->getShopPropsModel()->getUnitModel(), "getShortNameValue")) {
            $u = trim((string)$model->getShopPropsModel()->getUnitModel()->getShortNameValue());
            if ($u !== "") {
                $unitShort = $u;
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
} else {
    $name = (string)($struct["name"] ?? ($detail["name"] ?? "Позиция"));
}

$quantity = (float)($item["quantity"] ?? 1);
$displayQty = (floor($quantity) == $quantity) ? (string)(int)$quantity : (string)$quantity;
$pricePerOne = (float)($item["price_per_one"] ?? 0);
$summary = (float)($item["summary"] ?? 0);
$summaryOriginal = (float)($item["summary_original"] ?? $summary);
?>
<div class="Evacms_Orderdetail__item<?= $isChild ? " is-child" : "" ?>">
    <?php if (!$isChild): ?>
        <div class="Evacms_Orderdetail__itemMedia">
            <?php if ($imgUrl !== ""): ?>
                <?php if ($detailUrl !== ""): ?>
                    <a href="<?= htmlspecialchars($detailUrl, ENT_QUOTES, "UTF-8") ?>" class="Evacms_Orderdetail__itemThumbLink clear">
                        <img src="<?= htmlspecialchars($imgUrl, ENT_QUOTES, "UTF-8") ?>" alt="<?= htmlspecialchars($name, ENT_QUOTES, "UTF-8") ?>" class="Evacms_Orderdetail__itemThumb" loading="lazy" />
                    </a>
                <?php else: ?>
                    <img src="<?= htmlspecialchars($imgUrl, ENT_QUOTES, "UTF-8") ?>" alt="<?= htmlspecialchars($name, ENT_QUOTES, "UTF-8") ?>" class="Evacms_Orderdetail__itemThumb" loading="lazy" />
                <?php endif; ?>
            <?php else: ?>
                <div class="Evacms_Orderdetail__itemPlaceholder" aria-hidden="true">
                    <span class="mdi mdi-package-variant-closed"></span>
                </div>
            <?php endif; ?>
        </div>
    <?php endif; ?>

    <div class="Evacms_Orderdetail__itemInfo">
        <?php if ($detailUrl !== ""): ?>
            <a href="<?= htmlspecialchars($detailUrl, ENT_QUOTES, "UTF-8") ?>" class="Evacms_Orderdetail__itemName clear">
                <?= htmlspecialchars($name, ENT_QUOTES, "UTF-8") ?>
            </a>
        <?php else: ?>
            <div class="Evacms_Orderdetail__itemName">
                <?= htmlspecialchars($name, ENT_QUOTES, "UTF-8") ?>
            </div>
        <?php endif; ?>

        <?php if ($pricePerOne > 0): ?>
            <div class="Evacms_Orderdetail__itemMeta">
                <?= moneyFormatter($pricePerOne, $currency) ?> × <?= htmlspecialchars($displayQty . " " . $unitShort, ENT_QUOTES, "UTF-8") ?>
            </div>
        <?php endif; ?>
    </div>

    <div class="Evacms_Orderdetail__itemQty">
        <?= htmlspecialchars($displayQty . " " . $unitShort, ENT_QUOTES, "UTF-8") ?>
    </div>

    <div class="Evacms_Orderdetail__itemPricing">
        <div class="Evacms_Orderdetail__itemPrice"><?= moneyFormatter($summary, $currency) ?></div>
        <?php if ($summaryOriginal > $summary): ?>
            <div class="Evacms_Orderdetail__itemOldPrice"><?= moneyFormatter($summaryOriginal, $currency) ?></div>
        <?php endif; ?>
    </div>
</div>
