<?php
if (!defined("EVA_READY_TO_FIRE")) die();

/**
 * Контроллер выбора способа оплаты.
 */
return new class extends ComponentControlled
{
    public static function allowAjax(): bool
    {
        return true;
    }

    protected function schema(): array
    {
        return [];
    }
};
