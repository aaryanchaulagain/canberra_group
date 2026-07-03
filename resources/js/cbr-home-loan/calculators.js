export function formatCurrency(value) {
    return new Intl.NumberFormat('en-AU', {
        style: 'currency',
        currency: 'AUD',
        maximumFractionDigits: 0,
    }).format(value);
}

export function parseNumber(input) {
    const num = parseFloat(String(input).replace(/[^0-9.]/g, ''));
    return Number.isFinite(num) ? num : 0;
}

export function initBorrowingPowerCalculator(root) {
    if (!root) return;

    const income = root.querySelector('[data-bp-income]');
    const expenses = root.querySelector('[data-bp-expenses]');
    const rate = root.querySelector('[data-bp-rate]');
    const term = root.querySelector('[data-bp-term]');
    const result = root.querySelector('[data-bp-result]');

    const calculate = () => {
        const monthlyIncome = parseNumber(income?.value) / 12;
        const monthlyExpenses = parseNumber(expenses?.value) / 12;
        const annualRate = parseNumber(rate?.value) / 100;
        const years = parseNumber(term?.value) || 30;
        const months = years * 12;
        const monthlyRate = annualRate / 12;

        const surplus = Math.max(monthlyIncome - monthlyExpenses, 0) * 0.35;

        let borrowing = 0;
        if (monthlyRate > 0 && surplus > 0) {
            borrowing = surplus * ((1 - Math.pow(1 + monthlyRate, -months)) / monthlyRate);
        } else if (surplus > 0) {
            borrowing = surplus * months;
        }

        if (result) {
            result.textContent = formatCurrency(Math.max(borrowing, 0));
        }
    };

    [income, expenses, rate, term].forEach((el) => el?.addEventListener('input', calculate));
    calculate();
}

export function initLoanRepaymentCalculator(root) {
    if (!root) return;

    const amount = root.querySelector('[data-lr-amount]');
    const rate = root.querySelector('[data-lr-rate]');
    const term = root.querySelector('[data-lr-term]');
    const result = root.querySelector('[data-lr-result]');

    const calculate = () => {
        const principal = parseNumber(amount?.value);
        const annualRate = parseNumber(rate?.value) / 100;
        const years = parseNumber(term?.value) || 30;
        const months = years * 12;
        const monthlyRate = annualRate / 12;

        let repayment = 0;
        if (principal > 0 && monthlyRate > 0) {
            repayment = principal * (monthlyRate * Math.pow(1 + monthlyRate, months)) / (Math.pow(1 + monthlyRate, months) - 1);
        } else if (principal > 0) {
            repayment = principal / months;
        }

        if (result) {
            result.textContent = formatCurrency(Math.max(repayment, 0));
        }
    };

    [amount, rate, term].forEach((el) => el?.addEventListener('input', calculate));
    calculate();
}

export function initRefinanceCalculator(root) {
    if (!root) return;

    const balance = root.querySelector('[data-rf-balance]');
    const currentRate = root.querySelector('[data-rf-current]');
    const newRate = root.querySelector('[data-rf-new]');
    const term = root.querySelector('[data-rf-term]');
    const result = root.querySelector('[data-rf-result]');

    const monthlyPayment = (principal, annualRate, years) => {
        const months = years * 12;
        const monthlyRate = annualRate / 100 / 12;
        if (principal <= 0 || monthlyRate <= 0) return principal / months;
        return principal * (monthlyRate * Math.pow(1 + monthlyRate, months)) / (Math.pow(1 + monthlyRate, months) - 1);
    };

    const calculate = () => {
        const loan = parseNumber(balance?.value);
        const years = parseNumber(term?.value) || 25;
        const current = monthlyPayment(loan, parseNumber(currentRate?.value), years);
        const proposed = monthlyPayment(loan, parseNumber(newRate?.value), years);
        const saving = Math.max((current - proposed) * 12, 0);

        if (result) {
            result.textContent = formatCurrency(saving);
        }
    };

    [balance, currentRate, newRate, term].forEach((el) => el?.addEventListener('input', calculate));
    calculate();
}

export function initCalculators() {
    initBorrowingPowerCalculator(document.querySelector('[data-calculator="borrowing-power"]'));
    initLoanRepaymentCalculator(document.querySelector('[data-calculator="loan-repayment"]'));
    initRefinanceCalculator(document.querySelector('[data-calculator="refinance-savings"]'));
}
