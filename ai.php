
// header('Content-Type: application/json');
// header('Access-Control-Allow-Origin: *');
// header('Access-Control-Allow-Methods: POST');
// header('Access-Control-Allow-Headers: Content-Type');

// session_start();

// // Enable error logging
// ini_set('log_errors', 1);
// ini_set('error_log', __DIR__ . '/error.log');
// error_reporting(E_ALL);

// // Rate limiting
// if (!isset($_SESSION['last_request_time'])) {
//     $_SESSION['last_request_time'] = 0;
//     $_SESSION['request_count'] = 0;
// }

// $current_time = time();
// $time_diff = $current_time - $_SESSION['last_request_time'];

// // Reset counter if more than 60 seconds have passed
// if ($time_diff > 60) {
//     $_SESSION['request_count'] = 0;
// }

// // Limit to 20 requests per minute
// if ($_SESSION['request_count'] >= 20 && $time_diff < 60) {
//     echo json_encode([
//         'reply' => 'Rate limit exceeded. Please wait a moment before sending more messages.',
//         'error' => true
//     ]);
//     exit;
// }

// $_SESSION['request_count']++;
// $_SESSION['last_request_time'] = $current_time;

// // Handle both JSON and multipart form data
// $message = '';
// $images = [];

// // Check if this is a multipart form request (with images)
// if (isset($_POST['message'])) {
//     $message = trim($_POST['message'] ?? '');
    
//     // Handle uploaded images
//     if (isset($_FILES['images'])) {
//         $uploaded_files = $_FILES['images'];
        
//         // Handle multiple files
//         if (is_array($uploaded_files['tmp_name'])) {
//             for ($i = 0; $i < count($uploaded_files['tmp_name']); $i++) {
//                 if ($uploaded_files['error'][$i] === UPLOAD_ERR_OK) {
//                     $tmp_name = $uploaded_files['tmp_name'][$i];
//                     $file_type = $uploaded_files['type'][$i];
                    
//                     // Validate image type
//                     if (strpos($file_type, 'image/') === 0) {
//                         // Convert to base64
//                         $image_data = file_get_contents($tmp_name);
//                         $base64_image = base64_encode($image_data);
//                         $images[] = [
//                             'type' => $file_type,
//                             'data' => $base64_image
//                         ];
//                     }
//                 }
//             }
//         }
//     }
// } else {
//     // Handle JSON request (backward compatibility)
//     $data = json_decode(file_get_contents('php://input'), true);
    
//     if (json_last_error() !== JSON_ERROR_NONE) {
//         echo json_encode([
//             'reply' => 'Invalid JSON format.',
//             'error' => true
//         ]);
//         exit;
//     }
    
//     $message = trim($data['message'] ?? '');
// }

// // Message validation
// if (!$message && empty($images)) {
//     echo json_encode([
//         'reply' => 'Please enter a message or upload an image.',
//         'error' => true
//     ]);
//     exit;
// }

// // Message length validation
// if (strlen($message) > 10000) {
//     echo json_encode([
//         'reply' => 'Message is too long. Please keep it under 10,000 characters.',
//         'error' => true
//     ]);
//     exit;
// }

// // Your Hugging Face API token
// $api_key = '';

// if (!$api_key) {
//     echo json_encode([
//         'reply' => 'Server configuration error: API key not set.',
//         'error' => true
//     ]);
//     exit;
// }

// // Chat-capable model
// $model = 'deepseek-ai/DeepSeek-V3-0324';

// // Initialize chat history in session if not exists
// if (!isset($_SESSION['chat_history'])) {
//     $_SESSION['chat_history'] = [
//         [
//             "role" => "system",
//             "content" => "You are an advanced AI assistant with vision capabilities. You can analyze images and provide detailed, accurate responses. You are helpful, knowledgeable, creative, and friendly. When users share images, describe what you see and answer their questions about the images. Provide detailed and accurate responses. Format your responses in clear, readable text without markdown symbols. Be conversational and engaging while maintaining professionalism."
//         ]
//     ];
// }

// // Build user message content
// $user_content = [];

// // Add text if present
// if ($message) {
//     $user_content[] = [
//         "type" => "text",
//         "text" => $message
//     ];
// }

// // Add images if present
// // Note: This is a simplified approach - actual vision API implementation may vary
// // For DeepSeek-V3, we'll include image info in the text for now
// if (!empty($images)) {
//     $image_description = "\n[User has attached " . count($images) . " image(s)]";
    
//     if (empty($user_content)) {
//         $user_content[] = [
//             "type" => "text",
//             "text" => "Please analyze this image." . $image_description
//         ];
//     } else {
//         $user_content[0]["text"] .= $image_description;
//     }
// }

// // Append user's message
// $_SESSION['chat_history'][] = [
//     "role" => "user",
//     "content" => count($user_content) === 1 && isset($user_content[0]['text']) 
//         ? $user_content[0]['text'] 
//         : $user_content
// ];

// // Keep only last 20 messages to prevent token limit issues
// if (count($_SESSION['chat_history']) > 21) {
//     $system_message = array_shift($_SESSION['chat_history']);
//     $_SESSION['chat_history'] = array_slice($_SESSION['chat_history'], -20);
//     array_unshift($_SESSION['chat_history'], $system_message);
// }

// // Prepare request payload
// $payload = [
//     "model" => $model,
//     "messages" => $_SESSION['chat_history'],
//     "max_tokens" => 600,
//     "temperature" => 0.7,
//     "top_p" => 0.9
// ];

// // Call Hugging Face Router API with timeout
// $ch = curl_init('https://router.huggingface.co/v1/chat/completions');
// curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
// curl_setopt($ch, CURLOPT_POST, true);
// curl_setopt($ch, CURLOPT_HTTPHEADER, [
//     'Authorization: Bearer ' . $api_key,
//     'Content-Type: application/json'
// ]);
// curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
// curl_setopt($ch, CURLOPT_TIMEOUT, 30);
// curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 10);

// $result = curl_exec($ch);
// $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);

// if ($result === false) {
//     $error_msg = curl_error($ch);
//     error_log("CURL Error: " . $error_msg);
//     curl_close($ch);
    
//     echo json_encode([
//         'reply' => "Connection error: Unable to reach the AI service. Please try again in a moment.",
//         'error' => true
//     ]);
//     exit;
// }

// curl_close($ch);

// // Log response for debugging
// error_log("API Response (HTTP $http_code): " . substr($result, 0, 500));

// // Decode JSON response
// $result_json = json_decode($result, true);

// if (json_last_error() !== JSON_ERROR_NONE) {
//     error_log("JSON Decode Error: " . json_last_error_msg());
//     echo json_encode([
//         'reply' => "Error parsing AI response. Please try again.",
//         'error' => true
//     ]);
//     exit;
// }

// // Extract AI reply
// if (isset($result_json['choices'][0]['message']['content'])) {
//     $reply = $result_json['choices'][0]['message']['content'];

//     // Clean reply
//     $reply = preg_replace('/[\*\#\_\`]/', '', $reply);
//     $reply = trim($reply);
    
//     // Store token usage if available
//     if (isset($result_json['usage'])) {
//         $_SESSION['last_token_usage'] = $result_json['usage'];
//     }

//     // Append AI response to session history
//     $_SESSION['chat_history'][] = [
//         "role" => "assistant",
//         "content" => $reply
//     ];
    
//     echo json_encode([
//         'reply' => $reply,
//         'error' => false,
//         'tokens_used' => $_SESSION['last_token_usage'] ?? null,
//         'images_processed' => count($images)
//     ]);
    
// } elseif (isset($result_json['error'])) {
//     $error_message = is_string($result_json['error']) 
//         ? $result_json['error'] 
//         : ($result_json['error']['message'] ?? 'Unknown API error');
    
//     error_log("API Error: " . $error_message);
    
//     echo json_encode([
//         'reply' => "AI service error: " . $error_message . ". Please try again.",
//         'error' => true
//     ]);
    
// } else {
//     error_log("Unexpected API Response: " . json_encode($result_json));
    
//     echo json_encode([
//         'reply' => "Sorry, I couldn't generate a response. Please try again.",
//         'error' => true
//     ]);
// }