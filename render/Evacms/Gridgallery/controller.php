<?php

if(!defined("EVA_READY_TO_FIRE")) die();


/**
 * Поля блока приходят объектами {value}. JS удаляет show_all_button перед обновлением.
 *
 * Ajax-first: см. ComponentMosgazAjaxFirstBase.
 *
 * @method $this setAutoresize(array $value)
 * @method array getAutoresizeValue()
 * @method $this setGallery(array $value)
 * @method array getGalleryValue()
 * @method $this setGridClass(array $value)
 * @method array getGridClassValue()
 * @method $this setAspectRatio(array $value)
 * @method array getAspectRatioValue()
 * @method $this setBgColor(array $value)
 * @method array getBgColorValue()
 * @method $this setShowAllButton(array $value)
 * @method array getShowAllButtonValue()
 * @method $this setColumn(array $value)
 * @method array getColumnValue()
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
			"autoresize" => ComponentProp::arr(),
			"gallery" => ComponentProp::arr(),
			"grid_class" => ComponentProp::arr(),
			"aspect_ratio" => ComponentProp::arr(),
			"bg_color" => ComponentProp::arr(),
			"show_all_button" => ComponentProp::arr()->writable(),
			"column" => ComponentProp::arr(),
			"key" => ComponentProp::text(),
		];
	}
};
