<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>New Order Notification</title>
    <style>
        body { font-family: Arial, sans-serif; color: #333; }
        .container { padding: 20px; border: 1px solid #ddd; max-width: 600px; margin: auto; }
        .header { background-color: #f4f4f4; padding: 10px; text-align: center; font-size: 24px; font-weight: bold; }
        .details-table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        .details-table td { padding: 10px; border: 1px solid #eee; }
        .details-table td:first-child { font-weight: bold; width: 150px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            New Order Received!
        </div>
        <p>A new transaction has been recorded on the system. Please see the details below:</p>

        <table class="details-table">
            <tr>
                <td>Client Name:</td>
                <td>{{ $transaction['fullname'] ?? 'N/A' }}</td>
            </tr>
            <tr>
                <td>Contact Phone:</td>
                <td>{{ $transaction['phone'] ?? 'N/A' }}</td>
            </tr>
            <tr>
                <td>Item Type:</td>
                <td>{{ ucfirst($transaction['type'] ?? 'N/A') }}</td>
            </tr>
            <tr>
                <td>Item Name:</td>
                <td>
                    @if(isset($transaction['packageName']))
                        {{ $transaction['packageName'] }}
                    @elseif(isset($transaction['serviceName']))
                        {{ $transaction['serviceName'] }}
                    @else
                        N/A
                    @endif
                </td>
            </tr>
            <tr>
                <td>Price:</td>
                <td>₱{{ number_format($transaction['price'] ?? 0, 2) }}</td>
            </tr>
            <tr>
                <td>Date:</td>
                <td>{{ date('F j, Y, g:i a', strtotime($transaction['timestamp'] ?? 'now')) }}</td>
            </tr>
        </table>

        <p style="margin-top: 20px; text-align: center;">
            Please log in to the admin dashboard to review and process this transaction.
        </p>
    </div>
</body>
</html>