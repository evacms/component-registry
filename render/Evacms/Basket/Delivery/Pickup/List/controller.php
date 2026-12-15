<?php
if (!defined("EVA_READY_TO_FIRE")) die();

/**
 * Контроллер списка пунктов самовывоза с поиском.
 *
 * @method $this setDeliveryId(int $value)
 * @method int getDeliveryIdValue()
 * @method $this setSelectedId(int $value)
 * @method int getSelectedIdValue()
 * @method $this setSearch(string $value)
 * @method string getSearchValue()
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
            "delivery_id" => ComponentProp::integer()->setDefault(0),
            "selected_id" => ComponentProp::integer()->setDefault(0)->writable(),
            "search"      => ComponentProp::text()->setDefault("")->writable(),
        ];
    }
};
