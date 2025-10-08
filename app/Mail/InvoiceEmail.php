<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\View;
use App\Model\Order;
use App\Model\BusinessSetting;
use App\CPU\Helpers;

class InvoiceEmail extends Mailable
{
    use Queueable, SerializesModels;

    protected $order;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($order)
    {
        $this->order = $order;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        $order = $this->order;
        
        // Get company information
        $company_phone = BusinessSetting::where('type', 'company_phone')->first()->value ?? '';
        $company_email = BusinessSetting::where('type', 'company_email')->first()->value ?? '';
        $company_name = BusinessSetting::where('type', 'company_name')->first()->value ?? 'Your Company';
        $company_web_logo = BusinessSetting::where('type', 'company_web_logo')->first()->value ?? '';
        
        // Get seller information
        $seller = null;
        if ($order->details && $order->details->count() > 0) {
            $seller = \App\Model\Seller::find($order->details->first()->seller_id);
        }

        try {
            // Generate PDF content using the same template as All Orders page
            $pdfView = View::make('admin-views.order.invoice', compact('order', 'seller', 'company_phone', 'company_name', 'company_email', 'company_web_logo'));
            $pdfContent = Helpers::gen_mpdf_content($pdfView);

            return $this->subject(translate('invoice_for_order') . ' #' . $order->id)
                        ->view('email-templates.invoice-email', [
                            'order' => $order,
                            'company_name' => $company_name,
                            'company_phone' => $company_phone,
                            'company_email' => $company_email
                        ])
                        ->attachData($pdfContent, 'invoice_' . $order->id . '.pdf', [
                            'mime' => 'application/pdf',
                        ]);
        } catch (\Exception $e) {
            // If PDF generation fails, send email without attachment
            return $this->subject(translate('invoice_for_order') . ' #' . $order->id)
                        ->view('email-templates.invoice-email', [
                            'order' => $order,
                            'company_name' => $company_name,
                            'company_phone' => $company_phone,
                            'company_email' => $company_email
                        ]);
        }
    }
}
