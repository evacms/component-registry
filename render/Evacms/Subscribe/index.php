<?php
/**
 * Created by PhpStorm.
 * User: vallefor
 * Date: 16.01.19
 * Time: 12:51
 */

use Eva\dynamicBlender;
use Eva\Newsletters\ListsJoinerEditor;
use Eva\Newsletters\MailValidator;
use Eva\userBlender;

/** @var $this Component */

if (!defined("EVA_READY_TO_FIRE")) die();
$errors=array();
$allOk=-1;
if(!empty($props["email"])) {
    $allOk=0;
    if(!$props["accept"]) {
        $errors[]="Вы не дали согласие на обработку персональных данных.";
    }
    $validator= MailValidator::getInstance();
    if($validator->filterCheck($props["email"])) {

        /*$registered= userBlender::create()
            ->addWhere(array("email"=>$props["email"]))
            ->getFirst();

        if(!$registered) {
            $errors[]="Вы должны быть зарегистрированным пользователем.";
        }*/


        if(!$errors) {

            $allOk=1;
	        $nl = new Eva\Newsletters\ContactsEditor();
	        $contactId = $nl->setProps(array("email" => $props["email"]))
		        ->setListsIds(array(7, 8))
                ->setAllowUpdate(true)
		        ->addContact();
	        if($contactId) {
		        ListsJoinerEditor::create()
			        ->addContactsList(array($contactId), array(1));
	        }



	        /*
	        $already= dynamicBlender::create()
                ->getDynamic(evaLink::$evaPool["coins_cat"])
                ->addWhere(array("name"=>"Подписка: {$props["email"]}","property_for_user"=>$registered["id"]))
                ->getFirst();

	        if($already) {
                $errors[]="Вы уже получали бонусы за подписку.";
            }

	        if(!$errors) {
                $date=new DateTime();
                $expiry=$date->modify("30 days")->format("Y-m-d H:i:s");
                MagicConins::changeuserCoins($registered["id"],false, 300, "Подписка: {$props["email"]}", $expiry);
                $allOk=1;
	        }
	        */
        }
    } else {
        $errors[]="Емайл введен с ошибкой.";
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