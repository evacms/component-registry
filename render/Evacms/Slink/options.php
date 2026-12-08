<?php

if (!defined("EVA_READY_TO_FIRE")) die();

return new class extends ComponentOptionsSchema {
    public function fields(): array
    {
        return [
            "arrows_position" => ComponentOption::select()
                ->setName("Расположение стрелок")
                ->setDescription("Вариант отображения стрелок слайдера по умолчанию (можно переопределить через props['arrows_position']).")
                ->setVariants([
                    "sides"         => "Слева и справа от слайдов",
                    "sides_outside" => "Слева и справа с выездом наружу",
                    "top_left"      => "Сверху слева",
                    "top_center"    => "Сверху по центру",
                    "top_right"     => "Сверху справа",
                    "bottom_left"   => "Снизу слева",
                    "bottom_center" => "Снизу по центру",
                    "bottom_right"  => "Снизу справа",
                    "none"          => "Скрыты",
                ])
                ->setDefault("top_right")
                ,
        ];
    }
};
