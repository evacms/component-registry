<?php
if (!defined("EVA_READY_TO_FIRE")) die();
/** @var Component $this */
/** @var array $props */

$itemId = (int)($props["item_id"] ?? 0);
$userId = evaLink::getUser()->IsAuthorized() ? (int)evaLink::getUserModel()->getIdValue() : 0;
$primaryBtnClass = trim((string)($props["primary_btn_class"] ?? "btnPrimary")) ?: "btnPrimary";

$model = null;
if ($itemId > 0 && $userId > 0 && class_exists(\Eva\GeneratedModels\ShopRecipientBlender::class)) {
    try {
        $model = \Eva\GeneratedModels\ShopRecipientBlender::create()
            ->addImprovedWhere([\Eva\Sql\Where::field("owner")->eq($userId)])
            ->getModelById($itemId);
    } catch (\Throwable $e) {
        $model = null;
    }
}
$this->appendProps(["owner" => $userId]);
?>
<div id="<?= $this->getId() ?>" class="Evacms_Basket__modal" role="dialog" aria-modal="true" aria-label="<?= $itemId ? "Редактирование получателя" : "Новый получатель" ?>">
    <div class="Evacms_Basket__modalBackdrop js-eb-re-cancel"></div>
    <div class="Evacms_Basket__modalDialog">
        <div class="Evacms_Basket__modalHeader">
            <h4 class="Evacms_Basket__modalTitle"><?= $itemId ? "Редактирование получателя" : "Новый получатель" ?></h4>
            <button type="button" class="Evacms_Basket__modalClose js-eb-re-cancel" aria-label="Закрыть">
                <span class="mdi mdi-close" aria-hidden="true"></span>
            </button>
        </div>

        <div class="Evacms_Basket__modalBody">
            <div class="Evacms_Basket__formGrid">
                <div class="Evacms_Basket__field is-full">
                    <label class="Evacms_Basket__label">ФИО <span class="Evacms_Basket__req">*</span></label>
                    <input type="text" class="Evacms_Basket__input" name="name" value="<?= htmlspecialchars((string)($model ? $model->getNameValue() : ""), ENT_QUOTES, "UTF-8") ?>" />
                </div>
                <div class="Evacms_Basket__field">
                    <label class="Evacms_Basket__label">Телефон <span class="Evacms_Basket__req">*</span></label>
                    <input type="tel" class="Evacms_Basket__input" name="tel" value="<?= htmlspecialchars((string)($model ? $model->getTelValue() : ""), ENT_QUOTES, "UTF-8") ?>" />
                </div>
                <div class="Evacms_Basket__field">
                    <label class="Evacms_Basket__label">E-mail</label>
                    <input type="email" class="Evacms_Basket__input" name="email" value="<?= htmlspecialchars((string)($model ? $model->getEmailValue() : ""), ENT_QUOTES, "UTF-8") ?>" />
                </div>
            </div>
            <div class="Evacms_Basket__formErrors js-eb-re-errors" role="alert"></div>
        </div>

        <div class="Evacms_Basket__modalFooter">
            <?php if ($itemId > 0): ?>
                <button type="button" class="Evacms_Basket__dangerLink js-eb-re-delete" data-item-id="<?= $itemId ?>">Удалить</button>
            <?php endif; ?>
            <div class="Evacms_Basket__modalFooterRight">
                <button type="button" class="Evacms_Basket__linkBtn js-eb-re-cancel">Отмена</button>
                <button type="button" class="<?= htmlspecialchars($primaryBtnClass, ENT_QUOTES, "UTF-8") ?> js-eb-re-save">
                    <span>Сохранить</span>
                </button>
            </div>
        </div>
    </div>
</div>
