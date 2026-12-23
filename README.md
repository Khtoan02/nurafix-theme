# Dawn Bridge® NURA-FIX – WordPress Theme

Theme WordPress dạng single-page landing chuyên biệt cho sản phẩm **Dawn Bridge® NURA-FIX**, được chuyển đổi từ bản dựng HTML/CSS/JS gốc sang chuẩn cấu trúc theme WordPress (không yêu cầu plugin bên thứ ba).

## Cấu trúc thư mục
- `style.css` – Thông tin nhận diện theme WordPress và các lớp hỗ trợ core.
- `functions.php` – Khai báo hỗ trợ theme, tối ưu `wp_head`, enqueue Google Fonts (`Baloo 2`, `Nunito`), `assets/css/styles.css` và `assets/js/app.js` kèm `wp_localize_script`.
- `front-page.php` & `index.php` – Tự động tải trang landing `nurafix-landing.php` ngay khi kích hoạt theme.
- `nurafix-landing.php` – Page Template (`Template Name: Trang NURA-FIX`) chứa toàn bộ giao diện landing page với đường dẫn tài nguyên động theo `get_template_directory_uri()`.
- `page.php` & `404.php` – Template dự phòng và điều hướng về trang chủ.
- `assets/css/styles.css` – Stylesheet chính của giao diện NURA-FIX (kèm căn chỉnh cho WordPress Admin Bar).
- `assets/js/app.js` – Dữ liệu và logic tương tác (Hero carousel, tab 4 rối loạn, mô phỏng Synapse, 5 kỹ năng vận động, 3-Tab sản phẩm, bảng kiểm nghiệm, modal hồ sơ & tư vấn).
- `assets/img/` – Toàn bộ hình ảnh sản phẩm, logo Dawn Bridge, chứng nhận GMP/MeSTI/Malaysia và bản scan hồ sơ TCB.
- `screenshot.png` – Ảnh đại diện hiển thị trong WordPress Admin → Appearance → Themes.

## Hướng dẫn cài đặt trên WordPress
1. Clone hoặc tải thư mục này vào `wp-content/themes/nurafix` (hoặc nén thành `nurafix.zip` rồi tải lên qua **Giao diện → Thêm mới → Tải giao diện lên**).
2. Vào **Giao diện (Appearance) → Giao diện (Themes)** và bấm **Kích hoạt (Activate)** theme **Dawn Bridge NURA-FIX**.
3. Trang chủ sẽ hiển thị ngay lập tức mà không cần cấu hình thêm; hoặc bạn có thể tạo một Trang (Page) mới và chọn template **Trang NURA-FIX**.
