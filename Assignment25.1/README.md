# News Website - Complete PHP CMS

A complete news/business website with admin panel built using PHP and MySQL. This project includes user authentication, content management, and a responsive design.

## Features

### Frontend
- **Responsive Design**: Mobile-first approach with modern UI
- **News Display**: Featured posts, category browsing, search functionality
- **User Authentication**: Login, registration, and user management
- **Comment System**: Users can comment on posts (with moderation)
- **Search**: Full-text search across posts
- **Categories**: Organized content by categories

### Admin Panel
- **Dashboard**: Statistics and overview of the website
- **Content Management**: Create, edit, delete posts with rich text editing
- **User Management**: Manage users with different permission levels
- **Category Management**: Organize content with categories
- **Comment Moderation**: Approve, spam, or delete comments
- **File Uploads**: Featured image support for posts

### User Levels
- **Admin**: Full access to all features
- **Editor**: Can create, edit, and manage all posts
- **Author**: Can create and edit their own posts
- **Subscriber**: Can view content and comment

## Installation

### Requirements
- PHP 7.4 or higher
- MySQL 5.7 or higher
- Web server (Apache/Nginx)

### Setup Instructions

1. **Clone or download the project files**
   ```bash
   # Place all files in your web server directory
   # For XAMPP: C:\xampp\htdocs\news-website
   # For WAMP: C:\wamp\www\news-website
   ```

2. **Create MySQL Database**
   ```sql
   CREATE DATABASE news_website;
   ```

3. **Configure Database Connection**
   - Open `config/database.php`
   - Update the database credentials:
   ```php
   $config = [
       'host' => 'localhost',
       'dbname' => 'news_website',
       'username' => 'root',
       'password' => 'your_password',
       'charset' => 'utf8mb4'
   ];
   ```

4. **Initialize Database**
   - The database tables will be created automatically when you first access the website
   - Default admin account will be created:
     - Username: `admin`
     - Password: `admin123`

5. **Set Permissions**
   - Make sure the `uploads/` directory is writable
   - Set appropriate permissions for file uploads

6. **Access the Website**
   - Frontend: `http://localhost/news-website/`
   - Admin Panel: `http://localhost/news-website/admin/`

## File Structure

```
news-website/
├── assets/
│   ├── css/
│   │   ├── style.css          # Main stylesheet
│   │   └── admin.css          # Admin panel styles
│   └── js/
│       ├── main.js            # Frontend JavaScript
│       └── admin.js           # Admin panel JavaScript
├── auth/
│   ├── login.php              # User login
│   ├── register.php           # User registration
│   └── logout.php             # User logout
├── admin/
│   ├── includes/
│   │   ├── header.php         # Admin header
│   │   └── sidebar.php        # Admin sidebar
│   ├── dashboard.php          # Admin dashboard
│   ├── posts.php              # Posts management
│   ├── add-post.php           # Add new post
│   ├── edit-post.php          # Edit post
│   ├── users.php              # User management
│   ├── add-user.php           # Add new user
│   ├── edit-user.php          # Edit user
│   ├── categories.php         # Category management
│   └── comments.php           # Comment moderation
├── config/
│   └── database.php           # Database configuration
├── includes/
│   └── functions.php          # Utility functions
├── uploads/                   # File uploads directory
├── index.php                  # Homepage
├── post.php                   # Single post view
├── category.php               # Category page
├── search.php                 # Search results
└── README.md                  # This file
```

## Usage

### Admin Panel

1. **Login**: Use the default admin credentials or create a new admin user
2. **Dashboard**: View website statistics and recent activity
3. **Posts**: Manage all posts - create, edit, delete, and publish
4. **Users**: Add new users and manage permissions
5. **Categories**: Organize content with categories
6. **Comments**: Moderate user comments

### Creating Content

1. **Add Post**: Go to Admin → Add Post
2. **Fill Details**: Title, content, excerpt, category, featured image
3. **Publish**: Set status to "Published" or save as "Draft"
4. **Manage**: Edit or delete posts from the Posts page

### User Management

1. **Add User**: Go to Admin → Add User
2. **Set Level**: Choose appropriate permission level
3. **Manage**: Edit user details or change permissions

## Security Features

- **Password Hashing**: All passwords are securely hashed
- **Input Sanitization**: All user inputs are sanitized
- **SQL Injection Protection**: Using prepared statements
- **XSS Protection**: Output is properly escaped
- **File Upload Security**: Restricted file types and sizes
- **Session Management**: Secure session handling

## Customization

### Styling
- Modify `assets/css/style.css` for frontend styling
- Modify `assets/css/admin.css` for admin panel styling

### Functionality
- Add new features in `includes/functions.php`
- Extend admin features by adding new PHP files in `admin/`

### Database
- Modify `config/database.php` for database changes
- Add new tables by extending the `initDatabase()` function

## Troubleshooting

### Common Issues

1. **Database Connection Error**
   - Check database credentials in `config/database.php`
   - Ensure MySQL server is running
   - Verify database exists

2. **File Upload Issues**
   - Check `uploads/` directory permissions
   - Verify PHP upload settings in php.ini

3. **Admin Panel Not Accessible**
   - Ensure you're logged in with admin/editor permissions
   - Check session configuration

4. **Images Not Displaying**
   - Verify file paths are correct
   - Check file permissions

### Support

For issues or questions:
1. Check the error logs in your web server
2. Verify all requirements are met
3. Ensure proper file permissions are set

## License

This project is open source and available under the MIT License.

## Contributing

Feel free to contribute to this project by:
- Reporting bugs
- Suggesting new features
- Submitting pull requests
- Improving documentation

---

**Note**: Remember to change the default admin password after installation for security purposes.
