<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Bill;

class AdminBillController extends Controller
{
    public function getBillList(Request $request)
    {
        $query = Bill::with(['customer', 'bill_detail.product'])->orderBy('id', 'DESC');
        if ($request->has('status') && $request->status != 'all') {
            $status = $request->status;
            if ($status == 'new') {
                $query->whereIn('status', ['Mới', 'new']);
            } else {
                $query->where('status', $status);
            }
        }
        $bills = $query->get();
        return view('admin.bill.bill-list', compact('bills'));
    }

    public function getBillEdit($id)
    {
        $bill = Bill::find($id);
        return view('admin.bill.bill-edit', compact('bill'));
    }

    public function postBillEdit(Request $req, $id)
    {
        $bill = Bill::find($id);
        $bill->status = $req->status;
        $bill->admin_note = $req->admin_note;
        $bill->save();

        // Load relations để gửi mail
        $bill->load(['customer', 'bill_detail.product']);

        // Gửi Email thông báo cập nhật trạng thái
        try {
            $subject = "Cập nhật trạng thái đơn hàng #" . $bill->id . " - Pizza PMOD";
            $message = "Trạng thái đơn hàng của bạn đã được cập nhật thành: " . $bill->status;
            if ($bill->admin_note) {
                $message .= "\n\nGhi chú từ cửa hàng: " . $bill->admin_note;
            }
            \Illuminate\Support\Facades\Mail::to($bill->customer->email)->send(new \App\Mail\OrderMail($bill, $subject, $message));
        } catch (\Exception $e) {
            \Log::error("Lỗi gửi mail cập nhật trạng thái: " . $e->getMessage());
        }

        return redirect()->route('admin.getBillList')->with('success', 'Cập nhật trạng thái thành công và đã gửi email thông báo');
    }

    public function getBillDelete($id)
    {
        $bill = Bill::find($id);
        $bill->delete();
        return redirect()->back()->with('success', 'Xóa đơn hàng thành công');
    }
}
