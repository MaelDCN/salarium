<?php
/*
Plugin Name: Salary Calculator
Description: Calculateur de salaire brut/net via shortcode [salary_calculator]
Version: 1.0
Author: Maël
*/

function salary_calculator_render() {
    ob_start();
    ?>
    <section class="calculator-section">
            <div class="converter">
                <div class="calculator-card">
                    <div class="toggles-row">
                        <div class="toggle-group">
                            <button class="toggle-btn active">Non-cadre</button>
                            <button class="toggle-btn">Cadre</button>
                        </div>
                        <div class="toggle-group">
                            <button class="toggle-btn active">Mensuel</button>
                            <button class="toggle-btn">Annuel</button>
                        </div>
                    </div>

                    <div class="field-wrapper">
                        <div class="field-labels">
                            <span>Salaire brut</span>
                            <span class="field-hint">avant cotisations salariales</span>
                        </div>
                        <div class="field">
                            <div class="input-row">
                                <input type="number" id="input-brut" value="3000">
                                <span class="currency">€</span>
                            </div>
                        </div>
                    </div>

                    <div class="swap-row">
                        <button class="swap-btn">⇄</button>
                    </div>
                    

                    <div class="field-wrapper">
                        <div class="field-labels">
                            <span>Salaire net</span>
                            <span class="field-hint">avant impôt sur le revenu</span>
                        </div>
                        <div class="field">
                            <div class="input-row">
                                <input type="number" id="input-net" value="2340">
                                <span class="currency">€</span>
                            </div>
                        </div>
                    </div>
                </div>        
                <div class="result-card">
                    <p class="result-label">TAUX APPLIQUÉ</p>
                    <p class="result-rate"><span id="taux-affiche">22</span><span>%</span></p>
                    <p class="result-desc" id="taux-desc">Statut non-cadre — environ 22 % de cotisations salariales déduites du brut.</p>

                    <div class="result-details">
                        <div>
                            <p class="detail-label">Cotisations</p>
                            <p class="detail-value" id="cotisations-value">660 <span class="currency-right">€</span></p>
                        </div>
                        <div>
                        <p class="detail-label" id="label-annuel">Sur 12 mois (net)</p>
                        <p class="detail-value" id="annuel-value">28 080 <span class="currency-right">€</span></p>
                        </div>
                    </div>
                </div>
            </div>        
        </section>
    <?php
    return ob_get_clean();
}
add_shortcode('salary_calculator', 'salary_calculator_render');

function salary_calculator_assets() {
    wp_enqueue_script(
        'salary-calculator-js',
        plugin_dir_url(__FILE__) . 'assets/calculator.js',
        array(), '1.0', true
    );
}
add_action('wp_enqueue_scripts', 'salary_calculator_assets');

