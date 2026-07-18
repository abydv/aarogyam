<?php
namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class AdminFilter implements FilterInterface
{
    /**
     * Usage:  ['filter' => 'admin']               → admin only
     *         ['filter' => 'admin:editor,admin']  → editor OR admin
     *         ['filter' => 'admin:receptionist,admin'] → receptionist OR admin
     */
    public function before(RequestInterface $request, $arguments = null)
    {
        $session = session();
        if (! $session->get('user_id')) {
            $session->setFlashdata('error', 'Please sign in.');
            $session->set('redirect_url', current_url());
            return redirect()->to('/auth/login');
        }
        $role = (string) $session->get('role');
        $allowed = is_array($arguments) && !empty($arguments) ? $arguments : ['admin'];
        if (! in_array($role, $allowed, true)) {
            $session->setFlashdata('error', 'You do not have permission to access that page.');
            return redirect()->to('/dashboard');
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null) {}
}
