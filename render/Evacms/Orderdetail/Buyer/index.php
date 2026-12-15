<?php
if (!defined("EVA_READY_TO_FIRE")) die();
/** @var Component $this */
/** @var array $props */

$buyer = is_array($props["buyer"] ?? null) ? $props["buyer"] : [];
$recipient = is_array($props["recipient"] ?? null) ? $props["recipient"] : [];
$address = is_array($props["address"] ?? null) ? $props["address"] : [];

$fio = trim((string)($buyer["fio"] ?? ($address["fio"] ?? "")));
$email = trim((string)($buyer["email"] ?? ($address["email"] ?? "")));
$tel = trim((string)($buyer["tel"] ?? ($address["tel"] ?? "")));
$isLegal = (($buyer["client_type"] ?? "") === "legal") || !empty($buyer["legal_inn"]);
$recipientNotMe = !empty($recipient["recipient_not_me"]);
?>
<section id="<?= $this->getId() ?>" class="Evacms_Orderdetail__card">
    <div class="Evacms_Orderdetail__cardHeader">
        <h3 class="Evacms_Orderdetail__cardTitle">Покупатель</h3>
    </div>

    <div class="Evacms_Orderdetail__kvList">
        <?php if ($isLegal): ?>
            <?php if (!empty($buyer["legal_name"])): ?>
                <div class="Evacms_Orderdetail__kvStrong"><?= htmlspecialchars((string)$buyer["legal_name"], ENT_QUOTES, "UTF-8") ?></div>
            <?php endif; ?>
            <?php if (!empty($buyer["legal_inn"])): ?>
                <div class="Evacms_Orderdetail__kvLine"><span>ИНН:</span> <?= htmlspecialchars((string)$buyer["legal_inn"], ENT_QUOTES, "UTF-8") ?></div>
            <?php endif; ?>
            <?php if (!empty($buyer["legal_kpp"])): ?>
                <div class="Evacms_Orderdetail__kvLine"><span>КПП:</span> <?= htmlspecialchars((string)$buyer["legal_kpp"], ENT_QUOTES, "UTF-8") ?></div>
            <?php endif; ?>
            <?php if (!empty($buyer["legal_ogrn"])): ?>
                <div class="Evacms_Orderdetail__kvLine"><span>ОГРН:</span> <?= htmlspecialchars((string)$buyer["legal_ogrn"], ENT_QUOTES, "UTF-8") ?></div>
            <?php endif; ?>
            <?php if (!empty($buyer["legal_address"])): ?>
                <div class="Evacms_Orderdetail__kvLine"><span>Юр. адрес:</span> <?= htmlspecialchars((string)$buyer["legal_address"], ENT_QUOTES, "UTF-8") ?></div>
            <?php endif; ?>
            <?php if (!empty($buyer["legal_bank_name"]) || !empty($buyer["legal_bank_bik"]) || !empty($buyer["legal_rs"])): ?>
                <div class="Evacms_Orderdetail__kvDivider"></div>
                <?php if (!empty($buyer["legal_bank_name"])): ?>
                    <div class="Evacms_Orderdetail__kvLine"><?= htmlspecialchars((string)$buyer["legal_bank_name"], ENT_QUOTES, "UTF-8") ?></div>
                <?php endif; ?>
                <?php if (!empty($buyer["legal_bank_bik"])): ?>
                    <div class="Evacms_Orderdetail__kvLine"><span>БИК:</span> <?= htmlspecialchars((string)$buyer["legal_bank_bik"], ENT_QUOTES, "UTF-8") ?></div>
                <?php endif; ?>
                <?php if (!empty($buyer["legal_rs"])): ?>
                    <div class="Evacms_Orderdetail__kvLine"><span>Р/с:</span> <?= htmlspecialchars((string)$buyer["legal_rs"], ENT_QUOTES, "UTF-8") ?></div>
                <?php endif; ?>
                <?php if (!empty($buyer["legal_bank_ks"])): ?>
                    <div class="Evacms_Orderdetail__kvLine"><span>К/с:</span> <?= htmlspecialchars((string)$buyer["legal_bank_ks"], ENT_QUOTES, "UTF-8") ?></div>
                <?php endif; ?>
            <?php endif; ?>
            <?php if ($fio !== "" || $email !== "" || $tel !== ""): ?>
                <div class="Evacms_Orderdetail__kvDivider"></div>
            <?php endif; ?>
        <?php endif; ?>

        <?php if ($fio !== ""): ?>
            <div class="Evacms_Orderdetail__kvStrong"><?= htmlspecialchars($fio, ENT_QUOTES, "UTF-8") ?></div>
        <?php endif; ?>
        <?php if ($email !== ""): ?>
            <div class="Evacms_Orderdetail__kvLine"><?= htmlspecialchars($email, ENT_QUOTES, "UTF-8") ?></div>
        <?php endif; ?>
        <?php if ($tel !== ""): ?>
            <div class="Evacms_Orderdetail__kvLine"><?= htmlspecialchars($tel, ENT_QUOTES, "UTF-8") ?></div>
        <?php endif; ?>
        <?php if (!$isLegal && $fio === "" && $email === "" && $tel === ""): ?>
            <div class="Evacms_Orderdetail__emptyNote">Данные покупателя не указаны</div>
        <?php endif; ?>
    </div>

    <?php if ($recipientNotMe): ?>
        <div class="Evacms_Orderdetail__subBlock">
            <div class="Evacms_Orderdetail__subTitle">Получатель</div>
            <div class="Evacms_Orderdetail__kvList">
                <?php if (!empty($recipient["fio"])): ?>
                    <div class="Evacms_Orderdetail__kvStrong"><?= htmlspecialchars((string)$recipient["fio"], ENT_QUOTES, "UTF-8") ?></div>
                <?php endif; ?>
                <?php if (!empty($recipient["tel"])): ?>
                    <div class="Evacms_Orderdetail__kvLine"><?= htmlspecialchars((string)$recipient["tel"], ENT_QUOTES, "UTF-8") ?></div>
                <?php endif; ?>
                <?php if (!empty($recipient["email"])): ?>
                    <div class="Evacms_Orderdetail__kvLine"><?= htmlspecialchars((string)$recipient["email"], ENT_QUOTES, "UTF-8") ?></div>
                <?php endif; ?>
            </div>
        </div>
    <?php endif; ?>
</section>
