<?php
/**
 * Created by PhpStorm.
 * User: vallefor
 * Date: 16.01.19
 * Time: 12:51
 */

use Eva\CategoriesRegistry;
use Eva\GeneratedModels\NewslettersContact;
use Eva\GeneratedModels\NewslettersContactBlender;
use Eva\GeneratedModels\NewslettersContactLists;
use Eva\GeneratedModels\NewslettersContactsListBlender;
use Eva\Sql\Where;
use EvaConst\NewslettersContactConst;

/** @var $this Component */

if (!defined("EVA_READY_TO_FIRE")) die();
$errors = [];
$allOk = -1;
$email = trim((string)($props["email"] ?? ""));
$isSubmitted = array_key_exists("email", $props) && ($email !== "" || array_key_exists("accept", $props));

if ($isSubmitted) {
    $allOk = 0;
    if (empty($props["accept"])) {
        $errors[] = "Вы не дали согласие на обработку персональных данных.";
    }
    if ($email === "" || !filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email, "UTF-8") > 150) {
        $errors[] = "Емайл введен с ошибкой.";
    }

    $listId = 0;
    if (empty($errors)) {
        $listId = (int)$this->getPropOrOption("list_to_subscribe");
        if (
            !class_exists(NewslettersContact::class)
            || !CategoriesRegistry::getInstance()->isCategoryReady("newsletters_contact")
            || !CategoriesRegistry::getInstance()->isCategoryReady("newsletters_contacts_list")
        ) {
            $errors[] = "Модуль рассылок не настроен.";
        } elseif ($listId <= 0) {
            $errors[] = "Не указан список рассылки для подписки.";
        } else {
            $listModel = NewslettersContactsListBlender::create()
                ->setSelect(["id"])
                ->getModelById($listId);
            if (!$listModel) {
                $errors[] = "Список рассылки не найден.";
            }
        }
    }

    if (empty($errors)) {
        $normalizedEmail = mb_strtolower($email, "UTF-8");
        $curContact = NewslettersContactBlender::create()
            ->addImprovedWhere([
                Where::field(NewslettersContactConst::field_email)->eq($normalizedEmail),
            ])
            ->getModelFirst();

        if ($curContact) {
            $curListIds = array_map("intval", $curContact->getLists()->getColumn("lists"));
            $needUpdate = false;

            if (!in_array($listId, $curListIds, true)) {
                $curContact->getLists()->pushValue(
                    NewslettersContactLists::createBlank()->setValue($listId)
                );
                $needUpdate = true;
            }

            $unsubLists = $curContact->getManualUnsubscribedLists();
            $unsubIds = array_map("intval", $unsubLists->getColumn("manual_unsubscribed_lists"));
            if (in_array($listId, $unsubIds, true)) {
                $newUnsub = [];
                foreach ($unsubLists as $unsubItem) {
                    if ((int)$unsubItem->getValueValue() !== $listId) {
                        $newUnsub[] = $unsubItem;
                    }
                }
                $curContact->setManualUnsubscribedLists($newUnsub);
                $needUpdate = true;
            }

            if ($needUpdate) {
                if ($curContact->update()) {
                    $allOk = 1;
                } else {
                    $errors[] = "Не удалось оформить подписку. Попробуйте позже.";
                }
            } else {
                $allOk = 1;
            }
        } else {
            $newContact = NewslettersContact::createBlank()
                ->setEmail($normalizedEmail)
                ->setLists([
                    NewslettersContactLists::createBlank()->setValue($listId),
                ]);

            if ($newContact->insert()) {
                $allOk = 1;
            } else {
                $errors[] = "Не удалось оформить подписку. Попробуйте позже.";
            }
        }
    }
}
?>
<div id="<?= $this->getId() ?>" class="Evacms_Subscribe">
    <?php if ($allOk === 1): ?>
        <div class="Evacms_Subscribe__success" role="status">
            <span class="Evacms_Subscribe__successIcon mdi mdi-check-circle-outline" aria-hidden="true"></span>
            <div class="Evacms_Subscribe__successText">Подписка успешно оформлена. Спасибо!</div>
        </div>
    <?php endif; ?>
    <?php if ($allOk === -1 || $allOk === 0): ?>
        <form class="Evacms_Subscribe__form" novalidate>
            <div class="Evacms_Subscribe__row">
                <div class="Evacms_Subscribe__inputWrap">
                    <span class="Evacms_Subscribe__inputIcon mdi mdi-email-outline" aria-hidden="true"></span>
                    <input type="text"
                           inputmode="email"
                           autocomplete="email"
                           placeholder="Ваш адрес эл. почты"
                           aria-label="Ваш адрес эл. почты"
                           class="email Evacms_Subscribe__email"
                           value="<?= htmlspecialchars((string)($props["email"] ?? ""), ENT_QUOTES, "UTF-8") ?>" />
                </div>
                <div class="Evacms_Subscribe__btnWrap">
                    <button type="submit" class="<?= htmlspecialchars((string)$this->getOption("btn_sub_class"), ENT_QUOTES, "UTF-8") ?> Evacms_Subscribe__btn"><span>Подписаться</span></button>
                </div>
            </div>
            <div class="Evacms_Subscribe__checkboxWrap">
                <label class="Evacms_Subscribe__checkboxLabel">
                    <input type="checkbox" class="confirm accept Evacms_Subscribe__checkbox"<?= !empty($props["accept"]) ? ' checked="checked"' : '' ?> />
                    <span class="Evacms_Subscribe__checkboxBox" aria-hidden="true"></span>
                    <span class="Evacms_Subscribe__checkboxText"><?= htmlspecialchars((string)$this->getOption("chk_text"), ENT_QUOTES, "UTF-8") ?></span>
                </label>
            </div>
        </form>
        <?php if ($allOk === 0): ?>
            <div class="Evacms_Subscribe__errorWrap" role="alert">
                <?php foreach ($errors as $err): ?>
                    <div class="Evacms_Subscribe__errorItem">
                        <span class="Evacms_Subscribe__errorIcon mdi mdi-alert-circle-outline" aria-hidden="true"></span>
                        <span><?= htmlspecialchars((string)$err, ENT_QUOTES, "UTF-8") ?></span>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    <?php endif; ?>
</div>