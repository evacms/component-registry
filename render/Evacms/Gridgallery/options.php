<?php

if(!defined("EVA_READY_TO_FIRE")) die();

return new class extends ComponentOptionsSchema {
    public function fields(): array
    {
        return [
            "show_all_btn_class" => ComponentOption::text()
                ->setName("Класс кнопки 'Показать все'")
                ->setDefault("btnPrimary")
                ->req(),
            "aspect_ratio" => ComponentOption::text()
                ->setName("Соотношение сторон фото (aspect-ratio)")
                ->setDescription("Например: 3 / 2, 16 / 9, 4 / 3, 1 / 1. Если пусто — берётся значение из редактора стилей."),
        ];
    }
};
