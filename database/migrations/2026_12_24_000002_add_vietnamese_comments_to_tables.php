<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Bổ sung chú thích tiếng Việt cho toàn bộ các bảng nghiệp vụ trong MySQL
 * (không làm mất dữ liệu hiện có).
 */
return new class extends Migration
{
    public function up(): void
    {
        if (DB::getDriverName() !== 'mysql') {
            return;
        }

        // Chú thích tên bảng
        DB::statement("ALTER TABLE `site_settings` COMMENT = 'Cài đặt nội dung, tiêu đề, SEO và thông tin liên hệ toàn trang'");
        DB::statement("ALTER TABLE `service_tiers` COMMENT = 'Các gói dịch vụ gia tiên hiển thị trên trang chủ'");
        DB::statement("ALTER TABLE `products` COMMENT = 'Danh mục các mẫu gia tiên (KV-01, KV-02, ...)'");
        DB::statement("ALTER TABLE `product_images` COMMENT = 'Hình ảnh chính và phụ của từng mẫu gia tiên (đã tối ưu)'");
        DB::statement("ALTER TABLE `album_media` COMMENT = 'Hình ảnh các khu vực trang chủ: Hero, Dấu ấn, Khung hình đẹp'");
        DB::statement("ALTER TABLE `leads` COMMENT = 'Danh sách khách hàng (dâu rể) gửi yêu cầu tư vấn đặt lịch'");

        // Chú thích cột bảng site_settings
        DB::statement("ALTER TABLE `site_settings` MODIFY `key` VARCHAR(255) NOT NULL COMMENT 'Mã cấu hình (vd: hero_title, phone, address)'");
        DB::statement("ALTER TABLE `site_settings` MODIFY `value` LONGTEXT NULL COMMENT 'Giá trị nội dung hiển thị cho khách'");
        DB::statement("ALTER TABLE `site_settings` MODIFY `group` VARCHAR(255) NOT NULL DEFAULT 'general' COMMENT 'Nhóm cấu hình'");

        // Chú thích cột bảng service_tiers
        DB::statement("ALTER TABLE `service_tiers` MODIFY `title` VARCHAR(255) NOT NULL COMMENT 'Tên gói dịch vụ'");
        DB::statement("ALTER TABLE `service_tiers` MODIFY `label` VARCHAR(255) NULL COMMENT 'Nhãn phụ hiển thị trên tên gói'");
        DB::statement("ALTER TABLE `service_tiers` MODIFY `price_text` VARCHAR(255) NULL COMMENT 'Giá hoặc ghi chú báo giá'");
        DB::statement("ALTER TABLE `service_tiers` MODIFY `items` JSON NULL COMMENT 'Danh sách quyền lợi của gói'");
        DB::statement("ALTER TABLE `service_tiers` MODIFY `is_featured` TINYINT(1) NOT NULL DEFAULT 0 COMMENT 'Đánh dấu gói nổi bật (1: có, 0: không)'");
        DB::statement("ALTER TABLE `service_tiers` MODIFY `sort_order` INT NOT NULL DEFAULT 0 COMMENT 'Thứ tự hiển thị'");

        // Chú thích cột bảng products
        DB::statement("ALTER TABLE `products` MODIFY `code` VARCHAR(255) NOT NULL COMMENT 'Mã mẫu gia tiên (vd: KV-08)'");
        DB::statement("ALTER TABLE `products` MODIFY `slug` VARCHAR(255) NOT NULL COMMENT 'Đường dẫn thân thiện SEO'");
        DB::statement("ALTER TABLE `products` MODIFY `title` VARCHAR(255) NOT NULL COMMENT 'Tên mẫu gia tiên'");
        DB::statement("ALTER TABLE `products` MODIFY `tone` VARCHAR(255) NULL COMMENT 'Nhãn màu sắc hiển thị'");
        DB::statement("ALTER TABLE `products` MODIFY `tone_key` VARCHAR(255) NOT NULL DEFAULT 'crimson' COMMENT 'Nhóm lọc màu: crimson (đỏ), pink (hồng), cream (kem)'");
        DB::statement("ALTER TABLE `products` MODIFY `price_text` VARCHAR(255) NULL COMMENT 'Giá tham khảo'");
        DB::statement("ALTER TABLE `products` MODIFY `description` TEXT NULL COMMENT 'Mô tả chi tiết mẫu'");
        DB::statement("ALTER TABLE `products` MODIFY `specs` JSON NULL COMMENT 'Thông số bàn ghế, phông nền, bình nước'");
        DB::statement("ALTER TABLE `products` MODIFY `includes` JSON NULL COMMENT 'Các hạng mục đi kèm'");
        DB::statement("ALTER TABLE `products` MODIFY `is_active` TINYINT(1) NOT NULL DEFAULT 1 COMMENT 'Trạng thái hiển thị (1: hiện, 0: ẩn)'");
        DB::statement("ALTER TABLE `products` MODIFY `sort_order` INT NOT NULL DEFAULT 0 COMMENT 'Thứ tự hiển thị'");

        // Chú thích cột bảng product_images
        DB::statement("ALTER TABLE `product_images` MODIFY `url` VARCHAR(255) NOT NULL COMMENT 'Đường dẫn ảnh đã tối ưu (Cloudinary hoặc uploads)'");
        DB::statement("ALTER TABLE `product_images` MODIFY `public_id` VARCHAR(255) NULL COMMENT 'Mã định danh ảnh trên Cloudinary'");
        DB::statement("ALTER TABLE `product_images` MODIFY `caption` VARCHAR(255) NULL COMMENT 'Chú thích ảnh'");
        DB::statement("ALTER TABLE `product_images` MODIFY `original_size_kb` INT NULL COMMENT 'Dung lượng ảnh gốc (KB)'");
        DB::statement("ALTER TABLE `product_images` MODIFY `compressed_size_kb` INT NULL COMMENT 'Dung lượng sau khi nén WebP (KB)'");
        DB::statement("ALTER TABLE `product_images` MODIFY `is_primary` TINYINT(1) NOT NULL DEFAULT 0 COMMENT 'Ảnh chính (1: ảnh bìa, 0: ảnh phụ)'");
        DB::statement("ALTER TABLE `product_images` MODIFY `sort_order` INT NOT NULL DEFAULT 0 COMMENT 'Thứ tự ảnh'");

        // Chú thích cột bảng album_media
        DB::statement("ALTER TABLE `album_media` MODIFY `section` VARCHAR(255) NOT NULL DEFAULT 'scrapbook' COMMENT 'Khu vực hiển thị: hero, scrapbook (Dấu ấn), mosaic (Khung hình đẹp)'");
        DB::statement("ALTER TABLE `album_media` MODIFY `album_key` VARCHAR(255) NOT NULL DEFAULT 'all' COMMENT 'Mã nhóm album'");
        DB::statement("ALTER TABLE `album_media` MODIFY `caption` VARCHAR(255) NULL COMMENT 'Chú thích ảnh'");
        DB::statement("ALTER TABLE `album_media` MODIFY `url` VARCHAR(255) NOT NULL COMMENT 'Đường dẫn ảnh đã tối ưu'");
        DB::statement("ALTER TABLE `album_media` MODIFY `public_id` VARCHAR(255) NULL COMMENT 'Mã định danh ảnh trên Cloudinary'");
        DB::statement("ALTER TABLE `album_media` MODIFY `is_wide` TINYINT(1) NOT NULL DEFAULT 0 COMMENT 'Hiển thị ô rộng ở lưới Khung hình đẹp'");
        DB::statement("ALTER TABLE `album_media` MODIFY `sort_order` INT NOT NULL DEFAULT 0 COMMENT 'Thứ tự hiển thị'");

        // Chú thích cột bảng leads
        DB::statement("ALTER TABLE `leads` MODIFY `couple_name` VARCHAR(255) NOT NULL COMMENT 'Tên cô dâu chú rể'");
        DB::statement("ALTER TABLE `leads` MODIFY `phone` VARCHAR(255) NOT NULL COMMENT 'Số điện thoại / Zalo khách hàng'");
        DB::statement("ALTER TABLE `leads` MODIFY `wedding_date` DATE NULL COMMENT 'Ngày làm lễ cưới / hỏi'");
        DB::statement("ALTER TABLE `leads` MODIFY `package_name` VARCHAR(255) NULL COMMENT 'Tên gói hoặc mẫu quan tâm'");
        DB::statement("ALTER TABLE `leads` MODIFY `notes` TEXT NULL COMMENT 'Ghi chú thêm của khách'");
        DB::statement("ALTER TABLE `leads` MODIFY `status` VARCHAR(255) NOT NULL DEFAULT 'pending' COMMENT 'Trạng thái: pending (Chờ tư vấn), contacted (Đã liên hệ), booked (Đã chốt lịch)'");
    }

    public function down(): void
    {
        // Không xóa chú thích khi rollback
    }
};
