<?php
if (!defined("EVA_READY_TO_FIRE")) die();
/** @var Component $this */
/** @var array $props */

$tracking = is_array($props["tracking"] ?? null) ? $props["tracking"] : [];
if (empty($tracking)) {
    return;
}
?>
<section id="<?= $this->getId() ?>" class="Evacms_Orderdetail__card">
    <div class="Evacms_Orderdetail__cardHeader">
        <h3 class="Evacms_Orderdetail__cardTitle">Отслеживание доставки</h3>
    </div>
    <div class="Evacms_Orderdetail__trackingList">
        <?php foreach ($tracking as $tr):
            $num = trim((string)($tr["track_number"] ?? ($tr["number"] ?? ($tr["code"] ?? ""))));
            $service = trim((string)($tr["service"] ?? ($tr["name"] ?? "")));
            $url = trim((string)($tr["url"] ?? ($tr["link"] ?? "")));
            if ($num === "" && $url === "") {
                continue;
            }
            ?>
            <div class="Evacms_Orderdetail__trackingItem">
                <span class="mdi mdi-truck-fast-outline" aria-hidden="true"></span>
                <div class="Evacms_Orderdetail__trackingBody">
                    <?php if ($service !== ""): ?>
                        <div class="Evacms_Orderdetail__trackingService"><?= htmlspecialchars($service, ENT_QUOTES, "UTF-8") ?></div>
                    <?php endif; ?>
                    <?php if ($url !== ""): ?>
                        <a href="<?= htmlspecialchars($url, ENT_QUOTES, "UTF-8") ?>" target="_blank" rel="noopener noreferrer" class="Evacms_Orderdetail__trackingNum">
                            <?= htmlspecialchars($num !== "" ? $num : $url, ENT_QUOTES, "UTF-8") ?>
                        </a>
                    <?php else: ?>
                        <span class="Evacms_Orderdetail__trackingNum"><?= htmlspecialchars($num, ENT_QUOTES, "UTF-8") ?></span>
                    <?php endif; ?>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</section>
