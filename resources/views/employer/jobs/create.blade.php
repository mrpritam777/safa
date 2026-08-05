@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">

    <div class="flex items-center justify-between">
        <a href="{{ route('employer.dashboard') }}" class="inline-flex items-center text-xs font-semibold text-slate-400 hover:text-white transition">
            <i class="fa-solid fa-arrow-left mr-2"></i> Back to Dashboard
        </a>

        <div class="text-xs bg-slate-900 border border-slate-800 px-4 py-2 rounded-xl">
            <span class="text-slate-400">Available Deposit: </span>
            <strong class="text-emerald-400 font-extrabold">${{ number_format($user->deposit_balance, 2) }}</strong>
        </div>
    </div>

    <div class="bg-slate-900 border border-slate-800 rounded-3xl p-6 sm:p-8 shadow-2xl space-y-6">
        <div class="border-b border-slate-800 pb-4">
            <h1 class="text-2xl font-extrabold text-white flex items-center">
                <i class="fa-solid fa-plus-circle text-indigo-400 mr-3"></i> Post New Micro-Task
            </h1>
            <p class="text-slate-400 text-xs mt-1">Specify worker instructions, proof requirements, and rate per completion.</p>
        </div>

        <form method="POST" action="{{ route('employer.jobs.store') }}" class="space-y-6">
            @csrf

            <div class="grid sm:grid-cols-2 gap-4">
                <div>
                    <label for="category_id" class="block text-xs font-semibold text-slate-300 mb-1">Task Category</label>
                    <select id="category_id" name="category_id" required class="w-full bg-slate-950 border border-slate-800 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:border-indigo-500">
                        <option value="">Select Category</option>
                        @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="title" class="block text-xs font-semibold text-slate-300 mb-1">Job Title</label>
                    <input type="text" id="title" name="title" value="{{ old('title') }}" placeholder="e.g., Follow Twitter Account & Retweet Pinned Post" required
                        class="w-full bg-slate-950 border border-slate-800 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:border-indigo-500">
                </div>
            </div>

            <div>
                <label for="description" class="block text-xs font-semibold text-slate-300 mb-1">Step-by-Step Instructions for Workers</label>
                <textarea id="description" name="description" rows="5" required placeholder="1. Go to link...\n2. Click button...\n3. Complete verification..."
                    class="w-full bg-slate-950 border border-slate-800 rounded-2xl p-4 text-sm text-white focus:outline-none focus:border-indigo-500">{{ old('description') }}</textarea>
            </div>

            <div>
                <label for="required_proof" class="block text-xs font-semibold text-slate-300 mb-1">Required Proof Guidelines</label>
                <textarea id="required_proof" name="required_proof" rows="3" required placeholder="Specify what the worker must provide (e.g., Username, Screenshot URL, Email used)"
                    class="w-full bg-slate-950 border border-slate-800 rounded-2xl p-4 text-sm text-white focus:outline-none focus:border-indigo-500">{{ old('required_proof') }}</textarea>
            </div>

            <div class="grid sm:grid-cols-2 gap-4">
                <div>
                    <label for="workers_needed" class="block text-xs font-semibold text-slate-300 mb-1">Workers Needed</label>
                    <input type="number" min="1" max="10000" id="workers_needed" name="workers_needed" value="{{ old('workers_needed', '10') }}" required
                        class="w-full bg-slate-950 border border-slate-800 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:border-indigo-500" oninput="calculateTotal()">
                </div>

                <div>
                    <label for="rate_per_worker" class="block text-xs font-semibold text-slate-300 mb-1">Rate per Worker ($ USD)</label>
                    <input type="number" step="0.01" min="0.05" id="rate_per_worker" name="rate_per_worker" value="{{ old('rate_per_worker', '0.50') }}" required
                        class="w-full bg-slate-950 border border-slate-800 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:border-indigo-500" oninput="calculateTotal()">
                </div>
            </div>

            <!-- Auto Total Budget Calculation Box -->
            <div class="bg-indigo-950/40 border border-indigo-500/30 rounded-2xl p-5 flex items-center justify-between">
                <div>
                    <div class="text-xs text-indigo-300 font-semibold">Total Escrow Budget Required</div>
                    <div class="text-xs text-slate-400">Deducted from your deposit balance upon submission</div>
                </div>
                <div class="text-2xl font-extrabold text-indigo-400" id="total_budget_display">$5.00</div>
            </div>

            <button type="submit" class="w-full bg-gradient-to-r from-indigo-600 to-indigo-500 hover:from-indigo-500 hover:to-indigo-400 text-white font-bold py-3.5 rounded-xl shadow-glow text-sm transition">
                Create & Lock Budget in Escrow
            </button>
        </form>
    </div>

</div>

<script>
    function calculateTotal() {
        const workers = parseFloat(document.getElementById('workers_needed').value) || 0;
        const rate = parseFloat(document.getElementById('rate_per_worker').value) || 0;
        const total = (workers * rate).toFixed(2);
        document.getElementById('total_budget_display').innerText = '$' + total;
    }
    calculateTotal();
</script>
@endsection