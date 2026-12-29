<?php
// Run at repository root with original, private 1.3 archive.
if (PHP_SAPI !== 'cli') exit(1);
define('ABSPATH',__DIR__);
require __DIR__.'/../../theratio-child/inc/settings.php';
$source = 'dist/kientron-demo-import-1.3.0.zip';
if (hash_file('sha256',$source)!=='ba95a217b71b9a0239bd938ea139c42038faf3f9e1b661775543bf056ee8ffce') exit(1);
$file = 'dist/kientron-demo-import-1.4.0.zip';
copy($source,$file);
$zip = new ZipArchive();
if ($zip->open($file)!==true) exit(1);
$settings = ['slider_interval'=>6,'slider_duration'=>900,'slider_effect'=>'zoom-in'];
foreach (kt26_controls() as $group=>$control) {
    foreach ($control[2] as $key=>$spec) $settings += [$group.'_'.$key=>$spec[1]];
}
$zip->addFromString('settings.json',json_encode($settings,JSON_UNESCAPED_UNICODE));
$zip->setCompressionName('settings.json',ZipArchive::CM_STORE);
$zip->setMtimeName('settings.json',946684800);
if (!$zip->close()) exit(1);
echo hash_file('sha256',$file);
