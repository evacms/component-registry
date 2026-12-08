<?php
if (!defined("EVA_READY_TO_FIRE")) die();

use Eva\Evablock\Atom;
use Eva\Evablock\Molecule;

return new class extends Molecule {
	public function __construct()
	{
		parent::__construct();
		$this->setCode("evacms_slidergallery")
			->setName("Галерея скролл")
			->setMdiIcon("tune-variant")
			->setColor("#ffc72c")
			->setHidden(true)
			->setAiDescription("Горизонтальная слайдер-галерея со скроллом и просмотром фото в lightGallery. data.title.value — необязательный заголовок над галереей; data.gallery.value — список картинок (path не выдумывать, у каждого элемента опционально video_url.value — ссылка на видео, при заполнении клик открывает видео вместо lightGallery).");
	}

	protected function atomList(): array
	{
		return [
			Atom::text("title")
				->setName("Заголовок")
				->setHidden(true),
            Atom::select("stretch_edges")
                ->setName("Тянуть к краю")
                ->setHidden(true)
                ->setValues([""=>"Не тянуть","left"=>"Слева","right"=>"Справа","both"=>"В обе стороны"]),

            Atom::checkbox("edge_margins")
                ->setName("Отступы по краям")
                ->setHidden(true)
                ->setDefault(0),

			Atom::gallery("gallery")
				->setName("Галерея")
				->setAddFields([
					"video_url" => Atom::text("video_url")->setName("Ссылка на видео"),
				]),
		];
	}
};
