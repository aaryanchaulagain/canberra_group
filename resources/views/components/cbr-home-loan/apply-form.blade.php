@props(['id' => 'apply-form'])

@if (session('success'))
    <div class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800 mb-6">{{ session('success') }}</div>
@endif

<form id="{{ $id }}" method="POST" action="{{ site_route('apply.store') }}" class="hl-form space-y-5">
    @csrf
    <div aria-hidden="true" style="position:absolute;left:-10000px;top:auto;width:1px;height:1px;overflow:hidden;">
        <label for="{{ $id }}-hp_check">Leave blank</label>
        <input type="text" id="{{ $id }}-hp_check" name="hp_check" value="" tabindex="-1" autocomplete="off">
    </div>

    <div class="grid sm:grid-cols-2 gap-5">
        <div>
            <label for="{{ $id }}-name" class="hl-label">Full name *</label>
            <input type="text" id="{{ $id }}-name" name="name" value="{{ old('name') }}" required class="hl-input" autocomplete="name">
            @error('name')<p class="hl-error">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="{{ $id }}-phone" class="hl-label">Phone *</label>
            <input type="tel" id="{{ $id }}-phone" name="phone" value="{{ old('phone') }}" required class="hl-input" autocomplete="tel">
            @error('phone')<p class="hl-error">{{ $message }}</p>@enderror
        </div>
    </div>

    <div>
        <label for="{{ $id }}-email" class="hl-label">Email *</label>
        <input type="email" id="{{ $id }}-email" name="email" value="{{ old('email') }}" required class="hl-input" autocomplete="email">
        @error('email')<p class="hl-error">{{ $message }}</p>@enderror
    </div>

    <div class="grid sm:grid-cols-2 gap-5">
        <div>
            <label for="{{ $id }}-purpose" class="hl-label">Loan purpose *</label>
            <select id="{{ $id }}-purpose" name="loan_purpose" required class="hl-input">
                <option value="">Select purpose</option>
                @foreach (['First home purchase', 'Refinance', 'Investment property', 'Construction', 'Self-employed loan', 'Low deposit', 'Debt consolidation', 'Other'] as $option)
                    <option value="{{ $option }}" @selected(old('loan_purpose') === $option)>{{ $option }}</option>
                @endforeach
            </select>
            @error('loan_purpose')<p class="hl-error">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="{{ $id }}-employment" class="hl-label">Employment type *</label>
            <select id="{{ $id }}-employment" name="employment_type" required class="hl-input">
                <option value="">Select employment</option>
                @foreach (['Full-time employed', 'Part-time employed', 'Self-employed', 'Contractor', 'Retired', 'Other'] as $option)
                    <option value="{{ $option }}" @selected(old('employment_type') === $option)>{{ $option }}</option>
                @endforeach
            </select>
            @error('employment_type')<p class="hl-error">{{ $message }}</p>@enderror
        </div>
    </div>

    <div class="grid sm:grid-cols-2 gap-5">
        <div>
            <label for="{{ $id }}-price" class="hl-label">Property price estimate</label>
            <input type="text" id="{{ $id }}-price" name="property_price" value="{{ old('property_price') }}" placeholder="e.g. $750,000" class="hl-input">
            @error('property_price')<p class="hl-error">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="{{ $id }}-deposit" class="hl-label">Deposit amount</label>
            <input type="text" id="{{ $id }}-deposit" name="deposit_amount" value="{{ old('deposit_amount') }}" placeholder="e.g. $75,000" class="hl-input">
            @error('deposit_amount')<p class="hl-error">{{ $message }}</p>@enderror
        </div>
    </div>

    <div>
        <label for="{{ $id }}-message" class="hl-label">Message</label>
        <textarea id="{{ $id }}-message" name="message" rows="4" class="hl-input" placeholder="Tell us about your situation (optional)">{{ old('message') }}</textarea>
        @error('message')<p class="hl-error">{{ $message }}</p>@enderror
    </div>

    <p class="text-xs text-slate-500">By submitting, you agree to be contacted about your enquiry. Your information is handled in line with our <a href="{{ site_url('/privacy-policy') }}" class="text-gold-600 hover:underline">Privacy Policy</a>.</p>

    <button type="submit" class="hl-btn hl-btn--primary w-full sm:w-auto">Submit Application</button>
</form>
