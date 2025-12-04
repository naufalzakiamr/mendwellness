<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FisioterapiContentTest extends TestCase
{
    /**
     * Test that tentang page displays FisioterapiKami content properly
     */
    public function test_tentang_page_displays_fisioterapi_content()
    {
        $response = $this->get('/tentang');

        $response->assertStatus(200);
        
        // Test header content
        $response->assertSee('Tentang FisioterapiKami');
        $response->assertSee('Pusat rehabilitasi fisioterapi profesional');
        
        // Test profile section statistics
        $response->assertSee('15+');
        $response->assertSee('Tahun Pengalaman Fisioterapi');
        $response->assertSee('12+');
        $response->assertSee('Fisioterapis Bersertifikat');
        $response->assertSee('8K+');
        $response->assertSee('Pasien Pulih Optimal');
        
        // Test commitment content
        $response->assertSee('Pemulihan Optimal Adalah Komitmen Kami');
        $response->assertSee('evidence-based medicine');
        $response->assertSee('teknologi terapi modern');
    }

    /**
     * Test that tentang page displays core values section
     */
    public function test_tentang_page_displays_core_values()
    {
        $response = $this->get('/tentang');

        $response->assertStatus(200);
        
        // Test five core values
        $response->assertSee('Profesional & Standar Medis');
        $response->assertSee('Berorientasi pada Pasien');
        $response->assertSee('Pendekatan Holistik');
        $response->assertSee('Bukti Ilmiah & Teknologi Modern');
        $response->assertSee('Komitmen pada Hasil Nyata');
    }

    /**
     * Test that tentang page displays physiotherapy team section
     */
    public function test_tentang_page_displays_physiotherapy_team()
    {
        $response = $this->get('/tentang');

        $response->assertStatus(200);
        
        // Test team section content
        $response->assertSee('Tim Fisioterapis Profesional');
        $response->assertSee('fisioterapis');
        $response->assertSee('sertifikat');
    }

    /**
     * Test that tentang page displays facilities section
     */
    public function test_tentang_page_displays_facilities()
    {
        $response = $this->get('/tentang');

        $response->assertStatus(200);
        
        // Test facility categories
        $response->assertSee('Ruang Terapi Nyaman & Privat');
        $response->assertSee('Peralatan Terapi Modern');
        $response->assertSee('Area Gym & Latihan');
        $response->assertSee('Sistem Monitoring & Evaluasi');
        
        // Test specific equipment
        $response->assertSee('TENS');
        $response->assertSee('Ultrasound');
        $response->assertSee('Infrared');
        $response->assertSee('Electrical Stimulation');
    }

    /**
     * Test that tentang page displays FAQ section
     */
    public function test_tentang_page_displays_physiotherapy_faq()
    {
        $response = $this->get('/tentang');

        $response->assertStatus(200);
        
        // Test FAQ content
        $response->assertSee('Frequently Asked Questions');
        $response->assertSee('fisioterapi');
        $response->assertSee('terapi');
    }

    /**
     * Test that layanan page displays FisioterapiKami services
     */
    public function test_layanan_page_displays_fisioterapi_services()
    {
        $response = $this->get('/layanan');

        $response->assertStatus(200);
        
        // Test header content
        $response->assertSee('Layanan FisioterapiKami');
        $response->assertSee('Pusat rehabilitasi medis profesional');
        
        // Test hero section
        $response->assertSee('FisioterapiKami');
        $response->assertSee('Rehabilitasi medis profesional & terpercaya');
        $response->assertSee('Tenaga Berlisensi');
        $response->assertSee('Pendekatan Holistik');
        $response->assertSee('Hasil Nyata');
    }

    /**
     * Test that layanan page displays six main service categories
     */
    public function test_layanan_page_displays_service_categories()
    {
        $response = $this->get('/layanan');

        $response->assertStatus(200);
        
        // Test six main service categories
        $response->assertSee('Knee & Spine Care');
        $response->assertSee('Sport Injury Management');
        $response->assertSee('Posture Correction');
        $response->assertSee('TNI & POLRI Anthropometry');
        $response->assertSee('Bobath for Stroke & Neurology');
        $response->assertSee('General Physiotherapy');
    }

    /**
     * Test that layanan page displays specific conditions and treatments
     */
    public function test_layanan_page_displays_specific_conditions()
    {
        $response = $this->get('/layanan');

        $response->assertStatus(200);
        
        // Test specific conditions mentioned in services
        $response->assertSee('knee pain');
        $response->assertSee('back pain');
        $response->assertSee('scoliosis');
        $response->assertSee('ACL');
        $response->assertSee('stroke');
        $response->assertSee('Parkinson');
    }

    /**
     * Test that layanan page displays therapy process workflow
     */
    public function test_layanan_page_displays_therapy_process()
    {
        $response = $this->get('/layanan');

        $response->assertStatus(200);
        
        // Test four-step therapy process
        $response->assertSee('Assessment');
        $response->assertSee('Diagnosis');
        $response->assertSee('Therapy Program');
        $response->assertSee('Evaluation');
        $response->assertSee('Follow-up');
    }

    /**
     * Test that layanan page displays service packages
     */
    public function test_layanan_page_displays_service_packages()
    {
        $response = $this->get('/layanan');

        $response->assertStatus(200);
        
        // Test service packages
        $response->assertSee('Basic');
        $response->assertSee('Premium');
        $response->assertSee('VIP');
    }
}