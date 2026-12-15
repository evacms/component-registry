<?php
if (!defined("EVA_READY_TO_FIRE")) die();

/**
 * Контроллер блока покупателя и получателя.
 *
 * @method $this setShowRecipient(bool $value)
 * @method bool getShowRecipientValue()
 * @method $this setShowLegal(bool $value)
 * @method bool getShowLegalValue()
 * @method $this setUseDadata(bool $value)
 * @method bool getUseDadataValue()
 * @method $this setPrimaryBtnClass(string $value)
 * @method string getPrimaryBtnClassValue()
 * @method $this setSecondaryBtnClass(string $value)
 * @method string getSecondaryBtnClassValue()
 * @method $this setGeneralBtnClass(string $value)
 * @method string getGeneralBtnClassValue()
 * @method $this setForceForm(int $value)
 * @method int getForceFormValue()
 * @method $this setGuestClientType(string $value)
 * @method string getGuestClientTypeValue()
 * @method $this setShowLegalSelector(int $value)
 * @method int getShowLegalSelectorValue()
 * @method $this setShowLegalEditor(int $value)
 * @method int getShowLegalEditorValue()
 * @method $this setLegalId(int $value)
 * @method int getLegalIdValue()
 * @method $this setForceLegalSelect(int $value)
 * @method int getForceLegalSelectValue()
 * @method $this setShowRecipientSelector(int $value)
 * @method int getShowRecipientSelectorValue()
 * @method $this setShowRecipientEditor(int $value)
 * @method int getShowRecipientEditorValue()
 * @method $this setRecipientId(int $value)
 * @method int getRecipientIdValue()
 * @method $this setForceRecipientSelect(int $value)
 * @method int getForceRecipientSelectValue()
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
            "show_recipient"          => ComponentProp::bool()->setDefault(true),
            "show_legal"              => ComponentProp::bool()->setDefault(true),
            "use_dadata"              => ComponentProp::bool()->setDefault(true),
            "primary_btn_class"       => ComponentProp::text()->setDefault("btnPrimary"),
            "secondary_btn_class"     => ComponentProp::text()->setDefault("btnSecondary"),
            "general_btn_class"       => ComponentProp::text()->setDefault("btnGeneral"),
            "force_form"              => ComponentProp::integer()->setDefault(0)->writable(),
            "guest_client_type"       => ComponentProp::text()->setDefault("")->writable(),
            "show_legal_selector"     => ComponentProp::integer()->setDefault(0)->writable(),
            "show_legal_editor"       => ComponentProp::integer()->setDefault(0)->writable(),
            "legal_id"                => ComponentProp::integer()->setDefault(0)->writable(),
            "force_legal_select"      => ComponentProp::integer()->setDefault(0)->writable(),
            "show_recipient_selector" => ComponentProp::integer()->setDefault(0)->writable(),
            "show_recipient_editor"   => ComponentProp::integer()->setDefault(0)->writable(),
            "recipient_id"            => ComponentProp::integer()->setDefault(0)->writable(),
            "force_recipient_select"  => ComponentProp::integer()->setDefault(0)->writable(),
        ];
    }
};
