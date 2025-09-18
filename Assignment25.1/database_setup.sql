-- =====================================================
-- News Website Database Setup Script
-- =====================================================
-- This script creates the complete database structure
-- for the News Website with admin features
-- =====================================================

-- Step 1: Create Database
-- =====================================================
CREATE DATABASE IF NOT EXISTS `news_website` 
CHARACTER SET utf8mb4 
COLLATE utf8mb4_unicode_ci;

USE `news_website`;

-- Step 2: Create Tables
-- =====================================================

-- Users Table
-- =====================================================
CREATE TABLE IF NOT EXISTS `users` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `username` VARCHAR(50) UNIQUE NOT NULL,
    `email` VARCHAR(100) UNIQUE NOT NULL,
    `password` VARCHAR(255) NOT NULL,
    `user_level` ENUM('admin', 'editor', 'author', 'subscriber') DEFAULT 'subscriber',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Categories Table
-- =====================================================
CREATE TABLE IF NOT EXISTS `categories` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `name` VARCHAR(100) NOT NULL,
    `slug` VARCHAR(100) UNIQUE NOT NULL,
    `description` TEXT,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Posts Table
-- =====================================================
CREATE TABLE IF NOT EXISTS `posts` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `title` VARCHAR(255) NOT NULL,
    `slug` VARCHAR(255) UNIQUE NOT NULL,
    `content` TEXT NOT NULL,
    `excerpt` TEXT,
    `featured_image` VARCHAR(255),
    `category_id` INT,
    `author_id` INT NOT NULL,
    `status` ENUM('draft', 'published', 'archived') DEFAULT 'draft',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (`category_id`) REFERENCES `categories`(`id`) ON DELETE SET NULL,
    FOREIGN KEY (`author_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Comments Table
-- =====================================================
CREATE TABLE IF NOT EXISTS `comments` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `post_id` INT NOT NULL,
    `author_name` VARCHAR(100) NOT NULL,
    `author_email` VARCHAR(100) NOT NULL,
    `content` TEXT NOT NULL,
    `status` ENUM('pending', 'approved', 'spam') DEFAULT 'pending',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`post_id`) REFERENCES `posts`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Step 3: Insert Default Data
-- =====================================================

-- Create Admin User
-- =====================================================
-- Password: admin123 (hashed using PHP password_hash())
INSERT INTO `users` (`username`, `email`, `password`, `user_level`) 
VALUES ('admin', 'admin@news.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin');

-- Create Default Categories
-- =====================================================
INSERT INTO `categories` (`name`, `slug`, `description`) VALUES
('Technology', 'technology', 'Latest news about technology and innovation'),
('Business', 'business', 'Business news, finance, and market updates'),
('Sports', 'sports', 'Sports news, events, and updates'),
('Health', 'health', 'Health, wellness, and medical news'),
('Entertainment', 'entertainment', 'Entertainment news, movies, music, and celebrity updates');

-- Create Sample Posts
-- =====================================================
INSERT INTO `posts` (`title`, `slug`, `content`, `excerpt`, `category_id`, `author_id`, `status`) VALUES
('Welcome to NewsHub - Your Complete News Website', 'welcome-to-newshub-your-complete-news-website', 'Welcome to NewsHub! This is a complete news website built with PHP and MySQL. You can create, edit, and manage posts through the admin panel. The website features user authentication, content management, and a responsive design that works on all devices.

## Key Features:
- **Admin Dashboard**: Complete statistics and overview
- **Post Management**: Create, edit, delete posts with featured images
- **User Management**: Add users with different permission levels
- **Category Organization**: Organize content by categories
- **Comment Moderation**: Approve, spam, or delete comments
- **Search Functionality**: Full-text search across posts
- **Responsive Design**: Works on desktop, tablet, and mobile

## Getting Started:
1. Login to the admin panel using the default credentials
2. Create your first post
3. Add categories to organize content
4. Customize the design to match your brand
5. Start publishing your news!

To get started, login to the admin panel using the default credentials and start creating your content!', 'Welcome to your new news website! This complete CMS includes admin features, user management, and responsive design.', 1, 1, 'published'),

('Getting Started with Your News Website', 'getting-started-with-your-news-website', 'Here\'s a comprehensive guide on how to use your new news website effectively:

## Admin Panel Features:

### 1. Dashboard
- View website statistics
- Monitor recent posts and users
- Quick access to all features

### 2. Post Management
- **Create Posts**: Add new articles with rich content
- **Edit Posts**: Modify existing content
- **Featured Images**: Upload and manage post images
- **Status Control**: Save as draft or publish immediately
- **Categories**: Organize posts by topics

### 3. User Management
- **Add Users**: Create new user accounts
- **Permission Levels**: 
  - Admin: Full access to all features
  - Editor: Can manage all posts and content
  - Author: Can create and edit their own posts
  - Subscriber: Can view content and comment
- **Edit Users**: Modify user details and permissions

### 4. Category Management
- **Create Categories**: Add new content categories
- **Edit Categories**: Modify category names and descriptions
- **Organize Content**: Group posts by topics

### 5. Comment Moderation
- **Approve Comments**: Review and approve user comments
- **Spam Control**: Mark inappropriate comments as spam
- **Delete Comments**: Remove unwanted comments

## Best Practices:
- Keep your content fresh and updated
- Use descriptive titles and excerpts
- Add relevant categories to posts
- Moderate comments regularly
- Backup your database regularly', 'Learn how to use your new website effectively with this comprehensive guide.', 2, 1, 'published'),

('Technology Trends in 2024', 'technology-trends-in-2024', 'The technology landscape continues to evolve rapidly in 2024. Here are the key trends that are shaping the future:

## Artificial Intelligence (AI)
AI continues to transform industries with more sophisticated applications in healthcare, finance, and education. Machine learning algorithms are becoming more efficient and accessible.

## Cloud Computing
Organizations are increasingly moving to cloud-based solutions for better scalability, cost efficiency, and remote work capabilities. Hybrid cloud solutions are gaining popularity.

## Cybersecurity
With the rise in cyber threats, cybersecurity has become a top priority for businesses of all sizes. Zero-trust security models and AI-powered threat detection are emerging trends.

## Internet of Things (IoT)
Connected devices are becoming more prevalent, creating new opportunities and challenges. Smart cities, connected homes, and industrial IoT are driving innovation.

## Sustainable Technology
Green tech solutions are gaining momentum as companies focus on environmental responsibility. Renewable energy, electric vehicles, and sustainable data centers are key areas.

## 5G and Edge Computing
5G networks are enabling faster, more reliable connections, while edge computing brings processing power closer to data sources for improved performance.

These trends are shaping the future of technology and will continue to influence how we work, live, and interact with digital systems.', 'Explore the latest technology trends that are shaping 2024 and beyond.', 1, 1, 'published'),

('Business Growth Strategies for Small Companies', 'business-growth-strategies-for-small-companies', 'Small businesses face unique challenges when it comes to growth. Here are proven strategies to help your company expand:

## Digital Transformation
- **Online Presence**: Establish a strong web presence
- **Social Media**: Leverage social platforms for marketing
- **E-commerce**: Expand into online sales
- **Automation**: Implement tools to streamline operations

## Customer Focus
- **Customer Service**: Prioritize excellent customer experience
- **Feedback Systems**: Implement regular feedback collection
- **Loyalty Programs**: Reward repeat customers
- **Personalization**: Tailor offerings to customer needs

## Financial Management
- **Cash Flow**: Monitor and optimize cash flow
- **Funding**: Explore various funding options
- **Cost Control**: Identify and reduce unnecessary expenses
- **Investment**: Invest in growth opportunities

## Team Building
- **Hiring**: Recruit the right talent
- **Training**: Invest in employee development
- **Culture**: Build a positive company culture
- **Retention**: Implement strategies to retain top talent

## Market Expansion
- **New Markets**: Identify and enter new markets
- **Product Development**: Create new products or services
- **Partnerships**: Form strategic alliances
- **Franchising**: Consider franchising opportunities

Success requires careful planning, execution, and adaptation to changing market conditions.', 'Discover proven strategies to help your small business grow and thrive in competitive markets.', 2, 1, 'published'),

('Health and Wellness Tips for Remote Workers', 'health-and-wellness-tips-for-remote-workers', 'Remote work has become the new normal, but it comes with unique health challenges. Here are essential tips to maintain your health and wellness:

## Physical Health
- **Ergonomic Setup**: Invest in a proper chair and desk
- **Regular Breaks**: Take breaks every hour to stretch
- **Exercise Routine**: Schedule regular physical activity
- **Eye Care**: Follow the 20-20-20 rule for screen time

## Mental Health
- **Work-Life Balance**: Set clear boundaries between work and personal time
- **Social Connection**: Maintain relationships with colleagues and friends
- **Stress Management**: Practice meditation or mindfulness
- **Professional Help**: Seek support when needed

## Nutrition
- **Meal Planning**: Plan healthy meals in advance
- **Hydration**: Drink plenty of water throughout the day
- **Healthy Snacks**: Keep nutritious snacks nearby
- **Regular Meals**: Don\'t skip meals due to work pressure

## Workspace Optimization
- **Natural Light**: Position your workspace near windows
- **Air Quality**: Ensure good ventilation
- **Noise Control**: Use headphones or find quiet spaces
- **Organization**: Keep your workspace clean and organized

## Technology Balance
- **Screen Time**: Limit non-work screen time
- **Blue Light**: Use blue light filters on devices
- **Digital Detox**: Take regular breaks from technology
- **Notification Management**: Control notification settings

Remember, your health is your most valuable asset. Prioritize it even when working from home.', 'Essential health and wellness tips to help remote workers stay healthy and productive.', 4, 1, 'published');

-- Step 4: Create Indexes for Better Performance
-- =====================================================
CREATE INDEX `idx_posts_status` ON `posts` (`status`);
CREATE INDEX `idx_posts_category` ON `posts` (`category_id`);
CREATE INDEX `idx_posts_author` ON `posts` (`author_id`);
CREATE INDEX `idx_posts_created` ON `posts` (`created_at`);
CREATE INDEX `idx_comments_post` ON `comments` (`post_id`);
CREATE INDEX `idx_comments_status` ON `comments` (`status`);

-- Step 5: Verification Queries
-- =====================================================
-- Uncomment the following lines to verify the setup:

-- SELECT 'Database Setup Complete!' as Status;
-- SELECT COUNT(*) as 'Total Users' FROM users;
-- SELECT COUNT(*) as 'Total Categories' FROM categories;
-- SELECT COUNT(*) as 'Total Posts' FROM posts;
-- SELECT COUNT(*) as 'Total Comments' FROM comments;

-- =====================================================
-- Setup Complete!
-- =====================================================
-- Default Admin Login:
-- Username: admin
-- Password: admin123
-- 
-- Next Steps:
-- 1. Update your config/database.php with correct credentials
-- 2. Access your website at http://localhost/Assignment25.1/
-- 3. Login to admin panel and change default password
-- 4. Start creating your content!
-- =====================================================
