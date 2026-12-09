<?php
if (!defined("EVA_READY_TO_FIRE")) die();

return [
    'name' => 'Subscribe',
    '_stylesVersion' => 2,
    'breakpoints' => [
        'enabled' => ['bp1', 'bp2'],
    ],
    'components' => [
        [
            'id' => 'cmp_evacms_subscribe',
            'name' => 'evacms-subscribe',
            'html' => '<div class="Evacms_Subscribe">
  <form class="Evacms_Subscribe__form" novalidate>
    <div class="Evacms_Subscribe__row">
      <div class="Evacms_Subscribe__inputWrap">
        <span class="Evacms_Subscribe__inputIcon mdi mdi-email-outline" aria-hidden="true"></span>
        <input type="text" placeholder="Ваш адрес эл. почты" class="email Evacms_Subscribe__email" value="" />
      </div>
      <div class="Evacms_Subscribe__btnWrap">
        <button type="submit" class="btnPrimary Evacms_Subscribe__btn"><span>Подписаться</span></button>
      </div>
    </div>
    <div class="Evacms_Subscribe__checkboxWrap">
      <label class="Evacms_Subscribe__checkboxLabel">
        <input type="checkbox" class="confirm accept Evacms_Subscribe__checkbox" checked="checked" />
        <span class="Evacms_Subscribe__checkboxBox" aria-hidden="true"></span>
        <span class="Evacms_Subscribe__checkboxText">Даю согласие на обработку персональных данных</span>
      </label>
    </div>
  </form>
  <div class="Evacms_Subscribe__errorWrap" role="alert">
    <div class="Evacms_Subscribe__errorItem">
      <span class="Evacms_Subscribe__errorIcon mdi mdi-alert-circle-outline" aria-hidden="true"></span>
      <span>Емайл введен с ошибкой.</span>
    </div>
  </div>
</div>
<div class="Evacms_Subscribe" style="margin-top: 16px;">
  <div class="Evacms_Subscribe__success" role="status">
    <span class="Evacms_Subscribe__successIcon mdi mdi-check-circle-outline" aria-hidden="true"></span>
    <div class="Evacms_Subscribe__successText">Подписка успешно оформлена. Спасибо!</div>
  </div>
</div>',
            'selectors' => [
                '.Evacms_Subscribe',
                '.Evacms_Subscribe .Evacms_Subscribe__form',
                '.Evacms_Subscribe .Evacms_Subscribe__row',
                '.Evacms_Subscribe .Evacms_Subscribe__inputWrap',
                '.Evacms_Subscribe .Evacms_Subscribe__inputIcon',
                '.Evacms_Subscribe .Evacms_Subscribe__email',
                '.Evacms_Subscribe .Evacms_Subscribe__btnWrap',
                '.Evacms_Subscribe .Evacms_Subscribe__btn',
                '.Evacms_Subscribe .Evacms_Subscribe__checkboxWrap',
                '.Evacms_Subscribe .Evacms_Subscribe__checkboxLabel',
                '.Evacms_Subscribe .Evacms_Subscribe__checkbox',
                '.Evacms_Subscribe .Evacms_Subscribe__checkboxBox',
                '.Evacms_Subscribe .Evacms_Subscribe__checkboxText',
                '.Evacms_Subscribe .Evacms_Subscribe__errorWrap',
                '.Evacms_Subscribe .Evacms_Subscribe__errorItem',
                '.Evacms_Subscribe .Evacms_Subscribe__errorIcon',
                '.Evacms_Subscribe .Evacms_Subscribe__success',
                '.Evacms_Subscribe .Evacms_Subscribe__successIcon',
                '.Evacms_Subscribe .Evacms_Subscribe__successText',
            ],
            'customSelectors' => [
                '.Evacms_Subscribe .Evacms_Subscribe__inputWrap:focus-within .Evacms_Subscribe__inputIcon',
                '.Evacms_Subscribe .Evacms_Subscribe__email::placeholder',
                '.Evacms_Subscribe .Evacms_Subscribe__email:hover',
                '.Evacms_Subscribe .Evacms_Subscribe__email:focus',
                '.Evacms_Subscribe .Evacms_Subscribe__btn.btnLoading::before',
                '.Evacms_Subscribe .Evacms_Subscribe__checkbox + .Evacms_Subscribe__checkboxBox',
                '.Evacms_Subscribe .Evacms_Subscribe__checkboxLabel:hover .Evacms_Subscribe__checkbox + .Evacms_Subscribe__checkboxBox',
                '.Evacms_Subscribe .Evacms_Subscribe__checkbox:focus + .Evacms_Subscribe__checkboxBox',
                '.Evacms_Subscribe .Evacms_Subscribe__checkbox:focus-visible + .Evacms_Subscribe__checkboxBox',
                '.Evacms_Subscribe .Evacms_Subscribe__checkbox:checked + .Evacms_Subscribe__checkboxBox',
                '.Evacms_Subscribe .Evacms_Subscribe__checkbox:checked:focus + .Evacms_Subscribe__checkboxBox',
                '.Evacms_Subscribe .Evacms_Subscribe__checkbox:checked + .Evacms_Subscribe__checkboxBox::before',
            ],
            'groupId' => null,
            'strictSelectors' => false,
            'notClear' => false,
        ],
    ],
    'groups' => [],
    'styles' => [
        'bp1' => [
            'cmp_evacms_subscribe' => [
                '.Evacms_Subscribe' => [
                    'padding' => [
                        'top' => '20px',
                        'right' => '20px',
                        'bottom' => '20px',
                        'left' => '20px',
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
                        'tl' => '16px',
                        'tr' => '16px',
                        'br' => '16px',
                        'bl' => '16px',
                    ],
                    'background' => [
                        'color' => 'var(--const-surface)',
                    ],
                    'shadow' => [
                        [
                            'inset' => false,
                            'x' => '0',
                            'y' => '1px',
                            'blur' => '2px',
                            'spread' => '0',
                            'color' => 'color-mix(in srgb, var(--const-b), transparent 95%)',
                        ],
                    ],
                ],
                '.Evacms_Subscribe .Evacms_Subscribe__form' => [
                    'display' => [
                        'value' => 'block',
                    ],
                ],
                '.Evacms_Subscribe .Evacms_Subscribe__row' => [
                    'display' => [
                        'value' => 'flex',
                    ],
                    'flex' => [
                        'direction' => 'column',
                        'wrap' => 'nowrap',
                        'align' => 'stretch',
                        'gap' => '12px',
                    ],
                ],
                '.Evacms_Subscribe .Evacms_Subscribe__inputWrap' => [
                    'position' => [
                        'position' => 'relative',
                    ],
                    'flexItem' => [
                        'flex' => '1 1 auto',
                    ],
                    'size' => [
                        'minWidth' => '0',
                    ],
                ],
                '.Evacms_Subscribe .Evacms_Subscribe__inputIcon' => [
                    'position' => [
                        'position' => 'absolute',
                        'top' => '50%',
                        'left' => '14px',
                    ],
                    'margin' => [
                        'top' => '-10px',
                    ],
                    'size' => [
                        'height' => '20px',
                    ],
                    'font' => [
                        'size' => '20px',
                        'lineHeight' => '20px',
                        'color' => 'var(--bw-400)',
                    ],
                    'ux' => [
                        'pointerEvents' => 'none',
                    ],
                    'transition' => [
                        [
                            'property' => 'color',
                            'duration' => '180ms',
                            'timing' => 'cubic-bezier(0.22, 1, 0.36, 1)',
                            'delay' => '0s',
                        ],
                    ],
                ],
                '.Evacms_Subscribe .Evacms_Subscribe__inputWrap:focus-within .Evacms_Subscribe__inputIcon' => [
                    'font' => [
                        'color' => 'var(--sc-500)',
                    ],
                ],
                '.Evacms_Subscribe .Evacms_Subscribe__email' => [
                    'size' => [
                        'width' => '100%',
                        'height' => '48px',
                    ],
                    'padding' => [
                        'top' => '0px',
                        'right' => '16px',
                        'bottom' => '0px',
                        'left' => '44px',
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
                        'tl' => '10px',
                        'tr' => '10px',
                        'br' => '10px',
                        'bl' => '10px',
                    ],
                    'font' => [
                        'family' => 'inherit',
                        'size' => '15px',
                        'lineHeight' => '1.4',
                        'color' => 'var(--bw-900)',
                    ],
                    'background' => [
                        'color' => 'var(--const-w)',
                    ],
                    'outline' => [
                        'width' => 'none',
                    ],
                    'transition' => [
                        [
                            'property' => 'border-color',
                            'duration' => '180ms',
                            'timing' => 'cubic-bezier(0.22, 1, 0.36, 1)',
                            'delay' => '0s',
                        ],
                        [
                            'property' => 'box-shadow',
                            'duration' => '180ms',
                            'timing' => 'cubic-bezier(0.22, 1, 0.36, 1)',
                            'delay' => '0s',
                        ],
                        [
                            'property' => 'background-color',
                            'duration' => '180ms',
                            'timing' => 'cubic-bezier(0.22, 1, 0.36, 1)',
                            'delay' => '0s',
                        ],
                    ],
                ],
                '.Evacms_Subscribe .Evacms_Subscribe__email::placeholder' => [
                    'font' => [
                        'color' => 'var(--bw-400)',
                    ],
                ],
                '.Evacms_Subscribe .Evacms_Subscribe__email:hover' => [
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
                '.Evacms_Subscribe .Evacms_Subscribe__email:focus' => [
                    'border' => [
                        'top' => [
                            'width' => '1px',
                            'style' => 'solid',
                            'color' => 'var(--sc-500)',
                        ],
                        'right' => [
                            'width' => '1px',
                            'style' => 'solid',
                            'color' => 'var(--sc-500)',
                        ],
                        'bottom' => [
                            'width' => '1px',
                            'style' => 'solid',
                            'color' => 'var(--sc-500)',
                        ],
                        'left' => [
                            'width' => '1px',
                            'style' => 'solid',
                            'color' => 'var(--sc-500)',
                        ],
                    ],
                    'background' => [
                        'color' => 'var(--const-w)',
                    ],
                    'shadow' => [
                        [
                            'inset' => false,
                            'x' => '0',
                            'y' => '0',
                            'blur' => '0',
                            'spread' => '3px',
                            'color' => 'color-mix(in srgb, var(--sc-500), transparent 82%)',
                        ],
                    ],
                ],
                '.Evacms_Subscribe .Evacms_Subscribe__btnWrap' => [
                    'flexItem' => [
                        'flex' => '0 0 auto',
                    ],
                ],
                '.Evacms_Subscribe .Evacms_Subscribe__btn' => [
                    'size' => [
                        'width' => '100%',
                        'height' => '48px',
                    ],
                    'padding' => [
                        'top' => '0px',
                        'right' => '24px',
                        'bottom' => '0px',
                        'left' => '24px',
                    ],
                    'radius' => [
                        'tl' => '10px',
                        'tr' => '10px',
                        'br' => '10px',
                        'bl' => '10px',
                    ],
                    'font' => [
                        'family' => 'inherit',
                        'size' => '15px',
                        'weight' => '600',
                        'whiteSpace' => 'nowrap',
                    ],
                    'transition' => [
                        [
                            'property' => 'background-color',
                            'duration' => '180ms',
                            'timing' => 'cubic-bezier(0.22, 1, 0.36, 1)',
                            'delay' => '0s',
                        ],
                        [
                            'property' => 'border-color',
                            'duration' => '180ms',
                            'timing' => 'cubic-bezier(0.22, 1, 0.36, 1)',
                            'delay' => '0s',
                        ],
                        [
                            'property' => 'transform',
                            'duration' => '180ms',
                            'timing' => 'cubic-bezier(0.22, 1, 0.36, 1)',
                            'delay' => '0s',
                        ],
                    ],
                ],
                '.Evacms_Subscribe .Evacms_Subscribe__btn.btnLoading::before' => [
                    'position' => [
                        'position' => 'absolute',
                        'top' => '12px',
                        'left' => '50%',
                    ],
                    'margin' => [
                        'left' => '-12px',
                    ],
                ],
                '.Evacms_Subscribe .Evacms_Subscribe__checkboxWrap' => [
                    'margin' => [
                        'top' => '14px',
                    ],
                ],
                '.Evacms_Subscribe .Evacms_Subscribe__checkboxLabel' => [
                    'position' => [
                        'position' => 'relative',
                    ],
                    'display' => [
                        'value' => 'inline-flex',
                    ],
                    'flex' => [
                        'align' => 'flex-start',
                        'gap' => '10px',
                    ],
                    'ux' => [
                        'cursor' => 'pointer',
                        'userSelect' => 'none',
                    ],
                ],
                '.Evacms_Subscribe .Evacms_Subscribe__checkbox' => [
                    '_rawCss' => 'opacity: 0;',
                ],
                '.Evacms_Subscribe .Evacms_Subscribe__checkbox + .Evacms_Subscribe__checkboxBox' => [
                    'size' => [
                        'width' => '18px',
                        'height' => '18px',
                    ],
                    'margin' => [
                        'top' => '2px',
                    ],
                    'flexItem' => [
                        'flex' => '0 0 auto',
                    ],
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
                    'radius' => [
                        'tl' => '5px',
                        'tr' => '5px',
                        'br' => '5px',
                        'bl' => '5px',
                    ],
                    'background' => [
                        'color' => 'var(--const-w)',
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
                '.Evacms_Subscribe .Evacms_Subscribe__checkboxLabel:hover .Evacms_Subscribe__checkbox + .Evacms_Subscribe__checkboxBox' => [
                    'border' => [
                        'top' => [
                            'width' => '1px',
                            'style' => 'solid',
                            'color' => 'var(--sc-500)',
                        ],
                        'right' => [
                            'width' => '1px',
                            'style' => 'solid',
                            'color' => 'var(--sc-500)',
                        ],
                        'bottom' => [
                            'width' => '1px',
                            'style' => 'solid',
                            'color' => 'var(--sc-500)',
                        ],
                        'left' => [
                            'width' => '1px',
                            'style' => 'solid',
                            'color' => 'var(--sc-500)',
                        ],
                    ],
                ],
                '.Evacms_Subscribe .Evacms_Subscribe__checkbox:focus + .Evacms_Subscribe__checkboxBox' => [
                    'border' => [
                        'top' => [
                            'width' => '1px',
                            'style' => 'solid',
                            'color' => 'var(--sc-500)',
                        ],
                        'right' => [
                            'width' => '1px',
                            'style' => 'solid',
                            'color' => 'var(--sc-500)',
                        ],
                        'bottom' => [
                            'width' => '1px',
                            'style' => 'solid',
                            'color' => 'var(--sc-500)',
                        ],
                        'left' => [
                            'width' => '1px',
                            'style' => 'solid',
                            'color' => 'var(--sc-500)',
                        ],
                    ],
                    'background' => [
                        'color' => 'var(--const-w)',
                    ],
                ],
                '.Evacms_Subscribe .Evacms_Subscribe__checkbox:focus-visible + .Evacms_Subscribe__checkboxBox' => [
                    'shadow' => [
                        [
                            'inset' => false,
                            'x' => '0',
                            'y' => '0',
                            'blur' => '0',
                            'spread' => '3px',
                            'color' => 'color-mix(in srgb, var(--sc-500), transparent 82%)',
                        ],
                    ],
                ],
                '.Evacms_Subscribe .Evacms_Subscribe__checkbox:checked + .Evacms_Subscribe__checkboxBox' => [
                    'border' => [
                        'top' => [
                            'width' => '1px',
                            'style' => 'solid',
                            'color' => 'var(--sc-500)',
                        ],
                        'right' => [
                            'width' => '1px',
                            'style' => 'solid',
                            'color' => 'var(--sc-500)',
                        ],
                        'bottom' => [
                            'width' => '1px',
                            'style' => 'solid',
                            'color' => 'var(--sc-500)',
                        ],
                        'left' => [
                            'width' => '1px',
                            'style' => 'solid',
                            'color' => 'var(--sc-500)',
                        ],
                    ],
                    'background' => [
                        'color' => 'var(--sc-500)',
                    ],
                ],
                '.Evacms_Subscribe .Evacms_Subscribe__checkbox:checked:focus + .Evacms_Subscribe__checkboxBox' => [
                    'border' => [
                        'top' => [
                            'width' => '1px',
                            'style' => 'solid',
                            'color' => 'var(--sc-600)',
                        ],
                        'right' => [
                            'width' => '1px',
                            'style' => 'solid',
                            'color' => 'var(--sc-600)',
                        ],
                        'bottom' => [
                            'width' => '1px',
                            'style' => 'solid',
                            'color' => 'var(--sc-600)',
                        ],
                        'left' => [
                            'width' => '1px',
                            'style' => 'solid',
                            'color' => 'var(--sc-600)',
                        ],
                    ],
                    'background' => [
                        'color' => 'var(--sc-600)',
                    ],
                ],
                '.Evacms_Subscribe .Evacms_Subscribe__checkbox:checked + .Evacms_Subscribe__checkboxBox::before' => [
                    'position' => [
                        'position' => 'absolute',
                        'top' => '4px',
                        'left' => '3px',
                    ],
                ],
                '.Evacms_Subscribe .Evacms_Subscribe__checkboxText' => [
                    'font' => [
                        'size' => '14px',
                        'lineHeight' => '1.45',
                        'color' => 'var(--bw-600)',
                    ],
                ],
                '.Evacms_Subscribe .Evacms_Subscribe__errorWrap' => [
                    'margin' => [
                        'top' => '14px',
                    ],
                    'padding' => [
                        'top' => '12px',
                        'right' => '14px',
                        'bottom' => '12px',
                        'left' => '14px',
                    ],
                    'border' => [
                        'top' => [
                            'width' => '1px',
                            'style' => 'solid',
                            'color' => 'color-mix(in srgb, var(--acc-500), transparent 65%)',
                        ],
                        'right' => [
                            'width' => '1px',
                            'style' => 'solid',
                            'color' => 'color-mix(in srgb, var(--acc-500), transparent 65%)',
                        ],
                        'bottom' => [
                            'width' => '1px',
                            'style' => 'solid',
                            'color' => 'color-mix(in srgb, var(--acc-500), transparent 65%)',
                        ],
                        'left' => [
                            'width' => '1px',
                            'style' => 'solid',
                            'color' => 'color-mix(in srgb, var(--acc-500), transparent 65%)',
                        ],
                    ],
                    'radius' => [
                        'tl' => '10px',
                        'tr' => '10px',
                        'br' => '10px',
                        'bl' => '10px',
                    ],
                    'background' => [
                        'color' => 'color-mix(in srgb, var(--acc-50), var(--const-w) 45%)',
                    ],
                    'display' => [
                        'value' => 'flex',
                    ],
                    'flex' => [
                        'direction' => 'column',
                        'gap' => '6px',
                    ],
                ],
                '.Evacms_Subscribe .Evacms_Subscribe__errorItem' => [
                    'display' => [
                        'value' => 'flex',
                    ],
                    'flex' => [
                        'align' => 'flex-start',
                        'gap' => '8px',
                    ],
                    'font' => [
                        'size' => '14px',
                        'lineHeight' => '1.45',
                        'color' => 'var(--acc-700)',
                    ],
                ],
                '.Evacms_Subscribe .Evacms_Subscribe__errorIcon' => [
                    'font' => [
                        'size' => '18px',
                        'lineHeight' => '20px',
                        'color' => 'var(--acc-500)',
                    ],
                    'flexItem' => [
                        'flex' => '0 0 auto',
                    ],
                ],
                '.Evacms_Subscribe .Evacms_Subscribe__success' => [
                    'display' => [
                        'value' => 'flex',
                    ],
                    'flex' => [
                        'align' => 'center',
                        'gap' => '12px',
                    ],
                    'padding' => [
                        'top' => '14px',
                        'right' => '16px',
                        'bottom' => '14px',
                        'left' => '16px',
                    ],
                    'border' => [
                        'top' => [
                            'width' => '1px',
                            'style' => 'solid',
                            'color' => 'color-mix(in srgb, var(--ter-500), transparent 65%)',
                        ],
                        'right' => [
                            'width' => '1px',
                            'style' => 'solid',
                            'color' => 'color-mix(in srgb, var(--ter-500), transparent 65%)',
                        ],
                        'bottom' => [
                            'width' => '1px',
                            'style' => 'solid',
                            'color' => 'color-mix(in srgb, var(--ter-500), transparent 65%)',
                        ],
                        'left' => [
                            'width' => '1px',
                            'style' => 'solid',
                            'color' => 'color-mix(in srgb, var(--ter-500), transparent 65%)',
                        ],
                    ],
                    'radius' => [
                        'tl' => '12px',
                        'tr' => '12px',
                        'br' => '12px',
                        'bl' => '12px',
                    ],
                    'background' => [
                        'color' => 'color-mix(in srgb, var(--ter-50), var(--const-w) 55%)',
                    ],
                ],
                '.Evacms_Subscribe .Evacms_Subscribe__successIcon' => [
                    'font' => [
                        'size' => '24px',
                        'lineHeight' => '24px',
                        'color' => 'var(--ter-500)',
                    ],
                    'flexItem' => [
                        'flex' => '0 0 auto',
                    ],
                ],
                '.Evacms_Subscribe .Evacms_Subscribe__successText' => [
                    'font' => [
                        'size' => '15px',
                        'weight' => '500',
                        'lineHeight' => '1.45',
                        'color' => 'var(--ter-700)',
                    ],
                ],
            ],
        ],
        'bp2' => [
            'cmp_evacms_subscribe' => [
                '.Evacms_Subscribe' => [
                    'padding' => [
                        'top' => '28px',
                        'right' => '32px',
                        'bottom' => '28px',
                        'left' => '32px',
                    ],
                ],
                '.Evacms_Subscribe .Evacms_Subscribe__row' => [
                    'flex' => [
                        'direction' => 'row',
                        'align' => 'stretch',
                        'gap' => '12px',
                    ],
                ],
                '.Evacms_Subscribe .Evacms_Subscribe__btn' => [
                    'size' => [
                        'width' => 'auto',
                    ],
                    'padding' => [
                        'top' => '0px',
                        'right' => '28px',
                        'bottom' => '0px',
                        'left' => '28px',
                    ],
                ],
            ],
        ],
    ],
];
