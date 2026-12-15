<?php
if (!defined("EVA_READY_TO_FIRE")) die();

/**
 * Контроллер корневого компонента корзины (анонимный класс — полностью переносим при копировании папки).
 *
 * @method $this setMode(string $value)
 * @method string getModeValue()
 * @method $this setTitle(string $value)
 * @method string getTitleValue()
 * @method $this setCatalogUrl(string $value)
 * @method string getCatalogUrlValue()
 * @method $this setCheckoutUrl(string $value)
 * @method string getCheckoutUrlValue()
 * @method $this setOrderUrlPrefix(string $value)
 * @method string getOrderUrlPrefixValue()
 * @method $this setRedirectAfterOrder(bool $value)
 * @method bool getRedirectAfterOrderValue()
 * @method $this setNeedAuth(bool $value)
 * @method bool getNeedAuthValue()
 * @method $this setAuthAction(string $value)
 * @method string getAuthActionValue()
 * @method $this setUseSavedAddresses(bool $value)
 * @method bool getUseSavedAddressesValue()
 * @method $this setUseDadata(bool $value)
 * @method bool getUseDadataValue()
 * @method $this setShowPromocode(bool $value)
 * @method bool getShowPromocodeValue()
 * @method $this setShowInternalAccount(bool $value)
 * @method bool getShowInternalAccountValue()
 * @method $this setShowHandlers(bool $value)
 * @method bool getShowHandlersValue()
 * @method $this setShowIntervals(bool $value)
 * @method bool getShowIntervalsValue()
 * @method $this setShowRecipient(bool $value)
 * @method bool getShowRecipientValue()
 * @method $this setShowLegal(bool $value)
 * @method bool getShowLegalValue()
 * @method $this setShowComments(bool $value)
 * @method bool getShowCommentsValue()
 * @method $this setShowPolicy(bool $value)
 * @method bool getShowPolicyValue()
 * @method $this setPolicyText(string $value)
 * @method string getPolicyTextValue()
 * @method $this setPrivacyUrl(string $value)
 * @method string getPrivacyUrlValue()
 * @method $this setOfferUrl(string $value)
 * @method string getOfferUrlValue()
 * @method $this setCurrency(string $value)
 * @method string getCurrencyValue()
 * @method $this setEmptyTitle(string $value)
 * @method string getEmptyTitleValue()
 * @method $this setEmptyText(string $value)
 * @method string getEmptyTextValue()
 * @method $this setEmptyBtnText(string $value)
 * @method string getEmptyBtnTextValue()
 * @method $this setSubmitBtnText(string $value)
 * @method string getSubmitBtnTextValue()
 * @method $this setCheckoutBtnText(string $value)
 * @method string getCheckoutBtnTextValue()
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
 * @method $this setLoadingText(string $value)
 * @method string getLoadingTextValue()
 * @method $this setStruct(array $value)
 * @method array getStructValue()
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
            "mode"                   => ComponentProp::text()->setDefault("full"),
            "title"                  => ComponentProp::text()->setDefault("Корзина"),
            "catalog_url"            => ComponentProp::text()->setDefault("/catalog/"),
            "checkout_url"           => ComponentProp::text()->setDefault(""),
            "order_url_prefix"       => ComponentProp::text()->setDefault("/order/"),
            "redirect_after_order"   => ComponentProp::bool()->setDefault(false),
            "need_auth"              => ComponentProp::bool()->setDefault(false),
            "auth_action"            => ComponentProp::text()->setDefault("showUserPopup"),
            "use_saved_addresses"    => ComponentProp::bool()->setDefault(true),
            "use_dadata"             => ComponentProp::bool()->setDefault(true),
            "show_promocode"         => ComponentProp::bool()->setDefault(true),
            "show_internal_account"  => ComponentProp::bool()->setDefault(true),
            "show_handlers"          => ComponentProp::bool()->setDefault(true),
            "show_intervals"         => ComponentProp::bool()->setDefault(true),
            "show_recipient"         => ComponentProp::bool()->setDefault(true),
            "show_legal"             => ComponentProp::bool()->setDefault(true),
            "show_comments"          => ComponentProp::bool()->setDefault(true),
            "show_policy"            => ComponentProp::bool()->setDefault(true),
            "policy_text"            => ComponentProp::text()->setDefault(""),
            "privacy_url"            => ComponentProp::text()->setDefault("/privacy-policy/"),
            "offer_url"              => ComponentProp::text()->setDefault("/offer/"),
            "currency"               => ComponentProp::text()->setDefault(""),
            "empty_title"            => ComponentProp::text()->setDefault("Корзина пуста"),
            "empty_text"             => ComponentProp::text()->setDefault("Добавьте товары в корзину, чтобы оформить заказ."),
            "empty_btn_text"         => ComponentProp::text()->setDefault("Перейти в каталог"),
            "submit_btn_text"        => ComponentProp::text()->setDefault("Оформить заказ"),
            "checkout_btn_text"      => ComponentProp::text()->setDefault("Перейти к оформлению"),
            "internal_account_title" => ComponentProp::text()->setDefault("Внутренний счёт"),
            "primary_btn_class"      => ComponentProp::text()->setDefault("btnPrimary"),
            "secondary_btn_class"    => ComponentProp::text()->setDefault("btnSecondary"),
            "general_btn_class"      => ComponentProp::text()->setDefault("btnGeneral"),
            "support_phone"          => ComponentProp::text()->setDefault(""),
            "support_text"           => ComponentProp::text()->setDefault(""),
            "cashless_pdf_url"       => ComponentProp::text()->setDefault(""),
            "loading_text"           => ComponentProp::text()->setDefault("Загружаем корзину..."),
            "struct"                 => ComponentProp::arr(),
        ];
    }
};
