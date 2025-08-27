<?php
/**
 * Template Name: LED Resistor Calculator
 * Description: Calculator for LED current-limiting resistors
 */

get_header();
?>

<style>
:root {
    --primary: #0ea5e9;
    --secondary: #3b82f6;
    --background: #f0f9ff;
    --surface: #ffffff;
    --text-primary: #0f172a;
    --text-secondary: #475569;
    --error: #dc2626;
}

.led-calc-container {
    max-width: 1000px;
    margin: 2rem auto;
    padding: 2.5rem;
    background: var(--surface);
    border-radius: 1.5rem;
    box-shadow: 0 10px 25px rgba(0,0,0,0.08);
    font-family: 'Cairo', sans-serif;
    border: 2px solid var(--primary);
}

.led-calc-title {
    text-align: center;
    color: var(--primary);
    margin-bottom: 2rem;
    font-size: 2rem;
    position: relative;
    padding-bottom: 1rem;
}

.led-calc-title::after {
    content: '';
    position: absolute;
    bottom: 0;
    left: 50%;
    transform: translateX(-50%);
    width: 60px;
    height: 3px;
    background: linear-gradient(90deg, var(--primary) 0%, var(--secondary) 100%);
}

.input-group {
    margin-bottom: 1.5rem;
}

.input-group label {
    display: block;
    margin-bottom: 0.5rem;
    color: var(--text-primary);
    font-weight: 500;
}

.led-input {
    width: 100%;
    padding: 1rem;
    border: 2px solid #e2e8f0;
    border-radius: 0.75rem;
    font-size: 1rem;
    transition: all 0.3s ease;
}

.led-input:focus {
    border-color: var(--primary);
    box-shadow: 0 0 0 3px rgba(124, 58, 237, 0.1);
    outline: none;
}

.button-group {
    display: grid;
    gap: 1rem;
    grid-template-columns: 1fr 1fr;
    margin-top: 2rem;
}

.calc-button {
    padding: 1rem 1.5rem;
    border: none;
    border-radius: 0.75rem;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
}

.calculate-btn {
    background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
    color: white;
}

.clear-btn {
    background: #f1f5f9;
    color: var(--text-primary);
    border: 2px solid #e2e8f0;
}

.results-card {
    background: #f8fafc;
    padding: 1.5rem;
    border-radius: 0.75rem;
    margin-top: 2rem;
}

.result-item {
    padding: 1rem;
    margin: 0.75rem 0;
    background: white;
    border-radius: 0.5rem;
    border-left: 4px solid var(--primary);
}

.error-message {
    background: #fee2e2;
    color: var(--error);
    padding: 1rem;
    border-radius: 0.5rem;
    margin: 1rem 0;
    display: none;
}
</style>

<div class="led-calc-container">
    <h1 class="led-calc-title">LED Resistor Calculator</h1>
    
    <div class="input-group">
        <label>Supply Voltage (V)</label>
        <input type="number" class="led-input" id="supply-voltage" placeholder="e.g., 12" step="0.1">
    </div>

    <div class="input-group">
        <label>LED Color</label>
        <select id="led-color" class="led-input">
            <option value="">Select color</option>
            <option value="red">Red</option>
            <option value="green">Green</option>
            <option value="blue">Blue</option>
            <option value="white">White</option>
            <option value="yellow">Yellow</option>
        </select>
    </div>
    
    <div class="input-group">
        <label>LED Forward Voltage (V)</label>
        <input type="number" class="led-input" id="led-voltage" placeholder="e.g., 2.2" step="0.1">
    </div>
    
    <div class="input-group">
        <label>LED Current (mA)</label>
        <input type="number" class="led-input" id="led-current" placeholder="e.g., 20" step="1">
    </div>

    <div class="input-group">
        <label>Resistor Series</label>
        <select id="resistor-series" class="led-input">
            <option value="E24">E24</option>
            <option value="E12">E12</option>
        </select>
    </div>

    <div class="button-group">
        <button class="calc-button calculate-btn" onclick="calculateLED()">Calculate</button>
        <button class="calc-button clear-btn" onclick="clearAll()">Clear</button>
    </div>

    <div class="error-message" id="error-message"></div>

    <div class="results-card">
        <div class="result-item">
            <strong>Required Resistor:</strong>
            <span id="result-required">-</span>
        </div>
        <div class="result-item">
            <strong>Closest Standard:</strong>
            <span id="result-standard">-</span>
        </div>
        <div class="result-item">
            <strong>Power Dissipation:</strong>
            <span id="result-power">-</span>
        </div>
    </div>
</div>

<script>
const E12 = [1.0, 1.2, 1.5, 1.8, 2.2, 2.7, 3.3, 3.9, 4.7, 5.6, 6.8, 8.2];
const E24 = [1.0, 1.1, 1.2, 1.3, 1.5, 1.6, 1.8, 2.0, 2.2, 2.4, 2.7, 3.0,
            3.3, 3.6, 3.9, 4.3, 4.7, 5.1, 5.6, 6.2, 6.8, 7.5, 8.2, 9.1];

const ledColors = {
    red:   { voltage: 1.8, current: 20 },
    green: { voltage: 2.1, current: 20 },
    blue:  { voltage: 3.2, current: 20 },
    white: { voltage: 3.2, current: 20 },
    yellow:{ voltage: 2.0, current: 20 }
};

document.getElementById('led-color').addEventListener('change', function(e) {
    const color = e.target.value;
    if (color && ledColors[color]) {
        document.getElementById('led-voltage').value = ledColors[color].voltage;
        document.getElementById('led-current').value = ledColors[color].current;
    }
});

function calculateLED() {
    clearResults();
    const errorElement = document.getElementById('error-message');
    errorElement.style.display = 'none';

    const supplyVoltage = parseFloat(document.getElementById('supply-voltage').value);
    const ledVoltage = parseFloat(document.getElementById('led-voltage').value);
    const ledCurrent = parseFloat(document.getElementById('led-current').value);
    const seriesType = document.getElementById('resistor-series').value;

    if (!validateInputs(supplyVoltage, ledVoltage, ledCurrent)) return;

    const resistorValue = (supplyVoltage - ledVoltage) / (ledCurrent / 1000);
    const series = seriesType === 'E12' ? E12 : E24;
    const closestValue = findClosestResistor(resistorValue, series);
    const powerDissipation = Math.pow(ledCurrent / 1000, 2) * closestValue;

    displayResults(resistorValue, closestValue, powerDissipation);
}

function validateInputs(supply, ledV, ledI) {
    if (isNaN(supply) || supply <= 0) {
        showError('Please enter valid supply voltage');
        return false;
    }
    if (isNaN(ledV) || ledV <= 0) {
        showError('Please enter valid LED voltage');
        return false;
    }
    if (isNaN(ledI) || ledI <= 0) {
        showError('Please enter valid LED current');
        return false;
    }
    if (supply <= ledV) {
        showError('Supply voltage must be greater than LED voltage');
        return false;
    }
    return true;
}

function findClosestResistor(target, series) {
    let closest = series[0];
    let minDiff = Infinity;

    for (const value of series) {
        for (let exp = -1; exp <= 6; exp++) {
            const currentValue = value * Math.pow(10, exp);
            const diff = Math.abs(target - currentValue);
            if (diff < minDiff) {
                minDiff = diff;
                closest = currentValue;
            }
        }
    }
    return closest;
}

function formatResistance(value) {
    if (value >= 1e6) return `${(value/1e6).toFixed(2)} MΩ`;
    if (value >= 1e3) return `${(value/1e3).toFixed(2)} kΩ`;
    return `${value.toFixed(2)} Ω`;
}

function displayResults(required, standard, power) {
    document.getElementById('result-required').textContent = formatResistance(required);
    document.getElementById('result-standard').textContent = formatResistance(standard);
    document.getElementById('result-power').textContent = `${power.toFixed(3)} Watts`;
}

function showError(message) {
    const errorElement = document.getElementById('error-message');
    errorElement.textContent = message;
    errorElement.style.display = 'block';
}

function clearResults() {
    document.getElementById('result-required').textContent = '-';
    document.getElementById('result-standard').textContent = '-';
    document.getElementById('result-power').textContent = '-';
}

function clearAll() {
    document.getElementById('supply-voltage').value = '';
    document.getElementById('led-voltage').value = '';
    document.getElementById('led-current').value = '';
    document.getElementById('led-color').value = '';
    document.getElementById('resistor-series').value = 'E24';
    clearResults();
    document.getElementById('error-message').style.display = 'none';
}
</script>

<?php
get_footer();
?>
