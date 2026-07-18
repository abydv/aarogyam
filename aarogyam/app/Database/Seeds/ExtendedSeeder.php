<?php
namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class ExtendedSeeder extends Seeder
{
    public function run()
    {
        $now = date('Y-m-d H:i:s');

        // Settings (CMS)
        $settings = [
            // Hero / Homepage
            ['hero.shloka','सर्वे भवन्तु सुखिनः सर्वे सन्तु निरामयाः। सर्वे भद्राणि पश्यन्तु मा कश्चिद् दुःखभाग् भवेत्॥','textarea','Sanskrit Shloka (Devanagari)','homepage'],
            ['hero.shloka_meaning','May all be happy, may all be healthy, may all see auspiciousness, may none suffer.','textarea','Shloka English Meaning','homepage'],
            ['hero.title_en','Ancient Wisdom · Modern Healing','text','Hero Title (EN)','homepage'],
            ['hero.title_hi','प्राचीन ज्ञान · आधुनिक उपचार','text','Hero Title (HI)','homepage'],
            ['hero.subtitle_en','Kesav Aarogyam Naturopathy & Panchkarma Center — where classical Ayurveda meets compassionate care.','textarea','Hero Subtitle (EN)','homepage'],
            ['hero.subtitle_hi','केसव आरोग्यम — जहाँ शास्त्रीय आयुर्वेद और आत्मीय सेवा मिलती है।','textarea','Hero Subtitle (HI)','homepage'],
            // About
            ['about.title_en','About Kesav Aarogyam','text','About Title (EN)','homepage'],
            ['about.title_hi','केसव आरोग्यम के बारे में','text','About Title (HI)','homepage'],
            ['about.body_en','For over two decades, Kesav Aarogyam has been a sanctuary of authentic Ayurveda — practising the classical Panchkarma protocols preserved by generations of Vaidyas of the Himalayan school.','textarea','About Body (EN)','homepage'],
            ['about.body_hi','दो दशकों से केसव आरोग्यम प्रामाणिक आयुर्वेद और शास्त्रीय पंचकर्म का केंद्र रहा है।','textarea','About Body (HI)','homepage'],

            // Site
            ['site.name','Kesav Aarogyam','text','Site Name','site'],
            ['site.tagline','Naturopathy & Panchkarma Center','text','Tagline','site'],
            ['site.logo','','text','Logo path (leave blank for OM icon)','site'],
            ['site.currency','INR','text','Currency code','site'],
            ['site.currency_symbol','₹','text','Currency symbol','site'],

            // Contact
            ['contact.phone','+91-9876543210','text','Phone','contact'],
            ['contact.whatsapp','+91-9876543210','text','WhatsApp','contact'],
            ['contact.email','info@aarogyamnaturopathy.in','text','Email','contact'],
            ['contact.address','Kesav Aarogyam Naturopathy & Panchkarma Center, Haridwar, Uttarakhand, India','textarea','Address','contact'],
            ['contact.map_embed','https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d13780.16!2d78.16!3d29.94!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1','textarea','Google Maps embed URL','contact'],

            // Social
            ['social.facebook','https://facebook.com/aarogyamnaturopathy','text','Facebook Page URL','social'],
            ['social.instagram','aarogyamnaturopathy','text','Instagram Username (no @)','social'],
            ['social.instagram_url','https://instagram.com/aarogyamnaturopathy','text','Instagram Profile URL','social'],
            ['social.youtube','','text','YouTube Channel URL','social'],
            ['social.twitter','','text','Twitter / X handle URL','social'],
            ['social.lightwidget_id','','text','LightWidget ID for Instagram feed (from lightwidget.com)','social'],
            ['social.facebook_page_id','','text','Facebook Page ID (for feed embed)','social'],

            // SEO
            ['seo.title','Kesav Aarogyam — Naturopathy & Panchkarma Center | Haridwar','text','Default SEO Title','seo'],
            ['seo.description','Authentic Ayurveda and Panchkarma treatments at Kesav Aarogyam, Haridwar. Shirodhara, Nasyam, Basti, Raktamokshana, Mud Bath, Sauna, Yoga & wellness therapies by BAMS Vaidyas.','textarea','Meta Description','seo'],
            ['seo.keywords','naturopathy, panchkarma, ayurveda, shirodhara, nasyam, basti, ayurvedic treatment, wellness center, panchkarma haridwar, ayurveda center india, best naturopathy center, ayurvedic doctor, kayachikitsa','textarea','Meta Keywords','seo'],
            ['seo.og_image','','text','OpenGraph default image (path or URL)','seo'],
            ['seo.google_verification','','text','Google Search Console verification code','seo'],
            ['seo.bing_verification','','text','Bing verification code','seo'],
            ['seo.google_analytics','','text','Google Analytics G-XXXX ID','seo'],
            ['seo.google_tag_manager','','text','Google Tag Manager GTM-XXX ID','seo'],
            ['seo.schema_business_type','MedicalOrganization','text','Schema.org business type (LocalBusiness / MedicalOrganization / HealthAndBeautyBusiness)','seo'],

            // Appointment / Booking config
            ['booking.enabled','1','text','Enable online booking (1/0)','booking'],
            ['booking.advance_days','60','text','Max days in advance a patient can book','booking'],
            ['booking.min_notice_hours','2','text','Minimum notice in hours before appointment','booking'],
            ['booking.require_payment','1','text','Require payment to confirm (1/0). 0 = pay on arrival','booking'],
            ['booking.consultation_fee','500','text','Base consultation fee (₹) if no service selected','booking'],
            ['booking.tax_percent','0','text','GST / Tax percentage','booking'],
            ['booking.terms_en','Cancellations 24 hours before appointment receive 100% refund. No cash-on-delivery — online payment only.','textarea','Booking terms (EN)','booking'],
            ['booking.terms_hi','अपॉइंटमेंट से 24 घंटे पूर्व रद्द करने पर 100% रिफंड। केवल ऑनलाइन भुगतान।','textarea','Booking terms (HI)','booking'],

            // Footer
            ['footer.tagline_en','Health · Balance · Harmony','text','Footer tagline (EN)','footer'],
            ['footer.tagline_hi','स्वास्थ्य · संतुलन · सामंजस्य','text','Footer tagline (HI)','footer'],
            ['footer.copyright','Kesav Aarogyam Naturopathy. All rights reserved.','text','Copyright line','footer'],
        ];
        foreach ($settings as $s) {
            $this->db->table('settings')->insert([
                'key'=>$s[0],'value'=>$s[1],'type'=>$s[2],'label'=>$s[3],'section'=>$s[4],
                'created_at'=>$now,'updated_at'=>$now,
            ]);
        }

        // Default banners (using inline SVG data URIs for parchment feel)
        $banners = [
            ['Discover Panchkarma','पंचकर्म का रहस्य जानिए',
             'Classical Ayurvedic detox therapies for lasting wellness',
             'शास्त्रीय आयुर्वेदिक शोधन चिकित्सा दीर्घकालिक स्वास्थ्य के लिए',
             'assets/img/banners/banner-panchkarma.svg','Book Consultation','परामर्श बुक करें','/book-appointment',1],
            ['Shirodhara — Stream of Tranquility','शिरोधारा — शांति की धारा',
             'Melt away stress with the timeless oil-pouring therapy',
             'सदातन तेल-धारा से तनाव को दूर करें',
             'assets/img/banners/banner-shirodhara.svg','Explore Therapy','चिकित्सा देखें','/services/shirodhara',2],
            ['Meet Our Vaidyas','हमारे वैद्यों से मिलिए',
             'Two decades of authentic Ayurvedic practice under one roof',
             'दो दशकों का प्रामाणिक आयुर्वेदिक अनुभव',
             'assets/img/banners/banner-doctors.svg','View Doctors','डॉक्टर देखें','/doctors',3],
        ];
        foreach ($banners as $b) {
            $this->db->table('banners')->insert([
                'title_en'=>$b[0],'title_hi'=>$b[1],'subtitle_en'=>$b[2],'subtitle_hi'=>$b[3],
                'image'=>$b[4],'cta_text_en'=>$b[5],'cta_text_hi'=>$b[6],'cta_link'=>$b[7],
                'sort_order'=>$b[8],'is_active'=>1,'created_at'=>$now,'updated_at'=>$now,
            ]);
        }

        // Working hours: Mon-Sat 09:00-18:00, Sun 09:00-13:00
        for ($d = 0; $d <= 6; $d++) {
            $this->db->table('working_hours')->insert([
                'day_of_week' => $d,
                'start_time'  => '09:00',
                'end_time'    => $d === 0 ? '13:00' : '18:00',
                'slot_minutes'=> 60,
                'max_per_slot'=> 2,
                'is_closed'   => 0,
            ]);
        }

        // Sample coupons
        $coupons = [
            ['WELCOME10','New Patient Welcome','percent',10,0,500,null,null,null,null],
            ['FEST500','Festive Season ₹500 Off','flat',500,2000,500,null,'2026-12-31',100,null],
            ['SHIRO20','Shirodhara Special 20% off','percent',20,0,300,null,null,50,1],
        ];
        foreach ($coupons as $c) {
            $this->db->table('coupons')->insert([
                'code'=>$c[0],'title'=>$c[1],'type'=>$c[2],'value'=>$c[3],'min_amount'=>$c[4],'max_discount'=>$c[5],
                'valid_from'=>$c[6],'valid_to'=>$c[7],'max_uses'=>$c[8],'service_id'=>$c[9],
                'uses_count'=>0,'is_active'=>1,'created_at'=>$now,'updated_at'=>$now,
            ]);
        }
    }
}
