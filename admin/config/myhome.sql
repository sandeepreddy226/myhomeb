-- myhome_db database schema and seed data
CREATE DATABASE IF NOT EXISTS `myhome_db` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `myhome_db`;

-- admins
CREATE TABLE IF NOT EXISTS `admins` (
  `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `username` varchar(191) NOT NULL,
  `password` varchar(255) NOT NULL,
  `full_name` varchar(191) DEFAULT NULL,
  `email` varchar(191) DEFAULT NULL,
  `role` enum('super_admin','admin','editor') NOT NULL DEFAULT 'admin',
  `reset_token` varchar(255) DEFAULT NULL,
  `reset_token_expiry` datetime DEFAULT NULL,
  `last_login` datetime DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_admin_username` (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT IGNORE INTO `admins` (`id`, `username`, `password`, `full_name`, `email`, `role`, `is_active`, `created_at`) VALUES
  (1, 'admin@gmail.com', '123456', 'Site Administrator', 'admin@gmail.com', 'super_admin', 1, '2026-03-09 14:12:31');

-- banners
CREATE TABLE IF NOT EXISTS `banners` (
  `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `title_highlight` varchar(255) DEFAULT NULL,
  `sub_title` varchar(255) DEFAULT NULL,
  `caption` text,
  `button_text` varchar(100) DEFAULT NULL,
  `button_url` varchar(255) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `sort_order` int(11) NOT NULL DEFAULT '0',
  `created_by` int(10) UNSIGNED DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_banners_sort_active` (`sort_order`, `is_active`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT IGNORE INTO `banners` (`id`, `title`, `title_highlight`, `sub_title`, `caption`, `button_text`, `button_url`, `image`, `is_active`, `sort_order`, `created_at`) VALUES
  (1, 'Together We Build Hope', 'Hope', 'People Helping People', 'Join us in supporting children, caring for the elderly, providing nutritious meals, and creating brighter futures through education, compassion, and community service.', 'Donate Now', 'donate.php', NULL, 1, 1, '2026-03-09 14:15:00'),
  (2, 'Caring Hearts Changing Lives', 'Lives', 'Changing Lives Every Day', 'Every act of kindness creates lasting change. Together we provide care, education, food assistance, and hope to individuals and families in need.', 'Become a Volunteer', 'volunteer.php', NULL, 1, 2, '2026-03-09 14:16:00'),
  (3, 'Inspire Hope Transform Lives', 'Lives', 'Together We Can Make a Difference', 'Your generosity helps provide shelter, food, education, and care for children and elderly people while strengthening communities through compassion and service.', 'Get Involved', 'contact.php', NULL, 1, 3, '2026-03-09 14:17:00');

-- gallery images
CREATE TABLE IF NOT EXISTS `gallery_images` (
  `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `image_path` varchar(255) NOT NULL,
  `title` varchar(255) DEFAULT NULL,
  `description` text,
  `category` varchar(100) DEFAULT NULL,
  `show_on_home` tinyint(1) NOT NULL DEFAULT '0',
  `sort_order` int(11) NOT NULL DEFAULT '0',
  `created_by` int(10) UNSIGNED DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_gallery_home_sort` (`show_on_home`, `sort_order`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT IGNORE INTO `gallery_images` (`id`, `image_path`, `show_on_home`, `sort_order`, `created_at`) VALUES
  (1, 'assets/images/gallery/1.png', 1, 1, NOW()),
  (2, 'assets/images/gallery/2.png', 1, 2, NOW()),
  (3, 'assets/images/gallery/3.png', 1, 3, NOW()),
  (4, 'assets/images/gallery/4.png', 1, 4, NOW()),
  (5, 'assets/images/gallery/5.png', 1, 5, NOW()),
  (6, 'assets/images/gallery/6.png', 1, 6, NOW());

-- events
CREATE TABLE IF NOT EXISTS `events` (
  `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `event_title` varchar(255) NOT NULL,
  `event_category` varchar(191) NOT NULL,
  `short_description` text,
  `description` longtext,
  `image` varchar(255) DEFAULT NULL,
  `event_date` datetime DEFAULT NULL,
  `event_time` varchar(100) DEFAULT NULL,
  `location` varchar(255) DEFAULT NULL,
  `venue` varchar(255) DEFAULT NULL,
  `organizer` varchar(191) DEFAULT NULL,
  `contact_email` varchar(191) DEFAULT NULL,
  `contact_phone` varchar(50) DEFAULT NULL,
  `registration_link` varchar(255) DEFAULT NULL,
  `is_featured` tinyint(1) NOT NULL DEFAULT '0',
  `status` tinyint(1) NOT NULL DEFAULT '1',
  `sort_order` int(11) NOT NULL DEFAULT '0',
  `created_by` int(10) UNSIGNED DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_events_status_featured` (`status`, `is_featured`),
  KEY `idx_events_sort_date` (`sort_order`, `event_date`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT IGNORE INTO `events` (
  `id`, `event_title`, `event_category`, `short_description`, `description`, `image`,
  `event_date`, `is_featured`, `status`, `sort_order`, `created_at`
) VALUES
  (
    1,
    'Community Blood Donation Camp',
    'Blood Donation',
    'Join us for a blood donation drive to support hospitals and emergency patients.',
    'Date: Jul 25, 2026\nTime: 10:00 AM - 6:00 PM\nLocation: City Hospital, Secunderabad\nVenue: Hospital Auditorium\nOrganizer: My Home Organization & City Hospital\nEmail: blood@myhome.org\nPhone: +91 90000 00002',
    NULL,
    '2026-07-25 10:00:00',
    1,
    1,
    1,
    NOW()
  ),
  (
    2,
    'Free Medical Camp',
    'Health Camp',
    'Free health check-ups, medicines, and consultations for underserved communities.',
    'Our medical camp provides basic health screening, doctor consultations, and essential medicines for families in need.',
    NULL,
    '2026-08-10 09:00:00',
    1,
    1,
    2,
    NOW()
  );

-- activities
CREATE TABLE IF NOT EXISTS `activities` (
  `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `activity_title` varchar(255) NOT NULL,
  `activity_category` varchar(191) NOT NULL,
  `short_description` text,
  `description` longtext,
  `image` varchar(255) DEFAULT NULL,
  `start_date` date DEFAULT NULL,
  `end_date` date DEFAULT NULL,
  `location` varchar(255) DEFAULT NULL,
  `impact_number` varchar(100) DEFAULT NULL,
  `impact_label` varchar(191) DEFAULT NULL,
  `is_featured` tinyint(1) NOT NULL DEFAULT '0',
  `status` tinyint(1) NOT NULL DEFAULT '1',
  `sort_order` int(11) NOT NULL DEFAULT '0',
  `created_by` int(10) UNSIGNED DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_activities_status_featured` (`status`, `is_featured`),
  KEY `idx_activities_sort_created` (`sort_order`, `created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT IGNORE INTO `activities` (
  `id`, `activity_title`, `activity_category`, `short_description`, `description`, `image`,
  `is_featured`, `status`, `sort_order`, `created_at`
) VALUES
  (
    1,
    'Children\'s Education Support',
    'Education',
    'Providing school supplies, uniforms, books, and educational support to underprivileged children.',
    'We support children with learning materials, school fees assistance, and mentoring to help them continue their education with dignity.',
    NULL,
    1,
    1,
    1,
    NOW()
  ),
  (
    2,
    'Food Distribution Program',
    'Food Security',
    'Serving nutritious meals and essential groceries to homeless individuals and needy families.',
    'Our volunteers distribute meals and grocery kits to families and elderly individuals who struggle to meet daily food needs.',
    NULL,
    1,
    1,
    2,
    NOW()
  ),
  (
    3,
    'Elderly Care Initiative',
    'Elderly Care',
    'Providing food, clothing, daily essentials, and compassionate care for elderly people.',
    'We visit old-age homes and vulnerable seniors in the community with food, clothing, hygiene kits, and emotional support.',
    NULL,
    1,
    1,
    3,
    NOW()
  );

-- testimonials
CREATE TABLE IF NOT EXISTS `testimonials` (
  `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(191) NOT NULL,
  `designation` varchar(191) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `testimonial_text` text NOT NULL,
  `rating` tinyint(1) NOT NULL DEFAULT '5',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `sort_order` int(11) NOT NULL DEFAULT '0',
  `created_by` int(10) UNSIGNED DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_testimonials_active_sort` (`is_active`, `sort_order`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT IGNORE INTO `testimonials` (
  `id`, `name`, `designation`, `testimonial_text`, `rating`, `is_active`, `sort_order`, `created_at`
) VALUES
  (
    1,
    'Community Volunteer',
    'Local Supporter',
    'My Home Organization genuinely cares for people in need. Their support for children and elderly families has made a real difference in our community.',
    5,
    1,
    1,
    NOW()
  ),
  (
    2,
    'Healthcare Partner',
    'Hospital Coordinator',
    'The team is compassionate, organized, and committed. Their health camps and donation drives are always conducted with professionalism and heart.',
    5,
    1,
    2,
    NOW()
  );

-- donations
CREATE TABLE IF NOT EXISTS `donations` (
  `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(191) NOT NULL,
  `email` varchar(191) NOT NULL,
  `phone` varchar(50) DEFAULT NULL,
  `amount` decimal(10,2) NOT NULL DEFAULT '0.00',
  `razorpay_order_id` varchar(191) DEFAULT NULL,
  `razorpay_payment_id` varchar(191) DEFAULT NULL,
  `razorpay_signature` varchar(255) DEFAULT NULL,
  `status` enum('pending','success','failed') NOT NULL DEFAULT 'pending',
  `is_read` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_donations_status` (`status`),
  KEY `idx_donations_is_read` (`is_read`),
  KEY `idx_donations_created_at` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- categories
CREATE TABLE IF NOT EXISTS `categories` (
  `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `category_name` varchar(191) NOT NULL,
  `order_no` int(11) NOT NULL DEFAULT '0',
  `status` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_categories_name` (`category_name`),
  KEY `idx_categories_order_status` (`order_no`, `status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT IGNORE INTO `categories` (`id`, `category_name`, `order_no`, `status`, `created_at`) VALUES
  (1, 'Housekeeping & Sanitation', 1, 1, '2026-03-09 14:16:00'),
  (2, 'Security Services', 2, 1, '2026-03-09 14:17:00'),
  (3, 'Hospital Facility Management', 3, 1, '2026-03-09 14:18:00'),
  (4, 'Manpower & Staffing', 4, 1, '2026-03-09 14:19:00');

-- job postings
CREATE TABLE IF NOT EXISTS `job_postings` (
  `jobs_posting` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `job_title` varchar(255) NOT NULL,
  `job_category` varchar(191) NOT NULL,
  `location` varchar(191) DEFAULT NULL,
  `job_type` varchar(100) DEFAULT NULL,
  `salary_range` varchar(191) DEFAULT NULL,
  `experience_level` varchar(191) DEFAULT NULL,
  `education_level` varchar(191) DEFAULT NULL,
  `vacancy_count` int(10) UNSIGNED DEFAULT NULL,
  `application_deadline` date DEFAULT NULL,
  `short_description` text,
  `description` longtext,
  `requirements` text,
  `responsibilities` text,
  `status` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`jobs_posting`),
  KEY `idx_job_postings_status` (`status`),
  KEY `idx_job_postings_category` (`job_category`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT IGNORE INTO `job_postings` (
  `jobs_posting`, `job_title`, `job_category`, `location`, `job_type`, `salary_range`,
  `experience_level`, `education_level`, `vacancy_count`, `application_deadline`,
  `short_description`, `description`, `requirements`, `responsibilities`, `status`, `created_at`
) VALUES
  (
    1,
    'Housekeeping Supervisor',
    'Housekeeping & Sanitation',
    'Hyderabad',
    'Full-time',
    '18,000 - 24,000 / Month',
    '2-4 Years',
    'Any Graduate / Diploma',
    4,
    '2026-06-30',
    'Lead housekeeping teams across commercial and institutional client locations.',
    'Monitor daily cleaning schedules, supervise housekeeping staff, maintain hygiene standards, and coordinate with site managers for smooth operations.',
    'Team handling experience\nKnowledge of cleaning chemicals and schedules\nBasic reporting and attendance management',
    'Supervise housekeeping staff\nInspect work quality and hygiene standards\nCoordinate shift schedules and site requirements',
    1,
    '2026-03-09 14:25:00'
  ),
  (
    2,
    'Security Guard',
    'Security Services',
    'Mahbubnagar',
    'Full-time',
    '16,000 - 22,000 / Month',
    '1-3 Years',
    'Inter / Any Degree',
    10,
    '2026-07-15',
    'Provide disciplined site security for hospitals, offices, and industrial premises.',
    'Perform gate control, visitor verification, incident logging, and patrol duties while maintaining a professional presence on client premises.',
    'Basic communication skills\nPrior security experience preferred\nWillingness to work in shifts',
    'Monitor entry and exit points\nMaintain visitor and incident registers\nReport suspicious activity immediately',
    1,
    '2026-03-09 14:30:00'
  ),
  (
    3,
    'Patient Care Coordinator',
    'Hospital Facility Management',
    'Secunderabad',
    'Full-time',
    '20,000 - 28,000 / Month',
    '2-5 Years',
    'Nursing / Healthcare Diploma',
    3,
    '2026-07-31',
    'Support hospital operations with patient assistance and coordination services.',
    'Assist patient movement, coordinate with nursing and support teams, maintain records, and ensure timely response for ward-level service requests.',
    'Healthcare or hospital support experience\nGood communication and coordination skills\nCompassionate patient handling',
    'Coordinate patient support tasks\nMaintain daily service records\nWork closely with hospital staff and attendants',
    1,
    '2026-03-09 14:35:00'
  );

-- job applications
CREATE TABLE IF NOT EXISTS `job_applications` (
  `application_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `job_id` int(10) UNSIGNED DEFAULT NULL,
  `full_name` varchar(191) NOT NULL,
  `email` varchar(191) NOT NULL,
  `phone` varchar(50) DEFAULT NULL,
  `resume` varchar(255) DEFAULT NULL,
  `message` text,
  `is_read` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`application_id`),
  KEY `idx_job_applications_job_id` (`job_id`),
  KEY `idx_job_applications_is_read` (`is_read`),
  CONSTRAINT `fk_job_applications_job_posting`
    FOREIGN KEY (`job_id`) REFERENCES `job_postings` (`jobs_posting`)
    ON DELETE SET NULL
    ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- contact messages
CREATE TABLE IF NOT EXISTS `contact_messages` (
  `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(191) NOT NULL,
  `email` varchar(191) NOT NULL,
  `phone` varchar(50) DEFAULT NULL,
  `subject` varchar(255) DEFAULT NULL,
  `message` text NOT NULL,
  `is_read` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_contact_messages_is_read` (`is_read`),
  KEY `idx_contact_messages_created_at` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- site settings
CREATE TABLE IF NOT EXISTS `site_settings` (
  `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `site_logo` varchar(255) DEFAULT NULL,
  `favicon` varchar(255) DEFAULT NULL,
  `footer_logo` varchar(255) DEFAULT NULL,
  `site_name` varchar(191) NOT NULL DEFAULT 'My Home Organization',
  `site_tagline` varchar(255) DEFAULT NULL,
  `site_description` text,
  `email` varchar(191) DEFAULT NULL,
  `phone` varchar(50) DEFAULT NULL,
  `address` text,
  `google_map_link` text,
  `facebook` varchar(255) DEFAULT NULL,
  `instagram` varchar(255) DEFAULT NULL,
  `twitter` varchar(255) DEFAULT NULL,
  `linkedin` varchar(255) DEFAULT NULL,
  `youtube` varchar(255) DEFAULT NULL,
  `pinterest` varchar(255) DEFAULT NULL,
  `meta_title` varchar(255) DEFAULT NULL,
  `meta_description` text,
  `meta_keywords` text,
  `analytics_code` longtext,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT IGNORE INTO `site_settings` (
  `id`, `site_name`, `site_description`, `email`, `phone`, `address`, `google_map_link`,
  `meta_title`, `meta_description`, `meta_keywords`, `created_at`
) VALUES (
  1,
  'My Home Organization',
  'My Home Organisation is an independent non-profit charitable trust and has no affiliation with any other organisation or company business using the name "My Home".',
  'rozychristina165@gmail.com',
  '+91 9676101012, +91 9392821012, +91 8688661012',
  'My Home Organisation, Plot No. 15, Sai Bhavani Nagar, Ayyappa Temple Road opposite Sai Bhavani Nagar Electrical Substation, Boduppal, Medchal Malkajgiri, Hyderabad',
  'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3806.902524962234!2d78.57345637369001!3d17.41646490196972!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3bcb9eb0b7ff9ca3%3A0xf7d6ae51742ace66!2sSai%20Bhavani%20Nagar%20Electrical%20Substation!5e0!3m2!1sen!2sin!4v1783417326056!5m2!1sen!2sin',
  'My Home Organization | Education, Food, Healthcare & Community Welfare',
  'My Home Organization is an independent non-profit charitable trust dedicated to supporting orphaned children, elderly people, homeless individuals, widows, education, food assistance, healthcare, and community welfare through compassion and service.',
  'My Home Organization, NGO Hyderabad, Charity Trust, Non Profit Organization, Elderly Care, Orphan Support, Food Distribution, Education Support',
  NOW()
);

-- ============================================================
-- Upgrade queries for existing databases
-- Safe to run multiple times on MySQL / MariaDB
-- ============================================================

SET @db_name = DATABASE();

-- banners.title_highlight
SET @banner_highlight_exists = (
  SELECT COUNT(*)
  FROM information_schema.COLUMNS
  WHERE TABLE_SCHEMA = @db_name
    AND TABLE_NAME = 'banners'
    AND COLUMN_NAME = 'title_highlight'
);
SET @banner_highlight_sql = IF(
  @banner_highlight_exists = 0,
  'ALTER TABLE `banners` ADD COLUMN `title_highlight` varchar(255) DEFAULT NULL AFTER `title`',
  'SELECT 1'
);
PREPARE banner_highlight_stmt FROM @banner_highlight_sql;
EXECUTE banner_highlight_stmt;
DEALLOCATE PREPARE banner_highlight_stmt;

-- banners.sub_title
SET @banner_subtitle_exists = (
  SELECT COUNT(*)
  FROM information_schema.COLUMNS
  WHERE TABLE_SCHEMA = @db_name
    AND TABLE_NAME = 'banners'
    AND COLUMN_NAME = 'sub_title'
);
SET @banner_subtitle_sql = IF(
  @banner_subtitle_exists = 0,
  'ALTER TABLE `banners` ADD COLUMN `sub_title` varchar(255) DEFAULT NULL AFTER `title_highlight`',
  'SELECT 1'
);
PREPARE banner_subtitle_stmt FROM @banner_subtitle_sql;
EXECUTE banner_subtitle_stmt;
DEALLOCATE PREPARE banner_subtitle_stmt;

-- banners.created_by
SET @banner_created_by_exists = (
  SELECT COUNT(*)
  FROM information_schema.COLUMNS
  WHERE TABLE_SCHEMA = @db_name
    AND TABLE_NAME = 'banners'
    AND COLUMN_NAME = 'created_by'
);
SET @banner_created_by_sql = IF(
  @banner_created_by_exists = 0,
  'ALTER TABLE `banners` ADD COLUMN `created_by` int(10) UNSIGNED DEFAULT NULL AFTER `sort_order`',
  'SELECT 1'
);
PREPARE banner_created_by_stmt FROM @banner_created_by_sql;
EXECUTE banner_created_by_stmt;
DEALLOCATE PREPARE banner_created_by_stmt;

-- banners.updated_at
SET @banner_updated_at_exists = (
  SELECT COUNT(*)
  FROM information_schema.COLUMNS
  WHERE TABLE_SCHEMA = @db_name
    AND TABLE_NAME = 'banners'
    AND COLUMN_NAME = 'updated_at'
);
SET @banner_updated_at_sql = IF(
  @banner_updated_at_exists = 0,
  'ALTER TABLE `banners` ADD COLUMN `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP AFTER `created_at`',
  'SELECT 1'
);
PREPARE banner_updated_at_stmt FROM @banner_updated_at_sql;
EXECUTE banner_updated_at_stmt;
DEALLOCATE PREPARE banner_updated_at_stmt;

-- gallery_images extra columns
SET @gallery_title_exists = (
  SELECT COUNT(*)
  FROM information_schema.COLUMNS
  WHERE TABLE_SCHEMA = @db_name
    AND TABLE_NAME = 'gallery_images'
    AND COLUMN_NAME = 'title'
);
SET @gallery_title_sql = IF(
  @gallery_title_exists = 0,
  'ALTER TABLE `gallery_images` ADD COLUMN `title` varchar(255) DEFAULT NULL AFTER `image_path`',
  'SELECT 1'
);
PREPARE gallery_title_stmt FROM @gallery_title_sql;
EXECUTE gallery_title_stmt;
DEALLOCATE PREPARE gallery_title_stmt;

SET @gallery_description_exists = (
  SELECT COUNT(*)
  FROM information_schema.COLUMNS
  WHERE TABLE_SCHEMA = @db_name
    AND TABLE_NAME = 'gallery_images'
    AND COLUMN_NAME = 'description'
);
SET @gallery_description_sql = IF(
  @gallery_description_exists = 0,
  'ALTER TABLE `gallery_images` ADD COLUMN `description` text AFTER `title`',
  'SELECT 1'
);
PREPARE gallery_description_stmt FROM @gallery_description_sql;
EXECUTE gallery_description_stmt;
DEALLOCATE PREPARE gallery_description_stmt;

SET @gallery_category_exists = (
  SELECT COUNT(*)
  FROM information_schema.COLUMNS
  WHERE TABLE_SCHEMA = @db_name
    AND TABLE_NAME = 'gallery_images'
    AND COLUMN_NAME = 'category'
);
SET @gallery_category_sql = IF(
  @gallery_category_exists = 0,
  'ALTER TABLE `gallery_images` ADD COLUMN `category` varchar(100) DEFAULT NULL AFTER `description`',
  'SELECT 1'
);
PREPARE gallery_category_stmt FROM @gallery_category_sql;
EXECUTE gallery_category_stmt;
DEALLOCATE PREPARE gallery_category_stmt;

SET @gallery_show_on_home_exists = (
  SELECT COUNT(*)
  FROM information_schema.COLUMNS
  WHERE TABLE_SCHEMA = @db_name
    AND TABLE_NAME = 'gallery_images'
    AND COLUMN_NAME = 'show_on_home'
);
SET @gallery_show_on_home_sql = IF(
  @gallery_show_on_home_exists = 0,
  'ALTER TABLE `gallery_images` ADD COLUMN `show_on_home` tinyint(1) NOT NULL DEFAULT ''0'' AFTER `category`',
  'SELECT 1'
);
PREPARE gallery_show_on_home_stmt FROM @gallery_show_on_home_sql;
EXECUTE gallery_show_on_home_stmt;
DEALLOCATE PREPARE gallery_show_on_home_stmt;

SET @gallery_sort_order_exists = (
  SELECT COUNT(*)
  FROM information_schema.COLUMNS
  WHERE TABLE_SCHEMA = @db_name
    AND TABLE_NAME = 'gallery_images'
    AND COLUMN_NAME = 'sort_order'
);
SET @gallery_sort_order_sql = IF(
  @gallery_sort_order_exists = 0,
  'ALTER TABLE `gallery_images` ADD COLUMN `sort_order` int(11) NOT NULL DEFAULT ''0'' AFTER `show_on_home`',
  'SELECT 1'
);
PREPARE gallery_sort_order_stmt FROM @gallery_sort_order_sql;
EXECUTE gallery_sort_order_stmt;
DEALLOCATE PREPARE gallery_sort_order_stmt;

-- donations Razorpay schema upgrade
SET @donations_table_exists = (
  SELECT COUNT(*)
  FROM information_schema.TABLES
  WHERE TABLE_SCHEMA = @db_name
    AND TABLE_NAME = 'donations'
);
SET @donations_name_exists = (
  SELECT COUNT(*)
  FROM information_schema.COLUMNS
  WHERE TABLE_SCHEMA = @db_name
    AND TABLE_NAME = 'donations'
    AND COLUMN_NAME = 'name'
);
SET @donations_donor_name_exists = (
  SELECT COUNT(*)
  FROM information_schema.COLUMNS
  WHERE TABLE_SCHEMA = @db_name
    AND TABLE_NAME = 'donations'
    AND COLUMN_NAME = 'donor_name'
);

SET @donations_rename_name_sql = IF(
  @donations_table_exists = 1 AND @donations_name_exists = 0 AND @donations_donor_name_exists = 1,
  'ALTER TABLE `donations` CHANGE COLUMN `donor_name` `name` varchar(191) NOT NULL',
  'SELECT 1'
);
PREPARE donations_rename_name_stmt FROM @donations_rename_name_sql;
EXECUTE donations_rename_name_stmt;
DEALLOCATE PREPARE donations_rename_name_stmt;

SET @donations_email_exists = (
  SELECT COUNT(*)
  FROM information_schema.COLUMNS
  WHERE TABLE_SCHEMA = @db_name
    AND TABLE_NAME = 'donations'
    AND COLUMN_NAME = 'email'
);
SET @donations_donor_email_exists = (
  SELECT COUNT(*)
  FROM information_schema.COLUMNS
  WHERE TABLE_SCHEMA = @db_name
    AND TABLE_NAME = 'donations'
    AND COLUMN_NAME = 'donor_email'
);
SET @donations_rename_email_sql = IF(
  @donations_table_exists = 1 AND @donations_email_exists = 0 AND @donations_donor_email_exists = 1,
  'ALTER TABLE `donations` CHANGE COLUMN `donor_email` `email` varchar(191) NOT NULL',
  'SELECT 1'
);
PREPARE donations_rename_email_stmt FROM @donations_rename_email_sql;
EXECUTE donations_rename_email_stmt;
DEALLOCATE PREPARE donations_rename_email_stmt;

SET @donations_phone_exists = (
  SELECT COUNT(*)
  FROM information_schema.COLUMNS
  WHERE TABLE_SCHEMA = @db_name
    AND TABLE_NAME = 'donations'
    AND COLUMN_NAME = 'phone'
);
SET @donations_add_phone_sql = IF(
  @donations_table_exists = 1 AND @donations_phone_exists = 0,
  'ALTER TABLE `donations` ADD COLUMN `phone` varchar(50) DEFAULT NULL AFTER `email`',
  'SELECT 1'
);
PREPARE donations_add_phone_stmt FROM @donations_add_phone_sql;
EXECUTE donations_add_phone_stmt;
DEALLOCATE PREPARE donations_add_phone_stmt;

SET @donations_razorpay_order_exists = (
  SELECT COUNT(*)
  FROM information_schema.COLUMNS
  WHERE TABLE_SCHEMA = @db_name
    AND TABLE_NAME = 'donations'
    AND COLUMN_NAME = 'razorpay_order_id'
);
SET @donations_add_razorpay_order_sql = IF(
  @donations_table_exists = 1 AND @donations_razorpay_order_exists = 0,
  'ALTER TABLE `donations` ADD COLUMN `razorpay_order_id` varchar(191) DEFAULT NULL AFTER `amount`',
  'SELECT 1'
);
PREPARE donations_add_razorpay_order_stmt FROM @donations_add_razorpay_order_sql;
EXECUTE donations_add_razorpay_order_stmt;
DEALLOCATE PREPARE donations_add_razorpay_order_stmt;

SET @donations_razorpay_payment_exists = (
  SELECT COUNT(*)
  FROM information_schema.COLUMNS
  WHERE TABLE_SCHEMA = @db_name
    AND TABLE_NAME = 'donations'
    AND COLUMN_NAME = 'razorpay_payment_id'
);
SET @donations_add_razorpay_payment_sql = IF(
  @donations_table_exists = 1 AND @donations_razorpay_payment_exists = 0,
  'ALTER TABLE `donations` ADD COLUMN `razorpay_payment_id` varchar(191) DEFAULT NULL AFTER `razorpay_order_id`',
  'SELECT 1'
);
PREPARE donations_add_razorpay_payment_stmt FROM @donations_add_razorpay_payment_sql;
EXECUTE donations_add_razorpay_payment_stmt;
DEALLOCATE PREPARE donations_add_razorpay_payment_stmt;

SET @donations_razorpay_signature_exists = (
  SELECT COUNT(*)
  FROM information_schema.COLUMNS
  WHERE TABLE_SCHEMA = @db_name
    AND TABLE_NAME = 'donations'
    AND COLUMN_NAME = 'razorpay_signature'
);
SET @donations_add_razorpay_signature_sql = IF(
  @donations_table_exists = 1 AND @donations_razorpay_signature_exists = 0,
  'ALTER TABLE `donations` ADD COLUMN `razorpay_signature` varchar(255) DEFAULT NULL AFTER `razorpay_payment_id`',
  'SELECT 1'
);
PREPARE donations_add_razorpay_signature_stmt FROM @donations_add_razorpay_signature_sql;
EXECUTE donations_add_razorpay_signature_stmt;
DEALLOCATE PREPARE donations_add_razorpay_signature_stmt;

SET @donations_status_exists = (
  SELECT COUNT(*)
  FROM information_schema.COLUMNS
  WHERE TABLE_SCHEMA = @db_name
    AND TABLE_NAME = 'donations'
    AND COLUMN_NAME = 'status'
);
SET @donations_status_sql = IF(
  @donations_table_exists = 1 AND @donations_status_exists = 0,
  'ALTER TABLE `donations` ADD COLUMN `status` enum(''pending'',''success'',''failed'') NOT NULL DEFAULT ''pending'' AFTER `razorpay_signature`',
  'SELECT 1'
);
PREPARE donations_status_stmt FROM @donations_status_sql;
EXECUTE donations_status_stmt;
DEALLOCATE PREPARE donations_status_stmt;

SET @donations_is_read_exists = (
  SELECT COUNT(*)
  FROM information_schema.COLUMNS
  WHERE TABLE_SCHEMA = @db_name
    AND TABLE_NAME = 'donations'
    AND COLUMN_NAME = 'is_read'
);
SET @donations_add_is_read_sql = IF(
  @donations_table_exists = 1 AND @donations_is_read_exists = 0,
  'ALTER TABLE `donations` ADD COLUMN `is_read` tinyint(1) NOT NULL DEFAULT ''0'' AFTER `status`',
  'SELECT 1'
);
PREPARE donations_add_is_read_stmt FROM @donations_add_is_read_sql;
EXECUTE donations_add_is_read_stmt;
DEALLOCATE PREPARE donations_add_is_read_stmt;

UPDATE `donations`
SET `status` = 'success'
WHERE `status` IS NULL
   OR `status` = ''
   OR (`status` = 'pending' AND `razorpay_payment_id` IS NOT NULL AND `razorpay_payment_id` <> '');

-- seed / fix banner highlight values
UPDATE `banners`
SET `title_highlight` = 'Hope'
WHERE `id` = 1
  AND `title` = 'Together We Build Hope'
  AND (`title_highlight` IS NULL OR `title_highlight` = '');

INSERT IGNORE INTO `banners` (`id`, `title`, `title_highlight`, `sub_title`, `caption`, `button_text`, `button_url`, `image`, `is_active`, `sort_order`, `created_at`) VALUES
  (2, 'Caring Hearts Changing Lives', 'Lives', 'Changing Lives Every Day', 'Every act of kindness creates lasting change. Together we provide care, education, food assistance, and hope to individuals and families in need.', 'Become a Volunteer', 'volunteer.php', NULL, 1, 2, '2026-03-09 14:16:00'),
  (3, 'Inspire Hope Transform Lives', 'Lives', 'Together We Can Make a Difference', 'Your generosity helps provide shelter, food, education, and care for children and elderly people while strengthening communities through compassion and service.', 'Get Involved', 'contact.php', NULL, 1, 3, '2026-03-09 14:17:00');
