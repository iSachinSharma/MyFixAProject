<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{translate('invoice_for_order')}} #{{$order->id}}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
        }
        .header {
            text-align: center;
            border-bottom: 2px solid #007bff;
            padding-bottom: 20px;
            margin-bottom: 30px;
        }
        .company-name {
            font-size: 24px;
            font-weight: bold;
            color: #007bff;
            margin-bottom: 10px;
        }
        .order-info {
            background-color: #f8f9fa;
            padding: 20px;
            border-radius: 5px;
            margin-bottom: 20px;
        }
        .order-details {
            margin-bottom: 20px;
        }
        .order-details h3 {
            color: #007bff;
            margin-bottom: 15px;
        }
        .detail-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 8px;
            padding: 5px 0;
            border-bottom: 1px solid #eee;
        }
        .detail-label {
            font-weight: bold;
            color: #555;
        }
        .detail-value {
            color: #333;
        }
        .footer {
            text-align: center;
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #ddd;
            color: #666;
            font-size: 14px;
        }
        .attachment-note {
            background-color: #fff3cd;
            padding: 10px;
            border-radius: 5px;
            border: 1px solid #ffeaa7;
            margin-top: 20px;
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="company-name">{{$company_name}}</div>
        <p>{{translate('invoice_for_order')}} #{{$order->id}}</p>
    </div>

    <div class="order-info">
        <div class="order-details">
            <h3>{{translate('order_information')}}</h3>
            <div class="detail-row">
                <span class="detail-label">{{translate('order_id')}}:</span>
                <span class="detail-value">#{{$order->id}}</span>
            </div>
            <div class="detail-row">
                <span class="detail-label">{{translate('order_date')}}:</span>
                <span class="detail-value">{{date('d/M/Y h:i A', strtotime($order->created_at))}}</span>
            </div>
            <div class="detail-row">
                <span class="detail-label">{{translate('payment_method')}}:</span>
                <span class="detail-value">{{ucfirst($order->payment_method)}}</span>
            </div>
            <div class="detail-row">
                <span class="detail-label">{{translate('order_status')}}:</span>
                <span class="detail-value">{{ucfirst($order->order_status)}}</span>
            </div>
            <div class="detail-row">
                <span class="detail-label">{{translate('total_amount')}}:</span>
                <span class="detail-value">{{App\CPU\Helpers::currency_converter($order->order_amount)}}</span>
            </div>
        </div>
    </div>

    <div class="attachment-note">
        <strong>{{translate('invoice_attached')}}</strong><br>
        {{translate('please_find_attached_invoice_pdf')}}
    </div>

    <div class="footer">
        <p>{{translate('thank_you_for_your_business')}}</p>
        <p>{{$company_name}} | {{$company_phone}} | {{$company_email}}</p>
    </div>
</body>
</html>
