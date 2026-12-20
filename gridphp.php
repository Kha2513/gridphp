<?php

namespace Kha2513\Gridphp;

class gridphp
{
    public static string $ip = "127.0.0.1";
    public static int $port = 64989;
    public static string $url = "roblox.com";

    public static function configurefromfile(?string $configPath = null): void
    {
        $path = $configPath ?? __DIR__ . '/../config.php';
        if (!is_file($path)) {
            return;
        }

        $config = require $path;
        if (!is_array($config)) {
            return;
        }

        if (isset($config['ip'])) {
            self::$ip = (string) $config['ip'];
        }
        if (isset($config['port'])) {
            self::$port = (int) $config['port'];
        }
        if (isset($config['url'])) {
            self::$url = (string) $config['url'];
        }
    }

    public static function requesturl(string $url, string $xml, string $action): string
    {
        return soapclient::send($action, $xml);
    }

    public static function openjob(
        string $script = 'print("Hello World!")',
        string $jobId = "helloworld",
        float $jobExpiration = 0.1
    ): string {
        $body = <<<EOT
        <ns1:OpenJob>
            <ns1:job>
                <ns1:id>$jobId</ns1:id>
                <ns1:expirationInSeconds>$jobExpiration</ns1:expirationInSeconds>
                <ns1:category>1</ns1:category>
                <ns1:cores>321</ns1:cores>
            </ns1:job>
            <ns1:script>
                <ns1:name>Script</ns1:name>
                <ns1:script>
                    $script
                </ns1:script>
            </ns1:script>
        </ns1:OpenJob>
        EOT;

        return soapclient::send('OpenJob', $body);
    }

    public static function helloworld(): string
    {
        return self::openjob('print("Hello World!")', "helloworld", 0.1);
    }

    public static function execute(string $script, string $jobID): string
    {
        $body = <<<EOT
        <ns1:Execute>
            <ns1:jobID>$jobID</ns1:jobID>
            <ns1:script>
                <ns1:name>Script</ns1:name>
                <ns1:script>
                    $script
                </ns1:script>
            </ns1:script>
        </ns1:Execute>
        EOT;

        return soapclient::send('Execute', $body);
    }
}
