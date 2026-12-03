CREATE DATABASE IF NOT EXISTS mini_travel_hub
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;
USE mini_travel_hub;

-- Có thể chạy lại file này: cấu trúc và dữ liệu mẫu đã có sẽ được giữ lại.

CREATE TABLE IF NOT EXISTS users (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(40) NOT NULL,
    email VARCHAR(190) NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('user', 'admin') NOT NULL DEFAULT 'user',
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY uq_users_username (username),
    UNIQUE KEY uq_users_email (email)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS categories (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL UNIQUE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS locations (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    category_id INT UNSIGNED NULL,
    name VARCHAR(150) NOT NULL,
    description TEXT NOT NULL,
    address VARCHAR(255) NOT NULL,
    image_url VARCHAR(1000) NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_locations_category FOREIGN KEY (category_id)
        REFERENCES categories(id) ON DELETE SET NULL ON UPDATE CASCADE,
    UNIQUE KEY uq_locations_name (name),
    INDEX idx_locations_name (name),
    INDEX idx_locations_category (category_id)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS comments (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED NOT NULL,
    location_id INT UNSIGNED NOT NULL,
    rating TINYINT UNSIGNED NOT NULL,
    content VARCHAR(1000) NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT chk_comments_rating CHECK (rating BETWEEN 1 AND 5),
    CONSTRAINT fk_comments_user FOREIGN KEY (user_id)
        REFERENCES users(id) ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT fk_comments_location FOREIGN KEY (location_id)
        REFERENCES locations(id) ON DELETE CASCADE ON UPDATE CASCADE,
    INDEX idx_comments_location (location_id),
    INDEX idx_comments_user (user_id)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS favorite_locations (
    user_id INT UNSIGNED NOT NULL,
    location_id INT UNSIGNED NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (user_id, location_id),
    CONSTRAINT fk_favorites_user FOREIGN KEY (user_id)
        REFERENCES users(id) ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT fk_favorites_location FOREIGN KEY (location_id)
        REFERENCES locations(id) ON DELETE CASCADE ON UPDATE CASCADE,
    INDEX idx_favorites_location (location_id)
) ENGINE=InnoDB;

INSERT IGNORE INTO categories (id, name) VALUES
(1, 'Danh thắng'),
(2, 'Chùa - Tâm linh'),
(3, 'Di tích lịch sử'),
(4, 'Thiên nhiên'),
(5, 'Ẩm thực');

INSERT IGNORE INTO locations (category_id, name, description, address, image_url) VALUES
(1, 'Quần thể danh thắng Tràng An',
 'Tràng An nổi bật với hệ thống núi đá vôi, hang động và dòng nước trong xanh. Du khách có thể trải nghiệm ngồi thuyền, ngắm cảnh thiên nhiên và tìm hiểu các dấu tích văn hóa, lịch sử trong khu di sản.',
 'Khu du lịch Tràng An, Ninh Bình', NULL),
(1, 'Tam Cốc – Bích Động',
 'Tam Cốc được biết đến với dòng sông Ngô Đồng uốn lượn giữa những cánh đồng và dãy núi đá vôi. Bích Động là quần thể chùa nằm hài hòa trong khung cảnh núi non, tạo nên điểm tham quan giàu nét văn hóa.',
 'Khu du lịch Tam Cốc – Bích Động, Ninh Bình', NULL),
(2, 'Chùa Bái Đính',
 'Chùa Bái Đính là quần thể kiến trúc Phật giáo có quy mô lớn, gồm nhiều công trình và không gian tham quan. Nơi đây thu hút du khách bởi kiến trúc, cảnh quan và không khí trang nghiêm.',
 'Khu núi Bái Đính, Ninh Bình', NULL),
(3, 'Cố đô Hoa Lư',
 'Cố đô Hoa Lư gắn với lịch sử nhà Đinh và nhà Tiền Lê. Khi tham quan, du khách có thể tìm hiểu về kinh đô xưa, các đền thờ và những câu chuyện về quá trình xây dựng, bảo vệ đất nước.',
 'Khu di tích Cố đô Hoa Lư, Ninh Bình', NULL),
(1, 'Hang Múa',
 'Hang Múa là điểm ngắm cảnh nổi tiếng với con đường bậc đá dẫn lên đỉnh núi. Từ trên cao, du khách có thể quan sát những dãy núi đá vôi và cánh đồng ở khu vực Tam Cốc.',
 'Khu du lịch Hang Múa, Ninh Bình', NULL),
(4, 'Khu bảo tồn thiên nhiên đất ngập nước Vân Long',
 'Vân Long là vùng đất ngập nước có cảnh quan yên bình, hệ sinh thái đa dạng và nhiều loài động thực vật. Hoạt động ngồi thuyền tham quan giúp du khách quan sát thiên nhiên và tìm hiểu ý nghĩa của việc bảo tồn.',
 'Khu bảo tồn Vân Long, Ninh Bình', NULL),
(3, 'Động Am Tiên',
 'Động Am Tiên nằm trong một thung lũng được bao quanh bởi núi đá. Hồ nước xanh và không gian tĩnh lặng tạo nên khung cảnh đặc biệt, đồng thời địa điểm này cũng gắn với những câu chuyện lịch sử địa phương.',
 'Khu di tích Am Tiên, Ninh Bình', NULL),
(5, 'Ẩm thực dê núi Ninh Bình',
 'Dê núi là một món ăn được nhiều du khách tìm hiểu khi đến Ninh Bình. Các món ăn thường được chế biến theo nhiều cách khác nhau; du khách nên lựa chọn cơ sở phục vụ bảo đảm vệ sinh và hỏi giá trước khi gọi món.',
 'Các khu ẩm thực tại Ninh Bình', NULL);
