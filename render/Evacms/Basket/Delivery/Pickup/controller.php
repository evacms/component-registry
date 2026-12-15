<?php
if (!defined("EVA_READY_TO_FIRE")) die();

/**
 * Контроллер выбора пункта самовывоза.
 *
 * @method $this setPrimaryBtnClass(string $value)
 * @method string getPrimaryBtnClassValue()
 * @method $this setSecondaryBtnClass(string $value)
 * @method string getSecondaryBtnClassValue()
 * @method $this setShowPickupSelector(int $value)
 * @method int getShowPickupSelectorValue()
 * @method $this setAutoSetPickpoint(int $value)
 * @method int getAutoSetPickpointValue()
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
            "primary_btn_class"    => ComponentProp::text()->setDefault("btnPrimary"),
            "secondary_btn_class"  => ComponentProp::text()->setDefault("btnSecondary"),
            "show_pickup_selector" => ComponentProp::integer()->setDefault(0)->writable(),
            "auto_set_pickpoint"   => ComponentProp::integer()->setDefault(0),
        ];
    }
};
