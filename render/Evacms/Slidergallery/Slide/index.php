<?php
if (!defined("EVA_READY_TO_FIRE")) die();
/** @var Component $this */
$dim=storage($props["path"])->dimensions();
$sizeStr="{$dim["width"]}x{$dim["height"]}";
$widthCalc=342/($dim["height"]/$dim["width"]);
$widthCalcMobile=200/($dim["height"]/$dim["width"]);

$videoUrl = $props["video_url"]["value"] ?? "";
?>

<div id="<?= $this->getId() ?>" data-lg-index="<?php echo $props["index"];?>" class="sliderGallerySlide cell lightGalleryIniter<?php if($videoUrl):?> disableLightGallery<?php endif;?>" <?=evaBlocks::getLightGalleryDataStr($props["path"])?>>
    <div class="imagesWrap">
        <?php if($videoUrl):?>
            <a href="<?php echo htmlspecialchars($videoUrl, ENT_QUOTES, "UTF-8");?>" target="_blank" rel="noopener nofollow" class="slideLink clear disableClickDisabler">
        <?php endif;?>
        <img class="slideImg slideImgMobile lazy" draggable="false" <?php echo evalink::src($props["path"], "{$widthCalcMobile}x200", [$widthCalcMobile."px",$widthCalcMobile."px",$widthCalcMobile."px",$widthCalcMobile."px"], true);?> alt="" style="width: <?php echo $widthCalcMobile;?>px;" />
        <img class="slideImg slideImgDesktop lazy" draggable="false" <?php echo evalink::src($props["path"], "{$widthCalc}x342", [$widthCalc."px",$widthCalc."px",$widthCalc."px",$widthCalc."px"], true);?> alt="" style="width: <?php echo $widthCalc;?>px;" />
        <?php if($videoUrl):?>
                <div class="slideVideoOverlay">
                    <div class="slideVideoBtn">
                        <span class="slideVideoIcon mdi mdi-play"></span>
                    </div>
                </div>
            </a>
        <?php endif;?>
        <?php if(!$videoUrl):?>
            <div class="overlay">
                <span class="overlayIcon mdi mdi-magnify-plus-outline"></span>
            </div>
        <?php endif;?>
    </div>
</div>