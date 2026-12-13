<?php
require_once 'includes/config.php';
$monuments = (new Monument($cnx))->getTous();

$xml = new SimpleXMLElement('<?xml version="1.0" encoding="UTF-8"?><catalogue/>');
foreach ($monuments as $m) {
    $n = $xml->addChild("monument");
    $n->addAttribute("id", $m['id']);
    // htmlspecialchars : addChild n'échappe pas le caractère &
    $n->addChild("titre", htmlspecialchars($m['titre']));
    $n->addChild("description", htmlspecialchars($m['description']));
    $n->addChild("ville", htmlspecialchars($m['ville']));
    $pays = $n->addChild("pays", htmlspecialchars($m['pays']));
    $pays->addAttribute("code", $m['code_iso']);
    $n->addChild("categorie", htmlspecialchars($m['categorie']));
}
header('Content-Type: application/xml; charset=UTF-8');
echo $xml->asXML();
