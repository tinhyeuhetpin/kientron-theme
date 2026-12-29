<?php
// CLI only. Run from repository root with PHP GD, ZipArchive and reference #2.
if (PHP_SAPI !== 'cli' || empty($argv[1])) exit(1);
$source = imagecreatefrompng($argv[1]);
if (imagesx($source)!==2048 || imagesy($source)!==509) throw new RuntimeException('Expected 2048x509');
$zip = new ZipArchive();
$file = 'dist/kientron-demo-import-1.3.0.zip';
if ($zip->open($file,ZipArchive::CREATE | ZipArchive::OVERWRITE)!==true) exit(1);
$add = function ($name,$bytes) use ($zip) {
    if (!$bytes || !$zip->addFromString($name,$bytes)) throw new RuntimeException($name);
    $zip->setMtimeName($name,946684800);
    $zip->setCompressionName($name,ZipArchive::CM_STORE);
};
foreach (['drawing','hero','logo','nha-chi-trang','project-3','project-4','story'] as $name) {
    $add($name.'.png',file_get_contents('dist/Canva/'.$name.'.png'));
}
$data = json_decode(file_get_contents('dist/Canva/noi-dung.json'),true,512,JSON_THROW_ON_ERROR);
foreach ([20,539,1059,1578] as $i=>$x) {
    $crop = imagecrop($source,['x'=>$x,'y'=>20,'width'=>434,'height'=>236]);
    ob_start();
    imagepng($crop);
    $add('service-'.$i.'.png',ob_get_clean());
    $data['kt26_values'][$i]['kt26_values_label'] = ['Kiến tạo','Khởi ý','Tinh giản','Vẹn tròn'][$i];
}
$data['kt26_values'][3]['kt26_values_text'] = str_replace('trải nghiệm. Mỗi','trải nghiệm, mỗi',$data['kt26_values'][3]['kt26_values_text']);
$add('noi-dung.json',json_encode($data,JSON_UNESCAPED_UNICODE|JSON_THROW_ON_ERROR));
$add('form.txt',file_get_contents(__DIR__.'/form.txt'));
if (!$zip->close()) exit(1);
echo hash_file('sha256',$file),PHP_EOL;
