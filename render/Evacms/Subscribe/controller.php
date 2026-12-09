<?php

if(!defined("EVA_READY_TO_FIRE")) die();


/**
 * Форма подписки шлёт только email и accept (0/1).
 *
 * @method $this setEmail(string $value)
 * @method string getEmailValue()
 * @method $this setAccept(int $value)
 * @method int getAcceptValue()
 * @method $this setListToSubscribe(int $value)
 * @method int getListToSubscribeValue()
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
			"email" => ComponentProp::text()->writable(),
			"accept" => ComponentProp::integer()->writable(),
			"list_to_subscribe" => ComponentProp::integer(),
		];
	}
};
