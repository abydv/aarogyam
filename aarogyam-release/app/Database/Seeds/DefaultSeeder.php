<?php
namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class DefaultSeeder extends Seeder
{
    public function run()
    {
        $now = date('Y-m-d H:i:s');

        // Admin
        $this->db->table('users')->insert([
            'name' => 'Administrator',
            'email' => 'admin@aarogyamnaturopathy.in',
            'phone' => '+91-9876543210',
            'password' => password_hash('admin@123', PASSWORD_DEFAULT),
            'role' => 'admin',
            'created_at' => $now, 'updated_at' => $now,
        ]);

        // Sample patient
        $this->db->table('users')->insert([
            'name' => 'Rahul Sharma',
            'email' => 'patient@test.com',
            'phone' => '+91-9000000001',
            'password' => password_hash('patient@123', PASSWORD_DEFAULT),
            'role' => 'patient',
            'gender' => 'Male', 'dob' => '1990-05-10',
            'address' => 'Delhi, India',
            'created_at' => $now, 'updated_at' => $now,
        ]);

        // Doctors
        $doctors = [
            [
                'slug' => 'dr-keshav-sharma', 'name' => 'Dr. Keshav Sharma',
                'title' => 'BAMS, MD (Ayurveda)', 'specialty' => 'Panchkarma & Detoxification',
                'qualification' => 'BAMS, MD (Ayurveda), Gujarat Ayurved University',
                'experience' => 22,
                'bio_en' => 'Dr. Keshav Sharma is the founder and chief physician at Kesav Aarogyam. With over two decades of experience in classical Panchkarma and Ayurvedic therapies, he blends ancient wisdom with a compassionate modern approach to healing.',
                'bio_hi' => 'डॉ. केशव शर्मा केसव आरोग्यम के संस्थापक और मुख्य चिकित्सक हैं। पंचकर्म और आयुर्वेद में दो दशकों से अधिक अनुभव के साथ, वे प्राचीन ज्ञान को आधुनिक चिकित्सा दृष्टिकोण से जोड़ते हैं।',
                'photo' => 'assets/img/doctor1.jpg',
            ],
            [
                'slug' => 'dr-ananya-verma', 'name' => 'Dr. Ananya Verma',
                'title' => 'BAMS, MD (Kayachikitsa)', 'specialty' => 'Chronic Diseases & Yoga Therapy',
                'qualification' => 'BAMS, MD, Diploma in Naturopathy',
                'experience' => 12,
                'bio_en' => 'Dr. Ananya is our resident Kayachikitsa specialist, focusing on lifestyle disorders, women\'s health, and yoga-based rehabilitation.',
                'bio_hi' => 'डॉ. अनन्या हमारी कायाचिकित्सा विशेषज्ञ हैं जो जीवनशैली विकारों, महिला स्वास्थ्य और योग आधारित पुनर्वास पर काम करती हैं।',
                'photo' => 'assets/img/doctor2.jpg',
            ],
        ];
        foreach ($doctors as $d) { $d['created_at']=$now; $d['updated_at']=$now; $this->db->table('doctors')->insert($d); }

        // Services
        $services = [
            ['shirodhara','Shirodhara','शिरोधारा','A steady stream of medicated oil poured on the forehead to relieve stress, insomnia, and mental fatigue.','माथे पर औषधीय तेल की सतत धारा तनाव, अनिद्रा और मानसिक थकान को दूर करती है।','panchkarma','shirodhara_orig-1.jpg.webp',1500,60],
            ['raktamokshana','Raktamokshana (Leech Therapy)','रक्तमोक्षण','Removal of toxic blood used to treat skin diseases, arthritis, and hypertension.','त्वचा रोग, गठिया, उच्च रक्तचाप के लिए विषाक्त रक्त निकालने की प्रक्रिया।','panchkarma','Leech-Therapy.jpg.webp',1800,45],
            ['nasyam','Nasyam','नस्याम','Medicated oils administered through the nose to treat sinusitis, migraines, and allergies.','नाक के माध्यम से औषधीय तेल — साइनसाइटिस, माइग्रेन और एलर्जी में राहत।','panchkarma','nays.jpg.webp',900,30],
            ['potli','Potli Massage','पोटली मसाज','Warm herbal bundles used to relieve pain, stiffness, and muscle tension.','दर्द, जकड़न और मांसपेशियों की तनाव को दूर करने वाली गर्म जड़ी-बूटी पोटली।','panchkarma','potli-1.jpg.webp',1200,45],
            ['akshitarpan','Akshitarpan (Netra Basti)','अक्षि तर्पण','Medicated ghee held around the eyes to nourish vision and prevent degeneration.','आंखों के चारों ओर औषधीय घी — दृष्टि सुधार और नेत्र स्वास्थ्य।','panchkarma','akshi-tarpan-img.jpg.webp',1400,40],
            ['janu-basti','Janu Basti','जानु बस्ती','Medicated oil pooled over the knee joint for arthritis and joint pain.','घुटने के जोड़ों पर औषधीय तेल — गठिया और जोड़ों के दर्द के लिए।','panchkarma','Janu-Basti.jpg.webp',1300,40],
            ['mud-bath','Mud Bath','मड बाथ','Medicinal mud application to detoxify skin and cool the body.','औषधीय मिट्टी का लेप — त्वचा शुद्धिकरण और शीतलता।','naturopathy','mud1.png.webp',800,45],
            ['jacuzzi','Jacuzzi Therapy','जकूज़ी','Warm jetted water for muscle relaxation and improved circulation.','गर्म जल जेट — मांसपेशियों को आराम और रक्त संचार में सुधार।','naturopathy','jacuzzi.jpg.webp',1000,30],
            ['sauna-bath','Sauna Bath','सौना बाथ','Steam based detoxification improving circulation and immunity.','भाप द्वारा शरीर का शुद्धिकरण — प्रतिरोधक क्षमता बढ़ाए।','naturopathy','sauna.jpg.webp',700,30],
            ['color-thermoliam','Colour Thermoliam','क्लर थर्मोलियम','Modern chromotherapy technique using heat and cold on body regions.','शरीर पर गर्मी-ठंडक की आधुनिक क्रोमोथेरेपी तकनीक।','naturopathy','color.jpg.webp',1100,45],
            ['face-pack','Ayurvedic Face Pack','आयुर्वेदिक फेस पैक','Herbal face pack nourishing skin and reducing blemishes.','जड़ी-बूटी युक्त फेस पैक — त्वचा को पोषण और चमक।','naturopathy','mud-pack-gncc.png.webp',600,30],
            ['whirlpool-bath','Whirlpool Bath','व्हर्लपूल बाथ','Circulating warm water bath for total body relaxation.','शरीर विश्राम के लिए घूमते गर्म जल का स्नान।','naturopathy','circulatjet-02.jpg',900,30],
        ];
        foreach ($services as $s) {
            $this->db->table('services')->insert([
                'slug' => $s[0], 'title_en' => $s[1], 'title_hi' => $s[2],
                'short_en' => $s[3], 'short_hi' => $s[4],
                'body_en' => $s[3], 'body_hi' => $s[4],
                'category' => $s[5], 'image' => 'assets/img/services/'.$s[6],
                'price' => $s[7], 'duration_min' => $s[8],
                'created_at' => $now, 'updated_at' => $now,
            ]);
        }

        // Testimonials
        $t = [
            ['Meera Patel','Ahmedabad','After 3 weeks of Panchkarma at Aarogyam, my chronic migraines are gone. Dr. Keshav and his team treat you like family.','आरोग्यम में 3 सप्ताह के पंचकर्म के बाद मेरे पुराने माइग्रेन ठीक हो गए। पूरी टीम परिवार जैसा व्यवहार करती है।'],
            ['Anil Rathore','Jaipur','The Shirodhara sessions completely reset my sleep cycle. I feel 10 years younger.','शिरोधारा सत्रों ने मेरी नींद पूरी तरह ठीक कर दी। मैं दस साल छोटा महसूस करता हूँ।'],
            ['Sunita Iyer','Chennai','Genuine Ayurveda, honest doctors, warm hospitality. Highly recommended for chronic ailments.','सच्ची आयुर्वेद पद्धति, ईमानदार डॉक्टर और गर्मजोशी भरा आतिथ्य।'],
        ];
        foreach ($t as $row) {
            $this->db->table('testimonials')->insert([
                'name'=>$row[0],'city'=>$row[1],'message_en'=>$row[2],'message_hi'=>$row[3],
                'rating'=>5,'created_at'=>$now,'updated_at'=>$now,
            ]);
        }

        // Blogs
        $blogs = [
            ['understanding-panchkarma','Understanding Panchkarma: The Five Sacred Actions','पंचकर्म को समझें: पाँच पावन क्रियाएँ',
             'A gentle introduction to the five classical purificatory therapies of Ayurveda.',
             'आयुर्वेद की पाँच शास्त्रीय शोधन चिकित्साओं का सरल परिचय।',
             '<p>Panchkarma is a Sanskrit term meaning "five actions". It comprises Vamana, Virechana, Basti, Nasya, and Raktamokshana — five carefully sequenced therapies that eliminate deep-seated toxins (Ama) from the body and restore the balance of doshas (Vata, Pitta, Kapha).</p><p>Unlike symptomatic treatment, Panchkarma addresses the root cause of chronic disorders. It is preceded by preparatory procedures like Snehana (oleation) and Swedana (fomentation) that mobilise toxins toward the gut for elimination.</p><p>At Kesav Aarogyam, every Panchkarma programme is personalised after a detailed Prakriti (constitutional) assessment by our Vaidyas.</p>',
             '<p>पंचकर्म का अर्थ है "पाँच क्रियाएँ" — वमन, विरेचन, बस्ती, नस्य और रक्तमोक्षण। ये पाँच शास्त्रीय शोधन चिकित्साएँ शरीर से गहरे विषाक्त पदार्थों (आम) को निकालती हैं और वात-पित्त-कफ का संतुलन पुनः स्थापित करती हैं।</p>',
             'Dr. Keshav Sharma'
            ],
            ['ayurvedic-daily-routine','Dinacharya: The Ayurvedic Daily Routine for Modern Life','दिनचर्या: आधुनिक जीवन के लिए आयुर्वेदिक दिनचर्या',
             'Simple morning-to-night practices that align your body with nature\'s rhythms.',
             'सुबह से रात तक की सरल आदतें जो आपको प्रकृति के साथ जोड़ती हैं।',
             '<p>Waking before sunrise, tongue scraping, oil pulling, self-abhyanga, and a warm herbal drink — Dinacharya is the timeless daily routine that keeps agni (digestive fire) strong and mind clear.</p><p>Try adopting three habits this week: (1) sleep by 10:30 pm, (2) drink warm water with lemon on waking, (3) eat your largest meal at midday.</p>',
             '<p>सूर्योदय से पूर्व उठना, जिह्वा निर्लेखन, गंडूष, अभ्यंग और गर्म हर्बल पेय — दिनचर्या वह प्राचीन क्रम है जो अग्नि प्रबल और मन निर्मल रखता है।</p>',
             'Dr. Ananya Verma'
            ],
            ['seasonal-detox','Ritucharya: Why Seasonal Detox Matters','ऋतुचर्या: मौसमी शुद्धिकरण क्यों आवश्यक',
             'Aligning cleansing therapies with the seasons for optimal health.',
             'ऋतुओं के अनुसार शुद्धिकरण चिकित्सा से इष्टतम स्वास्थ्य।',
             '<p>Ayurveda recommends specific Panchkarma programmes at the junction of seasons (Ritu-sandhi). Spring is ideal for Vamana (Kapha detox); autumn suits Virechana (Pitta detox); early winter is best for Basti (Vata balancing).</p>',
             '<p>आयुर्वेद में ऋतु संधियों पर विशिष्ट पंचकर्म कार्यक्रमों की सलाह दी गई है।</p>',
             'Dr. Keshav Sharma'
            ],
        ];
        foreach ($blogs as $b) {
            $this->db->table('blogs')->insert([
                'slug'=>$b[0],'title_en'=>$b[1],'title_hi'=>$b[2],
                'excerpt_en'=>$b[3],'excerpt_hi'=>$b[4],
                'body_en'=>$b[5],'body_hi'=>$b[6],
                'author'=>$b[7],'image'=>'assets/img/blog/'.$b[0].'.jpg',
                'tags'=>'ayurveda,wellness','published'=>1,
                'created_at'=>$now,'updated_at'=>$now,
            ]);
        }
    }
}
