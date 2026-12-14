<?php
if (!defined("EVA_READY_TO_FIRE")) die();
/** @var Component $this */
/** @var array $props */

$filterId = trim((string)($props["filter_id"] ?? "default")) ?: "default";
$title = trim((string)($props["title"] ?? "Фильтр")) ?: "Фильтр";
$triggerBtnClass = trim((string)($props["trigger_btn_class"] ?? "btnSecondary")) ?: "btnSecondary";

$activeCount = array_key_exists("active_count", $props) ? (int)$props["active_count"] : null;
if ($activeCount === null) {
    $smartFilter = \Eva\SmartFilter::getInstance($filterId);
    $activeCount = $smartFilter ? $smartFilter->getActiveCount() : 0;
}
?>
<div id="<?= $this->getId() ?>"
     class="Evacms_SmartfilterTrigger"
     data-filter-id="<?= htmlspecialchars($filterId, ENT_QUOTES, "UTF-8") ?>">
    <button type="button" class="<?= htmlspecialchars($triggerBtnClass, ENT_QUOTES, "UTF-8") ?> Evacms_SmartfilterTrigger__btn js-esf-trigger-open">
        <span class="Evacms_SmartfilterTrigger__inner">
            <span class="Evacms_SmartfilterTrigger__icon mdi mdi-tune-variant" aria-hidden="true"></span>
            <span class="Evacms_SmartfilterTrigger__label"><?= htmlspecialchars($title, ENT_QUOTES, "UTF-8") ?></span>
            <span class="Evacms_SmartfilterTrigger__count js-esf-trigger-count<?= $activeCount > 0 ? " is-visible" : "" ?>"><?= $activeCount > 0 ? $activeCount : "" ?></span>
        </span>
    </button>
</div>
