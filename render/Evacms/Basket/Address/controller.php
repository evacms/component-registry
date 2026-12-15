<?php
if (!defined("EVA_READY_TO_FIRE")) die();

/**
 * Контроллер блока адреса доставки и пункта самовывоза.
 *
 * @method $this setUseSavedAddresses(bool $value)
 * @method bool getUseSavedAddressesValue()
 * @method $this setUseDadata(bool $value)
 * @method bool getUseDadataValue()
 * @method $this setPrimaryBtnClass(string $value)
 * @method string getPrimaryBtnClassValue()
 * @method $this setSecondaryBtnClass(string $value)
 * @method string getSecondaryBtnClassValue()
 * @method $this setGeneralBtnClass(string $value)
 * @method string getGeneralBtnClassValue()
 * @method $this setUseDadataMode(int $value)
 * @method int getUseDadataModeValue()
 * @method $this setManualAddress(int $value)
 * @method int getManualAddressValue()
 * @method $this setShowAddressSelector(int $value)
 * @method int getShowAddressSelectorValue()
 * @method $this setShowAddressEditor(int $value)
 * @method int getShowAddressEditorValue()
 * @method $this setEditAddressId(int $value)
 * @method int getEditAddressIdValue()
 * @method $this setForceSelectAddress(int $value)
 * @method int getForceSelectAddressValue()
 * @method $this setSavedAddressCount(int $value)
 * @method int getSavedAddressCountValue()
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
            "use_saved_addresses"   => ComponentProp::bool()->setDefault(true),
            "use_dadata"            => ComponentProp::bool()->setDefault(true),
            "primary_btn_class"     => ComponentProp::text()->setDefault("btnPrimary"),
            "secondary_btn_class"   => ComponentProp::text()->setDefault("btnSecondary"),
            "general_btn_class"     => ComponentProp::text()->setDefault("btnGeneral"),
            "use_dadata_mode"       => ComponentProp::integer()->setDefault(0)->writable(),
            "manual_address"        => ComponentProp::integer()->setDefault(0)->writable(),
            "show_address_selector" => ComponentProp::integer()->setDefault(0)->writable(),
            "show_address_editor"   => ComponentProp::integer()->setDefault(0)->writable(),
            "edit_address_id"       => ComponentProp::integer()->setDefault(0)->writable(),
            "force_select_address"  => ComponentProp::integer()->setDefault(0)->writable(),
            "saved_address_count"   => ComponentProp::integer()->setDefault(0),
        ];
    }
};
