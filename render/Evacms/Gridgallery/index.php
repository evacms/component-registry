<?php
/**
 * Created by PhpStorm.
 * User: vallefor
 * Date: 16.01.19
 * Time: 12:51
 */
/** @var Component $this */

if (!defined("EVA_READY_TO_FIRE"))
    die();

\Eva\cssJsCompositor::getInstance()->addJs(array(
    "/eva2/f/js/lightgallery/js/lightgallery.js",
    "/eva2/f/js/lightgallery/plugins/lg-thumbnail.js",
));

\Eva\cssJsCompositor::getInstance()->addCss(array(
    "/eva2/f/js/lightgallery/css/lightgallery.css"
));

if (!empty($props["show_all_button"]["value"])) {
    $maxNumbers = 12;
} else {
    $maxNumbers = 800000;
}
$autoresize = $props["autoresize"]["value"] ?? "0x180";
$gridClass = !empty($props["grid_class"]["value"]) ? $props["grid_class"]["value"] : "s-size-2 m-size-4";
$gallery = is_array($props["gallery"]["value"] ?? null) ? $props["gallery"]["value"] : [];

$rawAspectRatio = trim((string)($props["aspect_ratio"]["value"] ?? ""));
if ($rawAspectRatio === "") {
    $rawAspectRatio = trim((string)($this->getOption("aspect_ratio") ?? ""));
}
$aspectRatio = preg_match('/^(?:auto|\d+(?:\.\d+)?(?:\s*\/\s*\d+(?:\.\d+)?)?)$/', $rawAspectRatio) ? $rawAspectRatio : "";
$imgStyle = $aspectRatio !== "" ? ' style="aspect-ratio: ' . htmlspecialchars($aspectRatio, ENT_QUOTES, "UTF-8") . ';"' : "";
?>
<div id="<?= $this->getId() ?>" class="upriverGridGallery">
    <div class="up12 margin <?= htmlspecialchars((string)$gridClass, ENT_QUOTES, "UTF-8") ?> lightGalleryHere">
        <?php foreach ($gallery as $ind => $image):
            $resp = evaBlocks::generateResponsiveImages($image["path"]);
            $thumbUrl = storage($image["path"])->resize($autoresize)->lossy()->lazyPublicUrl();
            $fullUrl = storage($image["path"])->lazyPublicUrl();
            $subHtml = htmlspecialchars(empty($image["description"]) ? "" : (string)($image["description"]["value"] ?? ""), ENT_QUOTES, "UTF-8");
            ?>
            <div class="upriverGridGalleryItem cell"
                data-sub-html="<?= $subHtml ?>"
                data-src="<?= htmlspecialchars((string)$fullUrl, ENT_QUOTES, "UTF-8") ?>"
                data-responsive="<?= htmlspecialchars((string)$resp, ENT_QUOTES, "UTF-8") ?>"
                data-exthumbimage="<?= htmlspecialchars((string)$thumbUrl, ENT_QUOTES, "UTF-8") ?>">
                <img class="upriverGridGalleryImg" src="<?= htmlspecialchars((string)$thumbUrl, ENT_QUOTES, "UTF-8") ?>" alt=""<?= $imgStyle ?> />
                <div class="upriverGridGalleryOverlay">
                    <span class="upriverGridGalleryIcon mdi mdi-magnify-plus-outline"></span>
                </div>
            </div>
            <?php if ($ind + 2 > $maxNumbers) {
                break;
            } ?>
        <?php endforeach; ?>
    </div>
    <?php if (!empty($props["show_all_button"]["value"])): ?>
        <div class="upriverGridGalleryMore">
            <span class="<?= htmlspecialchars((string)$this->getOption("show_all_btn_class"), ENT_QUOTES, "UTF-8") ?> showAll"><span>Показать все</span></span>
        </div>
    <?php endif; ?>
</div>
