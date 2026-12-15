<?php
if (!defined("EVA_READY_TO_FIRE")) die();

return [
    'name' => 'Basket',
    '_stylesVersion' => 2,
    'breakpoints' => [
        'enabled' => ['bp1', 'bp2', 'bp3'],
    ],
    'components' => [
        [
            'id' => 'cmp_evacms_basket',
            'name' => 'evacms-basket',
            'html' => '<div class="Evacms_Basket">
  <div class="Evacms_Basket__layout">
    <div class="Evacms_Basket__main">
      <section class="Evacms_Basket__card Evacms_Basket__contents">
        <div class="Evacms_Basket__cardHeader">
          <h2 class="Evacms_Basket__cardTitle">Корзина</h2>
          <span class="Evacms_Basket__countBadge">2 товара</span>
        </div>
        <div class="Evacms_Basket__itemsList">
          <div class="Evacms_Basket__itemGroup">
            <div class="Evacms_Basket__item">
              <div class="Evacms_Basket__itemMedia">
                <div class="Evacms_Basket__itemPlaceholder"><span class="mdi mdi-package-variant-closed"></span></div>
              </div>
              <div class="Evacms_Basket__itemInfo">
                <a href="#" class="Evacms_Basket__itemName clear">Демо-товар каталога EVA CMS</a>
                <div class="Evacms_Basket__itemUnitPrice">2 500 ₽ / шт</div>
              </div>
              <div class="Evacms_Basket__itemQty">
                <div class="Evacms_Basket__qtyControl">
                  <button type="button" class="Evacms_Basket__qtyBtn"><span class="mdi mdi-minus"></span></button>
                  <input type="text" class="Evacms_Basket__qtyInput" value="2 шт" readonly />
                  <button type="button" class="Evacms_Basket__qtyBtn"><span class="mdi mdi-plus"></span></button>
                </div>
              </div>
              <div class="Evacms_Basket__itemPricing">
                <div class="Evacms_Basket__itemPrice">5 000 ₽</div>
                <button type="button" class="Evacms_Basket__removeBtn"><span class="mdi mdi-trash-can-outline"></span><span>Удалить</span></button>
              </div>
            </div>
          </div>
        </div>
      </section>
      <section class="Evacms_Basket__card">
        <div class="Evacms_Basket__cardHeader"><h3 class="Evacms_Basket__cardTitle">Способ доставки</h3></div>
        <div class="Evacms_Basket__radioList">
          <label class="Evacms_Basket__radioCard is-selected">
            <span class="Evacms_Basket__radioControl"><input type="radio" checked /><span></span></span>
            <span class="Evacms_Basket__radioBody">
              <span class="Evacms_Basket__radioTitle">Курьерская доставка</span>
              <span class="Evacms_Basket__radioDesc">Доставка до двери за 1–2 дня</span>
            </span>
          </label>
          <label class="Evacms_Basket__radioCard">
            <span class="Evacms_Basket__radioControl"><input type="radio" /><span></span></span>
            <span class="Evacms_Basket__radioBody">
              <span class="Evacms_Basket__radioTitle">Самовывоз</span>
              <span class="Evacms_Basket__radioDesc">Бесплатно из пункта выдачи</span>
            </span>
          </label>
        </div>
      </section>
      <section class="Evacms_Basket__card">
        <div class="Evacms_Basket__cardHeader"><h3 class="Evacms_Basket__cardTitle">Покупатель</h3></div>
        <div class="Evacms_Basket__formGrid">
          <div class="Evacms_Basket__field is-full">
            <label class="Evacms_Basket__label">ФИО покупателя <span class="Evacms_Basket__req">*</span></label>
            <input type="text" class="Evacms_Basket__input" value="Иванов Иван Иванович" />
          </div>
          <div class="Evacms_Basket__field">
            <label class="Evacms_Basket__label">Телефон <span class="Evacms_Basket__req">*</span></label>
            <input type="tel" class="Evacms_Basket__input" value="+7 (999) 000-00-00" />
          </div>
          <div class="Evacms_Basket__field">
            <label class="Evacms_Basket__label">E-mail <span class="Evacms_Basket__req">*</span></label>
            <input type="email" class="Evacms_Basket__input" value="ivan@example.com" />
          </div>
        </div>
      </section>
    </div>
    <aside class="Evacms_Basket__sidebar">
      <div class="Evacms_Basket__sticky">
        <div class="Evacms_Basket__card Evacms_Basket__summary">
          <div class="Evacms_Basket__summaryTools">
            <details class="Evacms_Basket__accordion" open>
              <summary class="Evacms_Basket__accordionHead">
                <span class="Evacms_Basket__accordionTitle"><span class="mdi mdi-ticket-percent-outline"></span><span>Промокод</span></span>
                <span class="Evacms_Basket__accordionChevron mdi mdi-chevron-down"></span>
              </summary>
              <div class="Evacms_Basket__accordionBody">
                <div class="Evacms_Basket__promoRow">
                  <input type="text" class="Evacms_Basket__input Evacms_Basket__promoInput" placeholder="Введите промокод" />
                  <button type="button" class="btnGeneral Evacms_Basket__promoBtn"><span>Применить</span></button>
                </div>
              </div>
            </details>
          </div>
          <div class="Evacms_Basket__summaryTitle">Ваш заказ</div>
          <div class="Evacms_Basket__summaryRows">
            <div class="Evacms_Basket__summaryRow"><span class="Evacms_Basket__summaryLabel">2 товара</span><span class="Evacms_Basket__summaryVal">5 000 ₽</span></div>
            <div class="Evacms_Basket__summaryRow"><span class="Evacms_Basket__summaryLabel">Доставка</span><span class="Evacms_Basket__summaryVal">Бесплатно</span></div>
          </div>
          <div class="Evacms_Basket__summaryTotal">
            <div class="Evacms_Basket__summaryTotalRow">
              <span class="Evacms_Basket__summaryTotalLabel">Итого</span>
              <span class="Evacms_Basket__summaryTotalVal">5 000 ₽</span>
            </div>
          </div>
          <div class="Evacms_Basket__summaryAction">
            <button type="button" class="btnPrimary Evacms_Basket__submitBtn"><span>Оформить заказ</span></button>
          </div>
        </div>
      </div>
    </aside>
  </div>
</div>',
            'selectors' => [
                '.Evacms_Basket',
                '.Evacms_Basket .Evacms_Basket__loading',
                '.Evacms_Basket .Evacms_Basket__spinner',
                '.Evacms_Basket .Evacms_Basket__layout',
                '.Evacms_Basket .Evacms_Basket__main',
                '.Evacms_Basket .Evacms_Basket__sidebar',
                '.Evacms_Basket .Evacms_Basket__sticky',
                '.Evacms_Basket .Evacms_Basket__card',
                '.Evacms_Basket .Evacms_Basket__cardHeader',
                '.Evacms_Basket .Evacms_Basket__cardTitle',
                '.Evacms_Basket .Evacms_Basket__countBadge',
                '.Evacms_Basket .Evacms_Basket__itemsList',
                '.Evacms_Basket .Evacms_Basket__itemGroup',
                '.Evacms_Basket .Evacms_Basket__item',
                '.Evacms_Basket .Evacms_Basket__itemMedia',
                '.Evacms_Basket .Evacms_Basket__itemThumbLink',
                '.Evacms_Basket .Evacms_Basket__itemThumb',
                '.Evacms_Basket .Evacms_Basket__itemPlaceholder',
                '.Evacms_Basket .Evacms_Basket__itemInfo',
                '.Evacms_Basket .Evacms_Basket__itemName',
                '.Evacms_Basket .Evacms_Basket__itemUnitPrice',
                '.Evacms_Basket .Evacms_Basket__itemQty',
                '.Evacms_Basket .Evacms_Basket__qtyControl',
                '.Evacms_Basket .Evacms_Basket__qtyBtn',
                '.Evacms_Basket .Evacms_Basket__qtyInput',
                '.Evacms_Basket .Evacms_Basket__qtyText',
                '.Evacms_Basket .Evacms_Basket__itemPricing',
                '.Evacms_Basket .Evacms_Basket__itemPrice',
                '.Evacms_Basket .Evacms_Basket__itemOldPrice',
                '.Evacms_Basket .Evacms_Basket__removeBtn',
                '.Evacms_Basket .Evacms_Basket__itemDeleted',
                '.Evacms_Basket .Evacms_Basket__radioList',
                '.Evacms_Basket .Evacms_Basket__radioGrid',
                '.Evacms_Basket .Evacms_Basket__radioCard',
                '.Evacms_Basket .Evacms_Basket__radioControl',
                '.Evacms_Basket .Evacms_Basket__radioBody',
                '.Evacms_Basket .Evacms_Basket__radioTitle',
                '.Evacms_Basket .Evacms_Basket__radioDesc',
                '.Evacms_Basket .Evacms_Basket__selectedCard',
                '.Evacms_Basket .Evacms_Basket__selectedIcon',
                '.Evacms_Basket .Evacms_Basket__selectedBody',
                '.Evacms_Basket .Evacms_Basket__selectedTitle',
                '.Evacms_Basket .Evacms_Basket__selectedDesc',
                '.Evacms_Basket .Evacms_Basket__selectedMeta',
                '.Evacms_Basket .Evacms_Basket__linkBtn',
                '.Evacms_Basket .Evacms_Basket__dangerLink',
                '.Evacms_Basket .Evacms_Basket__iconBtn',
                '.Evacms_Basket .Evacms_Basket__chooseBtn',
                '.Evacms_Basket .Evacms_Basket__segmented',
                '.Evacms_Basket .Evacms_Basket__segmentedItem',
                '.Evacms_Basket .Evacms_Basket__formGrid',
                '.Evacms_Basket .Evacms_Basket__field',
                '.Evacms_Basket .Evacms_Basket__label',
                '.Evacms_Basket .Evacms_Basket__req',
                '.Evacms_Basket .Evacms_Basket__input',
                '.Evacms_Basket .Evacms_Basket__textarea',
                '.Evacms_Basket .Evacms_Basket__select',
                '.Evacms_Basket .Evacms_Basket__subSection',
                '.Evacms_Basket .Evacms_Basket__subTitle',
                '.Evacms_Basket .Evacms_Basket__checkboxRow',
                '.Evacms_Basket .Evacms_Basket__checkboxLabel',
                '.Evacms_Basket .Evacms_Basket__inlineAction',
                '.Evacms_Basket .Evacms_Basket__dadataRow',
                '.Evacms_Basket .Evacms_Basket__dadataInputWrap',
                '.Evacms_Basket .Evacms_Basket__dadataDropdown',
                '.Evacms_Basket .Evacms_Basket__dadataItem',
                '.Evacms_Basket .Evacms_Basket__dadataHint',
                '.Evacms_Basket .Evacms_Basket__dadataModalBox',
                '.Evacms_Basket .Evacms_Basket__handlersGrid',
                '.Evacms_Basket .Evacms_Basket__handlerCard',
                '.Evacms_Basket .Evacms_Basket__handlerIconWrap',
                '.Evacms_Basket .Evacms_Basket__handlerIcon',
                '.Evacms_Basket .Evacms_Basket__handlerName',
                '.Evacms_Basket .Evacms_Basket__handlerCheck',
                '.Evacms_Basket .Evacms_Basket__datePills',
                '.Evacms_Basket .Evacms_Basket__datePill',
                '.Evacms_Basket .Evacms_Basket__summary',
                '.Evacms_Basket .Evacms_Basket__summaryTools',
                '.Evacms_Basket .Evacms_Basket__accordion',
                '.Evacms_Basket .Evacms_Basket__accordionHead',
                '.Evacms_Basket .Evacms_Basket__accordionTitle',
                '.Evacms_Basket .Evacms_Basket__accordionChevron',
                '.Evacms_Basket .Evacms_Basket__accordionBody',
                '.Evacms_Basket .Evacms_Basket__promoRow',
                '.Evacms_Basket .Evacms_Basket__promoInput',
                '.Evacms_Basket .Evacms_Basket__promoBtn',
                '.Evacms_Basket .Evacms_Basket__hint',
                '.Evacms_Basket .Evacms_Basket__summaryTitle',
                '.Evacms_Basket .Evacms_Basket__summaryRows',
                '.Evacms_Basket .Evacms_Basket__summaryRow',
                '.Evacms_Basket .Evacms_Basket__summaryVal',
                '.Evacms_Basket .Evacms_Basket__inlineClear',
                '.Evacms_Basket .Evacms_Basket__summaryTotal',
                '.Evacms_Basket .Evacms_Basket__summaryTotalRow',
                '.Evacms_Basket .Evacms_Basket__summaryTotalLabel',
                '.Evacms_Basket .Evacms_Basket__summaryTotalVal',
                '.Evacms_Basket .Evacms_Basket__summarySaving',
                '.Evacms_Basket .Evacms_Basket__summaryAction',
                '.Evacms_Basket .Evacms_Basket__submitBtn',
                '.Evacms_Basket .Evacms_Basket__policy',
                '.Evacms_Basket .Evacms_Basket__policyText',
                '.Evacms_Basket .Evacms_Basket__support',
                '.Evacms_Basket .Evacms_Basket__supportText',
                '.Evacms_Basket .Evacms_Basket__supportPhone',
                '.Evacms_Basket .Evacms_Basket__alert',
                '.Evacms_Basket .Evacms_Basket__fieldError',
                '.Evacms_Basket .Evacms_Basket__formErrors',
                '.Evacms_Basket .Evacms_Basket__emptyNote',
                '.Evacms_Basket .Evacms_Basket__emptyCard',
                '.Evacms_Basket .Evacms_Basket__emptyIcon',
                '.Evacms_Basket .Evacms_Basket__emptyTitle',
                '.Evacms_Basket .Evacms_Basket__emptyText',
                '.Evacms_Basket .Evacms_Basket__emptyBtn',
                '.Evacms_Basket .Evacms_Basket__successHero',
                '.Evacms_Basket .Evacms_Basket__successIcon',
                '.Evacms_Basket .Evacms_Basket__successTitle',
                '.Evacms_Basket .Evacms_Basket__statusBadge',
                '.Evacms_Basket .Evacms_Basket__statusDot',
                '.Evacms_Basket .Evacms_Basket__successNote',
                '.Evacms_Basket .Evacms_Basket__successText',
                '.Evacms_Basket .Evacms_Basket__successActions',
                '.Evacms_Basket .Evacms_Basket__modal',
                '.Evacms_Basket .Evacms_Basket__modalBackdrop',
                '.Evacms_Basket .Evacms_Basket__modalDialog',
                '.Evacms_Basket .Evacms_Basket__modalHeader',
                '.Evacms_Basket .Evacms_Basket__modalTitle',
                '.Evacms_Basket .Evacms_Basket__modalClose',
                '.Evacms_Basket .Evacms_Basket__modalSearch',
                '.Evacms_Basket .Evacms_Basket__modalBody',
                '.Evacms_Basket .Evacms_Basket__modalFooter',
                '.Evacms_Basket .Evacms_Basket__modalFooterStack',
                '.Evacms_Basket .Evacms_Basket__modalFooterRight',
                '.Evacms_Basket .Evacms_Basket__modalBtn',
                '.Evacms_Basket .Evacms_Basket__modalSubmit',
                '.Evacms_Basket .Evacms_Basket__pickupList',
                '.Evacms_Basket .Evacms_Basket__payMethodBtn',
            ],
            'customSelectors' => [
                '.Evacms_Basket .is-hidden',
                '.Evacms_Basket .is-empty',
                '.Evacms_Basket .is-loading',
                '.Evacms_Basket .Evacms_Basket__itemGroup:first-child',
                '.Evacms_Basket .Evacms_Basket__itemGroup:last-child',
                '.Evacms_Basket .Evacms_Basket__itemGroup:only-child',
                '.Evacms_Basket .Evacms_Basket__item.is-child',
                '.Evacms_Basket a.Evacms_Basket__itemName:hover',
                '.Evacms_Basket .Evacms_Basket__qtyBtn:hover',
                '.Evacms_Basket .Evacms_Basket__removeBtn:hover',
                '.Evacms_Basket .Evacms_Basket__radioCard:hover',
                '.Evacms_Basket .Evacms_Basket__radioCard.is-selected',
                '.Evacms_Basket .Evacms_Basket__linkBtn:hover',
                '.Evacms_Basket .Evacms_Basket__dangerLink:hover',
                '.Evacms_Basket .Evacms_Basket__iconBtn:hover',
                '.Evacms_Basket .Evacms_Basket__segmentedItem.is-active',
                '.Evacms_Basket .Evacms_Basket__formGrid.is-compact',
                '.Evacms_Basket .Evacms_Basket__input:hover',
                '.Evacms_Basket .Evacms_Basket__input:focus',
                '.Evacms_Basket .Evacms_Basket__textarea:focus',
                '.Evacms_Basket .Evacms_Basket__checkboxLabel > input + span',
                '.Evacms_Basket .Evacms_Basket__dadataItem:hover',
                '.Evacms_Basket .Evacms_Basket__dadataItem.is-selected',
                '.Evacms_Basket .Evacms_Basket__handlerCard.is-selected',
                '.Evacms_Basket .Evacms_Basket__datePill.is-selected',
                '.Evacms_Basket .Evacms_Basket__datePill.is-disabled',
                '.Evacms_Basket .Evacms_Basket__summaryRow.is-discount .Evacms_Basket__summaryVal',
                '.Evacms_Basket .Evacms_Basket__summaryTotal.is-top',
                '.Evacms_Basket .Evacms_Basket__submitBtn.is-disabled',
                '.Evacms_Basket .Evacms_Basket__alert.is-warning',
                '.Evacms_Basket .Evacms_Basket__alert.is-success',
                '.Evacms_Basket .Evacms_Basket__alert.is-error',
                '.Evacms_Basket .Evacms_Basket__modalDialog.is-wide',
                '.Evacms_Basket .Evacms_Basket__modalClose:hover',
                '.Evacms_Basket .Evacms_Basket__payMethodBtn:hover',
                '.Evacms_Basket .Evacms_Basket__field.is-full',
            ],
            'groupId' => null,
            'strictSelectors' => false,
            'notClear' => false,
        ],
    ],
    'groups' => [],
    'styles' => [
        'bp1' => [
            'cmp_evacms_basket' => [
                '.Evacms_Basket' => [
                    'position' => [
                        'position' => 'relative',
                    ],
                    'font' => [
                        'color' => 'var(--bw-900)',
                    ],
                ],
                '.Evacms_Basket .is-hidden' => [
                    '_rawCss' => 'display: none !important;',
                ],
                '.Evacms_Basket .is-empty' => [
                    '_rawCss' => 'display: none !important;',
                ],
                '.Evacms_Basket .is-loading' => [
                    'ux' => [
                        'pointerEvents' => 'none',
                    ],
                    '_rawCss' => 'opacity: 0.65; transition: opacity 160ms ease;',
                ],
                '.Evacms_Basket .Evacms_Basket__loading' => [
                    'padding' => [
                        'top' => '48px',
                        'right' => '20px',
                        'bottom' => '48px',
                        'left' => '20px',
                    ],
                    'display' => [
                        'value' => 'flex',
                    ],
                    'flex' => [
                        'direction' => 'column',
                        'align' => 'center',
                        'justify' => 'center',
                        'gap' => '12px',
                    ],
                    'font' => [
                        'size' => '15px',
                        'color' => 'var(--bw-600)',
                        'align' => 'center',
                    ],
                ],
                '.Evacms_Basket .Evacms_Basket__spinner' => [
                    'size' => [
                        'width' => '28px',
                        'height' => '28px',
                    ],
                    'border' => [
                        'top' => [
                            'width' => '3px',
                            'style' => 'solid',
                            'color' => 'var(--pc-500)',
                        ],
                        'right' => [
                            'width' => '3px',
                            'style' => 'solid',
                            'color' => 'var(--bw-200)',
                        ],
                        'bottom' => [
                            'width' => '3px',
                            'style' => 'solid',
                            'color' => 'var(--bw-200)',
                        ],
                        'left' => [
                            'width' => '3px',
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
                    '_rawCss' => 'animation: spin 0.8s linear infinite;',
                ],
                '.Evacms_Basket .Evacms_Basket__layout' => [
                    'display' => [
                        'value' => 'flex',
                    ],
                    'flex' => [
                        'direction' => 'column',
                        'gap' => '24px',
                        'align' => 'stretch',
                    ],
                ],
                '.Evacms_Basket .Evacms_Basket__main' => [
                    'flexItem' => [
                        'flex' => '1 1 auto',
                    ],
                    'size' => [
                        'minWidth' => '0',
                    ],
                    'display' => [
                        'value' => 'flex',
                    ],
                    'flex' => [
                        'direction' => 'column',
                        'gap' => '16px',
                    ],
                ],
                '.Evacms_Basket .Evacms_Basket__sidebar' => [
                    'flexItem' => [
                        'flex' => '0 0 auto',
                    ],
                    'size' => [
                        'width' => '100%',
                    ],
                ],
                '.Evacms_Basket .Evacms_Basket__sticky' => [
                    'position' => [
                        'position' => 'relative',
                    ],
                ],
                '.Evacms_Basket .Evacms_Basket__card' => [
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
                        'color' => 'var(--const-w)',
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
                '.Evacms_Basket .Evacms_Basket__cardHeader' => [
                    'margin' => [
                        'top' => '0px',
                        'right' => '0px',
                        'bottom' => '16px',
                        'left' => '0px',
                    ],
                    'display' => [
                        'value' => 'flex',
                    ],
                    'flex' => [
                        'align' => 'center',
                        'justify' => 'space-between',
                        'gap' => '12px',
                        'wrap' => 'wrap',
                    ],
                ],
                '.Evacms_Basket .Evacms_Basket__cardTitle' => [
                    'margin' => [
                        'top' => '0px',
                        'right' => '0px',
                        'bottom' => '0px',
                        'left' => '0px',
                    ],
                    'font' => [
                        'size' => '18px',
                        'weight' => '600',
                        'lineHeight' => '1.3',
                        'color' => 'var(--bw-900)',
                    ],
                ],
                '.Evacms_Basket .Evacms_Basket__countBadge' => [
                    'padding' => [
                        'top' => '4px',
                        'right' => '10px',
                        'bottom' => '4px',
                        'left' => '10px',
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
                    'font' => [
                        'size' => '12px',
                        'weight' => '500',
                        'color' => 'var(--bw-600)',
                    ],
                    '_rawCss' => 'font-variant-numeric: tabular-nums;',
                ],
                '.Evacms_Basket .Evacms_Basket__itemsList' => [
                    'display' => [
                        'value' => 'flex',
                    ],
                    'flex' => [
                        'direction' => 'column',
                    ],
                ],
                '.Evacms_Basket .Evacms_Basket__itemGroup' => [
                    'padding' => [
                        'top' => '16px',
                        'right' => '0px',
                        'bottom' => '16px',
                        'left' => '0px',
                    ],
                    'border' => [
                        'bottom' => [
                            'width' => '1px',
                            'style' => 'solid',
                            'color' => 'var(--bw-100)',
                        ],
                    ],
                ],
                '.Evacms_Basket .Evacms_Basket__itemGroup:first-child' => [
                    'padding' => [
                        'top' => '0px',
                        'right' => '0px',
                        'bottom' => '16px',
                        'left' => '0px',
                    ],
                ],
                '.Evacms_Basket .Evacms_Basket__itemGroup:last-child' => [
                    'padding' => [
                        'top' => '16px',
                        'right' => '0px',
                        'bottom' => '0px',
                        'left' => '0px',
                    ],
                    'border' => [
                        'bottom' => [
                            'width' => '0px',
                            'style' => 'none',
                            'color' => 'transparent',
                        ],
                    ],
                ],
                '.Evacms_Basket .Evacms_Basket__itemGroup:only-child' => [
                    'padding' => [
                        'top' => '0px',
                        'right' => '0px',
                        'bottom' => '0px',
                        'left' => '0px',
                    ],
                ],
                '.Evacms_Basket .Evacms_Basket__item' => [
                    'display' => [
                        'value' => 'flex',
                    ],
                    'flex' => [
                        'wrap' => 'wrap',
                        'align' => 'center',
                        'gap' => '12px',
                    ],
                ],
                '.Evacms_Basket .Evacms_Basket__item.is-child' => [
                    'margin' => [
                        'top' => '10px',
                        'right' => '0px',
                        'bottom' => '0px',
                        'left' => '0px',
                    ],
                    'padding' => [
                        'top' => '10px',
                        'right' => '12px',
                        'bottom' => '10px',
                        'left' => '12px',
                    ],
                    'radius' => [
                        'tl' => '10px',
                        'tr' => '10px',
                        'br' => '10px',
                        'bl' => '10px',
                    ],
                    'background' => [
                        'color' => 'var(--const-surface)',
                    ],
                ],
                '.Evacms_Basket .Evacms_Basket__itemMedia' => [
                    'flexItem' => [
                        'flex' => '0 0 auto',
                    ],
                    'size' => [
                        'width' => '68px',
                        'height' => '68px',
                    ],
                    'radius' => [
                        'tl' => '10px',
                        'tr' => '10px',
                        'br' => '10px',
                        'bl' => '10px',
                    ],
                    'overflow' => [
                        'value' => 'hidden',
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
                    'background' => [
                        'color' => 'var(--const-surface)',
                    ],
                    'display' => [
                        'value' => 'flex',
                    ],
                    'flex' => [
                        'align' => 'center',
                        'justify' => 'center',
                    ],
                ],
                '.Evacms_Basket .Evacms_Basket__itemThumbLink' => [
                    'display' => [
                        'value' => 'block',
                    ],
                    'size' => [
                        'width' => '100%',
                        'height' => '100%',
                    ],
                ],
                '.Evacms_Basket .Evacms_Basket__itemThumb' => [
                    'display' => [
                        'value' => 'block',
                    ],
                    'size' => [
                        'width' => '100%',
                        'height' => '100%',
                    ],
                    '_rawCss' => 'object-fit: cover;',
                ],
                '.Evacms_Basket .Evacms_Basket__itemPlaceholder' => [
                    'font' => [
                        'size' => '26px',
                        'color' => 'var(--bw-400)',
                    ],
                ],
                '.Evacms_Basket .Evacms_Basket__itemInfo' => [
                    'flexItem' => [
                        'flex' => '1 1 180px',
                    ],
                    'size' => [
                        'minWidth' => '0',
                    ],
                ],
                '.Evacms_Basket .Evacms_Basket__itemName' => [
                    'display' => [
                        'value' => 'block',
                    ],
                    'font' => [
                        'size' => '15px',
                        'weight' => '500',
                        'lineHeight' => '1.35',
                        'color' => 'var(--bw-900)',
                        'textDecoration' => 'none',
                    ],
                    'transition' => [
                        [
                            'property' => 'color',
                            'duration' => '160ms',
                            'timing' => 'cubic-bezier(0.22, 1, 0.36, 1)',
                            'delay' => '0s',
                        ],
                    ],
                ],
                '.Evacms_Basket a.Evacms_Basket__itemName:hover' => [
                    'font' => [
                        'color' => 'var(--pc-600)',
                    ],
                ],
                '.Evacms_Basket .Evacms_Basket__itemUnitPrice' => [
                    'margin' => [
                        'top' => '4px',
                        'right' => '0px',
                        'bottom' => '0px',
                        'left' => '0px',
                    ],
                    'font' => [
                        'size' => '13px',
                        'color' => 'var(--bw-500)',
                    ],
                    '_rawCss' => 'font-variant-numeric: tabular-nums;',
                ],
                '.Evacms_Basket .Evacms_Basket__itemQty' => [
                    'flexItem' => [
                        'flex' => '0 0 auto',
                    ],
                ],
                '.Evacms_Basket .Evacms_Basket__qtyControl' => [
                    'display' => [
                        'value' => 'inline-flex',
                    ],
                    'flex' => [
                        'align' => 'center',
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
                    'background' => [
                        'color' => 'var(--const-w)',
                    ],
                    'overflow' => [
                        'value' => 'hidden',
                    ],
                ],
                '.Evacms_Basket .Evacms_Basket__qtyBtn' => [
                    'size' => [
                        'width' => '34px',
                        'height' => '34px',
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
                    'background' => [
                        'color' => 'transparent',
                    ],
                    'font' => [
                        'size' => '16px',
                        'color' => 'var(--bw-700)',
                    ],
                    'display' => [
                        'value' => 'inline-flex',
                    ],
                    'flex' => [
                        'align' => 'center',
                        'justify' => 'center',
                    ],
                    'ux' => [
                        'cursor' => 'pointer',
                        'userSelect' => 'none',
                    ],
                    'transition' => [
                        [
                            'property' => 'background-color',
                            'duration' => '160ms',
                            'timing' => 'cubic-bezier(0.22, 1, 0.36, 1)',
                            'delay' => '0s',
                        ],
                        [
                            'property' => 'color',
                            'duration' => '160ms',
                            'timing' => 'cubic-bezier(0.22, 1, 0.36, 1)',
                            'delay' => '0s',
                        ],
                    ],
                ],
                '.Evacms_Basket .Evacms_Basket__qtyBtn:hover' => [
                    'background' => [
                        'color' => 'var(--bw-50)',
                    ],
                    'font' => [
                        'color' => 'var(--bw-900)',
                    ],
                ],
                '.Evacms_Basket .Evacms_Basket__qtyInput' => [
                    'size' => [
                        'width' => '62px',
                        'height' => '34px',
                    ],
                    'padding' => [
                        'top' => '0px',
                        'right' => '4px',
                        'bottom' => '0px',
                        'left' => '4px',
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
                        'size' => '13px',
                        'weight' => '500',
                        'color' => 'var(--bw-900)',
                        'align' => 'center',
                    ],
                    'outline' => [
                        'width' => '0px',
                        'style' => 'none',
                        'color' => 'transparent',
                    ],
                    '_rawCss' => 'font-variant-numeric: tabular-nums;',
                ],
                '.Evacms_Basket .Evacms_Basket__qtyText' => [
                    'font' => [
                        'size' => '13px',
                        'weight' => '500',
                        'color' => 'var(--bw-600)',
                    ],
                ],
                '.Evacms_Basket .Evacms_Basket__itemPricing' => [
                    'flexItem' => [
                        'flex' => '0 0 auto',
                    ],
                    'size' => [
                        'minWidth' => '96px',
                    ],
                    'display' => [
                        'value' => 'flex',
                    ],
                    'flex' => [
                        'direction' => 'column',
                        'align' => 'flex-end',
                        'gap' => '4px',
                    ],
                    'margin' => [
                        'top' => '0px',
                        'right' => '0px',
                        'bottom' => '0px',
                        'left' => 'auto',
                    ],
                ],
                '.Evacms_Basket .Evacms_Basket__itemPrice' => [
                    'font' => [
                        'size' => '15px',
                        'weight' => '600',
                        'color' => 'var(--bw-900)',
                        'whiteSpace' => 'nowrap',
                    ],
                    '_rawCss' => 'font-variant-numeric: tabular-nums;',
                ],
                '.Evacms_Basket .Evacms_Basket__itemOldPrice' => [
                    'font' => [
                        'size' => '12px',
                        'color' => 'var(--bw-400)',
                        'textDecoration' => 'line-through',
                        'whiteSpace' => 'nowrap',
                    ],
                    '_rawCss' => 'font-variant-numeric: tabular-nums;',
                ],
                '.Evacms_Basket .Evacms_Basket__removeBtn' => [
                    'padding' => [
                        'top' => '2px',
                        'right' => '0px',
                        'bottom' => '2px',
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
                    'background' => [
                        'color' => 'transparent',
                    ],
                    'display' => [
                        'value' => 'inline-flex',
                    ],
                    'flex' => [
                        'align' => 'center',
                        'gap' => '4px',
                    ],
                    'font' => [
                        'family' => 'inherit',
                        'size' => '12px',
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
                    ],
                ],
                '.Evacms_Basket .Evacms_Basket__removeBtn:hover' => [
                    'font' => [
                        'color' => 'var(--acc-600)',
                    ],
                ],
                '.Evacms_Basket .Evacms_Basket__itemDeleted' => [
                    'flexItem' => [
                        'flex' => '1 1 auto',
                    ],
                    'display' => [
                        'value' => 'inline-flex',
                    ],
                    'flex' => [
                        'align' => 'center',
                        'gap' => '8px',
                    ],
                    'font' => [
                        'size' => '14px',
                        'color' => 'var(--bw-500)',
                    ],
                ],
                '.Evacms_Basket .Evacms_Basket__radioList' => [
                    'display' => [
                        'value' => 'flex',
                    ],
                    'flex' => [
                        'direction' => 'column',
                        'gap' => '10px',
                    ],
                ],
                '.Evacms_Basket .Evacms_Basket__radioGrid' => [
                    'display' => [
                        'value' => 'grid',
                    ],
                    '_rawCss' => 'grid-template-columns: 1fr; gap: 10px;',
                ],
                '.Evacms_Basket .Evacms_Basket__radioCard' => [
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
                        'tl' => '12px',
                        'tr' => '12px',
                        'br' => '12px',
                        'bl' => '12px',
                    ],
                    'background' => [
                        'color' => 'var(--const-w)',
                    ],
                    'display' => [
                        'value' => 'flex',
                    ],
                    'flex' => [
                        'align' => 'flex-start',
                        'gap' => '12px',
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
                '.Evacms_Basket .Evacms_Basket__radioCard:hover' => [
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
                    'background' => [
                        'color' => 'var(--bw-50)',
                    ],
                ],
                '.Evacms_Basket .Evacms_Basket__radioCard.is-selected' => [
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
                        'color' => 'color-mix(in srgb, var(--pc-50), var(--const-w) 45%)',
                    ],
                    'shadow' => [
                        [
                            'inset' => false,
                            'x' => '0px',
                            'y' => '0px',
                            'blur' => '0px',
                            'spread' => '1px',
                            'color' => 'var(--pc-500)',
                        ],
                    ],
                ],
                '.Evacms_Basket .Evacms_Basket__radioControl' => [
                    'flexItem' => [
                        'flex' => '0 0 auto',
                    ],
                    'padding' => [
                        'top' => '2px',
                        'right' => '0px',
                        'bottom' => '0px',
                        'left' => '0px',
                    ],
                    'position' => [
                        'position' => 'relative',
                    ],
                    '_rawCss' => 'line-height: 0;',
                ],
                '.Evacms_Basket .Evacms_Basket__radioBody' => [
                    'flexItem' => [
                        'flex' => '1 1 auto',
                    ],
                    'size' => [
                        'minWidth' => '0',
                    ],
                    'display' => [
                        'value' => 'flex',
                    ],
                    'flex' => [
                        'direction' => 'column',
                        'gap' => '3px',
                    ],
                ],
                '.Evacms_Basket .Evacms_Basket__radioTitle' => [
                    'font' => [
                        'size' => '14px',
                        'weight' => '600',
                        'lineHeight' => '1.35',
                        'color' => 'var(--bw-900)',
                    ],
                ],
                '.Evacms_Basket .Evacms_Basket__radioDesc' => [
                    'font' => [
                        'size' => '13px',
                        'lineHeight' => '1.4',
                        'color' => 'var(--bw-600)',
                    ],
                ],
                '.Evacms_Basket .Evacms_Basket__selectedCard' => [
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
                            'color' => 'var(--pc-200)',
                        ],
                        'right' => [
                            'width' => '1px',
                            'style' => 'solid',
                            'color' => 'var(--pc-200)',
                        ],
                        'bottom' => [
                            'width' => '1px',
                            'style' => 'solid',
                            'color' => 'var(--pc-200)',
                        ],
                        'left' => [
                            'width' => '1px',
                            'style' => 'solid',
                            'color' => 'var(--pc-200)',
                        ],
                    ],
                    'radius' => [
                        'tl' => '12px',
                        'tr' => '12px',
                        'br' => '12px',
                        'bl' => '12px',
                    ],
                    'background' => [
                        'color' => 'var(--const-surface)',
                    ],
                    'display' => [
                        'value' => 'flex',
                    ],
                    'flex' => [
                        'align' => 'flex-start',
                        'gap' => '12px',
                    ],
                ],
                '.Evacms_Basket .Evacms_Basket__selectedIcon' => [
                    'flexItem' => [
                        'flex' => '0 0 auto',
                    ],
                    'size' => [
                        'width' => '36px',
                        'height' => '36px',
                    ],
                    'radius' => [
                        'tl' => '10px',
                        'tr' => '10px',
                        'br' => '10px',
                        'bl' => '10px',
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
                    'display' => [
                        'value' => 'inline-flex',
                    ],
                    'flex' => [
                        'align' => 'center',
                        'justify' => 'center',
                    ],
                    'font' => [
                        'size' => '19px',
                        'color' => 'var(--pc-600)',
                    ],
                ],
                '.Evacms_Basket .Evacms_Basket__selectedBody' => [
                    'flexItem' => [
                        'flex' => '1 1 auto',
                    ],
                    'size' => [
                        'minWidth' => '0',
                    ],
                    'display' => [
                        'value' => 'flex',
                    ],
                    'flex' => [
                        'direction' => 'column',
                        'gap' => '3px',
                    ],
                ],
                '.Evacms_Basket .Evacms_Basket__selectedTitle' => [
                    'font' => [
                        'size' => '14px',
                        'weight' => '600',
                        'color' => 'var(--bw-900)',
                    ],
                ],
                '.Evacms_Basket .Evacms_Basket__selectedDesc' => [
                    'font' => [
                        'size' => '13px',
                        'color' => 'var(--bw-600)',
                    ],
                ],
                '.Evacms_Basket .Evacms_Basket__selectedMeta' => [
                    'font' => [
                        'size' => '12px',
                        'color' => 'var(--bw-500)',
                    ],
                ],
                '.Evacms_Basket .Evacms_Basket__linkBtn' => [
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
                    'background' => [
                        'color' => 'transparent',
                    ],
                    'font' => [
                        'family' => 'inherit',
                        'size' => '13px',
                        'weight' => '500',
                        'color' => 'var(--pc-600)',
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
                    ],
                ],
                '.Evacms_Basket .Evacms_Basket__linkBtn:hover' => [
                    'font' => [
                        'color' => 'var(--pc-800)',
                        'textDecoration' => 'underline',
                    ],
                ],
                '.Evacms_Basket .Evacms_Basket__dangerLink' => [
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
                    'background' => [
                        'color' => 'transparent',
                    ],
                    'font' => [
                        'family' => 'inherit',
                        'size' => '13px',
                        'weight' => '500',
                        'color' => 'var(--acc-600)',
                    ],
                    'ux' => [
                        'cursor' => 'pointer',
                    ],
                ],
                '.Evacms_Basket .Evacms_Basket__dangerLink:hover' => [
                    'font' => [
                        'textDecoration' => 'underline',
                    ],
                ],
                '.Evacms_Basket .Evacms_Basket__iconBtn' => [
                    'flexItem' => [
                        'flex' => '0 0 auto',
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
                            'width' => '1px',
                            'style' => 'solid',
                            'color' => 'transparent',
                        ],
                        'right' => [
                            'width' => '1px',
                            'style' => 'solid',
                            'color' => 'transparent',
                        ],
                        'bottom' => [
                            'width' => '1px',
                            'style' => 'solid',
                            'color' => 'transparent',
                        ],
                        'left' => [
                            'width' => '1px',
                            'style' => 'solid',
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
                        'color' => 'transparent',
                    ],
                    'font' => [
                        'size' => '17px',
                        'color' => 'var(--bw-500)',
                    ],
                    'display' => [
                        'value' => 'inline-flex',
                    ],
                    'flex' => [
                        'align' => 'center',
                        'justify' => 'center',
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
                        [
                            'property' => 'color',
                            'duration' => '160ms',
                            'timing' => 'cubic-bezier(0.22, 1, 0.36, 1)',
                            'delay' => '0s',
                        ],
                    ],
                ],
                '.Evacms_Basket .Evacms_Basket__iconBtn:hover' => [
                    'background' => [
                        'color' => 'var(--bw-100)',
                    ],
                    'font' => [
                        'color' => 'var(--bw-900)',
                    ],
                ],
                '.Evacms_Basket .Evacms_Basket__chooseBtn' => [
                    'size' => [
                        'width' => '100%',
                    ],
                    'flex' => [
                        'gap' => '8px',
                    ],
                ],
                '.Evacms_Basket .Evacms_Basket__segmented' => [
                    'margin' => [
                        'top' => '0px',
                        'right' => '0px',
                        'bottom' => '16px',
                        'left' => '0px',
                    ],
                    'padding' => [
                        'top' => '4px',
                        'right' => '4px',
                        'bottom' => '4px',
                        'left' => '4px',
                    ],
                    'radius' => [
                        'tl' => '10px',
                        'tr' => '10px',
                        'br' => '10px',
                        'bl' => '10px',
                    ],
                    'background' => [
                        'color' => 'var(--const-surface)',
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
                    'display' => [
                        'value' => 'inline-flex',
                    ],
                    'flex' => [
                        'gap' => '4px',
                    ],
                ],
                '.Evacms_Basket .Evacms_Basket__segmentedItem' => [
                    'padding' => [
                        'top' => '8px',
                        'right' => '14px',
                        'bottom' => '8px',
                        'left' => '14px',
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
                        'color' => 'transparent',
                    ],
                    'font' => [
                        'family' => 'inherit',
                        'size' => '13px',
                        'weight' => '500',
                        'color' => 'var(--bw-600)',
                        'whiteSpace' => 'nowrap',
                    ],
                    'ux' => [
                        'cursor' => 'pointer',
                        'userSelect' => 'none',
                    ],
                    'transition' => [
                        [
                            'property' => 'background-color',
                            'duration' => '160ms',
                            'timing' => 'cubic-bezier(0.22, 1, 0.36, 1)',
                            'delay' => '0s',
                        ],
                        [
                            'property' => 'color',
                            'duration' => '160ms',
                            'timing' => 'cubic-bezier(0.22, 1, 0.36, 1)',
                            'delay' => '0s',
                        ],
                    ],
                ],
                '.Evacms_Basket .Evacms_Basket__segmentedItem.is-active' => [
                    'background' => [
                        'color' => 'var(--const-w)',
                    ],
                    'font' => [
                        'color' => 'var(--bw-900)',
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
                '.Evacms_Basket .Evacms_Basket__formGrid' => [
                    'display' => [
                        'value' => 'grid',
                    ],
                    '_rawCss' => 'grid-template-columns: 1fr; gap: 12px;',
                ],
                '.Evacms_Basket .Evacms_Basket__formGrid.is-compact' => [
                    'margin' => [
                        'top' => '12px',
                        'right' => '0px',
                        'bottom' => '0px',
                        'left' => '0px',
                    ],
                    '_rawCss' => 'grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 10px;',
                ],
                '.Evacms_Basket .Evacms_Basket__field' => [
                    'display' => [
                        'value' => 'flex',
                    ],
                    'flex' => [
                        'direction' => 'column',
                        'gap' => '5px',
                    ],
                    'size' => [
                        'minWidth' => '0',
                    ],
                ],
                '.Evacms_Basket .Evacms_Basket__label' => [
                    'font' => [
                        'size' => '12px',
                        'weight' => '500',
                        'color' => 'var(--bw-600)',
                    ],
                ],
                '.Evacms_Basket .Evacms_Basket__req' => [
                    'font' => [
                        'color' => 'var(--acc-600)',
                    ],
                ],
                '.Evacms_Basket .Evacms_Basket__input' => [
                    'size' => [
                        'width' => '100%',
                        'height' => '40px',
                    ],
                    'padding' => [
                        'top' => '0px',
                        'right' => '12px',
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
                        'tl' => '10px',
                        'tr' => '10px',
                        'br' => '10px',
                        'bl' => '10px',
                    ],
                    'background' => [
                        'color' => 'var(--const-w)',
                    ],
                    'font' => [
                        'family' => 'inherit',
                        'size' => '14px',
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
                    '_rawCss' => 'box-sizing: border-box;',
                ],
                '.Evacms_Basket .Evacms_Basket__input:hover' => [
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
                '.Evacms_Basket .Evacms_Basket__input:focus' => [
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
                '.Evacms_Basket .Evacms_Basket__textarea' => [
                    'size' => [
                        'width' => '100%',
                        'minHeight' => '84px',
                    ],
                    'padding' => [
                        'top' => '10px',
                        'right' => '12px',
                        'bottom' => '10px',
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
                        'tl' => '10px',
                        'tr' => '10px',
                        'br' => '10px',
                        'bl' => '10px',
                    ],
                    'background' => [
                        'color' => 'var(--const-w)',
                    ],
                    'font' => [
                        'family' => 'inherit',
                        'size' => '14px',
                        'lineHeight' => '1.45',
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
                    '_rawCss' => 'box-sizing: border-box; resize: vertical;',
                ],
                '.Evacms_Basket .Evacms_Basket__textarea:focus' => [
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
                '.Evacms_Basket .Evacms_Basket__select' => [
                    'size' => [
                        'width' => '100%',
                        'height' => '40px',
                    ],
                    'padding' => [
                        'top' => '0px',
                        'right' => '12px',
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
                        'tl' => '10px',
                        'tr' => '10px',
                        'br' => '10px',
                        'bl' => '10px',
                    ],
                    'background' => [
                        'color' => 'var(--const-w)',
                    ],
                    'font' => [
                        'family' => 'inherit',
                        'size' => '14px',
                        'color' => 'var(--bw-900)',
                    ],
                    'outline' => [
                        'width' => '0px',
                        'style' => 'none',
                        'color' => 'transparent',
                    ],
                    '_rawCss' => 'box-sizing: border-box;',
                ],
                '.Evacms_Basket .Evacms_Basket__subSection' => [
                    'margin' => [
                        'top' => '18px',
                        'right' => '0px',
                        'bottom' => '0px',
                        'left' => '0px',
                    ],
                    'padding' => [
                        'top' => '16px',
                        'right' => '0px',
                        'bottom' => '0px',
                        'left' => '0px',
                    ],
                    'border' => [
                        'top' => [
                            'width' => '1px',
                            'style' => 'solid',
                            'color' => 'var(--bw-100)',
                        ],
                    ],
                ],
                '.Evacms_Basket .Evacms_Basket__subTitle' => [
                    'margin' => [
                        'top' => '0px',
                        'right' => '0px',
                        'bottom' => '12px',
                        'left' => '0px',
                    ],
                    'font' => [
                        'size' => '15px',
                        'weight' => '600',
                        'color' => 'var(--bw-900)',
                    ],
                ],
                '.Evacms_Basket .Evacms_Basket__checkboxRow' => [
                    'margin' => [
                        'top' => '14px',
                        'right' => '0px',
                        'bottom' => '0px',
                        'left' => '0px',
                    ],
                ],
                '.Evacms_Basket .Evacms_Basket__checkboxLabel' => [
                    'display' => [
                        'value' => 'flex',
                    ],
                    'flex' => [
                        'align' => 'flex-start',
                        'gap' => '10px',
                    ],
                    'font' => [
                        'size' => '13px',
                        'lineHeight' => '1.45',
                        'color' => 'var(--bw-700)',
                    ],
                    'ux' => [
                        'cursor' => 'pointer',
                    ],
                    '_rawCss' => 'position: relative;',
                ],
                '.Evacms_Basket .Evacms_Basket__checkboxLabel > input + span' => [
                    'flexItem' => [
                        'flex' => '0 0 16px',
                    ],
                    'margin' => [
                        'top' => '2px',
                        'right' => '0px',
                        'bottom' => '0px',
                        'left' => '0px',
                    ],
                ],
                '.Evacms_Basket .Evacms_Basket__inlineAction' => [
                    'margin' => [
                        'top' => '12px',
                        'right' => '0px',
                        'bottom' => '0px',
                        'left' => '0px',
                    ],
                ],
                '.Evacms_Basket .Evacms_Basket__dadataRow' => [
                    'display' => [
                        'value' => 'flex',
                    ],
                    'flex' => [
                        'direction' => 'column',
                        'gap' => '10px',
                    ],
                ],
                '.Evacms_Basket .Evacms_Basket__dadataInputWrap' => [
                    'position' => [
                        'position' => 'relative',
                    ],
                    'flexItem' => [
                        'flex' => '1 1 auto',
                    ],
                ],
                '.Evacms_Basket .Evacms_Basket__dadataDropdown' => [
                    'position' => [
                        'position' => 'absolute',
                        'top' => 'calc(100% + 4px)',
                        'left' => '0px',
                        'right' => '0px',
                        'zIndex' => '40',
                    ],
                    'size' => [
                        'maxHeight' => '240px',
                    ],
                    'overflow' => [
                        'y' => 'auto',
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
                    'background' => [
                        'color' => 'var(--const-w)',
                    ],
                    'shadow' => [
                        [
                            'inset' => false,
                            'x' => '0px',
                            'y' => '20px',
                            'blur' => '48px',
                            'spread' => '-12px',
                            'color' => 'color-mix(in srgb, var(--const-b), transparent 72%)',
                        ],
                    ],
                ],
                '.Evacms_Basket .Evacms_Basket__dadataItem' => [
                    'padding' => [
                        'top' => '10px',
                        'right' => '12px',
                        'bottom' => '10px',
                        'left' => '12px',
                    ],
                    'font' => [
                        'size' => '13px',
                        'lineHeight' => '1.35',
                        'color' => 'var(--bw-800)',
                    ],
                    'ux' => [
                        'cursor' => 'pointer',
                    ],
                    'border' => [
                        'bottom' => [
                            'width' => '1px',
                            'style' => 'solid',
                            'color' => 'var(--bw-50)',
                        ],
                    ],
                ],
                '.Evacms_Basket .Evacms_Basket__dadataItem:hover' => [
                    'background' => [
                        'color' => 'var(--bw-50)',
                    ],
                ],
                '.Evacms_Basket .Evacms_Basket__dadataItem.is-selected' => [
                    'background' => [
                        'color' => 'var(--pc-50)',
                    ],
                    'font' => [
                        'color' => 'var(--pc-700)',
                    ],
                ],
                '.Evacms_Basket .Evacms_Basket__dadataHint' => [
                    'padding' => [
                        'top' => '10px',
                        'right' => '12px',
                        'bottom' => '10px',
                        'left' => '12px',
                    ],
                    'font' => [
                        'size' => '13px',
                        'color' => 'var(--bw-500)',
                    ],
                ],
                '.Evacms_Basket .Evacms_Basket__dadataModalBox' => [
                    'size' => [
                        'minHeight' => '260px',
                    ],
                    'display' => [
                        'value' => 'flex',
                    ],
                    'flex' => [
                        'direction' => 'column',
                        'gap' => '6px',
                    ],
                ],
                '.Evacms_Basket .Evacms_Basket__handlersGrid' => [
                    'display' => [
                        'value' => 'grid',
                    ],
                    '_rawCss' => 'grid-template-columns: 1fr; gap: 10px;',
                ],
                '.Evacms_Basket .Evacms_Basket__handlerCard' => [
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
                        'tl' => '12px',
                        'tr' => '12px',
                        'br' => '12px',
                        'bl' => '12px',
                    ],
                    'background' => [
                        'color' => 'var(--const-w)',
                    ],
                    'display' => [
                        'value' => 'flex',
                    ],
                    'flex' => [
                        'align' => 'center',
                        'gap' => '10px',
                    ],
                    'font' => [
                        'family' => 'inherit',
                        'size' => '13px',
                        'weight' => '500',
                        'color' => 'var(--bw-900)',
                        'align' => 'left',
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
                    ],
                ],
                '.Evacms_Basket .Evacms_Basket__handlerCard.is-selected' => [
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
                        'color' => 'var(--pc-50)',
                    ],
                ],
                '.Evacms_Basket .Evacms_Basket__handlerIconWrap' => [
                    'size' => [
                        'width' => '36px',
                        'height' => '36px',
                    ],
                    'radius' => [
                        'tl' => '999px',
                        'tr' => '999px',
                        'br' => '999px',
                        'bl' => '999px',
                    ],
                    'background' => [
                        'color' => 'var(--const-surface)',
                    ],
                    'display' => [
                        'value' => 'inline-flex',
                    ],
                    'flex' => [
                        'align' => 'center',
                        'justify' => 'center',
                    ],
                    'flexItem' => [
                        'flex' => '0 0 auto',
                    ],
                    'font' => [
                        'size' => '18px',
                        'color' => 'var(--pc-600)',
                    ],
                ],
                '.Evacms_Basket .Evacms_Basket__handlerIcon' => [
                    'size' => [
                        'width' => '22px',
                        'height' => '22px',
                    ],
                    '_rawCss' => 'object-fit: contain;',
                ],
                '.Evacms_Basket .Evacms_Basket__handlerName' => [
                    'flexItem' => [
                        'flex' => '1 1 auto',
                    ],
                ],
                '.Evacms_Basket .Evacms_Basket__handlerCheck' => [
                    'font' => [
                        'size' => '18px',
                        'color' => 'var(--pc-600)',
                    ],
                ],
                '.Evacms_Basket .Evacms_Basket__datePills' => [
                    'margin' => [
                        'top' => '0px',
                        'right' => '0px',
                        'bottom' => '14px',
                        'left' => '0px',
                    ],
                    'display' => [
                        'value' => 'flex',
                    ],
                    'flex' => [
                        'gap' => '8px',
                        'wrap' => 'nowrap',
                    ],
                    'overflow' => [
                        'x' => 'auto',
                    ],
                    'padding' => [
                        'top' => '0px',
                        'right' => '0px',
                        'bottom' => '4px',
                        'left' => '0px',
                    ],
                ],
                '.Evacms_Basket .Evacms_Basket__datePill' => [
                    'padding' => [
                        'top' => '8px',
                        'right' => '14px',
                        'bottom' => '8px',
                        'left' => '14px',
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
                    'background' => [
                        'color' => 'var(--const-w)',
                    ],
                    'font' => [
                        'family' => 'inherit',
                        'size' => '13px',
                        'weight' => '500',
                        'color' => 'var(--bw-800)',
                        'whiteSpace' => 'nowrap',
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
                            'property' => 'color',
                            'duration' => '160ms',
                            'timing' => 'cubic-bezier(0.22, 1, 0.36, 1)',
                            'delay' => '0s',
                        ],
                    ],
                ],
                '.Evacms_Basket .Evacms_Basket__datePill.is-selected' => [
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
                        'color' => 'var(--pc-500)',
                    ],
                    'font' => [
                        'color' => 'var(--const-w)',
                    ],
                ],
                '.Evacms_Basket .Evacms_Basket__datePill.is-disabled' => [
                    'font' => [
                        'color' => 'var(--bw-400)',
                    ],
                ],
                '.Evacms_Basket .Evacms_Basket__summary' => [
                    'background' => [
                        'color' => 'var(--const-surface)',
                    ],
                ],
                '.Evacms_Basket .Evacms_Basket__summaryTools' => [
                    'margin' => [
                        'top' => '0px',
                        'right' => '0px',
                        'bottom' => '16px',
                        'left' => '0px',
                    ],
                    'display' => [
                        'value' => 'flex',
                    ],
                    'flex' => [
                        'direction' => 'column',
                        'gap' => '8px',
                    ],
                ],
                '.Evacms_Basket .Evacms_Basket__accordion' => [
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
                        'tl' => '12px',
                        'tr' => '12px',
                        'br' => '12px',
                        'bl' => '12px',
                    ],
                    'background' => [
                        'color' => 'var(--const-w)',
                    ],
                    'overflow' => [
                        'value' => 'hidden',
                    ],
                ],
                '.Evacms_Basket .Evacms_Basket__accordionHead' => [
                    'padding' => [
                        'top' => '11px',
                        'right' => '14px',
                        'bottom' => '11px',
                        'left' => '14px',
                    ],
                    'display' => [
                        'value' => 'flex',
                    ],
                    'flex' => [
                        'align' => 'center',
                        'justify' => 'space-between',
                        'gap' => '8px',
                    ],
                    'font' => [
                        'size' => '13px',
                        'weight' => '600',
                        'color' => 'var(--bw-800)',
                    ],
                    'ux' => [
                        'cursor' => 'pointer',
                        'userSelect' => 'none',
                    ],
                    '_rawCss' => 'list-style: none;',
                ],
                '.Evacms_Basket .Evacms_Basket__accordionTitle' => [
                    'display' => [
                        'value' => 'inline-flex',
                    ],
                    'flex' => [
                        'align' => 'center',
                        'gap' => '8px',
                    ],
                ],
                '.Evacms_Basket .Evacms_Basket__accordionChevron' => [
                    'font' => [
                        'size' => '18px',
                        'color' => 'var(--bw-500)',
                    ],
                ],
                '.Evacms_Basket .Evacms_Basket__accordionBody' => [
                    'padding' => [
                        'top' => '0px',
                        'right' => '14px',
                        'bottom' => '14px',
                        'left' => '14px',
                    ],
                ],
                '.Evacms_Basket .Evacms_Basket__promoRow' => [
                    'display' => [
                        'value' => 'flex',
                    ],
                    'flex' => [
                        'gap' => '8px',
                        'align' => 'stretch',
                    ],
                ],
                '.Evacms_Basket .Evacms_Basket__promoInput' => [
                    'flexItem' => [
                        'flex' => '1 1 auto',
                    ],
                    'size' => [
                        'minWidth' => '0',
                    ],
                ],
                '.Evacms_Basket .Evacms_Basket__promoBtn' => [
                    'flexItem' => [
                        'flex' => '0 0 auto',
                    ],
                    'padding' => [
                        'top' => '0px',
                        'right' => '14px',
                        'bottom' => '0px',
                        'left' => '14px',
                    ],
                ],
                '.Evacms_Basket .Evacms_Basket__hint' => [
                    'margin' => [
                        'top' => '6px',
                        'right' => '0px',
                        'bottom' => '0px',
                        'left' => '0px',
                    ],
                    'font' => [
                        'size' => '12px',
                        'color' => 'var(--bw-500)',
                    ],
                ],
                '.Evacms_Basket .Evacms_Basket__summaryTitle' => [
                    'margin' => [
                        'top' => '0px',
                        'right' => '0px',
                        'bottom' => '12px',
                        'left' => '0px',
                    ],
                    'font' => [
                        'size' => '16px',
                        'weight' => '600',
                        'color' => 'var(--bw-900)',
                    ],
                ],
                '.Evacms_Basket .Evacms_Basket__summaryRows' => [
                    'display' => [
                        'value' => 'flex',
                    ],
                    'flex' => [
                        'direction' => 'column',
                        'gap' => '8px',
                    ],
                ],
                '.Evacms_Basket .Evacms_Basket__summaryRow' => [
                    'display' => [
                        'value' => 'flex',
                    ],
                    'flex' => [
                        'align' => 'baseline',
                        'justify' => 'space-between',
                        'gap' => '12px',
                    ],
                    'font' => [
                        'size' => '14px',
                        'lineHeight' => '1.4',
                        'color' => 'var(--bw-700)',
                    ],
                ],
                '.Evacms_Basket .Evacms_Basket__summaryRow.is-discount .Evacms_Basket__summaryVal' => [
                    'font' => [
                        'weight' => '600',
                        'color' => 'var(--ter-600)',
                    ],
                ],
                '.Evacms_Basket .Evacms_Basket__summaryVal' => [
                    'font' => [
                        'weight' => '500',
                        'color' => 'var(--bw-900)',
                        'whiteSpace' => 'nowrap',
                    ],
                    '_rawCss' => 'font-variant-numeric: tabular-nums;',
                ],
                '.Evacms_Basket .Evacms_Basket__inlineClear' => [
                    'margin' => [
                        'top' => '0px',
                        'right' => '0px',
                        'bottom' => '0px',
                        'left' => '6px',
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
                    'background' => [
                        'color' => 'transparent',
                    ],
                    'font' => [
                        'family' => 'inherit',
                        'size' => '12px',
                        'color' => 'var(--bw-500)',
                        'textDecoration' => 'underline',
                    ],
                    'ux' => [
                        'cursor' => 'pointer',
                    ],
                ],
                '.Evacms_Basket .Evacms_Basket__summaryTotal' => [
                    'margin' => [
                        'top' => '16px',
                        'right' => '0px',
                        'bottom' => '0px',
                        'left' => '0px',
                    ],
                    'padding' => [
                        'top' => '16px',
                        'right' => '0px',
                        'bottom' => '0px',
                        'left' => '0px',
                    ],
                    'border' => [
                        'top' => [
                            'width' => '1px',
                            'style' => 'solid',
                            'color' => 'var(--bw-200)',
                        ],
                    ],
                ],
                '.Evacms_Basket .Evacms_Basket__summaryTotal.is-top' => [
                    'margin' => [
                        'top' => '0px',
                        'right' => '0px',
                        'bottom' => '16px',
                        'left' => '0px',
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
                    ],
                ],
                '.Evacms_Basket .Evacms_Basket__summaryTotalRow' => [
                    'display' => [
                        'value' => 'flex',
                    ],
                    'flex' => [
                        'align' => 'baseline',
                        'justify' => 'space-between',
                        'gap' => '12px',
                    ],
                ],
                '.Evacms_Basket .Evacms_Basket__summaryTotalLabel' => [
                    'font' => [
                        'size' => '15px',
                        'weight' => '600',
                        'color' => 'var(--bw-900)',
                    ],
                ],
                '.Evacms_Basket .Evacms_Basket__summaryTotalVal' => [
                    'font' => [
                        'size' => '24px',
                        'weight' => '700',
                        'color' => 'var(--bw-900)',
                        'whiteSpace' => 'nowrap',
                    ],
                    '_rawCss' => 'font-variant-numeric: tabular-nums;',
                ],
                '.Evacms_Basket .Evacms_Basket__summarySaving' => [
                    'margin' => [
                        'top' => '4px',
                        'right' => '0px',
                        'bottom' => '0px',
                        'left' => '0px',
                    ],
                    'font' => [
                        'size' => '13px',
                        'weight' => '500',
                        'color' => 'var(--ter-600)',
                        'align' => 'right',
                    ],
                ],
                '.Evacms_Basket .Evacms_Basket__summaryAction' => [
                    'margin' => [
                        'top' => '16px',
                        'right' => '0px',
                        'bottom' => '0px',
                        'left' => '0px',
                    ],
                ],
                '.Evacms_Basket .Evacms_Basket__submitBtn' => [
                    'size' => [
                        'width' => '100%',
                        'minHeight' => '46px',
                    ],
                    'flex' => [
                        'gap' => '8px',
                    ],
                    'font' => [
                        'size' => '15px',
                        'weight' => '600',
                        'textDecoration' => 'none',
                    ],
                    '_rawCss' => 'box-sizing: border-box;',
                ],
                '.Evacms_Basket .Evacms_Basket__submitBtn.is-disabled' => [
                    'ux' => [
                        'cursor' => 'not-allowed',
                    ],
                    '_rawCss' => 'opacity: 0.5;',
                ],
                '.Evacms_Basket .Evacms_Basket__policy' => [
                    'margin' => [
                        'top' => '14px',
                        'right' => '0px',
                        'bottom' => '0px',
                        'left' => '0px',
                    ],
                ],
                '.Evacms_Basket .Evacms_Basket__policyText' => [
                    'font' => [
                        'size' => '12px',
                        'lineHeight' => '1.45',
                        'color' => 'var(--bw-600)',
                    ],
                ],
                '.Evacms_Basket .Evacms_Basket__support' => [
                    'margin' => [
                        'top' => '16px',
                        'right' => '0px',
                        'bottom' => '0px',
                        'left' => '0px',
                    ],
                    'padding' => [
                        'top' => '14px',
                        'right' => '0px',
                        'bottom' => '0px',
                        'left' => '0px',
                    ],
                    'border' => [
                        'top' => [
                            'width' => '1px',
                            'style' => 'solid',
                            'color' => 'var(--bw-200)',
                        ],
                    ],
                ],
                '.Evacms_Basket .Evacms_Basket__supportText' => [
                    'font' => [
                        'size' => '12px',
                        'color' => 'var(--bw-500)',
                    ],
                ],
                '.Evacms_Basket .Evacms_Basket__supportPhone' => [
                    'display' => [
                        'value' => 'inline-block',
                    ],
                    'margin' => [
                        'top' => '4px',
                        'right' => '0px',
                        'bottom' => '0px',
                        'left' => '0px',
                    ],
                    'font' => [
                        'size' => '18px',
                        'weight' => '600',
                        'color' => 'var(--bw-900)',
                        'textDecoration' => 'none',
                    ],
                ],
                '.Evacms_Basket .Evacms_Basket__alert' => [
                    'margin' => [
                        'top' => '12px',
                        'right' => '0px',
                        'bottom' => '0px',
                        'left' => '0px',
                    ],
                    'padding' => [
                        'top' => '12px',
                        'right' => '14px',
                        'bottom' => '12px',
                        'left' => '14px',
                    ],
                    'radius' => [
                        'tl' => '10px',
                        'tr' => '10px',
                        'br' => '10px',
                        'bl' => '10px',
                    ],
                    'display' => [
                        'value' => 'flex',
                    ],
                    'flex' => [
                        'align' => 'center',
                        'gap' => '8px',
                    ],
                    'font' => [
                        'size' => '13px',
                        'lineHeight' => '1.4',
                        'weight' => '500',
                    ],
                ],
                '.Evacms_Basket .Evacms_Basket__alert.is-warning' => [
                    'background' => [
                        'color' => 'var(--acc-50)',
                    ],
                    'border' => [
                        'top' => [
                            'width' => '1px',
                            'style' => 'solid',
                            'color' => 'var(--acc-200)',
                        ],
                        'right' => [
                            'width' => '1px',
                            'style' => 'solid',
                            'color' => 'var(--acc-200)',
                        ],
                        'bottom' => [
                            'width' => '1px',
                            'style' => 'solid',
                            'color' => 'var(--acc-200)',
                        ],
                        'left' => [
                            'width' => '1px',
                            'style' => 'solid',
                            'color' => 'var(--acc-200)',
                        ],
                    ],
                    'font' => [
                        'color' => 'var(--acc-800)',
                    ],
                ],
                '.Evacms_Basket .Evacms_Basket__alert.is-success' => [
                    'background' => [
                        'color' => 'var(--ter-50)',
                    ],
                    'border' => [
                        'top' => [
                            'width' => '1px',
                            'style' => 'solid',
                            'color' => 'var(--ter-200)',
                        ],
                        'right' => [
                            'width' => '1px',
                            'style' => 'solid',
                            'color' => 'var(--ter-200)',
                        ],
                        'bottom' => [
                            'width' => '1px',
                            'style' => 'solid',
                            'color' => 'var(--ter-200)',
                        ],
                        'left' => [
                            'width' => '1px',
                            'style' => 'solid',
                            'color' => 'var(--ter-200)',
                        ],
                    ],
                    'font' => [
                        'color' => 'var(--ter-700)',
                    ],
                ],
                '.Evacms_Basket .Evacms_Basket__alert.is-error' => [
                    'background' => [
                        'color' => 'var(--acc-50)',
                    ],
                    'border' => [
                        'top' => [
                            'width' => '1px',
                            'style' => 'solid',
                            'color' => 'var(--acc-300)',
                        ],
                        'right' => [
                            'width' => '1px',
                            'style' => 'solid',
                            'color' => 'var(--acc-300)',
                        ],
                        'bottom' => [
                            'width' => '1px',
                            'style' => 'solid',
                            'color' => 'var(--acc-300)',
                        ],
                        'left' => [
                            'width' => '1px',
                            'style' => 'solid',
                            'color' => 'var(--acc-300)',
                        ],
                    ],
                    'font' => [
                        'color' => 'var(--acc-800)',
                    ],
                ],
                '.Evacms_Basket .Evacms_Basket__fieldError' => [
                    'margin' => [
                        'top' => '6px',
                        'right' => '0px',
                        'bottom' => '0px',
                        'left' => '0px',
                    ],
                    'font' => [
                        'size' => '12px',
                        'color' => 'var(--acc-600)',
                    ],
                ],
                '.Evacms_Basket .Evacms_Basket__formErrors' => [
                    'margin' => [
                        'top' => '10px',
                        'right' => '0px',
                        'bottom' => '0px',
                        'left' => '0px',
                    ],
                    'font' => [
                        'size' => '13px',
                        'lineHeight' => '1.4',
                        'color' => 'var(--acc-700)',
                    ],
                ],
                '.Evacms_Basket .Evacms_Basket__emptyNote' => [
                    'font' => [
                        'size' => '14px',
                        'color' => 'var(--bw-500)',
                    ],
                ],
                '.Evacms_Basket .Evacms_Basket__emptyCard' => [
                    'padding' => [
                        'top' => '48px',
                        'right' => '24px',
                        'bottom' => '48px',
                        'left' => '24px',
                    ],
                    'display' => [
                        'value' => 'flex',
                    ],
                    'flex' => [
                        'direction' => 'column',
                        'align' => 'center',
                        'gap' => '12px',
                    ],
                    'font' => [
                        'align' => 'center',
                    ],
                ],
                '.Evacms_Basket .Evacms_Basket__emptyIcon' => [
                    'size' => [
                        'width' => '64px',
                        'height' => '64px',
                    ],
                    'radius' => [
                        'tl' => '999px',
                        'tr' => '999px',
                        'br' => '999px',
                        'bl' => '999px',
                    ],
                    'background' => [
                        'color' => 'var(--const-surface)',
                    ],
                    'display' => [
                        'value' => 'inline-flex',
                    ],
                    'flex' => [
                        'align' => 'center',
                        'justify' => 'center',
                    ],
                    'font' => [
                        'size' => '32px',
                        'color' => 'var(--bw-400)',
                    ],
                ],
                '.Evacms_Basket .Evacms_Basket__emptyTitle' => [
                    'margin' => [
                        'top' => '0px',
                        'right' => '0px',
                        'bottom' => '0px',
                        'left' => '0px',
                    ],
                    'font' => [
                        'size' => '22px',
                        'weight' => '600',
                        'color' => 'var(--bw-900)',
                    ],
                ],
                '.Evacms_Basket .Evacms_Basket__emptyText' => [
                    'margin' => [
                        'top' => '0px',
                        'right' => '0px',
                        'bottom' => '0px',
                        'left' => '0px',
                    ],
                    'size' => [
                        'maxWidth' => '380px',
                    ],
                    'font' => [
                        'size' => '14px',
                        'lineHeight' => '1.5',
                        'color' => 'var(--bw-500)',
                    ],
                ],
                '.Evacms_Basket .Evacms_Basket__emptyBtn' => [
                    'margin' => [
                        'top' => '8px',
                        'right' => '0px',
                        'bottom' => '0px',
                        'left' => '0px',
                    ],
                    'padding' => [
                        'top' => '0px',
                        'right' => '24px',
                        'bottom' => '0px',
                        'left' => '24px',
                    ],
                    'font' => [
                        'textDecoration' => 'none',
                    ],
                ],
                '.Evacms_Basket .Evacms_Basket__successHero' => [
                    'display' => [
                        'value' => 'flex',
                    ],
                    'flex' => [
                        'align' => 'center',
                        'gap' => '14px',
                    ],
                    'margin' => [
                        'top' => '0px',
                        'right' => '0px',
                        'bottom' => '16px',
                        'left' => '0px',
                    ],
                ],
                '.Evacms_Basket .Evacms_Basket__successIcon' => [
                    'font' => [
                        'size' => '42px',
                        'color' => 'var(--ter-500)',
                        'lineHeight' => '1',
                    ],
                ],
                '.Evacms_Basket .Evacms_Basket__successTitle' => [
                    'margin' => [
                        'top' => '0px',
                        'right' => '0px',
                        'bottom' => '0px',
                        'left' => '0px',
                    ],
                    'font' => [
                        'size' => '22px',
                        'weight' => '700',
                        'color' => 'var(--bw-900)',
                    ],
                ],
                '.Evacms_Basket .Evacms_Basket__statusBadge' => [
                    'margin' => [
                        'top' => '6px',
                        'right' => '0px',
                        'bottom' => '0px',
                        'left' => '0px',
                    ],
                    'padding' => [
                        'top' => '4px',
                        'right' => '10px',
                        'bottom' => '4px',
                        'left' => '10px',
                    ],
                    'radius' => [
                        'tl' => '999px',
                        'tr' => '999px',
                        'br' => '999px',
                        'bl' => '999px',
                    ],
                    'background' => [
                        'color' => 'var(--const-surface)',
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
                    'display' => [
                        'value' => 'inline-flex',
                    ],
                    'flex' => [
                        'align' => 'center',
                        'gap' => '6px',
                    ],
                    'font' => [
                        'size' => '12px',
                        'weight' => '500',
                        'color' => 'var(--bw-700)',
                    ],
                ],
                '.Evacms_Basket .Evacms_Basket__statusDot' => [
                    'size' => [
                        'width' => '8px',
                        'height' => '8px',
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
                    'display' => [
                        'value' => 'inline-block',
                    ],
                ],
                '.Evacms_Basket .Evacms_Basket__successNote' => [
                    'margin' => [
                        'top' => '0px',
                        'right' => '0px',
                        'bottom' => '14px',
                        'left' => '0px',
                    ],
                    'padding' => [
                        'top' => '12px',
                        'right' => '14px',
                        'bottom' => '12px',
                        'left' => '14px',
                    ],
                    'radius' => [
                        'tl' => '10px',
                        'tr' => '10px',
                        'br' => '10px',
                        'bl' => '10px',
                    ],
                    'background' => [
                        'color' => 'var(--ter-50)',
                    ],
                    'border' => [
                        'top' => [
                            'width' => '1px',
                            'style' => 'solid',
                            'color' => 'var(--ter-200)',
                        ],
                        'right' => [
                            'width' => '1px',
                            'style' => 'solid',
                            'color' => 'var(--ter-200)',
                        ],
                        'bottom' => [
                            'width' => '1px',
                            'style' => 'solid',
                            'color' => 'var(--ter-200)',
                        ],
                        'left' => [
                            'width' => '1px',
                            'style' => 'solid',
                            'color' => 'var(--ter-200)',
                        ],
                    ],
                    'display' => [
                        'value' => 'flex',
                    ],
                    'flex' => [
                        'align' => 'center',
                        'gap' => '8px',
                    ],
                    'font' => [
                        'size' => '14px',
                        'weight' => '500',
                        'color' => 'var(--ter-700)',
                    ],
                ],
                '.Evacms_Basket .Evacms_Basket__successText' => [
                    'font' => [
                        'size' => '14px',
                        'lineHeight' => '1.55',
                        'color' => 'var(--bw-700)',
                    ],
                ],
                '.Evacms_Basket .Evacms_Basket__successActions' => [
                    'margin' => [
                        'top' => '18px',
                        'right' => '0px',
                        'bottom' => '0px',
                        'left' => '0px',
                    ],
                ],
                '.Evacms_Basket .Evacms_Basket__modal' => [
                    'position' => [
                        'position' => 'fixed',
                        'top' => '0px',
                        'right' => '0px',
                        'bottom' => '0px',
                        'left' => '0px',
                        'zIndex' => '10000',
                    ],
                    'display' => [
                        'value' => 'flex',
                    ],
                    'flex' => [
                        'align' => 'center',
                        'justify' => 'center',
                    ],
                    'padding' => [
                        'top' => '16px',
                        'right' => '16px',
                        'bottom' => '16px',
                        'left' => '16px',
                    ],
                ],
                '.Evacms_Basket .Evacms_Basket__modalBackdrop' => [
                    'position' => [
                        'position' => 'absolute',
                        'top' => '0px',
                        'right' => '0px',
                        'bottom' => '0px',
                        'left' => '0px',
                    ],
                    'background' => [
                        'color' => 'color-mix(in srgb, var(--const-b), transparent 55%)',
                    ],
                    '_rawCss' => 'backdrop-filter: blur(2px);',
                ],
                '.Evacms_Basket .Evacms_Basket__modalDialog' => [
                    'position' => [
                        'position' => 'relative',
                        'zIndex' => '2',
                    ],
                    'size' => [
                        'width' => '100%',
                        'maxWidth' => '480px',
                        'maxHeight' => '90vh',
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
                        'color' => 'var(--const-w)',
                    ],
                    'shadow' => [
                        [
                            'inset' => false,
                            'x' => '0px',
                            'y' => '20px',
                            'blur' => '48px',
                            'spread' => '-12px',
                            'color' => 'color-mix(in srgb, var(--const-b), transparent 72%)',
                        ],
                    ],
                    'display' => [
                        'value' => 'flex',
                    ],
                    'flex' => [
                        'direction' => 'column',
                    ],
                    'overflow' => [
                        'value' => 'hidden',
                    ],
                ],
                '.Evacms_Basket .Evacms_Basket__modalDialog.is-wide' => [
                    'size' => [
                        'maxWidth' => '640px',
                    ],
                ],
                '.Evacms_Basket .Evacms_Basket__modalHeader' => [
                    'padding' => [
                        'top' => '16px',
                        'right' => '20px',
                        'bottom' => '16px',
                        'left' => '20px',
                    ],
                    'border' => [
                        'bottom' => [
                            'width' => '1px',
                            'style' => 'solid',
                            'color' => 'var(--bw-100)',
                        ],
                    ],
                    'background' => [
                        'color' => 'var(--const-surface)',
                    ],
                    'display' => [
                        'value' => 'flex',
                    ],
                    'flex' => [
                        'align' => 'center',
                        'justify' => 'space-between',
                        'gap' => '12px',
                    ],
                ],
                '.Evacms_Basket .Evacms_Basket__modalTitle' => [
                    'margin' => [
                        'top' => '0px',
                        'right' => '0px',
                        'bottom' => '0px',
                        'left' => '0px',
                    ],
                    'font' => [
                        'size' => '16px',
                        'weight' => '600',
                        'color' => 'var(--bw-900)',
                    ],
                ],
                '.Evacms_Basket .Evacms_Basket__modalClose' => [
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
                        'color' => 'transparent',
                    ],
                    'font' => [
                        'size' => '20px',
                        'color' => 'var(--bw-500)',
                    ],
                    'display' => [
                        'value' => 'inline-flex',
                    ],
                    'flex' => [
                        'align' => 'center',
                        'justify' => 'center',
                    ],
                    'ux' => [
                        'cursor' => 'pointer',
                    ],
                ],
                '.Evacms_Basket .Evacms_Basket__modalClose:hover' => [
                    'background' => [
                        'color' => 'var(--bw-200)',
                    ],
                    'font' => [
                        'color' => 'var(--bw-900)',
                    ],
                ],
                '.Evacms_Basket .Evacms_Basket__modalSearch' => [
                    'padding' => [
                        'top' => '12px',
                        'right' => '20px',
                        'bottom' => '0px',
                        'left' => '20px',
                    ],
                ],
                '.Evacms_Basket .Evacms_Basket__modalBody' => [
                    'padding' => [
                        'top' => '16px',
                        'right' => '20px',
                        'bottom' => '16px',
                        'left' => '20px',
                    ],
                    'overflow' => [
                        'y' => 'auto',
                    ],
                    'flexItem' => [
                        'flex' => '1 1 auto',
                    ],
                ],
                '.Evacms_Basket .Evacms_Basket__modalFooter' => [
                    'padding' => [
                        'top' => '14px',
                        'right' => '20px',
                        'bottom' => '14px',
                        'left' => '20px',
                    ],
                    'border' => [
                        'top' => [
                            'width' => '1px',
                            'style' => 'solid',
                            'color' => 'var(--bw-100)',
                        ],
                    ],
                    'display' => [
                        'value' => 'flex',
                    ],
                    'flex' => [
                        'align' => 'center',
                        'justify' => 'space-between',
                        'gap' => '12px',
                    ],
                ],
                '.Evacms_Basket .Evacms_Basket__modalFooterStack' => [
                    'flex' => [
                        'direction' => 'column',
                        'align' => 'stretch',
                        'gap' => '8px',
                    ],
                ],
                '.Evacms_Basket .Evacms_Basket__modalFooterRight' => [
                    'margin' => [
                        'top' => '0px',
                        'right' => '0px',
                        'bottom' => '0px',
                        'left' => 'auto',
                    ],
                    'display' => [
                        'value' => 'flex',
                    ],
                    'flex' => [
                        'align' => 'center',
                        'gap' => '14px',
                    ],
                ],
                '.Evacms_Basket .Evacms_Basket__modalBtn' => [
                    'size' => [
                        'width' => '100%',
                    ],
                ],
                '.Evacms_Basket .Evacms_Basket__modalSubmit' => [
                    'size' => [
                        'width' => '100%',
                    ],
                ],
                '.Evacms_Basket .Evacms_Basket__pickupList' => [
                    'display' => [
                        'value' => 'flex',
                    ],
                    'flex' => [
                        'direction' => 'column',
                        'gap' => '8px',
                    ],
                ],
                '.Evacms_Basket .Evacms_Basket__payMethodBtn' => [
                    'size' => [
                        'width' => '100%',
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
                        'tl' => '12px',
                        'tr' => '12px',
                        'br' => '12px',
                        'bl' => '12px',
                    ],
                    'background' => [
                        'color' => 'var(--const-w)',
                    ],
                    'display' => [
                        'value' => 'flex',
                    ],
                    'flex' => [
                        'align' => 'center',
                        'gap' => '12px',
                    ],
                    'font' => [
                        'family' => 'inherit',
                        'align' => 'left',
                        'color' => 'var(--bw-900)',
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
                    ],
                ],
                '.Evacms_Basket .Evacms_Basket__payMethodBtn:hover' => [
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
                        'color' => 'var(--pc-50)',
                    ],
                ],
            ],
        ],
        'bp2' => [
            'cmp_evacms_basket' => [
                '.Evacms_Basket .Evacms_Basket__card' => [
                    'padding' => [
                        'top' => '24px',
                        'right' => '24px',
                        'bottom' => '24px',
                        'left' => '24px',
                    ],
                ],
                '.Evacms_Basket .Evacms_Basket__item' => [
                    'flex' => [
                        'wrap' => 'nowrap',
                        'gap' => '16px',
                    ],
                ],
                '.Evacms_Basket .Evacms_Basket__itemPricing' => [
                    'margin' => [
                        'top' => '0px',
                        'right' => '0px',
                        'bottom' => '0px',
                        'left' => '0px',
                    ],
                ],
                '.Evacms_Basket .Evacms_Basket__radioGrid' => [
                    '_rawCss' => 'grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 12px;',
                ],
                '.Evacms_Basket .Evacms_Basket__handlersGrid' => [
                    '_rawCss' => 'grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 12px;',
                ],
                '.Evacms_Basket .Evacms_Basket__formGrid' => [
                    '_rawCss' => 'grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 12px;',
                ],
                '.Evacms_Basket .Evacms_Basket__formGrid.is-compact' => [
                    '_rawCss' => 'grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 10px;',
                ],
                '.Evacms_Basket .Evacms_Basket__field.is-full' => [
                    '_rawCss' => 'grid-column: 1 / -1;',
                ],
                '.Evacms_Basket .Evacms_Basket__dadataRow' => [
                    'flex' => [
                        'direction' => 'row',
                        'align' => 'stretch',
                    ],
                ],
                '.Evacms_Basket .Evacms_Basket__layout' => [
                    'flex' => [
                        'direction' => 'row',
                        'align' => 'stretch',
                        'gap' => '20px',
                    ],
                ],
                '.Evacms_Basket .Evacms_Basket__sidebar' => [
                    'size' => [
                        'width' => '300px',
                    ],
                ],
                '.Evacms_Basket .Evacms_Basket__sticky' => [
                    'position' => [
                        'position' => 'sticky',
                        'top' => '84px',
                    ],
                ],
            ],
        ],
        'bp3' => [
            'cmp_evacms_basket' => [
                '.Evacms_Basket .Evacms_Basket__layout' => [
                    'flex' => [
                        'gap' => '28px',
                    ],
                ],
                '.Evacms_Basket .Evacms_Basket__sidebar' => [
                    'size' => [
                        'width' => '360px',
                    ],
                ],
            ],
        ],
    ],
];
