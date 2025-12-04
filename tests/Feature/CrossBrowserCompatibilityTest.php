<?php

namespace Tests\Feature;

use Tests\TestCase;

class CrossBrowserCompatibilityTest extends TestCase
{
    /**
     * Test that pages have proper HTML5 doctype and structure
     */
    public function test_pages_have_proper_html5_structure()
    {
        $pages = ['/tentang', '/layanan'];
        
        foreach ($pages as $page) {
            $response = $this->get($page);
            
            $response->assertStatus(200);
            
            $content = $response->getContent();
            
            // Test for HTML5 doctype
            $this->assertStringStartsWith('<!DOCTYPE html>', $content);
            
            // Test for proper HTML structure
            $this->assertStringContainsString('<html', $content);
            $this->assertStringContainsString('<head>', $content);
            $this->assertStringContainsString('<body', $content);
            $this->assertStringContainsString('</html>', $content);
            
            // Test for meta viewport (essential for mobile compatibility)
            $this->assertStringContainsString('name="viewport"', $content);
            $this->assertStringContainsString('width=device-width', $content);
        }
    }

    /**
     * Test that pages include Bootstrap CSS for cross-browser compatibility
     */
    public function test_pages_include_bootstrap_css()
    {
        $pages = ['/tentang', '/layanan'];
        
        foreach ($pages as $page) {
            $response = $this->get($page);
            
            $response->assertStatus(200);
            
            $content = $response->getContent();
            
            // Test for Bootstrap CSS inclusion
            $this->assertTrue(
                strpos($content, 'bootstrap') !== false,
                'Bootstrap CSS should be included for cross-browser compatibility'
            );
        }
    }

    /**
     * Test that pages use semantic HTML elements for accessibility
     */
    public function test_pages_use_semantic_html()
    {
        $pages = ['/tentang', '/layanan'];
        
        foreach ($pages as $page) {
            $response = $this->get($page);
            
            $response->assertStatus(200);
            
            $content = $response->getContent();
            
            // Test for semantic HTML elements
            $this->assertTrue(
                strpos($content, '<main') !== false ||
                strpos($content, '<section') !== false ||
                strpos($content, '<article') !== false,
                'Pages should use semantic HTML elements'
            );
        }
    }

    /**
     * Test that pages have proper charset declaration
     */
    public function test_pages_have_proper_charset()
    {
        $pages = ['/tentang', '/layanan'];
        
        foreach ($pages as $page) {
            $response = $this->get($page);
            
            $response->assertStatus(200);
            
            $content = $response->getContent();
            
            // Test for UTF-8 charset
            $this->assertStringContainsString('charset="UTF-8"', $content);
        }
    }

    /**
     * Test that pages include proper CSS and JavaScript for functionality
     */
    public function test_pages_include_required_assets()
    {
        $pages = ['/tentang', '/layanan'];
        
        foreach ($pages as $page) {
            $response = $this->get($page);
            
            $response->assertStatus(200);
            
            $content = $response->getContent();
            
            // Test for CSS inclusion
            $this->assertTrue(
                strpos($content, '.css') !== false,
                'CSS files should be included'
            );
            
            // Test for JavaScript inclusion
            $this->assertTrue(
                strpos($content, '.js') !== false,
                'JavaScript files should be included'
            );
        }
    }

    /**
     * Test that interactive elements have proper attributes for cross-browser support
     */
    public function test_interactive_elements_have_proper_attributes()
    {
        $pages = ['/tentang', '/layanan'];
        
        foreach ($pages as $page) {
            $response = $this->get($page);
            
            $response->assertStatus(200);
            
            $content = $response->getContent();
            
            // Test for Bootstrap data attributes (cross-browser JavaScript compatibility)
            if (strpos($content, 'data-bs-') !== false) {
                $this->assertTrue(
                    strpos($content, 'data-bs-toggle') !== false ||
                    strpos($content, 'data-bs-target') !== false,
                    'Bootstrap interactive elements should have proper data attributes'
                );
            }
        }
    }

    /**
     * Test that forms have proper attributes for cross-browser compatibility
     */
    public function test_forms_have_proper_attributes()
    {
        $pages = ['/tentang', '/layanan', '/kontak'];
        
        foreach ($pages as $page) {
            $response = $this->get($page);
            
            $response->assertStatus(200);
            
            $content = $response->getContent();
            
            // Test forms if they exist
            if (strpos($content, '<form') !== false) {
                // Forms should have method and action attributes
                $this->assertTrue(
                    strpos($content, 'method=') !== false,
                    'Forms should have method attribute'
                );
            }
        }
    }

    /**
     * Test that images have proper attributes for cross-browser compatibility
     */
    public function test_images_have_proper_attributes()
    {
        $pages = ['/tentang', '/layanan'];
        
        foreach ($pages as $page) {
            $response = $this->get($page);
            
            $response->assertStatus(200);
            
            $content = $response->getContent();
            
            // Test images if they exist
            if (strpos($content, '<img') !== false) {
                // Images should have alt attributes for accessibility
                $this->assertTrue(
                    strpos($content, 'alt=') !== false,
                    'Images should have alt attributes'
                );
            }
        }
    }

    /**
     * Test that pages don't use deprecated HTML elements
     */
    public function test_pages_avoid_deprecated_elements()
    {
        $pages = ['/tentang', '/layanan'];
        
        foreach ($pages as $page) {
            $response = $this->get($page);
            
            $response->assertStatus(200);
            
            $content = $response->getContent();
            
            // Test that deprecated elements are not used
            $deprecatedElements = ['<center', '<font', '<marquee', '<blink'];
            
            foreach ($deprecatedElements as $element) {
                $this->assertStringNotContainsString(
                    $element,
                    $content,
                    "Deprecated element {$element} should not be used"
                );
            }
        }
    }

    /**
     * Test that pages use proper ARIA attributes for accessibility
     */
    public function test_pages_use_proper_aria_attributes()
    {
        $pages = ['/tentang', '/layanan'];
        
        foreach ($pages as $page) {
            $response = $this->get($page);
            
            $response->assertStatus(200);
            
            $content = $response->getContent();
            
            // Test for ARIA attributes if interactive elements exist
            if (strpos($content, 'accordion') !== false) {
                $this->assertTrue(
                    strpos($content, 'aria-') !== false,
                    'Interactive elements should have ARIA attributes for accessibility'
                );
            }
        }
    }
}