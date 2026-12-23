<?
use Bitrix\Main\Page\Asset;

require($_SERVER["DOCUMENT_ROOT"] . "/bitrix/header.php");

$APPLICATION->SetTitle("ДЗ #1: Создание и настройка проекта в VScode");

Asset::getInstance()->addCss('//cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css');


?>
<h1 class="mb-3"><? $APPLICATION->ShowTitle() ?></h1>

<h4 class="mb-3">Пояснительная записка</h4>
    <div>
        <ul>
            <li>
                Настроено FTP подключение + Mappings
                <div><img src="img.png"></div>
                <div><img src="img_2.png"></div>
                <br>
            </li>
            <li>
                Настроено SSH подключение по ключу + Mappings
                <div><img src="img_1.png"></div>
                <div><img src="img_3.png"></div>
            </li>
        </ul>
        * работаю в phpStorm
    </div>
<br>
<br>
<hr>




<? require($_SERVER["DOCUMENT_ROOT"] . "/bitrix/footer.php"); ?>