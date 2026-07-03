@props([
    'action' => null,
    'serviceType' => '',
    'heading' => __('Request a Consultation'),
])

<form action="{{ $action ?? site_route('lead.store') }}" method="POST" class="space-y-5">
    @csrf

    <div aria-hidden="true" style="position:absolute;left:-10000px;top:auto;width:1px;height:1px;overflow:hidden;">
        <label for="hp_check">Leave blank</label>
        <input type="text" id="hp_check" name="hp_check" value="" tabindex="-1" autocomplete="off">
    </div>

    @if ($heading)
        <h3 class="text-lg font-semibold text-navy-900">{{ $heading }}</h3>
    @endif

    <input type="hidden" name="service_type" value="{{ $serviceType }}">

    <div class="grid gap-5 sm:grid-cols-2">
        <div>
            <label for="lead_name" class="form-label">{{ __('Full Name') }}</label>
            <input
                type="text"
                id="lead_name"
                name="name"
                value="{{ old('name') }}"
                class="form-input @error('name') border-red-500 @enderror"
                required
                autocomplete="name"
            >
            @error('name')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>
        <div>
            <label for="lead_email" class="form-label">{{ __('Email Address') }}</label>
            <input
                type="email"
                id="lead_email"
                name="email"
                value="{{ old('email') }}"
                class="form-input @error('email') border-red-500 @enderror"
                required
                autocomplete="email"
            >
            @error('email')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>
    </div>

    <div>
        <label for="lead_phone" class="form-label">{{ __('Phone') }}</label>
        <input
            type="tel"
            id="lead_phone"
            name="phone"
            value="{{ old('phone') }}"
            class="form-input @error('phone') border-red-500 @enderror"
            autocomplete="tel"
        >
        @error('phone')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="lead_message" class="form-label">{{ __('How can we help?') }}</label>
        <textarea
            id="lead_message"
            name="message"
            class="form-textarea @error('message') border-red-500 @enderror"
        >{{ old('message') }}</textarea>
        @error('message')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <button type="submit" class="btn btn-navy">{{ __('Submit Enquiry') }}</button>
</form>
