<?php
/* Essai hors Jeedom de la bascule de jour : php tests/recaler.php */
$source = file_get_contents(__DIR__ . '/../core/class/jourtempo.class.php');
$source = preg_replace('/^<\?php/', '', $source);
$source = preg_replace('/^require_once.*$/m', '', $source);
class eqLogic {}
class cmd {}
eval($source);

$tempo = array(
  'aujourdhui' => array('date' => '2026-12-07', 'code' => 'rouge'),
  'demain' => array('date' => '2026-12-08', 'code' => 'inconnu'),
  'calendrier' => array('2026-12-06' => 'bleu', '2026-12-07' => 'rouge'),
);
$ejp = array(
  'aujourdhui' => array('date' => '2026-12-09', 'code' => 'normal'),
  'demain' => array('date' => '2026-12-10', 'code' => 'non-verifie'),
  'jours' => array('2026-12-08' => array('ejp' => true), '2026-12-09' => array('ejp' => false)),
);
$erreurs = 0;
function verifier($quoi, $obtenu, $attendu) {
  global $erreurs;
  $ok = $obtenu === $attendu;
  $erreurs += $ok ? 0 : 1;
  echo ($ok ? 'ok   ' : 'FAUX ') . $quoi . ' : ' . implode(' / ', $obtenu) . ($ok ? '' : ' au lieu de ' . implode(' / ', $attendu)) . "\n";
}
function codes($cle, $fichier, $iso) {
  $r = jourtempo::recaler($cle, $fichier, strtotime($iso));
  return array($r['aujourdhui']['code'], $r['demain']['code']);
}
foreach (array('00:08', '03:00', '05:59') as $h) {
  verifier('Tempo ' . $h, codes('tempo', $tempo, "2026-12-07T$h:00+01:00"), array('bleu', 'rouge'));
}
verifier('Tempo 06:00', codes('tempo', $tempo, '2026-12-07T06:00:00+01:00'), array('rouge', 'inconnu'));
verifier('EJP 00:30', codes('ejp', $ejp, '2026-12-09T00:30:00+01:00'), array('ejp', 'normal'));
verifier('EJP 01:00', codes('ejp', $ejp, '2026-12-09T01:00:00+01:00'), array('normal', 'non-verifie'));
foreach (array('2027-03-28T05:59:00+02:00' => '2027-03-27', '2027-03-28T06:00:00+02:00' => '2027-03-28',
  '2026-10-25T05:59:00+01:00' => '2026-10-24', '2026-10-25T06:00:00+01:00' => '2026-10-25') as $iso => $jour) {
  verifier($iso, array(jourtempo::dateFacture(6, 0, strtotime($iso))), array($jour));
}
verifier('demain', array(jourtempo::dateFacture(6, 1, strtotime('2026-12-31T12:00:00+01:00'))), array('2027-01-01'));
exit($erreurs ? 1 : 0);
