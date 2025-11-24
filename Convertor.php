<?php

$pdf  = './Varolmanın dayanılmaz hafifliği.pdf'; // put file path here 

if (!file_exists($pdf)) {
    exit("file not exist!");
}

$epub = dirname($pdf) . '/' . basename($pdf, '.pdf') . '.epub';

$ebookConvert = 'ebook-convert';

$cmd = $ebookConvert . " " . escapeshellarg($pdf) . " " . escapeshellarg($epub);

var_dump ('executing...');
var_dump($cmd);
shell_exec($cmd);

var_dump('converted!');
