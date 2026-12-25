<?php

require($_SERVER["DOCUMENT_ROOT"] . "/bitrix/header.php"); ?>

<?php

use Bitrix\Main\Localization\Loc;
use App\Debug\Log;

Log::cleanLog(fileName: 'exceptions');
?>
    <p>
        <a href="/local/logs/exceptions.log"><?= Loc::getMessage("OTUS_HW2_CLEAREXCEPTION_SUCCESS") ?></a>
    </p>

<?php
require($_SERVER["DOCUMENT_ROOT"] . "/bitrix/footer.php"); ?>