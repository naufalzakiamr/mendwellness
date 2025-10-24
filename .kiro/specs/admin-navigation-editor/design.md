# Design Document - Admin Navigation Editor

## Overview

Sistem admin navigation editor akan memperluas panel admin yang sudah ada dengan menambahkan kemampuan untuk mengelola semua halaman navigasi website, baik halaman statis maupun dinamis. Sistem ini akan mengintegrasikan manajemen konten halaman statis dengan sistem CMS yang sudah ada.

## Architecture

### Database Schema Extensions

#### Navigation Items Table
```sql
CREATE TABLE navigation_items (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    title VARCHAR(255) NOT NULL,
    url VARCHAR(255) NOT NULL,
    type ENUM('static', 'dynamic', 'external') NOT NULL,
    page_id BIGINT NULL, -- Foreign key to pages table for dynamic pages
    static_page_key VARCHAR(100) NULL, -- Key for static pages (home, about, etc)
    is_visible BOOLEAN DEFAULT TRUE,
    sort_order INT DEFAULT 0,
    icon VARCHAR(100) NULL,
    target VARCHAR(20) DEFAULT '_self',
    created_at TIMESTAMP,
    updated_at TIMESTAMP,
    
    INDEX idx_sort_order (sort_order),
    INDEX idx_visible (is_visible),
    FOREIGN KEY (page_id) REFERENCES pages(id) ON DELETE CASCADE
);
```

#### Static Page Contents Table
```sql
CREATE TABLE static_page_contents (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    page_key VARCHAR(100) NOT NULL UNIQUE,
    title VARCHAR(255) NOT NULL,
    meta_description TEXT,
    hero_title VARCHAR(255),
    hero_subtitle TEXT,
    hero_image VARCHAR(255),
    content_sections JSON,
    seo_keywords TEXT,
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP,
    updated_at TIMESTAMP,
    
    INDEX idx_page_key (page_key),
    INDEX idx_active (is_active)
);
```

### Component Architecture

#### 1. Navigation Manager Controller
- `NavigationController` - Main controller for navigation management
- `StaticPageController` - Controller for static page content management
- Extends existing admin authentication and middleware

#### 2. Models
- `NavigationItem` - Model for navigation menu items
- `StaticPageContent` - Model for static page content
- Extend existing `Page` model with navigation relationships

#### 3. Views Structure
```
resources/views/admin/navigation/
├── index.blade.php          # Main navigation management page
├── create.blade.php         # Create new menu item
├── edit.blade.php           # Edit menu item
├── reorder.blade.php        # Drag-and-drop reordering interface
├── preview.blade.php        # Navigation preview modal
└── static-pages/
    ├── home.blade.php       # Home page content editor
    ├── about.blade.php      # About page content editor
    ├── services.blade.php   # Services page content editor
    ├── clinic.blade.php     # Clinic page content editor
    └── contact.blade.php    # Contact page content editor
```

## Components and Interfaces

### 1. Navigation Management Interface

#### Main Navigation Dashboard
- **Grid Layout**: Display all menu items in sortable grid
- **Quick Actions**: Toggle visibility, edit, delete buttons
- **Bulk Operations**: Select multiple items for bulk actions
- **Search & Filter**: Filter by type, visibility, or search by title

#### Menu Item Editor
- **Form Fields**: Title, URL, type, visibility, sort order
- **Icon Picker**: Select from available icons
- **Target Options**: Same window, new window, etc.
- **Preview**: Live preview of menu item appearance

### 2. Static Page Content Editors

#### Home Page Editor
- **Hero Section**: Title, subtitle, background image, CTA button
- **Services Preview**: Featured services with images and descriptions
- **Statistics Section**: Counters and achievements
- **Testimonials**: Customer testimonials carousel

#### About Page Editor
- **Company Story**: Rich text editor for company history
- **Team Section**: Team member profiles with photos
- **Mission & Vision**: Structured content sections
- **Timeline**: Company milestones and achievements

#### Services Page Editor
- **Service Categories**: Hierarchical service organization
- **Service Items**: Individual service details with images
- **Pricing Tables**: Service pricing and packages
- **FAQ Section**: Frequently asked questions

#### Clinic Page Editor
- **Facility Images**: Photo gallery management
- **Equipment List**: Medical equipment and facilities
- **Location Info**: Address, maps, directions
- **Operating Hours**: Schedule and availability

#### Contact Page Editor
- **Contact Information**: Phone, email, address details
- **Contact Form Settings**: Form fields and validation
- **Map Integration**: Google Maps embed settings
- **Social Media Links**: Social platform links

### 3. Navigation Preview System

#### Preview Modal
- **Desktop View**: Full desktop navigation preview
- **Mobile View**: Responsive mobile navigation preview
- **Interactive**: Clickable preview with hover effects
- **Comparison**: Before/after comparison view

## Data Models

### NavigationItem Model
```php
class NavigationItem extends Model
{
    protected $fillable = [
        'title', 'url', 'type', 'page_id', 'static_page_key',
        'is_visible', 'sort_order', 'icon', 'target'
    ];

    protected $casts = [
        'is_visible' => 'boolean',
        'sort_order' => 'integer'
    ];

    // Relationships
    public function page() {
        return $this->belongsTo(Page::class);
    }

    // Scopes
    public function scopeVisible($query) {
        return $query->where('is_visible', true);
    }

    public function scopeOrdered($query) {
        return $query->orderBy('sort_order');
    }

    // Methods
    public static function getNavigationMenu() {
        return self::visible()->ordered()->get();
    }

    public function isStatic() {
        return $this->type === 'static';
    }

    public function isDynamic() {
        return $this->type === 'dynamic';
    }
}
```

### StaticPageContent Model
```php
class StaticPageContent extends Model
{
    protected $fillable = [
        'page_key', 'title', 'meta_description', 'hero_title',
        'hero_subtitle', 'hero_image', 'content_sections',
        'seo_keywords', 'is_active'
    ];

    protected $casts = [
        'content_sections' => 'array',
        'is_active' => 'boolean'
    ];

    // Static methods for each page type
    public static function getHomeContent() {
        return self::where('page_key', 'home')->first();
    }

    public static function getAboutContent() {
        return self::where('page_key', 'about')->first();
    }

    // ... other page getters
}
```

## Error Handling

### Validation Rules
- **Menu Item Title**: Required, max 255 characters, unique within navigation
- **URL**: Required, valid URL format, unique for external links
- **Sort Order**: Integer, min 0, auto-increment if not provided
- **Static Page Content**: Required fields based on page type
- **Image Uploads**: Valid image formats, max file size limits

### Error Scenarios
1. **Duplicate Menu Items**: Prevent duplicate titles or URLs
2. **Invalid Sort Order**: Handle conflicts in sort order
3. **Missing Static Content**: Graceful fallback for missing content
4. **File Upload Errors**: Clear error messages for upload failures
5. **Database Constraints**: Handle foreign key constraints properly

### Error Messages
- User-friendly error messages in Indonesian
- Specific validation feedback for each field
- Success confirmations with clear next steps
- Warning messages for destructive actions

## Testing Strategy

### Unit Tests
- **Model Tests**: Navigation item and static content model methods
- **Validation Tests**: Form validation rules and error handling
- **Relationship Tests**: Model relationships and data integrity
- **Scope Tests**: Query scopes and filtering methods

### Integration Tests
- **Navigation Display**: Test navigation rendering on frontend
- **Admin CRUD**: Test create, read, update, delete operations
- **File Upload**: Test image upload and storage functionality
- **Reordering**: Test drag-and-drop reordering functionality

### Feature Tests
- **Admin Authentication**: Test admin access controls
- **Navigation Management**: End-to-end navigation management flow
- **Static Page Editing**: Complete static page editing workflow
- **Preview Functionality**: Test preview generation and display

### Browser Tests
- **Responsive Design**: Test on different screen sizes
- **Cross-browser**: Test on major browsers
- **JavaScript Functionality**: Test interactive features
- **Accessibility**: Test keyboard navigation and screen readers

## Security Considerations

### Authentication & Authorization
- Admin-only access to navigation management
- Role-based permissions for different admin levels
- Session timeout and CSRF protection
- Secure file upload handling

### Data Validation
- Server-side validation for all inputs
- Sanitization of HTML content
- File type and size validation
- SQL injection prevention

### File Security
- Secure file upload directory
- File type whitelist validation
- Image processing and optimization
- Prevent executable file uploads

## Performance Considerations

### Caching Strategy
- Cache navigation menu data
- Cache static page content
- Invalidate cache on content updates
- Use Redis for session storage

### Database Optimization
- Proper indexing on frequently queried fields
- Optimize navigation queries
- Use eager loading for relationships
- Implement pagination for large datasets

### Frontend Optimization
- Minimize JavaScript bundle size
- Optimize images and assets
- Use CDN for static assets
- Implement lazy loading for images