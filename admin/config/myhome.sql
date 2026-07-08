-- myhome_db database schema and seed data
CREATE DATABASE IF NOT EXISTS `myhome_db` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `myhome_db`;

-- admins
CREATE TABLE IF NOT EXISTS `admins` (
  `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `username` varchar(191) NOT NULL,
  `password` varchar(191) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_admin_username` (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT IGNORE INTO `admins` (`id`,`username`,`password`,`created_at`) VALUES (1, 'admin@gmail.com', '123456', '2026-03-09 14:12:31');

-- banners
CREATE TABLE IF NOT EXISTS `banners` (
  `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `caption` text,
  `button_text` varchar(100) DEFAULT NULL,
  `button_url` varchar(255) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `sort_order` int(11) NOT NULL DEFAULT '0',
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_banners_sort_active` (`sort_order`, `is_active`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT IGNORE INTO `banners` (`id`, `title`, `caption`, `button_text`, `button_url`, `image`, `is_active`, `sort_order`, `created_at`) VALUES
  (1, 'Trusted Manpower, Security & Facility Services', 'BHCR delivers trained manpower, housekeeping, sanitation, and security support for hospitals, government institutions, and private organizations.', 'Explore Services', '#services', NULL, 1, 1, '2026-03-09 14:15:00');

-- gallery images
CREATE TABLE IF NOT EXISTS `gallery_images` (
  `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `image_path` varchar(255) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT IGNORE INTO `gallery_images` (`id`, `image_path`, `created_at`) VALUES
  (1, 'assets/images/gallery/1.png', NOW()),
  (2, 'assets/images/gallery/2.png', NOW()),
  (3, 'assets/images/gallery/3.png', NOW()),
  (4, 'assets/images/gallery/4.png', NOW()),
  (5, 'assets/images/gallery/5.png', NOW()),
  (6, 'assets/images/gallery/6.png', NOW());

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

ALTER TABLE `job_postings`
  ADD COLUMN IF NOT EXISTS `salary_range` varchar(191) DEFAULT NULL AFTER `job_type`,
  ADD COLUMN IF NOT EXISTS `experience_level` varchar(191) DEFAULT NULL AFTER `salary_range`,
  ADD COLUMN IF NOT EXISTS `education_level` varchar(191) DEFAULT NULL AFTER `experience_level`,
  ADD COLUMN IF NOT EXISTS `vacancy_count` int(10) UNSIGNED DEFAULT NULL AFTER `education_level`,
  ADD COLUMN IF NOT EXISTS `application_deadline` date DEFAULT NULL AFTER `vacancy_count`;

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
  `site_name` varchar(191) NOT NULL DEFAULT 'My Website',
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

ALTER TABLE `site_settings`
  ADD COLUMN IF NOT EXISTS `google_map_link` text AFTER `address`;

INSERT IGNORE INTO `site_settings` (
  `id`, `site_name`, `site_description`, `email`, `phone`, `address`, `google_map_link`,
  `facebook`, `instagram`, `linkedin`, `meta_title`, `meta_description`, `meta_keywords`, `created_at`
) VALUES (
  1,
  'Bharathi Human Capital Resources',
  'BHCR provides manpower, security, housekeeping, sanitation, and hospital facility support services for public and private organizations.',
  'info@bhcr.in',
  '+91 90000 00000',
  'Mahbubnagar, Telangana, India',
  'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d22247.213557505416!2d77.98231929279098!3d16.735329389099714!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3bca2603faaea475%3A0xc6e3676d440af165!2sMahbubnagar%2C%20Telangana!5e0!3m2!1sen!2sin!4v1765814104248!5m2!1sen!2sin',
  'https://www.facebook.com/',
  'https://www.instagram.com/',
  'https://www.linkedin.com/',
  'BHCR | Manpower, Security & Facility Services',
  'BHCR offers trained manpower, security services, housekeeping, sanitation, and hospital support solutions across Telangana and nearby regions.',
  'bhcr, manpower services, security services, housekeeping, hospital facility management',
  NOW()
);
