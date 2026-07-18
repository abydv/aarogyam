<?php
namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\ContactModel;

class Contacts extends BaseController
{
    public function index()
    {
        $m = new ContactModel();
        $items = $m->orderBy('id','DESC')->findAll();
        // mark unread as read on view
        $m->where('is_read',0)->set(['is_read'=>1])->update();
        return view('admin/contacts/index', ['title'=>'Contact Messages','items'=>$items]);
    }
}
