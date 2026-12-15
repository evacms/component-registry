<?php
if (!defined("EVA_READY_TO_FIRE")) die();

/**
 * Контроллер компонента детальной страницы заказа (анонимный класс — полностью переносим).
 *
 * @method $this setOrderId(int $value)
 * @method int getOrderIdValue()
 * @method $this setOrderHash(string $value)
 * @method string getOrderHashValue()
 * @method $this setAccessToken(string $value)
 * @method string getAccessTokenValue()
 * @method $this setAutoFromUrl(bool $value)
 * @method bool getAutoFromUrlValue()
 * @method $this setCheckAccess(bool $value)
 * @method bool getCheckAccessValue()
 * @method $this setThrow403(bool $value)
 * @method bool getThrow403Value()
 * @method $this setSetPageTitle(bool $value)
 * @method bool getSetPageTitleValue()
 * @method $this setShowPay(bool $value)
 * @method bool getShowPayValue()
 * @method $this setShowTracking(bool $value)
 * @method bool getShowTrackingValue()
 * @method $this setShowBuyer(bool $value)
 * @method bool getShowBuyerValue()
 * @method $this setShowDelivery(bool $value)
 * @method bool getShowDeliveryValue()
 * @method $this setShowComments(bool $value)
 * @method bool getShowCommentsValue()
 * @method $this setShowBackLink(bool $value)
 * @method bool getShowBackLinkValue()
 * @method $this setBackUrl(string $value)
 * @method string getBackUrlValue()
 * @method $this setBackText(string $value)
 * @method string getBackTextValue()
 * @method $this setRedirectAfterPay(string $value)
 * @method string getRedirectAfterPayValue()
 * @method $this setCurrency(string $value)
 * @method string getCurrencyValue()
 * @method $this setInternalAccountTitle(string $value)
 * @method string getInternalAccountTitleValue()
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
 */
return new class extends ComponentControlled
{
    public static function allowAjax(): bool
    {
        return false;
    }

    protected function schema(): array
    {
        return [
            "order_id"               => ComponentProp::integer()->setDefault(0),
            "order_hash"             => ComponentProp::text()->setDefault(""),
            "access_token"           => ComponentProp::text()->setDefault(""),
            "auto_from_url"          => ComponentProp::bool()->setDefault(true),
            "check_access"           => ComponentProp::bool()->setDefault(true),
            "throw_403"              => ComponentProp::bool()->setDefault(false),
            "set_page_title"         => ComponentProp::bool()->setDefault(false),
            "show_pay"               => ComponentProp::bool()->setDefault(true),
            "show_tracking"          => ComponentProp::bool()->setDefault(true),
            "show_buyer"             => ComponentProp::bool()->setDefault(true),
            "show_delivery"          => ComponentProp::bool()->setDefault(true),
            "show_comments"          => ComponentProp::bool()->setDefault(true),
            "show_back_link"         => ComponentProp::bool()->setDefault(false),
            "back_url"               => ComponentProp::text()->setDefault("/lk/orders/"),
            "back_text"              => ComponentProp::text()->setDefault("К списку заказов"),
            "redirect_after_pay"     => ComponentProp::text()->setDefault(""),
            "currency"               => ComponentProp::text()->setDefault(""),
            "internal_account_title" => ComponentProp::text()->setDefault("Внутренний счёт"),
            "primary_btn_class"      => ComponentProp::text()->setDefault("btnPrimary"),
            "secondary_btn_class"    => ComponentProp::text()->setDefault("btnSecondary"),
            "general_btn_class"      => ComponentProp::text()->setDefault("btnGeneral"),
            "support_phone"          => ComponentProp::text()->setDefault(""),
            "support_text"           => ComponentProp::text()->setDefault(""),
            "cashless_pdf_url"       => ComponentProp::text()->setDefault(""),
        ];
    }
};
