<?php

class __Mustache_7a800d75033bbf1fc134e7dcec8d730f extends \Mustache\Template
{
    protected $strictCallables = true;
    public function renderInternal(\Mustache\Context $context, $indent = '')
    {
        $buffer = '';

        $buffer .= $indent . '<section id="medagliere">
';
        $buffer .= $indent . '    <main class="container">
';
        $buffer .= $indent . '        <form method="POST" action="medagliere">
';
        $buffer .= $indent . '            <h1>Medagliere</h1>
';
        $buffer .= $indent . '
';
        $buffer .= $indent . '            <label for="squadra">Seleziona la squadra:</label>
';
        $buffer .= $indent . '            <select required name="squadra" class="form-select form-select-lg mb-3" aria-label="Large select example">
';
        $buffer .= $indent . '                <option selected value="">Squadra</option>
';
        $buffer .= $indent . '                <option value="Italia">Italia</option>
';
        $buffer .= $indent . '                <option value="Francia">Francia</option>
';
        $buffer .= $indent . '                <option value="Irlanda">Irlanda</option>
';
        $buffer .= $indent . '                <option value="Spagna">Spagna</option>
';
        $buffer .= $indent . '                <option value="Cina">Cina</option>
';
        $buffer .= $indent . '                <option value="Marocco">Marocco</option>
';
        $buffer .= $indent . '                <option value="Perù">Perù</option>
';
        $buffer .= $indent . '                <option value="Canada">Canada</option>
';
        $buffer .= $indent . '                <option value="Finlandia">Finlandia</option>
';
        $buffer .= $indent . '            </select>
';
        $buffer .= $indent . '
';
        $buffer .= $indent . '            <label for="medaglia">Seleziona la medaglia:</label>
';
        $buffer .= $indent . '            <select required name="medaglia" class="form-select form-select-sm" aria-label="Small select example">
';
        $buffer .= $indent . '                <option selected value="">Medaglia</option>
';
        $buffer .= $indent . '                <option value="Oro">Oro</option>
';
        $buffer .= $indent . '                <option value="Argento">Argento</option>
';
        $buffer .= $indent . '                <option value="Bronzo">Bronzo</option>
';
        $buffer .= $indent . '            </select>
';
        $buffer .= $indent . '
';
        $buffer .= $indent . '            <button type="submit" class="btn btn-success">Aggiungi medaglia alla squadra</button>
';
        $buffer .= $indent . '        </form>
';
        $buffer .= $indent . '    </main>
';
        $buffer .= $indent . '</section>';

        return $buffer;
    }
}
