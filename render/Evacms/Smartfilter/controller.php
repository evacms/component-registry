<?php
if (!defined("EVA_READY_TO_FIRE")) die();

/**
 * Контроллер умного фильтра (анонимный класс — полностью переносим при копировании папки компонента).
 *
 * @method $this setCategoryCode(string $value)
 * @method string getCategoryCodeValue()
 * @method $this setFields(array $value)
 * @method array getFieldsValue()
 * @method $this setBaseWhere(array $value)
 * @method array getBaseWhereValue()
 * @method $this setParamName(string $value)
 * @method string getParamNameValue()
 * @method $this setFilterId(string $value)
 * @method string getFilterIdValue()
 * @method $this setBaseUrl(string $value)
 * @method string getBaseUrlValue()
 * @method $this setHistoryAction(string $value)
 * @method string getHistoryActionValue()
 * @method $this setTitle(string $value)
 * @method string getTitleValue()
 * @method $this setShowCounts(bool $value)
 * @method bool getShowCountsValue()
 * @method $this setShowSelectedInline(bool $value)
 * @method bool getShowSelectedInlineValue()
 * @method $this setShowMobileTrigger(bool $value)
 * @method bool getShowMobileTriggerValue()
 * @method $this setUseCache(bool $value)
 * @method bool getUseCacheValue()
 * @method $this setApplyBtnClass(string $value)
 * @method string getApplyBtnClassValue()
 * @method $this setTriggerBtnClass(string $value)
 * @method string getTriggerBtnClassValue()
 * @method $this setApplyBtnText(string $value)
 * @method string getApplyBtnTextValue()
 * @method $this setResetBtnText(string $value)
 * @method string getResetBtnTextValue()
 * @method $this setVars(array $value)
 * @method array getVarsValue()
 * @method $this setOpenedWrappers(array $value)
 * @method array getOpenedWrappersValue()
 * @method $this setMobileVisible(int $value)
 * @method int getMobileVisibleValue()
 */
return new class extends ComponentControlled
{
    public static function allowAjax(): bool
    {
        return true;
    }

    protected function schema(): array
    {
        return [
            "category_code"        => ComponentProp::text(),
            "fields"               => ComponentProp::arr(),
            "base_where"           => ComponentProp::arr(),
            "param_name"           => ComponentProp::text(),
            "filter_id"            => ComponentProp::text(),
            "base_url"             => ComponentProp::text(),
            "history_action"       => ComponentProp::text(),
            "title"                => ComponentProp::text(),
            "show_counts"          => ComponentProp::bool(),
            "show_selected_inline" => ComponentProp::bool(),
            "show_mobile_trigger"  => ComponentProp::bool(),
            "use_cache"            => ComponentProp::bool(),
            "apply_btn_class"      => ComponentProp::text(),
            "trigger_btn_class"    => ComponentProp::text(),
            "apply_btn_text"       => ComponentProp::text(),
            "reset_btn_text"       => ComponentProp::text(),
            "vars"                 => ComponentProp::arr(),
            "opened_wrappers"      => ComponentProp::arr()->writable(),
            "mobile_visible"       => ComponentProp::integer()->writable(),
        ];
    }
};
