<?php
if (!defined("EVA_READY_TO_FIRE")) die();

return new class extends ComponentOptionsSchema {
    public function fields(): array
    {
        return [
            "category_code" => ComponentOption::category()
                ->setGroup("Источник данных")
                ->setName("Категория")
                ->setDescription("Категория EVA CMS, по полям которой строится умный фильтр (можно переопределить через setProps(['category_code' => ...]))."),

            "fields" => ComponentOption::multipleGroup()
                ->setGroup("Источник данных")
                ->setName("Поля фильтра")
                ->setDescription("Список полей фильтра. Можно также передать через setProps(['fields' => [...]]).")
                ->setOptions([
                    "name" => ComponentOption::text()
                        ->setName("Название фильтра")
                        ->setDescription("Если оставить пустым — берётся название поля из структуры категории."),
                    "code" => ComponentOption::categoryField()
                        ->fromCategoryOption("category_code")
                        ->setName("Свойство категории")
                        ->req(),
                    "type" => ComponentOption::select()
                        ->setName("Тип фильтра")
                        ->setVariants([
                            "auto"          => "Авто (по типу поля)",
                            "checkboxlist"  => "Набор чекбоксов (справочник / список)",
                            "checkboxgroup" => "Набор чекбоксов (уникальные значения)",
                            "range"         => "Промежуток (числа + слайдер)",
                            "daterange"     => "Промежуток дат",
                            "text"          => "Строка (поиск по тексту)",
                            "select"        => "Выпадающий список",
                            "yesno"         => "Да / Нет",
                            "checkbox"      => "Одиночный чекбокс (флаг)",
                            "sections"      => "Разделы категории",
                        ])
                        ->setDefault("auto"),
                    "opened" => ComponentOption::bool()
                        ->setName("Раскрыт по умолчанию")
                        ->setDefault(false),
                    "unit" => ComponentOption::text()
                        ->setName("Единица измерения")
                        ->setDescription("Для типа «Промежуток», например: ₽, шт., см."),
                    "placeholder" => ComponentOption::text()
                        ->setName("Плейсхолдер")
                        ->setDescription("Подсказка для текстового поиска или выпадающего списка."),
                    "micro" => ComponentOption::text()
                        ->setName("SEF-микрокод в URL")
                        ->setDescription("Опциональный короткий код для ЧПУ (например: t, brand). Оставьте пустым для стандартного ?filter[...]."),
                ]),

            "param_name" => ComponentOption::text()
                ->setGroup("Источник данных")
                ->setName("GET-параметр фильтра")
                ->setDescription("Имя query-параметра в URL (по умолчанию: filter).")
                ->setDefault("filter"),

            "use_cache" => ComponentOption::bool()
                ->setGroup("Источник данных")
                ->setName("Управляемый кеш фасетов")
                ->setDescription("Включить useManagedCache() для запросов фасетных счётчиков и диапазонов.")
                ->setDefault(false),

            "title" => ComponentOption::text()
                ->setGroup("Внешний вид")
                ->setName("Заголовок фильтра")
                ->setDefault("Фильтр"),

            "show_counts" => ComponentOption::bool()
                ->setGroup("Внешний вид")
                ->setName("Показывать счётчики вариантов")
                ->setDefault(true),

            "show_selected_inline" => ComponentOption::bool()
                ->setGroup("Внешний вид")
                ->setName("Показывать выбранные чипы внутри фильтра")
                ->setDescription("Включите, если не размещаете отдельный подкомпонент -selected над списком.")
                ->setDefault(false),

            "show_mobile_trigger" => ComponentOption::bool()
                ->setGroup("Внешний вид")
                ->setName("Показывать встроенную мобильную кнопку")
                ->setDescription("Включите, если не размещаете отдельный подкомпонент -trigger в шапке каталога.")
                ->setDefault(false),

            "apply_btn_class" => ComponentOption::text()
                ->setGroup("Внешний вид")
                ->setName("Класс кнопки «Применить» (моб.)")
                ->setDefault("btnPrimary"),

            "trigger_btn_class" => ComponentOption::text()
                ->setGroup("Внешний вид")
                ->setName("Класс мобильной кнопки «Фильтр»")
                ->setDefault("btnSecondary"),

            "apply_btn_text" => ComponentOption::text()
                ->setGroup("Внешний вид")
                ->setName("Текст кнопки применения (моб.)")
                ->setDefault("Показать"),

            "reset_btn_text" => ComponentOption::text()
                ->setGroup("Внешний вид")
                ->setName("Текст кнопки сброса")
                ->setDefault("Сбросить всё"),
        ];
    }
};
