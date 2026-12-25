<?php

require($_SERVER["DOCUMENT_ROOT"] . "/bitrix/header.php"); ?>

<?php

use Bitrix\Main\Localization\Loc;
use App\Debug\Log;

$APPLICATION->SetTitle("Добавление в лог");
?>
    <ul class="list-group">
        <li class="list-group-item">
            <a href="/local/logs/log_custom.log">Файл лога</a>,
            в лог добавленно '<?= Loc::getMessage("OTUS_HW2_TEST") ?>'
        </li>
    </ul>
<?php
Log::addLog(message: Loc::getMessage("OTUS_HW2_TEST"), fileName: 'log_custom');
?>

<?php
require($_SERVER["DOCUMENT_ROOT"] . "/bitrix/footer.php"); ?>