<?php
if (!defined("EVA_READY_TO_FIRE")) die();

return [
    'name' => 'Gridgallery',
    '_stylesVersion' => 2,
    'breakpoints' => [
        'enabled' => ['bp1'],
    ],
    'components' => [
        [
            'id' => 'cmp_upriver_grid_gallery',
            'name' => 'upriver-grid-gallery',
            'html' => '<div class="upriverGridGallery">
  <div class="up12 margin s-size-2 m-size-4 lightGalleryHere" data-ignore>
    <div class="upriverGridGalleryItem cell">
      <img class="upriverGridGalleryImg" src="https://upriver.ru/upload/assets/test/vertical_9.jpg" alt="" />
      <div class="upriverGridGalleryOverlay">
        <span class="upriverGridGalleryIcon mdi mdi-magnify-plus-outline"></span>
      </div>
    </div>
    <div class="upriverGridGalleryItem cell">
      <img class="upriverGridGalleryImg" src="https://upriver.ru/upload/assets/test/vertical_10.jpg" alt="" />
      <div class="upriverGridGalleryOverlay">
        <span class="upriverGridGalleryIcon mdi mdi-magnify-plus-outline"></span>
      </div>
    </div>
    <div class="upriverGridGalleryItem cell">
      <img class="upriverGridGalleryImg" src="https://upriver.ru/upload/assets/test/vertical_11.jpg" alt="" />
      <div class="upriverGridGalleryOverlay">
        <span class="upriverGridGalleryIcon mdi mdi-magnify-plus-outline"></span>
      </div>
    </div>
    <div class="upriverGridGalleryItem cell">
      <img class="upriverGridGalleryImg" src="https://upriver.ru/upload/assets/test/vertical_12.jpg" alt="" />
      <div class="upriverGridGalleryOverlay">
        <span class="upriverGridGalleryIcon mdi mdi-magnify-plus-outline"></span>
      </div>
    </div>
  </div>
  <div class="upriverGridGalleryMore">
    <span class="btnPrimary showAll" data-ignore>Показать все</span>
  </div>
</div>',
            'selectors' => [
                '.upriverGridGallery',
                '.upriverGridGallery .upriverGridGalleryItem',
                '.upriverGridGallery .upriverGridGalleryItem .upriverGridGalleryImg',
                '.upriverGridGallery .upriverGridGalleryItem .upriverGridGalleryOverlay',
                '.upriverGridGallery .upriverGridGalleryItem .upriverGridGalleryOverlay .upriverGridGalleryIcon',
                '.upriverGridGallery .upriverGridGalleryMore',
            ],
            'customSelectors' => [
                '.upriverGridGallery .upriverGridGalleryItem:hover .upriverGridGalleryImg',
                '.upriverGridGallery .upriverGridGalleryItem:hover .upriverGridGalleryOverlay',
                '.upriverGridGallery .upriverGridGalleryItem:hover .upriverGridGalleryOverlay .upriverGridGalleryIcon',
            ],
            'groupId' => null,
            'strictSelectors' => false,
            'notClear' => false,
        ],
    ],
    'groups' => [],
    'styles' => [
        'bp1' => [
            'cmp_upriver_grid_gallery' => [
                '.upriverGridGallery' => [],
                '.upriverGridGallery .upriverGridGalleryItem' => [
                    'margin' => [
                        'bottom' => '20px',
                    ],
                    'position' => [
                        'position' => 'relative',
                    ],
                    'overflow' => [
                        'value' => 'hidden',
                    ],
                    'radius' => [
                        'tl' => '6px',
                        'tr' => '6px',
                        'br' => '6px',
                        'bl' => '6px',
                    ],
                    'background' => [
                        'color' => 'var(--bw-100)',
                    ],
                    'ux' => [
                        'cursor' => 'pointer',
                    ],
                ],
                '.upriverGridGallery .upriverGridGalleryItem .upriverGridGalleryImg' => [
                    'size' => [
                        'width' => '100%',
                        'aspectRatio' => '3 / 2',
                    ],
                    'display' => [
                        'value' => 'block',
                    ],
                    'transform' => [
                        'scale' => '1 1',
                    ],
                    'transition' => [
                        [
                            'property' => 'transform',
                            'duration' => '0.35s',
                            'timing' => 'ease',
                            'delay' => '0s',
                        ],
                    ],
                    '_rawCss' => 'object-fit: cover;',
                ],
                '.upriverGridGallery .upriverGridGalleryItem:hover .upriverGridGalleryImg' => [
                    'transform' => [
                        'scale' => '1.08 1.08',
                    ],
                ],
                '.upriverGridGallery .upriverGridGalleryItem .upriverGridGalleryOverlay' => [
                    'size' => [
                        'width' => '100%',
                        'height' => '100%',
                    ],
                    'position' => [
                        'position' => 'absolute',
                        'top' => '0',
                        'left' => '0',
                    ],
                    'background' => [
                        'color' => 'color-mix(in srgb, var(--bw-700), transparent 45%)',
                    ],
                    'display' => [
                        'value' => 'flex',
                    ],
                    'flex' => [
                        'justify' => 'center',
                        'align' => 'center',
                    ],
                    'transition' => [
                        [
                            'property' => 'opacity',
                            'duration' => '0.3s',
                            'timing' => 'ease',
                            'delay' => '0s',
                        ],
                    ],
                    '_rawCss' => 'opacity: 0;',
                ],
                '.upriverGridGallery .upriverGridGalleryItem:hover .upriverGridGalleryOverlay' => [
                    '_rawCss' => 'opacity: 1;',
                ],
                '.upriverGridGallery .upriverGridGalleryItem .upriverGridGalleryOverlay .upriverGridGalleryIcon' => [
                    'font' => [
                        'size' => '36px',
                        'lineHeight' => '36px',
                        'color' => 'var(--const-w)',
                    ],
                    'transform' => [
                        'scale' => '0.85 0.85',
                    ],
                    'transition' => [
                        [
                            'property' => 'transform',
                            'duration' => '0.3s',
                            'timing' => 'ease',
                            'delay' => '0s',
                        ],
                    ],
                ],
                '.upriverGridGallery .upriverGridGalleryItem:hover .upriverGridGalleryOverlay .upriverGridGalleryIcon' => [
                    'transform' => [
                        'scale' => '1 1',
                    ],
                ],
                '.upriverGridGallery .upriverGridGalleryMore' => [
                    'padding' => [
                        'top' => '20px',
                        'bottom' => '20px',
                    ],
                    'font' => [
                        'align' => 'center',
                    ],
                ],
            ],
        ],
    ],
];
