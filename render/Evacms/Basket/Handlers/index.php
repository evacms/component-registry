<?php
if (!defined("EVA_READY_TO_FIRE")) die();
/** @var Component $this */

$calc = evaLink::$evaPool["_evacms_basket_calc"] ?? null;
if (!is_array($calc)) {
    $calc = \Eva\shop\Basket::create()->load()->calculateWithHandlers();
    evaLink::$evaPool["_evacms_basket_calc"] = $calc;
}

$handlers = !empty($calc["handlers"]["visible"]) && is_array($calc["handlers"]["visible"])
    ? $calc["handlers"]["visible"]
    : [];
$executed = !empty($calc["handlers"]["executed"]) && is_array($calc["handlers"]["executed"])
    ? $calc["handlers"]["executed"]
    : [];
?>
<div id="<?= $this->getId() ?>" class="Evacms_Basket__handlersWrap<?= empty($handlers) ? " is-empty" : "" ?>">
    <?php if (!empty($handlers)): ?>
        <section class="Evacms_Basket__card">
            <div class="Evacms_Basket__cardHeader">
                <h3 class="Evacms_Basket__cardTitle">Доступные акции</h3>
            </div>
            <div class="Evacms_Basket__handlersGrid">
                <?php foreach ($handlers as $handler):
                    if (!class_exists($handler)) {
                        continue;
                    }
                    /** @var \Eva\shop\BasketHandler $handlerOb */
                    $handlerOb = new $handler();
                    $descr = is_array($handlerOb->getDescription()) ? $handlerOb->getDescription() : [];
                    $isSelected = in_array($handler, $executed, true);
                    ?>
                    <button type="button"
                            class="Evacms_Basket__handlerCard js-eb-handler<?= $isSelected ? " is-selected" : "" ?>"
                            data-handler="<?= htmlspecialchars($handler, ENT_QUOTES, "UTF-8") ?>"
                            aria-pressed="<?= $isSelected ? "true" : "false" ?>">
                        <?php if (!empty($descr["icon"])): ?>
                            <span class="Evacms_Basket__handlerIconWrap">
                                <img src="<?= htmlspecialchars((string)$descr["icon"], ENT_QUOTES, "UTF-8") ?>" alt="" class="Evacms_Basket__handlerIcon" />
                            </span>
                        <?php else: ?>
                            <span class="Evacms_Basket__handlerIconWrap" aria-hidden="true">
                                <span class="mdi mdi-tag-outline"></span>
                            </span>
                        <?php endif; ?>
                        <span class="Evacms_Basket__handlerName"><?= htmlspecialchars((string)($descr["name"] ?? ""), ENT_QUOTES, "UTF-8") ?></span>
                        <?php if ($isSelected): ?>
                            <span class="Evacms_Basket__handlerCheck mdi mdi-check" aria-hidden="true"></span>
                        <?php endif; ?>
                    </button>
                <?php endforeach; ?>
            </div>
        </section>
    <?php endif; ?>
</div>
