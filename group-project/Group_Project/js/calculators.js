// Global object to store chart instances
const charts = {};

// Calculate remaining balances for each scenario
function calculateRemainingBalancesMortgage(loanAmount, annualInterestRate, loanTermYears) {
    const monthlyInterestRate = annualInterestRate / 12 / 100;
    const totalMonths = loanTermYears * 12;
    const monthlyPayment = loanAmount * monthlyInterestRate * Math.pow(1 + monthlyInterestRate, totalMonths) / 
                           (Math.pow(1 + monthlyInterestRate, totalMonths) - 1);

    const remainingBalances = [];
    let remainingBalance = loanAmount;

    for (let month = 1; month <= totalMonths; month++) {
        const interestPayment = remainingBalance * monthlyInterestRate;
        const principalPayment = monthlyPayment - interestPayment;
        remainingBalance -= principalPayment;
        remainingBalances.push(Math.max(remainingBalance, 0)); // Ensure balance doesn’t go below 0
    }

    return {
        labels: Array.from({ length: totalMonths }, (_, i) => `Month ${i + 1}`),
        remainingBalances: remainingBalances
    };
}

// General render chart function with canvas destruction
function renderChart(data, chartId) {
    const canvas = document.getElementById(chartId);
    const ctx = canvas.getContext('2d');

    // Destroy the previous chart if it exists
    if (charts[chartId]) {
        charts[chartId].destroy();
    }

    // Create a new chart instance
    charts[chartId] = new Chart(ctx, {
        type: 'line',
        data: {
            labels: data.labels,
            datasets: [{
                label: 'Remaining Balance',
                data: data.remainingBalances,
                borderColor: 'rgba(75, 192, 192, 1)',
                backgroundColor: 'rgba(75, 192, 192, 0.2)',
                borderWidth: 2,
                fill: true
            }]
        },
        options: {
            responsive: true,
            scales: {
                x: {
                    title: {
                        display: true,
                        text: 'Time (Months)'
                    }
                },
                y: {
                    title: {
                        display: true,
                        text: 'Balance ($)'
                    }
                }
            }
        }
    });
}

// Mortgage calculation and chart rendering
function getMonthlyPayment() {
    const housePriceElem = document.getElementById('mH_P');
    const interestRateElem = document.getElementById('mI_R');
    const loanTermElem = document.getElementById('mL_T');

    const PV = parseFloat(housePriceElem.value);
    const i = parseFloat(interestRateElem.value) / 100 / 12;
    const n = parseFloat(loanTermElem.value) * 12;

    const monthlyPayment = PV * i * Math.pow(1 + i, n) / (Math.pow(1 + i, n) - 1);
    const chartData = calculateRemainingBalancesMortgage(PV, interestRateElem.value, loanTermElem.value);
    renderChart(chartData, 'mortgageChart');

    return monthlyPayment;
}

// Loan calculation and chart rendering
function getLoanPayment() {
    const PV = parseFloat(document.getElementById('lL_A').value);
    const i = parseFloat(document.getElementById('lI_R').value) / 100 / 12;
    const n = parseFloat(document.getElementById('lL_T_Y').value) * 12 + parseFloat(document.getElementById('lL_T_M').value);

    const monthlyPayment = PV * i * (Math.pow(1 + i, n)) / (Math.pow(1 + i, n) - 1);
    const chartData = calculateRemainingBalancesMortgage(PV, i * 12 * 100, n / 12);
    renderChart(chartData, 'loanChart');

    return { payment: monthlyPayment, chartData };
}

// Affordability calculation and chart rendering
function getAffordabilityPayment() {
    const ai = parseFloat(document.getElementById('AA_I').value);
    const md = parseFloat(document.getElementById('AM_D').value);
    const dp = parseFloat(document.getElementById('AD_P').value);
    const lt = parseFloat(document.getElementById('AL_T').value);
    const ir = parseFloat(document.getElementById('AI_R').value) / 100 / 12;

    const ap = ((ai * 0.36) / 12) - md;
    const loanAmount = (ap * (1 - Math.pow(1 + ir, -lt * 12))) / ir;
    const housePrice = loanAmount + dp;

    const chartData = calculateRemainingBalancesMortgage(loanAmount, ir * 12 * 100, lt);
    renderChart(chartData, 'affordabilityChart');

    return { housePrice: housePrice, chartData };
}

// Refinance calculation and chart rendering
function getRefinancePayment() {
    const currentLoanAmount = parseFloat(document.getElementById('rL_A').value);
    const currentInterestRate = parseFloat(document.getElementById('rC_I_R').value) / 100;
    const newLoanAmount = parseFloat(document.getElementById('rNew_L_A').value);
    const newInterestRate = parseFloat(document.getElementById('rNew_I_R').value) / 100;
    const loanTermYears = parseFloat(document.getElementById('rNew_Term').value);

    const currentMonthlyPayment = (currentLoanAmount * currentInterestRate / 12) / 
                                  (1 - Math.pow(1 + currentInterestRate / 12, -loanTermYears * 12));
    const newMonthlyPayment = (newLoanAmount * newInterestRate / 12) / 
                              (1 - Math.pow(1 + newInterestRate / 12, -loanTermYears * 12));
    const monthlySavings = currentMonthlyPayment - newMonthlyPayment;

    const chartData = calculateRemainingBalancesMortgage(newLoanAmount, newInterestRate * 12 * 100, loanTermYears);
    renderChart(chartData, 'refinanceChart');

    return {
        currentMonthlyPayment: currentMonthlyPayment,
        newMonthlyPayment: newMonthlyPayment,
        monthlySavings: monthlySavings
    };
}

// Set up the buttons and content changes
function setupButton() {
    const iMortgage = document.getElementById("Mortgage").content,
          oMortgage = document.getElementById("mOutput").content,
          iLoan = document.getElementById("Loan").content,
          oLoan = document.getElementById("lOutput").content,
          iAffordability = document.getElementById("Affordability").content,
          oAffordability = document.getElementById("aOutput").content,
          iRefinance = document.getElementById("Refinance").content,
          oRefinance = document.getElementById("rOutput").content,
          ldiv = document.getElementById("ldiv"),
          rdiv = document.getElementById("rdiv");

    function lchangeContent(lcontent) {
        const lnodes = [...ldiv.childNodes];
        for (let node of lnodes) {
            node.remove();
        }
        ldiv.appendChild(lcontent.cloneNode(true));
    }

    function rchangeContent(rcontent, calcType) {
        clearRContent();

        const rnodes = [...rdiv.childNodes];
        for (let node of rnodes) {
            node.remove();
        }
        rdiv.appendChild(rcontent.cloneNode(true));

        let resultElement;
        if (calcType === 1) {
            const monthlyPayment = getMonthlyPayment();
            resultElement = document.createElement("p");
            resultElement.textContent = `Monthly Payment: $${monthlyPayment.toFixed(2)}`;
        } else if (calcType === 2) {
            const { payment, chartData } = getLoanPayment();
            resultElement = document.createElement("p");
            resultElement.textContent = `Loan Payment: $${payment.toFixed(2)}`;
        } else if (calcType === 3) {
            const { housePrice, chartData } = getAffordabilityPayment();
            resultElement = document.createElement("p");
            resultElement.textContent = `House Price: $${housePrice.toFixed(2)}`;
        } else if (calcType === 4) {
            const result = getRefinancePayment();
            resultElement = document.createElement("p");
            const monthlyPaymentElement = document.createElement("p");
            monthlyPaymentElement.textContent = `New Monthly Payment: $${result.newMonthlyPayment.toFixed(2)}`;
            resultElement.appendChild(monthlyPaymentElement);
            const savingsElement = document.createElement("p");
            savingsElement.textContent = `Savings: $${result.monthlySavings.toFixed(2)}`;
            resultElement.appendChild(savingsElement);
        }

        if (resultElement) {
            rdiv.appendChild(resultElement);
        }
    }

    function clearRContent() {
        const rnodes = [...rdiv.childNodes];
        for (let node of rnodes) {
            node.remove();
        }
    }

    document.getElementById("Mortgage_Calc").addEventListener("click", () => {
        lchangeContent(iMortgage);
        clearRContent();
        document.getElementById("M_Calculate").addEventListener("click", () => {
            rchangeContent(oMortgage, 1);
        });
    });

    document.getElementById("Loan_Calc").addEventListener("click", () => {
        lchangeContent(iLoan);
        clearRContent();
        document.getElementById("L_Calculate").addEventListener("click", () => {
            rchangeContent(oLoan, 2);
        });
    });

    document.getElementById("Affordability_Calc").addEventListener("click", () => {
        lchangeContent(iAffordability);
        clearRContent();
        document.getElementById("A_Calculate").addEventListener("click", () => {
            rchangeContent(oAffordability, 3);
        });
    });

    document.getElementById("Refinance_Calc").addEventListener("click", () => {
        lchangeContent(iRefinance);
        clearRContent();
        document.getElementById("R_Calculate").addEventListener("click", () => {
            rchangeContent(oRefinance, 4);
        });
    });
}

document.addEventListener('DOMContentLoaded', setupButton);
window.onload = setupButton;
