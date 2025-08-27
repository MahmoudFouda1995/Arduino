<?php
/**
 * Template Name: Advanced UPS Calculator
 * Description: Premium UPS Calculator with Enhanced UI/UX
 */

get_header();
?>

<div class="ups-glass-container" style="all: initial;">
       <style>
   :root {
    --primary: #8b5cf6;
    --secondary: #6366f1;
    --accent: #9333ea;
    --glass: rgba(255, 255, 255, 0.9);
    --text-primary: rgba(0,0,0,0.9);
    --text-secondary: rgba(0,0,0,0.7);
    --gradient: linear-gradient(135deg, var(--primary), var(--secondary), var(--accent));
    --input-bg: rgba(139, 92, 246, 0.1);
    --input-border: rgba(139, 92, 246, 0.3);
    --input-focus-bg: rgba(139, 92, 246, 0.15);
    --input-focus-border: rgba(139, 92, 246, 0.6);
}

.ups-glass-container {
    font-family: 'Cairo', sans-serif;
    max-width: 800px;
    margin: 2rem auto;
    padding: 2rem;
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(25px);
    border-radius: 24px;
    border: 2px solid var(--primary);
    box-shadow: 0 12px 40px rgba(0,0,0,0.15);
    position: relative;
    overflow: hidden;
}

.ups-main-title {
    font-size: 2.8rem;
    background: linear-gradient(45deg, #1e293b, #334155);
    -webkit-background-clip: text;
    background-clip: text;
    color: transparent;
    text-align: center;
    margin-bottom: 2rem;
    letter-spacing: -0.05em;
    font-weight: 700;
}

.ups-glass-input {
    width: 100%;
    padding: 1.4rem 1rem 0.6rem;
    background: var(--input-bg);
    border: 2px solid var(--input-border);
    border-radius: 14px;
    color: #2d3748;
    font-size: 1.05rem;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
}

.ups-floating-label {
    color: rgba(0,0,0,0.6);
}

.ups-glass-input:focus + .ups-floating-label,
.ups-glass-input:valid + .ups-floating-label {
    color: rgba(0,0,0,0.9);
}

.ups-results-card {
    background: rgba(255,255,255,0.9);
    border-radius: 18px;
    padding: 1.8rem;
    margin-top: 2rem;
    border: 1px solid rgba(0,0,0,0.1);
    box-shadow: 0 4px 6px rgba(0,0,0,0.05);
}

.ups-result-item {
    padding: 1.4rem;
    margin: 1.2rem 0;
    background: rgba(249, 250, 251, 0.9);
    border-radius: 14px;
    border: 1px solid rgba(0,0,0,0.1);
}

.ups-result-label {
    color: rgba(0,0,0,0.6);
}

.ups-result-value {
    color: #1d4ed8;
    font-size: 1.5rem;
    font-weight: 700;
}

.ups-error-card {
    color: #dc2626;
    padding: 1.2rem;
    background: rgba(220, 38, 38, 0.1);
    border-radius: 12px;
    margin: 1.2rem 0;
    border: 1px solid rgba(220, 38, 38, 0.2);
}

.ups-glass-button {
    background: var(--gradient);
    color: white;
    border: none;
    box-shadow: 0 4px 6px rgba(0,0,0,0.1);
}

/* Floating label color adjustments */
.ups-floating-label {
    color: rgba(224, 231, 255, 0.7);
}

.ups-glass-input:focus + .ups-floating-label,
.ups-glass-input:valid + .ups-floating-label {
    color: rgba(224, 231, 255, 0.9);
}

/* Error state styling */
.ups-glass-input:invalid {
    border-color: rgba(255, 107, 107, 0.4);
    background: rgba(255, 107, 107, 0.1);
}

        .ups-glass-container::before {
            content: '';
            position: absolute;
            width: 200%;
            height: 200%;
            background: var(--gradient);
            opacity: 0.08;
            top: -50%;
            left: -50%;
            z-index: -1;
            animation: rotate 20s linear infinite;
        }

        .ups-main-title {
            font-size: 2.8rem;
            background: linear-gradient(45deg, var(--primary), var(--secondary));
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
            text-align: center;
            margin-bottom: 2rem;
            letter-spacing: -0.05em;
            font-weight: 700;
            text-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }

        .ups-input-group {
            margin-bottom: 1.5rem;
            position: relative;
        }

        .ups-floating-label {
            position: absolute;
            left: 1rem;
            top: 50%;
            transform: translateY(-50%);
            color: var(--text-secondary);
            pointer-events: none;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            font-size: 1rem;
        }

        .ups-glass-input {
            width: 100%;
            padding: 1.4rem 1rem 0.6rem;
            background: rgba(255,255,255,0.08);
            border: 2px solid rgba(255,255,255,0.15);
            border-radius: 14px;
            color: var(--text-primary);
            font-size: 1.05rem;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .ups-glass-input:focus {
            outline: none;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.3);
            border-color: var(--primary);
            background: rgba(255,255,255,0.15);
        }

        .ups-glass-button {
            padding: 1.1rem 2.2rem;
            background: var(--gradient);
            color: white;
            border: none;
            border-radius: 14px;
            font-weight: 600;
            cursor: pointer;
            position: relative;
            overflow: hidden;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            font-family: 'Poppins', sans-serif;
        }

        .ups-glass-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(59, 130, 246, 0.3);
        }

        .ups-results-card {
            background: linear-gradient(145deg, rgba(0,0,0,0.1), rgba(0,0,0,0.2));
            border-radius: 18px;
            padding: 1.8rem;
            margin-top: 2rem;
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255,255,255,0.15);
        }

        .ups-result-item {
            padding: 1.4rem;
            margin: 1.2rem 0;
            background: linear-gradient(45deg, 
                rgba(255,255,255,0.08), 
                rgba(255,255,255,0.12));
            border-radius: 14px;
            border: 1px solid rgba(255,255,255,0.15);
            transition: transform 0.3s ease;
        }

        .ups-error-card {
            color: #ff6b6b;
            padding: 1.2rem;
            background: rgba(255,107,107,0.12);
            border-radius: 12px;
            margin: 1.2rem 0;
            border: 1px solid rgba(255,107,107,0.25);
        }

        @media (max-width: 768px) {
            .ups-main-title {
                font-size: 2.2rem;
            }
            
            .ups-glass-container {
                padding: 1.8rem;
                margin: 1.2rem;
            }
        }
    </style>


    <div class="ups-content-wrapper">
        <h1 class="ups-main-title">UPS Backup Calculator</h1>

        <div class="ups-input-group">
            <input type="number" class="ups-glass-input" id="upsCapacity" required>
            <label class="ups-floating-label">Battery Capacity (Ah)</label>
        </div>

        <div class="ups-input-group">
            <input type="number" class="ups-glass-input" id="upsVoltage" required>
            <label class="ups-floating-label">Battery Voltage (V)</label>
        </div>

        <div class="ups-input-group">
            <input type="number" class="ups-glass-input" id="upsLoad" required>
            <label class="ups-floating-label">Load Power (W)</label>
        </div>

        <div class="ups-input-group">
            <div class="ups-select-wrapper">
                <select class="ups-glass-input" id="upsEfficiency">
                    <option value="100">100% Efficiency</option>
                    <option value="90">90% Efficiency</option>
                    <option value="80">80% Efficiency</option>
                    <option value="70">70% Efficiency</option>
                    <option value="60">60% Efficiency</option>
                </select>
            </div>
        </div>

        <div class="ups-input-group">
            <input type="number" class="ups-glass-input" id="upsBatteries" required>
            <label class="ups-floating-label">Number of Batteries</label>
        </div>

        <div style="display: flex; gap: 1rem; margin-top: 2rem;">
            <button class="ups-glass-button" onclick="calculateUPS()">
                <span class="button-text">Calculate</span>
            </button>
            <button class="ups-glass-button" onclick="clearUPS()" 
                style="background: rgba(255,255,255,0.1); border: 1px solid rgba(255,255,255,0.2);">
                <span class="button-text">Clear</span>
            </button>
        </div>

        <div class="ups-error-card" id="upsError" style="display: none;"></div>
        <div class="ups-loading-bar" id="upsLoading"></div>

        <div class="ups-results-card">
            <div class="ups-result-item">
                <div class="ups-result-label">Backup Time</div>
                <div class="ups-result-value" id="upsBackupTime">-</div>
            </div>
            <div class="ups-result-item">
                <div class="ups-result-label">Total Energy</div>
                <div class="ups-result-value" id="upsTotalEnergy">-</div>
            </div>
            <div class="ups-result-item">
                <div class="ups-result-label">Load Current</div>
                <div class="ups-result-value" id="upsLoadCurrent">-</div>
            </div>
        </div>
    </div>

    <script>
    function calculateUPS() {
        const loadingBar = document.getElementById('upsLoading');
        const errorCard = document.getElementById('upsError');
        errorCard.style.display = 'none';
        loadingBar.style.width = '100%';

        const getValue = id => parseFloat(document.getElementById(id).value);
        
        const inputs = {
            capacity: getValue('upsCapacity'),
            voltage: getValue('upsVoltage'),
            load: getValue('upsLoad'),
            efficiency: getValue('upsEfficiency'),
            batteries: getValue('upsBatteries')
        };

        // Input validation
        const errors = [];
        Object.entries(inputs).forEach(([key, value]) => {
            if (isNaN(value) || value <= 0) {
                const label = document.querySelector(`#ups${key.charAt(0).toUpperCase() + key.slice(1)}`)
                    .previousElementSibling.textContent;
                errors.push(`${label.replace(':', '')} is required`);
            }
        });

        if (errors.length) {
            errorCard.innerHTML = errors.join('<br>');
            errorCard.style.display = 'block';
            loadingBar.style.width = '0';
            return;
        }

        // Perform calculations
        const totalEnergy = (inputs.capacity * inputs.voltage * inputs.batteries).toFixed(2);
        const loadCurrent = (inputs.load / inputs.voltage).toFixed(2);
        const backupHours = (totalEnergy * (inputs.efficiency / 100)) / inputs.load;

        // Update UI
        document.getElementById('upsTotalEnergy').textContent = `${totalEnergy} Wh`;
        document.getElementById('upsLoadCurrent').textContent = `${loadCurrent} A`;
        document.getElementById('upsBackupTime').textContent = formatTime(backupHours);

        loadingBar.style.width = '0';
    }

    function formatTime(hours) {
        const h = Math.floor(hours);
        const m = Math.round((hours - h) * 60);
        return `${h}h ${m}m`.replace(/0h\s/, '');
    }

    function clearUPS() {
        document.querySelectorAll('.ups-glass-input').forEach(input => {
            if (input.tagName === 'SELECT') input.value = '100';
            else input.value = '';
            input.dispatchEvent(new Event('input'));
        });
        
        document.getElementById('upsError').style.display = 'none';
        document.querySelectorAll('.ups-result-value').forEach(el => el.textContent = '-');
    }

    // Real-time validation
    document.querySelectorAll('.ups-glass-input').forEach(input => {
        input.addEventListener('input', () => {
            input.style.borderColor = input.checkValidity() ? 
                'rgba(255,255,255,0.3)' : 
                'rgba(255,107,107,0.5)';
        });
    });
    </script>
</div>

<?php 
get_footer();
?>
