<?php
if (!defined("EVA_READY_TO_FIRE")) die();

/**
 * Контроллер выбора способа доставки.
 *
 * @method $this setCurrency(string $value)
 * @method string getCurrencyValue()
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
            "currency" => ComponentProp::text()->setDefault(""),
        ];
    }
};
