<?php
if (!defined("EVA_READY_TO_FIRE")) die();
/** @var Component $this */
/** @var array $props */

$delivery = is_array($props["delivery"] ?? null) ? $props["delivery"] : [];
$courier = is_array($props["courier"] ?? null) ? $props["courier"] : [];
$address = is_array($props["address"] ?? null) ? $props["address"] : [];
$showComments = !isset($props["show_comments"]) || !empty($props["show_comments"]);

$delDetail = is_array($delivery["detail"] ?? null) ? $delivery["detail"] : [];
$courierDetail = is_array($courier["detail"] ?? null) ? $courier["detail"] : [];
$comments = trim((string)($address["comments"] ?? ""));

$intervalStr = "";
if (!empty($courier["start_date"]) && !empty($courier["end_date"])) {
    try {
        $start = new DateTime((string)$courier["start_date"]);
        $end = new DateTime((string)$courier["end_date"]);
        if ($start->format("H:i") === $end->format("H:i")) {
            $intervalStr = $start->format("d.m.Y") . ", к " . $start->format("H:i");
        } else {
            $intervalStr = $start->format("d.m.Y") . ", " . $start->format("H:i") . "–" . $end->format("H:i");
        }
    } catch (\Throwable $e) {
        $intervalStr = "";
    }
}
?>
<section id="<?= $this->getId() ?>" class="Evacms_Orderdetail__card">
    <div class="Evacms_Orderdetail__cardHeader">
        <h3 class="Evacms_Orderdetail__cardTitle">Доставка</h3>
    </div>

    <div class="Evacms_Orderdetail__kvList">
        <?php if (!empty($delDetail["name"])): ?>
            <div class="Evacms_Orderdetail__kvStrong"><?= htmlspecialchars((string)$delDetail["name"], ENT_QUOTES, "UTF-8") ?></div>
            <?php if (!empty($delDetail["description"])): ?>
                <div class="Evacms_Orderdetail__kvLine"><?= htmlspecialchars(strip_tags((string)$delDetail["description"]), ENT_QUOTES, "UTF-8") ?></div>
            <?php endif; ?>
        <?php else: ?>
            <div class="Evacms_Orderdetail__emptyNote">Способ доставки не указан</div>
        <?php endif; ?>
    </div>

    <?php if (!empty($delDetail["need_pickup"]) && !empty($courierDetail)): ?>
        <div class="Evacms_Orderdetail__subBlock">
            <div class="Evacms_Orderdetail__subTitle">Пункт самовывоза</div>
            <div class="Evacms_Orderdetail__kvList">
                <?php if (!empty($courierDetail["name"])): ?>
                    <div class="Evacms_Orderdetail__kvStrong"><?= htmlspecialchars((string)$courierDetail["name"], ENT_QUOTES, "UTF-8") ?></div>
                <?php endif; ?>
                <?php if (!empty($courierDetail["formatted"]["full"])): ?>
                    <div class="Evacms_Orderdetail__kvLine"><?= htmlspecialchars((string)$courierDetail["formatted"]["full"], ENT_QUOTES, "UTF-8") ?></div>
                <?php endif; ?>
            </div>
        </div>
    <?php endif; ?>

    <?php if (!empty($delDetail["need_address"]) && (!empty($address["formatted"]["full"]) || !empty($address["formatted"]["short"]) || !empty($address["address"]))): ?>
        <div class="Evacms_Orderdetail__subBlock">
            <div class="Evacms_Orderdetail__subTitle">Адрес доставки</div>
            <div class="Evacms_Orderdetail__kvList">
                <?php if (!empty($address["formatted"]["short"])): ?>
                    <div class="Evacms_Orderdetail__kvStrong"><?= htmlspecialchars((string)$address["formatted"]["short"], ENT_QUOTES, "UTF-8") ?></div>
                <?php endif; ?>
                <?php if (!empty($address["formatted"]["full"])): ?>
                    <div class="Evacms_Orderdetail__kvLine"><?= htmlspecialchars((string)$address["formatted"]["full"], ENT_QUOTES, "UTF-8") ?></div>
                <?php elseif (!empty($address["address"])): ?>
                    <div class="Evacms_Orderdetail__kvLine"><?= htmlspecialchars((string)$address["address"], ENT_QUOTES, "UTF-8") ?></div>
                <?php endif; ?>
            </div>
        </div>
    <?php endif; ?>

    <?php if ($intervalStr !== ""): ?>
        <div class="Evacms_Orderdetail__subBlock">
            <div class="Evacms_Orderdetail__subTitle">Интервал доставки</div>
            <div class="Evacms_Orderdetail__kvLine"><?= htmlspecialchars($intervalStr, ENT_QUOTES, "UTF-8") ?></div>
        </div>
    <?php endif; ?>

    <?php if ($showComments && $comments !== ""): ?>
        <div class="Evacms_Orderdetail__subBlock">
            <div class="Evacms_Orderdetail__subTitle">Комментарий</div>
            <div class="Evacms_Orderdetail__kvLine"><?= nl2br(htmlspecialchars($comments, ENT_QUOTES, "UTF-8")) ?></div>
        </div>
    <?php endif; ?>
</section>
