<?php
declare(strict_types=1);
// Fixed destination, no user-controlled headers. Verify OVH mail delivery on staging before publication.
header('Content-Type: text/html; charset=UTF-8');
header('X-Robots-Tag: noindex, nofollow');
function result(int $code, string $title, string $message): never {
    http_response_code($code);
    echo '<!doctype html><html lang="nl-BE"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>'.htmlspecialchars($title,ENT_QUOTES,'UTF-8').'</title></head><body style="font:18px Arial,sans-serif;max-width:680px;margin:60px auto;padding:24px;color:#1e293b"><h1>'.htmlspecialchars($title,ENT_QUOTES,'UTF-8').'</h1><p>'.htmlspecialchars($message,ENT_QUOTES,'UTF-8').'</p><p><a href="/contact/">Terug naar contact</a> · <a href="tel:0466150919">Bel 0466 15 09 19</a></p></body></html>';
    exit;
}
if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') result(405,'Aanvraagformulier','Gebruik het contactformulier.');
if ((int)($_SERVER['CONTENT_LENGTH'] ?? 0) > 16000) result(413,'Aanvraag te groot','Beperk de lengte van uw bericht.');
if (!empty($_POST['website'])) result(400,'Aanvraag niet verwerkt','Probeer het opnieuw via het contactformulier.');
$allowed = ['voertuig'=>'Voertuig','jaar'=>'Bouwjaar','km'=>'Kilometerstand','telefoon'=>'Telefoon','info'=>'Informatie','bericht'=>'Bericht','schade'=>'Schade','staat'=>'Staat'];
$data = [];
foreach ($allowed as $key=>$label) {
    $v = $_POST[$key] ?? '';
    if (!is_string($v) || strlen($v)>5000) result(400,'Ongeldige aanvraag','Controleer de ingevulde velden.');
    $data[$key] = trim(str_replace("\0",'',$v));
}
if ($data['voertuig']==='' || !preg_match('/^[0-9+() .\/-]{6,30}$/',$data['telefoon'])) result(400,'Aanvraag onvolledig','Vul het voertuig en een geldig telefoonnummer in.');
// Session-based retry guard; full spam protection must be checked before production.
session_start();
if (isset($_SESSION['last_request']) && time()-(int)$_SESSION['last_request']<30) result(429,'Even wachten','Probeer na 30 seconden opnieuw.');
$_SESSION['last_request']=time();
$body="Nieuwe aanvraag via Is uw wagen te koop?\n\n";
foreach ($allowed as $key=>$label) if ($data[$key]!=='') $body.=$label.": ".$data[$key]."\n";
$sent = mail('wejdipetim@hotmail.com','Nieuwe voertuigaanvraag - Is uw wagen te koop?',$body,['From'=>'Is uw wagen te koop? <website@isuwautotekoop.be>','Content-Type'=>'text/plain; charset=UTF-8']);
if (!$sent) result(503,'Aanvraag niet verzonden','Bel ons op 0466 15 09 19 of mail naar wejdipetim@hotmail.com.');
result(200,'Aanvraag aangeboden','Uw aanvraag is aan het mailsysteem aangeboden. Als u geen reactie ontvangt, neem telefonisch contact op.');
