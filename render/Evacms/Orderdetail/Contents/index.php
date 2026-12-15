<?php
if (!defined("EVA_READY_TO_FIRE")) die();
/** @var Component $this */
/** @var array $props */

$items = is_array($props["items"] ?? null) ? $props["items"] : [];
$currency = trim((string)($props["currency"] ?? "RUB")) ?: "RUB";

$forUid = [];
$totalQty = 0;
foreach ($items as $it) {
    $parentUid = (string)($it["structure"]["for_uid"] ?? "");
    if ($parentUid !== "") {
        $forUid[$parentUid][] = $it;
    } else {
        $totalQty += (float)($it["quantity"] ?? 0);
    }
}
?>
<section id="<?= $this->getId() ?>" class="Evacms_Orderdetail__card">
    <div class="Evacms_Orderdetail__cardHeader">
        <h2 class="Evacms_Orderdetail__cardTitle">Состав заказа</h2>
        <?php if ($totalQty > 0): ?>
            <span class="Evacms_Orderdetail__countBadge"><?= (int)$totalQty ?> <?= sklon((int)$totalQty, "товар", "товаров", "товара") ?></span>
        <?php endif; ?>
    </div>

    <?php if (empty($items)): ?>
        <div class="Evacms_Orderdetail__emptyNote">В заказе нет позиций.</div>
    <?php else: ?>
        <div class="Evacms_Orderdetail__itemsList">
            <?php foreach ($items as $item):
                if (!empty($item["structure"]["for_uid"])) {
                    continue;
                }
                $uid = (string)($item["structure"]["uid"] ?? "");
                $children = $forUid[$uid] ?? [];
                ?>
                <div class="Evacms_Orderdetail__itemGroup">
                    <?php Component::create("evacms-orderdetail-contents-item")->setProps([
                        "item"     => $item,
                        "currency" => $currency,
                    ])->render(); ?>

                    <?php if (!empty($children)): ?>
                        <div class="Evacms_Orderdetail__childItems">
                            <?php foreach ($children as $child): ?>
                                <?php Component::create("evacms-orderdetail-contents-item")->setProps([
                                    "item"     => $child,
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
