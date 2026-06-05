<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GlowCare Bookings</title>
    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f7f3ef;
            color: #1f2933;
        }

        .page {
            min-height: 100vh;
            padding: 40px 20px;
        }

        .container {
            width: 100%;
            max-width: 1100px;
            margin: 0 auto;
        }

        .header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            margin-bottom: 24px;
        }

        h1 {
            margin: 0;
            font-size: 36px;
            line-height: 1.1;
        }

        a {
            color: #8a5a44;
            font-weight: 700;
            text-decoration: none;
        }

        .header-actions {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 12px;
        }

        .notice {
            margin: 0 0 20px;
            border: 1px solid #9bd3b0;
            border-radius: 6px;
            padding: 14px 16px;
            background: #eefaf2;
            color: #166534;
            font-size: 16px;
            font-weight: 700;
        }

        .summary-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 14px;
            margin-bottom: 20px;
        }

        .summary-card {
            background: #ffffff;
            border: 1px solid #e4ddd5;
            border-radius: 8px;
            padding: 18px;
        }

        .summary-label {
            margin: 0 0 8px;
            color: #6b7280;
            font-size: 13px;
            font-weight: 700;
        }

        .summary-value {
            margin: 0;
            color: #111827;
            font-size: 30px;
            font-weight: 700;
            line-height: 1;
        }

        .filters {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-bottom: 20px;
        }

        .filter-link {
            border: 1px solid #d6cec6;
            border-radius: 999px;
            padding: 8px 12px;
            background: #ffffff;
            color: #4b5563;
            font-size: 14px;
        }

        .filter-link-active {
            border-color: #111827;
            background: #111827;
            color: #ffffff;
        }

        .table-wrap {
            overflow-x: auto;
            background: #ffffff;
            border: 1px solid #e4ddd5;
            border-radius: 8px;
            box-shadow: 0 16px 40px rgba(31, 41, 51, 0.08);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 840px;
        }

        th,
        td {
            padding: 14px 16px;
            border-bottom: 1px solid #eee7df;
            text-align: left;
            vertical-align: top;
            font-size: 14px;
        }

        th {
            background: #fffaf5;
            color: #374151;
        }

        tr:last-child td {
            border-bottom: 0;
        }

        .empty {
            background: #ffffff;
            border: 1px solid #e4ddd5;
            border-radius: 8px;
            padding: 24px;
            color: #4b5563;
        }

        .status {
            display: inline-block;
            border-radius: 999px;
            padding: 6px 10px;
            background: #fff7ed;
            color: #9a3412;
            font-size: 12px;
            font-weight: 700;
        }

        .status-confirmed {
            background: #ecfdf3;
            color: #027a48;
        }

        .status-cancelled {
            background: #fef3f2;
            color: #b42318;
        }

        .actions {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
        }

        .actions form {
            margin: 0;
        }

        button {
            border: 1px solid #d6cec6;
            border-radius: 6px;
            padding: 8px 10px;
            background: #ffffff;
            color: #1f2933;
            cursor: pointer;
            font: inherit;
            font-size: 13px;
            font-weight: 700;
        }

        .logout-button {
            color: #8a5a44;
        }

        .confirm-button {
            border-color: #9bd3b0;
            color: #027a48;
        }

        .pending-button {
            border-color: #fdba74;
            color: #9a3412;
        }

        .cancel-button {
            border-color: #f3b6b1;
            color: #b42318;
        }

        @media (max-width: 720px) {
            .summary-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .header {
                align-items: flex-start;
                flex-direction: column;
            }

            h1 {
                font-size: 30px;
            }
        }
    </style>
</head>
<body>
    <main class="page">
        <div class="container">
            <div class="header">
                <h1>Appointment Requests</h1>
                <div class="header-actions">
                    <a href="/">Create New Booking</a>
                    <form action="/admin/logout" method="POST">
                        @csrf
                        <button class="logout-button" type="submit">Log Out</button>
                    </form>
                </div>
            </div>

            @if (session('success'))
                <div class="notice">{{ session('success') }}</div>
            @endif

            <div class="summary-grid">
                @foreach ($summary as $label => $count)
                    <div class="summary-card">
                        <p class="summary-label">{{ $label }}</p>
                        <p class="summary-value">{{ $count }}</p>
                    </div>
                @endforeach
            </div>

            <div class="filters">
                <a class="filter-link {{ $currentStatus ? '' : 'filter-link-active' }}" href="/bookings">All</a>

                @foreach ($statuses as $status)
                    <a
                        class="filter-link {{ $currentStatus === $status ? 'filter-link-active' : '' }}"
                        href="/bookings?status={{ $status }}"
                    >
                        {{ $status }}
                    </a>
                @endforeach
            </div>

            @if ($bookings->isEmpty())
                <div class="empty">No appointment requests found.</div>
            @else
                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Client</th>
                                <th>Contact</th>
                                <th>Service</th>
                                <th>Schedule</th>
                                <th>Status</th>
                                <th>Actions</th>
                                <th>Notes</th>
                                <th>Submitted</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($bookings as $booking)
                                <tr>
                                    <td><a href="/bookings/{{ $booking->id }}">#{{ $booking->id }}</a></td>
                                    <td>{{ $booking->name }}</td>
                                    <td>
                                        {{ $booking->email }}<br>
                                        {{ $booking->phone }}
                                    </td>
                                    <td>
                                        {{ $booking->service }}<br>
                                        {{ $booking->service_duration ?: 'Duration not saved' }}<br>
                                        {{ $booking->service_price ?: 'Price not saved' }}
                                    </td>
                                    <td>
                                        {{ $booking->appointment_date }}<br>
                                        {{ $booking->appointment_time }}
                                    </td>
                                    <td>
                                        <span class="status status-{{ strtolower($booking->status) }}">
                                            {{ $booking->status }}
                                        </span>
                                    </td>
                                    <td>
                                        <div class="actions">
                                            @if ($booking->status !== 'Pending')
                                                <form action="bookings/{{ $booking->id }}/status" method="POST">
                                                    @csrf
                                                    <input type="hidden" name="status" value="Pending">
                                                    <button class="pending-button" type="submit">Pending</button>
                                                </form>
                                            @endif

                                            @if ($booking->status !== 'Confirmed')
                                                <form action="bookings/{{ $booking->id }}/status" method="POST">
                                                    @csrf
                                                    <input type="hidden" name="status" value="Confirmed">
                                                    <button class="confirm-button" type="submit">Confirm</button>
                                                </form>
                                            @endif

                                            @if ($booking->status !== 'Cancelled')
                                                <form action="bookings/{{ $booking->id }}/status" method="POST">
                                                    @csrf
                                                    <input type="hidden" name="status" value="Cancelled">
                                                    <button class="cancel-button" type="submit">Cancel</button>
                                                </form>
                                            @endif
                                        </div>
                                    </td>
                                    <td>{{ $booking->notes ?: 'None' }}</td>
                                    <td>{{ $booking->created_at->format('M d, Y h:i A') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </main>
</body>
</html>
