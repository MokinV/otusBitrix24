<?php

require($_SERVER["DOCUMENT_ROOT"] . "/bitrix/header.php");
$APPLICATION->SetTitle("Ошибка для exception");
?>
<?php

use Bitrix\Main\Localization\Loc;
use App\Debug\Log;

?>
<ul class="list-group">
    <li class="list-group-item">
        <a href="/local/logs/exceptions.log">Файл лога</a>
    </li>
</ul>
<?php
throw new Exception(Loc::getMessage("OTUS_HW2_TESTEXCEPTION"));
?>

<?php
require($_SERVER["DOCUMENT_ROOT"] . "/bitrix/footer.php"); ?>
