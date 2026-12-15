<?php
if (!defined("EVA_READY_TO_FIRE")) die();
/** @var Component $this */
/** @var array $props */

$userId = evaLink::getUser()->IsAuthorized() ? (int)evaLink::getUserModel()->getIdValue() : 0;
$list = [];
if ($userId > 0 && class_exists(\Eva\GeneratedModels\ShopBuyerBlender::class)) {
    try {
        $list = \Eva\GeneratedModels\ShopBuyerBlender::create()
            ->addImprovedWhere([\Eva\Sql\Where::field("owner")->eq($userId)])
            ->addOrder("id", "asc")
            ->getModelList();
    } catch (\Throwable $e) {
        $list = [];
    }
}

$selectedId = (int)($props["selected_id"] ?? 0);
$primaryBtnClass = trim((string)($props["primary_btn_class"] ?? "btnPrimary")) ?: "btnPrimary";
$secondaryBtnClass = trim((string)($props["secondary_btn_class"] ?? "btnSecondary")) ?: "btnSecondary";
?>
<div id="<?= $this->getId() ?>" class="Evacms_Basket__modal" role="dialog" aria-modal="true" aria-label="Выбор покупателя">
    <div class="Evacms_Basket__modalBackdrop js-eb-legal-cancel"></div>
    <div class="Evacms_Basket__modalDialog">
        <div class="Evacms_Basket__modalHeader">
            <h4 class="Evacms_Basket__modalTitle">Список покупателей</h4>
            <button type="button" class="Evacms_Basket__modalClose js-eb-legal-cancel" aria-label="Закрыть">
                <span class="mdi mdi-close" aria-hidden="true"></span>
            </button>
        </div>

        <div class="Evacms_Basket__modalBody">
            <div class="Evacms_Basket__radioList">
                <label class="Evacms_Basket__radioCard js-eb-legal-item<?= $selectedId === 0 ? " is-selected" : "" ?>" data-item-id="0">
                    <span class="Evacms_Basket__radioControl">
                        <input type="radio" class="js-eb-legal-radio" name="evacms_basket_legal_selector" value="0" <?= $selectedId === 0 ? "checked" : "" ?> />
                        <span></span>
                    </span>
                    <span class="Evacms_Basket__radioBody">
                        <span class="Evacms_Basket__radioTitle"><?= htmlspecialchars(trim((string)($props["buyer_fio"] ?? "")) . " (Физ. лицо)", ENT_QUOTES, "UTF-8") ?></span>
                        <?php if (!empty($props["buyer_email"])): ?>
                            <span class="Evacms_Basket__radioDesc"><?= htmlspecialchars((string)$props["buyer_email"], ENT_QUOTES, "UTF-8") ?></span>
                        <?php endif; ?>
                        <?php if (!empty($props["buyer_tel"])): ?>
                            <span class="Evacms_Basket__selectedMeta"><?= htmlspecialchars((string)$props["buyer_tel"], ENT_QUOTES, "UTF-8") ?></span>
                        <?php endif; ?>
                    </span>
                </label>

                <?php foreach ($list as $val):
                    $id = (int)$val->getIdValue();
                    $legal = $val->getLegalEntityModel();
                    $isSel = ($id === $selectedId);
                    ?>
                    <label class="Evacms_Basket__radioCard js-eb-legal-item<?= $isSel ? " is-selected" : "" ?>" data-item-id="<?= $id ?>">
                        <span class="Evacms_Basket__radioControl">
                            <input type="radio" class="js-eb-legal-radio" name="evacms_basket_legal_selector" value="<?= $id ?>" <?= $isSel ? "checked" : "" ?> />
                            <span></span>
                        </span>
                        <span class="Evacms_Basket__radioBody">
                            <span class="Evacms_Basket__radioTitle"><?= htmlspecialchars((string)($legal ? $legal->getNameValue() : ""), ENT_QUOTES, "UTF-8") ?></span>
                            <?php if ($legal && $legal->getInnValue()): ?>
                                <span class="Evacms_Basket__radioDesc">ИНН: <?= htmlspecialchars((string)$legal->getInnValue(), ENT_QUOTES, "UTF-8") ?><?= $legal->getKppValue() ? " · КПП: " . htmlspecialchars((string)$legal->getKppValue(), ENT_QUOTES, "UTF-8") : "" ?></span>
                            <?php endif; ?>
                        </span>
                        <button type="button" class="Evacms_Basket__iconBtn js-eb-legal-edit" data-item-id="<?= $id ?>" aria-label="Редактировать организацию">
                            <span class="mdi mdi-pencil-outline" aria-hidden="true"></span>
                        </button>
                    </label>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="Evacms_Basket__modalFooter Evacms_Basket__modalFooterStack">
            <button type="button" class="<?= htmlspecialchars($secondaryBtnClass, ENT_QUOTES, "UTF-8") ?> Evacms_Basket__modalBtn js-eb-legal-add">
                <span>Добавить организацию</span>
            </button>
            <button type="button" class="<?= htmlspecialchars($primaryBtnClass, ENT_QUOTES, "UTF-8") ?> Evacms_Basket__modalBtn js-eb-legal-confirm">
                <span>Выбрать</span>
            </button>
        </div>
    </div>
</div>
