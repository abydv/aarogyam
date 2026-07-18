<?php
namespace App\Controllers;

use App\Models\BlogModel;
use App\Models\ServiceModel;
use App\Models\DoctorModel;

class Seo extends BaseController
{
    public function robots()
    {
        $txt = "User-agent: *\nAllow: /\nDisallow: /admin\nDisallow: /dashboard\nDisallow: /auth\n\nSitemap: ".base_url('sitemap.xml')."\n";
        return $this->response->setContentType('text/plain')->setBody($txt);
    }

    public function sitemap()
    {
        $urls = [
            ['loc'=>base_url('/'), 'priority'=>'1.0', 'changefreq'=>'daily'],
            ['loc'=>base_url('about'), 'priority'=>'0.8', 'changefreq'=>'monthly'],
            ['loc'=>base_url('services'), 'priority'=>'0.9', 'changefreq'=>'weekly'],
            ['loc'=>base_url('doctors'), 'priority'=>'0.8', 'changefreq'=>'monthly'],
            ['loc'=>base_url('blog'), 'priority'=>'0.8', 'changefreq'=>'weekly'],
            ['loc'=>base_url('gallery'), 'priority'=>'0.6', 'changefreq'=>'monthly'],
            ['loc'=>base_url('testimonials'), 'priority'=>'0.6', 'changefreq'=>'monthly'],
            ['loc'=>base_url('contact'), 'priority'=>'0.7', 'changefreq'=>'monthly'],
            ['loc'=>base_url('book-appointment'), 'priority'=>'0.9', 'changefreq'=>'weekly'],
        ];
        foreach ((new ServiceModel())->where('is_active',1)->findAll() as $s)
            $urls[] = ['loc'=>base_url('services/'.$s['slug']), 'lastmod'=>$s['updated_at'], 'priority'=>'0.8', 'changefreq'=>'monthly'];
        foreach ((new DoctorModel())->where('is_active',1)->findAll() as $d)
            $urls[] = ['loc'=>base_url('doctors/'.$d['slug']), 'lastmod'=>$d['updated_at'], 'priority'=>'0.7', 'changefreq'=>'monthly'];
        foreach ((new BlogModel())->where('published',1)->findAll() as $b)
            $urls[] = ['loc'=>base_url('blog/'.$b['slug']), 'lastmod'=>$b['updated_at'], 'priority'=>'0.7', 'changefreq'=>'weekly'];

        $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
        foreach ($urls as $u) {
            $xml .= "  <url>\n    <loc>".htmlspecialchars($u['loc'])."</loc>\n";
            if (!empty($u['lastmod'])) $xml .= "    <lastmod>".date('c', strtotime($u['lastmod']))."</lastmod>\n";
            $xml .= "    <changefreq>{$u['changefreq']}</changefreq>\n    <priority>{$u['priority']}</priority>\n  </url>\n";
        }
        $xml .= '</urlset>';
        return $this->response->setContentType('application/xml')->setBody($xml);
    }
}
