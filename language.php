<?php
$translation_files = array(
    'en' => 'language/en.php',
    'es' => 'language/es.php',
    'az' => 'language/az.php',
    'ar' => 'language/ar.php',
    'hi' => 'language/hi.php',
    'zh' => 'language/zh.php',
    'ur' => 'language/ur.php',
    'fa' => 'language/fa.php',
    'pt' => 'language/pt.php',
    'bn' => 'language/bn.php',
    'ru' => 'language/ru.php',
    'ja' => 'language/ja.php',
    'jv' => 'language/jv.php',
    'fr' => 'language/fr.php',
    'de' => 'language/de.php',
    'yo' => 'language/yo.php',
    'tr' => 'language/tr.php',
    'ko' => 'language/ko.php',
    'it' => 'language/it.php',
    'ta' => 'language/ta.php',
    'ms' => 'language/ms.php',
    'vi' => 'language/vi.php',
    'mr' => 'language/mr.php',
    'te' => 'language/te.php',
    'oc' => 'language/oc.php',
    'uk' => 'language/uk.php',
    'fi' => 'language/fi.php',
    'nl' => 'language/nl.php',
    'fr-ca' => 'language/fr-ca.php',
    'pl' => 'language/pl.php'
);


$default_translation_file = 'language/default.php';

if (isset($_COOKIE['lang']) && array_key_exists($_COOKIE['lang'], $translation_files)) {
    $current_lang = $_COOKIE['lang'];
} else {
    $current_lang = 'en';
}

if (isset($_GET['lang']) && array_key_exists($_GET['lang'], $translation_files)) {
    $current_lang = $_GET['lang'];
    setcookie('lang', $current_lang, time() + (86400 * 30), "/"); 
    header("Location: ".$_SERVER['PHP_SELF']);
    exit;
}

function translate($text) {
    global $current_lang, $translation_files;

    if (isset($translation_files[$current_lang])) {
        $translation_file = $translation_files[$current_lang];
    } else {
        $translation_file = $translation_files['en']; 
    }
    $translations = include($translation_file);

    if (isset($translations[$text])) {
        return $translations[$text];
    } else {
        return $text;
    }
}
?>
