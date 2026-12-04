<?php
declare(strict_types=1);

$fallback = '<a href="?page=home">Главная</a><a href="?page=catalog">Каталог</a><a href="?page=lookbook">Lookbook</a><a href="?page=about">О бренде</a>';
$xmlFile = __DIR__ . '/../data/navigation.xml';
$xslFile = __DIR__ . '/../data/navigation.xsl';
$navigation = $fallback;

if (class_exists('DOMDocument') && class_exists('XSLTProcessor') && is_file($xmlFile) && is_file($xslFile)) {
    $xml = new DOMDocument();
    $xsl = new DOMDocument();
    if ($xml->load($xmlFile, LIBXML_NONET) && $xsl->load($xslFile, LIBXML_NONET)) {
        $processor = new XSLTProcessor();
        $processor->importStylesheet($xsl);
        $result = $processor->transformToXML($xml);
        if (is_string($result) && $result !== '') $navigation = $result;
    }
}
