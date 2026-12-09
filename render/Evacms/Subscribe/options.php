<?php

if(!defined("EVA_READY_TO_FIRE")) die();

return new class extends ComponentOptionsSchema {
    public function fields(): array
    {
        return [
            "btn_sub_class" => ComponentOption::text()
                ->setName("Класс кнопки 'Подписаться'")
                ->setDefault("btnPrimary"),
            "chk_text" => ComponentOption::text()
                ->setName("Текст у чекбокса")
                ->setDefault("Даю согласие на обработку персональных данных"),

            "list_to_subscribe" => ComponentOption::modelItem()
                ->setName("Подписывать на список рассылки")
                ->setCategory("newsletters_contacts_list")
                ->req()


        ];
    }
};
