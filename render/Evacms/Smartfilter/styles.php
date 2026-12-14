<?php
if (!defined("EVA_READY_TO_FIRE")) die();

return [
    'name' => 'Smartfilter',
    '_stylesVersion' => 2,
    'breakpoints' => [
        'enabled' => ['bp1', 'bp2'],
    ],
    'components' => [
        [
            'id' => 'cmp_evacms_smartfilter',
            'name' => 'evacms-smartfilter',
            'html' => '<div style="max-width: 720px; display: flex; flex-direction: column; gap: 16px;" data-ignore>
  <div class="Evacms_SmartfilterSelected">
    <div class="Evacms_SmartfilterSelected__list">
      <span class="Evacms_SmartfilterSelected__chip">
        <span class="Evacms_SmartfilterSelected__chipName">Тип товара:</span>
        <span class="Evacms_SmartfilterSelected__chipVal">Тип 1</span>
        <button type="button" class="Evacms_SmartfilterSelected__chipRemove"><span class="mdi mdi-close"></span></button>
      </span>
      <span class="Evacms_SmartfilterSelected__chip">
        <span class="Evacms_SmartfilterSelected__chipName">Количество частей (от):</span>
        <span class="Evacms_SmartfilterSelected__chipVal">2</span>
        <button type="button" class="Evacms_SmartfilterSelected__chipRemove"><span class="mdi mdi-close"></span></button>
      </span>
      <button type="button" class="Evacms_SmartfilterSelected__resetBtn">
        <span>Сбросить всё</span>
        <span class="mdi mdi-close"></span>
      </button>
    </div>
  </div>
  <div class="Evacms_SmartfilterTrigger" style="display: block;">
    <button type="button" class="btnSecondary Evacms_SmartfilterTrigger__btn">
      <span class="Evacms_SmartfilterTrigger__inner">
        <span class="Evacms_SmartfilterTrigger__icon mdi mdi-tune-variant"></span>
        <span class="Evacms_SmartfilterTrigger__label">Фильтр</span>
        <span class="Evacms_SmartfilterTrigger__count is-visible">2</span>
      </span>
    </button>
  </div>
  <div class="Evacms_Smartfilter" style="max-width: 320px;">
    <aside class="Evacms_Smartfilter__panel" style="display: flex;">
      <div class="Evacms_Smartfilter__header">
        <div class="Evacms_Smartfilter__titleWrap">
          <span class="Evacms_Smartfilter__title">Фильтр</span>
          <span class="Evacms_Smartfilter__activeBadge">2</span>
        </div>
        <div class="Evacms_Smartfilter__headerActions">
          <button type="button" class="Evacms_Smartfilter__resetLink">Сбросить всё</button>
        </div>
      </div>
      <div class="Evacms_Smartfilter__body">
        <div class="Evacms_Smartfilter__group is-open">
          <button type="button" class="Evacms_Smartfilter__groupHeader" aria-expanded="true">
            <span class="Evacms_Smartfilter__groupTitleWrap"><span class="Evacms_Smartfilter__groupTitle">Название</span></span>
            <span class="Evacms_Smartfilter__groupChevron mdi mdi-chevron-down"></span>
          </button>
          <div class="Evacms_Smartfilter__groupContent" style="height: auto;">
            <div class="Evacms_Smartfilter__groupInner">
              <div class="Evacms_Smartfilter__textWrap">
                <span class="Evacms_Smartfilter__textIcon mdi mdi-magnify"></span>
                <input type="text" class="Evacms_Smartfilter__textInput" placeholder="Поиск по названию..." value="" />
                <button type="button" class="Evacms_Smartfilter__textClear is-visible"><span class="mdi mdi-close"></span></button>
              </div>
            </div>
          </div>
        </div>
        <div class="Evacms_Smartfilter__group is-open has-active">
          <button type="button" class="Evacms_Smartfilter__groupHeader" aria-expanded="true">
            <span class="Evacms_Smartfilter__groupTitleWrap">
              <span class="Evacms_Smartfilter__groupTitle">Количество частей</span>
              <span class="Evacms_Smartfilter__groupActiveDot"></span>
            </span>
            <span class="Evacms_Smartfilter__groupChevron mdi mdi-chevron-down"></span>
          </button>
          <div class="Evacms_Smartfilter__groupContent" style="height: auto;">
            <div class="Evacms_Smartfilter__groupInner">
              <div class="Evacms_Smartfilter__sliderWrap">
                <div class="Evacms_Smartfilter__slider">
                  <div class="Evacms_Smartfilter__sliderTrack">
                    <div class="Evacms_Smartfilter__sliderFill" style="left: 20%; width: 55%;"></div>
                    <div class="Evacms_Smartfilter__sliderThumb Evacms_Smartfilter__sliderThumb--min" style="left: 20%;"></div>
                    <div class="Evacms_Smartfilter__sliderThumb Evacms_Smartfilter__sliderThumb--max" style="left: 75%;"></div>
                  </div>
                </div>
                <div class="Evacms_Smartfilter__rangeInputs">
                  <label class="Evacms_Smartfilter__rangeField">
                    <span class="Evacms_Smartfilter__rangeFieldLabel">От</span>
                    <input type="text" class="Evacms_Smartfilter__rangeInput" value="2" />
                  </label>
                  <label class="Evacms_Smartfilter__rangeField">
                    <span class="Evacms_Smartfilter__rangeFieldLabel">До</span>
                    <input type="text" class="Evacms_Smartfilter__rangeInput" value="8" />
                  </label>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="Evacms_Smartfilter__group is-open has-active">
          <button type="button" class="Evacms_Smartfilter__groupHeader" aria-expanded="true">
            <span class="Evacms_Smartfilter__groupTitleWrap">
              <span class="Evacms_Smartfilter__groupTitle">Тип товара</span>
              <span class="Evacms_Smartfilter__groupActiveDot"></span>
            </span>
            <span class="Evacms_Smartfilter__groupChevron mdi mdi-chevron-down"></span>
          </button>
          <div class="Evacms_Smartfilter__groupContent" style="height: auto;">
            <div class="Evacms_Smartfilter__groupInner">
              <div class="Evacms_Smartfilter__checkboxList">
                <div class="Evacms_Smartfilter__searchWrap">
                  <span class="Evacms_Smartfilter__searchIcon mdi mdi-magnify"></span>
                  <input type="text" class="Evacms_Smartfilter__searchInput" placeholder="Найти в списке..." />
                </div>
                <div class="Evacms_Smartfilter__list">
                  <label class="Evacms_Smartfilter__option is-checked">
                    <input type="checkbox" class="Evacms_Smartfilter__checkboxInput" checked="checked" />
                    <span class="Evacms_Smartfilter__checkboxBox"><span class="Evacms_Smartfilter__checkboxMark mdi mdi-check"></span></span>
                    <span class="Evacms_Smartfilter__optionLabel">Тип 1</span>
                    <span class="Evacms_Smartfilter__optionCount">5</span>
                  </label>
                  <label class="Evacms_Smartfilter__option">
                    <input type="checkbox" class="Evacms_Smartfilter__checkboxInput" />
                    <span class="Evacms_Smartfilter__checkboxBox"><span class="Evacms_Smartfilter__checkboxMark mdi mdi-check"></span></span>
                    <span class="Evacms_Smartfilter__optionLabel">Тип 2</span>
                    <span class="Evacms_Smartfilter__optionCount">3</span>
                  </label>
                  <label class="Evacms_Smartfilter__option is-disabled">
                    <input type="checkbox" class="Evacms_Smartfilter__checkboxInput" disabled="disabled" />
                    <span class="Evacms_Smartfilter__checkboxBox"><span class="Evacms_Smartfilter__checkboxMark mdi mdi-check"></span></span>
                    <span class="Evacms_Smartfilter__optionLabel">Недоступный</span>
                    <span class="Evacms_Smartfilter__optionCount">0</span>
                  </label>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </aside>
  </div>
</div>',
            'selectors' => [
                '.Evacms_Smartfilter__bodyLocked',
                '.Evacms_Smartfilter',
                '.Evacms_Smartfilter .Evacms_Smartfilter__backdrop',
                '.Evacms_Smartfilter .Evacms_Smartfilter__panel',
                '.Evacms_Smartfilter .Evacms_Smartfilter__header',
                '.Evacms_Smartfilter .Evacms_Smartfilter__titleWrap',
                '.Evacms_Smartfilter .Evacms_Smartfilter__title',
                '.Evacms_Smartfilter .Evacms_Smartfilter__activeBadge',
                '.Evacms_Smartfilter .Evacms_Smartfilter__headerActions',
                '.Evacms_Smartfilter .Evacms_Smartfilter__resetLink',
                '.Evacms_Smartfilter .Evacms_Smartfilter__closeBtn',
                '.Evacms_Smartfilter .Evacms_Smartfilter__selectedInline',
                '.Evacms_Smartfilter .Evacms_Smartfilter__body',
                '.Evacms_Smartfilter .Evacms_Smartfilter__empty',
                '.Evacms_Smartfilter .Evacms_Smartfilter__footer',
                '.Evacms_Smartfilter .Evacms_Smartfilter__applyBtn',
                '.Evacms_Smartfilter .Evacms_Smartfilter__group',
                '.Evacms_Smartfilter .Evacms_Smartfilter__groupHeader',
                '.Evacms_Smartfilter .Evacms_Smartfilter__groupTitleWrap',
                '.Evacms_Smartfilter .Evacms_Smartfilter__groupActiveDot',
                '.Evacms_Smartfilter .Evacms_Smartfilter__groupChevron',
                '.Evacms_Smartfilter .Evacms_Smartfilter__groupContent',
                '.Evacms_Smartfilter .Evacms_Smartfilter__groupInner',
                '.Evacms_Smartfilter .Evacms_Smartfilter__textWrap',
                '.Evacms_Smartfilter .Evacms_Smartfilter__textIcon',
                '.Evacms_Smartfilter .Evacms_Smartfilter__textInput',
                '.Evacms_Smartfilter .Evacms_Smartfilter__textClear',
                '.Evacms_Smartfilter .Evacms_Smartfilter__searchWrap',
                '.Evacms_Smartfilter .Evacms_Smartfilter__searchIcon',
                '.Evacms_Smartfilter .Evacms_Smartfilter__searchInput',
                '.Evacms_Smartfilter .Evacms_Smartfilter__list',
                '.Evacms_Smartfilter .Evacms_Smartfilter__option',
                '.Evacms_Smartfilter .Evacms_Smartfilter__checkboxInput',
                '.Evacms_Smartfilter .Evacms_Smartfilter__checkboxBox',
                '.Evacms_Smartfilter .Evacms_Smartfilter__checkboxMark',
                '.Evacms_Smartfilter .Evacms_Smartfilter__optionLabel',
                '.Evacms_Smartfilter .Evacms_Smartfilter__optionCount',
                '.Evacms_Smartfilter .Evacms_Smartfilter__emptyOptions',
                '.Evacms_Smartfilter .Evacms_Smartfilter__selectWrap',
                '.Evacms_Smartfilter .Evacms_Smartfilter__select',
                '.Evacms_Smartfilter .Evacms_Smartfilter__selectChevron',
                '.Evacms_Smartfilter .Evacms_Smartfilter__slider',
                '.Evacms_Smartfilter .Evacms_Smartfilter__sliderTrack',
                '.Evacms_Smartfilter .Evacms_Smartfilter__sliderFill',
                '.Evacms_Smartfilter .Evacms_Smartfilter__sliderThumb',
                '.Evacms_Smartfilter .Evacms_Smartfilter__rangeInputs',
                '.Evacms_Smartfilter .Evacms_Smartfilter__rangeField',
                '.Evacms_Smartfilter .Evacms_Smartfilter__rangeFieldLabel',
                '.Evacms_Smartfilter .Evacms_Smartfilter__rangeInput',
                '.Evacms_Smartfilter .Evacms_Smartfilter__dateInputs',
                '.Evacms_Smartfilter .Evacms_Smartfilter__dateField',
                '.Evacms_Smartfilter .Evacms_Smartfilter__dateFieldLabel',
                '.Evacms_Smartfilter .Evacms_Smartfilter__dateInput',
                '.Evacms_SmartfilterSelected',
                '.Evacms_SmartfilterSelected .Evacms_SmartfilterSelected__list',
                '.Evacms_SmartfilterSelected .Evacms_SmartfilterSelected__chip',
                '.Evacms_SmartfilterSelected .Evacms_SmartfilterSelected__chipName',
                '.Evacms_SmartfilterSelected .Evacms_SmartfilterSelected__chipVal',
                '.Evacms_SmartfilterSelected .Evacms_SmartfilterSelected__chipRemove',
                '.Evacms_SmartfilterSelected .Evacms_SmartfilterSelected__resetBtn',
                '.Evacms_SmartfilterTrigger',
                '.Evacms_SmartfilterTrigger .Evacms_SmartfilterTrigger__btn',
                '.Evacms_SmartfilterTrigger .Evacms_SmartfilterTrigger__inner',
                '.Evacms_SmartfilterTrigger .Evacms_SmartfilterTrigger__icon',
                '.Evacms_SmartfilterTrigger .Evacms_SmartfilterTrigger__count',
            ],
            'customSelectors' => [
                '.Evacms_Smartfilter.is-loading',
                '.Evacms_Smartfilter.is-mobile-open .Evacms_Smartfilter__backdrop',
                '.Evacms_Smartfilter.is-mobile-open .Evacms_Smartfilter__panel',
                '.Evacms_Smartfilter .Evacms_Smartfilter__resetLink:hover',
                '.Evacms_Smartfilter .Evacms_Smartfilter__closeBtn:hover',
                '.Evacms_Smartfilter .Evacms_Smartfilter__group:last-child',
                '.Evacms_Smartfilter .Evacms_Smartfilter__groupHeader:hover',
                '.Evacms_Smartfilter .Evacms_Smartfilter__group.is-open .Evacms_Smartfilter__groupChevron',
                '.Evacms_Smartfilter .Evacms_Smartfilter__textWrap:focus-within .Evacms_Smartfilter__textIcon',
                '.Evacms_Smartfilter .Evacms_Smartfilter__textInput::placeholder',
                '.Evacms_Smartfilter .Evacms_Smartfilter__textInput:hover',
                '.Evacms_Smartfilter .Evacms_Smartfilter__textInput:focus',
                '.Evacms_Smartfilter .Evacms_Smartfilter__textClear.is-visible',
                '.Evacms_Smartfilter .Evacms_Smartfilter__textClear:hover',
                '.Evacms_Smartfilter .Evacms_Smartfilter__searchInput:focus',
                '.Evacms_Smartfilter .Evacms_Smartfilter__option:hover',
                '.Evacms_Smartfilter .Evacms_Smartfilter__option.is-checked',
                '.Evacms_Smartfilter .Evacms_Smartfilter__option.is-disabled',
                '.Evacms_Smartfilter .Evacms_Smartfilter__option.is-hidden',
                '.Evacms_Smartfilter .Evacms_Smartfilter__option:hover .Evacms_Smartfilter__checkboxBox',
                '.Evacms_Smartfilter .Evacms_Smartfilter__checkboxInput:focus-visible + .Evacms_Smartfilter__checkboxBox',
                '.Evacms_Smartfilter .Evacms_Smartfilter__checkboxInput:checked + .Evacms_Smartfilter__checkboxBox',
                '.Evacms_Smartfilter .Evacms_Smartfilter__checkboxInput:checked + .Evacms_Smartfilter__checkboxBox .Evacms_Smartfilter__checkboxMark',
                '.Evacms_Smartfilter .Evacms_Smartfilter__option.is-checked .Evacms_Smartfilter__optionLabel',
                '.Evacms_Smartfilter .Evacms_Smartfilter__select:hover',
                '.Evacms_Smartfilter .Evacms_Smartfilter__select:focus',
                '.Evacms_Smartfilter .Evacms_Smartfilter__sliderWrap.is-disabled',
                '.Evacms_Smartfilter .Evacms_Smartfilter__sliderThumb:hover',
                '.Evacms_Smartfilter .Evacms_Smartfilter__sliderThumb:focus-visible',
                '.Evacms_Smartfilter .Evacms_Smartfilter__sliderWrap.is-dragging .Evacms_Smartfilter__sliderThumb',
                '.Evacms_Smartfilter .Evacms_Smartfilter__rangeInput::placeholder',
                '.Evacms_Smartfilter .Evacms_Smartfilter__rangeInput:hover',
                '.Evacms_Smartfilter .Evacms_Smartfilter__rangeInput:focus',
                '.Evacms_Smartfilter .Evacms_Smartfilter__dateInput:hover',
                '.Evacms_Smartfilter .Evacms_Smartfilter__dateInput:focus',
                '.Evacms_SmartfilterSelected.is-empty',
                '.Evacms_SmartfilterSelected .Evacms_SmartfilterSelected__chipRemove:hover',
                '.Evacms_SmartfilterSelected .Evacms_SmartfilterSelected__resetBtn:hover',
                '.Evacms_SmartfilterTrigger .Evacms_SmartfilterTrigger__count.is-visible',
            ],
            'groupId' => null,
            'strictSelectors' => false,
        ],
    ],
    'groups' => [],
    'styles' => [
        'bp1' => [
            'cmp_evacms_smartfilter' => [
                '.Evacms_Smartfilter__bodyLocked' => [
                    'overflow' => [
                        'value' => 'hidden',
                    ],
                ],
                '.Evacms_Smartfilter' => [
                    'position' => [
                        'position' => 'relative',
                    ],
                    'transition' => [
                        [
                            'property' => 'opacity',
                            'duration' => '180ms',
                            'timing' => 'cubic-bezier(0.22, 1, 0.36, 1)',
                            'delay' => '0s',
                        ],
                    ],
                ],
                '.Evacms_Smartfilter.is-loading' => [
                    '_rawCss' => 'opacity: 0.65; pointer-events: none;',
                ],
                '.Evacms_Smartfilter .Evacms_Smartfilter__backdrop' => [
                    'display' => [
                        'value' => 'none',
                    ],
                    'position' => [
                        'position' => 'fixed',
                        'top' => '0px',
                        'right' => '0px',
                        'bottom' => '0px',
                        'left' => '0px',
                        'zIndex' => '9990',
                    ],
                    'background' => [
                        'color' => 'color-mix(in srgb, var(--const-b), transparent 55%)',
                    ],
                    '_rawCss' => 'backdrop-filter: blur(2px); -webkit-backdrop-filter: blur(2px);',
                ],
                '.Evacms_Smartfilter.is-mobile-open .Evacms_Smartfilter__backdrop' => [
                    'display' => [
                        'value' => 'block',
                    ],
                ],
                '.Evacms_Smartfilter .Evacms_Smartfilter__panel' => [
                    'display' => [
                        'value' => 'none',
                    ],
                    'flex' => [
                        'direction' => 'column',
                    ],
                    'background' => [
                        'color' => 'var(--const-w)',
                    ],
                    'border' => [
                        'top' => [
                            'width' => '1px',
                            'style' => 'solid',
                            'color' => 'var(--bw-100)',
                        ],
                        'right' => [
                            'width' => '1px',
                            'style' => 'solid',
                            'color' => 'var(--bw-100)',
                        ],
                        'bottom' => [
                            'width' => '1px',
                            'style' => 'solid',
                            'color' => 'var(--bw-100)',
                        ],
                        'left' => [
                            'width' => '1px',
                            'style' => 'solid',
                            'color' => 'var(--bw-100)',
                        ],
                    ],
                    'radius' => [
                        'tl' => '14px',
                        'tr' => '14px',
                        'br' => '14px',
                        'bl' => '14px',
                    ],
                    'shadow' => [
                        [
                            'inset' => false,
                            'x' => '0px',
                            'y' => '1px',
                            'blur' => '3px',
                            'spread' => '0px',
                            'color' => 'color-mix(in srgb, var(--const-b), transparent 94%)',
                        ],
                    ],
                    'overflow' => [
                        'value' => 'hidden',
                    ],
                ],
                '.Evacms_Smartfilter.is-mobile-open .Evacms_Smartfilter__panel' => [
                    'display' => [
                        'value' => 'flex',
                    ],
                    'position' => [
                        'position' => 'fixed',
                        'top' => '0px',
                        'left' => '0px',
                        'bottom' => '0px',
                        'zIndex' => '9995',
                    ],
                    'size' => [
                        'width' => '100%',
                        'maxWidth' => '380px',
                    ],
                    'radius' => [
                        'tl' => '0px',
                        'tr' => '0px',
                        'br' => '0px',
                        'bl' => '0px',
                    ],
                    'border' => [
                        'top' => [
                            'width' => '0px',
                            'style' => 'none',
                            'color' => 'transparent',
                        ],
                        'right' => [
                            'width' => '0px',
                            'style' => 'none',
                            'color' => 'transparent',
                        ],
                        'bottom' => [
                            'width' => '0px',
                            'style' => 'none',
                            'color' => 'transparent',
                        ],
                        'left' => [
                            'width' => '0px',
                            'style' => 'none',
                            'color' => 'transparent',
                        ],
                    ],
                    'shadow' => [
                        [
                            'inset' => false,
                            'x' => '4px',
                            'y' => '0px',
                            'blur' => '28px',
                            'spread' => '0px',
                            'color' => 'color-mix(in srgb, var(--const-b), transparent 82%)',
                        ],
                    ],
                ],
                '.Evacms_Smartfilter .Evacms_Smartfilter__header' => [
                    'display' => [
                        'value' => 'flex',
                    ],
                    'flex' => [
                        'align' => 'center',
                        'justify' => 'space-between',
                        'gap' => '12px',
                    ],
                    'padding' => [
                        'top' => '16px',
                        'right' => '18px',
                        'bottom' => '14px',
                        'left' => '18px',
                    ],
                    'border' => [
                        'bottom' => [
                            'width' => '1px',
                            'style' => 'solid',
                            'color' => 'var(--bw-100)',
                        ],
                    ],
                    'background' => [
                        'color' => 'var(--const-w)',
                    ],
                    'flexItem' => [
                        'flex' => '0 0 auto',
                    ],
                ],
                '.Evacms_Smartfilter .Evacms_Smartfilter__titleWrap' => [
                    'display' => [
                        'value' => 'flex',
                    ],
                    'flex' => [
                        'align' => 'center',
                        'gap' => '8px',
                    ],
                    'size' => [
                        'minWidth' => '0px',
                    ],
                ],
                '.Evacms_Smartfilter .Evacms_Smartfilter__title' => [
                    'font' => [
                        'size' => '16px',
                        'weight' => '600',
                        'lineHeight' => '1.3',
                        'color' => 'var(--bw-900)',
                    ],
                ],
                '.Evacms_Smartfilter .Evacms_Smartfilter__activeBadge' => [
                    'display' => [
                        'value' => 'inline-flex',
                    ],
                    'flex' => [
                        'align' => 'center',
                        'justify' => 'center',
                    ],
                    'size' => [
                        'minWidth' => '22px',
                        'height' => '22px',
                    ],
                    'padding' => [
                        'top' => '0px',
                        'right' => '7px',
                        'bottom' => '0px',
                        'left' => '7px',
                    ],
                    'radius' => [
                        'tl' => '999px',
                        'tr' => '999px',
                        'br' => '999px',
                        'bl' => '999px',
                    ],
                    'background' => [
                        'color' => 'var(--pc-50)',
                    ],
                    'font' => [
                        'size' => '12px',
                        'weight' => '600',
                        'lineHeight' => '1',
                        'color' => 'var(--pc-700)',
                    ],
                    '_rawCss' => 'font-variant-numeric: tabular-nums;',
                ],
                '.Evacms_Smartfilter .Evacms_Smartfilter__headerActions' => [
                    'display' => [
                        'value' => 'flex',
                    ],
                    'flex' => [
                        'align' => 'center',
                        'gap' => '8px',
                    ],
                    'flexItem' => [
                        'flex' => '0 0 auto',
                    ],
                ],
                '.Evacms_Smartfilter .Evacms_Smartfilter__resetLink' => [
                    'padding' => [
                        'top' => '4px',
                        'right' => '6px',
                        'bottom' => '4px',
                        'left' => '6px',
                    ],
                    'border' => [
                        'top' => [
                            'width' => '0px',
                            'style' => 'none',
                            'color' => 'transparent',
                        ],
                        'right' => [
                            'width' => '0px',
                            'style' => 'none',
                            'color' => 'transparent',
                        ],
                        'bottom' => [
                            'width' => '0px',
                            'style' => 'none',
                            'color' => 'transparent',
                        ],
                        'left' => [
                            'width' => '0px',
                            'style' => 'none',
                            'color' => 'transparent',
                        ],
                    ],
                    'radius' => [
                        'tl' => '6px',
                        'tr' => '6px',
                        'br' => '6px',
                        'bl' => '6px',
                    ],
                    'background' => [
                        'color' => 'transparent',
                    ],
                    'font' => [
                        'family' => 'inherit',
                        'size' => '13px',
                        'weight' => '500',
                        'lineHeight' => '1.2',
                        'color' => 'var(--bw-500)',
                    ],
                    'ux' => [
                        'cursor' => 'pointer',
                    ],
                    'transition' => [
                        [
                            'property' => 'color',
                            'duration' => '160ms',
                            'timing' => 'cubic-bezier(0.22, 1, 0.36, 1)',
                            'delay' => '0s',
                        ],
                        [
                            'property' => 'background-color',
                            'duration' => '160ms',
                            'timing' => 'cubic-bezier(0.22, 1, 0.36, 1)',
                            'delay' => '0s',
                        ],
                    ],
                ],
                '.Evacms_Smartfilter .Evacms_Smartfilter__resetLink:hover' => [
                    'background' => [
                        'color' => 'var(--bw-50)',
                    ],
                    'font' => [
                        'color' => 'var(--pc-600)',
                    ],
                ],
                '.Evacms_Smartfilter .Evacms_Smartfilter__closeBtn' => [
                    'display' => [
                        'value' => 'inline-flex',
                    ],
                    'flex' => [
                        'align' => 'center',
                        'justify' => 'center',
                    ],
                    'size' => [
                        'width' => '32px',
                        'height' => '32px',
                    ],
                    'padding' => [
                        'top' => '0px',
                        'right' => '0px',
                        'bottom' => '0px',
                        'left' => '0px',
                    ],
                    'border' => [
                        'top' => [
                            'width' => '0px',
                            'style' => 'none',
                            'color' => 'transparent',
                        ],
                        'right' => [
                            'width' => '0px',
                            'style' => 'none',
                            'color' => 'transparent',
                        ],
                        'bottom' => [
                            'width' => '0px',
                            'style' => 'none',
                            'color' => 'transparent',
                        ],
                        'left' => [
                            'width' => '0px',
                            'style' => 'none',
                            'color' => 'transparent',
                        ],
                    ],
                    'radius' => [
                        'tl' => '8px',
                        'tr' => '8px',
                        'br' => '8px',
                        'bl' => '8px',
                    ],
                    'background' => [
                        'color' => 'var(--bw-50)',
                    ],
                    'font' => [
                        'size' => '20px',
                        'lineHeight' => '1',
                        'color' => 'var(--bw-700)',
                    ],
                    'ux' => [
                        'cursor' => 'pointer',
                    ],
                    'transition' => [
                        [
                            'property' => 'background-color',
                            'duration' => '160ms',
                            'timing' => 'cubic-bezier(0.22, 1, 0.36, 1)',
                            'delay' => '0s',
                        ],
                    ],
                ],
                '.Evacms_Smartfilter .Evacms_Smartfilter__closeBtn:hover' => [
                    'background' => [
                        'color' => 'var(--bw-100)',
                    ],
                ],
                '.Evacms_Smartfilter .Evacms_Smartfilter__selectedInline' => [
                    'padding' => [
                        'top' => '12px',
                        'right' => '18px',
                        'bottom' => '0px',
                        'left' => '18px',
                    ],
                    'flexItem' => [
                        'flex' => '0 0 auto',
                    ],
                ],
                '.Evacms_Smartfilter .Evacms_Smartfilter__body' => [
                    'flexItem' => [
                        'flex' => '1 1 auto',
                    ],
                    'overflow' => [
                        'y' => 'auto',
                        'x' => 'hidden',
                    ],
                    '_rawCss' => 'scrollbar-width: thin;',
                ],
                '.Evacms_Smartfilter .Evacms_Smartfilter__empty' => [
                    'padding' => [
                        'top' => '20px',
                        'right' => '18px',
                        'bottom' => '20px',
                        'left' => '18px',
                    ],
                    'font' => [
                        'size' => '14px',
                        'lineHeight' => '1.5',
                        'color' => 'var(--bw-500)',
                    ],
                ],
                '.Evacms_Smartfilter .Evacms_Smartfilter__footer' => [
                    'padding' => [
                        'top' => '12px',
                        'right' => '18px',
                        'bottom' => '16px',
                        'left' => '18px',
                    ],
                    'border' => [
                        'top' => [
                            'width' => '1px',
                            'style' => 'solid',
                            'color' => 'var(--bw-100)',
                        ],
                    ],
                    'background' => [
                        'color' => 'var(--const-w)',
                    ],
                    'flexItem' => [
                        'flex' => '0 0 auto',
                    ],
                ],
                '.Evacms_Smartfilter .Evacms_Smartfilter__applyBtn' => [
                    'size' => [
                        'width' => '100%',
                    ],
                    '_rawCss' => 'justify-content: center;',
                ],
                '.Evacms_Smartfilter .Evacms_Smartfilter__group' => [
                    'border' => [
                        'bottom' => [
                            'width' => '1px',
                            'style' => 'solid',
                            'color' => 'var(--bw-100)',
                        ],
                    ],
                ],
                '.Evacms_Smartfilter .Evacms_Smartfilter__group:last-child' => [
                    'border' => [
                        'bottom' => [
                            'width' => '0px',
                            'style' => 'none',
                            'color' => 'transparent',
                        ],
                    ],
                ],
                '.Evacms_Smartfilter .Evacms_Smartfilter__groupHeader' => [
                    'display' => [
                        'value' => 'flex',
                    ],
                    'flex' => [
                        'align' => 'center',
                        'justify' => 'space-between',
                        'gap' => '12px',
                    ],
                    'size' => [
                        'width' => '100%',
                    ],
                    'padding' => [
                        'top' => '14px',
                        'right' => '18px',
                        'bottom' => '14px',
                        'left' => '18px',
                    ],
                    'border' => [
                        'top' => [
                            'width' => '0px',
                            'style' => 'none',
                            'color' => 'transparent',
                        ],
                        'right' => [
                            'width' => '0px',
                            'style' => 'none',
                            'color' => 'transparent',
                        ],
                        'bottom' => [
                            'width' => '0px',
                            'style' => 'none',
                            'color' => 'transparent',
                        ],
                        'left' => [
                            'width' => '0px',
                            'style' => 'none',
                            'color' => 'transparent',
                        ],
                    ],
                    'background' => [
                        'color' => 'transparent',
                    ],
                    'font' => [
                        'family' => 'inherit',
                        'size' => '14px',
                        'weight' => '600',
                        'lineHeight' => '1.35',
                        'color' => 'var(--bw-900)',
                        'align' => 'left',
                    ],
                    'ux' => [
                        'cursor' => 'pointer',
                    ],
                    'transition' => [
                        [
                            'property' => 'background-color',
                            'duration' => '150ms',
                            'timing' => 'cubic-bezier(0.22, 1, 0.36, 1)',
                            'delay' => '0s',
                        ],
                    ],
                ],
                '.Evacms_Smartfilter .Evacms_Smartfilter__groupHeader:hover' => [
                    'background' => [
                        'color' => 'var(--bw-50)',
                    ],
                ],
                '.Evacms_Smartfilter .Evacms_Smartfilter__groupTitleWrap' => [
                    'display' => [
                        'value' => 'inline-flex',
                    ],
                    'flex' => [
                        'align' => 'center',
                        'gap' => '8px',
                    ],
                    'size' => [
                        'minWidth' => '0px',
                    ],
                ],
                '.Evacms_Smartfilter .Evacms_Smartfilter__groupActiveDot' => [
                    'display' => [
                        'value' => 'inline-block',
                    ],
                    'size' => [
                        'width' => '7px',
                        'height' => '7px',
                    ],
                    'radius' => [
                        'tl' => '999px',
                        'tr' => '999px',
                        'br' => '999px',
                        'bl' => '999px',
                    ],
                    'background' => [
                        'color' => 'var(--pc-500)',
                    ],
                    'flexItem' => [
                        'flex' => '0 0 auto',
                    ],
                ],
                '.Evacms_Smartfilter .Evacms_Smartfilter__groupChevron' => [
                    'font' => [
                        'size' => '20px',
                        'lineHeight' => '1',
                        'color' => 'var(--bw-400)',
                    ],
                    'flexItem' => [
                        'flex' => '0 0 auto',
                    ],
                    'transform' => [
                        'rotate' => '0deg',
                    ],
                    'transition' => [
                        [
                            'property' => 'transform',
                            'duration' => '200ms',
                            'timing' => 'cubic-bezier(0.22, 1, 0.36, 1)',
                            'delay' => '0s',
                        ],
                        [
                            'property' => 'color',
                            'duration' => '150ms',
                            'timing' => 'cubic-bezier(0.22, 1, 0.36, 1)',
                            'delay' => '0s',
                        ],
                    ],
                ],
                '.Evacms_Smartfilter .Evacms_Smartfilter__group.is-open .Evacms_Smartfilter__groupChevron' => [
                    'font' => [
                        'color' => 'var(--bw-700)',
                    ],
                    'transform' => [
                        'rotate' => '180deg',
                    ],
                ],
                '.Evacms_Smartfilter .Evacms_Smartfilter__groupContent' => [
                    'overflow' => [
                        'value' => 'hidden',
                    ],
                    'transition' => [
                        [
                            'property' => 'height',
                            'duration' => '220ms',
                            'timing' => 'cubic-bezier(0.22, 1, 0.36, 1)',
                            'delay' => '0s',
                        ],
                    ],
                ],
                '.Evacms_Smartfilter .Evacms_Smartfilter__groupInner' => [
                    'padding' => [
                        'top' => '2px',
                        'right' => '18px',
                        'bottom' => '16px',
                        'left' => '18px',
                    ],
                ],
                '.Evacms_Smartfilter .Evacms_Smartfilter__textWrap' => [
                    'position' => [
                        'position' => 'relative',
                    ],
                ],
                '.Evacms_Smartfilter .Evacms_Smartfilter__textIcon' => [
                    'position' => [
                        'position' => 'absolute',
                        'top' => '50%',
                        'left' => '12px',
                    ],
                    'font' => [
                        'size' => '18px',
                        'lineHeight' => '1',
                        'color' => 'var(--bw-400)',
                    ],
                    'ux' => [
                        'pointerEvents' => 'none',
                    ],
                    'transition' => [
                        [
                            'property' => 'color',
                            'duration' => '160ms',
                            'timing' => 'cubic-bezier(0.22, 1, 0.36, 1)',
                            'delay' => '0s',
                        ],
                    ],
                    '_rawCss' => 'transform: translateY(-50%);',
                ],
                '.Evacms_Smartfilter .Evacms_Smartfilter__textWrap:focus-within .Evacms_Smartfilter__textIcon' => [
                    'font' => [
                        'color' => 'var(--pc-500)',
                    ],
                ],
                '.Evacms_Smartfilter .Evacms_Smartfilter__textInput' => [
                    'size' => [
                        'width' => '100%',
                        'height' => '40px',
                    ],
                    'padding' => [
                        'top' => '0px',
                        'right' => '34px',
                        'bottom' => '0px',
                        'left' => '36px',
                    ],
                    'border' => [
                        'top' => [
                            'width' => '1px',
                            'style' => 'solid',
                            'color' => 'var(--bw-200)',
                        ],
                        'right' => [
                            'width' => '1px',
                            'style' => 'solid',
                            'color' => 'var(--bw-200)',
                        ],
                        'bottom' => [
                            'width' => '1px',
                            'style' => 'solid',
                            'color' => 'var(--bw-200)',
                        ],
                        'left' => [
                            'width' => '1px',
                            'style' => 'solid',
                            'color' => 'var(--bw-200)',
                        ],
                    ],
                    'radius' => [
                        'tl' => '9px',
                        'tr' => '9px',
                        'br' => '9px',
                        'bl' => '9px',
                    ],
                    'background' => [
                        'color' => 'var(--const-w)',
                    ],
                    'font' => [
                        'family' => 'inherit',
                        'size' => '14px',
                        'lineHeight' => '1.4',
                        'color' => 'var(--bw-900)',
                    ],
                    'outline' => [
                        'width' => '0px',
                        'style' => 'none',
                        'color' => 'transparent',
                    ],
                    'transition' => [
                        [
                            'property' => 'border-color',
                            'duration' => '160ms',
                            'timing' => 'cubic-bezier(0.22, 1, 0.36, 1)',
                            'delay' => '0s',
                        ],
                        [
                            'property' => 'box-shadow',
                            'duration' => '160ms',
                            'timing' => 'cubic-bezier(0.22, 1, 0.36, 1)',
                            'delay' => '0s',
                        ],
                    ],
                ],
                '.Evacms_Smartfilter .Evacms_Smartfilter__textInput::placeholder' => [
                    'font' => [
                        'color' => 'var(--bw-400)',
                    ],
                ],
                '.Evacms_Smartfilter .Evacms_Smartfilter__textInput:hover' => [
                    'border' => [
                        'top' => [
                            'width' => '1px',
                            'style' => 'solid',
                            'color' => 'var(--bw-300)',
                        ],
                        'right' => [
                            'width' => '1px',
                            'style' => 'solid',
                            'color' => 'var(--bw-300)',
                        ],
                        'bottom' => [
                            'width' => '1px',
                            'style' => 'solid',
                            'color' => 'var(--bw-300)',
                        ],
                        'left' => [
                            'width' => '1px',
                            'style' => 'solid',
                            'color' => 'var(--bw-300)',
                        ],
                    ],
                ],
                '.Evacms_Smartfilter .Evacms_Smartfilter__textInput:focus' => [
                    'border' => [
                        'top' => [
                            'width' => '1px',
                            'style' => 'solid',
                            'color' => 'var(--pc-500)',
                        ],
                        'right' => [
                            'width' => '1px',
                            'style' => 'solid',
                            'color' => 'var(--pc-500)',
                        ],
                        'bottom' => [
                            'width' => '1px',
                            'style' => 'solid',
                            'color' => 'var(--pc-500)',
                        ],
                        'left' => [
                            'width' => '1px',
                            'style' => 'solid',
                            'color' => 'var(--pc-500)',
                        ],
                    ],
                    'shadow' => [
                        [
                            'inset' => false,
                            'x' => '0px',
                            'y' => '0px',
                            'blur' => '0px',
                            'spread' => '3px',
                            'color' => 'color-mix(in srgb, var(--pc-500), transparent 84%)',
                        ],
                    ],
                ],
                '.Evacms_Smartfilter .Evacms_Smartfilter__textClear' => [
                    'display' => [
                        'value' => 'none',
                    ],
                    'position' => [
                        'position' => 'absolute',
                        'top' => '50%',
                        'right' => '6px',
                    ],
                    'size' => [
                        'width' => '26px',
                        'height' => '26px',
                    ],
                    'padding' => [
                        'top' => '0px',
                        'right' => '0px',
                        'bottom' => '0px',
                        'left' => '0px',
                    ],
                    'border' => [
                        'top' => [
                            'width' => '0px',
                            'style' => 'none',
                            'color' => 'transparent',
                        ],
                        'right' => [
                            'width' => '0px',
                            'style' => 'none',
                            'color' => 'transparent',
                        ],
                        'bottom' => [
                            'width' => '0px',
                            'style' => 'none',
                            'color' => 'transparent',
                        ],
                        'left' => [
                            'width' => '0px',
                            'style' => 'none',
                            'color' => 'transparent',
                        ],
                    ],
                    'radius' => [
                        'tl' => '6px',
                        'tr' => '6px',
                        'br' => '6px',
                        'bl' => '6px',
                    ],
                    'background' => [
                        'color' => 'transparent',
                    ],
                    'font' => [
                        'size' => '16px',
                        'lineHeight' => '1',
                        'color' => 'var(--bw-400)',
                    ],
                    'ux' => [
                        'cursor' => 'pointer',
                    ],
                    'transition' => [
                        [
                            'property' => 'color',
                            'duration' => '150ms',
                            'timing' => 'cubic-bezier(0.22, 1, 0.36, 1)',
                            'delay' => '0s',
                        ],
                        [
                            'property' => 'background-color',
                            'duration' => '150ms',
                            'timing' => 'cubic-bezier(0.22, 1, 0.36, 1)',
                            'delay' => '0s',
                        ],
                    ],
                    '_rawCss' => 'transform: translateY(-50%); align-items: center; justify-content: center;',
                ],
                '.Evacms_Smartfilter .Evacms_Smartfilter__textClear.is-visible' => [
                    'display' => [
                        'value' => 'inline-flex',
                    ],
                ],
                '.Evacms_Smartfilter .Evacms_Smartfilter__textClear:hover' => [
                    'background' => [
                        'color' => 'var(--bw-100)',
                    ],
                    'font' => [
                        'color' => 'var(--bw-800)',
                    ],
                ],
                '.Evacms_Smartfilter .Evacms_Smartfilter__searchWrap' => [
                    'position' => [
                        'position' => 'relative',
                    ],
                    'margin' => [
                        'bottom' => '10px',
                    ],
                ],
                '.Evacms_Smartfilter .Evacms_Smartfilter__searchIcon' => [
                    'position' => [
                        'position' => 'absolute',
                        'top' => '50%',
                        'left' => '11px',
                    ],
                    'font' => [
                        'size' => '17px',
                        'lineHeight' => '1',
                        'color' => 'var(--bw-400)',
                    ],
                    'ux' => [
                        'pointerEvents' => 'none',
                    ],
                    '_rawCss' => 'transform: translateY(-50%);',
                ],
                '.Evacms_Smartfilter .Evacms_Smartfilter__searchInput' => [
                    'size' => [
                        'width' => '100%',
                        'height' => '36px',
                    ],
                    'padding' => [
                        'top' => '0px',
                        'right' => '12px',
                        'bottom' => '0px',
                        'left' => '34px',
                    ],
                    'border' => [
                        'top' => [
                            'width' => '1px',
                            'style' => 'solid',
                            'color' => 'var(--bw-200)',
                        ],
                        'right' => [
                            'width' => '1px',
                            'style' => 'solid',
                            'color' => 'var(--bw-200)',
                        ],
                        'bottom' => [
                            'width' => '1px',
                            'style' => 'solid',
                            'color' => 'var(--bw-200)',
                        ],
                        'left' => [
                            'width' => '1px',
                            'style' => 'solid',
                            'color' => 'var(--bw-200)',
                        ],
                    ],
                    'radius' => [
                        'tl' => '8px',
                        'tr' => '8px',
                        'br' => '8px',
                        'bl' => '8px',
                    ],
                    'background' => [
                        'color' => 'var(--bw-50)',
                    ],
                    'font' => [
                        'family' => 'inherit',
                        'size' => '13px',
                        'lineHeight' => '1.35',
                        'color' => 'var(--bw-900)',
                    ],
                    'outline' => [
                        'width' => '0px',
                        'style' => 'none',
                        'color' => 'transparent',
                    ],
                    'transition' => [
                        [
                            'property' => 'border-color',
                            'duration' => '160ms',
                            'timing' => 'cubic-bezier(0.22, 1, 0.36, 1)',
                            'delay' => '0s',
                        ],
                        [
                            'property' => 'background-color',
                            'duration' => '160ms',
                            'timing' => 'cubic-bezier(0.22, 1, 0.36, 1)',
                            'delay' => '0s',
                        ],
                        [
                            'property' => 'box-shadow',
                            'duration' => '160ms',
                            'timing' => 'cubic-bezier(0.22, 1, 0.36, 1)',
                            'delay' => '0s',
                        ],
                    ],
                ],
                '.Evacms_Smartfilter .Evacms_Smartfilter__searchInput:focus' => [
                    'border' => [
                        'top' => [
                            'width' => '1px',
                            'style' => 'solid',
                            'color' => 'var(--pc-500)',
                        ],
                        'right' => [
                            'width' => '1px',
                            'style' => 'solid',
                            'color' => 'var(--pc-500)',
                        ],
                        'bottom' => [
                            'width' => '1px',
                            'style' => 'solid',
                            'color' => 'var(--pc-500)',
                        ],
                        'left' => [
                            'width' => '1px',
                            'style' => 'solid',
                            'color' => 'var(--pc-500)',
                        ],
                    ],
                    'background' => [
                        'color' => 'var(--const-w)',
                    ],
                    'shadow' => [
                        [
                            'inset' => false,
                            'x' => '0px',
                            'y' => '0px',
                            'blur' => '0px',
                            'spread' => '3px',
                            'color' => 'color-mix(in srgb, var(--pc-500), transparent 84%)',
                        ],
                    ],
                ],
                '.Evacms_Smartfilter .Evacms_Smartfilter__list' => [
                    'display' => [
                        'value' => 'flex',
                    ],
                    'flex' => [
                        'direction' => 'column',
                        'gap' => '2px',
                    ],
                    'size' => [
                        'maxHeight' => '224px',
                    ],
                    'overflow' => [
                        'y' => 'auto',
                        'x' => 'hidden',
                    ],
                    'margin' => [
                        'left' => '-8px',
                        'right' => '-6px',
                    ],
                    'padding' => [
                        'right' => '6px',
                    ],
                    '_rawCss' => 'scrollbar-width: thin;',
                ],
                '.Evacms_Smartfilter .Evacms_Smartfilter__option' => [
                    'display' => [
                        'value' => 'flex',
                    ],
                    'flex' => [
                        'align' => 'center',
                        'gap' => '10px',
                    ],
                    'position' => [
                        'position' => 'relative',
                    ],
                    'padding' => [
                        'top' => '7px',
                        'right' => '8px',
                        'bottom' => '7px',
                        'left' => '8px',
                    ],
                    'margin' => [
                        'top' => '0px',
                        'right' => '0px',
                        'bottom' => '0px',
                        'left' => '0px',
                    ],
                    'radius' => [
                        'tl' => '8px',
                        'tr' => '8px',
                        'br' => '8px',
                        'bl' => '8px',
                    ],
                    'ux' => [
                        'cursor' => 'pointer',
                        'userSelect' => 'none',
                    ],
                    'transition' => [
                        [
                            'property' => 'background-color',
                            'duration' => '140ms',
                            'timing' => 'cubic-bezier(0.22, 1, 0.36, 1)',
                            'delay' => '0s',
                        ],
                    ],
                ],
                '.Evacms_Smartfilter .Evacms_Smartfilter__option:hover' => [
                    'background' => [
                        'color' => 'var(--bw-50)',
                    ],
                ],
                '.Evacms_Smartfilter .Evacms_Smartfilter__option.is-checked' => [
                    'background' => [
                        'color' => 'color-mix(in srgb, var(--pc-50), transparent 35%)',
                    ],
                ],
                '.Evacms_Smartfilter .Evacms_Smartfilter__option.is-disabled' => [
                    'ux' => [
                        'pointerEvents' => 'none',
                        'cursor' => 'default',
                    ],
                    '_rawCss' => 'opacity: 0.42;',
                ],
                '.Evacms_Smartfilter .Evacms_Smartfilter__option.is-hidden' => [
                    'display' => [
                        'value' => 'none',
                    ],
                ],
                '.Evacms_Smartfilter .Evacms_Smartfilter__checkboxInput' => [
                    'position' => [
                        'position' => 'absolute',
                    ],
                    'size' => [
                        'width' => '1px',
                        'height' => '1px',
                    ],
                    'overflow' => [
                        'value' => 'hidden',
                    ],
                    '_rawCss' => 'opacity: 0; margin: 0; clip: rect(0 0 0 0); clip-path: inset(50%);',
                ],
                '.Evacms_Smartfilter .Evacms_Smartfilter__checkboxBox' => [
                    'display' => [
                        'value' => 'inline-flex',
                    ],
                    'flex' => [
                        'align' => 'center',
                        'justify' => 'center',
                    ],
                    'size' => [
                        'width' => '18px',
                        'height' => '18px',
                    ],
                    'border' => [
                        'top' => [
                            'width' => '1.5px',
                            'style' => 'solid',
                            'color' => 'var(--bw-300)',
                        ],
                        'right' => [
                            'width' => '1.5px',
                            'style' => 'solid',
                            'color' => 'var(--bw-300)',
                        ],
                        'bottom' => [
                            'width' => '1.5px',
                            'style' => 'solid',
                            'color' => 'var(--bw-300)',
                        ],
                        'left' => [
                            'width' => '1.5px',
                            'style' => 'solid',
                            'color' => 'var(--bw-300)',
                        ],
                    ],
                    'radius' => [
                        'tl' => '5px',
                        'tr' => '5px',
                        'br' => '5px',
                        'bl' => '5px',
                    ],
                    'background' => [
                        'color' => 'var(--const-w)',
                    ],
                    'flexItem' => [
                        'flex' => '0 0 auto',
                    ],
                    'transition' => [
                        [
                            'property' => 'border-color',
                            'duration' => '150ms',
                            'timing' => 'cubic-bezier(0.22, 1, 0.36, 1)',
                            'delay' => '0s',
                        ],
                        [
                            'property' => 'background-color',
                            'duration' => '150ms',
                            'timing' => 'cubic-bezier(0.22, 1, 0.36, 1)',
                            'delay' => '0s',
                        ],
                        [
                            'property' => 'box-shadow',
                            'duration' => '150ms',
                            'timing' => 'cubic-bezier(0.22, 1, 0.36, 1)',
                            'delay' => '0s',
                        ],
                    ],
                ],
                '.Evacms_Smartfilter .Evacms_Smartfilter__checkboxMark' => [
                    'font' => [
                        'size' => '13px',
                        'lineHeight' => '1',
                        'color' => 'var(--const-w)',
                    ],
                    'transform' => [
                        'scale' => '0.6, 0.6',
                    ],
                    'transition' => [
                        [
                            'property' => 'transform',
                            'duration' => '150ms',
                            'timing' => 'cubic-bezier(0.22, 1, 0.36, 1)',
                            'delay' => '0s',
                        ],
                        [
                            'property' => 'opacity',
                            'duration' => '150ms',
                            'timing' => 'cubic-bezier(0.22, 1, 0.36, 1)',
                            'delay' => '0s',
                        ],
                    ],
                    '_rawCss' => 'opacity: 0;',
                ],
                '.Evacms_Smartfilter .Evacms_Smartfilter__option:hover .Evacms_Smartfilter__checkboxBox' => [
                    'border' => [
                        'top' => [
                            'width' => '1.5px',
                            'style' => 'solid',
                            'color' => 'var(--pc-500)',
                        ],
                        'right' => [
                            'width' => '1.5px',
                            'style' => 'solid',
                            'color' => 'var(--pc-500)',
                        ],
                        'bottom' => [
                            'width' => '1.5px',
                            'style' => 'solid',
                            'color' => 'var(--pc-500)',
                        ],
                        'left' => [
                            'width' => '1.5px',
                            'style' => 'solid',
                            'color' => 'var(--pc-500)',
                        ],
                    ],
                ],
                '.Evacms_Smartfilter .Evacms_Smartfilter__checkboxInput:focus-visible + .Evacms_Smartfilter__checkboxBox' => [
                    'border' => [
                        'top' => [
                            'width' => '1.5px',
                            'style' => 'solid',
                            'color' => 'var(--pc-500)',
                        ],
                        'right' => [
                            'width' => '1.5px',
                            'style' => 'solid',
                            'color' => 'var(--pc-500)',
                        ],
                        'bottom' => [
                            'width' => '1.5px',
                            'style' => 'solid',
                            'color' => 'var(--pc-500)',
                        ],
                        'left' => [
                            'width' => '1.5px',
                            'style' => 'solid',
                            'color' => 'var(--pc-500)',
                        ],
                    ],
                    'shadow' => [
                        [
                            'inset' => false,
                            'x' => '0px',
                            'y' => '0px',
                            'blur' => '0px',
                            'spread' => '3px',
                            'color' => 'color-mix(in srgb, var(--pc-500), transparent 82%)',
                        ],
                    ],
                ],
                '.Evacms_Smartfilter .Evacms_Smartfilter__checkboxInput:checked + .Evacms_Smartfilter__checkboxBox' => [
                    'border' => [
                        'top' => [
                            'width' => '1.5px',
                            'style' => 'solid',
                            'color' => 'var(--pc-500)',
                        ],
                        'right' => [
                            'width' => '1.5px',
                            'style' => 'solid',
                            'color' => 'var(--pc-500)',
                        ],
                        'bottom' => [
                            'width' => '1.5px',
                            'style' => 'solid',
                            'color' => 'var(--pc-500)',
                        ],
                        'left' => [
                            'width' => '1.5px',
                            'style' => 'solid',
                            'color' => 'var(--pc-500)',
                        ],
                    ],
                    'background' => [
                        'color' => 'var(--pc-500)',
                    ],
                ],
                '.Evacms_Smartfilter .Evacms_Smartfilter__checkboxInput:checked + .Evacms_Smartfilter__checkboxBox .Evacms_Smartfilter__checkboxMark' => [
                    'transform' => [
                        'scale' => '1, 1',
                    ],
                    '_rawCss' => 'opacity: 1;',
                ],
                '.Evacms_Smartfilter .Evacms_Smartfilter__optionLabel' => [
                    'flexItem' => [
                        'flex' => '1 1 auto',
                    ],
                    'size' => [
                        'minWidth' => '0px',
                    ],
                    'font' => [
                        'size' => '14px',
                        'lineHeight' => '1.35',
                        'color' => 'var(--bw-800)',
                    ],
                ],
                '.Evacms_Smartfilter .Evacms_Smartfilter__option.is-checked .Evacms_Smartfilter__optionLabel' => [
                    'font' => [
                        'weight' => '500',
                        'color' => 'var(--bw-900)',
                    ],
                ],
                '.Evacms_Smartfilter .Evacms_Smartfilter__optionCount' => [
                    'flexItem' => [
                        'flex' => '0 0 auto',
                    ],
                    'font' => [
                        'size' => '12px',
                        'weight' => '500',
                        'lineHeight' => '1',
                        'color' => 'var(--bw-400)',
                    ],
                    '_rawCss' => 'font-variant-numeric: tabular-nums;',
                ],
                '.Evacms_Smartfilter .Evacms_Smartfilter__emptyOptions' => [
                    'font' => [
                        'size' => '13px',
                        'lineHeight' => '1.4',
                        'color' => 'var(--bw-400)',
                    ],
                ],
                '.Evacms_Smartfilter .Evacms_Smartfilter__selectWrap' => [
                    'position' => [
                        'position' => 'relative',
                    ],
                ],
                '.Evacms_Smartfilter .Evacms_Smartfilter__select' => [
                    'size' => [
                        'width' => '100%',
                        'height' => '40px',
                    ],
                    'padding' => [
                        'top' => '0px',
                        'right' => '36px',
                        'bottom' => '0px',
                        'left' => '12px',
                    ],
                    'border' => [
                        'top' => [
                            'width' => '1px',
                            'style' => 'solid',
                            'color' => 'var(--bw-200)',
                        ],
                        'right' => [
                            'width' => '1px',
                            'style' => 'solid',
                            'color' => 'var(--bw-200)',
                        ],
                        'bottom' => [
                            'width' => '1px',
                            'style' => 'solid',
                            'color' => 'var(--bw-200)',
                        ],
                        'left' => [
                            'width' => '1px',
                            'style' => 'solid',
                            'color' => 'var(--bw-200)',
                        ],
                    ],
                    'radius' => [
                        'tl' => '9px',
                        'tr' => '9px',
                        'br' => '9px',
                        'bl' => '9px',
                    ],
                    'background' => [
                        'color' => 'var(--const-w)',
                    ],
                    'font' => [
                        'family' => 'inherit',
                        'size' => '14px',
                        'lineHeight' => '1.4',
                        'color' => 'var(--bw-900)',
                    ],
                    'outline' => [
                        'width' => '0px',
                        'style' => 'none',
                        'color' => 'transparent',
                    ],
                    'ux' => [
                        'cursor' => 'pointer',
                    ],
                    'transition' => [
                        [
                            'property' => 'border-color',
                            'duration' => '160ms',
                            'timing' => 'cubic-bezier(0.22, 1, 0.36, 1)',
                            'delay' => '0s',
                        ],
                        [
                            'property' => 'box-shadow',
                            'duration' => '160ms',
                            'timing' => 'cubic-bezier(0.22, 1, 0.36, 1)',
                            'delay' => '0s',
                        ],
                    ],
                    '_rawCss' => 'appearance: none; -webkit-appearance: none;',
                ],
                '.Evacms_Smartfilter .Evacms_Smartfilter__select:hover' => [
                    'border' => [
                        'top' => [
                            'width' => '1px',
                            'style' => 'solid',
                            'color' => 'var(--bw-300)',
                        ],
                        'right' => [
                            'width' => '1px',
                            'style' => 'solid',
                            'color' => 'var(--bw-300)',
                        ],
                        'bottom' => [
                            'width' => '1px',
                            'style' => 'solid',
                            'color' => 'var(--bw-300)',
                        ],
                        'left' => [
                            'width' => '1px',
                            'style' => 'solid',
                            'color' => 'var(--bw-300)',
                        ],
                    ],
                ],
                '.Evacms_Smartfilter .Evacms_Smartfilter__select:focus' => [
                    'border' => [
                        'top' => [
                            'width' => '1px',
                            'style' => 'solid',
                            'color' => 'var(--pc-500)',
                        ],
                        'right' => [
                            'width' => '1px',
                            'style' => 'solid',
                            'color' => 'var(--pc-500)',
                        ],
                        'bottom' => [
                            'width' => '1px',
                            'style' => 'solid',
                            'color' => 'var(--pc-500)',
                        ],
                        'left' => [
                            'width' => '1px',
                            'style' => 'solid',
                            'color' => 'var(--pc-500)',
                        ],
                    ],
                    'shadow' => [
                        [
                            'inset' => false,
                            'x' => '0px',
                            'y' => '0px',
                            'blur' => '0px',
                            'spread' => '3px',
                            'color' => 'color-mix(in srgb, var(--pc-500), transparent 84%)',
                        ],
                    ],
                ],
                '.Evacms_Smartfilter .Evacms_Smartfilter__selectChevron' => [
                    'position' => [
                        'position' => 'absolute',
                        'top' => '50%',
                        'right' => '10px',
                    ],
                    'font' => [
                        'size' => '20px',
                        'lineHeight' => '1',
                        'color' => 'var(--bw-400)',
                    ],
                    'ux' => [
                        'pointerEvents' => 'none',
                    ],
                    '_rawCss' => 'transform: translateY(-50%);',
                ],
                '.Evacms_Smartfilter .Evacms_Smartfilter__sliderWrap.is-disabled' => [
                    '_rawCss' => 'opacity: 0.55;',
                ],
                '.Evacms_Smartfilter .Evacms_Smartfilter__slider' => [
                    'padding' => [
                        'top' => '10px',
                        'right' => '9px',
                        'bottom' => '14px',
                        'left' => '9px',
                    ],
                    'ux' => [
                        'userSelect' => 'none',
                    ],
                ],
                '.Evacms_Smartfilter .Evacms_Smartfilter__sliderTrack' => [
                    'position' => [
                        'position' => 'relative',
                    ],
                    'size' => [
                        'height' => '4px',
                    ],
                    'radius' => [
                        'tl' => '999px',
                        'tr' => '999px',
                        'br' => '999px',
                        'bl' => '999px',
                    ],
                    'background' => [
                        'color' => 'var(--bw-100)',
                    ],
                    'ux' => [
                        'cursor' => 'pointer',
                    ],
                ],
                '.Evacms_Smartfilter .Evacms_Smartfilter__sliderFill' => [
                    'position' => [
                        'position' => 'absolute',
                        'top' => '0px',
                        'bottom' => '0px',
                    ],
                    'radius' => [
                        'tl' => '999px',
                        'tr' => '999px',
                        'br' => '999px',
                        'bl' => '999px',
                    ],
                    'background' => [
                        'color' => 'var(--pc-500)',
                    ],
                    'ux' => [
                        'pointerEvents' => 'none',
                    ],
                ],
                '.Evacms_Smartfilter .Evacms_Smartfilter__sliderThumb' => [
                    'position' => [
                        'position' => 'absolute',
                        'top' => '50%',
                        'zIndex' => '2',
                    ],
                    'size' => [
                        'width' => '18px',
                        'height' => '18px',
                    ],
                    'radius' => [
                        'tl' => '999px',
                        'tr' => '999px',
                        'br' => '999px',
                        'bl' => '999px',
                    ],
                    'background' => [
                        'color' => 'var(--const-w)',
                    ],
                    'border' => [
                        'top' => [
                            'width' => '2px',
                            'style' => 'solid',
                            'color' => 'var(--pc-500)',
                        ],
                        'right' => [
                            'width' => '2px',
                            'style' => 'solid',
                            'color' => 'var(--pc-500)',
                        ],
                        'bottom' => [
                            'width' => '2px',
                            'style' => 'solid',
                            'color' => 'var(--pc-500)',
                        ],
                        'left' => [
                            'width' => '2px',
                            'style' => 'solid',
                            'color' => 'var(--pc-500)',
                        ],
                    ],
                    'shadow' => [
                        [
                            'inset' => false,
                            'x' => '0px',
                            'y' => '1px',
                            'blur' => '4px',
                            'spread' => '0px',
                            'color' => 'color-mix(in srgb, var(--const-b), transparent 82%)',
                        ],
                    ],
                    'ux' => [
                        'cursor' => 'grab',
                    ],
                    'outline' => [
                        'width' => '0px',
                        'style' => 'none',
                        'color' => 'transparent',
                    ],
                    'transition' => [
                        [
                            'property' => 'transform',
                            'duration' => '140ms',
                            'timing' => 'cubic-bezier(0.22, 1, 0.36, 1)',
                            'delay' => '0s',
                        ],
                        [
                            'property' => 'box-shadow',
                            'duration' => '140ms',
                            'timing' => 'cubic-bezier(0.22, 1, 0.36, 1)',
                            'delay' => '0s',
                        ],
                    ],
                    '_rawCss' => 'transform: translate(-50%, -50%); touch-action: none;',
                ],
                '.Evacms_Smartfilter .Evacms_Smartfilter__sliderThumb:hover' => [
                    'shadow' => [
                        [
                            'inset' => false,
                            'x' => '0px',
                            'y' => '0px',
                            'blur' => '0px',
                            'spread' => '4px',
                            'color' => 'color-mix(in srgb, var(--pc-500), transparent 82%)',
                        ],
                    ],
                    '_rawCss' => 'transform: translate(-50%, -50%) scale(1.1);',
                ],
                '.Evacms_Smartfilter .Evacms_Smartfilter__sliderThumb:focus-visible' => [
                    'shadow' => [
                        [
                            'inset' => false,
                            'x' => '0px',
                            'y' => '0px',
                            'blur' => '0px',
                            'spread' => '4px',
                            'color' => 'color-mix(in srgb, var(--pc-500), transparent 76%)',
                        ],
                    ],
                ],
                '.Evacms_Smartfilter .Evacms_Smartfilter__sliderWrap.is-dragging .Evacms_Smartfilter__sliderThumb' => [
                    'ux' => [
                        'cursor' => 'grabbing',
                    ],
                ],
                '.Evacms_Smartfilter .Evacms_Smartfilter__rangeInputs' => [
                    'display' => [
                        'value' => 'flex',
                    ],
                    'flex' => [
                        'gap' => '10px',
                    ],
                    'margin' => [
                        'top' => '6px',
                    ],
                ],
                '.Evacms_Smartfilter .Evacms_Smartfilter__rangeField' => [
                    'display' => [
                        'value' => 'flex',
                    ],
                    'flex' => [
                        'direction' => 'column',
                        'gap' => '4px',
                    ],
                    'flexItem' => [
                        'flex' => '1 1 0px',
                    ],
                    'size' => [
                        'minWidth' => '0px',
                    ],
                    'margin' => [
                        'top' => '0px',
                        'right' => '0px',
                        'bottom' => '0px',
                        'left' => '0px',
                    ],
                ],
                '.Evacms_Smartfilter .Evacms_Smartfilter__rangeFieldLabel' => [
                    'font' => [
                        'size' => '12px',
                        'weight' => '500',
                        'lineHeight' => '1.2',
                        'color' => 'var(--bw-500)',
                    ],
                ],
                '.Evacms_Smartfilter .Evacms_Smartfilter__rangeInput' => [
                    'size' => [
                        'width' => '100%',
                        'height' => '38px',
                    ],
                    'padding' => [
                        'top' => '0px',
                        'right' => '10px',
                        'bottom' => '0px',
                        'left' => '10px',
                    ],
                    'border' => [
                        'top' => [
                            'width' => '1px',
                            'style' => 'solid',
                            'color' => 'var(--bw-200)',
                        ],
                        'right' => [
                            'width' => '1px',
                            'style' => 'solid',
                            'color' => 'var(--bw-200)',
                        ],
                        'bottom' => [
                            'width' => '1px',
                            'style' => 'solid',
                            'color' => 'var(--bw-200)',
                        ],
                        'left' => [
                            'width' => '1px',
                            'style' => 'solid',
                            'color' => 'var(--bw-200)',
                        ],
                    ],
                    'radius' => [
                        'tl' => '8px',
                        'tr' => '8px',
                        'br' => '8px',
                        'bl' => '8px',
                    ],
                    'background' => [
                        'color' => 'var(--const-w)',
                    ],
                    'font' => [
                        'family' => 'inherit',
                        'size' => '14px',
                        'lineHeight' => '1.35',
                        'color' => 'var(--bw-900)',
                    ],
                    'outline' => [
                        'width' => '0px',
                        'style' => 'none',
                        'color' => 'transparent',
                    ],
                    'transition' => [
                        [
                            'property' => 'border-color',
                            'duration' => '160ms',
                            'timing' => 'cubic-bezier(0.22, 1, 0.36, 1)',
                            'delay' => '0s',
                        ],
                        [
                            'property' => 'box-shadow',
                            'duration' => '160ms',
                            'timing' => 'cubic-bezier(0.22, 1, 0.36, 1)',
                            'delay' => '0s',
                        ],
                    ],
                    '_rawCss' => 'font-variant-numeric: tabular-nums;',
                ],
                '.Evacms_Smartfilter .Evacms_Smartfilter__rangeInput::placeholder' => [
                    'font' => [
                        'color' => 'var(--bw-400)',
                    ],
                ],
                '.Evacms_Smartfilter .Evacms_Smartfilter__rangeInput:hover' => [
                    'border' => [
                        'top' => [
                            'width' => '1px',
                            'style' => 'solid',
                            'color' => 'var(--bw-300)',
                        ],
                        'right' => [
                            'width' => '1px',
                            'style' => 'solid',
                            'color' => 'var(--bw-300)',
                        ],
                        'bottom' => [
                            'width' => '1px',
                            'style' => 'solid',
                            'color' => 'var(--bw-300)',
                        ],
                        'left' => [
                            'width' => '1px',
                            'style' => 'solid',
                            'color' => 'var(--bw-300)',
                        ],
                    ],
                ],
                '.Evacms_Smartfilter .Evacms_Smartfilter__rangeInput:focus' => [
                    'border' => [
                        'top' => [
                            'width' => '1px',
                            'style' => 'solid',
                            'color' => 'var(--pc-500)',
                        ],
                        'right' => [
                            'width' => '1px',
                            'style' => 'solid',
                            'color' => 'var(--pc-500)',
                        ],
                        'bottom' => [
                            'width' => '1px',
                            'style' => 'solid',
                            'color' => 'var(--pc-500)',
                        ],
                        'left' => [
                            'width' => '1px',
                            'style' => 'solid',
                            'color' => 'var(--pc-500)',
                        ],
                    ],
                    'shadow' => [
                        [
                            'inset' => false,
                            'x' => '0px',
                            'y' => '0px',
                            'blur' => '0px',
                            'spread' => '3px',
                            'color' => 'color-mix(in srgb, var(--pc-500), transparent 84%)',
                        ],
                    ],
                ],
                '.Evacms_Smartfilter .Evacms_Smartfilter__dateInputs' => [
                    'display' => [
                        'value' => 'flex',
                    ],
                    'flex' => [
                        'direction' => 'column',
                        'gap' => '10px',
                    ],
                ],
                '.Evacms_Smartfilter .Evacms_Smartfilter__dateField' => [
                    'display' => [
                        'value' => 'flex',
                    ],
                    'flex' => [
                        'direction' => 'column',
                        'gap' => '4px',
                    ],
                    'margin' => [
                        'top' => '0px',
                        'right' => '0px',
                        'bottom' => '0px',
                        'left' => '0px',
                    ],
                ],
                '.Evacms_Smartfilter .Evacms_Smartfilter__dateFieldLabel' => [
                    'font' => [
                        'size' => '12px',
                        'weight' => '500',
                        'lineHeight' => '1.2',
                        'color' => 'var(--bw-500)',
                    ],
                ],
                '.Evacms_Smartfilter .Evacms_Smartfilter__dateInput' => [
                    'size' => [
                        'width' => '100%',
                        'height' => '38px',
                    ],
                    'padding' => [
                        'top' => '0px',
                        'right' => '10px',
                        'bottom' => '0px',
                        'left' => '10px',
                    ],
                    'border' => [
                        'top' => [
                            'width' => '1px',
                            'style' => 'solid',
                            'color' => 'var(--bw-200)',
                        ],
                        'right' => [
                            'width' => '1px',
                            'style' => 'solid',
                            'color' => 'var(--bw-200)',
                        ],
                        'bottom' => [
                            'width' => '1px',
                            'style' => 'solid',
                            'color' => 'var(--bw-200)',
                        ],
                        'left' => [
                            'width' => '1px',
                            'style' => 'solid',
                            'color' => 'var(--bw-200)',
                        ],
                    ],
                    'radius' => [
                        'tl' => '8px',
                        'tr' => '8px',
                        'br' => '8px',
                        'bl' => '8px',
                    ],
                    'background' => [
                        'color' => 'var(--const-w)',
                    ],
                    'font' => [
                        'family' => 'inherit',
                        'size' => '14px',
                        'lineHeight' => '1.35',
                        'color' => 'var(--bw-900)',
                    ],
                    'outline' => [
                        'width' => '0px',
                        'style' => 'none',
                        'color' => 'transparent',
                    ],
                    'transition' => [
                        [
                            'property' => 'border-color',
                            'duration' => '160ms',
                            'timing' => 'cubic-bezier(0.22, 1, 0.36, 1)',
                            'delay' => '0s',
                        ],
                        [
                            'property' => 'box-shadow',
                            'duration' => '160ms',
                            'timing' => 'cubic-bezier(0.22, 1, 0.36, 1)',
                            'delay' => '0s',
                        ],
                    ],
                    '_rawCss' => 'font-variant-numeric: tabular-nums;',
                ],
                '.Evacms_Smartfilter .Evacms_Smartfilter__dateInput:hover' => [
                    'border' => [
                        'top' => [
                            'width' => '1px',
                            'style' => 'solid',
                            'color' => 'var(--bw-300)',
                        ],
                        'right' => [
                            'width' => '1px',
                            'style' => 'solid',
                            'color' => 'var(--bw-300)',
                        ],
                        'bottom' => [
                            'width' => '1px',
                            'style' => 'solid',
                            'color' => 'var(--bw-300)',
                        ],
                        'left' => [
                            'width' => '1px',
                            'style' => 'solid',
                            'color' => 'var(--bw-300)',
                        ],
                    ],
                ],
                '.Evacms_Smartfilter .Evacms_Smartfilter__dateInput:focus' => [
                    'border' => [
                        'top' => [
                            'width' => '1px',
                            'style' => 'solid',
                            'color' => 'var(--pc-500)',
                        ],
                        'right' => [
                            'width' => '1px',
                            'style' => 'solid',
                            'color' => 'var(--pc-500)',
                        ],
                        'bottom' => [
                            'width' => '1px',
                            'style' => 'solid',
                            'color' => 'var(--pc-500)',
                        ],
                        'left' => [
                            'width' => '1px',
                            'style' => 'solid',
                            'color' => 'var(--pc-500)',
                        ],
                    ],
                    'shadow' => [
                        [
                            'inset' => false,
                            'x' => '0px',
                            'y' => '0px',
                            'blur' => '0px',
                            'spread' => '3px',
                            'color' => 'color-mix(in srgb, var(--pc-500), transparent 84%)',
                        ],
                    ],
                ],
                '.Evacms_SmartfilterSelected' => [
                    'margin' => [
                        'bottom' => '16px',
                    ],
                ],
                '.Evacms_SmartfilterSelected.is-empty' => [
                    'display' => [
                        'value' => 'none',
                    ],
                ],
                '.Evacms_SmartfilterSelected .Evacms_SmartfilterSelected__list' => [
                    'display' => [
                        'value' => 'flex',
                    ],
                    'flex' => [
                        'wrap' => 'wrap',
                        'align' => 'center',
                        'gap' => '8px',
                    ],
                ],
                '.Evacms_SmartfilterSelected .Evacms_SmartfilterSelected__chip' => [
                    'display' => [
                        'value' => 'inline-flex',
                    ],
                    'flex' => [
                        'align' => 'center',
                        'gap' => '6px',
                    ],
                    'padding' => [
                        'top' => '5px',
                        'right' => '8px',
                        'bottom' => '5px',
                        'left' => '12px',
                    ],
                    'border' => [
                        'top' => [
                            'width' => '1px',
                            'style' => 'solid',
                            'color' => 'var(--bw-200)',
                        ],
                        'right' => [
                            'width' => '1px',
                            'style' => 'solid',
                            'color' => 'var(--bw-200)',
                        ],
                        'bottom' => [
                            'width' => '1px',
                            'style' => 'solid',
                            'color' => 'var(--bw-200)',
                        ],
                        'left' => [
                            'width' => '1px',
                            'style' => 'solid',
                            'color' => 'var(--bw-200)',
                        ],
                    ],
                    'radius' => [
                        'tl' => '999px',
                        'tr' => '999px',
                        'br' => '999px',
                        'bl' => '999px',
                    ],
                    'background' => [
                        'color' => 'var(--bw-50)',
                    ],
                    'font' => [
                        'size' => '13px',
                        'lineHeight' => '1.3',
                    ],
                ],
                '.Evacms_SmartfilterSelected .Evacms_SmartfilterSelected__chipName' => [
                    'font' => [
                        'color' => 'var(--bw-500)',
                    ],
                ],
                '.Evacms_SmartfilterSelected .Evacms_SmartfilterSelected__chipVal' => [
                    'font' => [
                        'weight' => '500',
                        'color' => 'var(--bw-900)',
                    ],
                ],
                '.Evacms_SmartfilterSelected .Evacms_SmartfilterSelected__chipRemove' => [
                    'display' => [
                        'value' => 'inline-flex',
                    ],
                    'flex' => [
                        'align' => 'center',
                        'justify' => 'center',
                    ],
                    'size' => [
                        'width' => '20px',
                        'height' => '20px',
                    ],
                    'padding' => [
                        'top' => '0px',
                        'right' => '0px',
                        'bottom' => '0px',
                        'left' => '0px',
                    ],
                    'border' => [
                        'top' => [
                            'width' => '0px',
                            'style' => 'none',
                            'color' => 'transparent',
                        ],
                        'right' => [
                            'width' => '0px',
                            'style' => 'none',
                            'color' => 'transparent',
                        ],
                        'bottom' => [
                            'width' => '0px',
                            'style' => 'none',
                            'color' => 'transparent',
                        ],
                        'left' => [
                            'width' => '0px',
                            'style' => 'none',
                            'color' => 'transparent',
                        ],
                    ],
                    'radius' => [
                        'tl' => '999px',
                        'tr' => '999px',
                        'br' => '999px',
                        'bl' => '999px',
                    ],
                    'background' => [
                        'color' => 'transparent',
                    ],
                    'font' => [
                        'size' => '14px',
                        'lineHeight' => '1',
                        'color' => 'var(--bw-500)',
                    ],
                    'ux' => [
                        'cursor' => 'pointer',
                    ],
                    'transition' => [
                        [
                            'property' => 'background-color',
                            'duration' => '150ms',
                            'timing' => 'cubic-bezier(0.22, 1, 0.36, 1)',
                            'delay' => '0s',
                        ],
                        [
                            'property' => 'color',
                            'duration' => '150ms',
                            'timing' => 'cubic-bezier(0.22, 1, 0.36, 1)',
                            'delay' => '0s',
                        ],
                    ],
                ],
                '.Evacms_SmartfilterSelected .Evacms_SmartfilterSelected__chipRemove:hover' => [
                    'background' => [
                        'color' => 'var(--bw-200)',
                    ],
                    'font' => [
                        'color' => 'var(--bw-900)',
                    ],
                ],
                '.Evacms_SmartfilterSelected .Evacms_SmartfilterSelected__resetBtn' => [
                    'display' => [
                        'value' => 'inline-flex',
                    ],
                    'flex' => [
                        'align' => 'center',
                        'gap' => '6px',
                    ],
                    'padding' => [
                        'top' => '5px',
                        'right' => '12px',
                        'bottom' => '5px',
                        'left' => '12px',
                    ],
                    'border' => [
                        'top' => [
                            'width' => '1px',
                            'style' => 'solid',
                            'color' => 'var(--bw-900)',
                        ],
                        'right' => [
                            'width' => '1px',
                            'style' => 'solid',
                            'color' => 'var(--bw-900)',
                        ],
                        'bottom' => [
                            'width' => '1px',
                            'style' => 'solid',
                            'color' => 'var(--bw-900)',
                        ],
                        'left' => [
                            'width' => '1px',
                            'style' => 'solid',
                            'color' => 'var(--bw-900)',
                        ],
                    ],
                    'radius' => [
                        'tl' => '999px',
                        'tr' => '999px',
                        'br' => '999px',
                        'bl' => '999px',
                    ],
                    'background' => [
                        'color' => 'var(--bw-900)',
                    ],
                    'font' => [
                        'family' => 'inherit',
                        'size' => '13px',
                        'weight' => '500',
                        'lineHeight' => '1.3',
                        'color' => 'var(--const-w)',
                    ],
                    'ux' => [
                        'cursor' => 'pointer',
                    ],
                    'transition' => [
                        [
                            'property' => 'background-color',
                            'duration' => '150ms',
                            'timing' => 'cubic-bezier(0.22, 1, 0.36, 1)',
                            'delay' => '0s',
                        ],
                        [
                            'property' => 'border-color',
                            'duration' => '150ms',
                            'timing' => 'cubic-bezier(0.22, 1, 0.36, 1)',
                            'delay' => '0s',
                        ],
                    ],
                ],
                '.Evacms_SmartfilterSelected .Evacms_SmartfilterSelected__resetBtn:hover' => [
                    'border' => [
                        'top' => [
                            'width' => '1px',
                            'style' => 'solid',
                            'color' => 'var(--bw-700)',
                        ],
                        'right' => [
                            'width' => '1px',
                            'style' => 'solid',
                            'color' => 'var(--bw-700)',
                        ],
                        'bottom' => [
                            'width' => '1px',
                            'style' => 'solid',
                            'color' => 'var(--bw-700)',
                        ],
                        'left' => [
                            'width' => '1px',
                            'style' => 'solid',
                            'color' => 'var(--bw-700)',
                        ],
                    ],
                    'background' => [
                        'color' => 'var(--bw-700)',
                    ],
                ],
                '.Evacms_SmartfilterTrigger' => [
                    'display' => [
                        'value' => 'block',
                    ],
                    'margin' => [
                        'bottom' => '12px',
                    ],
                ],
                '.Evacms_SmartfilterTrigger .Evacms_SmartfilterTrigger__btn' => [
                    'size' => [
                        'width' => '100%',
                    ],
                    '_rawCss' => 'justify-content: center;',
                ],
                '.Evacms_SmartfilterTrigger .Evacms_SmartfilterTrigger__inner' => [
                    'display' => [
                        'value' => 'inline-flex',
                    ],
                    'flex' => [
                        'align' => 'center',
                        'justify' => 'center',
                        'gap' => '8px',
                    ],
                ],
                '.Evacms_SmartfilterTrigger .Evacms_SmartfilterTrigger__icon' => [
                    'font' => [
                        'size' => '18px',
                        'lineHeight' => '1',
                    ],
                ],
                '.Evacms_SmartfilterTrigger .Evacms_SmartfilterTrigger__count' => [
                    'display' => [
                        'value' => 'none',
                    ],
                    'flex' => [
                        'align' => 'center',
                        'justify' => 'center',
                    ],
                    'size' => [
                        'minWidth' => '20px',
                        'height' => '20px',
                    ],
                    'padding' => [
                        'top' => '0px',
                        'right' => '6px',
                        'bottom' => '0px',
                        'left' => '6px',
                    ],
                    'radius' => [
                        'tl' => '999px',
                        'tr' => '999px',
                        'br' => '999px',
                        'bl' => '999px',
                    ],
                    'background' => [
                        'color' => 'var(--pc-500)',
                    ],
                    'font' => [
                        'size' => '11px',
                        'weight' => '600',
                        'lineHeight' => '1',
                        'color' => 'var(--const-w)',
                    ],
                    '_rawCss' => 'font-variant-numeric: tabular-nums;',
                ],
                '.Evacms_SmartfilterTrigger .Evacms_SmartfilterTrigger__count.is-visible' => [
                    'display' => [
                        'value' => 'inline-flex',
                    ],
                ],
            ],
        ],
        'bp2' => [
            'cmp_evacms_smartfilter' => [
                '.Evacms_SmartfilterTrigger' => [
                    'display' => [
                        'value' => 'none',
                    ],
                ],
                '.Evacms_Smartfilter .Evacms_Smartfilter__backdrop' => [
                    'display' => [
                        'value' => 'none',
                    ],
                ],
                '.Evacms_Smartfilter.is-mobile-open .Evacms_Smartfilter__backdrop' => [
                    'display' => [
                        'value' => 'none',
                    ],
                ],
                '.Evacms_Smartfilter .Evacms_Smartfilter__panel' => [
                    'display' => [
                        'value' => 'flex',
                    ],
                    'position' => [
                        'position' => 'static',
                    ],
                    'size' => [
                        'width' => '100%',
                        'maxWidth' => 'none',
                    ],
                    'radius' => [
                        'tl' => '14px',
                        'tr' => '14px',
                        'br' => '14px',
                        'bl' => '14px',
                    ],
                    'border' => [
                        'top' => [
                            'width' => '1px',
                            'style' => 'solid',
                            'color' => 'var(--bw-100)',
                        ],
                        'right' => [
                            'width' => '1px',
                            'style' => 'solid',
                            'color' => 'var(--bw-100)',
                        ],
                        'bottom' => [
                            'width' => '1px',
                            'style' => 'solid',
                            'color' => 'var(--bw-100)',
                        ],
                        'left' => [
                            'width' => '1px',
                            'style' => 'solid',
                            'color' => 'var(--bw-100)',
                        ],
                    ],
                    'shadow' => [
                        [
                            'inset' => false,
                            'x' => '0px',
                            'y' => '1px',
                            'blur' => '3px',
                            'spread' => '0px',
                            'color' => 'color-mix(in srgb, var(--const-b), transparent 94%)',
                        ],
                    ],
                ],
                '.Evacms_Smartfilter.is-mobile-open .Evacms_Smartfilter__panel' => [
                    'display' => [
                        'value' => 'flex',
                    ],
                    'position' => [
                        'position' => 'static',
                    ],
                    'size' => [
                        'width' => '100%',
                        'maxWidth' => 'none',
                    ],
                    'radius' => [
                        'tl' => '14px',
                        'tr' => '14px',
                        'br' => '14px',
                        'bl' => '14px',
                    ],
                    'border' => [
                        'top' => [
                            'width' => '1px',
                            'style' => 'solid',
                            'color' => 'var(--bw-100)',
                        ],
                        'right' => [
                            'width' => '1px',
                            'style' => 'solid',
                            'color' => 'var(--bw-100)',
                        ],
                        'bottom' => [
                            'width' => '1px',
                            'style' => 'solid',
                            'color' => 'var(--bw-100)',
                        ],
                        'left' => [
                            'width' => '1px',
                            'style' => 'solid',
                            'color' => 'var(--bw-100)',
                        ],
                    ],
                    'shadow' => [
                        [
                            'inset' => false,
                            'x' => '0px',
                            'y' => '1px',
                            'blur' => '3px',
                            'spread' => '0px',
                            'color' => 'color-mix(in srgb, var(--const-b), transparent 94%)',
                        ],
                    ],
                ],
                '.Evacms_Smartfilter .Evacms_Smartfilter__closeBtn' => [
                    'display' => [
                        'value' => 'none',
                    ],
                ],
                '.Evacms_Smartfilter .Evacms_Smartfilter__footer' => [
                    'display' => [
                        'value' => 'none',
                    ],
                ],
            ],
        ],
    ],
];
