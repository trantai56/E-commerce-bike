<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Faq;
use App\Models\Message;
use App\Models\Product; // thêm model sản phẩm
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class ChatController extends Controller
{
    // Lấy lịch sử chat
    public function fetch()
    {
        $messages = Message::latest()->take(50)->get()->reverse()->values();
        return response()->json($messages);
    }

    // Khi user gửi tin nhắn
    public function send(Request $request)
    {
        $request->validate(['message' => 'required|string|max:2000']);
        $user = Auth::user();

        // Lưu tin nhắn user
        $userMessage = Message::create([
            'user_id' => $user ? $user->id : null,
            'sender'  => 'user',
            'content' => $request->message,
        ]);

        $reply = null;

        // 1️⃣ kiểm tra intent mua sắm
        if ($this->detectShoppingIntent($request->message)) {
            $reply = $this->suggestProducts($request->message);
        }

        // 2️⃣ fallback sang FAQ
        if (!$reply) {
            $reply = $this->findFaqReply($request->message);
        }

        // 3️⃣ nếu vẫn không có
        if (!$reply) {
            $reply = "Xin lỗi mình chưa hiểu. Bạn vui lòng mô tả rõ hơn hoặc đợi nhân viên hỗ trợ nhé.";
        }

        // Lưu tin nhắn bot
        $botMessage = Message::create([
            'sender'  => 'bot',
            'content' => $reply,
        ]);

        return response()->json([
            'user' => $userMessage,
            'bot'  => $botMessage,
        ]);
    }

    // ============================
    // Tìm FAQ
    protected function findFaqReply(string $text): ?string
    {
        $norm = $this->normalize($text);
        $faqs = Faq::all();

        foreach ($faqs as $faq) {
            if ($faq->keywords) {
                $keywords = array_map('trim', explode(',', $faq->keywords));
                foreach ($keywords as $kw) {
                    if ($kw === '') continue;
                    if (Str::contains($norm, $this->normalize($kw))) {
                        return $faq->answer;
                    }
                }
            }
            if ($faq->question && Str::contains($this->normalize($faq->question), $norm)) {
                return $faq->answer;
            }
        }
        return null;
    }

    // ============================
    // Intent mua sắm
    protected function detectShoppingIntent(string $text): bool
    {
        $norm = $this->normalize($text);
        return Str::contains($norm, ['mua', 'tim', 'xe', 'san pham']);
    }

    // Gợi ý sản phẩm
    protected function suggestProducts(string $text): ?string
    {
        $norm = $this->normalize($text);
        $query = Product::query();

        // nếu user có nhắc tới giá
        if (preg_match('/(\d+)\s*(tr|trieu)/', $norm, $m)) {
            $budget = (int)$m[1] * 1000000;
            $query->where('price', '<=', $budget);
        }

        // lấy 3 sản phẩm
        $products = $query->orderBy('price')->take(3)->get();

        if ($products->isEmpty()) {
            return "Hiện chưa có sản phẩm phù hợp với nhu cầu của bạn. Bạn có thể thử mô tả chi tiết hơn nhé.";
        }

        // trả về HTML gợi ý
        $html = "<b>✨ Gợi ý sản phẩm phù hợp:</b><br>";
        foreach ($products as $p) {
            $html .= "
                <div style='margin:6px 0; padding:6px; border:1px solid #ddd; border-radius:8px;'>
                    <img src='".asset('storage/'.$p->image)."' 
                         style='width:100%;max-height:120px;object-fit:cover;border-radius:6px;margin-bottom:4px;'>
                    <div><b>{$p->name}</b></div>
                    <div>".number_format($p->price,0,',','.')." đ</div>
                    <a href='".route('products.show',$p->id)."' 
                       class='btn btn-sm btn-primary mt-1'>Xem chi tiết</a>
                </div>
            ";
        }
        return $html;
    }

    // ============================
    // Chuẩn hóa text
    protected function normalize(string $s): string
    {
        $s = mb_strtolower($s, 'UTF-8');
        $s = $this->removeAccents($s);
        $s = preg_replace('/[^a-z0-9\s]/u', ' ', $s);
        $s = preg_replace('/\s+/', ' ', $s);
        return trim($s);
    }

    protected function removeAccents(string $str): string
    {
        $unicode = [
            'a'=>['á','à','ả','ã','ạ','ă','ắ','ằ','ẳ','ẵ','ặ','â','ấ','ầ','ẩ','ẫ','ậ'],
            'd'=>['đ'],
            'e'=>['é','è','ẻ','ẽ','ẹ','ê','ế','ề','ể','ễ','ệ'],
            'i'=>['í','ì','ỉ','ĩ','ị'],
            'o'=>['ó','ò','ỏ','õ','ọ','ô','ố','ồ','ổ','ỗ','ộ','ơ','ớ','ờ','ở','ỡ','ợ'],
            'u'=>['ú','ù','ủ','ũ','ụ','ư','ứ','ừ','ử','ữ','ự'],
            'y'=>['ý','ỳ','ỷ','ỹ','ỵ'],
        ];
        foreach ($unicode as $non => $accents) {
            foreach ($accents as $accent) {
                $str = str_replace($accent, $non, $str);
            }
            foreach ($accents as $accent) {
                $str = str_replace(mb_strtoupper($accent, 'UTF-8'), mb_strtoupper($non, 'UTF-8'), $str);
            }
        }
        return $str;
    }
}
