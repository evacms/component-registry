<?php
if (!defined("EVA_READY_TO_FIRE"))
    die();

\Eva\cssJsCompositor::getInstance()->addJs(array(
    "/eva2/f/js/lightgallery/js/lightgallery.js",
    "/eva2/f/js/lightgallery/plugins/lg-thumbnail.js",
));

\Eva\cssJsCompositor::getInstance()->addCss(array(
    "/eva2/f/js/lightgallery/css/lightgallery.css"
));

/** @var Component $this */
$slides=Components::create();
foreach($props["gallery"]["value"] as $ind=>$item) {
    $lgObs[]=evaBlocks::getLightGalleryDynamicOb($item["path"],false);
    $slides->push(Component::create("evacms-slidergallery-slide")->setProps($item)->appendProps(["index"=>$ind]));
}

/*
 * $lgObs=[];
 if($props["images"]) {
     foreach($props["images"] as $image) {
         $lgObs[]=evaBlocks::getLightGalleryDynamicOb($image["src"],false, "0x1200");
         $slides->push(Component::create("catalog-detail-gallery-slinkslide")->setProps($image));
     }
 }

 $code=$props["code"]?:uniqid("code");
 $this->appendProps(["lg_obs"=>$lgObs,"code"=>$code]);
 */

$code=uniqid("slidercode", true);
$this->appendProps(["code"=>$code,"lg_obs"=>$lgObs]);
?>

<div id="<?= $this->getId() ?>" class="Evacms_SliderGallerry_sliderGalleryFullWrap">

    <?php Component::create("evacms-slink")->setProps([
        "grid_class" => "none",
        "edge_margins"=>!empty($props["edge_margins"]["value"])?$props["edge_margins"]["value"]:"none",
        "stretch_edges"=>!empty($props["stretch_edges"]["value"])?$props["stretch_edges"]["value"]:"none",
        /*"disable_arrows" => 1,*/
        /*"no_slink_edge" => 0,*/
        "code"=>$code
        /*"disable_pagination" => 1,*/
    ])->render($slides); ?>
</div>