<?php

namespace Tests\Feature;

use Tests\TestCase;

class InteractiveElementsTest extends TestCase
{
    /**
     * Test that accordion elements are properly structured
     */
    public function test_accordion_structure()
    {
        $response = $this->get('/tentang');
        
        $response->assertStatus(200);
        
        $content = $response->getContent();
        
        // Check if accordion exists and test its structure
        if (strpos($content, 'accordion') !== false) {
            $this->assertStringContainsString('accordion', $content);
            $this->assertStringContainsString('data-bs-toggle', $content);
        }
    }

    /**
     * Test that card hover effects and interactions are properly set up
     */
    public function test_card_interactive_elements()
    {
        $pages = ['/tentang', '/layanan'];
        
        foreach ($pages as $page) {
            $response = $this->get($page);
            
            $response->assertStatus(200);
            
            $content = $response->getContent();
            
            // Test for card elements
            $this->assertStringContainsString('card', $content);
            
            // Test for proper Bootstrap card structure
            if (strpos($content, 'card') !== false) {
                $this->assertTrue(
                    strpos($content, 'card-body') !== false ||
                    strpos($content, 'card-header') !== false,
                    'Cards should have proper Bootstrap structure'
                );
            }
        }
    }

    /**
     * Test that buttons have proper Bootstrap classes and attributes
     */
    public function test_button_functionality()
    {
        $pages = ['/tentang', '/layanan'];
        
        foreach ($pages as $page) {
            $response = $this->get($page);
            
            $response->assertStatus(200);
            
            $content = $response->getContent();
            
            // Test for button elements
            if (strpos($content, 'btn') !== false) {
                $this->assertStringContainsString('btn', $content);
                
                // Test for proper button classes
                $this->assertTrue(
                    strpos($content, 'btn-primary') !== false ||
                    strpos($content, 'btn-secondary') !== false ||
                    strpos($content, 'btn-success') !== false ||
                    strpos($content, 'btn-info') !== false ||
                    strpos($content, 'btn-warning') !== false ||
                    strpos($content, 'btn-danger') !== false,
                    'Buttons should have proper Bootstrap color classes'
                );
            }
        }
    }

    /**
     * Test that navigation menu is interactive and properly structured
     */
    public function test_navigation_menu_structure()
    {
        $response = $this->get('/tentang');
        
        $response->assertStatus(200);
        
        $content = $response->getContent();
        
        // Test for navigation structure
        $this->assertTrue(
            strpos($content, 'navbar') !== false ||
            strpos($content, 'nav') !== false,
            'Navigation should be present'
        );
        
        // Test for navigation links
        $this->assertStringContainsString('href=', $content);
    }

    /**
     * Test that modal elements (if any) are properly structured
     */
    public function test_modal_structure()
    {
        $pages = ['/tentang', '/layanan'];
        
        foreach ($pages as $page) {
            $response = $this->get($page);
            
            $response->assertStatus(200);
            
            $content = $response->getContent();
            
            // Check if modals exist and test their structure
            if (strpos($content, 'modal') !== false) {
                $this->assertStringContainsString('modal', $content);
                $this->assertStringContainsString('modal-dialog', $content);
                $this->assertStringContainsString('modal-content', $content);
            }
        }
    }

    /**
     * Test that form elements (if any) are properly structured
     */
    public function test_form_elements()
    {
        $pages = ['/tentang', '/layanan', '/kontak'];
        
        foreach ($pages as $page) {
            $response = $this->get($page);
            
            $response->assertStatus(200);
            
            $content = $response->getContent();
            
            // Check if forms exist and test their structure
            if (strpos($content, '<form') !== false) {
                $this->assertStringContainsString('<form', $content);
                
                // Test for proper form attributes
                $this->assertTrue(
                    strpos($content, 'method=') !== false ||
                    strpos($content, 'action=') !== false,
                    'Forms should have proper method and action attributes'
                );
            }
        }
    }

    /**
     * Test that Bootstrap JavaScript components are properly initialized
     */
    public function test_bootstrap_javascript_components()
    {
        $pages = ['/tentang', '/layanan'];
        
        foreach ($pages as $page) {
            $response = $this->get($page);
            
            $response->assertStatus(200);
            
            $content = $response->getContent();
            
            // Test for Bootstrap data attributes
            if (strpos($content, 'data-bs-') !== false) {
                $this->assertTrue(
                    strpos($content, 'data-bs-toggle') !== false ||
                    strpos($content, 'data-bs-target') !== false ||
                    strpos($content, 'data-bs-dismiss') !== false,
                    'Bootstrap JavaScript components should have proper data attributes'
                );
            }
        }
    }

    /**
     * Test that icons are properly displayed
     */
    public function test_icon_elements()
    {
        $pages = ['/tentang', '/layanan'];
        
        foreach ($pages as $page) {
            $response = $this->get($page);
            
            $response->assertStatus(200);
            
            $content = $response->getContent();
            
            // Test for icon classes (Bootstrap Icons or Font Awesome)
            $this->assertTrue(
                strpos($content, 'bi-') !== false ||
                strpos($content, 'fa-') !== false ||
                strpos($content, 'fas ') !== false ||
                strpos($content, 'far ') !== false ||
                strpos($content, 'fab ') !== false,
                'Icons should be present in the content'
            );
        }
    }
}