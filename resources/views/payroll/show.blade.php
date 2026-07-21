<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Payslip - {{ $payroll->month }} - {{ $payroll->employee->user->name }}</title>
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=poppins:400,500,600,700" rel="stylesheet" />
    <!-- Tailwind -->
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { font-family: 'Poppins', sans-serif; }
        @media print {
            .no-print { display: none; }
            body { background: white; }
            .shadow-lg { shadow: none; }
        }
    </style>
</head>
<body class="bg-gray-100 py-10 print:py-0 print:bg-white">

    <div class="max-w-3xl mx-auto bg-white p-10 shadow-lg rounded-xl border border-gray-200 print:shadow-none print:border-none">
        
        <!-- Header -->
        <div class="flex justify-between items-start border-b border-gray-200 pb-8 mb-8">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">Payslip</h1>
                <p class="text-gray-500 mt-1">For the month of <span class="text-gray-900 font-semibold">{{ \Carbon\Carbon::parse($payroll->month)->format('F Y') }}</span></p>
            </div>
            <div class="text-right">
                <h2 class="text-2xl font-bold text-brand-600">WHISPER HRM</h2>
                <p class="text-sm text-gray-500">123 Business Road, Tech City</p>
                <p class="text-sm text-gray-500">contact@whisperhrm.com</p>
            </div>
        </div>

        <!-- Employee Info -->
        <div class="grid grid-cols-2 gap-8 mb-8">
            <div>
                <h3 class="text-sm uppercase tracking-wide text-gray-400 font-semibold mb-2">Employee Details</h3>
                <p class="text-lg font-bold text-gray-900">{{ $payroll->employee->user->name }}</p>
                <p class="text-gray-600">{{ $payroll->employee->designation->name ?? 'N/A' }}</p>
                <p class="text-gray-600">{{ $payroll->employee->department->name ?? 'N/A' }}</p>
                <p class="text-sm text-gray-500 mt-1">ID: {{ $payroll->employee->employee_id }}</p>
            </div>
            <div class="text-right">
                <h3 class="text-sm uppercase tracking-wide text-gray-400 font-semibold mb-2">Payslip #{{ str_pad($payroll->id, 6, '0', STR_PAD_LEFT) }}</h3>
                <p class="text-gray-600">Generated: {{ $payroll->created_at->format('M d, Y') }}</p>
                <p class="text-gray-600">Status: <span class="font-semibold uppercase text-green-600">{{ $payroll->status }}</span></p>
            </div>
        </div>

        <!-- Salary Details -->
        <div class="mb-8">
            <h3 class="text-sm uppercase tracking-wide text-gray-400 font-semibold mb-4">Salary Breakdown</h3>
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-gray-200">
                        <th class="text-left py-2 font-semibold text-gray-900">Earnings</th>
                        <th class="text-right py-2 font-semibold text-gray-900">Amount</th>
                    </tr>
                </thead>
                <tbody class="text-gray-700">
                    <tr class="border-b border-gray-100">
                        <td class="py-3">Basic Salary</td>
                        <td class="text-right py-3">{{ number_format($payroll->basic_salary, 2) }}</td>
                    </tr>
                    <tr class="border-b border-gray-100">
                        <td class="py-3">Allowances (HRA + Others)</td>
                        <td class="text-right py-3">{{ number_format($payroll->total_allowances, 2) }}</td>
                    </tr>
                </tbody>
            </table>
            
            <table class="w-full text-sm mt-4">
                <thead>
                    <tr class="border-b border-gray-200">
                        <th class="text-left py-2 font-semibold text-gray-900">Deductions</th>
                        <th class="text-right py-2 font-semibold text-gray-900">Amount</th>
                    </tr>
                </thead>
                <tbody class="text-gray-700">
                    <tr class="border-b border-gray-100">
                        <td class="py-3">Tax & Deductions</td>
                        <td class="text-right py-3 text-red-600">-{{ number_format($payroll->total_deductions, 2) }}</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- Net Pay -->
        <div class="bg-gray-50 p-6 rounded-lg border border-gray-100 flex justify-between items-center">
            <div>
                <p class="text-sm text-gray-500">Net Payable Amount</p>
                <p class="text-xs text-gray-400">Total Earnings - Total Deductions</p>
            </div>
            <div class="text-3xl font-bold text-gray-900">
                ${{ number_format($payroll->net_salary, 2) }}
            </div>
        </div>

        <!-- Footer -->
        <div class="mt-12 text-center text-sm text-gray-500">
            <p>This is a computer-generated document and does not require a signature.</p>
        </div>

        <!-- Print Button -->
        <div class="mt-8 text-center no-print">
            <button onclick="window.print()" class="bg-blue-600 text-white px-6 py-3 rounded-lg shadow hover:bg-blue-700 font-medium transition">
                Print Payslip
            </button>
            <a href="{{ route('payroll.index') }}" class="ml-4 text-gray-600 hover:text-gray-900 font-medium p-3">
                Back to List
            </a>
        </div>

    </div>

</body>
</html>
