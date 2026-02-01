<?php

namespace App\Http\Controllers\Admin\Website;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use Illuminate\Http\Request;

class ContactMessageController extends Controller
{
     public function contactIndex()
    {
        $contactMessages = ContactMessage::all();
        return view('admin.website.contact-message.index', [
            'contactMessages' => $contactMessages,
        ]);
    }
}
