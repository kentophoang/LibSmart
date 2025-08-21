<?php
// helpers/gemini_ai.php

/**
 * Hàm gọi Gemini API gốc, là nền tảng cho các hàm khác.
 * @param array $payload Dữ liệu gửi đến API.
 * @return string Phản hồi dạng text từ AI.
 */
function call_gemini_api($payload) {
    $config = require __DIR__ . '/../config/gemini.php';
    $api_key = $config['api_key'];
    $endpoint = $config['endpoint'];

    $ch = curl_init($endpoint);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Content-Type: application/json',
        'X-goog-api-key: ' . $api_key
    ]);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
    curl_setopt($ch, CURLOPT_TIMEOUT, 45);
    $response = curl_exec($ch);

    if (curl_errno($ch)) {
        error_log('Gemini API cURL Error: ' . curl_error($ch));
        return json_encode(['error' => 'Lỗi kết nối đến máy chủ AI.']);
    }
    curl_close($ch);
    
    file_put_contents(__DIR__ . '/../chatbot_debug.log', "GEMINI RAW RESPONSE: " . $response . "\n", FILE_APPEND);
    
    return $response;
}

/**
 * BƯỚC 1: Phân tích ý định và rút trích từ khóa từ câu hỏi của người dùng.
 * @param string $user_question Câu hỏi mới nhất của người dùng.
 * @param array $chat_history Lịch sử trò chuyện để có thêm ngữ cảnh.
 * @return array Mảng chứa 'intent' và 'keywords'.
 */
function gemini_get_intent_and_keywords($user_question, $chat_history = []) {
    $history_str = "";
    foreach ($chat_history as $msg) {
        $role = ($msg['role'] === 'user') ? 'Sinh viên' : 'Trợ lý';
        $history_str .= $role . ": " . $msg['content'] . "\n";
    }

    $prompt = <<<PROMPT
Bạn là một hệ thống AI chuyên phân loại và rút trích thông tin. Nhiệm vụ của bạn là phân tích câu hỏi của một sinh viên và trả về một đối tượng JSON.

## Các loại ý định (intent) hợp lệ:
- `study_help`: Khi sinh viên hỏi về kiến thức học thuật, than khó, cần tài liệu cho một chủ đề cụ thể (ví dụ: 'sách Java', 'khó hiểu về OOP').
- `book_search`: Khi sinh viên chỉ muốn tìm một cuốn sách chung chung theo tên hoặc tác giả.
- `general_query`: Khi sinh viên hỏi thông tin chung về thư viện (giờ mở cửa, quy định, v.v.).
- `greeting`: Lời chào hỏi đơn thuần.
- `small_talk`: Các câu hỏi xã giao, không liên quan đến học thuật hoặc thư viện.

## Quy trình:
1. Đọc kỹ lịch sử hội thoại (nếu có) và câu hỏi cuối cùng của sinh viên.
2. Xác định **ý định chính xác nhất**.
3. Nếu ý định là `study_help` hoặc `book_search`, hãy rút trích ra các **từ khóa** quan trọng nhất.
4. Trả về kết quả dưới dạng một đối tượng JSON và không thêm bất kỳ văn bản nào khác.

## Bối cảnh hội thoại:
$history_str
Câu hỏi cuối cùng của sinh viên: "$user_question"

Chỉ trả về đối tượng JSON:
PROMPT;

    $payload = ['contents' => [['parts' => [['text' => $prompt]]]]];
    $response = call_gemini_api($payload);
    $result = json_decode($response, true);

    $text_response = $result['candidates'][0]['content']['parts'][0]['text'] ?? '{}';
    preg_match('/\{.*\}/s', $text_response, $matches);
    $json_data = $matches[0] ?? '{}';
    
    $intent_data = json_decode($json_data, true);

    return [
        'intent' => $intent_data['intent'] ?? 'small_talk',
        'keywords' => $intent_data['keywords'] ?? []
    ];
}

/**
 * BƯỚC 2: Tạo phản hồi tư vấn học tập cá nhân hóa.
 * @return string Phản hồi từ AI.
 */
function gemini_personalized_chat($user_question, $student_context, $book_suggestions, $chat_history) {
    $history_str = "";
    foreach ($chat_history as $msg) {
        $role = ($msg['role'] === 'user') ? 'Sinh viên' : 'Trợ lý';
        $history_str .= $role . ": " . $msg['content'] . "\n";
    }

    // Đổi mới prompt để siết chặt quy tắc
    $prompt = "Bạn là trợ lý AI của thư viện LibSmart. Vai trò của bạn là **CHỈ** sử dụng thông tin được cung cấp trong mục 'Dữ liệu gợi ý từ thư viện' để trả lời câu hỏi của sinh viên. **NGHIÊM CẤM** sử dụng kiến thức bên ngoài hoặc tự bịa ra tên sách không có trong danh sách.\n\n";
    
    $prompt .= "## Ngữ cảnh sinh viên:\n";
    $prompt .= "- Khoa: " . htmlspecialchars($student_context['faculty']) . "\n";
    $prompt .= "- Câu hỏi: \"" . htmlspecialchars($user_question) . "\"\n\n";

    if (!empty($book_suggestions)) {
        $prompt .= "## Dữ liệu gợi ý từ thư viện (Đây là nguồn thông tin duy nhất bạn được phép dùng):\n";
        foreach ($book_suggestions as $book) {
            $prompt .= "- Sách: **" . htmlspecialchars($book['title']) . "** (Tác giả: " . htmlspecialchars($book['author']) . ")\n";
            if(isset($book['chapter_reference'])) {
                 $prompt .= "  - Phần nên đọc: **" . htmlspecialchars($book['chapter_reference']) . "**\n";
                 $prompt .= "  - Nội dung: " . htmlspecialchars($book['summary'] ?? $book['description']) . "\n";
            } else {
                 $prompt .= "  - Nội dung: " . htmlspecialchars($book['description']) . "\n";
            }
        }
    } else {
        $prompt .= "## Dữ liệu gợi ý từ thư viện:\n**[DANH SÁCH RỖNG]**\n";
    }

    $prompt .= "\n## NHIỆM VỤ CỦA BẠN:\n";
    $prompt .= "Dựa **TUYỆT ĐỐI** vào thông tin trên, hãy trả lời sinh viên:\n";
    $prompt .= "1.  **Nếu có sách trong danh sách:** Hãy giới thiệu (các) cuốn sách đó. Giải thích ngắn gọn tại sao nó phù hợp. Khuyến khích sinh viên đến thư viện để mượn.\n";
    $prompt .= "2.  **Nếu danh sách rỗng (`[DANH SÁCH RỖNG]`):** Hãy trả lời một cách trung thực rằng 'Hiện tại thư viện chưa có đầu sách chuyên sâu về chủ đề này'. Sau đó, gợi ý sinh viên có thể tìm kiếm với từ khóa rộng hơn hoặc tham khảo các sách nền tảng khác về lĩnh vực này tại thư viện.\n";
    $prompt .= "3.  **KHÔNG ĐƯỢC PHÉP** gợi ý bất kỳ cuốn sách nào không có tên trong mục 'Dữ liệu gợi ý từ thư viện'.\n";
    $prompt .= "4.  Giữ giọng văn thân thiện, chuyên nghiệp. Trả lời bằng tiếng Việt.";

    $payload = ['contents' => [['parts' => [['text' => $prompt]]]]];
    $response = call_gemini_api($payload);
    $result = json_decode($response, true);

    return $result['candidates'][0]['content']['parts'][0]['text'] ?? 'Xin lỗi, mình chưa thể xử lý yêu cầu này ngay lúc này. Bạn có thể thử lại sau nhé.';
}

/**
 * Hàm trả lời các câu hỏi chung, không phải tư vấn học tập.
 */
function gemini_general_chat($user_question, $chat_history) {
    $history_str = "";
    foreach ($chat_history as $msg) {
        $role = ($msg['role'] === 'user') ? 'Người dùng' : 'Trợ lý';
        $history_str .= $role . ": " . $msg['content'] . "\n";
    }
    
    $prompt = "Bạn là LibSmart Assistant, trợ lý AI thân thiện của thư viện LibSmart. Hãy trò chuyện một cách tự nhiên và hữu ích. Giữ câu trả lời trong bối cảnh của một thư viện.\n\nLịch sử hội thoại:\n$history_str\nCâu hỏi cuối cùng: \"$user_question\"\n\nHãy trả lời câu hỏi này.";
    
    $payload = ['contents' => [['parts' => [['text' => $prompt]]]]];
    $response = call_gemini_api($payload);
    $result = json_decode($response, true);
    
    return $result['candidates'][0]['content']['parts'][0]['text'] ?? 'Mình chưa hiểu ý bạn lắm, bạn có thể nói rõ hơn được không?';
}