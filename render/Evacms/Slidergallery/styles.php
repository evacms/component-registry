<?php
if (!defined("EVA_READY_TO_FIRE")) die();

return [
    'name' => 'Slidergallery',
    '_stylesVersion' => 2,
    'breakpoints' => [
        'enabled' => ['bp1', 'bp2'],
    ],
    'components' => [
        [
            'id' => 'cmp_evacms_slidergallery',
            'name' => 'evacms-slidergallery',
            'html' => '<div class="Evacms_SliderGallerry_sliderGalleryFullWrap">
  <div class="up12 margin s-size-2 m-size-3" data-ignore style="flex-wrap: nowrap; overflow-x: auto;">
    <div class="sliderGallerySlide cell">
      <div class="imagesWrap">
        <img class="slideImg slideImgMobile" src="https://upriver.ru/upload/assets/test/horizontal_1.jpg" alt="" style="width: 100%;" />
        <img class="slideImg slideImgDesktop" src="https://upriver.ru/upload/assets/test/horizontal_1.jpg" alt="" style="width: 100%;" />
        <div class="overlay">
          <span class="overlayIcon mdi mdi-magnify-plus-outline"></span>
        </div>
      </div>
    </div>
    <div class="sliderGallerySlide cell">
      <div class="imagesWrap">
        <img class="slideImg slideImgMobile" src="https://upriver.ru/upload/assets/test/vertical_9.jpg" alt="" style="width: 100%;" />
        <img class="slideImg slideImgDesktop" src="https://upriver.ru/upload/assets/test/vertical_9.jpg" alt="" style="width: 100%;" />
        <div class="overlay">
          <span class="overlayIcon mdi mdi-magnify-plus-outline"></span>
        </div>
      </div>
    </div>
    <div class="sliderGallerySlide cell">
      <div class="imagesWrap">
        <a href="#" class="slideLink clear">
          <img class="slideImg slideImgMobile" src="https://upriver.ru/upload/assets/test/horizontal_2.jpg" alt="" style="width: 100%;" />
          <img class="slideImg slideImgDesktop" src="https://upriver.ru/upload/assets/test/horizontal_2.jpg" alt="" style="width: 100%;" />
          <div class="slideVideoOverlay">
            <div class="slideVideoBtn">
              <span class="slideVideoIcon mdi mdi-play"></span>
            </div>
          </div>
        </a>
      </div>
    </div>
  </div>
</div>',
            'selectors' => [
                '.Evacms_SliderGallerry_sliderGalleryFullWrap',
                '.Evacms_SliderGallerry_sliderGalleryFullWrap .sliderGallerySlide',
                '.Evacms_SliderGallerry_sliderGalleryFullWrap .sliderGallerySlide .imagesWrap',
                '.Evacms_SliderGallerry_sliderGalleryFullWrap .sliderGallerySlide .imagesWrap .slideImg',
                '.Evacms_SliderGallerry_sliderGalleryFullWrap .sliderGallerySlide .imagesWrap .overlay',
                '.Evacms_SliderGallerry_sliderGalleryFullWrap .sliderGallerySlide .imagesWrap .overlay .overlayIcon',
                '.Evacms_SliderGallerry_sliderGalleryFullWrap .sliderGallerySlide .imagesWrap .slideLink',
                '.Evacms_SliderGallerry_sliderGalleryFullWrap .sliderGallerySlide .imagesWrap .slideLink .slideVideoOverlay',
                '.Evacms_SliderGallerry_sliderGalleryFullWrap .sliderGallerySlide .imagesWrap .slideLink .slideVideoOverlay .slideVideoBtn',
                '.Evacms_SliderGallerry_sliderGalleryFullWrap .sliderGallerySlide .imagesWrap .slideLink .slideVideoOverlay .slideVideoBtn .slideVideoIcon',
            ],
            'customSelectors' => [
                '.Evacms_SliderGallerry_sliderGalleryFullWrap .sliderGallerySlide .imagesWrap .slideImgMobile',
                '.Evacms_SliderGallerry_sliderGalleryFullWrap .sliderGallerySlide .imagesWrap .slideImgDesktop',
                '.Evacms_SliderGallerry_sliderGalleryFullWrap .sliderGallerySlide:hover .slideImg',
                '.Evacms_SliderGallerry_sliderGalleryFullWrap .sliderGallerySlide:hover .overlay',
                '.Evacms_SliderGallerry_sliderGalleryFullWrap .sliderGallerySlide:hover .overlay .overlayIcon',
            ],
            'groupId' => null,
            'strictSelectors' => false,
            'notClear' => false,
        ],
    ],
    'groups' => [],
    'styles' => [
        'bp1' => [
            'cmp_evacms_slidergallery' => [
                '.Evacms_SliderGallerry_sliderGalleryFullWrap .sliderGallerySlide .imagesWrap' => [
                    'size' => [
                        'height' => '200px',
                    ],
                    'position' => [
                        'position' => 'relative',
                    ],
                    'overflow' => [
                        'value' => 'hidden',
                    ],
                    'radius' => [
                        'tl' => '24px',
                        'tr' => '24px',
                        'br' => '24px',
                        'bl' => '24px',
                    ],
                    'background' => [
                        'color' => 'var(--bw-100)',
                    ],
                    'ux' => [
                        'cursor' => 'pointer',
                    ],
                ],
                '.Evacms_SliderGallerry_sliderGalleryFullWrap .sliderGallerySlide .imagesWrap .slideLink' => [
                    'display' => [
                        'value' => 'block',
                    ],
                    'position' => [
                        'position' => 'relative',
                    ],
                    'size' => [
                        'height' => '100%',
                    ],
                ],
                '.Evacms_SliderGallerry_sliderGalleryFullWrap .sliderGallerySlide .imagesWrap .slideImg' => [
                    'size' => [
                        'height' => '100%',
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
                '.Evacms_SliderGallerry_sliderGalleryFullWrap .sliderGallerySlide .imagesWrap .slideImgMobile' => [
                    'display' => [
                        'value' => 'block',
                    ],
                ],
                '.Evacms_SliderGallerry_sliderGalleryFullWrap .sliderGallerySlide .imagesWrap .slideImgDesktop' => [
                    'display' => [
                        'value' => 'none',
                    ],
                ],
                '.Evacms_SliderGallerry_sliderGalleryFullWrap .sliderGallerySlide:hover .slideImg' => [
                    'transform' => [
                        'scale' => '1.2 1.2',
                    ],
                ],
                '.Evacms_SliderGallerry_sliderGalleryFullWrap .sliderGallerySlide .imagesWrap .overlay' => [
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
                        'color' => 'color-mix(in srgb, var(--const-b), transparent 50%)',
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
                '.Evacms_SliderGallerry_sliderGalleryFullWrap .sliderGallerySlide:hover .overlay' => [
                    '_rawCss' => 'opacity: 1;',
                ],
                '.Evacms_SliderGallerry_sliderGalleryFullWrap .sliderGallerySlide .imagesWrap .overlay .overlayIcon' => [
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
                '.Evacms_SliderGallerry_sliderGalleryFullWrap .sliderGallerySlide:hover .overlay .overlayIcon' => [
                    'transform' => [
                        'scale' => '1 1',
                    ],
                ],
                '.Evacms_SliderGallerry_sliderGalleryFullWrap .sliderGallerySlide .imagesWrap .slideLink .slideVideoOverlay' => [
                    'size' => [
                        'width' => '100%',
                        'height' => '100%',
                    ],
                    'position' => [
                        'position' => 'absolute',
                        'top' => '0',
                        'left' => '0',
                    ],
                    'display' => [
                        'value' => 'flex',
                    ],
                    'flex' => [
                        'justify' => 'center',
                        'align' => 'center',
                    ],
                ],
                '.Evacms_SliderGallerry_sliderGalleryFullWrap .sliderGallerySlide .imagesWrap .slideLink .slideVideoOverlay .slideVideoBtn' => [
                    'size' => [
                        'width' => '48px',
                        'height' => '48px',
                    ],
                    'radius' => [
                        'tl' => '200px',
                        'tr' => '200px',
                        'br' => '200px',
                        'bl' => '200px',
                    ],
                    'background' => [
                        'color' => 'color-mix(in srgb, var(--const-b), transparent 50%)',
                    ],
                    'display' => [
                        'value' => 'flex',
                    ],
                    'flex' => [
                        'justify' => 'center',
                        'align' => 'center',
                    ],
                ],
                '.Evacms_SliderGallerry_sliderGalleryFullWrap .sliderGallerySlide .imagesWrap .slideLink .slideVideoOverlay .slideVideoBtn .slideVideoIcon' => [
                    'font' => [
                        'size' => '24px',
                        'lineHeight' => '24px',
                        'color' => 'var(--const-w)',
                    ],
                ],
            ],
        ],
        'bp2' => [
            'cmp_evacms_slidergallery' => [
                '.Evacms_SliderGallerry_sliderGalleryFullWrap .sliderGallerySlide .imagesWrap' => [
                    'size' => [
                        'height' => '342px',
                    ],
                ],
                '.Evacms_SliderGallerry_sliderGalleryFullWrap .sliderGallerySlide .imagesWrap .slideImgMobile' => [
                    'display' => [
                        'value' => 'none',
                    ],
                ],
                '.Evacms_SliderGallerry_sliderGalleryFullWrap .sliderGallerySlide .imagesWrap .slideImgDesktop' => [
                    'display' => [
                        'value' => 'block',
                    ],
                ],
            ],
        ],
    ],
];
