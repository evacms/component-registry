<?php
if (!defined("EVA_READY_TO_FIRE")) die();

return [
    'name' => 'Orderdetail',
    '_stylesVersion' => 2,
    'breakpoints' => [
        'enabled' => ['bp1', 'bp2', 'bp3'],
    ],
    'components' => [
        [
            'id' => 'cmp_evacms_orderdetail',
            'name' => 'evacms-orderdetail',
            'html' => '<div class="Evacms_Orderdetail">
  <div class="Evacms_Orderdetail__header">
    <a href="#" class="Evacms_Orderdetail__backLink clear"><span class="mdi mdi-arrow-left"></span><span>К списку заказов</span></a>
    <div class="Evacms_Orderdetail__titleRow">
      <h1 class="Evacms_Orderdetail__title">Заказ №1042</h1>
      <div class="Evacms_Orderdetail__badges">
        <span class="Evacms_Orderdetail__statusBadge"><span class="Evacms_Orderdetail__statusDot"></span><span>Принят</span></span>
      </div>
    </div>
    <div class="Evacms_Orderdetail__date">Оформлен 15.12.2026 00:30</div>
  </div>
  <div class="Evacms_Orderdetail__layout">
    <div class="Evacms_Orderdetail__main">
      <section class="Evacms_Orderdetail__card">
        <div class="Evacms_Orderdetail__cardHeader">
          <h2 class="Evacms_Orderdetail__cardTitle">Состав заказа</h2>
          <span class="Evacms_Orderdetail__countBadge">2 товара</span>
        </div>
        <div class="Evacms_Orderdetail__itemsList">
          <div class="Evacms_Orderdetail__itemGroup">
            <div class="Evacms_Orderdetail__item">
              <div class="Evacms_Orderdetail__itemMedia"><div class="Evacms_Orderdetail__itemPlaceholder"><span class="mdi mdi-package-variant-closed"></span></div></div>
              <div class="Evacms_Orderdetail__itemInfo">
                <a href="#" class="Evacms_Orderdetail__itemName clear">Демо-товар каталога EVA CMS</a>
                <div class="Evacms_Orderdetail__itemMeta">2 500 ₽ × 2 шт</div>
              </div>
              <div class="Evacms_Orderdetail__itemQty">2 шт</div>
              <div class="Evacms_Orderdetail__itemPricing"><div class="Evacms_Orderdetail__itemPrice">5 000 ₽</div></div>
            </div>
          </div>
        </div>
      </section>
      <div class="Evacms_Orderdetail__infoGrid">
        <section class="Evacms_Orderdetail__card">
          <div class="Evacms_Orderdetail__cardHeader"><h3 class="Evacms_Orderdetail__cardTitle">Покупатель</h3></div>
          <div class="Evacms_Orderdetail__kvList">
            <div class="Evacms_Orderdetail__kvStrong">Иванов Иван Иванович</div>
            <div class="Evacms_Orderdetail__kvLine">ivan@example.com</div>
            <div class="Evacms_Orderdetail__kvLine">+7 (999) 000-00-00</div>
          </div>
        </section>
        <section class="Evacms_Orderdetail__card">
          <div class="Evacms_Orderdetail__cardHeader"><h3 class="Evacms_Orderdetail__cardTitle">Доставка</h3></div>
          <div class="Evacms_Orderdetail__kvList">
            <div class="Evacms_Orderdetail__kvStrong">Курьерская доставка</div>
            <div class="Evacms_Orderdetail__kvLine">г. Москва, ул. Тверская, д. 1</div>
          </div>
        </section>
      </div>
    </div>
    <aside class="Evacms_Orderdetail__sidebar">
      <div class="Evacms_Orderdetail__sticky">
        <div class="Evacms_Orderdetail__card Evacms_Orderdetail__summaryCard">
          <div class="Evacms_Orderdetail__summary">
            <div class="Evacms_Orderdetail__summaryTitle">Сводка заказа</div>
            <div class="Evacms_Orderdetail__summaryRows">
              <div class="Evacms_Orderdetail__summaryRow"><span class="Evacms_Orderdetail__summaryLabel">2 товара</span><span class="Evacms_Orderdetail__summaryVal">5 000 ₽</span></div>
              <div class="Evacms_Orderdetail__summaryRow"><span class="Evacms_Orderdetail__summaryLabel">Доставка</span><span class="Evacms_Orderdetail__summaryVal">Бесплатно</span></div>
            </div>
            <div class="Evacms_Orderdetail__summaryTotal">
              <div class="Evacms_Orderdetail__summaryTotalRow">
                <span class="Evacms_Orderdetail__summaryTotalLabel">Итого</span>
                <span class="Evacms_Orderdetail__summaryTotalVal">5 000 ₽</span>
              </div>
            </div>
          </div>
          <div class="Evacms_Orderdetail__pay">
            <button type="button" class="btnPrimary Evacms_Orderdetail__payBtn"><span>Оплатить заказ</span></button>
          </div>
        </div>
      </div>
    </aside>
  </div>
</div>',
            'selectors' => [
                '.Evacms_Orderdetail',
                '.Evacms_Orderdetail .Evacms_Orderdetail__header',
                '.Evacms_Orderdetail .Evacms_Orderdetail__backLink',
                '.Evacms_Orderdetail .Evacms_Orderdetail__titleRow',
                '.Evacms_Orderdetail .Evacms_Orderdetail__title',
                '.Evacms_Orderdetail .Evacms_Orderdetail__badges',
                '.Evacms_Orderdetail .Evacms_Orderdetail__statusBadge',
                '.Evacms_Orderdetail .Evacms_Orderdetail__statusDot',
                '.Evacms_Orderdetail .Evacms_Orderdetail__paidBadge',
                '.Evacms_Orderdetail .Evacms_Orderdetail__date',
                '.Evacms_Orderdetail .Evacms_Orderdetail__layout',
                '.Evacms_Orderdetail .Evacms_Orderdetail__main',
                '.Evacms_Orderdetail .Evacms_Orderdetail__sidebar',
                '.Evacms_Orderdetail .Evacms_Orderdetail__sticky',
                '.Evacms_Orderdetail .Evacms_Orderdetail__card',
                '.Evacms_Orderdetail .Evacms_Orderdetail__summaryCard',
                '.Evacms_Orderdetail .Evacms_Orderdetail__cardHeader',
                '.Evacms_Orderdetail .Evacms_Orderdetail__cardTitle',
                '.Evacms_Orderdetail .Evacms_Orderdetail__countBadge',
                '.Evacms_Orderdetail .Evacms_Orderdetail__itemsList',
                '.Evacms_Orderdetail .Evacms_Orderdetail__itemGroup',
                '.Evacms_Orderdetail .Evacms_Orderdetail__item',
                '.Evacms_Orderdetail .Evacms_Orderdetail__itemMedia',
                '.Evacms_Orderdetail .Evacms_Orderdetail__itemThumbLink',
                '.Evacms_Orderdetail .Evacms_Orderdetail__itemThumb',
                '.Evacms_Orderdetail .Evacms_Orderdetail__itemPlaceholder',
                '.Evacms_Orderdetail .Evacms_Orderdetail__itemInfo',
                '.Evacms_Orderdetail .Evacms_Orderdetail__itemName',
                '.Evacms_Orderdetail .Evacms_Orderdetail__itemMeta',
                '.Evacms_Orderdetail .Evacms_Orderdetail__itemQty',
                '.Evacms_Orderdetail .Evacms_Orderdetail__itemPricing',
                '.Evacms_Orderdetail .Evacms_Orderdetail__itemPrice',
                '.Evacms_Orderdetail .Evacms_Orderdetail__itemOldPrice',
                '.Evacms_Orderdetail .Evacms_Orderdetail__infoGrid',
                '.Evacms_Orderdetail .Evacms_Orderdetail__kvList',
                '.Evacms_Orderdetail .Evacms_Orderdetail__kvStrong',
                '.Evacms_Orderdetail .Evacms_Orderdetail__kvLine',
                '.Evacms_Orderdetail .Evacms_Orderdetail__kvDivider',
                '.Evacms_Orderdetail .Evacms_Orderdetail__subBlock',
                '.Evacms_Orderdetail .Evacms_Orderdetail__subTitle',
                '.Evacms_Orderdetail .Evacms_Orderdetail__trackingList',
                '.Evacms_Orderdetail .Evacms_Orderdetail__trackingItem',
                '.Evacms_Orderdetail .Evacms_Orderdetail__trackingBody',
                '.Evacms_Orderdetail .Evacms_Orderdetail__trackingService',
                '.Evacms_Orderdetail .Evacms_Orderdetail__trackingNum',
                '.Evacms_Orderdetail .Evacms_Orderdetail__summaryTitle',
                '.Evacms_Orderdetail .Evacms_Orderdetail__summaryRows',
                '.Evacms_Orderdetail .Evacms_Orderdetail__summaryRow',
                '.Evacms_Orderdetail .Evacms_Orderdetail__summaryVal',
                '.Evacms_Orderdetail .Evacms_Orderdetail__summaryTotal',
                '.Evacms_Orderdetail .Evacms_Orderdetail__summaryTotalRow',
                '.Evacms_Orderdetail .Evacms_Orderdetail__summaryTotalLabel',
                '.Evacms_Orderdetail .Evacms_Orderdetail__summaryTotalVal',
                '.Evacms_Orderdetail .Evacms_Orderdetail__summarySaving',
                '.Evacms_Orderdetail .Evacms_Orderdetail__pay',
                '.Evacms_Orderdetail .Evacms_Orderdetail__payBtn',
                '.Evacms_Orderdetail .Evacms_Orderdetail__alert',
                '.Evacms_Orderdetail .Evacms_Orderdetail__formErrors',
                '.Evacms_Orderdetail .Evacms_Orderdetail__support',
                '.Evacms_Orderdetail .Evacms_Orderdetail__supportText',
                '.Evacms_Orderdetail .Evacms_Orderdetail__supportPhone',
                '.Evacms_Orderdetail .Evacms_Orderdetail__emptyNote',
                '.Evacms_Orderdetail .Evacms_Orderdetail__stateCard',
                '.Evacms_Orderdetail .Evacms_Orderdetail__stateIcon',
                '.Evacms_Orderdetail .Evacms_Orderdetail__stateTitle',
                '.Evacms_Orderdetail .Evacms_Orderdetail__stateText',
                '.Evacms_Orderdetail .Evacms_Orderdetail__modal',
                '.Evacms_Orderdetail .Evacms_Orderdetail__modalBackdrop',
                '.Evacms_Orderdetail .Evacms_Orderdetail__modalDialog',
                '.Evacms_Orderdetail .Evacms_Orderdetail__modalHeader',
                '.Evacms_Orderdetail .Evacms_Orderdetail__modalTitle',
                '.Evacms_Orderdetail .Evacms_Orderdetail__modalClose',
                '.Evacms_Orderdetail .Evacms_Orderdetail__modalBody',
                '.Evacms_Orderdetail .Evacms_Orderdetail__modalFooter',
                '.Evacms_Orderdetail .Evacms_Orderdetail__modalBtn',
                '.Evacms_Orderdetail .Evacms_Orderdetail__payMethodList',
                '.Evacms_Orderdetail .Evacms_Orderdetail__payMethodBtn',
                '.Evacms_Orderdetail .Evacms_Orderdetail__payMethodIcon',
                '.Evacms_Orderdetail .Evacms_Orderdetail__payMethodBody',
                '.Evacms_Orderdetail .Evacms_Orderdetail__payMethodName',
                '.Evacms_Orderdetail .Evacms_Orderdetail__payMethodDesc',
            ],
            'customSelectors' => [
                '.Evacms_Orderdetail .Evacms_Orderdetail__backLink:hover',
                '.Evacms_Orderdetail .Evacms_Orderdetail__itemGroup:first-child',
                '.Evacms_Orderdetail .Evacms_Orderdetail__itemGroup:last-child',
                '.Evacms_Orderdetail .Evacms_Orderdetail__itemGroup:only-child',
                '.Evacms_Orderdetail .Evacms_Orderdetail__item.is-child',
                '.Evacms_Orderdetail a.Evacms_Orderdetail__itemName:hover',
                '.Evacms_Orderdetail .Evacms_Orderdetail__kvLine span',
                '.Evacms_Orderdetail .Evacms_Orderdetail__summaryRow.is-discount .Evacms_Orderdetail__summaryVal',
                '.Evacms_Orderdetail .Evacms_Orderdetail__alert.is-success',
                '.Evacms_Orderdetail .Evacms_Orderdetail__alert.is-error',
                '.Evacms_Orderdetail .Evacms_Orderdetail__payMethodBtn:hover',
            ],
            'groupId' => null,
            'strictSelectors' => false,
            'notClear' => false,
        ],
    ],
    'groups' => [],
    'styles' => [
        'bp1' => [
            'cmp_evacms_orderdetail' => [
                '.Evacms_Orderdetail' => [
                    'position' => [
                        'position' => 'relative',
                    ],
                    'font' => [
                        'color' => 'var(--bw-900)',
                    ],
                ],
                '.Evacms_Orderdetail .Evacms_Orderdetail__header' => [
                    'margin' => [
                        'top' => '0px',
                        'right' => '0px',
                        'bottom' => '20px',
                        'left' => '0px',
                    ],
                ],
                '.Evacms_Orderdetail .Evacms_Orderdetail__backLink' => [
                    'margin' => [
                        'top' => '0px',
                        'right' => '0px',
                        'bottom' => '10px',
                        'left' => '0px',
                    ],
                    'display' => [
                        'value' => 'inline-flex',
                    ],
                    'flex' => [
                        'align' => 'center',
                        'gap' => '6px',
                    ],
                    'font' => [
                        'size' => '13px',
                        'weight' => '500',
                        'color' => 'var(--bw-500)',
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
                '.Evacms_Orderdetail .Evacms_Orderdetail__backLink:hover' => [
                    'font' => [
                        'color' => 'var(--pc-600)',
                    ],
                ],
                '.Evacms_Orderdetail .Evacms_Orderdetail__titleRow' => [
                    'display' => [
                        'value' => 'flex',
                    ],
                    'flex' => [
                        'align' => 'center',
                        'wrap' => 'wrap',
                        'gap' => '12px',
                    ],
                ],
                '.Evacms_Orderdetail .Evacms_Orderdetail__title' => [
                    'margin' => [
                        'top' => '0px',
                        'right' => '0px',
                        'bottom' => '0px',
                        'left' => '0px',
                    ],
                    'font' => [
                        'size' => '26px',
                        'weight' => '700',
                        'lineHeight' => '1.25',
                        'color' => 'var(--bw-900)',
                    ],
                ],
                '.Evacms_Orderdetail .Evacms_Orderdetail__badges' => [
                    'display' => [
                        'value' => 'inline-flex',
                    ],
                    'flex' => [
                        'align' => 'center',
                        'gap' => '8px',
                        'wrap' => 'wrap',
                    ],
                ],
                '.Evacms_Orderdetail .Evacms_Orderdetail__statusBadge' => [
                    'padding' => [
                        'top' => '5px',
                        'right' => '12px',
                        'bottom' => '5px',
                        'left' => '12px',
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
                    'display' => [
                        'value' => 'inline-flex',
                    ],
                    'flex' => [
                        'align' => 'center',
                        'gap' => '7px',
                    ],
                    'font' => [
                        'size' => '13px',
                        'weight' => '500',
                        'color' => 'var(--bw-800)',
                    ],
                ],
                '.Evacms_Orderdetail .Evacms_Orderdetail__statusDot' => [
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
                '.Evacms_Orderdetail .Evacms_Orderdetail__paidBadge' => [
                    'padding' => [
                        'top' => '5px',
                        'right' => '12px',
                        'bottom' => '5px',
                        'left' => '12px',
                    ],
                    'radius' => [
                        'tl' => '999px',
                        'tr' => '999px',
                        'br' => '999px',
                        'bl' => '999px',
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
                        'value' => 'inline-flex',
                    ],
                    'flex' => [
                        'align' => 'center',
                        'gap' => '5px',
                    ],
                    'font' => [
                        'size' => '13px',
                        'weight' => '600',
                        'color' => 'var(--ter-700)',
                    ],
                ],
                '.Evacms_Orderdetail .Evacms_Orderdetail__date' => [
                    'margin' => [
                        'top' => '6px',
                        'right' => '0px',
                        'bottom' => '0px',
                        'left' => '0px',
                    ],
                    'font' => [
                        'size' => '13px',
                        'color' => 'var(--bw-500)',
                    ],
                ],
                '.Evacms_Orderdetail .Evacms_Orderdetail__layout' => [
                    'display' => [
                        'value' => 'flex',
                    ],
                    'flex' => [
                        'direction' => 'column',
                        'gap' => '24px',
                        'align' => 'stretch',
                    ],
                ],
                '.Evacms_Orderdetail .Evacms_Orderdetail__main' => [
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
                '.Evacms_Orderdetail .Evacms_Orderdetail__sidebar' => [
                    'flexItem' => [
                        'flex' => '0 0 auto',
                    ],
                    'size' => [
                        'width' => '100%',
                    ],
                ],
                '.Evacms_Orderdetail .Evacms_Orderdetail__sticky' => [
                    'position' => [
                        'position' => 'relative',
                    ],
                ],
                '.Evacms_Orderdetail .Evacms_Orderdetail__card' => [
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
                '.Evacms_Orderdetail .Evacms_Orderdetail__summaryCard' => [
                    'background' => [
                        'color' => 'var(--const-surface)',
                    ],
                ],
                '.Evacms_Orderdetail .Evacms_Orderdetail__cardHeader' => [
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
                        'align' => 'center',
                        'justify' => 'space-between',
                        'gap' => '12px',
                    ],
                ],
                '.Evacms_Orderdetail .Evacms_Orderdetail__cardTitle' => [
                    'margin' => [
                        'top' => '0px',
                        'right' => '0px',
                        'bottom' => '0px',
                        'left' => '0px',
                    ],
                    'font' => [
                        'size' => '17px',
                        'weight' => '600',
                        'lineHeight' => '1.3',
                        'color' => 'var(--bw-900)',
                    ],
                ],
                '.Evacms_Orderdetail .Evacms_Orderdetail__countBadge' => [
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
                ],
                '.Evacms_Orderdetail .Evacms_Orderdetail__itemsList' => [
                    'display' => [
                        'value' => 'flex',
                    ],
                    'flex' => [
                        'direction' => 'column',
                    ],
                ],
                '.Evacms_Orderdetail .Evacms_Orderdetail__itemGroup' => [
                    'padding' => [
                        'top' => '14px',
                        'right' => '0px',
                        'bottom' => '14px',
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
                '.Evacms_Orderdetail .Evacms_Orderdetail__itemGroup:first-child' => [
                    'padding' => [
                        'top' => '0px',
                        'right' => '0px',
                        'bottom' => '14px',
                        'left' => '0px',
                    ],
                ],
                '.Evacms_Orderdetail .Evacms_Orderdetail__itemGroup:last-child' => [
                    'padding' => [
                        'top' => '14px',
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
                '.Evacms_Orderdetail .Evacms_Orderdetail__itemGroup:only-child' => [
                    'padding' => [
                        'top' => '0px',
                        'right' => '0px',
                        'bottom' => '0px',
                        'left' => '0px',
                    ],
                ],
                '.Evacms_Orderdetail .Evacms_Orderdetail__item' => [
                    'display' => [
                        'value' => 'flex',
                    ],
                    'flex' => [
                        'align' => 'center',
                        'gap' => '12px',
                        'wrap' => 'wrap',
                    ],
                ],
                '.Evacms_Orderdetail .Evacms_Orderdetail__item.is-child' => [
                    'margin' => [
                        'top' => '8px',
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
                '.Evacms_Orderdetail .Evacms_Orderdetail__itemMedia' => [
                    'flexItem' => [
                        'flex' => '0 0 auto',
                    ],
                    'size' => [
                        'width' => '60px',
                        'height' => '60px',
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
                '.Evacms_Orderdetail .Evacms_Orderdetail__itemThumbLink' => [
                    'display' => [
                        'value' => 'block',
                    ],
                    'size' => [
                        'width' => '100%',
                        'height' => '100%',
                    ],
                ],
                '.Evacms_Orderdetail .Evacms_Orderdetail__itemThumb' => [
                    'display' => [
                        'value' => 'block',
                    ],
                    'size' => [
                        'width' => '100%',
                        'height' => '100%',
                    ],
                    '_rawCss' => 'object-fit: cover;',
                ],
                '.Evacms_Orderdetail .Evacms_Orderdetail__itemPlaceholder' => [
                    'font' => [
                        'size' => '24px',
                        'color' => 'var(--bw-400)',
                    ],
                ],
                '.Evacms_Orderdetail .Evacms_Orderdetail__itemInfo' => [
                    'flexItem' => [
                        'flex' => '1 1 160px',
                    ],
                    'size' => [
                        'minWidth' => '0',
                    ],
                ],
                '.Evacms_Orderdetail .Evacms_Orderdetail__itemName' => [
                    'display' => [
                        'value' => 'block',
                    ],
                    'font' => [
                        'size' => '14px',
                        'weight' => '500',
                        'lineHeight' => '1.35',
                        'color' => 'var(--bw-900)',
                        'textDecoration' => 'none',
                    ],
                ],
                '.Evacms_Orderdetail a.Evacms_Orderdetail__itemName:hover' => [
                    'font' => [
                        'color' => 'var(--pc-600)',
                    ],
                ],
                '.Evacms_Orderdetail .Evacms_Orderdetail__itemMeta' => [
                    'margin' => [
                        'top' => '3px',
                        'right' => '0px',
                        'bottom' => '0px',
                        'left' => '0px',
                    ],
                    'font' => [
                        'size' => '12px',
                        'color' => 'var(--bw-500)',
                    ],
                    '_rawCss' => 'font-variant-numeric: tabular-nums;',
                ],
                '.Evacms_Orderdetail .Evacms_Orderdetail__itemQty' => [
                    'flexItem' => [
                        'flex' => '0 0 auto',
                    ],
                    'padding' => [
                        'top' => '4px',
                        'right' => '10px',
                        'bottom' => '4px',
                        'left' => '10px',
                    ],
                    'radius' => [
                        'tl' => '8px',
                        'tr' => '8px',
                        'br' => '8px',
                        'bl' => '8px',
                    ],
                    'background' => [
                        'color' => 'var(--const-surface)',
                    ],
                    'font' => [
                        'size' => '13px',
                        'weight' => '500',
                        'color' => 'var(--bw-700)',
                        'whiteSpace' => 'nowrap',
                    ],
                    '_rawCss' => 'font-variant-numeric: tabular-nums;',
                ],
                '.Evacms_Orderdetail .Evacms_Orderdetail__itemPricing' => [
                    'flexItem' => [
                        'flex' => '0 0 auto',
                    ],
                    'size' => [
                        'minWidth' => '88px',
                    ],
                    'margin' => [
                        'top' => '0px',
                        'right' => '0px',
                        'bottom' => '0px',
                        'left' => 'auto',
                    ],
                    'font' => [
                        'align' => 'right',
                    ],
                ],
                '.Evacms_Orderdetail .Evacms_Orderdetail__itemPrice' => [
                    'font' => [
                        'size' => '15px',
                        'weight' => '600',
                        'color' => 'var(--bw-900)',
                        'whiteSpace' => 'nowrap',
                    ],
                    '_rawCss' => 'font-variant-numeric: tabular-nums;',
                ],
                '.Evacms_Orderdetail .Evacms_Orderdetail__itemOldPrice' => [
                    'font' => [
                        'size' => '12px',
                        'color' => 'var(--bw-400)',
                        'textDecoration' => 'line-through',
                        'whiteSpace' => 'nowrap',
                    ],
                    '_rawCss' => 'font-variant-numeric: tabular-nums;',
                ],
                '.Evacms_Orderdetail .Evacms_Orderdetail__infoGrid' => [
                    'display' => [
                        'value' => 'grid',
                    ],
                    '_rawCss' => 'grid-template-columns: 1fr; gap: 16px;',
                ],
                '.Evacms_Orderdetail .Evacms_Orderdetail__kvList' => [
                    'display' => [
                        'value' => 'flex',
                    ],
                    'flex' => [
                        'direction' => 'column',
                        'gap' => '5px',
                    ],
                ],
                '.Evacms_Orderdetail .Evacms_Orderdetail__kvStrong' => [
                    'font' => [
                        'size' => '14px',
                        'weight' => '600',
                        'color' => 'var(--bw-900)',
                    ],
                ],
                '.Evacms_Orderdetail .Evacms_Orderdetail__kvLine' => [
                    'font' => [
                        'size' => '13px',
                        'lineHeight' => '1.45',
                        'color' => 'var(--bw-600)',
                    ],
                ],
                '.Evacms_Orderdetail .Evacms_Orderdetail__kvLine span' => [
                    'font' => [
                        'color' => 'var(--bw-500)',
                    ],
                ],
                '.Evacms_Orderdetail .Evacms_Orderdetail__kvDivider' => [
                    'margin' => [
                        'top' => '6px',
                        'right' => '0px',
                        'bottom' => '6px',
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
                '.Evacms_Orderdetail .Evacms_Orderdetail__subBlock' => [
                    'margin' => [
                        'top' => '14px',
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
                            'color' => 'var(--bw-100)',
                        ],
                    ],
                ],
                '.Evacms_Orderdetail .Evacms_Orderdetail__subTitle' => [
                    'margin' => [
                        'top' => '0px',
                        'right' => '0px',
                        'bottom' => '6px',
                        'left' => '0px',
                    ],
                    'font' => [
                        'size' => '12px',
                        'weight' => '600',
                        'textTransform' => 'uppercase',
                        'letterSpacing' => '0.04em',
                        'color' => 'var(--bw-500)',
                    ],
                ],
                '.Evacms_Orderdetail .Evacms_Orderdetail__trackingList' => [
                    'display' => [
                        'value' => 'flex',
                    ],
                    'flex' => [
                        'direction' => 'column',
                        'gap' => '10px',
                    ],
                ],
                '.Evacms_Orderdetail .Evacms_Orderdetail__trackingItem' => [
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
                        'color' => 'var(--const-surface)',
                    ],
                    'display' => [
                        'value' => 'flex',
                    ],
                    'flex' => [
                        'align' => 'center',
                        'gap' => '10px',
                    ],
                    'font' => [
                        'size' => '18px',
                        'color' => 'var(--pc-600)',
                    ],
                ],
                '.Evacms_Orderdetail .Evacms_Orderdetail__trackingBody' => [
                    'display' => [
                        'value' => 'flex',
                    ],
                    'flex' => [
                        'direction' => 'column',
                        'gap' => '2px',
                    ],
                ],
                '.Evacms_Orderdetail .Evacms_Orderdetail__trackingService' => [
                    'font' => [
                        'size' => '12px',
                        'color' => 'var(--bw-500)',
                    ],
                ],
                '.Evacms_Orderdetail .Evacms_Orderdetail__trackingNum' => [
                    'font' => [
                        'size' => '14px',
                        'weight' => '600',
                        'color' => 'var(--pc-600)',
                    ],
                ],
                '.Evacms_Orderdetail .Evacms_Orderdetail__summaryTitle' => [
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
                '.Evacms_Orderdetail .Evacms_Orderdetail__summaryRows' => [
                    'display' => [
                        'value' => 'flex',
                    ],
                    'flex' => [
                        'direction' => 'column',
                        'gap' => '8px',
                    ],
                ],
                '.Evacms_Orderdetail .Evacms_Orderdetail__summaryRow' => [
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
                '.Evacms_Orderdetail .Evacms_Orderdetail__summaryRow.is-discount .Evacms_Orderdetail__summaryVal' => [
                    'font' => [
                        'weight' => '600',
                        'color' => 'var(--ter-600)',
                    ],
                ],
                '.Evacms_Orderdetail .Evacms_Orderdetail__summaryVal' => [
                    'font' => [
                        'weight' => '500',
                        'color' => 'var(--bw-900)',
                        'whiteSpace' => 'nowrap',
                    ],
                    '_rawCss' => 'font-variant-numeric: tabular-nums;',
                ],
                '.Evacms_Orderdetail .Evacms_Orderdetail__summaryTotal' => [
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
                '.Evacms_Orderdetail .Evacms_Orderdetail__summaryTotalRow' => [
                    'display' => [
                        'value' => 'flex',
                    ],
                    'flex' => [
                        'align' => 'baseline',
                        'justify' => 'space-between',
                        'gap' => '12px',
                    ],
                ],
                '.Evacms_Orderdetail .Evacms_Orderdetail__summaryTotalLabel' => [
                    'font' => [
                        'size' => '15px',
                        'weight' => '600',
                        'color' => 'var(--bw-900)',
                    ],
                ],
                '.Evacms_Orderdetail .Evacms_Orderdetail__summaryTotalVal' => [
                    'font' => [
                        'size' => '24px',
                        'weight' => '700',
                        'color' => 'var(--bw-900)',
                        'whiteSpace' => 'nowrap',
                    ],
                    '_rawCss' => 'font-variant-numeric: tabular-nums;',
                ],
                '.Evacms_Orderdetail .Evacms_Orderdetail__summarySaving' => [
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
                '.Evacms_Orderdetail .Evacms_Orderdetail__pay' => [
                    'margin' => [
                        'top' => '16px',
                        'right' => '0px',
                        'bottom' => '0px',
                        'left' => '0px',
                    ],
                ],
                '.Evacms_Orderdetail .Evacms_Orderdetail__payBtn' => [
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
                    ],
                    '_rawCss' => 'box-sizing: border-box;',
                ],
                '.Evacms_Orderdetail .Evacms_Orderdetail__alert' => [
                    'margin' => [
                        'top' => '0px',
                        'right' => '0px',
                        'bottom' => '12px',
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
                        'weight' => '500',
                    ],
                ],
                '.Evacms_Orderdetail .Evacms_Orderdetail__alert.is-success' => [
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
                '.Evacms_Orderdetail .Evacms_Orderdetail__alert.is-error' => [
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
                '.Evacms_Orderdetail .Evacms_Orderdetail__formErrors' => [
                    'margin' => [
                        'top' => '10px',
                        'right' => '0px',
                        'bottom' => '0px',
                        'left' => '0px',
                    ],
                    'font' => [
                        'size' => '13px',
                        'color' => 'var(--acc-700)',
                    ],
                ],
                '.Evacms_Orderdetail .Evacms_Orderdetail__support' => [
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
                '.Evacms_Orderdetail .Evacms_Orderdetail__supportText' => [
                    'font' => [
                        'size' => '12px',
                        'color' => 'var(--bw-500)',
                    ],
                ],
                '.Evacms_Orderdetail .Evacms_Orderdetail__supportPhone' => [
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
                '.Evacms_Orderdetail .Evacms_Orderdetail__emptyNote' => [
                    'font' => [
                        'size' => '14px',
                        'color' => 'var(--bw-500)',
                    ],
                ],
                '.Evacms_Orderdetail .Evacms_Orderdetail__stateCard' => [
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
                '.Evacms_Orderdetail .Evacms_Orderdetail__stateIcon' => [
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
                '.Evacms_Orderdetail .Evacms_Orderdetail__stateTitle' => [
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
                '.Evacms_Orderdetail .Evacms_Orderdetail__stateText' => [
                    'margin' => [
                        'top' => '0px',
                        'right' => '0px',
                        'bottom' => '0px',
                        'left' => '0px',
                    ],
                    'size' => [
                        'maxWidth' => '420px',
                    ],
                    'font' => [
                        'size' => '14px',
                        'lineHeight' => '1.5',
                        'color' => 'var(--bw-500)',
                    ],
                ],
                '.Evacms_Orderdetail .Evacms_Orderdetail__modal' => [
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
                '.Evacms_Orderdetail .Evacms_Orderdetail__modalBackdrop' => [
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
                '.Evacms_Orderdetail .Evacms_Orderdetail__modalDialog' => [
                    'position' => [
                        'position' => 'relative',
                        'zIndex' => '2',
                    ],
                    'size' => [
                        'width' => '100%',
                        'maxWidth' => '460px',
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
                '.Evacms_Orderdetail .Evacms_Orderdetail__modalHeader' => [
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
                '.Evacms_Orderdetail .Evacms_Orderdetail__modalTitle' => [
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
                '.Evacms_Orderdetail .Evacms_Orderdetail__modalClose' => [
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
                '.Evacms_Orderdetail .Evacms_Orderdetail__modalBody' => [
                    'padding' => [
                        'top' => '16px',
                        'right' => '20px',
                        'bottom' => '16px',
                        'left' => '20px',
                    ],
                    'overflow' => [
                        'y' => 'auto',
                    ],
                ],
                '.Evacms_Orderdetail .Evacms_Orderdetail__modalFooter' => [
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
                ],
                '.Evacms_Orderdetail .Evacms_Orderdetail__modalBtn' => [
                    'size' => [
                        'width' => '100%',
                    ],
                ],
                '.Evacms_Orderdetail .Evacms_Orderdetail__payMethodList' => [
                    'display' => [
                        'value' => 'flex',
                    ],
                    'flex' => [
                        'direction' => 'column',
                        'gap' => '8px',
                    ],
                ],
                '.Evacms_Orderdetail .Evacms_Orderdetail__payMethodBtn' => [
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
                '.Evacms_Orderdetail .Evacms_Orderdetail__payMethodBtn:hover' => [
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
                '.Evacms_Orderdetail .Evacms_Orderdetail__payMethodIcon' => [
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
                        'size' => '19px',
                        'color' => 'var(--pc-600)',
                    ],
                    'flexItem' => [
                        'flex' => '0 0 auto',
                    ],
                ],
                '.Evacms_Orderdetail .Evacms_Orderdetail__payMethodBody' => [
                    'flexItem' => [
                        'flex' => '1 1 auto',
                    ],
                    'display' => [
                        'value' => 'flex',
                    ],
                    'flex' => [
                        'direction' => 'column',
                        'gap' => '2px',
                    ],
                ],
                '.Evacms_Orderdetail .Evacms_Orderdetail__payMethodName' => [
                    'font' => [
                        'size' => '14px',
                        'weight' => '600',
                        'color' => 'var(--bw-900)',
                    ],
                ],
                '.Evacms_Orderdetail .Evacms_Orderdetail__payMethodDesc' => [
                    'font' => [
                        'size' => '12px',
                        'color' => 'var(--bw-500)',
                    ],
                ],
            ],
        ],
        'bp2' => [
            'cmp_evacms_orderdetail' => [
                '.Evacms_Orderdetail .Evacms_Orderdetail__card' => [
                    'padding' => [
                        'top' => '24px',
                        'right' => '24px',
                        'bottom' => '24px',
                        'left' => '24px',
                    ],
                ],
                '.Evacms_Orderdetail .Evacms_Orderdetail__item' => [
                    'flex' => [
                        'wrap' => 'nowrap',
                        'gap' => '16px',
                    ],
                ],
                '.Evacms_Orderdetail .Evacms_Orderdetail__itemPricing' => [
                    'margin' => [
                        'top' => '0px',
                        'right' => '0px',
                        'bottom' => '0px',
                        'left' => '0px',
                    ],
                ],
                '.Evacms_Orderdetail .Evacms_Orderdetail__infoGrid' => [
                    '_rawCss' => 'grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 16px;',
                ],
                '.Evacms_Orderdetail .Evacms_Orderdetail__layout' => [
                    'flex' => [
                        'direction' => 'row',
                        'align' => 'stretch',
                        'gap' => '20px',
                    ],
                ],
                '.Evacms_Orderdetail .Evacms_Orderdetail__sidebar' => [
                    'size' => [
                        'width' => '300px',
                    ],
                ],
                '.Evacms_Orderdetail .Evacms_Orderdetail__sticky' => [
                    'position' => [
                        'position' => 'sticky',
                        'top' => '84px',
                    ],
                ],
            ],
        ],
        'bp3' => [
            'cmp_evacms_orderdetail' => [
                '.Evacms_Orderdetail .Evacms_Orderdetail__layout' => [
                    'flex' => [
                        'gap' => '28px',
                    ],
                ],
                '.Evacms_Orderdetail .Evacms_Orderdetail__sidebar' => [
                    'size' => [
                        'width' => '340px',
                    ],
                ],
            ],
        ],
    ],
];
