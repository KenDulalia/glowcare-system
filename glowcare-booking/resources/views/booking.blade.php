<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GlowCare Booking</title>
    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f7f3ef;
            color: #1f2933;
        }

        .page {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px 20px;
        }

        .booking-card {
            width: 100%;
            max-width: 840px;
            background: #ffffff;
            border: 1px solid #e4ddd5;
            border-radius: 8px;
            padding: 32px;
            box-shadow: 0 16px 40px rgba(31, 41, 51, 0.08);
        }

        .eyebrow {
            margin: 0 0 12px;
            font-size: 14px;
            font-weight: 700;
            color: #8a5a44;
            text-transform: uppercase;
            letter-spacing: 0;
        }

        h1 {
            margin: 0 0 16px;
            font-size: 40px;
            line-height: 1.1;
        }

        p {
            margin: 0 0 24px;
            font-size: 18px;
            line-height: 1.6;
            color: #4b5563;
        }

        form {
            display: grid;
            gap: 18px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 18px;
        }

        label {
            display: grid;
            gap: 8px;
            font-size: 14px;
            font-weight: 700;
            color: #374151;
        }

        input,
        select,
        textarea {
            width: 100%;
            box-sizing: border-box;
            border: 1px solid #d6cec6;
            border-radius: 6px;
            padding: 12px 14px;
            font: inherit;
            color: #1f2933;
            background: #ffffff;
        }

        textarea {
            min-height: 110px;
            resize: vertical;
        }

        button {
            width: fit-content;
            border: 0;
            padding: 14px 20px;
            border-radius: 6px;
            background: #111827;
            color: #ffffff;
            font-weight: 700;
            cursor: pointer;
        }

        .success {
            margin: 0 0 24px;
            border: 1px solid #9bd3b0;
            border-radius: 6px;
            padding: 14px 16px;
            background: #eefaf2;
            color: #166534;
            font-size: 16px;
            font-weight: 700;
        }

        .error {
            margin-top: 6px;
            color: #b42318;
            font-size: 14px;
            font-weight: 700;
        }

        .service-list {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 12px;
            margin-bottom: 24px;
        }

        .service-card {
            border: 1px solid #eee7df;
            border-radius: 8px;
            padding: 14px;
            background: #fffaf5;
        }

        .service-card h2 {
            margin: 0 0 8px;
            font-size: 16px;
        }

        .service-card p {
            margin: 0;
            color: #6b7280;
            font-size: 14px;
            line-height: 1.5;
        }

        @media (max-width: 720px) {
            .form-grid {
                grid-template-columns: 1fr;
            }

            .service-list {
                grid-template-columns: 1fr;
            }

            h1 {
                font-size: 32px;
            }
        }
    </style>
</head>
<body>
    <main class="page">
        <section class="booking-card">
            <p class="eyebrow">GlowCare Studio</p>
            <h1>Book a beauty and wellness appointment</h1>
            <p>
                Choose a service and send your preferred schedule. Our team will review
                the request and confirm availability.
            </p>

            @if (session('success'))
                <div class="success">{{ session('success') }}</div>
            @endif

            <div class="service-list">
                @foreach ($services as $serviceName => $details)
                    <div class="service-card">
                        <h2>{{ $serviceName }}</h2>
                        <p>{{ $details['duration'] }} · {{ $details['price'] }}</p>
                    </div>
                @endforeach
            </div>

            <form action="bookings" method="POST">
                @csrf

                <div class="form-grid">
                    <label>
                        Full name
                        <input type="text" name="name" value="{{ old('name') }}">
                        @error('name')
                            <span class="error">{{ $message }}</span>
                        @enderror
                    </label>

                    <label>
                        Email address
                        <input type="email" name="email" value="{{ old('email') }}">
                        @error('email')
                            <span class="error">{{ $message }}</span>
                        @enderror
                    </label>

                    <label>
                        Phone number
                        <input type="text" name="phone" value="{{ old('phone') }}">
                        @error('phone')
                            <span class="error">{{ $message }}</span>
                        @enderror
                    </label>

                    <label>
                        Service
                        <select name="service">
                            <option value="">Choose a service</option>
                            @foreach ($services as $serviceName => $details)
                                <option value="{{ $serviceName }}" @selected(old('service') === $serviceName)>
                                    {{ $serviceName }} - {{ $details['duration'] }} - {{ $details['price'] }}
                                </option>
                            @endforeach
                        </select>
                        @error('service')
                            <span class="error">{{ $message }}</span>
                        @enderror
                    </label>

                    <label>
                        Preferred date
                        <input type="date" name="appointment_date" value="{{ old('appointment_date') }}" min="{{ now()->toDateString() }}">
                        @error('appointment_date')
                            <span class="error">{{ $message }}</span>
                        @enderror
                    </label>

                    <label>
                        Preferred time
                        <input type="time" name="appointment_time" value="{{ old('appointment_time') }}">
                        @error('appointment_time')
                            <span class="error">{{ $message }}</span>
                        @enderror
                    </label>
                </div>

                <label>
                    Notes
                    <textarea name="notes" placeholder="Optional requests or details">{{ old('notes') }}</textarea>
                    @error('notes')
                        <span class="error">{{ $message }}</span>
                    @enderror
                </label>

                <button type="submit">Submit Appointment Request</button>
            </form>
        </section>
    </main>
</body>
</html>
