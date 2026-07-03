@props(['compact' => false])

<p {{ $attributes->merge(['class' => $compact ? 'text-xs text-slate-500 leading-relaxed' : 'text-xs text-slate-400 leading-relaxed border border-slate-700/50 rounded-lg p-4 bg-navy-900/40']) }}>
    {{ __('General information only. CBR Home Loan provides mortgage broking services and does not guarantee loan approval, interest rates or lending outcomes. All applications are subject to lender assessment and eligibility criteria. Consider your objectives and circumstances before making financial decisions.') }}
</p>
