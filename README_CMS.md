# KreTekIn CMS - Content Management System

## Overview
A lightweight PHP-based CMS for managing the KreTekIn website content without modifying the existing landing page design or CSS.

## Features
- **Dashboard**: Overview of all content statistics
- **Content Management**: Edit dynamic content for any section
- **Portfolio Management**: Add/edit portfolio projects
- **Testimonials**: Manage client testimonials
- **Skills**: Manage skill bars and percentages
- **Services**: Manage service offerings
- **Facts/Counters**: Manage statistics counters
- **Messages**: View contact form submissions
- **Settings**: Configure site settings and social links

## Installation

### Requirements
- PHP 7.4 or higher
- SQLite support (enabled by default in most PHP installations)
- Write permissions for the `/data` directory

### Setup Steps

1. **Access the Admin Panel**
   - Navigate to: `http://your-domain.com/admin/login.php`
   
2. **Default Login Credentials**
   - Username: `admin`
   - Password: `admin123`
   - **IMPORTANT**: Change these credentials in `config.php` after first login!

3. **Database Auto-Creation**
   - The SQLite database will be automatically created on first access
   - Database file location: `/data/database.sqlite`

## File Structure

```
/workspace/
├── config.php              # Main configuration and database functions
├── index.php               # Main landing page (unchanged)
├── api/
│   └── contact.php         # API endpoint for contact form
├── admin/
│   ├── login.php           # Admin login page
│   ├── dashboard.php       # Admin dashboard
│   ├── content.php         # Content management
│   ├── portfolio.php       # Portfolio management
│   ├── testimonials.php    # Testimonials management
│   ├── skills.php          # Skills management
│   ├── services.php        # Services management
│   ├── facts.php           # Facts/counters management
│   ├── messages.php        # Contact messages viewer
│   └── settings.php        # Site settings
└── data/
    └── database.sqlite     # SQLite database (auto-created)
```

## Usage Guide

### Managing Content
1. Go to **Content** section in admin panel
2. Enter section name (e.g., "hero", "about", "facts")
3. Enter key name (e.g., "title", "description")
4. Enter the value/content
5. Click Save

### Managing Portfolio Items
1. Go to **Portfolio** section
2. Fill in project details (title, category, client, description)
3. Click "Add Project"
4. Delete items using the Delete button

### Viewing Messages
1. Go to **Messages** section
2. View all contact form submissions
3. Mark as read/unread
4. Reply directly via email link

### Configuring Settings
1. Go to **Settings** section
2. Update site title, contact info, social media links
3. Click "Save Settings"

## Security Notes

1. **Change Default Password**: Edit `config.php` and change `ADMIN_PASSWORD`
2. **File Permissions**: Ensure `/data` directory is writable
3. **HTTPS**: Use HTTPS in production environments
4. **Regular Backups**: Backup `/data/database.sqlite` regularly

## API Endpoints

### Contact Form API
- **URL**: `/api/contact.php`
- **Method**: POST
- **Parameters**: name, email, subject, message
- **Response**: JSON with success status

## Customization

To integrate CMS data with your existing pages:

```php
<?php
require_once 'config.php';

// Get content for a section
$heroTitle = getContent('hero', 'title');
$aboutDesc = getContent('about', 'description');

// Get portfolio items
$portfolioItems = getPortfolioItems(1); // 1 = active only

// Get testimonials
$testimonials = getTestimonials(1);

// Get skills
$skills = getSkills(1);

// Get services
$services = getServices(1);

// Get facts
$facts = getFacts(1);
?>
```

## Support

For issues or questions, please contact the development team.

---
**Version**: 1.0.0
**License**: Proprietary
