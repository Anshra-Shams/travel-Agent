<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Invoice {{ $invoice->invoice_number ?? $invoice->id }}</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 30px;
            background: #f3f4f6;
            font-family: Arial, Helvetica, sans-serif;
            color: #111827;
        }

        .invoice-wrapper {
            max-width: 900px;
            margin: 0 auto;
            background: #ffffff;
            padding: 40px;
        }

        /* COMPANY HEADER */
        .top {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 30px;
            border-bottom: 2px solid #111827;
            padding-bottom: 25px;
            margin-bottom: 25px;
        }

        .company {
            display: flex;
            align-items: center;
            gap: 18px;
        }

        .company-logo {
            width: 105px;
            height: 105px;
            object-fit: contain;
            flex-shrink: 0;
        }

        .company-info h1 {
            margin: 0 0 10px;
            font-size: 23px;
            line-height: 1.2;
            font-weight: 700;
        }

        .company-info p {
            margin: 5px 0;
            color: #374151;
            font-size: 14px;
            line-height: 1.4;
        }

        .invoice-title {
            text-align: right;
            min-width: 190px;
        }

        .invoice-title h2 {
            margin: 0 0 8px;
            font-size: 30px;
            text-transform: uppercase;
        }

        .invoice-title p {
            margin: 4px 0;
            font-size: 14px;
        }

        .section {
            margin-top: 25px;
        }

        .section-title {
            font-size: 15px;
            font-weight: bold;
            text-transform: uppercase;
            margin-bottom: 10px;
            padding-bottom: 7px;
            border-bottom: 1px solid #d1d5db;
        }

        .customer-box {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
            padding: 15px;
            background: #f9fafb;
            border: 1px solid #e5e7eb;
        }

        .customer-box p {
            margin: 5px 0;
            font-size: 14px;
        }

        .customer-box strong {
            display: inline-block;
            min-width: 90px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        th,
        td {
            border: 1px solid #d1d5db;
            padding: 12px;
            font-size: 14px;
            text-align: left;
        }

        th {
            background: #f3f4f6;
            font-weight: bold;
        }

        .text-right {
            text-align: right;
        }

        .summary {
            width: 350px;
            margin-left: auto;
            margin-top: 20px;
        }

        .summary-row {
            display: flex;
            justify-content: space-between;
            padding: 9px 0;
            border-bottom: 1px solid #e5e7eb;
            font-size: 14px;
        }

        .summary-row.total {
            font-size: 18px;
            font-weight: bold;
            border-top: 2px solid #111827;
            border-bottom: 2px solid #111827;
            margin-top: 5px;
            padding: 13px 0;
        }

        .notes {
            margin-top: 30px;
            padding: 15px;
            background: #f9fafb;
            border: 1px solid #e5e7eb;
            font-size: 14px;
            line-height: 1.6;
        }

        .footer {
            margin-top: 40px;
            padding-top: 15px;
            border-top: 1px solid #d1d5db;
            text-align: center;
            font-size: 12px;
            color: #6b7280;
        }

        .print-button {
            position: fixed;
            top: 20px;
            right: 20px;
            padding: 10px 18px;
            border: none;
            border-radius: 6px;
            background: #111827;
            color: white;
            cursor: pointer;
            font-size: 14px;
        }

        .print-button:hover {
            background: #374151;
        }

        @media print {
            body {
                padding: 0;
                background: white;
            }

            .invoice-wrapper {
                max-width: none;
                padding: 20px;
            }

            .print-button {
                display: none;
            }
        }

        @media (max-width: 700px) {
            body {
                padding: 10px;
            }

            .invoice-wrapper {
                padding: 20px;
            }

            .top {
                flex-direction: column;
            }

            .company {
                align-items: flex-start;
            }

            .company-info h1 {
                font-size: 20px;
            }

            .invoice-title {
                text-align: left;
            }

            .customer-box {
                grid-template-columns: 1fr;
            }

            .summary {
                width: 100%;
            }
        }
    </style>
</head>

<body>

<button
    class="print-button"
    onclick="window.print()"
>
    Print Invoice
</button>

<div class="invoice-wrapper">

    <!-- COMPANY HEADER -->
    <div class="top">

        <div class="company">

            <img
                src="{{ asset('images/logo.png') }}"
                alt="IKRASH AL-MADINA TRAVELS & TOURS Logo"
                class="company-logo"
            >

            <div class="company-info">

                <h1>
                    IKRASH AL-MADINA TRAVELS &amp; TOURS
                </h1>

                <p>
                    📞 0316-3026092 | 0311-2211108
                </p>

                <p>
                    ✉ ikrashalmadinatravelntours@gmail.com
                </p>

                <p>
                    Facebook: IkrashAlMadinaTravels
                </p>

            </div>

        </div>


        <div class="invoice-title">

            <h2>Invoice</h2>

            <p>
                <strong>Invoice No:</strong>
                {{ $invoice->invoice_number ?? ('INV-' . $invoice->id) }}
            </p>

            <p>
                <strong>Date:</strong>
                {{ optional($invoice->invoice_date)->format('d M Y') ?? optional($invoice->created_at)->format('d M Y') }}
            </p>

            @if(!empty($invoice->status))

                <p>
                    <strong>Status:</strong>
                    {{ $invoice->status }}
                </p>

            @endif

        </div>

    </div>


    <!-- CUSTOMER -->
    <div class="section">

        <div class="section-title">
            Bill To
        </div>

        <div class="customer-box">

            <div>

                <p>
                    <strong>Name:</strong>
                    {{ optional($invoice->customer)->name ?? '—' }}
                </p>

                <p>
                    <strong>Phone:</strong>
                    {{ optional($invoice->customer)->phone ?? '—' }}
                </p>

            </div>

            <div>

                <p>
                    <strong>Email:</strong>
                    {{ optional($invoice->customer)->email ?? '—' }}
                </p>

                <p>
                    <strong>Address:</strong>
                    {{ optional($invoice->customer)->address ?? '—' }}
                </p>

            </div>

        </div>

    </div>


    <!-- INVOICE DETAILS -->
    <div class="section">

        <div class="section-title">
            Invoice Details
        </div>

        <table>

            <thead>

                <tr>

                    <th>
                        Service
                    </th>

                    <th>
                        Package
                    </th>

                    <th class="text-right">
                        Amount
                    </th>

                </tr>

            </thead>

            <tbody>

                <tr>

                    <td>
                        {{ optional($invoice->serviceType)->name ?? '—' }}
                    </td>

                    <td>
                        {{ optional($invoice->package)->name ?? '—' }}
                    </td>

                    <td class="text-right">
                        Rs.
                        {{ number_format((float) ($invoice->amount ?? $invoice->grand_total ?? $invoice->total ?? 0), 2) }}
                    </td>

                </tr>

            </tbody>

        </table>

    </div>


    <!-- SUMMARY -->
    <div class="summary">

        <div class="summary-row">

            <span>
                Subtotal
            </span>

            <strong>
                Rs.
                {{ number_format((float) ($invoice->subtotal ?? $invoice->amount ?? 0), 2) }}
            </strong>

        </div>


        <div class="summary-row">

            <span>
                Discount
            </span>

            <strong>
                Rs.
                {{ number_format((float) ($invoice->discount ?? 0), 2) }}
            </strong>

        </div>


        <div class="summary-row">

            <span>
                Tax
            </span>

            <strong>
                Rs.
                {{ number_format((float) ($invoice->tax ?? 0), 2) }}
            </strong>

        </div>


        <div class="summary-row total">

            <span>
                Grand Total
            </span>

            <strong>
                Rs.
                {{ number_format((float) ($invoice->grand_total ?? $invoice->total ?? $invoice->amount ?? 0), 2) }}
            </strong>

        </div>


        @if(isset($invoice->paid_amount))

            <div class="summary-row">

                <span>
                    Paid
                </span>

                <strong>
                    Rs.
                    {{ number_format((float) $invoice->paid_amount, 2) }}
                </strong>

            </div>

        @endif


        @if(isset($invoice->remaining_amount))

            <div class="summary-row">

                <span>
                    Remaining
                </span>

                <strong>
                    Rs.
                    {{ number_format((float) $invoice->remaining_amount, 2) }}
                </strong>

            </div>

        @endif

    </div>


    <!-- NOTES -->
    @if(!empty($invoice->notes))

        <div class="notes">

            <strong>Notes</strong>

            <div>
                {!! nl2br(e($invoice->notes)) !!}
            </div>

        </div>

    @endif


    <!-- TERMS -->
    @if(!empty($invoice->terms_conditions))

        <div class="notes">

            <strong>Terms &amp; Conditions</strong>

            <div>
                {!! nl2br(e($invoice->terms_conditions)) !!}
            </div>

        </div>

    @endif


    <!-- FOOTER -->
    <div class="footer">

        <p>
            Thank you for choosing IKRASH AL-MADINA TRAVELS &amp; TOURS.
        </p>

        <p>
            This is a computer-generated invoice.
        </p>

    </div>

</div>

</body>
</html>