<?php
if (!defined("EVA_READY_TO_FIRE")) die();
/** @var Component $this */
/** @var array $props */

$userId = evaLink::getUser()->IsAuthorized() ? (int)evaLink::getUserModel()->getIdValue() : 0;
$list = [];
if ($userId > 0 && class_exists(\Eva\GeneratedModels\ShopClientAddressBlender::class)) {
    try {
        $list = \Eva\GeneratedModels\ShopClientAddressBlender::create()
            ->addImprovedWhere([\Eva\Sql\Where::field("owner")->eq($userId)])
            ->addOrder("id", "desc")
            ->getModelList();
    } catch (\Throwable $e) {
        $list = [];
    }
}

$selectedId = (int)($props["selected_id"] ?? 0);
$primaryBtnClass = trim((string)($props["primary_btn_class"] ?? "btnPrimary")) ?: "btnPrimary";
$secondaryBtnClass = trim((string)($props["secondary_btn_class"] ?? "btnSecondary")) ?: "btnSecondary";
?>
<div id="<?= $this->getId() ?>" class="Evacms_Basket__modal" role="dialog" aria-modal="true" aria-label="Выбор адреса доставки">
    <div class="Evacms_Basket__modalBackdrop js-eb-addr-cancel"></div>
    <div class="Evacms_Basket__modalDialog">
        <div class="Evacms_Basket__modalHeader">
            <h4 class="Evacms_Basket__modalTitle">Мои адреса</h4>
            <button type="button" class="Evacms_Basket__modalClose js-eb-addr-cancel" aria-label="Закрыть">
                <span class="mdi mdi-close" aria-hidden="true"></span>
            </button>
        </div>

        <div class="Evacms_Basket__modalBody">
            <div class="Evacms_Basket__radioList">
                <?php foreach ($list as $val):
                    $id = (int)$val->getIdValue();
                    $addrModel = $val->getAddressModel();
                    $isSel = ($id === $selectedId);
                    ?>
                    <label class="Evacms_Basket__radioCard js-eb-addr-item<?= $isSel ? " is-selected" : "" ?>" data-address-id="<?= $id ?>">
                        <span class="Evacms_Basket__radioControl">
                            <input type="radio" class="js-eb-addr-radio" name="evacms_basket_address_selector" value="<?= $id ?>" <?= $isSel ? "checked" : "" ?> />
                            <span></span>
                        </span>
                        <span class="Evacms_Basket__radioBody">
                            <span class="Evacms_Basket__radioTitle"><?= htmlspecialchars((string)($addrModel ? $addrModel->getShortAddressValue() : ""), ENT_QUOTES, "UTF-8") ?></span>
                            <?php if ($addrModel && $addrModel->getFullAddressValue()): ?>
                                <span class="Evacms_Basket__radioDesc"><?= htmlspecialchars((string)$addrModel->getFullAddressValue(), ENT_QUOTES, "UTF-8") ?></span>
                            <?php endif; ?>
                        </span>
                        <button type="button" class="Evacms_Basket__iconBtn js-eb-addr-edit" data-address-id="<?= $id ?>" aria-label="Редактировать адрес">
                            <span class="mdi mdi-pencil-outline" aria-hidden="true"></span>
                        </button>
                    </label>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="Evacms_Basket__modalFooter Evacms_Basket__modalFooterStack">
            <button type="button" class="<?= htmlspecialchars($secondaryBtnClass, ENT_QUOTES, "UTF-8") ?> Evacms_Basket__modalBtn js-eb-addr-add">
                <span>Добавить адрес</span>
            </button>
            <button type="button" class="<?= htmlspecialchars($primaryBtnClass, ENT_QUOTES, "UTF-8") ?> Evacms_Basket__modalBtn js-eb-addr-confirm">
                <span>Выбрать</span>
            </button>
        </div>
    </div>
</div>
