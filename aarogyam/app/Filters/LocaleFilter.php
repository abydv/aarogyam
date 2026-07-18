<?php
namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Config\Services;

class LocaleFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $session = session();
        $locale  = $session->get('locale') ?? 'en';
        if (! in_array($locale, ['en', 'hi'], true)) $locale = 'en';
        Services::request()->setLocale($locale);
        Services::language()->setLocale($locale);
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null) {}
}
