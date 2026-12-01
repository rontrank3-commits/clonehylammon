# Hỷ Lâm Môn — Clone trang chủ (PHP + JavaScript)

Bản thực hành tái tạo trang chủ https://demo.hylammon.com.vn/ theo mẫu ngày 01/12/2026.
Chỉ có trang chủ. Không phải thiết kế lại thương hiệu The Joyful Bakehouse.

## Chạy với WAMP
1. Tạo thư mục C:\wamp64\www\Hy-Lam-Mon.
2. Giải nén toàn bộ nội dung ZIP vào thư mục đó; index.php nằm trực tiếp trong Hy-Lam-Mon.
3. Bật WAMP và mở http://localhost/Hy-Lam-Mon/.
Yêu cầu PHP 7.3 trở lên. Không cần MySQL hay cài npm.

## Cập nhật hosting InfinityFree đang dùng
1. Giữ một bản sao website cũ trên máy để có thể khôi phục.
2. File Manager → /htdocs → Upload & Unzip → chọn ZIP này.
3. ZIP được đóng gói không có thư mục bọc: index.php, includes, assets, data, upload, thumbs nằm trực tiếp trong /htdocs.
4. Đồng ý ghi đè index.php của bản cũ. Giữ nguyên cấu trúc thư mục của ZIP.
5. Mở http://joyfulbakehouse.site.je/ và nhấn Ctrl+F5.
Nếu xuất hiện trang mặc định, kiểm tra xem có index.html hoặc index.htm đang được ưu tiên thay index.php không; đổi tên trang mặc định trước khi thử lại.

## Cập nhật GitHub
Upload toàn bộ nội dung ZIP đã giải nén lên repo cũ và ghi đè index.php.
Giữ đủ các thư mục; không chỉ upload ZIP. GitHub lưu mã nguồn, hosting PHP chạy demo.

## Cấu trúc
- index.php: đọc dữ liệu, kiểm tra biểu mẫu và ghép các thành phần trang chủ bằng require.
- includes/: header, banner, 8 phần nội dung và footer.
- data/cakes.json: dữ liệu nhóm bánh; PHP dùng foreach để hiển thị card.
- assets/css/: CSS bố cục theo mẫu và clone.css cho tương tác cục bộ.
- assets/js/home.js: JavaScript thuần cho menu, drawer điện thoại, tìm kiếm không dấu, xem mẫu bánh, giỏ trống, cuộn tin tức và về đầu trang.
- upload/, thumbs/, assets/fonts/: ảnh và font cục bộ.

## Phạm vi và giới hạn
- Bám sát bố cục, nội dung, màu, font, ảnh, họa tiết của trang chủ mẫu.
- Bốn card bánh được dựng bằng PHP từ JSON; menu và tìm kiếm hoạt động trong trang.
- Giỏ chỉ hiển thị trạng thái trống theo phạm vi trang chủ; không có đặt hàng/thanh toán.
- Form có kiểm tra dữ liệu bằng trình duyệt và PHP; không lưu yêu cầu và không gửi dữ liệu đến tiệm. Khi hợp lệ, trang báo rõ đây là bản demo.
- Các trang tin, chính sách và tiếng Anh ngoài phạm vi trang chủ vẫn liên kết tới trang mẫu. Nội dung liên hệ, mạng xã hội và iframe bản đồ được giữ theo mẫu; iframe phụ thuộc bên thứ ba.
- Không có token phiên, CAPTCHA, analytics hay API gửi yêu cầu của website gốc trong bản này.

## Nguồn tài nguyên
Ảnh, nhận diện, nội dung và các stylesheet tham chiếu được lấy từ giao diện công khai của https://demo.hylammon.com.vn/ cho bài thực hành clone theo yêu cầu. Không nhận là thiết kế hoặc tài nguyên gốc do người làm bài tự sáng tạo. Quyền đối với tài nguyên thuộc chủ sở hữu tương ứng; giữ các thông báo bản quyền/giấy phép đi kèm font.

## Kiểm tra đã thực hiện
- PHP 8.4: kiểm tra cú pháp toàn bộ file PHP, dựng trang GET và kiểm tra POST hợp lệ/không hợp lệ.
- Kiểm tra escape dữ liệu nhập, dữ liệu 4 card, 8 phần nội dung và đường dẫn ảnh/CSS/JS cục bộ.
- node --check assets/js/home.js.
- Đối chiếu bố cục qua website mẫu. Trình duyệt kiểm tra từ xa không truy cập được bản cục bộ, nên cần kiểm tra lần cuối trên WAMP/hosting, gồm desktop và điện thoại.
