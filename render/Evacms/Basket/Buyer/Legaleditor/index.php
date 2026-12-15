<?php
if (!defined("EVA_READY_TO_FIRE")) die();
/** @var Component $this */
/** @var array $props */

$itemId = (int)($props["item_id"] ?? 0);
$userId = evaLink::getUser()->IsAuthorized() ? (int)evaLink::getUserModel()->getIdValue() : 0;
$useDadata = !empty($props["use_dadata"]);
$primaryBtnClass = trim((string)($props["primary_btn_class"] ?? "btnPrimary")) ?: "btnPrimary";

$model = null;
if ($itemId > 0 && $userId > 0 && class_exists(\Eva\GeneratedModels\ShopBuyerBlender::class)) {
    try {
        $model = \Eva\GeneratedModels\ShopBuyerBlender::create()
            ->addImprovedWhere([\Eva\Sql\Where::field("owner")->eq($userId)])
            ->getModelById($itemId);
    } catch (\Throwable $e) {
        $model = null;
    }
}

$legal = $model ? $model->getLegalEntityModel() : null;
$this->appendProps(["owner" => $userId]);
?>
<div id="<?= $this->getId() ?>" class="Evacms_Basket__modal" role="dialog" aria-modal="true" aria-label="<?= $itemId ? "Редактирование организации" : "Добавление организации" ?>" data-use-dadata="<?= $useDadata ? "1" : "0" ?>">
    <div class="Evacms_Basket__modalBackdrop js-eb-le-cancel"></div>
    <div class="Evacms_Basket__modalDialog is-wide">
        <div class="Evacms_Basket__modalHeader">
            <h4 class="Evacms_Basket__modalTitle"><?= $itemId ? "Редактирование организации" : "Новая организация" ?></h4>
            <button type="button" class="Evacms_Basket__modalClose js-eb-le-cancel" aria-label="Закрыть">
                <span class="mdi mdi-close" aria-hidden="true"></span>
            </button>
        </div>

        <div class="Evacms_Basket__modalBody">
            <div class="Evacms_Basket__formGrid">
                <div class="Evacms_Basket__field">
                    <label class="Evacms_Basket__label">ИНН <span class="Evacms_Basket__req">*</span></label>
                    <input type="text" class="Evacms_Basket__input" name="legal_entity__inn" value="<?= htmlspecialchars((string)($legal ? $legal->getInnValue() : ""), ENT_QUOTES, "UTF-8") ?>" />
                </div>
                <div class="Evacms_Basket__field">
                    <label class="Evacms_Basket__label">КПП</label>
                    <input type="text" class="Evacms_Basket__input" name="legal_entity__kpp" value="<?= htmlspecialchars((string)($legal ? $legal->getKppValue() : ""), ENT_QUOTES, "UTF-8") ?>" />
                </div>
                <div class="Evacms_Basket__field">
                    <label class="Evacms_Basket__label">ОГРН</label>
                    <input type="text" class="Evacms_Basket__input" name="legal_entity__ogrn" value="<?= htmlspecialchars((string)($legal ? $legal->getOgrnValue() : ""), ENT_QUOTES, "UTF-8") ?>" />
                </div>
                <div class="Evacms_Basket__field">
                    <label class="Evacms_Basket__label">Название компании</label>
                    <input type="text" class="Evacms_Basket__input" name="legal_entity__name" value="<?= htmlspecialchars((string)($legal ? $legal->getNameValue() : ""), ENT_QUOTES, "UTF-8") ?>" />
                </div>
                <div class="Evacms_Basket__field">
                    <label class="Evacms_Basket__label">Расчётный счёт <span class="Evacms_Basket__req">*</span></label>
                    <input type="text" class="Evacms_Basket__input" name="legal_entity__rs" value="<?= htmlspecialchars((string)($legal ? $legal->getRsValue() : ""), ENT_QUOTES, "UTF-8") ?>" />
                </div>
                <div class="Evacms_Basket__field">
                    <label class="Evacms_Basket__label">БИК <span class="Evacms_Basket__req">*</span></label>
                    <input type="text" class="Evacms_Basket__input" name="legal_entity__bank_bik" value="<?= htmlspecialchars((string)($legal ? $legal->getBankBikValue() : ""), ENT_QUOTES, "UTF-8") ?>" />
                </div>
                <div class="Evacms_Basket__field">
                    <label class="Evacms_Basket__label">Корр. счёт</label>
                    <input type="text" class="Evacms_Basket__input" name="legal_entity__bank_ks" value="<?= htmlspecialchars((string)($legal ? $legal->getBankKsValue() : ""), ENT_QUOTES, "UTF-8") ?>" />
                </div>
                <div class="Evacms_Basket__field">
                    <label class="Evacms_Basket__label">Название банка</label>
                    <input type="text" class="Evacms_Basket__input" name="legal_entity__bank_name" value="<?= htmlspecialchars((string)($legal ? $legal->getBankNameValue() : ""), ENT_QUOTES, "UTF-8") ?>" />
                </div>
                <div class="Evacms_Basket__field is-full">
                    <label class="Evacms_Basket__label">Юридический адрес</label>
                    <input type="text" class="Evacms_Basket__input" name="legal_address" value="<?= htmlspecialchars((string)($model ? $model->getLegalAddressValue() : ""), ENT_QUOTES, "UTF-8") ?>" />
                </div>
            </div>
            <div class="Evacms_Basket__formErrors js-eb-le-errors" role="alert"></div>
        </div>

        <div class="Evacms_Basket__modalFooter">
            <?php if ($itemId > 0): ?>
                <button type="button" class="Evacms_Basket__dangerLink js-eb-le-delete" data-item-id="<?= $itemId ?>">Удалить</button>
            <?php endif; ?>
            <div class="Evacms_Basket__modalFooterRight">
                <button type="button" class="Evacms_Basket__linkBtn js-eb-le-cancel">Отмена</button>
                <button type="button" class="<?= htmlspecialchars($primaryBtnClass, ENT_QUOTES, "UTF-8") ?> js-eb-le-save">
                    <span>Сохранить</span>
                </button>
            </div>
        </div>
    </div>
</div>
