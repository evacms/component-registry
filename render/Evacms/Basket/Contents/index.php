<?php
if (!defined("EVA_READY_TO_FIRE")) die();
/** @var Component $this */
/** @var array $props */

$calc = evaLink::$evaPool["_evacms_basket_calc"] ?? null;
if (!is_array($calc)) {
    $basket = \Eva\shop\Basket::create()->load();
    $calc = $basket->calculateWithHandlers();
    evaLink::$evaPool["_evacms_basket_calc"] = $calc;
}

$items = is_array($calc["items"] ?? null) ? $calc["items"] : [];
$mode = ($props["mode"] ?? "full") === "pre" ? "pre" : "full";
$title = trim((string)($props["title"] ?? "Корзина")) ?: "Корзина";
$currency = trim((string)($props["currency"] ?? "")) ?: (string)($calc["currency"] ?? "RUB");
$readonly = !empty($props["readonly"]);

$forUid = [];
foreach ($items as $it) {
    $parentUid = $it["structure"]["for_uid"] ?? "";
    if ($parentUid !== "") {
        $forUid[$parentUid][] = $it;
    }
}

$totalQty = 0;
foreach ($items as $it) {
    $type = $it["structure"]["type"] ?? "";
    if (empty($it["structure"]["for_uid"]) && in_array($type, ["catalog", "category", "not_in_catalog"], true)) {
        $totalQty += (float)($it["quantity"] ?? 0);
    }
}
?>
<section id="<?= $this->getId() ?>" class="Evacms_Basket__card Evacms_Basket__contents">
    <div class="Evacms_Basket__cardHeader">
        <h2 class="Evacms_Basket__cardTitle"><?= htmlspecialchars($title, ENT_QUOTES, "UTF-8") ?></h2>
        <?php if ($totalQty > 0): ?>
            <span class="Evacms_Basket__countBadge"><?= (int)$totalQty ?> <?= sklon((int)$totalQty, "товар", "товаров", "товара") ?></span>
        <?php endif; ?>
    </div>

    <?php if (!empty($items)): ?>
        <div class="Evacms_Basket__itemsList">
            <?php foreach ($items as $item):
                if (!empty($item["structure"]["for_uid"])) {
                    continue;
                }
                $uid = (string)($item["structure"]["uid"] ?? "");
                $children = $forUid[$uid] ?? [];
                ?>
                <div class="Evacms_Basket__itemGroup">
                    <?php Component::create("evacms-basket-contents-item")->setProps([
                        "item"     => $item,
                        "readonly" => $readonly,
                        "currency" => $currency,
                    ])->render(); ?>

                    <?php if (!empty($children)): ?>
                        <div class="Evacms_Basket__childItems">
                            <?php foreach ($children as $child): ?>
                                <?php Component::create("evacms-basket-contents-item")->setProps([
                                    "item"     => $child,
                                    "readonly" => $readonly,
                                    "is_child" => true,
                                    "currency" => $currency,
                                ])->render(); ?>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>
