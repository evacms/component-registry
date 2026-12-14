<?php
if (!defined("EVA_READY_TO_FIRE")) die();
/** @var Component $this */
/** @var array $props */

\Eva\cssJsCompositor::getInstance()->addJs([
    "/eva2/f/js/qs.js",
]);

$comps = $this->getUrlComponents();

$resolveStr = function (string $key, string $fallback = "") use ($props): string {
    if (array_key_exists($key, $props) && $props[$key] !== null && trim((string)$props[$key]) !== "") {
        return trim((string)$props[$key]);
    }
    $opt = $this->getOption($key, $fallback);
    return trim((string)($opt ?? $fallback));
};

$resolveBool = function (string $key, bool $fallback = false) use ($props): bool {
    if (array_key_exists($key, $props) && $props[$key] !== null) {
        return (bool)$props[$key];
    }
    $opt = $this->getOption($key, $fallback);
    return $opt !== null ? (bool)$opt : $fallback;
};

$categoryCode = $resolveStr("category_code", "");
$fieldsConfig = (!empty($props["fields"]) && is_array($props["fields"]))
    ? $props["fields"]
    : $this->getOption("fields", []);
if (!is_array($fieldsConfig)) {
    $fieldsConfig = [];
}

$filterId = trim((string)($props["filter_id"] ?? "default")) ?: "default";
$paramName = $resolveStr("param_name", "filter") ?: "filter";
$baseUrl = trim((string)($props["base_url"] ?? ""));
$historyAction = trim((string)($props["history_action"] ?? "historyChange")) ?: "historyChange";
$title = $resolveStr("title", "Фильтр") ?: "Фильтр";
$showCounts = $resolveBool("show_counts", true);
$showSelectedInline = $resolveBool("show_selected_inline", false);
$showMobileTrigger = $resolveBool("show_mobile_trigger", false);
$useCache = $resolveBool("use_cache", false);
$applyBtnClass = $resolveStr("apply_btn_class", "btnPrimary") ?: "btnPrimary";
$triggerBtnClass = $resolveStr("trigger_btn_class", "btnSecondary") ?: "btnSecondary";
$applyBtnText = $resolveStr("apply_btn_text", "Показать") ?: "Показать";
$resetBtnText = $resolveStr("reset_btn_text", "Сбросить всё") ?: "Сбросить всё";
$baseWhere = is_array($props["base_where"] ?? null) ? $props["base_where"] : [];
$openedWrappers = is_array($props["opened_wrappers"] ?? null) ? $props["opened_wrappers"] : [];
$mobileVisible = !empty($props["mobile_visible"]);

$smartFilter = \Eva\SmartFilter::create($categoryCode)
    ->setFields($fieldsConfig)
    ->setUrlComponents($comps)
    ->setParamName($paramName)
    ->setBaseWhere($baseWhere)
    ->setUseManagedCache($useCache);

\Eva\SmartFilter::registerInstance($filterId, $smartFilter);

$resolvedFields = $smartFilter->getResolvedFields();
$selectedTags = $smartFilter->getSelectedTags();
$activeCount = count($selectedTags);
$totalCount = $smartFilter->isReady() ? $smartFilter->getTotalCount() : 0;

$clientConfig = [
    "filter_id"      => $filterId,
    "param_name"     => $paramName,
    "base_url"       => $baseUrl,
    "history_action" => $historyAction,
    "fields"         => $smartFilter->getClientSchema(),
    "selected_tags"  => $selectedTags,
    "total_count"    => $totalCount,
    "active_count"   => $activeCount,
    "reset_btn_text" => $resetBtnText,
    "apply_btn_text" => $applyBtnText,
];
$clientConfigJson = htmlspecialchars(
    json_encode($clientConfig, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
    ENT_QUOTES,
    "UTF-8"
);
?>
<div id="<?= $this->getId() ?>"
     class="Evacms_Smartfilter<?= $mobileVisible ? " is-mobile-open" : "" ?>"
     data-filter-id="<?= htmlspecialchars($filterId, ENT_QUOTES, "UTF-8") ?>"
     data-smartfilter-config="<?= $clientConfigJson ?>">

    <?php if ($showMobileTrigger): ?>
        <?php Component::create("evacms-smartfilter-trigger")->setProps([
            "filter_id"         => $filterId,
            "trigger_btn_class" => $triggerBtnClass,
            "title"             => $title,
            "active_count"      => $activeCount,
        ])->render(); ?>
    <?php endif; ?>

    <div class="Evacms_Smartfilter__backdrop js-esf-close" aria-hidden="true"></div>

    <aside class="Evacms_Smartfilter__panel" aria-label="<?= htmlspecialchars($title, ENT_QUOTES, "UTF-8") ?>">
        <div class="Evacms_Smartfilter__header">
            <div class="Evacms_Smartfilter__titleWrap">
                <span class="Evacms_Smartfilter__title"><?= htmlspecialchars($title, ENT_QUOTES, "UTF-8") ?></span>
                <?php if ($activeCount > 0): ?>
                    <span class="Evacms_Smartfilter__activeBadge"><?= $activeCount ?></span>
                <?php endif; ?>
            </div>
            <div class="Evacms_Smartfilter__headerActions">
                <?php if ($activeCount > 0): ?>
                    <button type="button" class="Evacms_Smartfilter__resetLink js-esf-reset-all">
                        <?= htmlspecialchars($resetBtnText, ENT_QUOTES, "UTF-8") ?>
                    </button>
                <?php endif; ?>
                <button type="button" class="Evacms_Smartfilter__closeBtn js-esf-close" aria-label="Закрыть фильтр">
                    <span class="mdi mdi-close" aria-hidden="true"></span>
                </button>
            </div>
        </div>

        <?php if ($showSelectedInline): ?>
            <div class="Evacms_Smartfilter__selectedInline">
                <?php Component::create("evacms-smartfilter-selected")->setProps([
                    "filter_id"      => $filterId,
                    "reset_btn_text" => $resetBtnText,
                ])->render(); ?>
            </div>
        <?php endif; ?>

        <div class="Evacms_Smartfilter__body" data-esf-scroll="main:<?= htmlspecialchars($filterId, ENT_QUOTES, "UTF-8") ?>">
            <?php if (!$smartFilter->isReady()): ?>
                <div class="Evacms_Smartfilter__empty">
                    Выберите категорию в настройках компонента или передайте <code>category_code</code> через <code>setProps()</code>.
                </div>
            <?php elseif (empty($resolvedFields)): ?>
                <div class="Evacms_Smartfilter__empty">
                    Добавьте поля фильтра в настройках компонента или передайте <code>fields</code> через <code>setProps()</code>.
                </div>
            <?php else: ?>
                <?php foreach ($resolvedFields as $fCode => $field):
                    $hasExplicitState = array_key_exists($fCode, $openedWrappers);
                    $isFieldActive = $smartFilter->isFieldActive($fCode);
                    $isOpened = $hasExplicitState
                        ? !empty($openedWrappers[$fCode])
                        : (!empty($field["opened"]) || $isFieldActive);
                    ?>
                    <?php Component::create("evacms-smartfilter-group")->setProps([
                        "filter_id"   => $filterId,
                        "field"       => $field,
                        "opened"      => $isOpened,
                        "has_active"  => $isFieldActive,
                        "show_counts" => $showCounts,
                    ])->render(); ?>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>

        <div class="Evacms_Smartfilter__footer">
            <button type="button" class="<?= htmlspecialchars($applyBtnClass, ENT_QUOTES, "UTF-8") ?> Evacms_Smartfilter__applyBtn js-esf-close">
                <span class="js-esf-apply-label"><?= htmlspecialchars($applyBtnText, ENT_QUOTES, "UTF-8") ?> (<?= $totalCount ?>)</span>
            </button>
        </div>
    </aside>
</div>
