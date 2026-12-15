<?php
if (!defined("EVA_READY_TO_FIRE")) die();

/**
 * Контроллер модального редактора адреса.
 *
 * @method $this setAddressId(int $value)
 * @method int getAddressIdValue()
 * @method $this setHideAutocomplete(int $value)
 * @method int getHideAutocompleteValue()
 * @method $this setUseDadata(bool $value)
 * @method bool getUseDadataValue()
 * @method $this setPrimaryBtnClass(string $value)
 * @method string getPrimaryBtnClassValue()
 * @method $this setGeneralBtnClass(string $value)
 * @method string getGeneralBtnClassValue()
 * @method $this setCurData(array $value)
 * @method array getCurDataValue()
 * @method $this setUserId(int $value)
 * @method int getUserIdValue()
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
            "address_id"        => ComponentProp::integer()->setDefault(0),
            "hide_autocomplete" => ComponentProp::integer()->setDefault(0)->writable(),
            "use_dadata"        => ComponentProp::bool()->setDefault(true),
            "primary_btn_class" => ComponentProp::text()->setDefault("btnPrimary"),
            "general_btn_class" => ComponentProp::text()->setDefault("btnGeneral"),
            "cur_data"          => ComponentProp::arr()->writable(),
            "user_id"           => ComponentProp::integer()->setDefault(0),
        ];
    }
};
