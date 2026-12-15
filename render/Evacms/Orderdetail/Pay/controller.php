<?php
if (!defined("EVA_READY_TO_FIRE")) die();

/**
 * Контроллер виджета оплаты на детальной странице заказа.
 *
 * @method $this setOrderId(int $value)
 * @method int getOrderIdValue()
 * @method $this setPaymentCode(string $value)
 * @method string getPaymentCodeValue()
 * @method $this setAllowPayment(bool $value)
 * @method bool getAllowPaymentValue()
 * @method $this setRedirectTo(string $value)
 * @method string getRedirectToValue()
 * @method $this setCashlessPdfUrl(string $value)
 * @method string getCashlessPdfUrlValue()
 * @method $this setPrimaryBtnClass(string $value)
 * @method string getPrimaryBtnClassValue()
 * @method $this setGeneralBtnClass(string $value)
 * @method string getGeneralBtnClassValue()
 * @method $this setShowYookassaMethods(int $value)
 * @method int getShowYookassaMethodsValue()
 * @method $this setPaymentReturn(array $value)
 * @method array getPaymentReturnValue()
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
            "order_id"              => ComponentProp::integer()->setDefault(0),
            "payment_code"          => ComponentProp::text()->setDefault(""),
            "allow_payment"         => ComponentProp::bool()->setDefault(false),
            "redirect_to"           => ComponentProp::text()->setDefault(""),
            "cashless_pdf_url"      => ComponentProp::text()->setDefault(""),
            "primary_btn_class"     => ComponentProp::text()->setDefault("btnPrimary"),
            "general_btn_class"     => ComponentProp::text()->setDefault("btnGeneral"),
            "show_yookassa_methods" => ComponentProp::integer()->setDefault(0)->writable(),
            "payment_return"        => ComponentProp::arr(),
        ];
    }
};
