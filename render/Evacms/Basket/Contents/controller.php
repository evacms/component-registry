<?php
if (!defined("EVA_READY_TO_FIRE")) die();

/**
 * Контроллер списка товаров корзины.
 *
 * @method $this setMode(string $value)
 * @method string getModeValue()
 * @method $this setTitle(string $value)
 * @method string getTitleValue()
 * @method $this setCurrency(string $value)
 * @method string getCurrencyValue()
 * @method $this setReadonly(bool $value)
 * @method bool getReadonlyValue()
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
            "mode"     => ComponentProp::text()->setDefault("full"),
            "title"    => ComponentProp::text()->setDefault("Корзина"),
            "currency" => ComponentProp::text()->setDefault(""),
            "readonly" => ComponentProp::bool()->setDefault(false),
        ];
    }
};
