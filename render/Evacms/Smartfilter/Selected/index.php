<?php
if (!defined("EVA_READY_TO_FIRE")) die();
/** @var Component $this */
/** @var array $props */

$filterId = trim((string)($props["filter_id"] ?? "default")) ?: "default";
$resetBtnText = trim((string)($props["reset_btn_text"] ?? "Сбросить всё")) ?: "Сбросить всё";

$smartFilter = \Eva\SmartFilter::getInstance($filterId);
$tags = $smartFilter ? $smartFilter->getSelectedTags() : [];
?>
<div id="<?= $this->getId() ?>"
     class="Evacms_SmartfilterSelected<?= empty($tags) ? " is-empty" : "" ?>"
     data-filter-id="<?= htmlspecialchars($filterId, ENT_QUOTES, "UTF-8") ?>"
     data-reset-text="<?= htmlspecialchars($resetBtnText, ENT_QUOTES, "UTF-8") ?>">
    <div class="Evacms_SmartfilterSelected__list js-esf-selected-list">
        <?php foreach ($tags as $tag): ?>
            <span class="Evacms_SmartfilterSelected__chip">
                <span class="Evacms_SmartfilterSelected__chipName"><?= htmlspecialchars((string)$tag["name"], ENT_QUOTES, "UTF-8") ?>:</span>
                <span class="Evacms_SmartfilterSelected__chipVal"><?= htmlspecialchars((string)$tag["value"], ENT_QUOTES, "UTF-8") ?></span>
                <button type="button"
                        class="Evacms_SmartfilterSelected__chipRemove js-esf-chip-remove"
                        data-reset-id="<?= htmlspecialchars((string)$tag["input_id"], ENT_QUOTES, "UTF-8") ?>"
                        aria-label="Удалить фильтр <?= htmlspecialchars((string)$tag["name"], ENT_QUOTES, "UTF-8") ?>">
                    <span class="mdi mdi-close" aria-hidden="true"></span>
                </button>
            </span>
        <?php endforeach; ?>
        <?php if (!empty($tags)): ?>
            <button type="button" class="Evacms_SmartfilterSelected__resetBtn js-esf-selected-reset">
                <span><?= htmlspecialchars($resetBtnText, ENT_QUOTES, "UTF-8") ?></span>
                <span class="mdi mdi-close" aria-hidden="true"></span>
            </button>
        <?php endif; ?>
    </div>
</div>
