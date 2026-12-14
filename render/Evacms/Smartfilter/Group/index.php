<?php
if (!defined("EVA_READY_TO_FIRE")) die();
/** @var Component $this */
/** @var array $props */

$field = is_array($props["field"] ?? null) ? $props["field"] : [];
$fieldCode = (string)($field["code"] ?? "");
$fieldName = (string)($field["name"] ?? $fieldCode);
$fieldType = (string)($field["type"] ?? "text");
$filterId = (string)($props["filter_id"] ?? "default");
$isOpened = !empty($props["opened"]);
$hasActive = !empty($props["has_active"]);
$showCounts = !array_key_exists("show_counts", $props) || !empty($props["show_counts"]);

$allowedFieldComponents = [
    "text",
    "range",
    "daterange",
    "checkboxlist",
    "checkboxgroup",
    "select",
    "yesno",
    "checkbox",
    "sections",
];
if (!in_array($fieldType, $allowedFieldComponents, true)) {
    $fieldType = "text";
}
?>
<div id="<?= $this->getId() ?>"
     class="Evacms_Smartfilter__group<?= $isOpened ? " is-open" : "" ?><?= $hasActive ? " has-active" : "" ?>"
     data-field-code="<?= htmlspecialchars($fieldCode, ENT_QUOTES, "UTF-8") ?>"
     data-filter-id="<?= htmlspecialchars($filterId, ENT_QUOTES, "UTF-8") ?>">
    <button type="button"
            class="Evacms_Smartfilter__groupHeader js-esf-group-toggle"
            aria-expanded="<?= $isOpened ? "true" : "false" ?>">
        <span class="Evacms_Smartfilter__groupTitleWrap">
            <span class="Evacms_Smartfilter__groupTitle"><?= htmlspecialchars($fieldName, ENT_QUOTES, "UTF-8") ?></span>
            <?php if ($hasActive): ?>
                <span class="Evacms_Smartfilter__groupActiveDot" aria-hidden="true"></span>
            <?php endif; ?>
        </span>
        <span class="Evacms_Smartfilter__groupChevron mdi mdi-chevron-down" aria-hidden="true"></span>
    </button>
    <div class="Evacms_Smartfilter__groupContent" style="height: <?= $isOpened ? "auto" : "0px" ?>;">
        <div class="Evacms_Smartfilter__groupInner">
            <?php Component::create("--fields-{$fieldType}")->setProps([
                "filter_id"   => $filterId,
                "field"       => $field,
                "show_counts" => $showCounts,
            ])->render(); ?>
        </div>
    </div>
</div>
