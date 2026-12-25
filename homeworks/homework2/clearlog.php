<?php

require($_SERVER["DOCUMENT_ROOT"] . "/bitrix/header.php"); ?>

<?php

use Bitrix\Main\Localization\Loc;
use App\Debug\Log;

Log::cleanLog(fileName: 'log_custom');
?>
    <p>
        <a href="/local/logs/log_custom.log"><?= Loc::getMessage("OTUS_HW2_CLEAR_SUCCESS") ?></a>
    </p>

<?php
require($_SERVER["DOCUMENT_ROOT"] . "/bitrix/footer.php"); ?>