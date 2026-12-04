<?php
$html = file_get_contents(__DIR__ . '/../index.html');
$css = file_get_contents(__DIR__ . '/../style.css');
$js = file_get_contents(__DIR__ . '/../script.js');
if ($html === false || $css === false || $js === false) {
    exit(1);
}
