<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Faq;

class FaqSeeder extends Seeder
{
    public function run()
    {
        Faq::truncate(); // Xóa dữ liệu cũ để seed lại

        Faq::create([
            'question' => 'Phí ship toàn quốc',
            'answer' => 'Phí ship toàn quốc là 30.000đ cho đơn hàng dưới 500.000đ. Miễn phí cho đơn trên 500.000đ.',
            'keywords' => 'ship,phí ship,phí vận chuyển,giao hàng'
        ]);

        Faq::create([
            'question' => 'Thời gian giao hàng',
            'answer' => 'Thời gian giao hàng 2-5 ngày làm việc (tùy khu vực).',
            'keywords' => 'thời gian,bao lâu,giao hàng nhanh'
        ]);

        Faq::create([
            'question' => 'Chính sách đổi trả',
            'answer' => 'Bạn có thể đổi trả trong 7 ngày kể từ ngày nhận hàng (điều kiện còn nguyên tem, hóa đơn).',
            'keywords' => 'đổi trả,đổi hàng,hoàn trả,refund'
        ]);

        Faq::create([
            'question' => 'Phương thức thanh toán',
            'answer' => 'Hỗ trợ thanh toán COD (khi nhận hàng), chuyển khoản ngân hàng và ví điện tử Momo.',
            'keywords' => 'thanh toán,COD,chuyển khoản,momo,ví điện tử'
        ]);

        Faq::create([
            'question' => 'Bảo hành sản phẩm',
            'answer' => 'Tất cả sản phẩm được bảo hành 12 tháng chính hãng.',
            'keywords' => 'bảo hành,đảm bảo,sửa chữa'
        ]);

        Faq::create([
            'question' => 'Khuyến mãi hiện tại',
            'answer' => 'Chúng tôi thường xuyên cập nhật voucher và khuyến mãi. Vui lòng xem mục "Tin tức & Voucher".',
            'keywords' => 'khuyến mãi,voucher,giảm giá,coupon'
        ]);

        Faq::create([
            'question' => 'Liên hệ hỗ trợ',
            'answer' => 'Bạn có thể liên hệ CSKH qua hotline 1900-9999 hoặc email support@bikestore.com.',
            'keywords' => 'liên hệ,hỗ trợ,hotline,email'
        ]);

        Faq::create([
            'question' => 'Cách tạo tài khoản',
            'answer' => 'Bạn nhấn vào nút Đăng ký ở góc phải màn hình và điền đầy đủ thông tin.',
            'keywords' => 'tài khoản,đăng ký,signup,register'
        ]);

        Faq::create([
            'question' => 'Quên mật khẩu thì làm sao?',
            'answer' => 'Nhấn vào "Quên mật khẩu" tại trang đăng nhập để nhận link đặt lại mật khẩu qua email.',
            'keywords' => 'quên mật khẩu,reset password,đổi mật khẩu'
        ]);

        Faq::create([
            'question' => 'Shop có cửa hàng offline không?',
            'answer' => 'Có, bạn có thể ghé showroom tại 123 Lê Lợi, Q.1, TP.HCM để trải nghiệm sản phẩm trực tiếp.',
            'keywords' => 'cửa hàng,offline,showroom,địa chỉ'
        ]);
    }
}
