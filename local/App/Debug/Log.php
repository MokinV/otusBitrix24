<?php


namespace App\Debug;

/*
 * \App\Debug\Log::addLog('OnBeforeHLEAdd');
 */

use Bitrix\Main\Application;
use Bitrix\Main\Diag\ExceptionHandlerFormatter;
use Bitrix\Main\Diag\FileExceptionHandlerLog;
use Bitrix\Main\IO\Directory;
use Bitrix\Main\IO\File;
use Bitrix\Main\IO\FileNotFoundException;
use Bitrix\Main\Type\DateTime;

class Log extends FileExceptionHandlerLog
{
    private $level;
    private const string PREFIX = 'OTUS ';
    private const string DIR = '/local/logs/';

    /**
     * @return string
     */
    private static function getLogsDir(): string
    {
        $dir = Application::getDocumentRoot() . self::DIR;
        Directory::createDirectory($dir);

        return $dir;
    }

    /**
     * Запись в лог
     *
     * @param $message
     * @param false $clear
     * @param string $fileName
     * @param bool $timeVersion
     * @return void
     * @throws FileNotFoundException
     */
    public static function addLog(
        $message,
        bool $clear = false,
        string $fileName = 'custom',
        bool $timeVersion = true
    ): void {
        $name = $fileName;

        if ($timeVersion) {
            $name .= '_' . (new DateTime())->format('d.m.Y');
        }
        $name .= '.log';

        $file = new File(self::getLogsDir() . $name);

        $record = (new DateTime())->format('d.m.Y H:i:s');
        $record .= "\n";
        $record .= print_r($message, true);
        $record .= "\n---\n";

        if ($clear || !$file->isExists()) {
            $file->putContents($record);
            return;
        }

        $file->putContents($file->getContents() . $record);
    }

    /**
     * @param string $fileName
     * @return void
     */
    public static function cleanLog(string $fileName = 'custom'): void
    {
        $file = new File(self::getLogsDir() . $fileName . '.log');

        if (!$file->isExists()) {
            return;
        }

        $file->putContents('');
    }

    /**
     * @param $exception
     * @param $logType
     * @return void
     */
    public function write($exception, $logType): void
    {
        $text = ExceptionHandlerFormatter::format($exception, false, $this->level);

        $context = [
            'type' => static::logTypeToString($logType),
        ];

        $logLevel = static::logTypeToLevel($logType);

        $message = "{date} - Host: {host} - {type} - {$text}\n";

        // Добавляем префикс OTUS в начало каждой строки
        $lines = explode("\n", $message);
        foreach ($lines as &$line) {
            if ($line !== '') {
                $line = self::PREFIX . $line;
            }
        }
        unset($line);

        $message = implode("\n", $lines);

        $this->logger->log($logLevel, $message, $context);
    }
}