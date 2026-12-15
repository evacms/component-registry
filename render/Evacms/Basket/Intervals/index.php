<?php
if (!defined("EVA_READY_TO_FIRE")) die();
/** @var Component $this */
/** @var array $props */

$calc = evaLink::$evaPool["_evacms_basket_calc"] ?? null;
if (!is_array($calc)) {
    $calc = \Eva\shop\Basket::create()->load()->calculateWithHandlers();
    evaLink::$evaPool["_evacms_basket_calc"] = $calc;
}

$intervals = !empty($calc["delivery"]["detail"]["time_intervals"]) && is_array($calc["delivery"]["detail"]["time_intervals"])
    ? $calc["delivery"]["detail"]["time_intervals"]
    : [];
$currency = trim((string)($props["currency"] ?? "")) ?: (string)($calc["currency"] ?? "RUB");

$startDate = "";
$startTime = "";
$endTime = "";
if (!empty($intervals) && !empty($calc["courier"]["start_date"]) && !empty($calc["courier"]["end_date"])) {
    try {
        $start = new DateTime((string)$calc["courier"]["start_date"]);
        $end = new DateTime((string)$calc["courier"]["end_date"]);
        $startDate = $start->format("Y-m-d");
        $startTime = $start->format("H:i");
        $endTime = $end->format("H:i");
    } catch (\Throwable $e) {
        $startDate = "";
    }
}

$now = (new DateTime())->format("Y-m-d");
$tomorrow = (new DateTime("+1 day"))->format("Y-m-d");
$deliveryPrice = (float)($calc["delivery"]["summary"] ?? 0);
$days = ["пн", "вт", "ср", "чт", "пт", "сб", "вс"];
$months = ["", "янв", "фев", "мар", "апр", "мая", "июн", "июл", "авг", "сен", "окт", "ноя", "дек"];
?>
<div id="<?= $this->getId() ?>" class="Evacms_Basket__intervalsWrap<?= empty($intervals) ? " is-empty" : "" ?>">
    <?php if (!empty($intervals)): ?>
        <section class="Evacms_Basket__card Evacms_Basket__intervals">
            <div class="Evacms_Basket__cardHeader">
                <h3 class="Evacms_Basket__cardTitle">Дата и время доставки</h3>
            </div>

            <div class="Evacms_Basket__datePills" role="tablist">
                <?php foreach ($intervals as $idx => $interval):
                    $dateStr = (string)($interval["date"] ?? "");
                    $isActive = ($dateStr === $startDate) || ($startDate === "" && (!empty($interval["first_min_price"]) || $idx === 0));
                    $hasTime = !empty($interval["intervals"]["have_time"]);
                    $label = $dateStr;
                    if ($dateStr === $now) {
                        $label = "Сегодня";
                    } elseif ($dateStr === $tomorrow) {
                        $label = "Завтра";
                    } elseif ($dateStr !== "") {
                        try {
                            $dt = new DateTime($dateStr);
                            $dayIdx = (int)$dt->format("N") - 1;
                            $monthIdx = (int)$dt->format("n");
                            $label = $dt->format("j") . " " . ($months[$monthIdx] ?? "") . ", " . ($days[$dayIdx] ?? "");
                        } catch (\Throwable $e) {
                            $label = $dateStr;
                        }
                    }
                    ?>
                    <button type="button"
                            role="tab"
                            class="Evacms_Basket__datePill js-eb-date-pill<?= $isActive ? " is-selected" : "" ?><?= !$hasTime ? " is-disabled" : "" ?>"
                            data-date="<?= htmlspecialchars($dateStr, ENT_QUOTES, "UTF-8") ?>"
                            aria-selected="<?= $isActive ? "true" : "false" ?>">
                        <?= htmlspecialchars($label, ENT_QUOTES, "UTF-8") ?>
                    </button>
                <?php endforeach; ?>
            </div>

            <?php foreach ($intervals as $idx => $interval):
                $dateStr = (string)($interval["date"] ?? "");
                $isActive = ($dateStr === $startDate) || ($startDate === "" && (!empty($interval["first_min_price"]) || $idx === 0));
                $hasTime = !empty($interval["intervals"]["have_time"]);
                $allItems = is_array($interval["intervals"]["items"] ?? null) ? $interval["intervals"]["items"] : [];
                $toHour = array_values(array_filter($allItems, function ($it) {
                    return ($it["end"] ?? "") === ($it["start"] ?? "");
                }));
                $toInterval = array_values(array_filter($allItems, function ($it) {
                    return ($it["end"] ?? "") !== ($it["start"] ?? "");
                }));
                $isHourMode = ($startDate === $dateStr && $startTime !== "" && $endTime === $startTime);
                ?>
                <div class="Evacms_Basket__datePanel js-eb-date-panel<?= $isActive ? "" : " is-hidden" ?>" data-date="<?= htmlspecialchars($dateStr, ENT_QUOTES, "UTF-8") ?>">
                    <?php if ($hasTime): ?>
                        <div class="Evacms_Basket__formGrid">
                            <div class="Evacms_Basket__field">
                                <label class="Evacms_Basket__label">Удобный интервал</label>
                                <select class="Evacms_Basket__select js-eb-interval-select">
                                    <option value="">Выбрать интервал</option>
                                    <?php foreach ($toInterval as $it):
                                        $sel = ($dateStr === $startDate && ($it["start"] ?? "") === $startTime && ($it["end"] ?? "") === $endTime);
                                        $price = (float)($it["price"] ?? 0) + $deliveryPrice;
                                        $priceStr = $price > 0 ? moneyFormatter($price, $currency) : "бесплатно";
                                        ?>
                                        <option value="<?= htmlspecialchars($dateStr . " " . ($it["start"] ?? "") . "-" . ($it["end"] ?? ""), ENT_QUOTES, "UTF-8") ?>"
                                                data-date="<?= htmlspecialchars($dateStr, ENT_QUOTES, "UTF-8") ?>"
                                                data-start-time="<?= htmlspecialchars((string)($it["start"] ?? ""), ENT_QUOTES, "UTF-8") ?>"
                                                data-end-time="<?= htmlspecialchars((string)($it["end"] ?? ""), ENT_QUOTES, "UTF-8") ?>"
                                                <?= $sel ? "selected" : "" ?>
                                                <?= !empty($it["disabled"]) ? "disabled" : "" ?>>
                                            <?= htmlspecialchars(($it["start"] ?? "") . " — " . ($it["end"] ?? "") . " (" . $priceStr . ")", ENT_QUOTES, "UTF-8") ?>
                                        </option>
                                    <?php endforeach; ?>
                                    <?php if (!empty($toHour)): ?>
                                        <option value="choose_hours" <?= $isHourMode ? "selected" : "" ?>>Указать точное время</option>
                                    <?php endif; ?>
                                </select>
                            </div>

                            <?php if (!empty($toHour)): ?>
                                <div class="Evacms_Basket__field js-eb-hours-wrap<?= $isHourMode ? "" : " is-hidden" ?>">
                                    <label class="Evacms_Basket__label">Точное время</label>
                                    <select class="Evacms_Basket__select js-eb-interval-select js-eb-hours-select">
                                        <option value="">Выбрать время</option>
                                        <?php foreach ($toHour as $it):
                                            $sel = ($dateStr === $startDate && ($it["start"] ?? "") === $startTime && ($it["end"] ?? "") === $endTime);
                                            $price = (float)($it["price"] ?? 0) + $deliveryPrice;
                                            $priceStr = $price > 0 ? moneyFormatter($price, $currency) : "бесплатно";
                                            ?>
                                            <option value="<?= htmlspecialchars($dateStr . " " . ($it["start"] ?? ""), ENT_QUOTES, "UTF-8") ?>"
                                                    data-date="<?= htmlspecialchars($dateStr, ENT_QUOTES, "UTF-8") ?>"
                                                    data-start-time="<?= htmlspecialchars((string)($it["start"] ?? ""), ENT_QUOTES, "UTF-8") ?>"
                                                    data-end-time="<?= htmlspecialchars((string)($it["end"] ?? ""), ENT_QUOTES, "UTF-8") ?>"
                                                    <?= $sel ? "selected" : "" ?>
                                                    <?= !empty($it["disabled"]) ? "disabled" : "" ?>>
                                                <?= htmlspecialchars(($it["start"] ?? "") . " (" . $priceStr . ")", ENT_QUOTES, "UTF-8") ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            <?php endif; ?>
                        </div>
                    <?php else: ?>
                        <div class="Evacms_Basket__emptyNote">
                            К сожалению, в этот день доставка недоступна. Выберите другую дату.
                        </div>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        </section>
    <?php endif; ?>
</div>
