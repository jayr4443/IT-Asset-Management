
// header('Content-Type: text/plain');

// // Enable errors
// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);

// $api_key = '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';
// $model = 'gpt2';

// $ch = curl_init("https://api-inference.huggingface.co/models/$model");
// curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
// curl_setopt($ch, CURLOPT_HTTPHEADER, [
//     "Authorization: Bearer $api_key",
//     "Content-Type: application/json"
// ]);

// // Example input
// curl_setopt($ch, CURLOPT_POST, true);
// curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode([
//     "inputs" => "Hello AI",
//     "options" => ["use_cache" => false]
// ]));

// $result = curl_exec($ch);

// if ($result === false) {
//     echo "Curl error: " . curl_error($ch);
// } else {
//     echo $result;
// }

// curl_close($ch);
