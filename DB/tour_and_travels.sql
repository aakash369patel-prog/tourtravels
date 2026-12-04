-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 04, 2026 at 02:28 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `tour_and_travels`
--

-- --------------------------------------------------------

--
-- Table structure for table `banners`
--

CREATE TABLE `banners` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `subtitle` varchar(255) DEFAULT NULL,
  `badge_text` varchar(255) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `link_url` varchar(255) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `sort_order` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `banners`
--

INSERT INTO `banners` (`id`, `title`, `subtitle`, `badge_text`, `image`, `link_url`, `is_active`, `sort_order`, `created_at`, `updated_at`) VALUES
(1, 'Offers to Inspire You', 'Up to 40% OFF on selected domestic packages', 'Up to 40% OFF', 'images/tours/banner-offers.jpg', NULL, 1, 1, '2026-12-01 07:04:40', '2026-12-02 01:26:40');

-- --------------------------------------------------------

--
-- Table structure for table `booking_inquiries`
--

CREATE TABLE `booking_inquiries` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tour_package_id` bigint(20) UNSIGNED DEFAULT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(255) NOT NULL,
  `travel_date` date DEFAULT NULL,
  `travelers_count` smallint(5) UNSIGNED NOT NULL DEFAULT 1,
  `message` text DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'new',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `cache`
--

INSERT INTO `cache` (`key`, `value`, `expiration`) VALUES
('himalayan-journeys-cache-site_setting_address_dharamshala', 's:25:\"Depot Bazzar, Dharamshala\";', 1796198213),
('himalayan-journeys-cache-site_setting_address_manali', 's:57:\"Himalayan Shopping Arcade opposite Nagar Parishad, Manali\";', 1796198212),
('himalayan-journeys-cache-site_setting_business_hours', 's:13:\"10 AM - 07 PM\";', 1796198212),
('himalayan-journeys-cache-site_setting_tagline', 's:47:\"India\'s Fastest Growing Travel Booking Platform\";', 1796198212),
('himalayan-journeys-cache-site_setting_tour_phone', 's:14:\"+91 7876468424\";', 1796198212),
('jp-tours-and-travels-cache-site_setting_address_dharamshala', 's:25:\"Depot Bazzar, Dharamshala\";', 1796200849),
('jp-tours-and-travels-cache-site_setting_address_manali', 's:57:\"Himalayan Shopping Arcade opposite Nagar Parishad, Manali\";', 1796200849),
('jp-tours-and-travels-cache-site_setting_business_hours', 's:13:\"10 AM - 07 PM\";', 1796200849),
('jp-tours-and-travels-cache-site_setting_tagline', 's:47:\"India\'s Fastest Growing Travel Booking Platform\";', 1796200849),
('jp-tours-and-travels-cache-site_setting_tour_phone', 's:14:\"+91 7876468424\";', 1796200849);

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `sort_order` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`, `slug`, `description`, `image`, `is_active`, `sort_order`, `created_at`, `updated_at`) VALUES
(1, 'Himachal Pradesh', 'himachal-pradesh', 'Customized Himachal Pradesh holiday packages.', 'images/tours/categories/himachal-pradesh.jpg', 1, 1, '2026-12-01 07:04:40', '2026-12-02 01:26:40'),
(2, 'Rajasthan', 'rajasthan', 'Customized Rajasthan holiday packages.', 'images/tours/categories/rajasthan.jpg', 1, 2, '2026-12-01 07:04:40', '2026-12-02 01:26:40'),
(3, 'Ladakh', 'ladakh', 'Customized Ladakh holiday packages.', 'images/tours/categories/ladakh.jpg', 1, 3, '2026-12-01 07:04:40', '2026-12-02 01:26:40'),
(4, 'Kashmir', 'kashmir', 'Customized Kashmir holiday packages.', 'images/tours/categories/kashmir.jpg', 1, 4, '2026-12-01 07:04:40', '2026-12-02 01:26:40'),
(5, 'Kerala', 'kerala', 'Customized Kerala holiday packages.', 'images/tours/categories/kerala.jpg', 1, 5, '2026-12-01 07:04:40', '2026-12-02 01:26:40'),
(6, 'Uttarakhand', 'uttarakhand', 'Customized Uttarakhand holiday packages.', 'images/tours/categories/uttarakhand.jpg', 1, 6, '2026-12-01 07:04:40', '2026-12-02 01:26:40');

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` tinyint(3) UNSIGNED NOT NULL,
  `reserved_at` int(10) UNSIGNED DEFAULT NULL,
  `available_at` int(10) UNSIGNED NOT NULL,
  `created_at` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `total_jobs` int(11) NOT NULL,
  `pending_jobs` int(11) NOT NULL,
  `failed_jobs` int(11) NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` mediumtext DEFAULT NULL,
  `cancelled_at` int(11) DEFAULT NULL,
  `created_at` int(11) NOT NULL,
  `finished_at` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2026_12_01_122129_create_categories_table', 1),
(5, '2026_12_01_122130_create_tour_packages_table', 1),
(6, '2026_12_01_122131_create_banners_table', 1),
(7, '2026_12_01_122131_create_site_settings_table', 1),
(8, '2026_12_01_122132_create_booking_inquiries_table', 1),
(9, '2026_12_01_122144_add_is_admin_to_users_table', 1);

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('h0CXyASI9T8IsynRi4KI99mTEHnWcvvLgT9Ce7J5', NULL, '127.0.0.1', 'curl/8.23.0', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiMW5XNXp3SXBwMW5zT2RZS3NoUEFqWjIyY2dRN0pNaHpYclJWT1RaUSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAyMCI7czo1OiJyb3V0ZSI7czo0OiJob21lIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1796197250),
('l2H82EugMokMYeUYBeE2l88R4W9sLZM12LYI4TQn', NULL, '127.0.0.1', 'curl/8.23.0', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoidmx4NFA5dnlkSGZIWHlmREd2NWhjemxNYlN4WEptNHYyVTJoVmtKViI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMCI7czo1OiJyb3V0ZSI7czo0OiJob21lIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1796194629),
('rjA8YUl7CUR2ynuFIYx3EixmUYCjOjy83D9Zsywt', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiYzNod0JCdnhxb0RidzQyQmNORHJNdEZ5cVFEVEtnMGJwajRpb1BMUiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMCI7czo1OiJyb3V0ZSI7czo0OiJob21lIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1796128983),
('TTCeYofd9hlzj52Gbl4qpgpJgbPyoc0jv9GWt4fE', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoicnVmV0JYWmFyY2ZiOXBIaGlOTE1qVm9pVThkOFY4Zk1NQ2kyN3Q3WSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMCI7czo1OiJyb3V0ZSI7czo0OiJob21lIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1796194665),
('zMUvn9lFZGm8WxbZSC0UWwNyOGFCDhFlyreAP7eZ', NULL, '127.0.0.1', 'curl/8.23.0', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiQWE5UjF4bDR2M204THVydGxaejhTUnVYbVBCbkY4MGQydzFiZnJnQyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMCI7czo1OiJyb3V0ZSI7czo0OiJob21lIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1796194613);

-- --------------------------------------------------------

--
-- Table structure for table `site_settings`
--

CREATE TABLE `site_settings` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `key` varchar(255) NOT NULL,
  `value` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `site_settings`
--

INSERT INTO `site_settings` (`id`, `key`, `value`, `created_at`, `updated_at`) VALUES
(1, 'tagline', 'India\'s Fastest Growing Travel Booking Platform', '2026-12-01 07:04:39', '2026-12-01 07:04:39'),
(2, 'tour_phone', '+91 7876468424', '2026-12-01 07:04:40', '2026-12-01 07:04:40'),
(3, 'hotel_phone', '+91 6230210083', '2026-12-01 07:04:40', '2026-12-01 07:04:40'),
(4, 'transport_phone', '+91 6230210059', '2026-12-01 07:04:40', '2026-12-01 07:04:40'),
(5, 'business_hours', '10 AM - 07 PM', '2026-12-01 07:04:40', '2026-12-01 07:04:40'),
(6, 'address_manali', 'Himalayan Shopping Arcade opposite Nagar Parishad, Manali', '2026-12-01 07:04:40', '2026-12-01 07:04:40'),
(7, 'address_dharamshala', 'Depot Bazzar, Dharamshala', '2026-12-01 07:04:40', '2026-12-01 07:04:40');

-- --------------------------------------------------------

--
-- Table structure for table `tour_packages`
--

CREATE TABLE `tour_packages` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `category_id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `subtitle` varchar(255) DEFAULT NULL,
  `description` longtext DEFAULT NULL,
  `itinerary` longtext DEFAULT NULL,
  `inclusions` varchar(255) DEFAULT NULL,
  `duration_nights` smallint(5) UNSIGNED NOT NULL DEFAULT 0,
  `duration_days` smallint(5) UNSIGNED NOT NULL DEFAULT 0,
  `departure_city` varchar(255) DEFAULT NULL,
  `destinations` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`destinations`)),
  `price_original` decimal(12,2) NOT NULL DEFAULT 0.00,
  `price_discounted` decimal(12,2) NOT NULL DEFAULT 0.00,
  `discount_percent` tinyint(3) UNSIGNED NOT NULL DEFAULT 0,
  `price_unit` varchar(255) NOT NULL DEFAULT 'per person',
  `book_advance_amount` decimal(12,2) DEFAULT NULL,
  `is_customizable` tinyint(1) NOT NULL DEFAULT 1,
  `is_featured` tinyint(1) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `section_tag` varchar(255) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `valid_till` date DEFAULT NULL,
  `sort_order` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tour_packages`
--

INSERT INTO `tour_packages` (`id`, `category_id`, `title`, `slug`, `subtitle`, `description`, `itinerary`, `inclusions`, `duration_nights`, `duration_days`, `departure_city`, `destinations`, `price_original`, `price_discounted`, `discount_percent`, `price_unit`, `book_advance_amount`, `is_customizable`, `is_featured`, `is_active`, `section_tag`, `image`, `valid_till`, `sort_order`, `created_at`, `updated_at`) VALUES
(1, 1, 'Classic Shimla Manali Tour', 'classic-shimla-manali-tour', 'Customizable package with handpicked stays.', 'A fully customizable itinerary with hotels, sightseeing and transport support.', 'Day 1: Arrival and local sightseeing.\nDay 2-3: Explore highlights.\nFinal day: Return journey.', 'Accommodation\nBreakfast\nSightseeing\nTransport as per itinerary', 5, 6, 'Chandigarh', '[{\"name\":\"Manali\",\"nights\":3},{\"name\":\"Shimla\",\"nights\":2}]', 23885.00, 19108.00, 20, 'per person', NULL, 1, 1, 1, NULL, 'images/tours/packages/classic-shimla-manali.jpg', '2027-12-02', 1, '2026-12-01 07:04:40', '2026-12-02 01:26:40'),
(2, 1, 'Enchanting Manali', 'enchanting-manali', 'Customizable package with handpicked stays.', 'A fully customizable itinerary with hotels, sightseeing and transport support.', 'Day 1: Arrival and local sightseeing.\nDay 2-3: Explore highlights.\nFinal day: Return journey.', 'Accommodation\nBreakfast\nSightseeing\nTransport as per itinerary', 3, 4, 'Delhi', '[{\"name\":\"Manali\",\"nights\":3}]', 20902.00, 16721.00, 20, 'per person', 10000.00, 1, 1, 1, NULL, 'images/tours/packages/enchanting-manali.jpg', '2027-12-02', 2, '2026-12-01 07:04:40', '2026-12-02 01:26:40'),
(3, 1, 'Manali Deluxe Honeymoon Ex Delhi', 'manali-deluxe-honeymoon-ex-delhi', 'Customizable package with handpicked stays.', 'A fully customizable itinerary with hotels, sightseeing and transport support.', 'Day 1: Arrival and local sightseeing.\nDay 2-3: Explore highlights.\nFinal day: Return journey.', 'Accommodation\nBreakfast\nSightseeing\nTransport as per itinerary', 3, 4, 'Delhi', '[{\"name\":\"Manali\",\"nights\":3}]', 51975.00, 38981.00, 25, 'per couple', 15000.00, 1, 1, 1, 'honeymoon', 'images/tours/packages/manali-honeymoon.jpg', '2027-12-02', 3, '2026-12-01 07:04:40', '2026-12-02 01:26:40'),
(4, 2, 'Deluxe - Golden Triangle Tour', 'deluxe-golden-triangle-tour', 'Customizable package with handpicked stays.', 'A fully customizable itinerary with hotels, sightseeing and transport support.', 'Day 1: Arrival and local sightseeing.\nDay 2-3: Explore highlights.\nFinal day: Return journey.', 'Accommodation\nBreakfast\nSightseeing\nTransport as per itinerary', 3, 4, 'Delhi', '[{\"name\":\"Agra\",\"nights\":1},{\"name\":\"Jaipur\",\"nights\":2}]', 16269.00, 16269.00, 0, 'per person', NULL, 1, 1, 1, NULL, 'images/tours/packages/golden-triangle.jpg', '2027-12-02', 4, '2026-12-01 07:04:40', '2026-12-02 01:26:40'),
(5, 2, 'Deluxe - Regal Rajasthan Explorer', 'deluxe-regal-rajasthan-explorer', 'Customizable package with handpicked stays.', 'A fully customizable itinerary with hotels, sightseeing and transport support.', 'Day 1: Arrival and local sightseeing.\nDay 2-3: Explore highlights.\nFinal day: Return journey.', 'Accommodation\nBreakfast\nSightseeing\nTransport as per itinerary', 6, 7, 'Jaipur', '[{\"name\":\"Jaipur\",\"nights\":2},{\"name\":\"Jodhpur\",\"nights\":2},{\"name\":\"Udaipur\",\"nights\":2}]', 12285.00, 9828.00, 20, 'per person', 10000.00, 1, 0, 1, NULL, 'images/tours/packages/rajasthan-explorer.jpg', '2027-12-02', 5, '2026-12-01 07:04:40', '2026-12-02 01:26:40'),
(6, 3, 'Most Wanted Ladakh Package Tour', 'most-wanted-ladakh-package-tour', 'Customizable package with handpicked stays.', 'A fully customizable itinerary with hotels, sightseeing and transport support.', 'Day 1: Arrival and local sightseeing.\nDay 2-3: Explore highlights.\nFinal day: Return journey.', 'Accommodation\nBreakfast\nSightseeing\nTransport as per itinerary', 5, 6, 'Leh', '[{\"name\":\"Leh\",\"nights\":2},{\"name\":\"Nubra Valley\",\"nights\":1},{\"name\":\"Pangong Lake\",\"nights\":1}]', 16269.00, 16269.00, 0, 'per person', 10000.00, 1, 1, 1, NULL, 'images/tours/packages/ladakh.jpg', '2027-12-02', 6, '2026-12-01 07:04:40', '2026-12-02 01:26:40'),
(7, 4, 'Mesmerising Kashmir', 'mesmerising-kashmir', 'Customizable package with handpicked stays.', 'A fully customizable itinerary with hotels, sightseeing and transport support.', 'Day 1: Arrival and local sightseeing.\nDay 2-3: Explore highlights.\nFinal day: Return journey.', 'Accommodation\nBreakfast\nSightseeing\nTransport as per itinerary', 4, 5, 'Srinagar', '[{\"name\":\"Srinagar\",\"nights\":4}]', 30000.00, 24000.00, 20, 'per person', 10000.00, 1, 0, 1, NULL, 'images/tours/packages/kashmir.jpg', '2027-12-02', 7, '2026-12-01 07:04:40', '2026-12-02 01:26:40'),
(8, 1, 'Manali Together', 'manali-together', 'Customizable package with handpicked stays.', 'A fully customizable itinerary with hotels, sightseeing and transport support.', 'Day 1: Arrival and local sightseeing.\nDay 2-3: Explore highlights.\nFinal day: Return journey.', 'Accommodation\nBreakfast\nSightseeing\nTransport as per itinerary', 3, 4, 'Delhi', '[{\"name\":\"Manali\",\"nights\":3}]', 31992.00, 25594.00, 20, 'per person', 10000.00, 1, 0, 1, 'family', 'images/tours/packages/manali-family.jpg', '2027-12-02', 8, '2026-12-01 07:04:40', '2026-12-02 01:26:40'),
(9, 1, 'Shimla Family Fiesta', 'shimla-family-fiesta', 'Customizable package with handpicked stays.', 'A fully customizable itinerary with hotels, sightseeing and transport support.', 'Day 1: Arrival and local sightseeing.\nDay 2-3: Explore highlights.\nFinal day: Return journey.', 'Accommodation\nBreakfast\nSightseeing\nTransport as per itinerary', 2, 3, 'Delhi', '[{\"name\":\"Shimla\",\"nights\":2}]', 22608.00, 18086.00, 20, 'per person', 10000.00, 1, 0, 1, 'family', 'images/tours/packages/shimla-family.jpg', '2027-12-02', 9, '2026-12-01 07:04:40', '2026-12-02 01:26:40'),
(10, 6, 'Rishikesh – Mussoorie Himalayan Escape', 'rishikesh-mussoorie-himalayan-escape', 'Customizable package with handpicked stays.', 'A fully customizable itinerary with hotels, sightseeing and transport support.', 'Day 1: Arrival and local sightseeing.\nDay 2-3: Explore highlights.\nFinal day: Return journey.', 'Accommodation\nBreakfast\nSightseeing\nTransport as per itinerary', 3, 4, 'Delhi', '[{\"name\":\"Mussoorie\",\"nights\":2},{\"name\":\"Rishikesh\",\"nights\":1}]', 23376.00, 18701.00, 20, 'per person', 10000.00, 1, 1, 1, NULL, 'images/tours/packages/uttarakhand.jpg', '2027-12-02', 10, '2026-12-01 07:04:40', '2026-12-02 01:26:40');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `is_admin` tinyint(1) NOT NULL DEFAULT 0,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `is_admin`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Admin', 'admin@tours.local', 1, NULL, '$2y$12$xvUnLTJ429Pfw3qfr45B3uubLEkhJrlWOIRb.deeRZRjpFWWEyG4y', NULL, '2026-12-01 07:04:39', '2026-12-02 01:26:38');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `banners`
--
ALTER TABLE `banners`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `booking_inquiries`
--
ALTER TABLE `booking_inquiries`
  ADD PRIMARY KEY (`id`),
  ADD KEY `booking_inquiries_tour_package_id_foreign` (`tour_package_id`);

--
-- Indexes for table `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_expiration_index` (`expiration`);

--
-- Indexes for table `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_locks_expiration_index` (`expiration`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `categories_slug_unique` (`slug`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Indexes for table `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `site_settings`
--
ALTER TABLE `site_settings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `site_settings_key_unique` (`key`);

--
-- Indexes for table `tour_packages`
--
ALTER TABLE `tour_packages`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `tour_packages_slug_unique` (`slug`),
  ADD KEY `tour_packages_category_id_foreign` (`category_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `banners`
--
ALTER TABLE `banners`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `booking_inquiries`
--
ALTER TABLE `booking_inquiries`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `site_settings`
--
ALTER TABLE `site_settings`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `tour_packages`
--
ALTER TABLE `tour_packages`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `booking_inquiries`
--
ALTER TABLE `booking_inquiries`
  ADD CONSTRAINT `booking_inquiries_tour_package_id_foreign` FOREIGN KEY (`tour_package_id`) REFERENCES `tour_packages` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `tour_packages`
--
ALTER TABLE `tour_packages`
  ADD CONSTRAINT `tour_packages_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
