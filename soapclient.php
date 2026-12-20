<?php

namespace Kha2513\Gridphp;

class soapclient
{
    public static function send(string $action, string $bodyXml, array $config = []): string
    {
        $ip = $config['ip'] ?? gridphp::$ip;
        $port = $config['port'] ?? gridphp::$port;
        $urlDomain = $config['url'] ?? gridphp::$url;

        $xml = <<<EOT
        <?xml version="1.0" encoding="UTF-8"?>
        <SOAP-ENV:Envelope
            xmlns:SOAP-ENV="http://schemas.xmlsoap.org/soap/envelope/"
            xmlns:SOAP-ENC="http://schemas.xmlsoap.org/soap/encoding/"
            xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance"
            xmlns:xsd="http://www.w3.org/2001/XMLSchema"
            xmlns:ns2="http://$urlDomain/RCCServiceSoap"
            xmlns:ns1="http://$urlDomain/"
            xmlns:ns3="http://$urlDomain/RCCServiceSoap12">
            <SOAP-ENV:Body>
                $bodyXml
            </SOAP-ENV:Body>
        </SOAP-ENV:Envelope>
        EOT;

        $ch = curl_init("http://$ip:$port");
        curl_setopt_array($ch, [
            \CURLOPT_HTTPHEADER => ["Content-Type: text/xml", "SOAPAction: $action"],
            \CURLOPT_POST => true,
            \CURLOPT_POSTFIELDS => $xml,
            \CURLOPT_RETURNTRANSFER => true,
            \CURLOPT_SSL_VERIFYHOST => false,
            \CURLOPT_SSL_VERIFYPEER => false,
        ]);

        $rawResponse = (string) curl_exec($ch);

        $xmlTags = [
            "<ns1:value>",
            "</ns1:value>",
            "</ns1:OpenJobResult>",
            "<ns1:OpenJobResult>",
            "<ns1:type>",
            "</ns1:type>",
            "<ns1:table>",
            "</ns1:table>",
            "</ns1:OpenJobResponse>",
            "</SOAP-ENV:Body>",
            "</SOAP-ENV:Envelope>",
        ];
        $luaTypes = ["LUA_TSTRING", "LUA_TNUMBER", "LUA_TBOOLEAN", "LUA_TTABLE"];

        $valueStart = strstr(str_replace($luaTypes, "", $rawResponse), "<ns1:value>");
        $result = $valueStart === false ? "" : str_replace($xmlTags, "", $valueStart);

        $position = strpos($result, "<ns1:LuaValue>");
        if ($position !== false) {
            $result = substr($result, 0, $position);
        }

        return $result;
    }
}
