<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Reports PDF</title>
    <style>
        @page {
            margin: 100px 40px 60px 40px;
            /* top, right, bottom, left */
        }

        body {
            font-family: sans-serif;
        }

        /* ----- FIXED HEADER (Simplified) ----- */
        header {
            position: fixed;
            top: -80px;
            left: 0;
            right: 0;
            height: 70px;
            text-align: center;
            /* Center the content */
            border-bottom: 2px solid #444;
            padding-bottom: 8px;
        }

        .header-title h1 {
            margin: 0;
            font-size: 22px;
            /* Made the font slightly larger */
            font-weight: bold;
        }

        .header-title p {
            margin: 5px 0 0;
            font-size: 14px;
            color: #555;
        }

        /* ----- FOOTER ----- */
        footer {
            position: fixed;
            bottom: -40px;
            left: 0;
            right: 0;
            height: 30px;
            text-align: center;
            font-size: 10px;
            color: #666;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th,
        td {
            border: 1px solid #ccc;
            padding: 8px;
            text-align: left;
        }

        th {
            background: #eee;
        }
    </style>
</head>

<body>
    <header>
        {{-- Image has been removed --}}
        <div class="header-title">
            {{-- New, strong header text --}}
            <h1>Denmark Martinez Funeral Homes</h1>
            <p>Detailed Report</p>
        </div>
    </header>

    <h2>{{ $title }} – {{ date('F', mktime(0, 0, 0, $month, 1)) }} {{ $year }}</h2>

    <table>
        <tr>
            <th>Rank</th>
            <th>Name</th>
            <th>Total Orders</th>
        </tr>

        @forelse($top10 as $i => $item)
            <tr>
                <td>{{ $i + 1 }}</td>
                <td>{{ $item['name'] }}</td>
                <td>{{ $item['count'] }}</td>
            </tr>
        @empty
            <tr>
                <td colspan="3" class="text-center" style="text-align:center;">No data available</td>
            </tr>
        @endforelse

    </table>
    <footer>
        <span>© {{ date('Y') }} Denmark Martinez Funeral Homes — Confidential Report</span>
    </footer>
</body>

</html>
