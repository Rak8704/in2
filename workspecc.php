<?php

// Google Translate API anahtarınızı buraya girin
$api_key = "f9268cba49mshc8f200aa86e7542p14a124jsnea2393539c53";

// Çeviri işlemini gerçekleştiren fonksiyon
function translate_text($api_key, $text, $target_language) {
    $url = "https://google-translate1.p.rapidapi.com/language/translate/v2";

    $data = array(
        'q' => $text,
        'target' => $target_language,
        'source' => 'tr', // Kaynak dili Türkçe olarak kabul ediyoruz
    );

    $query_params = http_build_query($data);

    $headers = array(
        "X-RapidAPI-Host: google-translate1.p.rapidapi.com",
        "X-RapidAPI-Key: " . $api_key,
        "Content-Type: application/x-www-form-urlencoded"
    );

    $ch = curl_init();

    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $query_params);
    curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);

    $response = curl_exec($ch);
    $err = curl_error($ch);

    curl_close($ch);

    if ($err) {
        echo "cURL Error #:" . $err;
        return $text; // Hata durumunda orijinal metni döndürüyoruz
    } else {
        $json_response = json_decode($response, true);
        if (isset($json_response['data']['translations'][0]['translatedText'])) {
            return $json_response['data']['translations'][0]['translatedText'];
        } else {
            return $text; // Çeviri başarısız olursa orijinal metni döndürüyoruz
        }
    }
}

// Tüm çeviri dosyalarının listesi
$translation_files = [
    'en' => 'language/en.php',
    'es' => 'language/es.php',
    'ar' => 'language/ar.php',
    // Diğer diller burada listelenecek
];

// Kaynak dosya (tr.php) okunuyor
$source_file = 'language/tr.php';
$source_content = file_get_contents($source_file);

// Çeviri dosyaları oluşturuluyor
foreach ($translation_files as $lang => $file_path) {
    if ($lang === 'tr') {
        continue;
    }

    $target_content = $source_content;
    $lines = explode("\n", $source_content);
    foreach ($lines as $line) {
        if (strpos($line, '=>') !== false) {
            list($key, $value) = explode('=>', $line);
            $key = trim($key, " '");
            $value = trim($value, " ',");
            
            $translated_value = translate_text($api_key, $value, $lang);
            $target_content = str_replace($value, $translated_value, $target_content);
        }
    }

    $target_file = 'language/' . $lang . '.php';
    file_put_contents($target_file, $target_content);
}

echo "Çeviri işlemi tamamlandı!";
?>
