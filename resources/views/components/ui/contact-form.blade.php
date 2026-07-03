<form action="{{ site_route('contact.store') }}" method="POST" class="space-y-5">
    @csrf

    <div aria-hidden="true" style="position:absolute;left:-10000px;top:auto;width:1px;height:1px;overflow:hidden;">
        <label for="hp_check">Leave blank</label>
        <input type="text" id="hp_check" name="hp_check" value="" tabindex="-1" autocomplete="off">
    </div>

    <div class="grid gap-5 sm:grid-cols-2">
        <div>
            <label for="name" class="form-label">{{ __('Full Name') }}</label>
            <input
                type="text"
                id="name"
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
            <label for="email" class="form-label">{{ __('Email Address') }}</label>
            <input
                type="email"
                id="email"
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
        <label for="phone" class="form-label">{{ __('Phone') }}</label>
        <input
            type="tel"
            id="phone"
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
        <label for="subject" class="form-label">{{ __('Subject') }}</label>
        <input
            type="text"
            id="subject"
            name="subject"
            value="{{ old('subject') }}"
            class="form-input @error('subject') border-red-500 @enderror"
        >
        @error('subject')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="message" class="form-label">{{ __('Message') }}</label>
        <textarea
            id="message"
            name="message"
            class="form-textarea @error('message') border-red-500 @enderror"
            required
        >{{ old('message') }}</textarea>
        @error('message')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <button type="submit" class="btn btn-navy">{{ __('Send Message') }}</button>
</form>
