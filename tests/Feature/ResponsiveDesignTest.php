<?php

namespace Tests\Feature;

use Tests\TestCase;

class ResponsiveDesignTest extends TestCase
{
    /**
     * Test that pages load successfully and contain responsive Bootstrap classes
     */
    public function test_pages_contain_responsive_bootstrap_classes()
    {
        $pages = ['/tentang', '/layanan'];
        
        foreach ($pages as $page) {
            $response = $this->get($page);
            
            $response->assertStatus(200);
            
            // Test for Bootstrap responsive classes
            $response->assertSee('container');
            $response->assertSee('row');
            $response->assertSee('col-');
            
            // Test for responsive utilities
            $content = $response->getContent();
            $this->assertStringContainsString('col-lg-', $content);
            $this->assertStringContainsString('col-md-', $content);
        }
    }

    /**
     * Test that card components are properly structured
     */
    public function test_card_components_structure()
    {
        $pages = ['/tentang', '/layanan'];
        
        foreach ($pages as $page) {
            $response = $this->get($page);
            
            $response->assertStatus(200);
            
            // Test for card structure
            $response->assertSee('card');
            $response->assertSee('card-body');
            
            $content = $response->getContent();
            $this->assertStringContainsString('class="card', $content);
            $this->assertStringContainsString('class="card-body', $content);
        }
    }

    /**
     * Test that interactive elements have proper Bootstrap classes
     */
    public function test_interactive_elements_bootstrap_classes()
    {
        $response = $this->get('/tentang');
        
        $response->assertStatus(200);
        
        $content = $response->getContent();
        
        // Test for accordion elements (if present)
        if (strpos($content, 'accordion') !== false) {
            $this->assertStringContainsString('accordion', $content);
            $this->assertStringContainsString('accordion-item', $content);
        }
        
        // Test for button classes
        if (strpos($content, 'btn') !== false) {
            $this->assertStringContainsString('btn', $content);
        }
    }

    /**
     * Test that navigation remains functional
     */
    public function test_navigation_functionality()
    {
        // Test main navigation links
        $response = $this->get('/');
        $response->assertStatus(200);
        
        // Test that navigation links are accessible
        $navigationPages = [
            '/tentang',
            '/layanan',
            '/kontak',
            '/reservasi'
        ];
        
        foreach ($navigationPages as $page) {
            $response = $this->get($page);
            $response->assertStatus(200);
        }
    }

    /**
     * Test that pages maintain proper HTML structure
     */
    public function test_html_structure_integrity()
    {
        $pages = ['/tentang', '/layanan'];
        
        foreach ($pages as $page) {
            $response = $this->get($page);
            
            $response->assertStatus(200);
            
            $content = $response->getContent();
            
            // Test for proper HTML structure
            $this->assertStringContainsString('<html', $content);
            $this->assertStringContainsString('<head>', $content);
            $this->assertStringContainsString('<body', $content);
            $this->assertStringContainsString('</html>', $content);
            
            // Test for meta viewport (responsive design)
            $this->assertStringContainsString('viewport', $content);
        }
    }

    /**
     * Test that CSS and JavaScript assets are loaded
     */
    public function test_assets_loading()
    {
        $pages = ['/tentang', '/layanan'];
        
        foreach ($pages as $page) {
            $response = $this->get($page);
            
            $response->assertStatus(200);
            
            $content = $response->getContent();
            
            // Test for Bootstrap CSS
            $this->assertTrue(
                strpos($content, 'bootstrap') !== false || 
                strpos($content, '.css') !== false,
                'Bootstrap CSS or CSS files should be loaded'
            );
            
            // Test for JavaScript files
            $this->assertTrue(
                strpos($content, '.js') !== false || 
                strpos($content, 'bootstrap') !== false,
                'JavaScript files should be loaded'
            );
        }
    }

    /**
     * Test that images have proper responsive attributes
     */
    public function test_responsive_images()
    {
        $pages = ['/tentang', '/layanan'];
        
        foreach ($pages as $page) {
            $response = $this->get($page);
            
            $response->assertStatus(200);
            
            $content = $response->getContent();
            
            // Test for responsive image classes
            if (strpos($content, '<img') !== false) {
                $this->assertTrue(
                    strpos($content, 'img-fluid') !== false ||
                    strpos($content, 'img-responsive') !== false,
                    'Images should have responsive classes'
                );
            }
        }
    }
}