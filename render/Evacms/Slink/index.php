<?php
/**
 * Created by PhpStorm.
 * User: vallefor
 * Date: 16.01.19
 * Time: 12:51
 */

/** @var Component   $this */

if (!defined("EVA_READY_TO_FIRE")) die();

$allowedArrowPositions = [
    "sides",
    "sides_outside",
    "top_left",
    "top_center",
    "top_right",
    "bottom_left",
    "bottom_center",
    "bottom_right",
    "none",
];

if (!empty($props["disable_arrows"]) || !empty($props["orange_arrows"])) {
    $arrowsPosition = "none";
} else {
    $rawArrowsPosition = trim((string)$this->getPropOrOption("arrows_position", ""));
    if ($rawArrowsPosition === "") {
        $rawArrowsPosition = trim((string)$this->getOption("arrows_position", "sides"));
    }
    $arrowsPosition = in_array($rawArrowsPosition, $allowedArrowPositions, true) ? $rawArrowsPosition : "sides";
}

$arrowsGroup = "none";
if ($arrowsPosition === "sides" || $arrowsPosition === "sides_outside") {
    $arrowsGroup = "sides";
} elseif (str_starts_with($arrowsPosition, "top_")) {
    $arrowsGroup = "top";
} elseif (str_starts_with($arrowsPosition, "bottom_")) {
    $arrowsGroup = "bottom";
}

$allowedStretchEdges = [
    "none",
    "left",
    "right",
    "both",
];
$rawStretchEdges = trim((string)($props["stretch_edges"] ?? ""));
$stretchEdges = in_array($rawStretchEdges, $allowedStretchEdges, true) ? $rawStretchEdges : "none";

$renderArrowButtons = static function (): string {
    return '<button type="button" class="slink-btn-left slink-arrow-btn mdi mdi-chevron-left" aria-label="Предыдущий слайд"></button>'
        . '<button type="button" class="slink-btn-right slink-arrow-btn mdi mdi-chevron-right" aria-label="Следующий слайд"></button>';
};

?>
<div  id="<?= $this->getId() ?>" class="pr slink-slider <?php echo isset($props["small_variant"])?"smallVariant":""?> slink-arrows-mode-<?= htmlspecialchars($arrowsPosition, ENT_QUOTES, "UTF-8") ?><?php if ($stretchEdges !== "none"): ?> slink-stretch-<?= htmlspecialchars($stretchEdges, ENT_QUOTES, "UTF-8") ?><?php endif; ?> ptop15 pbottom15"<?php if ($stretchEdges !== "none"): ?> data-stretch-edges="<?= htmlspecialchars($stretchEdges, ENT_QUOTES, "UTF-8") ?>"<?php endif; ?>>

    <?php if(!empty($props["enable_pages"])):?>
        <div class="bigMax padding pbottom20">
            <div data-scroll-paginate="" data-count-element="" class="pagination ptop10"></div>
        </div>
    <?php endif;?>

    <?php if ($arrowsGroup === "top"): ?>
        <div class="slink-arrows slink-arrows--top slink-arrows--<?= htmlspecialchars($arrowsPosition, ENT_QUOTES, "UTF-8") ?>">
            <?= $renderArrowButtons() ?>
        </div>
    <?php endif; ?>

    <div class="pr slink-viewport">
        <div class="ofh">
            <div class="pa slink-edge-left" style="width:0;"></div>
            <div class="pa slink-edge-right" style="width:0;"></div>

            <div class="ofa slink-scroll noselect pr">
                <?php if(isset($props["chrono_line"])):?>
                    <div class="dashed2-top chronoLine bo-sand"></div>
                <?php endif;?>
                <div class="up12 <?php echo $props["grid_class"]?:"margin s-size-1 m-size-2 h-size-3"?> slink-slides-wrap" style="flex-wrap: nowrap; max-width: <?php echo !empty($props["max_width"])?$props["max_width"]:"1400px"?>;" draggable="false">
                    <?php if(!empty($props["margin_width_form_left_offset"])):?>
                        <div style="min-width: 0 !important; width: 0;" class="cell only-s-dn only-m-dn firstMargin firstMarginDynamic slink-system-slide"></div>
                    <?php elseif(!empty($props["edge_margins"])):?>
                        <div style="min-width: calc(1.3rem - 20px) !important; width: calc(1.3rem - 20px);" class="cell firstMargin slink-system-slide"></div>
                    <?php else:?>
                        <div class="cell dn firstMargin slink-system-slide"></div>
                    <?php endif;?>

                    <?php echo $children?>

                    <?php if(!empty($props["margin_width_form_left_offset"])):?>
                        <div style="min-width: 0 !important; width: 0;" class="cell  firstMargin firstMarginDynamic slink-system-slide"></div>
                    <?php elseif(!empty($props["edge_margins"])):?>
                        <div style="min-width: calc(1.3rem - 20px) !important; width: calc(1.3rem - 20px);" class="cell firstMargin slink-system-slide"></div>
                    <?php else:?>
                        <div class="cell dn firstMargin slink-system-slide"></div>
                    <?php endif;?>
                </div>
            </div>
        </div>

        <?php if ($arrowsGroup === "sides"): ?>
            <div class="slink-arrows slink-arrows--sides slink-arrows--<?= htmlspecialchars($arrowsPosition, ENT_QUOTES, "UTF-8") ?>">
                <?= $renderArrowButtons() ?>
            </div>
        <?php endif; ?>
    </div>





    <?php if ($arrowsGroup === "bottom"): ?>
        <div class="slink-arrows slink-arrows--bottom slink-arrows--<?= htmlspecialchars($arrowsPosition, ENT_QUOTES, "UTF-8") ?>">
            <?= $renderArrowButtons() ?>
        </div>
    <?php endif; ?>
    <?php /*
    <div class="only-s-dn only-m-dn bigArrows">
        <div class="pa slink-btn-left rad200 ofh bg-pc3 w1 mdil mdil-chevron-left tac lh10 pointer"></div>
        <div class="pa slink-btn-right rad200 ofh bg-pc3 w1 mdil mdil-chevron-right tac lh10 pointer"></div>
    </div>
*/?>
</div>