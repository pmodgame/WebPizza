<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ContactMessage;
use Illuminate\Support\Facades\Mail;

class AdminContactController extends Controller
{
    public function getList() {
        $contacts = ContactMessage::orderBy('id', 'desc')->get();
        return view('admin.contact.list', compact('contacts'));
    }

    public function getDelete($id) {
        ContactMessage::find($id)->delete();
        return redirect()->route('admin.getContactList')->with('thongbao', 'Xóa thành công');
    }

    public function getReply($id) {
        $contact = ContactMessage::find($id);
        return view('admin.contact.reply', compact('contact'));
    }

    public function postReply(Request $request, $id) {
        $contact = ContactMessage::find($id);
        $replyContent = $request->content;

        // Gửi email phản hồi
        try {
            $data = [
                'name' => $contact->name,
                'reply_message' => $replyContent,
                'original_message' => $contact->message
            ];

            Mail::send('emails.contact_reply', $data, function($message) use ($contact) {
                $message->to($contact->email, $contact->name)->subject('Phản hồi từ Pizza PMOD');
            });

            // Cập nhật trạng thái
            $contact->status = 'Đã liên hệ';
            $contact->save();

            return redirect()->route('admin.getContactList')->with('thongbao', 'Đã gửi phản hồi thành công');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Lỗi gửi mail: ' . $e->getMessage());
        }
    }

    public function getStatus($id) {
        $contact = ContactMessage::find($id);
        if ($contact->status == 'Đã liên hệ') {
            $contact->status = 'Chưa liên hệ';
        } else {
            $contact->status = 'Đã liên hệ';
        }
        $contact->save();
        return redirect()->back()->with('thongbao', 'Cập nhật trạng thái thành công');
    }
}
