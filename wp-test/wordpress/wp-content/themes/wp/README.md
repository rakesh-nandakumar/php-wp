# Rakesh Portfolio WordPress Theme

A modern, fully responsive WordPress theme converted from Next.js, featuring dynamic content management for portfolio, skills, experience, and blog content.

## 🚀 Features

### ✨ Core Functionality

- **Custom Post Types**: Portfolio, Skills, Experience, Services, Contact Submissions
- **Dynamic Content Management**: All content editable through WordPress admin
- **Responsive Design**: Mobile-first approach with modern CSS
- **SEO Optimized**: Built-in SEO features and structured data
- **Performance Optimized**: Lightweight and fast-loading

### 🎨 Design Features

- **Modern Portfolio Layout**: Clean, professional design
- **Interactive Elements**: Smooth animations and transitions
- **Typography**: Google Fonts integration with readable typography
- **Dark/Light Theme Support**: Theme customizer integration
- **Mobile Menu**: Responsive navigation system

### 🔧 Admin Features

- **Theme Customizer**: Easy setup of personal information, social links, etc.
- **Custom Meta Boxes**: Detailed content management for all post types
- **Data Migration Tool**: Import JSON data from Next.js version
- **Widget Areas**: Customizable footer widgets
- **Menu Management**: WordPress native menu system

## 📋 Requirements

- WordPress 5.0 or higher
- PHP 7.4 or higher
- MySQL 5.6 or higher
- Modern web browser with JavaScript enabled

## 🛠 Installation

### Method 1: Manual Installation

1. **Download the theme files** from the `wp` folder
2. **Create a ZIP file** of all contents in the `wp` folder
3. **Upload to WordPress**:
   - Go to `Appearance > Themes` in your WordPress admin
   - Click `Add New > Upload Theme`
   - Choose your ZIP file and click `Install Now`
   - Click `Activate` once installed

### Method 2: FTP Upload

1. **Copy the theme folder** to your WordPress installation:
   ```
   /wp-content/themes/rakesh-portfolio/
   ```
2. **Activate the theme** in `Appearance > Themes`

## 🎯 Initial Setup

### 1. Data Migration (Recommended)

After activating the theme:

1. Go to `Appearance > Data Migration`
2. Click `Start Migration` to import your JSON data
3. This will create:
   - Portfolio items from `portfolio.json`
   - Skills from `about.json`
   - Experience from `about.json`
   - Services from `services.json`
   - Blog posts from `blogs.json`

### 2. Theme Customization

Go to `Appearance > Customize` to set up:

#### Personal Information

- Your name
- Professional titles (comma-separated)
- Short bio
- CV/Resume link

#### Contact Information

- Email address
- Phone number
- Social media links (LinkedIn, GitHub, Twitter, Instagram)

#### Images

- Upload your profile image
- Set hero background image

### 3. Menu Setup

1. Go to `Appearance > Menus`
2. Create a new menu or edit existing
3. Add pages and assign to `Primary Menu` location

### 4. Widget Setup

Go to `Appearance > Widgets` to customize footer areas:

- Footer Widget 1
- Footer Widget 2
- Footer Widget 3

## 📝 Content Management

### Portfolio Items

**Location**: `Portfolio > Add New`

**Fields**:

- Title & Description (main content)
- Short Description
- Technologies (comma-separated)
- GitHub Link
- Live Demo Link
- Status (Completed, Ongoing, Planned)
- Project Type (Work, Personal, Freelance)
- Featured Project (checkbox)
- Categories (Portfolio Category taxonomy)

### Skills

**Location**: `Skills > Add New`

**Fields**:

- Skill Name (title)
- Description (content)
- Skill Level (0-100%)
- Years of Experience
- Icon (Font Awesome class or image URL)
- Skill Categories

### Experience

**Location**: `Experience > Add New`

**Fields**:

- Position Title
- Job Description (content)
- Company Name
- Employment Period
- Current Position (checkbox)

### Services

**Location**: `Services > Add New`

**Fields**:

- Service Title
- Service Description (content)
- Icon (Font Awesome class)

### Blog Posts

**Location**: `Posts > Add New`

Standard WordPress blog functionality with additional fields:

- Reading Time
- Author Name
- Featured Post

## 🎨 Customization

### Adding Custom CSS

1. Go to `Appearance > Customize > Additional CSS`
2. Add your custom styles

### Modifying Templates

Theme files are located in:

```
/wp-content/themes/rakesh-portfolio/
```

Key template files:

- `index.php` - Homepage
- `single-portfolio.php` - Portfolio item detail
- `archive-portfolio.php` - Portfolio listing
- `single.php` - Blog post detail
- `page-about.php` - About page template

### Custom Post Type Extensions

To add new fields or modify existing ones, edit:

- `functions.php` - Custom post type registration
- `inc/template-functions.php` - Helper functions

## 🔧 Advanced Configuration

### Performance Optimization

1. **Image Optimization**: Use WebP format for images
2. **Caching**: Install a caching plugin like WP Rocket
3. **CDN**: Consider using a CDN for static assets
4. **Minification**: Use asset minification plugins

### SEO Setup

1. Install Yoast SEO or RankMath
2. Configure meta descriptions and titles
3. Set up XML sitemaps
4. Optimize images with alt tags

### Security

1. Use strong passwords
2. Install a security plugin like Wordfence
3. Keep WordPress and plugins updated
4. Use SSL certificate

## 🐛 Troubleshooting

### Migration Issues

**Problem**: Migration fails or incomplete
**Solution**:

1. Check file permissions on JSON files
2. Ensure JSON files exist in the `data` folder
3. Check WordPress error logs

### Portfolio Filter Not Working

**Problem**: Filter buttons don't work
**Solution**:

1. Ensure JavaScript is enabled
2. Check browser console for errors
3. Verify jQuery is loading properly

### Images Not Displaying

**Problem**: Portfolio/blog images not showing
**Solution**:

1. Check image paths in JSON files
2. Ensure images exist in `/public/` folder
3. Verify WordPress media upload permissions

### Contact Form Issues

**Problem**: Contact form not sending emails
**Solution**:

1. Check WordPress email configuration
2. Install SMTP plugin for reliable email delivery
3. Verify email addresses in theme customizer

## 📱 Mobile Responsiveness

The theme is fully responsive and tested on:

- iPhone (various sizes)
- Android devices
- Tablets (iPad, Android tablets)
- Desktop screens (1920px+)

Breakpoints:

- Mobile: < 768px
- Tablet: 768px - 1024px
- Desktop: > 1024px

## 🔄 Updates & Maintenance

### Regular Maintenance

1. **WordPress Updates**: Keep WordPress core updated
2. **Plugin Updates**: Update plugins regularly
3. **Theme Updates**: Check for theme updates
4. **Backup**: Regular backups of site and database

### Content Updates

- **Portfolio**: Add new projects regularly
- **Blog**: Maintain active blog for SEO
- **Skills**: Update skill levels and add new technologies
- **Experience**: Add new positions and achievements

## 📞 Support

### Getting Help

1. **Documentation**: Check this README first
2. **WordPress Codex**: [WordPress.org documentation](https://wordpress.org/support/)
3. **Community Forums**: WordPress support communities
4. **Professional Help**: Consider hiring a WordPress developer

### Common Resources

- [WordPress Developer Documentation](https://developer.wordpress.org/)
- [CSS-Tricks](https://css-tricks.com/) for CSS customization
- [Font Awesome Icons](https://fontawesome.com/icons) for icon references

## 🎉 Deployment Checklist

Before going live:

- [ ] All content imported and reviewed
- [ ] Personal information updated in customizer
- [ ] Contact form tested and working
- [ ] All images optimized and loading
- [ ] SEO plugin installed and configured
- [ ] SSL certificate installed
- [ ] Backup system in place
- [ ] Analytics code added
- [ ] Social media links tested
- [ ] Mobile responsiveness verified
- [ ] Page speed optimized
- [ ] Contact information accurate

## 📄 License

This theme is built for personal use. Feel free to modify and customize according to your needs.

## 🙏 Credits

- **Original Design**: Converted from Next.js portfolio
- **Icons**: Feather Icons
- **Fonts**: Google Fonts
- **Framework**: WordPress
- **CSS Framework**: Custom CSS with Bootstrap-inspired grid system

---

**Happy Building! 🚀**

For any questions or support, please refer to the troubleshooting section or WordPress documentation.
