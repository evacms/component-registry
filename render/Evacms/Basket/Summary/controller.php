<?php
if (!defined("EVA_READY_TO_FIRE")) die();

/**
 * Контроллер итогового блока корзины (сайдбар).
 *
 * @method $this setMode(string $value)
 * @method string getModeValue()
 * @method $this setCheckoutUrl(string $value)
 * @method string getCheckoutUrlValue()
 * @method $this setNeedAuth(bool $value)
 * @method bool getNeedAuthValue()
 * @method $this setAuthAction(string $value)
 * @method string getAuthActionValue()
 * @method $this setShowPromocode(bool $value)
 * @method bool getShowPromocodeValue()
 * @method $this setShowInternalAccount(bool $value)
 * @method bool getShowInternalAccountValue()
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
 * @method $this setAcceptPolicy(int $value)
 * @method int getAcceptPolicyValue()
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
            "mode"                   => ComponentProp::text()->setDefault("full"),
            "checkout_url"           => ComponentProp::text()->setDefault(""),
            "need_auth"              => ComponentProp::bool()->setDefault(false),
            "auth_action"            => ComponentProp::text()->setDefault("showUserPopup"),
            "show_promocode"         => ComponentProp::bool()->setDefault(true),
            "show_internal_account"  => ComponentProp::bool()->setDefault(true),
            "show_policy"            => ComponentProp::bool()->setDefault(true),
            "policy_text"            => ComponentProp::text()->setDefault(""),
            "privacy_url"            => ComponentProp::text()->setDefault("/privacy-policy/"),
            "offer_url"              => ComponentProp::text()->setDefault("/offer/"),
            "currency"               => ComponentProp::text()->setDefault(""),
            "submit_btn_text"        => ComponentProp::text()->setDefault("Оформить заказ"),
            "checkout_btn_text"      => ComponentProp::text()->setDefault("Перейти к оформлению"),
            "internal_account_title" => ComponentProp::text()->setDefault("Внутренний счёт"),
            "primary_btn_class"      => ComponentProp::text()->setDefault("btnPrimary"),
            "secondary_btn_class"    => ComponentProp::text()->setDefault("btnSecondary"),
            "general_btn_class"      => ComponentProp::text()->setDefault("btnGeneral"),
            "support_phone"          => ComponentProp::text()->setDefault(""),
            "support_text"           => ComponentProp::text()->setDefault(""),
            "accept_policy"          => ComponentProp::integer()->setDefault(0)->writable(),
        ];
    }
};
