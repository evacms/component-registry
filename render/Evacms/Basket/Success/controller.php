<?php
if (!defined("EVA_READY_TO_FIRE")) die();

/**
 * Контроллер экрана успешного оформления заказа.
 *
 * @method $this setOrderId(int $value)
 * @method int getOrderIdValue()
 * @method $this setOrderUrlPrefix(string $value)
 * @method string getOrderUrlPrefixValue()
 * @method $this setRedirectAfterOrder(bool $value)
 * @method bool getRedirectAfterOrderValue()
 * @method $this setCurrency(string $value)
 * @method string getCurrencyValue()
 * @method $this setPrimaryBtnClass(string $value)
 * @method string getPrimaryBtnClassValue()
 * @method $this setSecondaryBtnClass(string $value)
 * @method string getSecondaryBtnClassValue()
 * @method $this setGeneralBtnClass(string $value)
 * @method string getGeneralBtnClassValue()
 * @method $this setSupportPhone(string $value)
 * @method string getSupportPhoneValue()
 * @method $this setSupportText(string $value)
 * @method string getSupportTextValue()
 * @method $this setCashlessPdfUrl(string $value)
 * @method string getCashlessPdfUrlValue()
 * @method $this setRedirectUrl(string $value)
 * @method string getRedirectUrlValue()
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
            "order_id"             => ComponentProp::integer()->setDefault(0)->writable(),
            "order_url_prefix"     => ComponentProp::text()->setDefault("/order/"),
            "redirect_after_order" => ComponentProp::bool()->setDefault(false),
            "currency"             => ComponentProp::text()->setDefault(""),
            "primary_btn_class"    => ComponentProp::text()->setDefault("btnPrimary"),
            "secondary_btn_class"  => ComponentProp::text()->setDefault("btnSecondary"),
            "general_btn_class"    => ComponentProp::text()->setDefault("btnGeneral"),
            "support_phone"        => ComponentProp::text()->setDefault(""),
            "support_text"         => ComponentProp::text()->setDefault(""),
            "cashless_pdf_url"     => ComponentProp::text()->setDefault(""),
            "redirect_url"         => ComponentProp::text()->setDefault(""),
        ];
    }
};
