<?php
if (!defined("EVA_READY_TO_FIRE")) die();

use Eva\Evablock\Atom;
use Eva\Evablock\Molecule;

return new class extends Molecule {
	public function __construct()
	{
		parent::__construct();
		$this->setCode("evacms_upriver_gridgallery")
			->setComponentType("upriver-gridgallery")
			->setName("Галерея сеткой 2")
			->setMdiIcon("image-multiple")
			->setColor("#39A82A")
			->setHidden(true)
			->setAiDescription("Галерея сеткой с просмотром в lightGallery. data.gallery.value — список картинок (у каждой description.value, path не выдумывать). Доп. настройки: grid_class (классы сетки, по умолчанию s-size-2 m-size-4), aspect_ratio (соотношение сторон фото, например 3 / 2, 16 / 9, 1 / 1; если пусто — берётся из глобальной опции или редактора стилей), autoresize (автоуменьшение миниатюр, по умолчанию 0x180), bg_color (цвет фона), show_all_button (кнопка «Показать все»).");
	}

	protected function atomList(): array
	{
		return [
			Atom::text("grid_class")
				->setName("Классы сетки (s-size-2 m-size-3 h-size-4)")
				->setHidden(true),
			Atom::text("aspect_ratio")
				->setName("Соотношение сторон фото (например: 3 / 2, 16 / 9)")
				->setHidden(true),
			Atom::text("autoresize")
				->setName("Автоуменьшение")
				->setHidden(true),
			Atom::text("bg_color")
				->setName("Цвет фона")
				->setHidden(true),
			Atom::gallery("gallery")
				->setName("Галерея")
				->setAddFields([
					"description" => Atom::textarea("description")->setName("Описание"),
				]),
			Atom::checkbox("show_all_button")
				->setName("Кнопка 'показать все'")
				->setHidden(true),
		];
	}
};
